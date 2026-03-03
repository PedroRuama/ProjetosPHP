<!-- <div style="display:none"> -->

<?php


// error_reporting(E_ALL);
// ini_set('display_errors', 1);

include_once __DIR__ . ('/../Elements/menu.php');



require_once __DIR__ . '/../../security/acesso.php';
if (!temAcesso('RelatoriosFinanceiros')) {
    erro_acesso('Acesso Negado', 'Você não tem acesso permitido à essa página! Deslogado por motivos de segurança.');
}


?>

<!-- </div> -->



<?php



require_once  __DIR__ . '/../../controllers/financias_bancos.php';
echo autoVerificationFinancias($conexao, $pdo, $user);
include_once __DIR__ . '/../../chamadas_sql/chamadas_relatorio.php';
?>
<!DOCTYPE html>
<html lang="pt-br">


<head>

    <!-- <link rel="stylesheet" href="../../css/indexm.css">
    <link rel="stylesheet" href="../../css/servicos_m.css">
    <link rel="stylesheet" href="../../css/relatorios.css"> -->
    <link rel="stylesheet" href="../../css/formulario_relatorio_financias.css">
    <!-- <link rel="stylesheet" href="../../css/datas.css"> -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=1370, user-scalable=yes, maximum-scale=10.0">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../../js/formatar.js"></script>
    <script src="../../js/conta_pagar.js"></script>
</head>


<script>
    function totais_Tfluxo() {
        tabelas = document.getElementsByClassName("calc_total");

        console.log(tabelas);

        for (let j = 0; j < tabelas.length; j++) {

            var td_inicial = tabelas[j].getElementsByClassName("td_inicial");
            console.log(td_inicial);
            var td_entradas = tabelas[j].getElementsByClassName("td_entradas");
            var td_saidas = tabelas[j].getElementsByClassName("td_saidas");
            var td_saldo = tabelas[j].getElementsByClassName("td_saldo");
            var val_inicial = 0;
            var val_entradas = 0;
            var val_saidas = 0;
            var val_saldo = 0;


            // Calcular os totais gerais para a última linha
            for (let index = 0; index < td_entradas.length; index++) {
                val_entradas += parseFloat(td_entradas[index].innerHTML) || 0;
            }
            for (let index = 0; index < td_saidas.length; index++) {
                val_saidas += parseFloat(td_saidas[index].innerHTML) || 0;
            }
            for (let index = 0; index < td_saldo.length; index++) {
                val_saldo += parseFloat(td_saldo[index].innerHTML) || 0;
            }
            for (let index = 0; index < td_inicial.length; index++) {
                val_inicial += parseFloat(td_inicial[index].innerHTML) || 0;
            }

            // Atualizar a última linha com os totais
            tabelas[j].getElementsByClassName("td_Tinicial")[0].innerHTML = val_inicial;
            tabelas[j].getElementsByClassName("td_Tentregas")[0].innerHTML = val_entradas;
            tabelas[j].getElementsByClassName("td_Tsaidas")[0].innerHTML = val_saidas;
            tabelas[j].getElementsByClassName("td_TTotais")[0].innerHTML = val_saldo;
        }
    }
</script>


<div class="Box-Dashbord">
    <div class="Conteudo-Dashbord">
        <div class="dashboard-header" id="header_dash">
            <div class="header_div">
                <div class="header-left">
                    <h1 class="page-title">Relatorios Financeiros/Faturamento</h1>
                    <p class="page-subtitle">Acompanhe os relatoios e dados da financeiros</p>
                </div>
                <div class="header-controls">
                    <?php include_once __DIR__ . ('/../../datas/calendario_formulario_resumo.php'); ?>
                </div>
            </div>
            <br>

            <div class="div_AdicionarNovo div_AdicionarNovo_maior" name="Config_fluxo">
                <?php
                $meses_registred = mysqli_query($conexao, "SELECT * FROM `financas_mes` GROUP BY banco, mes ORDER BY mes_id desc");


                ?>
                <div style="display: flex; justify-content: space-between;">
                    <h2>Recalcular - Registros Bancos</h2> <button class="new_btn" type="button" onclick="cancel_Add_div()">Cancelar</button>
                </div>
                <br>

                <div class="tabela-base">
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th style="text-align:center">Banco</th>
                                    <th style="text-align:center">Mes/Ano</th>
                                    <th style="text-align:center">Saldo<br>Inicial</th>
                                    <th style="text-align:center">Entradas</th>
                                    <th style="text-align:center">Saidas</th>
                                    <th style="text-align:center">Saldo Final <br> do mês</th>
                                    <th style="text-align:center"></th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php
                                $meses_registred->data_seek(0);
                                while ($meses_registred_ = $meses_registred->fetch_assoc()) {
                                    if ($meses_registred_['banco'] == 'OFF-BOOK' || $meses_registred_['banco'] == 'Total Geral') {
                                        continue;
                                    }
                                ?>
                                    <tr>
                                        <form action="../../controllers/financias_bancos.php" method="post" onsubmit="return confirm('Tem certeza que deseja RECALCULAR os dados do banco <?php echo $meses_registred_['banco'] ?> em <?php echo $text_mes[intval($meses_registred_['mes'])] . '/' . $meses_registred_['ano'] ?>? ')">
                                            <input type="hidden" name='updateMes' value="updateMes">
                                            <td class="td_big"><?php echo $meses_registred_['banco']; ?>
                                                <input type="hidden" value="<?php echo $meses_registred_['banco']; ?>" name="banco_config">
                                            </td>
                                            <td><?php echo $text_mes[intval($meses_registred_['mes'])] . '/' . $meses_registred_['ano'] ?>
                                                <input type="hidden" value="<?php echo $meses_registred_['mes']; ?>" name="mes_config">
                                                <input type="hidden" value="<?php echo $meses_registred_['ano']; ?>" name="ano_config">
                                            </td>
                                            <td class="numeroFormat td_money"><?php echo $meses_registred_['inicial_amount'] ?>
                                            </td>
                                            <input type="hidden" value="<?php echo $meses_registred_['inicial_amount']; ?>" name="saldoInicial_config">
                                            <td class="numeroFormat td_money"><?php echo $meses_registred_['total_recebimentos']; ?></td>
                                            <td class="numeroFormat td_money"><?php echo $meses_registred_['total_gastos']; ?></td>
                                            <td class="numeroFormat td_money"><?php echo $meses_registred_['saldoAtual_amount']; ?></td>
                                            <input type="hidden" value="<?php echo $meses_registred_['saldoAtual_amount']; ?>" name="saldo_final_i">

                                            <td>
                                                <?php

                                                if ($meses_registred_['mes'] != $mes) {
                                                    # 
                                                ?>
                                                    <button class="btn-add-order" type="submit">Recalcular</button>
                                                <?php
                                                }
                                                ?>
                                            </td>
                                        </form>
                                    </tr>
                                <?php } ?>



                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div id="blackout"></div>
        <br>
        <div class="Quadro_resumo_dados">
            <div class="resumo11" id="01">


                <div class="info_mes_fluxo">
                    <div class="titulo_mes_fluxo">

                        <h1>Fluxo de Caixa Atual: <?php echo $text_mes[intval($financas_mes_['mes'])] . '/' . $financas_mes_['ano']; ?></h1>
                        <i class="fas fa-cog" name='Config_fluxo' onclick="show_Add_div(this)"></i>
                    </div>

                    <h4>Última atualização: <?php echo date('d/m/Y H:i'); ?></h4>
                    <!-- <button type="button" class="dropdown-button2 atualizarMes" id="dropdownButton">Atualizar mes anterior</button> -->
                </div>
                <hr>
                <div class="div_table fluxo_caixa">
                    <table class="table-wrapper calc_total">
                        <thead>
                            <tr>
                                <th style="text-align:center">Caixa</th>
                                <th style="text-align:center">Saldo Anterior</th>
                                <th style="text-align:center">Entrada</th>
                                <th style="text-align:center">Saida</th>
                                <th style="text-align:center">Saldo</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php
                            $financas_mes->data_seek(0);
                            while ($fluxo_caixa = $financas_mes->fetch_assoc()) {

                                if ($fluxo_caixa['banco'] === 'Total Geral') {
                                    continue;
                                }
                            ?>
                                <tr>
                                    <td class="td_big"><?php echo $fluxo_caixa['banco']; ?></td>
                                    <td class="numeroFormat td_money td_inicial"><?php echo $fluxo_caixa['inicial_amount']; ?></td>
                                    <td class="numeroFormat td_money td_entradas"><?php echo $fluxo_caixa['total_recebimentos']; ?></td>
                                    <td class="numeroFormat td_money td_saidas"><?php echo $fluxo_caixa['total_gastos']; ?></td>
                                    <td class="numeroFormat td_money td_saldo"><?php echo $fluxo_caixa['saldoAtual_amount']; ?></td>
                                </tr>
                            <?php } ?>
                            <tr style="font-weight: bold;">
                                <td>TOTAIS:</td>
                                <td class="td_Tinicial numeroFormat td_money"></td>
                                <td class="td_Tentregas numeroFormat td_money"></td>
                                <td class="td_Tsaidas numeroFormat td_money"></td>
                                <td class="td_TTotais numeroFormat td_money"></td>

                            </tr>


                        </tbody>

                    </table>

                </div>


            </div>
            <div class="resumo11">


                <div class="info_mes_fluxo">
                    <h1>Fluxo de Caixa Consulta:
                        <?php

                        if (isset($meses_consulta_r)) {

                            for ($i = 0; $i < $qnt_meses; $i++) {
                                echo $text_mes[intval($meses_vetor[$i])];
                                if ($qnt_meses > 1 && $i < $qnt_meses - 1) {
                                    echo ", ";
                                }
                            }
                            echo ' | ' . $ano_consulta_r;
                        } elseif (isset($D_R_R_C_F_R1)) {



                            if ($oneDate) {
                                echo 'até ' .  date('d/m/Y', strtotime($data_final));
                            } else {

                                for ($j = 0; $j < $qnt_dias; $j++) {
                                    $data_limpa = trim($dias_vetor[$j], " '");
                                    echo date('d/m', strtotime($data_limpa));
                                    if ($qnt_dias > 1 && $j < $qnt_dias - 1) {
                                        echo ", ";
                                    }
                                }
                            }
                        } else {
                            echo 'nenhum filtro';
                        }
                        ?>
                    </h1>

                    <h4>Tabela de consulta dos filtros</h4>
                </div>
                <hr>
                <div class="div_table fluxo_caixa">
                    <table class="table-wrapper calc_total" id="table-wrapper_consulta">
                        <thead>
                            <tr>
                                <th style="text-align:center">Caixa</th>
                                <th style="text-align:center">Saldo Ant.</th>
                                <th style="text-align:center">Entrada</th>
                                <th style="text-align:center">Saida</th>
                                <th style="text-align:center"> <?php echo isset($oneDate) ? 'Saldo' : 'Ent (-) Sai' ?></th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php

                            while ($contas_consulta = $contabilidade_contas_r->fetch_assoc()) {
                                if ($contas_consulta['banco'] === 'Total Geral') {
                                    continue;
                                }
                            ?>
                                <tr>
                                    <td class="td_big"><?php echo $contas_consulta['banco']; ?></td>
                                    <?php

                                    if ($oneDate) {

                                        $select_ini = $pdo->prepare("SELECT inicial_amount FROM financas_mes WHERE banco = :banco AND mes = :mes AND ano = :ano");
                                        $select_ini->execute([
                                            ':banco' => $contas_consulta['banco'],
                                            ':mes' => $one_mes,
                                            ':ano' => $one_ano
                                        ]);
                                        $s_saldoInicial = $select_ini->fetch(PDO::FETCH_ASSOC);

                                        if ($s_saldoInicial) {
                                            $saldoInicial = $s_saldoInicial['inicial_amount'];
                                        } else {
                                            $saldoInicial = 0;
                                        }
                                        $saldo_banco = $contas_consulta['saldo'] + $saldoInicial;
                                    } else {
                                        $saldoInicial = ' - ';
                                        $saldo_banco = $contas_consulta['saldo'];
                                    }
                                    ?>


                                    <td class="numeroFormat td_money td_inicial"><?php echo $saldoInicial; ?></td>
                                    <td class="numeroFormat td_money td_entradas"><?php echo $contas_consulta['entrada']; ?></td>
                                    <td class="numeroFormat td_money td_saidas"><?php echo $contas_consulta['saida']; ?></td>
                                    <td class="numeroFormat td_money td_saldo"><?php echo  $saldo_banco; ?></td>

                                </tr>

                            <?php } ?>

                            <tr style="font-weight: bold;">
                                <td>TOTAIS:</td>
                                <td class="td_Tinicial numeroFormat td_money"></td>
                                <td class="td_Tentregas numeroFormat td_money"></td>
                                <td class="td_Tsaidas numeroFormat td_money"></td>
                                <td class="td_TTotais numeroFormat td_money"></td>

                            </tr>

                        </tbody>

                    </table>

                </div>


            </div>
        </div>



        <!-- <div class="Quadro_resumo_dados">
            
        </div>

        <br> -->
        <script>
            totais_Tfluxo();
        </script>

        <div class="container_faturamento">
            <table>
                <thead>
                    <tr>
                        <th>
                            <h2> FATURAMENTO (DRE):

                                <?php
                                if (isset($meses_consulta_r)) {

                                    for ($i = 0; $i < $qnt_meses; $i++) {
                                        echo $text_mes[intval($meses_vetor[$i])];
                                        if ($qnt_meses > 1 && $i < $qnt_meses - 1) {
                                            echo ", ";
                                        }
                                    }
                                    echo ' | ' . $ano_consulta_r;
                                } elseif (isset($D_R_R_C_F_R1)) {
                                    // echo $D_R_R_C_F_R1;

                                    if ($oneDate) {
                                        echo 'até ' .  date('d/m/Y', strtotime($data_final));
                                    } else {

                                        for ($j = 0; $j < $qnt_dias; $j++) {
                                            $data_limpa = trim($dias_vetor[$j], " '");
                                            echo date('d/m', strtotime($data_limpa));
                                            if ($qnt_dias > 1 && $j < $qnt_dias - 1) {
                                                echo ", ";
                                            }
                                        }
                                    }
                                } else {
                                    echo 'nenhum filtro';
                                }
                                ?>
                            </h2>
                        </th>
                    </tr>
                </thead>
            </table>
            <table>
                <thead>
                    <tr>
                        <th class="title">NOME</th>
                        <th> VALOR </th>
                        <th class="graficos_rosquinha" style="text-align:center"> Porcentagem (%) </th>
                    </tr>
                </thead>
            </table>

            <table>
                <tbody>
                    <tr>
                        <td class="black-bold title">&nbsp; &nbsp;FATURAMENTO BRUTO</td>
                        <td class="">
                            <h2 class="numeroFormat"><?php echo $FatBruto; ?></h2>
                            <?php

                            $FatBruto == 0 ? $FatBruto = 1 : $FatBruto = $FatBruto;
                            ?>
                        </td>
                        <td class="graficos_rosquinha">
                            <div class="chart-wrapper">
                                <h2 class="porcent_fat"><?php echo number_format(100, 2) . "%" ?></h2>
                                <canvas id="faturamento_chart"></canvas>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            <!-- <table>
                <tbody>
                    <tr>
                        <td class="red-bold">&nbsp; &nbsp;(-) DEDUÇÕES FAT.</td>

                        <td class="red-bold">
                            <h2 class="numeroFormat"><?php echo $DeducaoFat ?></h2>

                        </td>
                    </tr>
                </tbody>
            </table>
            <table>
                <tbody>
                    <td class="black-bold">
                        &nbsp; &nbsp; FAT. LÍQUIDO

                    </td>
                    <td>
                        <h2 class="numeroFormat"><?php echo $FatLiquido; ?></h2>

                    </td>
                </tbody>
            </table> -->
            <table>
                <tbody>
                    <tr>
                        <td class="title">
                            <button id="PagsNaoRecorrentes_btn" aria-expanded="false" aria-controls="dropdown10" class="toggle-btn green-bold">
                                (+) PAGAMENTOS NÃO RECORRENTES
                                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </td>
                        <td class="green-bold">
                            <h2 class="numeroFormat"><?php echo $PagsNaoRecorrentes ?></h2>
                        </td>
                        <td class="graficos_rosquinha">
                            <div class="chart-wrapper">
                                <h2 class="porcent_fat"><?php echo "+" . $Porcent_byCat['pags_n_r'] . "%" ?></h2>
                                <canvas id="Pags_n_r_charts"></canvas>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div id="dropdown10" class="dropdown">
                <table>
                    <tbody>

                        <?php
                        $SubCats->data_seek(0);
                        while ($SubCats_ = $SubCats->fetch_assoc()) {

                            if ($SubCats_['Categoria'] == 'PAGAMENTOS NÃO RECORRENTES') {
                        ?>
                                <tr>
                                    <td class="green-bold title">&nbsp;&nbsp; <?php echo '(+) ' . $SubCats_['SubCategoria']; ?></td>

                                    <td class="green-bold">
                                        <h2 class="numeroFormat"><?php echo $SubCats_['total'] ?></h2>
                                    </td>
                                    <td class="green-bold graficos_rosquinha">
                                        <h2><?php echo  number_format(($SubCats_['total'] * 100) / $FatBruto, 2) . "%" ?></h2>
                                    </td>
                                </tr>
                        <?php }
                        } ?>
                    </tbody>
                </table>
            </div>
            <table>
                <tbody>
                    <tr>
                        <td class="title">
                            <button id="toggleBtn" aria-expanded="false" aria-controls="dropdown" class="toggle-btn red-bold">
                                (-) CUSTO
                                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </td>
                        <td class="red-bold">
                            <h2 class="numeroFormat"><?php echo $Custo; ?></h2>
                        </td>
                        <td class="graficos_rosquinha">
                            <div class="chart-wrapper">
                                <h2 class="porcent_fat"><?php echo "-" .  $Porcent_byCat['custo'] . "%" ?></h2>
                                <canvas id="custo_chart"></canvas>
                            </div>
                        </td>
                    </tr>
                    <!-- <tr>
                        <td class="black-normal">PAGAMENTO NÃO RECONHECIDO</td>
                    </tr> -->
                </tbody>
            </table>

            <div id="dropdown" class="dropdown">
                <table>
                    <tbody>

                        <?php
                        $SubCats->data_seek(0);
                        while ($SubCats_ = $SubCats->fetch_assoc()) {

                            if ($SubCats_['Categoria'] == 'CUSTO') {
                        ?>
                                <tr>
                                    <td class="red-bold title">&nbsp;&nbsp; <?php echo '(-) ' . $SubCats_['SubCategoria']; ?></td>

                                    <td class="red-bold">
                                        <h2 class="numeroFormat"><?php echo $SubCats_['total'] ?></h2>

                                    </td>
                                    <td class="red-bold graficos_rosquinha">
                                        <h2><?php echo  number_format(($SubCats_['total'] * 100) / $FatBruto, 2) . "%" ?></h2>

                                    </td>
                                </tr>
                        <?php }
                        } ?>
                    </tbody>
                </table>
            </div>

            <table>
                <tbody>
                    <tr>
                        <td class="title">
                            <button id="fatLiquidoBtn" aria-expanded="false" aria-controls="fatImpostoDropdown" class="toggle-btn red-bold">
                                (-) IMPOSTO

                                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </td>
                        <td class="red-bold">
                            <h2 class="numeroFormat"><?php echo $Imposto; ?></h2>

                        </td>
                        <td class="graficos_rosquinha">
                            <div class="chart-wrapper">
                                <h2 class="porcent_fat"><?php echo "-" . $Porcent_byCat['imposto'] . "%" ?></h2>
                                <canvas id="imposto_chart"></canvas>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div id="fatImpostoDropdown" class="dropdown">
                <table>
                    <tbody>

                        <?php
                        $SubCats->data_seek(0);
                        while ($SubCats_Imposto = $SubCats->fetch_assoc()) {

                            if ($SubCats_Imposto['Categoria'] == 'IMPOSTO') {
                        ?>
                                <tr>
                                    <td class="red-bold title">&nbsp;&nbsp; <?php echo '(-) ' . $SubCats_Imposto['SubCategoria']; ?></td>

                                    <td class="red-bold">
                                        <h2 class="numeroFormat"><?php echo $SubCats_Imposto['total'] ?></h2>

                                    </td>
                                    <td class="red-bold graficos_rosquinha">
                                        <h2><?php echo  number_format(($SubCats_Imposto['total'] * 100) / $FatBruto, 2) . "%" ?></h2>

                                    </td>
                                </tr>
                        <?php }
                        } ?>

                    </tbody>
                </table>
            </div>

            <table>
                <tbody>
                    <td class="black-bold title">
                        &nbsp; &nbsp; LUCRO BRUTO

                    </td>
                    <td>
                        <h2 class="numeroFormat"><?php echo $LucroBruto; ?></h2>

                    </td>
                    <td class="graficos_rosquinha">
                        <div class="chart-wrapper">
                            <h2 class="porcent_fat"><?php echo $Porcent_byCat['lucro_bruto'] . "%" ?></h2>
                            <canvas id="lucro_bruto_chart"></canvas>
                        </div>
                    </td>
                </tbody>
            </table>


            <table>
                <tbody>
                    <tr>
                        <td class="title">
                            <button id="despesaFixabtn" aria-expanded="false" aria-controls="dropdown3" class="toggle-btn red-bold">
                                (-) DESPESA FIXA
                                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </td>
                        <td class="red-bold">
                            <h2 class="numeroFormat"><?php echo $DespesaFixa ?></h2>
                        </td>

                        <td class="graficos_rosquinha">
                            <div class="chart-wrapper">
                                <h2 class="porcent_fat"><?php echo "-" .  $Porcent_byCat['despesa_fixa'] . "%" ?></h2>
                                <canvas id="despesa_fixa_chart"></canvas>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div id="dropdown3" class="dropdown">
                <table>
                    <tbody>
                        <?php
                        $SubCats->data_seek(0);
                        while ($SubCats_D_Fixa = $SubCats->fetch_assoc()) {

                            if ($SubCats_D_Fixa['Categoria'] == 'DESPESA FIXA') {
                        ?>
                                <tr>
                                    <td class="red-bold title">&nbsp;&nbsp; <?php echo '(-) ' . $SubCats_D_Fixa['SubCategoria']; ?></td>

                                    <td class="red-bold">
                                        <h2 class="numeroFormat"><?php echo $SubCats_D_Fixa['total'] ?></h2>

                                    </td>
                                    <td class="red-bold graficos_rosquinha">
                                        <h2><?php echo  number_format(($SubCats_D_Fixa['total'] * 100) / $FatBruto, 2) . "%" ?></h2>

                                    </td>
                                </tr>
                        <?php }
                        } ?>
                    </tbody>
                </table>
            </div>

            <table>
                <tbody>
                    <tr>
                        <td class="title">
                            <button id="d_variavel_btn" aria-expanded="false" aria-controls="dropdown4" class="toggle-btn red-bold">
                                (-) DESPESA VARIÁVEL
                                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </td>
                        <td class="red-bold">
                            <h2 class="numeroFormat"><?php echo $DespesaVariavel ?></h2>
                        </td>
                        <td class="graficos_rosquinha">
                            <div class="chart-wrapper">
                                <h2 class="porcent_fat"><?php echo "-" .  $Porcent_byCat['despesa_variavel'] . "%" ?></h2>
                                <canvas id="despesa_v_chart"></canvas>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div id="dropdown4" class="dropdown">
                <table>
                    <tbody>
                        <?php
                        $SubCats->data_seek(0);
                        while ($SubCats_D_vairavel = $SubCats->fetch_assoc()) {

                            if ($SubCats_D_vairavel['Categoria'] == 'DESPESA VARIÁVEL') {
                        ?>
                                <tr>
                                    <td class="red-bold title">&nbsp;&nbsp; <?php echo '(-) ' . $SubCats_D_vairavel['SubCategoria']; ?></td>

                                    <td class="red-bold">
                                        <h2 class="numeroFormat"><?php echo $SubCats_D_vairavel['total'] ?></h2>

                                    </td>
                                    <td class="red-bold graficos_rosquinha">
                                        <h2><?php echo  number_format(($SubCats_D_vairavel['total'] * 100) / $FatBruto, 2) . "%" ?></h2>

                                    </td>

                                </tr>
                        <?php }
                        } ?>

                    </tbody>
                </table>
            </div>
            <table>
                <tbody>
                    <tr>
                        <td class="title">
                            <button id="e_s_caixa_btn" aria-expanded="false" aria-controls="dropdown11" class="toggle-btn black-bold">
                                ENTRADA/SAIDA CAIXA
                                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </td>
                        <td class="black-bold">
                            <h2 class="numeroFormat"><?php echo $EntradaSaidaCaixa ?></h2>
                        </td>
                        <td class="graficos_rosquinha">
                            <div class="chart-wrapper">
                                <h2 class="porcent_fat"><?php echo $Porcent_byCat['entrada_saida']  . "%" ?></h2>
                                <canvas id="es_chart"></canvas>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div id="dropdown11" class="dropdown">
                <table>
                    <tbody>
                        <?php
                        $SubCats->data_seek(0);
                        while ($SubCats_E_S = $SubCats->fetch_assoc()) {

                            if ($SubCats_E_S['Categoria'] == 'ENTRADA/SAIDA CAIXA') {

                                if ($SubCats_E_S['SubCategoria'] == 'ENTRADA CAIXA MESMA TITULARIDADE') {
                        ?>
                                    <tr>
                                        <td class="green-bold title">&nbsp;&nbsp; <?php echo '(+) ' . $SubCats_E_S['SubCategoria']; ?></td>

                                        <td class="green-bold">
                                            <h2 class="numeroFormat"><?php echo $SubCats_E_S['total'] ?></h2>

                                        </td>
                                        <td class="red-bold graficos_rosquinha">
                                            <h2><?php echo  number_format(($SubCats_E_S['total'] * 100) / $FatBruto, 2) . "%" ?></h2>

                                        </td>
                                    </tr>

                                <?php } else if ($SubCats_E_S['SubCategoria'] == 'SAÍDE CAIXA MESMA TITULARIDADE') {
                                ?>
                                    <tr>
                                        <td class="red-bold title">&nbsp;&nbsp; <?php echo '(-) ' . $SubCats_E_S['SubCategoria']; ?></td>

                                        <td class="red-bold">
                                            <h2 class="numeroFormat"><?php echo $SubCats_E_S['total'] ?></h2>

                                        </td>
                                        <td class="red-bold graficos_rosquinha">
                                            <h2><?php echo  number_format(($SubCats_E_S['total'] * 100) / $FatBruto, 2) . "%" ?></h2>

                                        </td>
                                    </tr>
                        <?php
                                }
                            }
                        } ?>

                    </tbody>
                </table>
            </div>


            <table>
                <tbody>
                    <tr>
                        <td class="title">
                            <button id="c_investimentos_btn" aria-expanded="false" aria-controls="dropdown5" class="toggle-btn red-bold">
                                (-) CUSTOS C/ INVESTIMENTO
                                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </td>
                        <td class="red-bold">
                            <h2 class="numeroFormat"><?php echo $CustoInvestimentos ?></h2>
                        </td>
                        <td class="graficos_rosquinha">
                            <div class="chart-wrapper">
                                <h2 class="porcent_fat"><?php echo "-" .  $Porcent_byCat['custo_investimentos']  . "%" ?></h2>
                                <canvas id="custos_i_chart"></canvas>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div id="dropdown5" class="dropdown">
                <table>
                    <tbody>
                        <?php
                        $SubCats->data_seek(0);
                        while ($SubCats_C_investimentos = $SubCats->fetch_assoc()) {

                            if ($SubCats_C_investimentos['Categoria'] == 'CUSTOS C/ INVESTIMENTOS') {
                        ?>
                                <tr>
                                    <td class="red-bold title">&nbsp;&nbsp; <?php echo '(-) ' . $SubCats_C_investimentos['SubCategoria']; ?></td>

                                    <td class="red-bold">
                                        <h2 class="numeroFormat"><?php echo $SubCats_C_investimentos['total'] ?></h2>

                                    </td>
                                    <td class="red-bold graficos_rosquinha">
                                        <h2><?php echo  number_format(($SubCats_C_investimentos['total'] * 100) / $FatBruto, 2) . "%" ?></h2>

                                    </td>
                                </tr>
                        <?php }
                        } ?>
                    </tbody>
                </table>
            </div>
            <table>
                <tbody>
                    <td class="black-bold title">
                        &nbsp; &nbsp;MARGEM DE CONTRIBUIÇÃO

                    </td>
                    <td>
                        <h2 class="numeroFormat"><?php echo $MargemContribuicao; ?></h2>

                    </td>
                    <td class="graficos_rosquinha">
                        <div class="chart-wrapper">
                            <h2 class="porcent_fat"><?php echo $Porcent_byCat['margem_contribuicao'] . "%" ?></h2>
                            <canvas id="margem_c_chart"></canvas>
                        </div>
                    </td>
                </tbody>
            </table>

            <table>
                <tbody>
                    <tr>
                        <td class="title">
                            <button id="D_Financeira_btn" aria-expanded="false" aria-controls="dropdown6" class="toggle-btn red-bold">
                                (-) DESPESA FINANCEIRA
                                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </td>
                        <td class="red-bold">
                            <h2 class="numeroFormat"><?php echo $DespesaFinanceira ?></h2>
                        </td>
                        <td class="graficos_rosquinha">
                            <div class="chart-wrapper">
                                <h2 class="porcent_fat"><?php echo  "-" . $Porcent_byCat['despesa_financeira'] . "%" ?></h2>
                                <canvas id="despesa_f_chart"></canvas>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div id="dropdown6" class="dropdown">
                <table>
                    <tbody>
                        <?php
                        $SubCats->data_seek(0);
                        while ($SubCats_C_investimentos = $SubCats->fetch_assoc()) {

                            if ($SubCats_C_investimentos['Categoria'] == 'DESPESA FINANCEIRA') {
                        ?>
                                <tr>
                                    <td class="red-bold title">&nbsp;&nbsp; <?php echo '(-) ' . $SubCats_C_investimentos['SubCategoria']; ?></td>

                                    <td class="red-bold">
                                        <h2 class="numeroFormat"><?php echo $SubCats_C_investimentos['total'] ?></h2>

                                    </td>
                                    <td class="red-bold graficos_rosquinha">
                                        <h2><?php echo  number_format(($SubCats_C_investimentos['total'] * 100) / $FatBruto, 2) . "%" ?></h2>

                                    </td>
                                </tr>
                        <?php }
                        } ?>
                    </tbody>
                </table>
            </div>
            <table>
                <tbody>
                    <tr>
                        <td class="title">
                            <button id="R_financeira_btn" aria-expanded="false" aria-controls="dropdown7" class="toggle-btn green-bold">
                                (+) RECEITA FINANCEIRA
                                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </td>
                        <td class="green-bold">
                            <h2 class="numeroFormat"><?php echo $ReceitaFinanceira ?></h2>
                        </td>
                        <td class="graficos_rosquinha">
                            <div class="chart-wrapper">
                                <h2 class="porcent_fat"><?php echo "+" . $Porcent_byCat['receita_financeira'] . "%" ?></h2>
                                <canvas id="receita_f_chart"></canvas>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div id="dropdown7" class="dropdown">
                <table>
                    <tbody>
                        <?php
                        $SubCats->data_seek(0);
                        while ($SubCats_C_investimentos = $SubCats->fetch_assoc()) {

                            if ($SubCats_C_investimentos['Categoria'] == 'RECEITA FINANCEIRA') {
                        ?>
                                <tr>
                                    <td class="green-bold title">&nbsp;&nbsp; <?php echo '(+) ' . $SubCats_C_investimentos['SubCategoria']; ?></td>

                                    <td class="green-bold">
                                        <h2 class="numeroFormat"><?php echo $SubCats_C_investimentos['total'] ?></h2>

                                    </td>
                                    <td class="green-bold graficos_rosquinha">
                                        <h2><?php echo  number_format(($SubCats_C_investimentos['total'] * 100) / $FatBruto, 2) . "%" ?></h2>

                                    </td>
                                </tr>
                        <?php }
                        } ?>
                    </tbody>
                </table>
            </div>
            <table>
                <tbody>
                    <tr>
                        <td class="title">
                            <button id="outras_receitas_btn" aria-expanded="false" aria-controls="dropdown9" class="toggle-btn green-bold">
                                (+) OUTRAS RECEITAS
                                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </td>
                        <td class="green-bold">
                            <h2 class="numeroFormat"><?php echo $OutrasReceitas ?></h2>
                        </td>
                        <td class="graficos_rosquinha">
                            <div class="chart-wrapper">
                                <h2 class="porcent_fat"><?php echo  "+" . $Porcent_byCat['outras_receitas'] . "%" ?></h2>
                                <canvas id="outras_r_chart"></canvas>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div id="dropdown9" class="dropdown">
                <table>
                    <tbody>
                        <?php
                        $SubCats->data_seek(0);
                        while ($SubCats_C_investimentos = $SubCats->fetch_assoc()) {

                            if ($SubCats_C_investimentos['Categoria'] == 'OUTRAS RECEITAS') {
                        ?>
                                <tr>
                                    <td class="green-bold title">&nbsp;&nbsp; <?php echo '(+) ' . $SubCats_C_investimentos['SubCategoria']; ?></td>

                                    <td class="green-bold">
                                        <h2 class="numeroFormat"><?php echo $SubCats_C_investimentos['total'] ?></h2>

                                    </td>
                                    <td class="green-bold graficos_rosquinha">
                                        <h2><?php echo  number_format(($SubCats_C_investimentos['total'] * 100) / $FatBruto, 2) . "%" ?></h2>

                                    </td>
                                </tr>
                        <?php }
                        } ?>
                    </tbody>
                </table>
            </div>


            <table>
                <tbody>
                    <td class="black-bold title">
                        &nbsp; &nbsp;LUCRO LIQUIDO

                    </td>
                    <td>
                        <h2 class="numeroFormat"><?php echo $LucroLiquido; ?></h2>

                    </td>
                    <td class="graficos_rosquinha">
                        <div class="chart-wrapper">
                            <h2 class="porcent_fat"><?php echo $Porcent_byCat['lucro_liquido'] . "%" ?></h2>
                            <canvas id="lucro_l_chart"></canvas>
                        </div>
                    </td>
                </tbody>
            </table>

            <table>
                <tbody>
                    <tr>
                        <td class="title">
                            <button id="Bonus_Dividendos_btn" aria-expanded="false" aria-controls="dropdown8" class="toggle-btn red-bold">
                                (-) BÔNUS/DIVIDENDOS
                                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </td>
                        <td class="red-bold">
                            <h2 class="numeroFormat"><?php echo $BonusDividendos ?></h2>
                        </td>
                        <td class="graficos_rosquinha">
                            <div class="chart-wrapper">
                                <h2 class="porcent_fat"><?php echo "-" .  $Porcent_byCat['bonus_dividendos'] . "%" ?></h2>
                                <canvas id="bonus_d_chart"></canvas>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div id="dropdown8" class="dropdown">
                <table>
                    <tbody>
                        <?php
                        $SubCats->data_seek(0);
                        while ($SubCats_C_investimentos = $SubCats->fetch_assoc()) {

                            if ($SubCats_C_investimentos['Categoria'] == 'BÔNUS/DIVIDENDOS') {
                        ?>
                                <tr>
                                    <td class="red-bold title">&nbsp;&nbsp; <?php echo '(-) ' . $SubCats_C_investimentos['SubCategoria']; ?></td>

                                    <td class="red-bold">
                                        <h2 class="numeroFormat"><?php echo $SubCats_C_investimentos['total'] ?></h2>
                                    </td>
                                    <td class="red-bold graficos_rosquinha">
                                        <h2><?php echo  number_format(($SubCats_C_investimentos['total'] * 100) / $FatBruto, 2) . "%" ?></h2>

                                    </td>
                                </tr>
                        <?php }
                        } ?>
                    </tbody>
                </table>
            </div>


            <table>
                <tbody class="footer_fat <?php echo ($SaldoFinal < 0) ? 'Red_back' : 'Green_back'; ?>">
                    <tr class="saldo_final">

                        <td class="black-bold title">
                            &nbsp; &nbsp;SALDO FINAL

                        </td>
                        <td>
                            <h2 class="numeroFormat"><?php echo $SaldoFinal; ?></h2>

                        </td>
                        <td class="graficos_rosquinha">
                            <h2><?php echo ($FatBruto == 0) ? '0%' : number_format(($SaldoFinal * 100) / $FatBruto, 2) . "%" ?></h2>
                        </td>
                    </tr>
                </tbody>
            </table>


        </div>

        <script>
            function toggleDropdown(button, dropdown) {
                const expanded = button.getAttribute('aria-expanded') === 'true';
                button.setAttribute('aria-expanded', !expanded);
                if (!expanded) {
                    dropdown.style.display = 'block';
                } else {
                    dropdown.style.display = 'none';
                }
            }

            const toggleBtn = document.getElementById('toggleBtn');
            const dropdown = document.getElementById('dropdown');
            toggleBtn.addEventListener('click', () => {
                toggleDropdown(toggleBtn, dropdown);
            });

            const fatLiquidoBtn = document.getElementById('fatLiquidoBtn');
            const fatImpostoDropdown = document.getElementById('fatImpostoDropdown');
            fatLiquidoBtn.addEventListener('click', () => {
                toggleDropdown(fatLiquidoBtn, fatImpostoDropdown);
            });

            const despesaFixabtn = document.getElementById('despesaFixabtn');
            const dropdown3 = document.getElementById('dropdown3');
            despesaFixabtn.addEventListener('click', () => {
                toggleDropdown(despesaFixabtn, dropdown3);
            });

            const d_variavel_btn = document.getElementById('d_variavel_btn');
            const dropdown4 = document.getElementById('dropdown4');
            d_variavel_btn.addEventListener('click', () => {
                toggleDropdown(d_variavel_btn, dropdown4);
            });

            const c_investimentos_btn = document.getElementById('c_investimentos_btn');
            const dropdown5 = document.getElementById('dropdown5');
            c_investimentos_btn.addEventListener('click', () => {
                toggleDropdown(c_investimentos_btn, dropdown5);
            });

            const D_Financeira_btn = document.getElementById('D_Financeira_btn');
            const dropdown6 = document.getElementById('dropdown6');
            D_Financeira_btn.addEventListener('click', () => {
                toggleDropdown(D_Financeira_btn, dropdown6);
            });

            const R_financeira_btn = document.getElementById('R_financeira_btn');
            const dropdown7 = document.getElementById('dropdown7');
            R_financeira_btn.addEventListener('click', () => {
                toggleDropdown(R_financeira_btn, dropdown7);
            });

            const Bonus_Dividendos_btn = document.getElementById('Bonus_Dividendos_btn');
            const dropdown8 = document.getElementById('dropdown8');
            Bonus_Dividendos_btn.addEventListener('click', () => {
                toggleDropdown(Bonus_Dividendos_btn, dropdown8);
            });

            const outras_receitas_btn = document.getElementById('outras_receitas_btn');
            const dropdown9 = document.getElementById('dropdown9');
            outras_receitas_btn.addEventListener('click', () => {
                toggleDropdown(outras_receitas_btn, dropdown9);
            });
            const PagsNaoRecorrentes_btn = document.getElementById('PagsNaoRecorrentes_btn');
            const dropdown10 = document.getElementById('dropdown10');
            PagsNaoRecorrentes_btn.addEventListener('click', () => {
                toggleDropdown(PagsNaoRecorrentes_btn, dropdown10);
            });

            const e_s_caixa_btn = document.getElementById('e_s_caixa_btn');
            const dropdown11 = document.getElementById('dropdown11');
            e_s_caixa_btn.addEventListener('click', () => {
                toggleDropdown(e_s_caixa_btn, dropdown11);
            });
        </script>








        <script>
            function show_Add_div(btn) {
                const name = btn.getAttribute('name');
                const blackout = document.getElementById('blackout');
                const divs = document.querySelectorAll('.div_AdicionarNovo');
                // cancel_Add_div_()
                // Hide all dialogs first
                divs.forEach(div => {
                    div.classList.remove('active');
                });

                // Show the selected dialog
                const targetDiv = document.querySelector(`.div_AdicionarNovo[name="${name}"]`);
                if (targetDiv) {
                    targetDiv.classList.add('active');
                    blackout.classList.add('active');
                }
            }



            function cancel_Add_div() {
                const blackout = document.getElementById('blackout');
                const divs = document.querySelectorAll('.div_AdicionarNovo');

                divs.forEach(div => {
                    div.classList.remove('active');
                });

                blackout.classList.remove('active');
            }

            document.getElementById('blackout').addEventListener('click', cancel_Add_div);
        </script>





        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
    </div>
</div>
<script src="../../js/charts/charts.js"></script>
<?php
//include('rodape.php'); 
?>