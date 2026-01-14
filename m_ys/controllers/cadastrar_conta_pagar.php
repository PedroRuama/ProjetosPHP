<?php

include_once __DIR__ . '/../BD/conexao.php';
include_once __DIR__. '/../BD/conexao_pdo.php';


// error_reporting(E_ALL);
// ini_set('display_errors', 1);


 $id_conta = mysqli_escape_string($conexao, $_POST['id_conta']);
//  '<br>';
 $id_CC = mysqli_escape_string($conexao, $_POST['id_CC']);
//  '<br>';
 $id_Cat = mysqli_escape_string($conexao, $_POST['id_cat']);
//  '<br>';
 $id_SubCat = mysqli_escape_string($conexao, $_POST['id_subcat']);
//  '<br>';

$get_nomes = mysqli_query($conexao, "SELECT CC.tipo_custo, SCAT.categoria, SCAT.nome_subcat 
     from CentroCusto as CC CROSS JOIN SubCategoriaCusto as SCAT WHERE CC.id_custo = $id_CC AND SCAT.id_cat = $id_Cat AND SCAT.id_subcat = $id_SubCat");
if ($get_nomes === false) {
    die("Erro na preparação da consulta SELECT: " . $conexao->error);
}

$get_nomes = $get_nomes->fetch_assoc();

 $get_nomes['tipo_custo'];
//  '<br>';
 $get_nomes['categoria'];
//  '<br>';
  $get_nomes['nome_subcat'];
//  '<br>';


 $data_v = mysqli_escape_string($conexao, $_POST['d_vencimento']);
//  '<br>';
 $data_p = mysqli_escape_string($conexao, $_POST['d_pagamento']);
//  '<br>';
 $valor = mysqli_escape_string($conexao, ($_POST['valor']));
 $data_p = mysqli_escape_string($conexao, $_POST['d_pagamento']);
//  '<br>';
 $valor = str_replace(",", ".", $valor);
//  '<br>';
 $valor_p = mysqli_escape_string($conexao, $_POST['valor_p']);
//  '<br>';
 $valor_p = str_replace(",", ".", $valor_p);
//  '<br>';
 $pago = mysqli_escape_string($conexao, $_POST['pago']);
//  '<br>';
 $pago == 'SIM' ? $pago = 1 : $pago = 0;
//  '<br>';
 $banco = mysqli_escape_string($conexao, $_POST['banco']);
//  '<br>';
 $desc = mysqli_escape_string($conexao, $_POST['desc']);
//  '<br>';
 $responsavel = mysqli_escape_string($conexao, $_POST['responsavel']);
//  '<br>';
 $acao = mysqli_escape_string($conexao, $_POST['acao']);
//  '<br>';

switch ($acao) {
    case 'lancar_baixar':
       
        $insert_new = $pdo->prepare("INSERT INTO contas_pagar (id_custo,id_cat,id_subcat,CentroCusto,Categoria,SubCategoria, data_v ,data_p,valor,valor_p,pago,banco,descricao,responsavel)
        values(:id_CC, :id_cat, :id_subcat, :ntipo_custo, :ncategoria, :nsubcat , :data_v, :data_p, :valor, :valor_p, :pago, :banco, :desc, :responsavel);") or die($mysqli_error);;

        $insert_new->execute([
            ':id_CC' => $id_CC,
            ':id_cat' => $id_Cat,
            ':id_subcat' => $id_SubCat,
            ':ntipo_custo' => $get_nomes['tipo_custo'],
            ':ncategoria' => $get_nomes['categoria'],
            ':nsubcat' => $get_nomes['nome_subcat'],
            ':data_v' => $data_v,
            ':data_p' => $data_p,
            ':valor' => $valor,
            ':valor_p' => $valor_p,
            ':pago' => $pago,
            ':banco' => $banco,
            ':desc' => $desc,
            ':responsavel' => $responsavel

        ]) or die($mysqli_error);
        echo "<script> alert('Despesa cadastrada com sucesso'); location.href='../src/pages/form_cadastro_valores.php' </script>";
        break;


    case 'baixa':
        $query_baixa = "UPDATE contas_pagar SET pago = 1, banco = :b, valor_p = :val_p, data_p = :dt_p where id = :id";
        $exec_baixa = $pdo->prepare($query_baixa);

        $exec_baixa->execute([
            // ':p' => $pago,
            ':b' => $banco,
            ':val_p' => $valor_p,
            ':dt_p' => $data_p,
            ':id' => $id_conta
        ]) or die($mysqli_error);

        echo "<script> alert('Despesa atualizada com sucesso'); location.href='../src/pages/form_cadastro_valores.php' </script>";

        break;
    case 'edit_d_V':
        $query_edit = "UPDATE contas_pagar SET data_v = :dt_v where id = :id";
        $exec_q = $pdo->prepare($query_edit);

        $exec_q->execute([
            ':dt_v' => $data_v,
            ':id' => $id_conta
        ]) or die($mysqli_error);
        echo "<script> alert('Data Vencimento atualizada com sucesso'); location.href='../src/pages/form_cadastro_valores.php' </script>";
        break;

    case 'edit_CC':

        $query_edit = "UPDATE contas_pagar SET id_custo = :id_cc, CentroCusto = :nome where id = :id";
        $exec_q = $pdo->prepare($query_edit);

        $exec_q->execute([
            ':id_cc' => $id_CC,
            ':nome' => $get_nomes['tipo_custo'],
            ':id' => $id_conta
        ]) or die($mysqli_error);
        echo "<script> alert('Centro de Custo atualizado com sucesso'); location.href='../src/pages/form_cadastro_valores.php' </script>";

        break;
    case 'edit_Cat':

        $query_edit = "UPDATE contas_pagar SET id_cat = :id_cat, Categoria = :nome where id = :id";
        $exec_q = $pdo->prepare($query_edit);

        $exec_q->execute([
            ':id_cat' => $id_Cat,
            ':nome' => $get_nomes['categoria'],
            ':id' => $id_conta
        ]) or die($mysqli_error);
        echo "<script> alert('Categoria atualizado com sucesso'); location.href='../src/pages/form_cadastro_valores.php' </script>";

        break;
    case 'edit_SubCat':

        $query_edit = "UPDATE contas_pagar SET id_subcat = :id_subcat, SubCategoria = :nome where id = :id";
        $exec_q = $pdo->prepare($query_edit);

        $exec_q->execute([
            ':id_subcat' => $id_Cat,
            ':nome' => $get_nomes['nome_subcat'],
            ':id' => $id_conta
        ]) or die($mysqli_error);
        echo "<script> alert('Sub-Categoria atualizado com sucesso'); location.href='../src/pages/form_cadastro_valores.php' </script>";

        break;
    case 'edidt_d_p':
        $query_edit = "UPDATE contas_pagar SET data_p = :dt_p where id = :id";
        $exec_q = $pdo->prepare($query_edit);

        $exec_q->execute([
            ':dt_p' => $data_p,
            ':id' => $id_conta
        ]) or die($mysqli_error);

        echo "<script> alert('Data Pagamento atualizada com sucesso'); location.href='../src/pages/form_cadastro_valores.php' </script>";
        break;
    case 'edit_v_p':
        $query_edit = "UPDATE contas_pagar SET valor_p = :vp where id = :id";
        $exec_q = $pdo->prepare($query_edit);

        $exec_q->execute([
            ':vp' => $valor_p,
            ':id' => $id_conta
        ]) or die($mysqli_error);
        echo "<script> alert('Valor pago atualizado com sucesso'); location.href='../src/pages/form_cadastro_valores.php' </script>";

        break;
    case 'edit_banco':
        $query_edit = "UPDATE contas_pagar SET banco = :banco where id = :id";
        $exec_q = $pdo->prepare($query_edit);

        $exec_q->execute([
            ':banco' => $banco,
            ':id' => $id_conta
        ]) or die($mysqli_error);

        echo "<script> alert('Banco atualizado com sucesso'); location.href='../src/pages/form_cadastro_valores.php' </script>";
        break;
    case 'edit_responsavel':
        $query_edit = "UPDATE contas_pagar SET responsalvel = :respon where id = :id";
        $exec_q = $pdo->prepare($query_edit);

        $exec_q->execute([
            ':respon' => $responsavel,
            ':id' => $id_conta
        ]) or die($mysqli_error);

        echo "<script> alert('Responsavel atualizado com sucesso'); location.href='../src/pages/form_cadastro_valores.php' </script>";
        break;
    case 'excluir':
        $query_edit = "DELETE FROM contas_pagar where id = :id";
        $exec_q = $pdo->prepare($query_edit);

        $exec_q->execute([
            ':id' => $id_conta
        ]) or die($mysqli_error);

        echo "<script> alert('Desesa excluida com sucesso'); location.href='../src/pages/form_cadastro_valores.php' </script>";
        break;
    default:

        break;
}

echo "<script> location.href='../src/pages/form_cadastro_valores.php'</script>";
