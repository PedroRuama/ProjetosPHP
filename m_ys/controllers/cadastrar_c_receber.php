<?php

include_once __DIR__ . '/../BD/conexao.php';

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
if (!isset($_GET['mensal'])) {
       $c_r_ped = mysqli_real_escape_string($conexao, $_POST['c_r_ped']);
       // echo "<br>";

       // echo $c_r_cliente = mysqli_real_escape_string($conexao, $_POST['c_r_cliente']);
       // echo "<br>";
       $total = mysqli_real_escape_string($conexao, $_POST['total']);
       $total = str_replace(",", ".", $total);
       // echo "<br>";
       $val_pago = mysqli_real_escape_string($conexao, $_POST['val_pago']);
       $val_pago = str_replace(",", ".", $val_pago);
       // echo "<br>";

       $d_emiss = mysqli_real_escape_string($conexao, $_POST['d_emiss']);
       // echo "<br>";

       $d_venc = mysqli_real_escape_string($conexao, $_POST['d_venc']);
       // echo "<br>";

       $d_pag = mysqli_real_escape_string($conexao, $_POST['d_pag']);
       isset($d_pag) ? : $d_pag = NULL;
       // echo "<br>";
       $identificacao_pagamento = mysqli_real_escape_string($conexao, $_POST['identificacao_pagamento']);
       // echo "<br>";

       $nota = mysqli_real_escape_string($conexao, $_POST['nota']);
       // echo "<br>";

       $acao_n = mysqli_real_escape_string($conexao, $_POST['acao_nota']);
       // echo "<br>";

       $banco = mysqli_real_escape_string($conexao, $_POST['banco']);
       // echo "<br>";

} else {
       echo 'Mensal';
       // echo "<br>";

       $mesesSelecionados = $_POST['mes'] ?? [];

       echo  $stringMeses = implode(", ", $mesesSelecionados);

       // echo "<br>";
       echo $ano = mysqli_real_escape_string($conexao, $_POST['ano']);

       // echo "<br>";
       $data = mysqli_real_escape_string($conexao, $_POST['data']);

       // echo "<br>";
}


$hoje = date('Y,m,d');

$query = "select * from base_valores";

$result = mysqli_query($conexao, $query);

$row = mysqli_num_rows($result);



$query1 = "select * from base_valores ";

$result1 = mysqli_query($conexao, $query1);

$row1 = mysqli_num_rows($result1);



if (isset($_GET['mensal'])) {


       $baixacadastro = $conexao->prepare("UPDATE base_os set valor_pago = valor, status_pagamento = 'SIM', data_pagamento = data_vencimento
       where data_vencimento in (SELECT DISTINCT data_vencimento FROM base_os 
       WHERE EXTRACT(MONTH FROM data_vencimento) in ($stringMeses) 
       AND EXTRACT(YEAR FROM data_entrega) = $ano) AND status_pagamento = 'NÃO'") or die($mysqli_error);

       $baixacadastro->execute();

       echo 'baixas realizadas';
       echo "<script>alert('Baixa realizada com sucesso no(s) mes(es): $stringMeses');</script>";
     
       echo "<script>history.go(-1)</script>";
} else if ($c_r_ped === "") {

       echo "<script>alert('Campo Vazio necessario Informar o pedido');</script>";

       echo "<script>history.go(-1)</script>";
} else {



       switch ($acao_n) {
              case 'Emitir':

                     $incluircadastro = $conexao->prepare("update base_os set valor = '$total', data_emissao = '$d_emiss', data_vencimento = '$d_venc', num_nota = '$nota', identificacao_pagamento = '$identificacao_pagamento' where num_pedido = '$c_r_ped'");

                     $incluircadastro->execute();

                     echo "<script>alert('Cadastro realizado com sucesso');</script>";

                     echo "<script>history.go(-1)</script>";
                     break;


              case 'Baixa':


                     $baixacadastro = $conexao->prepare("update base_os set valor_pago = '$val_pago',status_pagamento = 'SIM', data_pagamento = '$d_pag', identificacao_pagamento = '$identificacao_pagamento', banco = '$banco' where num_pedido = '$c_r_ped'");

                     $baixacadastro->execute();

                     echo "<script>alert('Baixa realizada com sucesso');</script>";

                     echo "<script>history.go(-1)</script>";
                     break;
              case 'Edit_d_emiss':


                     $editcadastro = $conexao->prepare("update base_os set data_emissao = '$d_emiss' where num_pedido = '$c_r_ped'");

                     $editcadastro->execute();

                     echo "<script>alert('Data alterada com sucesso');</script>";

                     echo "<script>history.go(-1)</script>";
                     break;
              case 'Edit_d_venc':


                     $editcadastro = $conexao->prepare("update base_os set data_vencimento = '$d_venc' where num_pedido = '$c_r_ped'");

                     $editcadastro->execute();

                     echo "<script>alert('Data alterada com sucesso');</script>";

                     echo "<script>history.go(-1)</script>";
                     break;
              case 'Edit_d_pag':


                     $editcadastro = $conexao->prepare("update base_os set data_pagamento = '$d_pag' where num_pedido = '$c_r_ped'");

                     $editcadastro->execute();

                     echo "<script>alert('Data alterada com sucesso');</script>";

                     echo "<script>history.go(-1)</script>";
                     break;

              case 'Edit_val_pag':


                     $editcadastro = $conexao->prepare("update base_os set valor_pago = '$val_pago' where num_pedido = '$c_r_ped'");

                     $editcadastro->execute();

                     echo "<script>alert('valor alterado com sucesso');</script>";

                     echo "<script>history.go(-1)</script>";
                     break;

              default:
                     # code...
                     break;
       }
}
