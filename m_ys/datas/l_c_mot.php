<?php

include_once __DIR__ . '/../BD/conexao.php';

$usuario = $_SESSION['usuario'];



?>



 <?php



    $incluircadastro1 = $conexao->prepare("DELETE FROM consulta where tabela = 'motorista' and usuario = '$usuario' ");

    $incluircadastro1->execute();


    if (isset($_GET['f_m_s'])) {
        echo "<script>location.href='form_m_servicos_NEW.php';</script>";
    } else {
        echo "<script>location.href='form_cadastro_motorista.php';</script>";
    }
