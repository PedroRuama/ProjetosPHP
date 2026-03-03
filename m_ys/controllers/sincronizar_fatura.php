<?php
// sincronizar_fatura.php
session_start();

require_once '../BD/conexao_pdo.php';
require_once __DIR__ . '/../payments/CoraService.php'; 
require_once __DIR__ . '/../payments/email_faturas.php'; 

// Validação do ID
$idLocal = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

if (!$idLocal) {
    // para o webhook, o tratamento de erro seria diferente, mas para o sync manual:
    $_SESSION['msg'] = "<p style='color:red;'>ID da fatura não fornecido.</p>";
    header("Location: ../src/pages/faturas_cora_list.php");
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, cora_id, status, cliente_nome, cliente_doc, lista_emails_copia, cliente_codigo FROM faturas_cora WHERE id = ?");
    $stmt->execute([$idLocal]);
    $fatura = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$fatura) {
        throw new Exception("Fatura não encontrada no banco de dados.");
    }

    if (empty($fatura['cora_id'])) {
        throw new Exception("Esta fatura ainda não possui um ID Cora.");
    }

    // Consulta a API da Cora
    $service = new CoraService();
    $dadosCora = $service->consultarFatura($fatura['cora_id']);

    if (!$dadosCora) {
        throw new Exception("Erro ao consultar API da Cora.");
    }

    $statusCora = strtoupper($dadosCora['status']); 
    $novoStatus = 'PENDENTE';

    if ($statusCora === 'PAID')      $novoStatus = 'PAGO';
    if ($statusCora === 'CANCELLED') $novoStatus = 'CANCELADA';
    if ($statusCora === 'OVERDUE')   $novoStatus = 'ATRASADO';
    if ($statusCora === 'OPEN')      $novoStatus = 'PENDENTE';

    // Se houve mudança de status, atualiza o banco
    if ($novoStatus !== $fatura['status']) {
        
        $pdo->beginTransaction();

        $sqlUpdate = "UPDATE faturas_cora SET status = :st, data_atualizacao = NOW() WHERE id = :id";
        $stmtUp = $pdo->prepare($sqlUpdate);
        $stmtUp->execute(['st' => $novoStatus, 'id' => $idLocal]);

        // Prepara lista de e-mails para envio (Main + Cópias)
        // Pega a string gravada no banco "email1,email2,email3" e transforma em array
        $lista_emails_raw = explode(',', $fatura['lista_emails_copia'] ?? '');
        $lista_emails_limpa = array_filter($lista_emails_raw); // Remove vazios
        
        // Define o destinatário principal (primeiro da lista) e o resto como cópia
        // Se a lista estiver vazia, tente buscar do cadastro de clientes (opcional)
        $email_principal = array_shift($lista_emails_limpa); 
        $emails_copia    = $lista_emails_limpa; 

        // =====================================================================
        // CASO 1: PAGAMENTO CONFIRMADO (PAGO)
        // =====================================================================
        if ($novoStatus === 'PAGO' && $fatura['status'] !== 'PAGO') {
            
            // Pega os itens da fatura
            $stmtItens = $pdo->prepare("SELECT num_pedido_os FROM faturas_itens_os WHERE id_fatura = ?");
            $stmtItens->execute([$idLocal]);
            $idsPedidos = $stmtItens->fetchAll(PDO::FETCH_COLUMN);
            $listaIds = implode(',', $idsPedidos);

            if(!empty($idsPedidos)) {
                $sqlBaixa = "UPDATE base_os SET status_pagamento = 'SIM', data_pagamento = NOW() WHERE num_pedido IN ($listaIds)";
                $pdo->query($sqlBaixa);
            }

            // --- ENVIO DE E-MAIL (PAGAMENTO) ---
            if ($email_principal) {
                try {
                    // Gera o corpo do e-mail de Recibo/Pagamento
                    // Passamos date('Y-m-d') como data do pagamento (momento da sincronização)
                    $corpoEmail = processar_body_Pago($pdo, $fatura['cliente_nome'], $fatura['cliente_doc'], $listaIds, date('Y-m-d'));
                    
                    enviarEmail(
                        $email_principal,
                        $fatura['cliente_nome'], 
                        "Comprovante de Pagamento Confirmado - Mundial Entulhos", 
                        $corpoEmail, 
                        $emails_copia
                    );
                } catch (Exception $e) {
                    // Loga o erro mas não para a transação do banco (o pagamento é mais importante que o email)
                    error_log("Erro ao enviar email de pagamento ID {$idLocal}: " . $e->getMessage());
                }
            }
        }
        
        // =====================================================================
        // CASO 2: CANCELAMENTO (CANCELADA)
        // =====================================================================
        if ($novoStatus === 'CANCELADA' && $fatura['status'] !== 'CANCELADA') {
            
            $stmtItens = $pdo->prepare("SELECT num_pedido_os FROM faturas_itens_os WHERE id_fatura = ?");
            $stmtItens->execute([$idLocal]);
            $idsPedidos = $stmtItens->fetchAll(PDO::FETCH_COLUMN);
            $listaIds = implode(',', $idsPedidos);

            if(!empty($idsPedidos)) {
                $listaIdsStr = implode(',', $idsPedidos);
                $pdo->query("UPDATE base_os SET identificacao_pagamento = REPLACE(identificacao_pagamento, ' auto-fat', ''), data_emissao = NULL WHERE num_pedido IN ($listaIdsStr)");
            }

            // --- ENVIO DE E-MAIL (CANCELAMENTO) ---
            if ($email_principal) {
                try {
                    // Gera o corpo do e-mail de Cancelamento
                    // Você precisa criar 'processar_body_cancelamento' ou usar um HTML simples aqui
                    if (function_exists('processar_body_cancelamento')) {
                        $corpoEmail = processar_body_cancelar($pdo, $fatura['cliente_nome'], $fatura['cliente_doc'], $listaIds, date('d/m/Y'));
                    } else {
                        // Fallback se a função não existir
                        $corpoEmail = "
                            <h2>Fatura Cancelada</h2>
                            <p>Olá, {$fatura['cliente_nome']}.</p>
                            <p>Informamos que a fatura referente aos pedidos <strong>{$listaIds}</strong> foi cancelada no sistema.</p>
                            <p>Data do cancelamento: " . date('d/m/Y H:i') . "</p>
                            <p>Atenciosamente,<br>Equipe Mundial Entulhos</p>
                        ";
                    }

                    enviarEmail(
                        $email_principal,
                        $fatura['cliente_nome'], 
                        "Aviso de Cancelamento de Fatura - Mundial Entulhos", 
                        $corpoEmail, 
                        $emails_copia
                    );
                } catch (Exception $e) {
                    error_log("Erro ao enviar email de cancelamento ID {$idLocal}: " . $e->getMessage());
                }
            }
        }

        $pdo->commit();
        $_SESSION['msg'] = "<p style='color:green;'>Sincronizado! Novo Status: <strong>$statusCora</strong> (E-mails disparados)</p>";

    } else {
        $_SESSION['msg'] = "<p style='color:blue;'>Sincronizado. Status mantém-se: <strong>$statusCora</strong></p>";
    }

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['msg'] = "<p style='color:red;'>Erro: " . $e->getMessage() . "</p>";
}

// Redireciona de volta
header("Location: ../src/pages/faturas_cora_list.php");
exit;
?>
