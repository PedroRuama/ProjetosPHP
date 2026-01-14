<?php
include_once __DIR__ . '/../BD/conexao.php';

header('Content-Type: application/json');

if (isset($_GET['id_pedido'])) {
    $id_pedido = mysqli_real_escape_string($conexao, $_GET['id_pedido']);

    // Mudei para LEFT JOIN.
    // Relaciona base_os.codigo_cliente com base_pagantes.id_cliente_vinculado
    $query = "
        SELECT 
            os.codigo_cliente,
            os.nome_cliente,
            p.id_cliente_vinculado,
            p.nome_pagante, 
            p.cpf_cnpj, 
            p.email_cobranca, 
            p.endereco_cobranca
        FROM base_os os
        LEFT JOIN base_pagantes p ON os.codigo_cliente = p.id_cliente_vinculado
        WHERE os.num_pedido = '$id_pedido'
        LIMIT 1
    ";

    $result = mysqli_query($conexao, $query);

    if ($result && $row = mysqli_fetch_assoc($result)) {
        // Lógica de Inteligência:
        // Se achou na base_pagantes, usa os dados dela.
        // Se NÃO achou (null), usa os dados brutos da OS como sugestão.
        
        $response = [
            "id_cliente_vinculado" => $row['id_cliente_vinculado'] ?? $row['codigo_cliente'],
            "nome_pagante"        => $row['nome_pagante'] ?? $row['nome_cliente'], // Fallback para nome da OS
            "cpf_cnpj"            => $row['cpf_cnpj'] ?? "",
            "email_cobranca"      => $row['email_cobranca'] ?? "",
            "endereco_cobranca"   => $row['endereco_cobranca'] ?? ""
        ];
        
        // Flag para avisar o frontend se é um cadastro novo
        if (empty($row['id_cliente_vinculado'])) {
            $response['aviso'] = "Cliente sem dados de faturamento cadastrados. Preenchendo com nome da OS.";
        }

        echo json_encode($response);

    } else {
        echo json_encode(["erro" => "Pedido nº $id_pedido não encontrado na base_os."]);
    }
} else {
    echo json_encode(["erro" => "Nenhum pedido informado."]);
}
?>
