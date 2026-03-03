<?php

/**
 * Atualiza ou insere os dados financeiros do mês para cada banco.
 *
 * @param PDO $pdo A conexão PDO com o banco de dados.
 * @param array $contabilidade_contas O array de dados vindo da consulta anterior (fetchAll).
 * @param int $mes O mês que está sendo processado.
 * @param int $ano O ano que está sendo processado.
 * @param int $mes_anterior O mês anterior (para buscar saldo inicial).
 * @param int $ano_anterior O ano anterior (para buscar saldo inicial).
 * @param mixed $user O ID ou nome do usuário (para o INSERT).
 * * @return bool Retorna true em sucesso, false em caso de erro.
 */



include_once __DIR__ .  '/../BD/conexao.php';
include_once __DIR__ .  '/../BD/conexao_pdo.php';


error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION)) {
    session_start();
}


if (!isset($_SESSION['usuario'])) {

    header("Location: ./index.php");

    exit;
} else {
    $user = $_SESSION['usuario'];
}



if (isset($_POST['updateMes'])) {

    $banco_config = $_POST['banco_config'];
    $banco_config = $_POST['banco_config'];
    $mes_config = $_POST['mes_config'];
    $ano_config = $_POST['ano_config'];
    $inicialAmount_config = $_POST['saldoInicial_config'];
    $saldoFinal_i = $_POST['saldo_final_i'];




    $E_S_banco = calculo_Conta_banco_especifico($pdo, $mes_config, $ano_config, $banco_config);

    // foreach ($E_S_banco as $BankES){
    //     if($BankES['banco'] == 'Total Geral'){
    //         continue;
    //     }

    //     echo $BankES['banco'];
    //     echo '<br>';
    //     echo 'entradas: '.$BankES['entrada'];
    //     echo '<br>';
    //     echo 'saidas: '.$BankES['saida'];
    //     echo '<br>';
    //     echo $BankES['saldo'];
    //     echo '<br>';
    //     echo $inicialAmount_config+$BankES['saldo'];

    // }
    $mes_anterior_config = $mes_config - 1;
    $ano_anterior_config = $ano_config;

    if ($mes_anterior_config == 0) {
        $ano_anterior_config = 12;
        $ano_anterior_config = $ano_config - 1;
    }
    update_FinacasMes($pdo, $E_S_banco, $mes_config, $ano_config, $mes_anterior_config, $ano_anterior_config, $user, $saldoFinal_i);


    echo "<script>location.href='../src/pages/formulario_relatorio_financias.php';</script>";
}



// function autoVerificationFinancias($conexao, PDO $pdo, $user)
// {

//     // error_reporting(E_ALL);
//     // ini_set('display_errors', 1);
//     include_once __DIR__ .  '/../BD/conexao.php';
//     include_once __DIR__ .  '/../BD/conexao_pdo.php';


//     ini_set('date.timezone', 'America/Sao_Paulo');



//     $ano = date('Y');
//     $mes = date('m');
//     $date = $hoje = date('Y-m-d');
//     $mes_anterior = $mes - 1;
//     $ano_anterior = $ano_anterior_anterior = $ano;

//     if ($mes_anterior == 0) {
//         $mes_anterior = 12;
//         $ano_anterior = $ano - 1;
//     }

//     $mes_anterior_anterior = $mes_anterior - 1;


//     if ($mes_anterior_anterior == 0) {
//         $mes_anterior_anterior = 12;
//         $ano_anterior_anterior = $ano - 1;
//     }
//     echo "<script> console.log('controle finanças autoverification') </script>";




//     $s_financas = mysqli_query($conexao, "SELECT * FROM financas_mes WHERE mes = $mes and ano = $ano") or die("MySQL Error: " . $mysqli->Error);
//     $u_financas = $s_financas->fetch_assoc();
//     $rows = mysqli_num_rows($s_financas);


//     if ($rows == 0) {
//         // echo '0 linhas, mes não cadastrado';
//         // echo '<br>';

//         $calculo_contas_ant = calculo_Contas($pdo, $mes_anterior, $ano_anterior);

//         update_FinacasMes($pdo, $calculo_contas_ant, $mes_anterior, $ano_anterior, $mes_anterior_anterior, $ano_anterior, $user, null); //? "update realizado com sucesso: $mes_anterior" : "update FALHOU: $mes_anterior"; //atualizei os dados do mes aterior
//         // echo '<br>';
//         create_FinacasMes($pdo, $calculo_contas_ant, $mes, $ano, $mes_anterior, $ano_anterior, $user); // ? "insert realizado com sucesso: $mes" : "insert FALHOU: $mes";;

//         $calculo_contas_atual = calculo_Contas($pdo, $mes, $ano);
//         update_FinacasMes($pdo, $calculo_contas_atual, $mes, $ano, $mes_anterior, $ano_anterior, $user, null); // ? "update realizado com sucesso: $mes" : "update FALHOU: $mes"; //atualizei os dados do mes aterior




//         echo "<script> console.log('controle finanças CRIACAO MES executado') </script>";
       
//     } else {
//         $calculo_contas_r = calculo_Contas($pdo, $mes, $ano); //calculo contas mes atual
//         update_FinacasMes($pdo, $calculo_contas_r, $mes, $ano, $mes_anterior, $ano_anterior, $user, null); //salvamento dados mes atual
//         // echo "<script> console.log('update auto finalizado') </script>";

//         echo "<script> console.log('controle finanças executado') </script>";
//     }
// }

function autoVerificationFinancias($conexao, PDO $pdo, $user) {
    ini_set('date.timezone', 'America/Sao_Paulo');

    $ano = (int)date('Y');
    $mes = (int)date('m');
    
    // Calcula datas anteriores apenas para o update final
    $mes_anterior = ($mes == 1) ? 12 : $mes - 1;
    $ano_anterior = ($mes == 1) ? $ano - 1 : $ano;

    // Chama a função recursiva para garantir que não existam buracos no histórico
    garantirRegistroMes($pdo, $mes, $ano, $user);

    // Após garantir a existência, fazemos o update de rotina do mês atual
    $calculo_contas_atual = calculo_Contas($pdo, $mes, $ano);
    update_FinacasMes($pdo, $calculo_contas_atual, $mes, $ano, $mes_anterior, $ano_anterior, $user, null);

    echo "<script> console.log('controle finanças autoverification concluído') </script>";
}

function garantirRegistroMes($pdo, $mes, $ano, $user) {
    // 1. Verifica se o registro já existe
    $stmt = $pdo->prepare("SELECT mes_id FROM financas_mes WHERE mes = ? AND ano = ?");
    $stmt->execute([$mes, $ano]);
    
    if ($stmt->fetch()) {
        return true; // Registro já existe, podemos parar a recursão aqui
    }

    // 2. Se não existe, precisamos calcular o mês anterior para basear a criação
    $mes_ant = $mes - 1;
    $ano_ant = $ano;
    if ($mes_ant == 0) {
        $mes_ant = 12;
        $ano_ant = $ano - 1;
    }

    // 3. RECURSÃO: Garante que o mês anterior existe antes de prosseguir
    // Se o sistema ficou parado por 3 meses, isso vai rodar 3 vezes
    garantirRegistroMes($pdo, $mes_ant, $ano_ant, $user);

    // 4. Agora que garantimos que o anterior existe, criamos o mês atual
    // Primeiro calculamos os saldos do anterior para transpor para o novo
    $mes_ant_do_ant = $mes_ant - 1;
    $ano_ant_do_ant = $ano_ant;
    if ($mes_ant_do_ant == 0) {
        $mes_ant_do_ant = 12;
        $ano_ant_do_ant = $ano_ant - 1;
    }

    $dados_ant = calculo_Contas($pdo, $mes_ant, $ano_ant);
    
    // Atualiza o anterior (fechamento) e cria o atual
    update_FinacasMes($pdo, $dados_ant, $mes_ant, $ano_ant, $mes_ant_do_ant, $ano_ant_do_ant, $user, null);
    create_FinacasMes($pdo, $dados_ant, $mes, $ano, $mes_ant, $ano_ant, $user);

    return true;
}

function calculo_Contas(PDO $pdo, $mes_up, $ano_up)
{
    // echo "calculando mes: $mes_up e ano $ano_up";
    // echo '<br>';
    // Supondo que você já tenha:
    // 1. Sua conexão PDO, chamada $pdo (vinda de um config.php)
    // 2. Suas variáveis de mês e ano, ex:
    // $mes_up = 10;
    // $ano_up = 2025;

    // 1. A consulta SQL com "named parameters" (:mes_up, :ano_up)
    //    Repare que as variáveis PHP NÃO estão mais dentro da string.
    $sql = "WITH entradas AS (
    SELECT
        banco,
        ROUND(SUM(valor_pago), 2) AS total_entrada
    FROM
        base_os
    WHERE
        EXTRACT(MONTH FROM data_pagamento) = :mes_up
        AND EXTRACT(YEAR FROM data_pagamento) = :ano_up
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
            EXTRACT(MONTH FROM cp.data_p) = :mes_up
            AND EXTRACT(YEAR FROM cp.data_p) = :ano_up
        GROUP BY
            cp.banco
    ),
    bancos_do_mes AS (
        SELECT DISTINCT 
            banco 
        FROM 
            financas_mes 
        WHERE 
            mes = :mes_up 
            AND ano = :ano_up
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
    ";

    // 2. Bloco try...catch para tratar erros (substitui o "or die()")
    try {
        // 3. Prepara a consulta
        $stmt = $pdo->prepare($sql);

        // 4. Executa a consulta, passando os valores de forma SEGURA
        //    O PDO cuida de "limpar" os dados e prevenir SQL Injection.
        //    Repare que só precisamos passar os valores uma vez.
        $stmt->execute([
            ':mes_up' => $mes_up,
            ':ano_up' => $ano_up
        ]);

        // 5. Busca todos os resultados
        //    O $contabilidade_contas agora será um array com todos os dados.
        $contabilidade_contas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Agora você pode usar os resultados, por exemplo:
        // foreach ($contabilidade_contas as $conta) {
        //     echo $conta['banco'] . ': ' . $conta['saldo'] . '<br>';
        // }
        // echo "<script> console.log('calculado') </script>";
        // echo "calculado $mes_up/$ano_up";
        // echo '<br>';
        return $contabilidade_contas;
    } catch (PDOException $e) {
        // Tratamento de erro profissional (substitui o "or die()")
        // Em um sistema real, você faria log do erro em vez de exibi-lo.
        echo 'Erro ao executar consulta: ' . $e->getMessage();
    }
}

function update_FinacasMes(PDO $pdo, $contabilidade_contas, $mes_upFin, $ano_upFin, $mes_anterior, $ano_anterior, $user, $saldoF_Inicial): bool
{
    // 1. Inicia uma transação. Se algo falhar, tudo é revertido.
    $pdo->beginTransaction();

    try {
        // 2. CORREÇÃO: Usamos foreach para iterar o array que veio do fetchAll
        // echo "atualizando Fin MES:  $mes_upFin/$ano_upFin ---- anterior: $mes_anterior/$ano_anterior";
        // echo '<br>';
        echo "<script> console.log('upFin') </script>";
        foreach ($contabilidade_contas as $contas_bancos) {

            // Ignora o 'Total Geral' se ele estiver na lista
            if ($contas_bancos['banco'] === 'Total Geral') {
                continue;
            }

            $banco_atual = $contas_bancos['banco'];

            // 3. CONVERSÃO: SELECT * FROM financas_mes (agora em PDO e seguro)
            $sql_select = "SELECT * FROM financas_mes WHERE banco = :banco AND mes = :mes AND ano = :ano";
            $stmt_select = $pdo->prepare($sql_select);
            $stmt_select->execute([
                ':banco' => $banco_atual,
                ':mes'   => $mes_upFin,
                ':ano'   => $ano_upFin
            ]);
            $mes_financas_s = $stmt_select->fetch(PDO::FETCH_ASSOC);


            if ($mes_financas_s) {
                // --- REGISTRO JÁ EXISTE (UPDATE) ---
                // echo "REGISTRO JÁ EXISTE (UPDATE): $banco_atual-$mes_upFin/$ano_upFin ";
                // echo '<br>';
                $novo_saldo = $mes_financas_s['inicial_amount'] + $contas_bancos['saldo'];

                $update_financas = "UPDATE financas_mes 
                                    SET total_recebimentos = :entrada, 
                                        total_gastos = :saida, 
                                        saldoAtual_amount = :total 
                                    WHERE banco = :banco AND mes = :mes AND ano = :ano";

                $stmt_update = $pdo->prepare($update_financas);
                $stmt_update->execute([
                    ':entrada' => $contas_bancos['entrada'],
                    ':saida'   => $contas_bancos['saida'],
                    ':total'   => $novo_saldo,
                    ':banco'   => $banco_atual, // Usar $banco_atual é mais claro
                    ':mes'     => $mes_upFin,
                    ':ano'     => $ano_upFin
                ]);
                // echo "<script> console.log('update executado no banco atual $banco_atual') </script>";

                //verificação e atualização do saldio inicial do mes seguinte caso ele exista:

                $mes_posterior = $mes_upFin + 1;
                $ano_posterior = $ano_upFin;

                if ($mes_posterior == 13) {
                    $mes_posterior = 1;
                    $ano_posterior = $ano_upFin + 1;
                }


                $sql_select = "SELECT * FROM financas_mes WHERE banco = :banco AND mes = :mes AND ano = :ano";
                $stmt_select = $pdo->prepare($sql_select);
                $stmt_select->execute([
                    ':banco' => $banco_atual,
                    ':mes'   => $mes_posterior,
                    ':ano'   => $ano_posterior
                ]);



                $mesPos_financas = $stmt_select->fetch(PDO::FETCH_ASSOC);


                if ($mesPos_financas) {
                    echo "<script> console.log('existe mes posterior $banco_atual') </script>";
                    if (floatval($mesPos_financas['inicial_amount']) == floatval($novo_saldo)) {

                        echo "<script> console.log('saldos não diferentes: $saldoF_Inicial e $novo_saldo') </script>";
                        echo "<script> alert('Não há nada para atualizar. Saldo final do banco $banco_atual continua R$ $saldoF_Inicial') </script>";
                        break;
                    } else {
                        echo "<script> console.log('saldos diferentes: $saldoF_Inicial e $novo_saldo') </script>";
                        $up_InicialAmount = "UPDATE financas_mes SET inicial_amount= :new_inicalAmount WHERE banco = :banco AND mes = :mes AND ano = :ano";
                        $up_InicialAmount_ = $pdo->prepare($up_InicialAmount);
                        $up_InicialAmount_->execute([
                            ':banco' => $banco_atual,
                            ':mes'   => $mes_posterior,
                            ':ano'   => $ano_posterior,
                            ':new_inicalAmount' => $novo_saldo
                        ]);
                        echo "<script> alert('finanças do $banco_atual atualizadas com sucesso. Saldo antigo: R$ $saldoF_Inicial Saldo atualizado: R$ $novo_saldo') </script>";

                        echo "<script> alert('Saldo Inicial do mês seguinte atualizado para $novo_saldo') </script>";
                    }
                }
            } else {
                // --- REGISTRO NÃO EXISTE (INSERT) ---
                // echo "REGISTRO NÃO EXISTE e tentou dar UPDATE: $banco_atual-$mes_upFin/$ano_upFin ";
                // echo '<br>';
                $sql_saldo_ant = "SELECT saldoAtual_amount FROM financas_mes 
                                WHERE banco = :banco AND mes = :mes_anterior AND ano = :ano_anterior";

                $stmt_saldo_ant = $pdo->prepare($sql_saldo_ant);
                $stmt_saldo_ant->execute([
                    ':banco'         => $banco_atual,
                    ':mes_anterior'  => $mes_anterior,
                    ':ano_anterior'  => $ano_anterior
                ]);

                $saldo_anterior_result = $stmt_saldo_ant->fetch(PDO::FETCH_ASSOC);

                $valor_inicial = $saldo_anterior_result ? $saldo_anterior_result['saldoAtual_amount'] : 0.00;

                $novo_saldo_atual = $valor_inicial + $contas_bancos['saldo'];

                $create_financas = "INSERT INTO financas_mes 
                                    (user, ano, mes, banco, inicial_amount, total_recebimentos, total_gastos, saldoAtual_amount) 
                                VALUES 
                                    (:user, :ano, :mes, :banco, :inicial_amount, :entrada, :saida, :total)";

                $stmt_create = $pdo->prepare($create_financas);
                $stmt_create->execute([
                    ':user'           => $user,
                    ':ano'            => $ano_upFin,
                    ':mes'            => $mes_upFin,
                    ':banco'          => $banco_atual,
                    ':inicial_amount' => $valor_inicial,
                    ':entrada'        => $contas_bancos['entrada'],
                    ':saida'          => $contas_bancos['saida'],
                    ':total'          => $novo_saldo_atual
                ]);
            }
        } // Fim do foreach

        // 5. Se tudo deu certo, confirma as mudanças no banco
        $pdo->commit();
        // echo "<script> console.log('Executado') </script>";
        return true;
    } catch (PDOException $e) {
        // 6. Se algo deu errado, desfaz todas as mudanças
        $pdo->rollBack();


        // error_log("Erro ao atualizar finanças: " . $e->getMessage()); 

        // Para depuração, você pode exibir o erro:
        echo "Erro: " . $e->getMessage();
        return false;
    }
}

function create_FinacasMes(PDO $pdo, $contabilidade_contas, $mes_newFin, $ano_newFin, $mes_anterior, $ano_anterior, $user): bool
{
    $pdo->beginTransaction();

    try {

        // echo "criando Fin MES:  $mes_newFin/$ano_newFin ---- com base anterior: $mes_anterior/$ano_anterior";
        // echo '<br>';

        foreach ($contabilidade_contas as $contas_bancos) {

            // Ignora o 'Total Geral' se ele estiver na lista
            // if ($contas_bancos['banco'] === 'Total Geral') {
            //     continue;
            // }

            $banco_atual = $contas_bancos['banco'];

            // --- REGISTRO NÃO EXISTE (INSERT) ---
            // echo "REGISTRO NÃO EXISTE (INSERT): $banco_atual-$mes_newFin/$ano_newFin ";
            // echo '<br>';
            // 4. CONVERSÃO: SELECT saldoAtual_amount... (agora em PDO e seguro)
            $sql_saldo_ant = "SELECT saldoAtual_amount FROM financas_mes 
                                WHERE banco = :banco AND mes = :mes_anterior AND ano = :ano_anterior";

            $stmt_saldo_ant = $pdo->prepare($sql_saldo_ant);
            $stmt_saldo_ant->execute([
                ':banco'         => $banco_atual,
                ':mes_anterior'  => $mes_anterior,
                ':ano_anterior'  => $ano_anterior
            ]);

            $saldo_anterior_result = $stmt_saldo_ant->fetch(PDO::FETCH_ASSOC);

            $valor_inicial = $saldo_anterior_result ? $saldo_anterior_result['saldoAtual_amount'] : 0.00;

            $novo_saldo_atual = $valor_inicial;

            $create_financas = "INSERT INTO financas_mes 
                                    (user, ano, mes, banco, inicial_amount, total_recebimentos, total_gastos, saldoAtual_amount) 
                                VALUES 
                                    (:user, :ano, :mes, :banco, :inicial_amount, :entrada, :saida, :total)";

            $stmt_create = $pdo->prepare($create_financas);
            $stmt_create->execute([
                ':user'           => $user,
                ':ano'            => $ano_newFin,
                ':mes'            => $mes_newFin,
                ':banco'          => $banco_atual,
                ':inicial_amount' => $valor_inicial,
                ':entrada'        => 0,
                ':saida'          => 0,
                ':total'          => $novo_saldo_atual
            ]);
        }

        // Fim do foreach

        // 5. Se tudo deu certo, confirma as mudanças no banco
        $pdo->commit();
        // echo "<script> console.log('Executado') </script>";
        return true;
    } catch (PDOException $e) {
        // 6. Se algo deu errado, desfaz todas as mudanças
        $pdo->rollBack();

        // Em um sistema real, você faria um log do erro
        // error_log("Erro ao atualizar finanças: " . $e->getMessage()); 

        // Para depuração, você pode exibir o erro:
        echo "Erro: " . $e->getMessage();
        return false;
    }
}


function update_inicialAmount() {}


function calculo_Conta_banco_especifico(PDO $pdo, $mes_b, $ano_b, $banco)
{
    // echo "calculando mes: $mes_up e ano $ano_up";
    // echo '<br>';
    // Supondo que você já tenha:
    // 1. Sua conexão PDO, chamada $pdo (vinda de um config.php)
    // 2. Suas variáveis de mês e ano, ex:
    // $mes_up = 10;
    // $ano_up = 2025;

    // 1. A consulta SQL com "named parameters" (:mes_up, :ano_up)
    //    Repare que as variáveis PHP NÃO estão mais dentro da string.
    $sql = "WITH entradas AS (
    SELECT
        banco,
        ROUND(SUM(valor_pago), 2) AS total_entrada
    FROM
        base_os
    WHERE
        EXTRACT(MONTH FROM data_pagamento) = :mes_up
        AND EXTRACT(YEAR FROM data_pagamento) = :ano_up
        AND banco = :banco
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
            EXTRACT(MONTH FROM cp.data_p) = :mes_up
            AND EXTRACT(YEAR FROM cp.data_p) = :ano_up
            AND cp.banco = :banco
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
    ";

    // 2. Bloco try...catch para tratar erros (substitui o "or die()")
    try {
        // 3. Prepara a consulta
        $stmt = $pdo->prepare($sql);

        // 4. Executa a consulta, passando os valores de forma SEGURA
        //    O PDO cuida de "limpar" os dados e prevenir SQL Injection.
        //    Repare que só precisamos passar os valores uma vez.
        $stmt->execute([
            ':mes_up' => $mes_b,
            ':ano_up' => $ano_b,
            ':banco' => $banco
        ]);

        // 5. Busca todos os resultados
        //    O $contabilidade_contas agora será um array com todos os dados.
        $contabilidade_contas_b = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Agora você pode usar os resultados, por exemplo:
        // foreach ($contabilidade_contas as $conta) {
        //     echo $conta['banco'] . ': ' . $conta['saldo'] . '<br>';
        // }
        // echo "<script> console.log('calculado') </script>";
        // echo "calculado $mes_up/$ano_up";
        // echo '<br>';
        return $contabilidade_contas_b;
    } catch (PDOException $e) {
        // Tratamento de erro profissional (substitui o "or die()")
        // Em um sistema real, você faria log do erro em vez de exibi-lo.
        echo 'Erro ao executar consulta: ' . $e->getMessage();
    }
}

























//     $contabilidade_contas = mysqli_query(
//         $conexao,
//         "WITH entradas AS (
//         SELECT
//             banco,
//             ROUND(SUM(valor_pago), 2) AS total_entrada
//         FROM
//             base_os
//         WHERE
//             EXTRACT(MONTH FROM data_pagamento) = $mes_up
//             AND EXTRACT(YEAR FROM data_pagamento) = $ano_up
//         GROUP BY
//             banco
//     ),
//     saidas AS (
//         SELECT
//             cp.banco,
//             ABS(SUM(
//                 CASE
//                     WHEN subcc.tipo = 'redutora' THEN cp.valor_p
//                     WHEN subcc.tipo = 'somadora' THEN - cp.valor_p
//                     WHEN cc.tipo = 'redutora' THEN cp.valor_p
//                     ELSE - cp.valor_p
//                 END
//             )) AS total_saida
//         FROM
//             contas_pagar cp
//         JOIN
//             CategoriaCusto cc ON cp.Categoria = cc.nome_cat
//         JOIN 
//             SubCategoriaCusto subcc ON cp.SubCategoria = subcc.nome_subcat
//         WHERE
//             EXTRACT(MONTH FROM cp.data_p) = $mes_up
//             AND EXTRACT(YEAR FROM cp.data_p) = $ano_up
//         GROUP BY
//             cp.banco
//     ),
//     juncao_completa AS (
//         SELECT 
//             e.banco, 
//             e.total_entrada, 
//             s.total_saida
//         FROM 
//             entradas e
//         LEFT JOIN 
//             saidas s ON e.banco = s.banco

//         UNION

//         SELECT 
//             s.banco, 
//             e.total_entrada, 
//             s.total_saida
//         FROM 
//             entradas e
//         RIGHT JOIN 
//             saidas s ON e.banco = s.banco
//     ),
//     saldos_bancos AS (
//         SELECT
//             bbanco_atualanco,
//             ROUND(COALESCE(total_entrada, 0), 2) AS entrada,
//             ROUND(COALESCE(total_saida, 0), 2) AS saida,
//             ROUND(COALESCE(total_entrada, 0) - COALESCE(ABS(total_saida), 0), 2) AS saldo
//         FROM
//             juncao_completa
//         WHERE
//             banco IS NOT NULL
//     )
//     SELECT
//         CAST(banco AS VARCHAR(255)) AS banco,
//         entrada,
//         saida,
//         saldo
//     FROM
//         saldos_bancos
//     UNION ALL
//     SELECT
//         'Total Geral' AS banco, 
//         SUM(entrada) AS entrada,
//         SUM(saida) AS saida,
//         SUM(saldo) AS saldo
//     FROM
//         saldos_bancos
//     ORDER BY
//         CASE WHEN banco = 'Total Geral' THEN 1 ELSE 0 END, banco;"
//     ) or die("MySQL Error");
// }





// while ($contas_bancos = $contabilidade_contas) {

//     $banco_atual = $contas_bancos['banco'];

//     $mes_financas = mysqli_query($conexao, "SELECT * FROM financas_mes WHERE banco = '$banco_atual' AND mes = $mes AND ano = $ano") or die("MySQL Error: " . $mysqli->Error);
//     $mes_financas_s = $mes_financas->fetch_assoc();


//     if ($mes_financas_s) {
//         // echo $mes_financas_s['banco'] . ": " . $mes_financas_s['inicial_amount'] . " + " . $contas_bancos['saldo'];
//         // echo "<br>";
//         // $novo_saldo = $mes_financas_s['inicial_amount'] + $contas_bancos['saldo'];
//         $novo_saldo = $mes_financas_s['inicial_amount'] + ($contas_bancos['saldo']);

//         $update_financas = "UPDATE financas_mes SET total_recebimentos = :entrada, total_gastos = :saida, saldoAtual_amount = :total WHERE banco = :banco AND mes = :mes and ano = :ano";
//         $stmt = $pdo->prepare($update_financas);
//         $stmt->execute([
//             ':entrada' => $contas_bancos['entrada'],
//             ':saida' => $contas_bancos['saida'],
//             ':total' => $novo_saldo,
//             ':banco' => $contas_bancos['banco'],
//             ':mes' => $mes,
//             ':ano' => $ano
//         ]) or die("MySQL Error: " . $mysqli->Error);
//         // echo "SUCESSO";
//         // echo "<br>";
//     } else {

//         $saldo_anterior_query = mysqli_query($conexao, "SELECT saldoAtual_amount FROM financas_mes WHERE banco = '$banco_atual' AND mes = $mes_anterior AND ano = $ano_anterior");
//         $saldo_anterior_result = $saldo_anterior_query->fetch_assoc();

//         $valor_inicial = $saldo_anterior_result ? $saldo_anterior_result['saldoAtual_amount'] : 0.00;

//         $novo_saldo_atual = $valor_inicial + ($contas_bancos['saldo']);

//         $create_financas = "INSERT INTO financas_mes (user, ano, mes, banco, inicial_amount, total_recebimentos, total_gastos, saldoAtual_amount) VALUES (:user, :ano, :mes, :banco, :inicial_amount, :entrada, :saida, :total)";
//         $stmt = $pdo->prepare($create_financas);
//         $stmt->execute([
//             ':user'           => $user,
//             ':ano'            => $ano,
//             ':mes'            => $mes,
//             ':banco'          => $banco_atual,
//             ':inicial_amount' => $valor_inicial,
//             ':entrada'        => $contas_bancos['entrada'],
//             ':saida'          => $contas_bancos['saida'],
//             ':total'          => $novo_saldo_atual
//         ]);

//         // echo "SUCESSO na criação de: " . $banco_atual . "<br><br>";
//     }
// }