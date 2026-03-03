<?php
include_once __DIR__ . '/../BD/conexao.php';
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

$usuario = mysqli_real_escape_string($conexao, $_SESSION['usuario']);


$data = '';

if (isset($_POST['mes']) && $data == '') {
       // echo 'mes selecionado';
         $mesesSelecionados = $_POST['mes'] ?? [];
       // echo '<br>';
          $stringMeses = implode(", ", $mesesSelecionados);
       // echo '<br>';
        $ano = mysqli_real_escape_string($conexao, $_POST['ano']);
       // echo '<br>';
} else if(isset($_POST['data'])) {
       // echo 'datas especificas';
       // echo '<br>';
        $data = mysqli_real_escape_string($conexao, $_POST['datas']);
       // echo '<br>';
}

// exit();

// fazer um tratamento de erro depois para caso a data ou o mes selecionado sejam iguais o da consuta retorne para pagina com o alert para limpar o filtro)



if ($data != '' && $data != null && !isset($stringMeses)) {

       $incluircadastro1 = $conexao->prepare("DELETE FROM consulta where tabela = 'formulario_relatorio' and usuario = '$usuario' ");
       $incluircadastro1->execute();

       $incluircadastro = $conexao->prepare("INSERT INTO consulta (tabela,usuario,retirada) VALUES ('formulario_relatorio','$usuario','$data')");
       $incluircadastro->execute();
} else if (isset($stringMeses) && $stringMeses != '' && $stringMeses != null) {

       $incluircadastro1 = $conexao->prepare("DELETE FROM consulta where tabela = 'formulario_relatorio' and usuario = '$usuario' ");
       $incluircadastro1->execute();

       $incluircadastro = $conexao->prepare("INSERT INTO consulta (tabela,usuario,mes,ano) VALUES ('formulario_relatorio','$usuario','$stringMeses','$ano')");
       $incluircadastro->execute();
}
// echo "<script>location.href = 'formulario_relatorio.php'</script>";
//  echo "<script>location.href='../src/pages/formulario_relatorio_financias.php';</script>";
header("Location: " . $_SERVER['HTTP_REFERER']);


exit;



// apesar de ebtregar projeto bons o engajamento esta muito baixo, internamente os menbros estão reclamando do marketing 
