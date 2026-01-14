<?php

error_reporting(E_ALL);
ini_alter('display_errors', 1);

include_once __DIR__. ('/../../BD/conexao.php');

$usuario = $_SESSION['usuario'];


    $incluircadastro1 = $conexao->prepare("DELETE FROM consulta where tabela = 'formulario_relatorio' and usuario = '$usuario' ");
    $incluircadastro1->execute();
    // echo "<script>location.href='formulario_relatorio.php' </script>";
    echo "<script>history.go(-1) </script>";
        
?>