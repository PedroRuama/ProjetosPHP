
<?php
  include_once __DIR__. ('/../../BD/conexao.php');
    $user = $_SESSION['usuario'];



$incluircadastro1 = $conexao->prepare("DELETE FROM consulta where tabela = 'aterro' and usuario = '$user' ");

$incluircadastro1->execute();

echo "<script>history.go(-1)</script>";

?>
