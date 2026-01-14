<?php
// payments/processar_emissao.php

// 1. Configurações Iniciais
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Ajuste o caminho se necessário (para subir um nível e entrar em BD)
include __DIR__ . '/../BD/conexao_pdo.php'; 
require_once 'CoraService.php';

// 2. Validação Básica
if (!isset($_POST['ids_os_json']) || empty($_POST['ids_os_json'])) {
    die("Erro: Nenhum pedido recebido para processamento.");
}

// Recebe dados do formulário
$ids_os_array = json_decode($_POST['ids_os_json']); // Array de IDs (ex: [6938, 6939])
$cod_cliente  = $_POST['cod_cliente'];
$valor_total  = floatval($_POST['valor_total']);
$vencimento   = $_POST['vencimento'];

try {
    // --- INÍCIO DA TRANSAÇÃO (Segurança de Dados) ---
    $pdo->beginTransaction();

    // 3. Buscar dados completos do Cliente (CPF é obrigatório)
    $sql_cli = "SELECT nome_cliente, email, CPF FROM base_clientes WHERE codigo_cliente = :cod";
    $stmt_cli = $pdo->prepare($sql_cli);
    $stmt_cli->execute(['cod' => $cod_cliente]);
    $cliente = $stmt_cli->fetch(PDO::FETCH_ASSOC);

    if (!$cliente) throw new Exception("Cliente não encontrado.");
    if (empty($cliente['CPF'])) throw new Exception("O Cliente {$cliente['nome_cliente']} não possui CPF cadastrado.");

    // Limpa o CPF (deixa só números)
    $cpf_limpo = preg_replace('/[^0-9]/', '', $cliente['CPF']);

    // 4. Cria o registro da Fatura no Banco (Status Provisório)
    // Nota: valor_liquido é apenas informativo para você
    $taxa_cora = 1.70;
    $valor_liquido = $valor_total - $taxa_cora;

    $sql_insert = "INSERT INTO faturas_cora 
                   (status, valor_total, valor_liquido, taxa_absorvida, data_vencimento, 
                    cliente_codigo, cliente_nome, cliente_doc, data_emissao) 
                   VALUES 
                   ('PROCESSANDO', :val_tot, :val_liq, :taxa, :venc, 
                    :cli_cod, :cli_nome, :cli_doc, NOW())";
    
    $stmt_ins = $pdo->prepare($sql_insert);
    $stmt_ins->execute([
        'val_tot'  => $valor_total,
        'val_liq'  => $valor_liquido,
        'taxa'     => $taxa_cora,
        'venc'     => $vencimento,
        'cli_cod'  => $cod_cliente,
        'cli_nome' => $cliente['nome_cliente'],
        'cli_doc'  => $cpf_limpo
    ]);

    $id_fatura_db = $pdo->lastInsertId(); // Pegamos o ID gerado (ex: 50)

    // 5. Chamar a API da Cora
    $service = new CoraService();
    
    // Prepara array pro Service
    $dados_cliente_api = [
        'nome'  => $cliente['nome_cliente'],
        'email' => $cliente['email'],
        'cpf'   => $cpf_limpo
    ];

    $resposta_api = $service->criarBoleto($dados_cliente_api, $valor_total, $vencimento, $id_fatura_db);

    // 6. Verificar Sucesso da API
    if (isset($resposta_api['success']) && $resposta_api['success'] === true) {
        
        // A. Dados retornados pela Cora (ou pelo Mock)
        $cora_id = $resposta_api['id']; // ID interno da Cora
        $link_boleto = $resposta_api['payment_options']['bank_slip']['url'] ?? '#';
        $cod_barras  = $resposta_api['payment_options']['bank_slip']['barcode'] ?? '';

        // B. Atualiza a Fatura com os dados finais
        $sql_update = "UPDATE faturas_cora 
                       SET status = 'PENDENTE', cora_id = :cid, link_boleto = :url, linha_digitavel = :bar 
                       WHERE id = :fid";
        $pdo->prepare($sql_update)->execute([
            'cid' => $cora_id,
            'url' => $link_boleto,
            'bar' => $cod_barras,
            'fid' => $id_fatura_db
        ]);

        // C. Vincula os Pedidos (OS) a esta fatura
        // Isso impede que sejam faturados novamente
        foreach ($ids_os_array as $num_pedido) {
            
            // 1. Atualiza a tabela principal base_os
            $sql_os = "UPDATE base_os SET id_fatura_cora = :fid WHERE num_pedido = :np";
            $pdo->prepare($sql_os)->execute(['fid' => $id_fatura_db, 'np' => $num_pedido]);

            // 2. (Opcional) Insere na tabela de itens se você criou ela
            // $sql_item = "INSERT INTO faturas_itens_os (id_fatura, num_pedido_os) VALUES (:fid, :np)";
            // $pdo->prepare($sql_item)->execute(['fid' => $id_fatura_db, 'np' => $num_pedido]);
        }

        // --- TUDO DEU CERTO: EFETIVA NO BANCO ---
        $pdo->commit();

        // 7. Tela de Sucesso
        ?>
        <!DOCTYPE html>
        <html lang="pt-br">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Sucesso - Fatura Gerada</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
            <style>body { background-color: #f4f6f9; display: flex; align-items: center; justify-content: center; height: 100vh; }</style>
        </head>
        <body>
            <div class="card shadow p-4 text-center" style="max-width: 500px;">
                <div style="font-size: 60px; color: #28a745; margin-bottom: 20px;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3 class="mb-3">Fatura Gerada com Sucesso!</h3>
                <p class="text-muted">Os pedidos foram vinculados e o boleto está pronto.</p>
                
                <div class="d-grid gap-2 mt-4">
                    <a href="<?php echo $link_boleto; ?>" target="_blank" class="btn btn-primary btn-lg">
                        <i class="fas fa-print"></i> Visualizar Boleto
                    </a>
                    
                    <a href="https://wa.me/?text=Olá <?php echo urlencode($cliente['nome_cliente']); ?>, segue seu boleto: <?php echo urlencode($link_boleto); ?>" target="_blank" class="btn btn-success">
                        <i class="fab fa-whatsapp"></i> Enviar no WhatsApp
                    </a>

                    <a href="../pages/form-c_receber.php" class="btn btn-outline-secondary mt-2">
                        Voltar para Lista
                    </a>
                </div>
            </div>
        </body>
        </html>
        <?php

    } else {
        // Erro na API (mas não no código)
        throw new Exception("Cora API Error: " . ($resposta_api['error'] ?? 'Erro desconhecido'));
    }

} catch (Exception $e) {
    // --- DEU ERRO: DESFAZ TUDO NO BANCO ---
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    // Mostra erro amigável
    echo '<div style="font-family: sans-serif; padding: 20px; text-align: center; color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; margin: 20px;">';
    echo '<h3>Ocorreu um erro!</h3>';
    echo '<p>Nenhuma cobrança foi gerada.</p>';
    echo '<strong>Detalhe técnico:</strong> ' . $e->getMessage();
    echo '<br><br><a href="javascript:history.back()">Voltar</a>';
    echo '</div>';
}
?>
