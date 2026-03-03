<?php



// VISÃO LISTA CONTAS A RECEBER

//$sql_lista_contas_a_receber =  mysqli_query($conexao, "SELECT * from base_os order by num_pedido DESC LIMIT 500") or die($mysqli_error);

// verificação do numero de linhas
if (isset($_GET['limit'])) {
    $novo_limite = intval($_GET['limit']);
    // Validação básica
    if ($novo_limite > 0 && $novo_limite <= 2000) {
        $_SESSION['limite_linhas'] = $novo_limite;
    }
}

// 2. DEPOIS: Define a variável que será usada no SQL baseado na sessão atualizada
if (!isset($_SESSION['limite_linhas'])) {
    $limit_sql = 1500; // alterar para 5 quando em ambiente de desenvolvimento
} else if ($_SESSION['limite_linhas'] > 2000) { // limite máximo pra não  ter excesso
    $limit_sql = 1500;
} else {

    $limit_sql = intval($_SESSION['limite_linhas']);
}

// Trava de segurança extra
if ($limit_sql <= 0) {
    $limit_sql = 50;
}



//NOVA VISÃO PRA PERMITIR FILTRAR PELO PRAZO DO CLIENTE

$sql_lista_contas_a_receber = mysqli_query($conexao, "
    SELECT b.*, c.prazo_cliente 
    FROM base_os b 
    LEFT JOIN base_clientes c ON b.codigo_cliente = c.codigo_cliente 
    ORDER BY b.num_pedido DESC 
    LIMIT $limit_sql
") or die($mysqli_error);





?>
