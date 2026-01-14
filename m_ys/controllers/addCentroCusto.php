<?php 
include_once __DIR__ . '/../BD/conexao.php';
if (!isset($_SESSION)) {

    session_start();
}



 $user = $_SESSION['usuario'];


echo '<br>';
error_reporting(E_ALL);
ini_set('display_errors', 1);


$id_custo = mysqli_escape_string($conexao, $_POST['id_CC']);


$nome_CC = mysqli_escape_string($conexao, $_POST['nome_CC']);




$insert = $conexao->prepare("INSERT INTO CentroCusto(id_custo, tipo_custo, padrao_m, user) VALUES($id_custo, '$nome_CC', 1, '$user')");

$insert->execute() or die($mysqli_error);

echo "<script>location.href='../src/pages/form_cadastro_valores.php';</script>";

?>
<!-- pipipipipipopopopopopipipipipopopopipipopipipipioop
oopooiopopopooipoippiipip -->