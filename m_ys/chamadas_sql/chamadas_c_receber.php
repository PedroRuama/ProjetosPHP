<?php



// VISÃO LISTA CONTAS A RECEBER

$sql_lista_contas_a_receber =  mysqli_query($conexao, "SELECT * from base_os order by num_pedido DESC LIMIT 500") or die($mysqli_error);






?>