<?php
//  error_reporting(E_ALL);
//  ini_set('display_errors', 1);
// echo "<script> console.log('chamadas_relatorios'); </script>";

include_once __DIR__ . '/../BD/conexao.php';
include_once __DIR__ . '/../BD/conexao_pdo.php';


if (!isset($_SESSION)) {
    session_start();
}


if (!isset($_SESSION['usuario'])) {

    header("Location: ../index.php");

    exit;
} else {
    $user = $_SESSION['usuario'];
}





$hoje = date('Y-m-d');
$ano = date('Y');
$mes = date('m');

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


$user = $_SESSION['usuario'];

$sql_consulta_formulario_relatorio  =  mysqli_query($conexao, "select * from consulta where tabela = 'formulario_relatorio' and usuario = '$user'") or die($mysqli_error);
$anos_registros = mysqli_query($conexao, 'SELECT ano FROM `financas_mes` GROUP BY ano DESC');
while ($resultado_consulta_formulario_relatorio = $sql_consulta_formulario_relatorio->fetch_assoc()) {

    $D_R_R_C_F_R = $resultado_consulta_formulario_relatorio['retirada'];

    if (isset($resultado_consulta_formulario_relatorio['mes'])) {
        $meses_consulta_r = $resultado_consulta_formulario_relatorio['mes'];
        $ano_consulta_r = $resultado_consulta_formulario_relatorio['ano'];
    }

    if ($D_R_R_C_F_R == null) {

        $D_R_R_C_F_R1 = $D_R_R_C_F_R;
    } else {

        $D_R_R_C_F_R1 = "'" . $D_R_R_C_F_R . "'";
    }
}


if (isset($D_R_R_C_F_R1)) {

    $sql_consulta_formulario_relatorio_menor  =  mysqli_query($conexao, "select * from base_os where data_entrega in ($D_R_R_C_F_R1) order by data_entrega limit 1") or die($mysqli_error);

    while ($resultado_consulta_formulario_relatorio_menor = $sql_consulta_formulario_relatorio_menor->fetch_assoc()) {

        $D_R_R_C_F_R_M = $resultado_consulta_formulario_relatorio_menor['data_entrega'];



        if ($D_R_R_C_F_R_M == null) {

            $D_R_R_C_F_R_M1 = $D_R_R_C_F_R_M;
        } else {

            $D_R_R_C_F_R_M1 = "'" . $D_R_R_C_F_R_M . "'";
        }
    }
}

// echo $D_R_R_C_F_R_M1 == null ? 'null' : 'não';

// if (isset($meses_consulta_r) && $meses_consulta_r != ""){
//     echo "setado =>" . $meses_consulta_r ;
//     echo " =>" . $ano_consulta_r ;
// }else{
//     echo 'não setado';
// }


if (isset($D_R_R_C_F_R1)) {


    $array_datas = explode(',', $D_R_R_C_F_R1);

    // Variável que vai guardar a parte do "WHERE"
    $condicao_where = "";
    $oneDate = 0;
    $dias_vetor = explode(',', $D_R_R_C_F_R1);
    $qnt_dias = count($dias_vetor);



    if (count($array_datas) == 1) {
        // === CENÁRIO 1: APENAS UMA DATA (Lógica Acumulada) ===

        // Remove aspas e espaços para pegar a data limpa (ex: 2025-11-22)
        $data_final = trim($array_datas[0], " '");

        // Descobre o dia 01 daquele mês e ano
        $data_inicial = date('Y-m-01', strtotime($data_final));

        // Monta o SQL pegando do dia 01 até a data escolhida
        $condicao_where = "BETWEEN '$data_inicial' AND '$data_final'";

        // OBS: Se quiser usar BETWEEN: "data_p BETWEEN '$data_inicial' AND '$data_final'"

        $oneDate = 1;
        $one_mes = date('m', strtotime($data_final));
        $one_ano = date('Y', strtotime($data_final));
    } else {
        // === CENÁRIO 2: VÁRIAS DATAS (Lógica Específica) ===
        $condicao_where = "IN ($D_R_R_C_F_R1)";
    }



    $top10cliente =  mysqli_query($conexao, "SELECT `nome_cliente`,COUNT(`num_pedido`) as caçambas FROM `base_os` WHERE data_entrega $condicao_where and status <> 'entregar' GROUP BY nome_cliente order by caçambas DESC LIMIT 10") or die($mysqli_error);

    $top10valor =  mysqli_query($conexao, "SELECT `nome_cliente`,sum(`valor`) as valor FROM `base_os` WHERE data_entrega $condicao_where and status <> 'entregar' GROUP BY nome_cliente order by valor DESC LIMIT 10") or die($mysqli_error);

    $resumos_pedido =  mysqli_query($conexao, "SELECT count(`num_pedido`) as caçamba, sum(valor) as valor FROM `base_os` WHERE data_entrega $condicao_where") or die($mysqli_error);

    $relatorio_motorista =  mysqli_query($conexao, "SELECT `Motorista_retirada`,count(`num_pedido`) as qtde, sum(valor) as valor FROM `base_os` where data_entrega $condicao_where and status  = 'retirado' GROUP BY Motorista_retirada") or die($mysqli_error);

    $relatorio_cacambas_em_obra_periodo = mysqli_query($conexao, "SELECT COUNT(aterro) as c FROM `base_os` WHERE aterro = 'EM_OBRA' and data_entrega $condicao_where") or die($mysqli_error);

    $is_sem_filtro = false;

    $relatorio_valor_cacambas_em_obra = mysqli_query($conexao, "SELECT SUM(valor) AS valor_em_obra FROM base_os WHERE aterro = 'EM_OBRA' AND data_entrega $condicao_where") or die($mysqli_error);

    $relatorio_Novos_clientes_periodo = mysqli_query($conexao, "
        SELECT *, COUNT(codigo_cliente) as cliente
            FROM (
                SELECT codigo_cliente, MIN(data_entrega) as data_primeira_compra
                    FROM base_os
                    GROUP BY codigo_cliente
            ) as primeira_compra_clientes
            WHERE data_primeira_compra $condicao_where;
") or die($mysqli_error);
    // and codigo_cliente not in (select codigo_cliente from base_os where data_entrega < $D_R_R_C_F_R_M1)

    $relatorio_clientes_periodo = mysqli_query($conexao, "select count(codigo_cliente) as cliente from `base_clientes` where codigo_cliente in (select codigo_cliente from base_os where data_entrega $condicao_where and status <> 'entregar') ") or die($mysqli_error);

    $relatorio_valores_pagamento_periodo = mysqli_query($conexao, "SELECT sum(`valor_pago`) as pago,(select sum(`valor_pago`) from `base_os` where `data_pagamento`>`data_vencimento` and data_entrega $condicao_where) as inadimplente FROM `base_os` WHERE data_entrega $condicao_where ") or die($mysqli_error);

    $relatorio_cliente_pagamento_periodo = mysqli_query($conexao, "SELECT count(codigo_cliente) as cliente, (select count(codigo_cliente) from base_os where valor_pago > 0 and data_pagamento > data_vencimento and data_entrega $condicao_where) as inadimplentes FROM `base_clientes` WHERE `codigo_cliente` in (select codigo_cliente from base_os where valor_pago > 0 and data_entrega $condicao_where) ") or die($mysqli_error);

    // consulta precisa incluir a condicao_where
    $relatorio_gastos_filtro = mysqli_query($conexao, "
        SELECT
            ROUND(COALESCE(SUM(
                CASE
                    WHEN subcc.tipo = 'redutora' THEN cp.valor_p
                    WHEN subcc.tipo = 'somadora' THEN - cp.valor_p
                    WHEN cc.tipo = 'redutora' THEN cp.valor_p
                    ELSE - cp.valor_p
                END
            ), 0), 2) AS total_geral_saidas
        FROM
            contas_pagar cp
        JOIN
            CategoriaCusto cc ON cp.Categoria = cc.nome_cat
        JOIN 
            SubCategoriaCusto subcc ON cp.SubCategoria = subcc.nome_subcat
        WHERE
            cp.data_p $condicao_where
            AND cp.banco IN (
                SELECT banco 
                FROM financas_mes fm 
                WHERE fm.banco = cp.banco
                    AND fm.mes = EXTRACT(MONTH FROM cp.data_p)
                    AND fm.ano = EXTRACT(YEAR FROM cp.data_p)
            );
    ") or die($mysqli_error);

    $variavel_total = 0;

    while ($valor_teste_gastos = $relatorio_gastos_filtro->fetch_assoc()) {
        $variavel_total += $valor_teste_gastos['total_geral_saidas'];
    }
    // echo $variavel_total;


    $bruto_deducao = mysqli_query($conexao, "SELECT ROUND(SUM(valor_pago), 2) as fat_bruto, ROUND((sum(valor_pago)) - sum(valor), 2)  as deducao_fat FROM `base_os` WHERE data_pagamento $condicao_where");
    $bruto_deducao = $bruto_deducao->fetch_assoc();

    $SubCats = mysqli_query($conexao, "SELECT Categoria, SubCategoria, ROUND(SUM(valor_p), 2) as total FROM contas_pagar WHERE data_p $condicao_where GROUP BY SubCategoria");
    // 1. Quebra a string em um array para podermos contar


    $contabilidade_contas_r = mysqli_query(
        $conexao,
        "WITH entradas AS (
        SELECT
            banco,
            ROUND(SUM(valor_pago), 2) AS total_entrada
        FROM
            base_os
        WHERE
           data_pagamento $condicao_where
        GROUP BY
            banco
    ),
    saidas AS (
        SELECT
            cp.banco,
            SUM(
                CASE
                    WHEN subcc.tipo = 'redutora' THEN cp.valor_p
                    WHEN subcc.tipo = 'somadora' THEN - cp.valor_p
                    WHEN cc.tipo = 'redutora' THEN cp.valor_p
                    ELSE - cp.valor_p
                END
            ) AS total_saida
        FROM
            contas_pagar cp
        JOIN
            CategoriaCusto cc ON cp.Categoria = cc.nome_cat
        JOIN 
            SubCategoriaCusto subcc ON cp.SubCategoria = subcc.nome_subcat
        WHERE
            cp.data_p $condicao_where
           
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
            ROUND(COALESCE(total_entrada, 0) - COALESCE(total_saida, 0), 2) AS saldo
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



    $ValByCat = mysqli_query($conexao, "SELECT Categoria, ROUND(SUM(valor_p), 2) as total FROM `contas_pagar` WHERE data_p $condicao_where GROUP BY Categoria");
    while ($Categorias = $ValByCat->fetch_assoc()) {
        switch ($Categorias['Categoria']) {
            case 'DEDUÇÕES FATURAMENTO':
                $DeducoesFatoramento = $Categorias['total'];

                break;
            case 'CUSTO':
                $Custo = $Categorias['total'];

                break;
            case 'IMPOSTO':
                $Imposto = $Categorias['total'];

                break;

            case 'DESPESA FIXA':
                $DespesaFixa = $Categorias['total'];

                break;
            case 'DESPESA VARIÁVEL':
                $DespesaVariavel = $Categorias['total'];

                break;
            case 'CUSTOS C/ INVESTIMENTOS':
                $CustoInvestimentos = $Categorias['total'];

                break;
            case 'DESPESA FINANCEIRA':
                $DespesaFinanceira = $Categorias['total'];

                break;
            case 'OUTRAS RECEITAS':
                $OutrasReceitas = $Categorias['total'];

                break;

            case 'RECEITA FINANCEIRA':
                $ReceitaFinanceira = $Categorias['total'];

                break;

            case 'BÔNUS/DIVIDENDOS':
                $BonusDividendos = $Categorias['total'];

                break;
            case 'PAGAMENTOS NÃO RECORRENTES':
                $PagsNaoRecorrentes = $Categorias['total'];

                break;
            case 'ENTRADA/SAIDA CAIXA':
                $SubCats->data_seek(0);
                while ($SubCats_E_S = $SubCats->fetch_assoc()) {

                    if ($SubCats_E_S['SubCategoria'] == 'ENTRADA CAIXA MESMA TITULARIDADE') {
                        $EntradaCaixa_msm = +$SubCats_E_S['total'];
                    } else if ($SubCats_E_S['SubCategoria'] == 'SAÍDE CAIXA MESMA TITULARIDADE') {
                        $SaidaCaixa_msm = +$SubCats_E_S['total'];
                    }
                }
                $EntradaSaidaCaixa = $EntradaCaixa_msm - $SaidaCaixa_msm;
                break;

            default:
                # code...
                break;
        }
    }


    $FatBruto =  $bruto_deducao['fat_bruto'] ? $bruto_deducao['fat_bruto'] : 0;
} else if (isset($meses_consulta_r) && $meses_consulta_r != "") {
    $oneDate = 0;
    $meses_vetor = explode(',', $meses_consulta_r);
    $qnt_meses = count($meses_vetor);

    if ($qnt_meses == 1) {
        $oneDate = 1;
        $one_mes = $meses_vetor[0];
        $one_ano = $ano_consulta_r;
    }



    $top10cliente =  mysqli_query($conexao, "SELECT `nome_cliente`,COUNT(`num_pedido`) as caçambas FROM `base_os` WHERE data_entrega in (
    SELECT DISTINCT data_entrega 
    FROM base_os 
    WHERE EXTRACT(MONTH FROM data_entrega) in ($meses_consulta_r) 
    AND EXTRACT(YEAR FROM data_entrega) = $ano_consulta_r) and status <> 'entregar' GROUP BY nome_cliente order by caçambas DESC LIMIT 10") or die($mysqli_error);

    $top10valor =  mysqli_query($conexao, "SELECT `nome_cliente`,sum(`valor`) as valor FROM `base_os` WHERE data_entrega in (SELECT DISTINCT data_entrega 
    FROM base_os 
    WHERE EXTRACT(MONTH FROM data_entrega) in ($meses_consulta_r) 
    AND EXTRACT(YEAR FROM data_entrega) = $ano_consulta_r) and status <> 'entregar' GROUP BY nome_cliente order by valor DESC LIMIT 10") or die($mysqli_error);

    $resumos_pedido =  mysqli_query($conexao, "SELECT count(num_pedido) as caçamba, sum(valor) as valor FROM `base_os` WHERE EXTRACT(MONTH FROM data_entrega) in ($meses_consulta_r) AND EXTRACT(YEAR FROM data_entrega) = $ano_consulta_r") or die($mysqli_error);

    $relatorio_motorista =  mysqli_query($conexao, "SELECT `Motorista_retirada`,count(`num_pedido`) as qtde, sum(valor) as valor FROM `base_os` where data_entrega in (SELECT DISTINCT data_entrega 
    FROM base_os 
    WHERE EXTRACT(MONTH FROM data_entrega) in ($meses_consulta_r) 
    AND EXTRACT(YEAR FROM data_entrega) = $ano_consulta_r) and status  = 'retirado' GROUP BY Motorista_retirada") or die($mysqli_error);

    $relatorio_cacambas_em_obra_periodo  =  mysqli_query($conexao, "SELECT COUNT(aterro) as c FROM `base_os` WHERE aterro = 'EM_OBRA' AND EXTRACT(MONTH FROM data_entrega) in ($meses_consulta_r)  AND EXTRACT(YEAR FROM data_entrega) = $ano_consulta_r") or die($mysqli_error);

    $is_sem_filtro = false;

    $relatorio_valor_cacambas_em_obra = mysqli_query($conexao, "
        SELECT SUM(valor) AS valor_em_obra FROM base_os
            WHERE aterro = 'EM_OBRA'
            AND EXTRACT(MONTH FROM data_entrega) IN ($meses_consulta_r)
            AND EXTRACT(YEAR FROM data_entrega) = $ano_consulta_r
    ") or die($mysqli_error);

    $relatorio_Novos_clientes_periodo = mysqli_query($conexao, "
        SELECT COUNT(codigo_cliente) as cliente
            FROM (
                SELECT codigo_cliente, MIN(data_entrega) as data_primeira_compra
                    FROM base_os
                    GROUP BY codigo_cliente
            ) as primeira_compra_clientes
            WHERE EXTRACT(MONTH FROM data_primeira_compra) IN ($meses_consulta_r)
            AND EXTRACT(YEAR FROM data_primeira_compra) = $ano_consulta_r
") or die($mysqli_error);
    // and codigo_cliente not in (select codigo_cliente from base_os where data_entrega < $D_R_R_C_F_R_M1)

    $relatorio_clientes_periodo = mysqli_query($conexao, "SELECT COUNT(codigo_cliente) as cliente FROM `base_clientes` where codigo_cliente in (select codigo_cliente from base_os where data_entrega in (SELECT DISTINCT data_entrega 
    FROM base_os 
    WHERE EXTRACT(MONTH FROM data_entrega) in ($meses_consulta_r) 
    AND EXTRACT(YEAR FROM data_entrega) = $ano_consulta_r) and status <> 'entregar') ") or die($mysqli_error);

    $relatorio_valores_pagamento_periodo = mysqli_query($conexao, "SELECT sum(`valor_pago`) as pago,(select sum(`valor_pago`) from `base_os` where `data_pagamento`>`data_vencimento` and data_entrega in (SELECT DISTINCT data_entrega 
    FROM base_os 
    WHERE EXTRACT(MONTH FROM data_entrega) in ($meses_consulta_r) 
    AND EXTRACT(YEAR FROM data_entrega) = $ano_consulta_r)) as inadimplente FROM `base_os` WHERE data_entrega in (SELECT DISTINCT data_entrega 
    FROM base_os 
    WHERE EXTRACT(MONTH FROM data_entrega) in ($meses_consulta_r) 
    AND EXTRACT(YEAR FROM data_entrega) = $ano_consulta_r) ") or die($mysqli_error);

    $relatorio_cliente_pagamento_periodo = mysqli_query($conexao, "SELECT count(codigo_cliente) as cliente, (select count(codigo_cliente) from base_os where valor_pago > 0 and data_pagamento > data_vencimento and data_entrega in (SELECT DISTINCT data_entrega 
    FROM base_os 
    WHERE EXTRACT(MONTH FROM data_entrega) in ($meses_consulta_r) 
    AND EXTRACT(YEAR FROM data_entrega) = $ano_consulta_r)) as inadimplentes FROM `base_clientes` WHERE `codigo_cliente` in (select codigo_cliente from base_os where valor_pago > 0 and data_entrega in (SELECT DISTINCT data_entrega 
    FROM base_os 
    WHERE EXTRACT(MONTH FROM data_entrega) in ($meses_consulta_r) 
    AND EXTRACT(YEAR FROM data_entrega) = $ano_consulta_r)) ") or die($mysqli_error);

    // consulta corrigida
    $relatorio_gastos_filtro = mysqli_query($conexao, "
        SELECT
            ROUND(COALESCE(SUM(
                CASE
                    WHEN subcc.tipo = 'redutora' THEN cp.valor_p
                    WHEN subcc.tipo = 'somadora' THEN - cp.valor_p
                    WHEN cc.tipo = 'redutora' THEN cp.valor_p
                    ELSE - cp.valor_p
                END
            ), 0), 2) AS total_geral_saidas
        FROM
            contas_pagar cp
        JOIN
            CategoriaCusto cc ON cp.Categoria = cc.nome_cat
        JOIN 
            SubCategoriaCusto subcc ON cp.SubCategoria = subcc.nome_subcat
        WHERE
            EXTRACT(MONTH FROM cp.data_p) IN ($meses_consulta_r)
            AND EXTRACT(YEAR FROM cp.data_p) = $ano_consulta_r
            AND cp.banco IN (
                SELECT banco 
                FROM financas_mes 
                WHERE mes IN ($meses_consulta_r) 
                AND ano = $ano_consulta_r
            );
    ") or die($mysqli_error);

    $variavel_total = 0;

    while ($valor_teste_gastos = $relatorio_gastos_filtro->fetch_assoc()) {
        $variavel_total += $valor_teste_gastos['total_geral_saidas'];
    }
    // echo $variavel_total;


    $bruto_deducao = mysqli_query($conexao, "SELECT ROUND(SUM(valor_pago), 2) as fat_bruto, ROUND((sum(valor_pago)) - sum(valor), 2)  as deducao_fat FROM `base_os` WHERE data_pagamento in (SELECT DISTINCT data_pagamento 
    FROM base_os 
    WHERE EXTRACT(MONTH FROM data_pagamento) in ($meses_consulta_r) 
    AND EXTRACT(YEAR FROM data_pagamento) = $ano_consulta_r) ") or die($mysqli_error);
    $bruto_deducao = $bruto_deducao->fetch_assoc();


    $SubCats = mysqli_query($conexao, "SELECT Categoria, SubCategoria, ROUND(SUM(valor_p), 2) as total FROM contas_pagar WHERE data_p in (SELECT DISTINCT data_p 
        FROM `contas_pagar`
        WHERE EXTRACT(MONTH FROM data_p) in ($meses_consulta_r) 
        AND EXTRACT(YEAR FROM data_p) = $ano_consulta_r) GROUP BY SubCategoria") or die($mysqli_error);


    $ValByCat = mysqli_query($conexao, "SELECT Categoria, ROUND(SUM(valor_p), 2) as total FROM `contas_pagar` WHERE data_p in (SELECT DISTINCT data_p 
    FROM `contas_pagar`
    WHERE EXTRACT(MONTH FROM data_p) in ($meses_consulta_r) 
    AND EXTRACT(YEAR FROM data_p) = $ano_consulta_r) GROUP BY Categoria") or die($mysqli_error);

    while ($Categorias = $ValByCat->fetch_assoc()) {
        switch ($Categorias['Categoria']) {
            case 'DEDUÇÕES FATURAMENTO':
                $DeducoesFatoramento = $Categorias['total'];

                break;
            case 'CUSTO':
                $Custo = $Categorias['total'];

                break;
            case 'IMPOSTO':
                $Imposto = $Categorias['total'];

                break;

            case 'DESPESA FIXA':
                $DespesaFixa = $Categorias['total'];

                break;
            case 'DESPESA VARIÁVEL':
                $DespesaVariavel = $Categorias['total'];

                break;
            case 'CUSTOS C/ INVESTIMENTOS':
                $CustoInvestimentos = $Categorias['total'];

                break;
            case 'DESPESA FINANCEIRA':
                $DespesaFinanceira = $Categorias['total'];

                break;
            case 'OUTRAS RECEITAS':
                $OutrasReceitas = $Categorias['total'];

                break;

            case 'RECEITA FINANCEIRA':
                $ReceitaFinanceira = $Categorias['total'];

                break;
            case 'BÔNUS/DIVIDENDOS':
                $BonusDividendos = $Categorias['total'];

                break;
            case 'PAGAMENTOS NÃO RECORRENTES':
                $PagsNaoRecorrentes = $Categorias['total'];

                break;
            case 'ENTRADA/SAIDA CAIXA':

                $SubCats->data_seek(0);
                while ($SubCats_E_S = $SubCats->fetch_assoc()) {

                    if ($SubCats_E_S['SubCategoria'] == 'ENTRADA CAIXA MESMA TITULARIDADE') {
                        $EntradaCaixa_msm = +$SubCats_E_S['total'];
                    } else if ($SubCats_E_S['SubCategoria'] == 'SAÍDE CAIXA MESMA TITULARIDADE') {
                        $SaidaCaixa_msm = +$SubCats_E_S['total'];
                    }
                }
                $EntradaSaidaCaixa = $EntradaCaixa_msm - $SaidaCaixa_msm;
                break;

            default:
                # code...
                break;
        }
    }

    $FatBruto =  $bruto_deducao['fat_bruto'] ? $bruto_deducao['fat_bruto'] : 0;



    $contabilidade_contas_r = mysqli_query(
        $conexao,
        "WITH entradas AS (
    SELECT
        banco,
        ROUND(SUM(valor_pago), 2) AS total_entrada
    FROM
        base_os
    WHERE
        EXTRACT(MONTH FROM data_pagamento) IN ($meses_consulta_r)
        AND EXTRACT(YEAR FROM data_pagamento) = $ano_consulta_r
    GROUP BY
        banco
    ),
    saidas AS (
        SELECT
            cp.banco,
            SUM(
                CASE
                    WHEN subcc.tipo = 'redutora' THEN cp.valor_p
                    WHEN subcc.tipo = 'somadora' THEN - cp.valor_p
                    WHEN cc.tipo = 'redutora' THEN cp.valor_p
                    ELSE - cp.valor_p
                END
            ) AS total_saida
        FROM
            contas_pagar cp
        JOIN
            CategoriaCusto cc ON cp.Categoria = cc.nome_cat
        JOIN 
            SubCategoriaCusto subcc ON cp.SubCategoria = subcc.nome_subcat
        WHERE
            EXTRACT(MONTH FROM cp.data_p) IN ($meses_consulta_r)
            AND EXTRACT(YEAR FROM cp.data_p) = $ano_consulta_r
        GROUP BY
            cp.banco
    ),
    -- NOVA CTE: Busca bancos ativos em QUALQUER um dos meses selecionados
    bancos_do_periodo AS (
        SELECT DISTINCT 
            banco 
        FROM 
            financas_mes 
        WHERE 
            mes IN ($meses_consulta_r) 
            AND ano = $ano_consulta_r
    ),
    saldos_bancos AS (
        SELECT
            bp.banco,
            ROUND(COALESCE(e.total_entrada, 0), 2) AS entrada,
            ROUND(COALESCE(s.total_saida, 0), 2) AS saida,
            ROUND(COALESCE(e.total_entrada, 0) - COALESCE(s.total_saida, 0), 2) AS saldo
        FROM
            bancos_do_periodo bp
        LEFT JOIN
            entradas e ON bp.banco = e.banco
        LEFT JOIN
            saidas s ON bp.banco = s.banco
    )
    SELECT
        CAST(banco AS VARCHAR(255)) AS banco,
        entrada,
        saida,
        saldo
    FROM
        saldos_bancos
    ORDER BY
        banco;"
    ) or die("MySQL Error: " . $mysqli->Error);
} else {

    $top10cliente =  mysqli_query($conexao, "SELECT `nome_cliente`, COUNT(`num_pedido`) as caçambas FROM `base_os` WHERE data_entrega = '$hoje' and status <> 'entregar' GROUP BY nome_cliente order by caçambas DESC LIMIT 10") or die($mysqli_error);

    $top10valor =  mysqli_query($conexao, "SELECT `nome_cliente`,sum(`valor`) as valor FROM `base_os` WHERE data_entrega = '$hoje' and status <> 'entregar' GROUP BY nome_cliente order by valor DESC LIMIT 10") or die($mysqli_error);

    $resumos_pedido =  mysqli_query($conexao, "SELECT count(`num_pedido`) as caçamba, sum(valor) as valor FROM `base_os` WHERE data_entrega = '$hoje'") or die($mysqli_error);

    $relatorio_motorista =  mysqli_query($conexao, "SELECT `Motorista_retirada`,count(`num_pedido`) as qtde, sum(valor) as valor FROM `base_os` WHERE data_entrega = '$hoje' and status = 'retirado' GROUP BY Motorista_retirada") or die($mysqli_error);

    $relatorio_cacambas_em_obra_periodo  = mysqli_query($conexao, "SELECT COUNT(aterro) as c FROM `base_os` WHERE aterro = 'EM_OBRA'") or die($mysqli_error);

    $is_sem_filtro = true;

    $relatorio_valor_cacambas_em_obra = mysqli_query($conexao, "SELECT SUM(valor) AS valor_em_obra FROM base_os WHERE aterro = 'EM_OBRA'") or die($mysqli_error);

    $relatorio_Novos_clientes_periodo = mysqli_query($conexao, "
        SELECT data_primeira_compra, COUNT(codigo_cliente) as cliente
            FROM (
                SELECT codigo_cliente, MIN(data_entrega) as data_primeira_compra
                    FROM base_os
                    GROUP BY codigo_cliente
            ) as primeira_compra_clientes
            WHERE data_primeira_compra = '$hoje'
") or die($mysqli_error);

    $relatorio_clientes_periodo = mysqli_query($conexao, "SELECT COUNT(codigo_cliente) as cliente FROM `base_clientes` where codigo_cliente in (select codigo_cliente from base_os where data_entrega = '$hoje')") or die($mysqli_error);

    $relatorio_valores_pagamento_periodo = mysqli_query($conexao, "SELECT sum(`valor_pago`) as pago,(select sum(`valor_pago`) from `base_os` where `data_pagamento`>`data_vencimento` and data_entrega = '$hoje' ) as inadimplente FROM `base_os` WHERE data_entrega = '$hoje' ") or die($mysqli_error);

    $relatorio_cliente_pagamento_periodo = mysqli_query($conexao, "SELECT count(codigo_cliente) as cliente, (select count(codigo_cliente) from base_os where valor_pago > 0 and data_pagamento > data_vencimento  and data_entrega = '$hoje') as inadimplentes FROM `base_clientes` WHERE `codigo_cliente` in (select codigo_cliente from base_os where valor_pago > 0 and data_entrega = '$hoje') ") or die($mysqli_error);

    $relatorio_gastos_filtro = mysqli_query($conexao, "
        SELECT
            SUM(
                CASE
                    WHEN subcc.tipo = 'redutora' THEN cp.valor_p
                    WHEN subcc.tipo = 'somadora' THEN - cp.valor_p
                    WHEN cc.tipo = 'redutora' THEN cp.valor_p
                    ELSE - cp.valor_p
                END
            ) AS total_saida
        FROM
            contas_pagar cp
        JOIN
            CategoriaCusto cc ON cp.Categoria = cc.nome_cat
        JOIN 
            SubCategoriaCusto subcc ON cp.SubCategoria = subcc.nome_subcat
        WHERE
            cp.data_p = $hoje

    ") or die($mysqli_error);

    // consulta precisa incluir a condicao_where
    $relatorio_gastos_filtro = mysqli_query($conexao, "
        SELECT
            ROUND(COALESCE(SUM(
                CASE
                    WHEN subcc.tipo = 'redutora' THEN cp.valor_p
                    WHEN subcc.tipo = 'somadora' THEN - cp.valor_p
                    WHEN cc.tipo = 'redutora' THEN cp.valor_p
                    ELSE - cp.valor_p
                END
            ), 0), 2) AS total_geral_saidas
        FROM
            contas_pagar cp
        JOIN
            CategoriaCusto cc ON cp.Categoria = cc.nome_cat
        JOIN 
            SubCategoriaCusto subcc ON cp.SubCategoria = subcc.nome_subcat
        WHERE
            cp.data_p = $hoje
            AND cp.banco IN (
                SELECT banco 
                FROM financas_mes fm 
                WHERE fm.banco = cp.banco
                    AND fm.mes = EXTRACT(MONTH FROM cp.data_p)
                    AND fm.ano = EXTRACT(YEAR FROM cp.data_p)
            );
    ") or die($mysqli_error);

    $variavel_total = 0;

    while ($valor_teste_gastos = $relatorio_gastos_filtro->fetch_assoc()) {
        $variavel_total += $valor_teste_gastos['total_geral_saidas'];
    }
    // echo $variavel_total;




    $bruto_deducao = mysqli_query($conexao, "SELECT ROUND(SUM(valor_pago), 2) as fat_bruto, ROUND((sum(valor_pago)) - sum(valor), 2)  as deducao_fat FROM `base_os` WHERE data_pagamento = '$hoje'");
    $bruto_deducao = $bruto_deducao->fetch_assoc();

    $SubCats = mysqli_query($conexao, "SELECT Categoria, SubCategoria, ROUND(SUM(valor_p), 2) as total FROM contas_pagar WHERE data_p = '$hoje' GROUP BY SubCategoria");

    $ValByCat = mysqli_query($conexao, "SELECT Categoria, ROUND(SUM(valor_p), 2) as total FROM `contas_pagar` WHERE data_p = '$hoje' GROUP BY Categoria");
    while ($Categorias = $ValByCat->fetch_assoc()) {
        switch ($Categorias['Categoria']) {
            case 'DEDUÇÕES FATURAMENTO':
                $DeducoesFatoramento = $Categorias['total'];

                break;
            case 'CUSTO':
                $Custo = $Categorias['total'];

                break;
            case 'IMPOSTO':
                $Imposto = $Categorias['total'];

                break;

            case 'DESPESA FIXA':
                $DespesaFixa = $Categorias['total'];

                break;
            case 'DESPESA VARIÁVEL':
                $DespesaVariavel = $Categorias['total'];

                break;
            case 'CUSTOS C/ INVESTIMENTOS':
                $CustoInvestimentos = $Categorias['total'];

                break;
            case 'DESPESA FINANCEIRA':
                $DespesaFinanceira = $Categorias['total'];

                break;
            case 'OUTRAS RECEITAS':
                $OutrasReceitas = $Categorias['total'];

                break;

            case 'RECEITA FINANCEIRA':
                $ReceitaFinanceira = $Categorias['total'];

                break;

            case 'BÔNUS/DIVIDENDOS':
                $BonusDividendos = $Categorias['total'];

                break;
            case 'PAGAMENTOS NÃO RECORRENTES':
                $PagsNaoRecorrentes = $Categorias['total'];

                break;
            case 'ENTRADA/SAIDA CAIXA':
                $SubCats->data_seek(0);
                while ($SubCats_E_S = $SubCats->fetch_assoc()) {

                    if ($SubCats_E_S['SubCategoria'] == 'ENTRADA CAIXA MESMA TITULARIDADE') {
                        $EntradaCaixa_msm = +$SubCats_E_S['total'];
                    } else if ($SubCats_E_S['SubCategoria'] == 'SAÍDE CAIXA MESMA TITULARIDADE') {
                        $SaidaCaixa_msm = +$SubCats_E_S['total'];
                    }
                }
                $EntradaSaidaCaixa = $EntradaCaixa_msm - $SaidaCaixa_msm;
                break;

            default:
                # code...
                break;
        }
    }

    $FatBruto =  $bruto_deducao['fat_bruto'] ? $bruto_deducao['fat_bruto'] : 0;



    $contabilidade_contas_r = mysqli_query(
        $conexao,
        "WITH entradas AS (
    SELECT
        banco,
        ROUND(SUM(valor_pago), 2) AS total_entrada
    FROM
        base_os
    WHERE
       data_pagamento = '$hoje'
    GROUP BY
        banco
    ),
    saidas AS (
        SELECT
            cp.banco,
            SUM(
                CASE
                    WHEN subcc.tipo = 'redutora' THEN cp.valor_p
                    WHEN subcc.tipo = 'somadora' THEN - cp.valor_p
                    WHEN cc.tipo = 'redutora' THEN cp.valor_p
                    ELSE - cp.valor_p
                END
            ) AS total_saida
        FROM
            contas_pagar cp
        JOIN
            CategoriaCusto cc ON cp.Categoria = cc.nome_cat
        JOIN 
            SubCategoriaCusto subcc ON cp.SubCategoria = subcc.nome_subcat
        WHERE
            cp.data_p = $hoje
        GROUP BY
            cp.banco
    ),
    bancos_do_mes AS (
        SELECT DISTINCT 
            banco 
        FROM 
            financas_mes 
        WHERE 
            -- Garante que pegamos os bancos cadastrados no mês/ano da data consultada
            mes = EXTRACT(MONTH FROM $hoje) 
            AND ano = EXTRACT(YEAR FROM $hoje)
    ),
    saldos_bancos AS (
        SELECT
            bm.banco,
            ROUND(COALESCE(e.total_entrada, 0), 2) AS entrada,
            ROUND(COALESCE(s.total_saida, 0), 2) AS saida,
            ROUND(COALESCE(e.total_entrada, 0) - COALESCE(s.total_saida, 0), 2) AS saldo
        FROM
            bancos_do_mes bm
        LEFT JOIN
            entradas e ON bm.banco = e.banco
        LEFT JOIN
            saidas s ON bm.banco = s.banco
    )
    SELECT
        CAST(banco AS VARCHAR(255)) AS banco,
        entrada,
        saida,
        saldo
    FROM
        saldos_bancos
    ORDER BY
        banco;
    "
    ) or die("MySQL Error: " . $mysqli->Error);
}

!isset($DeducoesFatoramento) ? $DeducoesFatoramento = 0 : 'ok';
!isset($Custo) ? $Custo = 0 : 'ok';
!isset($Imposto) ? $Imposto = 0 : 'ok';
!isset($DespesaFixa) ? $DespesaFixa = 0 : 'ok';
!isset($DespesaVariavel) ?  $DespesaVariavel = 0 : 'ok';
!isset($CustoInvestimentos) ? $CustoInvestimentos = 0 : 'ok';
!isset($DespesaFinanceira) ? $DespesaFinanceira = 0 : 'ok';
!isset($OutrasReceitas) ? $OutrasReceitas = 0 : 'ok';
!isset($ReceitaFinanceira) ? $ReceitaFinanceira = 0 : 'ok';
!isset($BonusDividendos) ? $BonusDividendos = 0 : 'ok';
!isset($PagsNaoRecorrentes) ?  $PagsNaoRecorrentes = 0 : 'ok';
!isset($EntradaSaidaCaixa) ?  $EntradaSaidaCaixa = 0 : 'ok';


// $DeducaoFat =  $bruto_deducao['deducao_fat'];
// $FatLiquido =  ($bruto_deducao['fat_bruto'] - $bruto_deducao['deducao_fat']);
// $LucroBruto = $FatLiquido - $Custo - $Imposto;
$LucroBruto =  $FatBruto + $PagsNaoRecorrentes - $Custo - $Imposto;
$MargemContribuicao = $LucroBruto - $DespesaFixa - $DespesaVariavel + $EntradaSaidaCaixa - $CustoInvestimentos;
$LucroLiquido = $MargemContribuicao - $DespesaFinanceira + $ReceitaFinanceira + $OutrasReceitas;
$SaldoFinal = $LucroLiquido - $BonusDividendos;

if (isset($FatBruto) && $FatBruto != null && $FatBruto != 0) {

    $Porcent_byCat = [
        'bruto' => round($FatBruto, 2),
        'custo' => round(($Custo * 100) / $FatBruto, 2),
        'pags_n_r' => round(($PagsNaoRecorrentes * 100) / $FatBruto, 2),
        'imposto' => round(($Imposto * 100) / $FatBruto, 2),
        'lucro_bruto' => round(($LucroBruto * 100) / $FatBruto, 2),
        'despesa_fixa' => round(($DespesaFixa * 100) / $FatBruto, 2),
        'despesa_variavel' => round(($DespesaVariavel * 100) / $FatBruto, 2),
        'entrada_saida' => round(($EntradaSaidaCaixa * 100) / $FatBruto, 2),
        'custo_investimentos' => round(($CustoInvestimentos * 100) / $FatBruto, 2),
        'margem_contribuicao' => round(($MargemContribuicao * 100) / $FatBruto, 2),
        'despesa_financeira' => round(($DespesaFinanceira * 100) / $FatBruto, 2),
        'receita_financeira' => round(($ReceitaFinanceira * 100) / $FatBruto, 2),
        'outras_receitas' => round(($OutrasReceitas * 100) / $FatBruto, 2),
        'lucro_liquido' => round(($LucroLiquido * 100) / $FatBruto, 2),
        'bonus_dividendos' => round(($BonusDividendos * 100) / $FatBruto, 2),
    ];
} else {
    $Porcent_byCat = [
        'bruto' => 0,
        'custo' => 0,
        'pags_n_r' => 0,
        'imposto' => 0,
        'lucro_bruto' => 0,
        'despesa_fixa' => 0,
        'despesa_variavel' => 0,
        'entrada_saida' => 0,
        'custo_investimentos' => 0,
        'margem_contribuicao' => 0,
        'despesa_financeira' => 0,
        'receita_financeira' => 0,
        'outras_receitas' => 0,
        'lucro_liquido' => 0,
        'bonus_dividendos' => 0,
    ];
}



$financas_mes = mysqli_query($conexao, "SELECT * FROM financas_mes WHERE mes = $mes AND ano = $ano AND (inicial_amount != 0 OR total_recebimentos != 0 OR total_gastos != 0)");
$financas_mes_ = $financas_mes->fetch_assoc();
