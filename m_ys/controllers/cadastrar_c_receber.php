<?php

include_once __DIR__ . '/../BD/conexao.php';

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
if (!isset($_GET['mensal']) && !isset($_GET['multi'])) {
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
       isset($d_pag) ?: $d_pag = NULL;
       // echo "<br>";
       $identificacao_pagamento = mysqli_real_escape_string($conexao, $_POST['identificacao_pagamento']);
       // echo "<br>";

       $nota = mysqli_real_escape_string($conexao, $_POST['nota']);
       // echo "<br>";

       $acao_n = mysqli_real_escape_string($conexao, $_POST['acao_nota']);
       // echo "<br>";

       $banco = mysqli_real_escape_string($conexao, $_POST['banco']);
       // echo "<br>";

} elseif (isset($_GET['multi'])) {
       // echo 'Multi';
       // echo "<br>";

       $acao_n = mysqli_real_escape_string($conexao, $_POST['acao_nota']);

       $ids_string = mysqli_real_escape_string($conexao, $_POST['ids_selectReceber']) ?? '';
       $val_string = mysqli_real_escape_string($conexao, $_POST['valPag_selectReceber']) ?? '';
       $dat_string = mysqli_real_escape_string($conexao, $_POST['dataPag_selectReceber']) ?? '';
       $ban_string = mysqli_real_escape_string($conexao, $_POST['bancos_selectReceber']) ?? '';

       // Transforma as strings em ARRAYS do PHP
       $ids_array = explode(",", $ids_string);
       $val_array = explode(",", $val_string);
       $dat_array = explode(",", $dat_string);
       $ban_array = explode(",", $ban_string);
       $TamanhoMulti = count($ids_array);
       // echo "<br>";
       // echo '<pre>';
       // print_r($ids_array);
       // echo '</pre>';
       // echo "<br>";
       // echo '<pre>';
       // print_r($val_array);
       // echo '</pre>';
       // echo "<br>";
       // echo '<pre>';
       // print_r($dat_array);
       // echo '</pre>';
       // echo "<br>";
       // echo '<pre>';
       // print_r($ban_array);
       // echo '</pre>';
       // echo "<br>";


} elseif (isset($_GET['mensal'])) {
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


$hoje = date('Y-m-d');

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

       header("Location: " . $_SERVER['HTTP_REFERER']);
} else if ($c_r_ped === "" && !isset($_GET['multi'])) {

       echo "<script>alert('Campo Vazio necessario Informar o pedido');</script>";

       header("Location: " . $_SERVER['HTTP_REFERER']);
} else {



       switch ($acao_n) {
              case 'Emitir':

                     $incluircadastro = $conexao->prepare("update base_os set valor = '$total', data_emissao = '$d_emiss', data_vencimento = '$d_venc', num_nota = '$nota', identificacao_pagamento = '$identificacao_pagamento' where num_pedido = '$c_r_ped'") or die($mysqli_error);

                     $incluircadastro->execute();

                     echo "<script>alert('Cadastro realizado com sucesso');</script>";

                     header("Location: " . $_SERVER['HTTP_REFERER']);
                     break;


              case 'Baixa':

                     if (isset($_GET['multi'])) {
                            for ($i = 0; $i < $TamanhoMulti; $i++) {
                                   $val_pago = $val_array[$i];
                                   $d_pag = $dat_array[$i];
                                   $banco = $ban_array[$i];
                                   $idMulti = $ids_array[$i];

                                   $baixacadastro = $conexao->prepare("UPDATE base_os set valor_pago = $val_pago, 
                                   data_emissao = CASE 
                                   WHEN data_emissao IS NULL OR data_emissao = '' THEN '$hoje' 
                                   ELSE data_emissao END,status_pagamento = 'SIM', data_pagamento = '$d_pag', identificacao_pagamento = 'Multi Baixa Manual', banco = '$banco' where num_pedido = $idMulti") or die($mysqli_error);
                                   $baixacadastro->execute();
                            }
                            echo "<script>alert('Baixas realizada com sucesso nos $TamanhoMulti pedidos selecionados');</script>";
                     } else {
                            $baixacadastro = $conexao->prepare("UPDATE base_os set valor_pago = '$val_pago',status_pagamento = 'SIM',
                            data_emissao = CASE 
                            WHEN data_emissao IS NULL OR data_emissao = '' THEN '$hoje' 
                            ELSE data_emissao END,
                            data_pagamento = '$d_pag', identificacao_pagamento = '$identificacao_pagamento', banco = '$banco' where num_pedido = '$c_r_ped'") or die($mysqli_error);
                            $baixacadastro->execute();
                            echo "<script>alert('Baixa realizada com sucesso');</script>";
                     }

                     header("Location: " . $_SERVER['HTTP_REFERER']);
                     break;
              case 'Edit_d_emiss':


                     $editcadastro = $conexao->prepare("update base_os set data_emissao = '$d_emiss' where num_pedido = '$c_r_ped'");

                     $editcadastro->execute();

                     echo "<script>alert('Data alterada com sucesso');</script>";

                     header("Location: " . $_SERVER['HTTP_REFERER']);
                     break;
              case 'Edit_d_venc':


                     $editcadastro = $conexao->prepare("update base_os set data_vencimento = '$d_venc' where num_pedido = '$c_r_ped'");

                     $editcadastro->execute();

                     echo "<script>alert('Data alterada com sucesso');</script>";

                     header("Location: " . $_SERVER['HTTP_REFERER']);
                     break;
              case 'Edit_d_pag':


                     $editcadastro = $conexao->prepare("update base_os set data_pagamento = '$d_pag' where num_pedido = '$c_r_ped'");

                     $editcadastro->execute();

                     echo "<script>alert('Data alterada com sucesso');</script>";

                     header("Location: " . $_SERVER['HTTP_REFERER']);
                     break;

              case 'Edit_val_pag':


                     $editcadastro = $conexao->prepare("update base_os set valor_pago = '$val_pago' where num_pedido = '$c_r_ped'");

                     $editcadastro->execute();

                     echo "<script>alert('valor alterado com sucesso');</script>";

                     header("Location: " . $_SERVER['HTTP_REFERER']);
                     break;

              default:
                     # code...
                     break;
       }
}
