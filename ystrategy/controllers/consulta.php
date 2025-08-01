<?php
    include_once 'conexao.php';
    include_once 'chamadas_sql.php';

    $mes_s = $_POST['mes'];
    $ano_s = $_POST['ano'];

    $delete = $conexao->prepare("DELETE FROM consulta WHERE userID = $userID");
    $delete->execute();

    $insert = $conexao->prepare("INSERT INTO consulta(userID, mes, ano) VALUES($userID, $mes_s, $ano_s)");
    $insert->execute();

    echo "<script> location.href='../resumos.php' </script>;";
?>