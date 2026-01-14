<?php
include_once __DIR__ .  '/../BD/conexao.php';
include_once __DIR__ .  '/../BD/conexao_pdo.php';




// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// echo "<script> console.log('FINANCAS BANCOS') </script>";
if (!isset($_SESSION)) {
    session_start();
}


if (!isset($_SESSION['usuario'])) {

    header("Location: ./index.php");

    exit;
} else {
    $user = $_SESSION['usuario'];
}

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

$s_financas = mysqli_query($conexao, "SELECT * FROM financas_mes WHERE mes = $mes and ano = $ano") or die("MySQL Error: " . $mysqli->Error);
$u_financas = $s_financas->fetch_assoc();
$rows = mysqli_num_rows($s_financas);

if ($rows == 0) {

    $s_financas_ = mysqli_query($conexao, "SELECT * FROM financas_mes WHERE mes = $mes_anterior and ano = $ano_anterior") or die("MySQL Error: " . $mysqli->Error);

    while ($u_financas_ = $s_financas_->fetch_array()) {

        $create_financas = "INSERT INTO financas_mes(user, ano, mes, banco, inicial_amount) VALUES(:user, :ano, :mes, :banco, :inicial_amount)";
        $stmt = $pdo->prepare($create_financas);
        $stmt->execute([
            ':user' => $user,
            ':ano' => $ano,
            ':mes' => $mes,
            ':banco' => $u_financas_['banco'],
            ':inicial_amount' => $u_financas_['saldoAtual_amount']
        ]);
    }

    // echo "Bancos Atualizados com sucesso";
}

// $redutoras = 0;
// $somadoras = 0;
// $val_cats_saida = mysqli_query($conexao, "SELECT Categoria, ROUND(SUM(valor_p), 2) as total FROM `contas_pagar` WHERE EXTRACT(MONTH FROM data_p) = 8 AND EXTRACT(YEAR FROM data_p) = 2025 GROUP BY Categoria");
// while ($Categorias = $val_cats_saida->fetch_assoc()) {
//     $Categoria_infos = mysqli_query($conexao, "SELECT * FROM CategoriaCusto where nome_cat = '" . $Categorias['Categoria'] . "'");
//     $Categoria_infos = $Categoria_infos->fetch_assoc();

//     if ($Categoria_infos['tipo'] == 'redutora') {
//         $redutoras += $Categorias['total'];
//     } else {
//         $somadoras += $Categorias['total'];
//     }
// }
// $total_saida = $redutoras - $somadoras;

// echo "redutoras: " . $redutoras;
// echo "<br>";
// echo "somadoras: " . $somadoras;
// echo "<br>";
// echo "total: " . $total_saida;


$contabilidade_contas = mysqli_query(
    $conexao,
        "WITH entradas AS (
        SELECT
            banco,
            ROUND(SUM(valor_pago), 2) AS total_entrada
        FROM
            base_os
        WHERE
            EXTRACT(MONTH FROM data_pagamento) = $mes
            AND EXTRACT(YEAR FROM data_pagamento) = $ano
        GROUP BY
            banco
    ),
    saidas AS (
        SELECT
            cp.banco,
            ABS(SUM(
                CASE
                    WHEN subcc.tipo = 'redutora' THEN cp.valor_p
                    WHEN subcc.tipo = 'somadora' THEN - cp.valor_p
                    WHEN cc.tipo = 'redutora' THEN cp.valor_p
                    ELSE - cp.valor_p
                END
            )) AS total_saida
        FROM
            contas_pagar cp
        JOIN
            CategoriaCusto cc ON cp.Categoria = cc.nome_cat
        JOIN 
            SubCategoriaCusto subcc ON cp.SubCategoria = subcc.nome_subcat
        WHERE
            EXTRACT(MONTH FROM cp.data_p) = $mes
            AND EXTRACT(YEAR FROM cp.data_p) = $ano
        GROUP BY
            cp.banco
    ),
    juncao_completa AS (
        SELECT 
            e.banco, 
            e.total_entrada, 
            s.total_saida
        FROM 
            entradas e
        LEFT JOIN 
            saidas s ON e.banco = s.banco
        
        UNION

        SELECT 
            s.banco, 
            e.total_entrada, 
            s.total_saida
        FROM 
            entradas e
        RIGHT JOIN 
            saidas s ON e.banco = s.banco
    ),
    saldos_bancos AS (
        SELECT
            banco,
            ROUND(COALESCE(total_entrada, 0), 2) AS entrada,
            ROUND(COALESCE(total_saida, 0), 2) AS saida,
            ROUND(COALESCE(total_entrada, 0) - COALESCE(ABS(total_saida), 0), 2) AS saldo
        FROM
            juncao_completa
        WHERE
            banco IS NOT NULL
    )
    SELECT
        CAST(banco AS VARCHAR(255)) AS banco,
        entrada,
        saida,
        saldo
    FROM
        saldos_bancos
    UNION ALL
    SELECT
        'Total Geral' AS banco,
        SUM(entrada) AS entrada,
        SUM(saida) AS saida,
        SUM(saldo) AS saldo
    FROM
        saldos_bancos
    ORDER BY
        CASE WHEN banco = 'Total Geral' THEN 1 ELSE 0 END, banco;
    "
) or die("MySQL Error: " . $mysqli->Error);



while ($contas_bancos = $contabilidade_contas->fetch_assoc()) {


    $mes_financas = mysqli_query($conexao, "SELECT * FROM financas_mes WHERE banco = '$banco_atual' AND mes = 9 AND ano = 2025") or die("MySQL Error: " . $mysqli->Error);
    $mes_financas_s = $mes_financas->fetch_assoc();


    if ($mes_financas_s) {
        // echo $mes_financas_s['banco'] . ": " . $mes_financas_s['inicial_amount'] . " + " . $contas_bancos['saldo'];
        // echo "<br>";
        // $novo_saldo = $mes_financas_s['inicial_amount'] + $contas_bancos['saldo'];
        $novo_saldo = $mes_financas_s['inicial_amount'] + $contas_bancos['saldo'];

        $update_financas = "UPDATE financas_mes SET total_recebimentos = :entrada, total_gastos = :saida, saldoAtual_amount = :total WHERE banco = :banco AND mes = :mes and ano = :ano";
        $stmt = $pdo->prepare($update_financas);
        $stmt->execute([
            ':entrada' => $contas_bancos['entrada'],
            ':saida' => $contas_bancos['saida'],
            ':total' => $novo_saldo,
            ':banco' => $contas_bancos['banco'],
            ':mes' => $mes,
            ':ano' => $ano
        ]) or die("MySQL Error: " . $mysqli->Error);
        // echo "SUCESSO";
        // echo "<br>";
    } else {

        $saldo_anterior_query = mysqli_query($conexao, "SELECT saldoAtual_amount FROM financas_mes WHERE banco = '" . $banco_atual . "' AND mes = $mes_anterior AND ano = $ano_anterior");
        $saldo_anterior_result = $saldo_anterior_query->fetch_assoc();

        $valor_inicial = $saldo_anterior_result ? $saldo_anterior_result['saldoAtual_amount'] : 0.00;

        $novo_saldo_atual = $valor_inicial + $contas_bancos['saldo'];

        $create_financas = "INSERT INTO financas_mes (user, ano, mes, banco, inicial_amount, total_recebimentos, total_gastos, saldoAtual_amount) VALUES (:user, :ano, :mes, :banco, :inicial_amount, :entrada, :saida, :total)";
        $stmt = $pdo->prepare($create_financas);
        $stmt->execute([
            ':user'           => $user,
            ':ano'            => $ano,
            ':mes'            => $mes,
            ':banco'          => $banco_atual,
            ':inicial_amount' => $valor_inicial,
            ':entrada'        => $contas_bancos['entrada'],
            ':saida'          => $contas_bancos['saida'],
            ':total'          => $novo_saldo_atual
        ]);

        // echo "SUCESSO na criação de: " . $banco_atual . "<br><br>";
    }
}

echo "<script> console.log('controle finanças executado') </script>";
