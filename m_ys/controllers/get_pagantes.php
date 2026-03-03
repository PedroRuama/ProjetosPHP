<?php
// controllers/get_pagantes.php

// 1. Configurações de Erro e Header
ini_set('display_errors', 0); // Oculta erros do PHP na tela (vai para o JSON)
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

include_once __DIR__ . '/../BD/conexao_pdo.php'; 

$response = [
    'status' => 'init',
    'debug'  => [],
    'data'   => []
];

// Função auxiliar de log
function addLog($msg) {
    global $response;
    $response['debug'][] = $msg;
}

try {
    addLog("Iniciando script.");

    if (!isset($_GET['cod_cliente'])) {
        throw new Exception("Parâmetro 'cod_cliente' não informado.");
    }

    $cod_cliente = $_GET['cod_cliente'];
    $cep_pedido_raw = $_GET['cep_pedido'] ?? '00000000';
    $cep_pedido_int = (int) preg_replace('/[^0-9]/', '', $cep_pedido_raw);

    addLog("Cliente: $cod_cliente | CEP Ref: $cep_pedido_int");

    // 1. Tradução: Código -> ID
    $stmtCli = $pdo->prepare("SELECT id, nome_cliente, CPF, email FROM base_clientes WHERE codigo_cliente = :cod LIMIT 1");
    $stmtCli->execute(['cod' => $cod_cliente]);
    $dadosCliente = $stmtCli->fetch(PDO::FETCH_ASSOC);

    $id_real_cliente = $dadosCliente ? $dadosCliente['id'] : null;

    //trecho adicionado para possibilitar o carregamento dos dados
    // do cliente principal no card de faturamento
    $response['cliente_principal'] = $dadosCliente;

    //  Busca Híbrida (ID ou Código) + Email
    //  e inclui endereços dos pagantes no resultado
   
    $sql = "SELECT 
                p.id, 
                p.nome_pagante, 
                p.documento_identidade, 
                p.email_cobranca, 
                e.cep,
                e.rua,
                e.numero,
                e.bairro,
                e.cidade,
                e.estado
            FROM base_pagantes p
            LEFT JOIN base_enderecos_pagantes e ON p.id = e.id_pagante
            WHERE (p.id_cliente_vinculado = :cod_cliente) ";

    $params = ['cod_cliente' => $cod_cliente];
    
    if ($id_real_cliente) {
        $sql .= " OR (p.id_cliente_vinculado = :id_real) ";
        $params['id_real'] = $id_real_cliente;
    }

    $sql .= " AND p.ativo = 1"; 

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    $lista_pagantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    addLog("Encontrados: " . count($lista_pagantes));

    // 3. Ordenação Lógica (CEP)
    if (count($lista_pagantes) > 0) {
        usort($lista_pagantes, function($a, $b) use ($cep_pedido_int) {
            $cepA = (int) preg_replace('/[^0-9]/', '', $a['cep'] ?? '0');
            $cepB = (int) preg_replace('/[^0-9]/', '', $b['cep'] ?? '0');
            $distanciaA = abs($cepA - $cep_pedido_int);
            $distanciaB = abs($cepB - $cep_pedido_int);

            if ($distanciaA == $distanciaB) {
                return strcasecmp($a['nome_pagante'], $b['nome_pagante']);
            }
            return $distanciaA - $distanciaB;
        });
    }

    $response['status'] = 'success';
    $response['data'] = $lista_pagantes;

    echo json_encode($response);

} catch (Exception $e) {
    $response['status'] = 'error';
    $response['message'] = $e->getMessage();
    echo json_encode($response);
}
?>
