<?php
include_once __DIR__ . '/../BD/conexao.php';



$usuario = mysqli_real_escape_string($conexao, $_SESSION['usuario']);

$data = mysqli_real_escape_string($conexao, $_POST['data']);







$incluircadastro1 = $conexao->prepare("DELETE FROM consulta where tabela = 'motorista' and usuario = '$usuario' ");

$incluircadastro1->execute() or die($mysqli_error);;



$incluircadastro = $conexao->prepare("INSERT INTO consulta (tabela,usuario,retirada) VALUES ('motorista','$usuario','$data')");

$incluircadastro->execute() or die($mysqli_error);;


if (isset($_GET['f_m_s'])) {
    echo "<script>location.href='../src/pages/form_m_servicos_NEW.php';</script>";
} else { echo "<script>location.href='../src/pages/form_cadastro_motorista.php';</script>";}
