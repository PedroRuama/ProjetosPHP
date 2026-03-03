<?php
session_start();
include_once __DIR__ . '/../BD/conexao.php';

header('Content-Type: application/json');

// Segurança: Verifica se o cliente está logado
if (!isset($_SESSION['codigo_cliente'])) {
    echo json_encode(['erro' => 'Sessão inválida ou expirada.']);
    exit;
}

$cod_cliente = mysqli_real_escape_string($conexao, $_SESSION['codigo_cliente']);

// 1. Busca todas as faturas deste cliente
$sql_faturas = "SELECT * FROM faturas_cora WHERE cliente_codigo = '$cod_cliente' ORDER BY id DESC";
$res_faturas = mysqli_query($conexao, $sql_faturas);

$faturas = [];

if ($res_faturas) {
    while ($fat = mysqli_fetch_assoc($res_faturas)) {
        $id_fatura = $fat['id'];
        
        // 2. Busca os detalhes dos pedidos vinculados a esta fatura
        // JOIN com base_os para pegar endereço e data
        $sql_itens = "SELECT 
                        os.num_pedido, 
                        os.Endereco, 
                        os.numero,
                        os.bairro,
                        os.data_entrega, 
                        fi.valor_pedido 
                      FROM faturas_itens_os fi
                      JOIN base_os os ON fi.num_pedido_os = os.num_pedido
                      WHERE fi.id_fatura = '$id_fatura'";
                      
        $res_itens = mysqli_query($conexao, $sql_itens);
        $itens = [];
        
        if ($res_itens) {
            while ($item = mysqli_fetch_assoc($res_itens)) {
                $itens[] = $item;
            }
        }
        
        $fat['itens'] = $itens;
        $fat['qtd_pedidos'] = count($itens);
        $faturas[] = $fat;
    }
}

echo json_encode($faturas);
?>
