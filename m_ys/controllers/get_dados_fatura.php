<?php
// Inicia buffer para evitar que warnings do PHP quebrem o JSON
ob_start();

ini_set('display_errors', 0);
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

try {
    // Lógica de inclusão do banco
    $path1 = __DIR__ . '/../BD/conexao.php';

    if (file_exists($path1)) {
        include_once $path1;
    } else {
        throw new Exception("Conexão ao banco de dados não encontrada.");
    }

    if (!isset($conexao)) {
        throw new Exception("A variável de conexão (\$conexao) não está definida.");
    }

    mysqli_set_charset($conexao, "utf8mb4");

    if (isset($_POST['ids_pedidos'])) {
        
        $ids_raw = $_POST['ids_pedidos'];
        // Segurança: Apenas números e vírgulas
        $ids_clean = preg_replace('/[^0-9,]/', '', $ids_raw);
        
        if (empty($ids_clean)) {
            limparBufferEEnviar(json_encode([]));
        }

        $query = "SELECT 
                    base_os.codigo_cliente,
                    base_os.nome_cliente, 
                    base_os.num_pedido, 
                    base_os.cep, 
                    base_os.Endereco, 
                    base_os.numero, 
                    base_os.bairro, 
                    base_os.cidade,
                    base_os.data_entrega, 
                    base_os.valor,
                    base_clientes.prazo_cliente  
                  FROM `base_os` 
                  LEFT JOIN `base_clientes` ON base_os.codigo_cliente = base_clientes.codigo_cliente
                  WHERE base_os.num_pedido IN ($ids_clean) 
                  ORDER BY base_os.nome_cliente ASC, base_os.Endereco ASC";

        $result = mysqli_query($conexao, $query);

        if (!$result) {
            throw new Exception("Erro SQL: " . mysqli_error($conexao));
        }

        $pedidos = [];
        while ($row = $result->fetch_assoc()) {
            $pedidos[] = $row;
        }

        limparBufferEEnviar(json_encode($pedidos));

    } else {
        throw new Exception("Nenhum ID recebido.");
    }

} catch (Exception $e) {
    limparBufferEEnviar(json_encode(["erro" => $e->getMessage()]));
}

function limparBufferEEnviar($jsonString) {
    ob_end_clean(); 
    echo $jsonString;
    exit;
}
?>
