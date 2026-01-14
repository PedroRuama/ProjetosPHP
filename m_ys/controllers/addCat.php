<?php 
include_once __DIR__ . '/../BD/conexao.php';

if (!isset($_SESSION)) {

    session_start();
}


$user = $_SESSION['usuario'];


// echo '<br>';
// error_reporting(E_ALL);
// ini_set('display_errors', 1);


 $id_Cat = mysqli_escape_string($conexao, $_POST['id_Cat']);
// echo '<br>';
$nome_Cat = mysqli_escape_string($conexao, $_POST['nome_Cat']);

// echo '<br>';
$tipo_Cat = mysqli_escape_string($conexao, $_POST['tipo_Cat']);
// echo '<br>';



$insert = $conexao->prepare("INSERT INTO CategoriaCusto (id_cat, user, nome_cat, tipo, padrao_m) VALUES($id_Cat, '$user', '$nome_Cat', '$tipo_Cat', 1)");

$insert->execute() or die($mysqli_error);

echo "<script>location.href='../src/pages/form_cadastro_valores.php';</script>";

?>
<!-- pipipipipipopopopopopipipipipopopopipipopipipipioop
oopooiopopopooipoippiipip -->