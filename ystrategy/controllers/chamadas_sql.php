<?php
include("conexao.php");
include("conexao_pdo.php");

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if (!isset($_SESSION)) {
    session_start();
}


if (!isset($_SESSION['user'])) {

    header("Location: ./index.php");

    exit;
} else {
    $user = $_SESSION['user'];
}


$userID = $_SESSION['userID'];
ini_set('date.timezone', 'America/Sao_Paulo');



$ano = date('Y');
$mes = date('m');
$date = $hoje = date('Y-m-d');
$mes_anterior = $mes - 1;
$ano_anterior = $ano;

if ($mes_anterior == 0) {
    $mes_anterior = 12;
    $ano_anterior = $ano - 1;
}

$s_financas = mysqli_query($conexao, "SELECT * FROM financas_mes WHERE userID = $userID and mes = $mes and ano = $ano") or die("MySQL Error: " . $mysqli->Error);
$u_financas = $s_financas->fetch_assoc();
$rows = mysqli_num_rows($s_financas);

if ($rows == 0) {

    $s_financas_ = mysqli_query($conexao, "SELECT * FROM financas_mes WHERE userID = $userID and mes = $mes_anterior and ano = $ano_anterior ") or die("MySQL Error: " . $mysqli->Error);
    $u_financas_ = $s_financas_->fetch_assoc();
    $create_financas = "INSERT INTO financas_mes(userID, ano, mes, inicial_amount) VALUES(:userID, :ano, :mes, :inicial_amount)";
    $stmt = $pdo->prepare($create_financas);

    $stmt->execute([
        ':userID' => $userID,
        ':ano' =>$ano,
        ':mes' => $mes,
        ':inicial_amount' => $u_financas_['saldoAtual_amount']
    ]);    
    


    $s_financas = mysqli_query($conexao, "SELECT * FROM financas_mes WHERE userID = $userID and mes = $mes and ano = $ano") or die("MySQL Error: " . $mysqli->Error);
    $u_financas = $s_financas->fetch_assoc();

    $incluirtransacao = $conexao->prepare("INSERT INTO transacoes(userID, mes_id, categoria_id, categoria, name, amount, data_transacao, tipo) 
    VALUES($userID, " . $u_financas['mes_id'] . ", 25, 'Outros', 'INICIO_NOVO_MES', 0, '$date', 'recebimento')")  or die("MySQL Error: " . $mysqli->error);
    $incluirtransacao->execute();

    echo "<script> location.href = './lancamentos.php' </script>";
}



$s_metas = mysqli_query($conexao, "SELECT * FROM metas WHERE userID = $userID") or die("MySQL Error: " . $mysqli->Error);
$u_metas = $s_financas->fetch_assoc();
// $metas_rows = mysqli_num_rows($s_metas);
$total_guardado = 0.00;
while ($u_metas = mysqli_fetch_array($s_metas)) {
    $total_guardado += $u_metas['atual_amount'];
}


// $saldo = $u_financas['inicial_amount'] + $u_financas['total_recebimentos'] - $u_financas['total_gastos'];


$s_g_hoje = mysqli_query($conexao, "SELECT  SUM(amount) AS gastos_hj FROM transacoes WHERE data_transacao = '$hoje' AND tipo = 'gasto' AND userID = $userID");
$g_hoje = $s_g_hoje->fetch_assoc();

$s_g_semana = mysqli_query($conexao, "SELECT SUM(amount) AS gastos_semana FROM transacoes WHERE 
YEARWEEK(data_transacao) = YEARWEEK(CURDATE()) AND tipo = 'gasto' AND userID = $userID");
$g_semana = $s_g_semana->fetch_assoc();


$sGast = mysqli_query($conexao, "SELECT * from gastos_fixos where userID = $userID");

while ($Gast = $sGast->fetch_assoc()) {
    $d_gastFix = new DateTime("$ano-$mes-" . $Gast['start_date'] . "");
    $hoje = new DateTime();
    $diferenca =  $hoje->diff($d_gastFix);
    if ($diferenca->days <= 5) {
        $setAtive = $conexao->prepare("UPDATE gastos_fixos SET is_active = 1 WHERE gasto_fixo_id = " . $Gast['gasto_fixo_id']);
        $setAtive->execute();
    } else {
        if ($Gast['is_active']) {
            $setAtive = $conexao->prepare("UPDATE gastos_fixos SET is_active = 0 WHERE gasto_fixo_id = " . $Gast['gasto_fixo_id']);
            $setAtive->execute();
        }
    }
}

$CatS = mysqli_query($conexao, "SELECT categoria, SUM(amount) as total FROM transacoes WHERE userID = $userID AND mes_id =" . $u_financas['mes_id'] ." AND tipo = 'gasto' GROUP BY categoria");


$ConsultaS =  mysqli_query($conexao, "SELECT * from consulta WHERE userID = $userID");
$Consulta = $ConsultaS->fetch_assoc();

if (isset($Consulta)) {
    $s_financas_C = mysqli_query($conexao, "SELECT * FROM financas_mes WHERE userID = $userID and mes =".$Consulta['mes'] ." AND ano = ".$Consulta['ano'] ."") or die("MySQL Error: " . $mysqli->Error);
    $u_financas_C = $s_financas_C->fetch_assoc();
    $CatS_C = mysqli_query($conexao, "SELECT categoria, SUM(amount) as total FROM transacoes WHERE userID = $userID AND mes_id =" . $u_financas_C['mes_id'] ." AND tipo = 'gasto' GROUP BY categoria");
    $Recebimento_C = mysqli_query($conexao, "SELECT categoria, SUM(amount) as total FROM transacoes WHERE userID = $userID AND mes_id =" . $u_financas_C['mes_id'] ." AND tipo = 'recebimento' GROUP BY categoria");

}else{

    $u_financas_C = $u_financas;
    $CatS_C = $CatS;
}


$text_mes = [
    1 => 'Janeiro',
    2 => 'Fevereiro',
    3 => 'Março',
    4 => 'Abril',
    5 => 'Maio',
    6 => 'Junho',
    7 => 'Julho',
    8 => 'Agosto',
    9 => 'Setembro',
    10 => 'Outubro',
    11 => 'Novembro',
    12 => 'Dezembro'
];
