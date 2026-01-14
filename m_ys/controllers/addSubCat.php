<?php 
include_once __DIR__ . '/../BD/conexao.php';
if (!isset($_SESSION)) {

    session_start();
}



echo $user = $_SESSION['usuario'];


echo '<br>';
error_reporting(E_ALL);
ini_set('display_errors', 1);


echo $id_Cat = mysqli_escape_string($conexao, $_POST['Categoria']);
echo '<br>';
echo $nome_subCat = mysqli_escape_string($conexao, $_POST['nome_subCat']);
echo '<br>';
$id_SubCatSelect_new = mysqli_query($conexao, "SELECT id_subcat FROM SubCategoriaCusto WHERE id_cat = $id_Cat ORDER BY id DESC LIMIT 1") or die($mysqli_error);
$nome_Categoria = mysqli_query($conexao, "SELECT nome_cat FROM CategoriaCusto WHERE id_cat = $id_Cat") or die($mysqli_error);
echo $row_SubCat = mysqli_num_rows($id_SubCatSelect_new);
echo '<br>';
$id_SubCatSelect_new = $id_SubCatSelect_new->fetch_array();
$nome_Categoria = $nome_Categoria->fetch_array();
$nomeCat = $nome_Categoria['nome_cat'];

if ($row_SubCat == 1) {
    
    echo $id_subcat_new = $id_SubCatSelect_new['id_subcat'] + 1;
}else{
    echo $id_subcat_new = $id_Cat +1;
}


$insert = $conexao->prepare("INSERT INTO SubCategoriaCusto (id_cat, id_subcat, user, nome_subcat, categoria, padrao_m) VALUES($id_Cat, $id_subcat_new, '$user', '$nome_subCat', '$nomeCat', 1)");

$insert->execute() or die($mysqli_error);

echo "<script>location.href='../src/pages/form_cadastro_valores.php';</script>";

?>
<!-- pipipipipipopopopopopipipipipopopopipipopipipipioop
oopooiopopopooipoippiipip -->