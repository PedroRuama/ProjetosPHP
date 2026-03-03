<?php
session_start();
require_once '../BD/conexao_pdo.php';
require_once '../payments/CoraService.php';

$idFatura = filter_input(INPUT_POST, 'fatura_id', FILTER_SANITIZE_NUMBER_INT);

if (!$idFatura) {
    $_SESSION['msg'] = "<p style='color:red;'>ID inválido.</p>";
    header("Location: ../src/pages/faturas_cora_list.php");
    exit;
}

try {
    // Busca dados da fatura
    $stmt = $pdo->prepare("SELECT * FROM faturas_cora WHERE id = ?");
    $stmt->execute([$idFatura]);
    $fatura = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$fatura) {
        throw new Exception("Fatura não encontrada.");
    }

    if ($fatura['status'] == 'PAGO') {
        throw new Exception("Não é possível cancelar uma fatura já PAGA.");
    }

    // Chama API Cora para cancelar
    $service = new CoraService();
    $resultado = $service->cancelarFatura($fatura['cora_id']);

    if ($resultado['sucesso']) {
        // Atualiza Banco Local
        $pdo->beginTransaction();

        // Muda Status Fatura
        $up = $pdo->prepare("UPDATE faturas_cora SET status = 'CANCELADA' WHERE id = ?");
        $up->execute([$idFatura]);

        // Destrava os pedidos na base_os (Remove 'auto-fat')
        // Primeiro descobre quais são os pedidos
        $stmtItens = $pdo->prepare("SELECT num_pedido_os FROM faturas_itens_os WHERE id_fatura = ?");
        $stmtItens->execute([$idFatura]);
        $idsPedidos = $stmtItens->fetchAll(PDO::FETCH_COLUMN);

        if(!empty($idsPedidos)) {
            $listaIds = implode(',', $idsPedidos);
            // Remove a string 'auto-fat' para que o pedido apareça novamente na lista "A Receber"
            $sqlLibera = "UPDATE base_os SET 
                          identificacao_pagamento = REPLACE(identificacao_pagamento, ' auto-fat', ''),
                          data_emissao = NULL
                          WHERE num_pedido IN ($listaIds)";
            $pdo->query($sqlLibera);
        }

        $pdo->commit();
        $_SESSION['msg'] = "<p style='color:green;'>Fatura cancelada com sucesso!</p>";
    } else {
        throw new Exception("Erro na API Cora: " . ($resultado['msg'] ?? 'Desconhecido'));
    }

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    $_SESSION['msg'] = "<p style='color:red;'>Erro: " . $e->getMessage() . "</p>";
}

header("Location: ../src/pages/faturas_cora_list.php");
exit;

