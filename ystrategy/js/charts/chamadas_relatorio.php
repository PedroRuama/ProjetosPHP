<?php

include_once '../../conexao.php';

$hoje = date('Y-m-d');

$user = $_SESSION['usuario'];

$sql_consulta_formulario_relatorio  =  mysqli_query($conexao, "select * from consulta where tabela = 'formulario_relatorio' and usuario = '$user'") or die($mysqli_error);

