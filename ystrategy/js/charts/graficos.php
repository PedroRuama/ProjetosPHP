<?php
header('Content-Type: application/json');

try {
    include_once '../../controllers/chamadas_sql.php';
    
    // Dados para Top 10 Clientes
    $dataCat = [
        'labels' => [],
        'values' => []
    ];

    while ($row = mysqli_fetch_array($CatS_C)) {
        $dataCat['labels'][] = $row['categoria'];
        $dataCat['values'][] = (float)$row['total'];
    }


    $dataRecebimentos = [
        'labels' => [],
        'values' => []
    ];

    while ($row = mysqli_fetch_array($Recebimento_C)) {
        $dataRecebimentos['labels'][] = $row['categoria'];
        $dataRecebimentos['values'][] = (float)$row['total'];
    }

    
    // Verifica se há dados antes de enviar
    if (empty($dataCat['labels'])) {
        throw new Exception("Nenhum dado encontrado para clientes");
    }
    if (empty($dataRecebimentos['labels'])) {
        throw new Exception("Nenhum dado encontrado para clientes");
    }

    echo json_encode([
        'categorias' => $dataCat,
        'recebimentos' => $dataRecebimentos
        
        
    ], JSON_NUMERIC_CHECK);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro no banco de dados: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
?>