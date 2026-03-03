<!-- <div style="display:none">  -->


<?php


error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once __DIR__ . ('/../Elements/menu.php');
include_once  __DIR__ . '/../../chamadas_sql/chamadas_relatorio.php';


require_once __DIR__ . '/../../security/acesso.php';
if (!temAcesso('RelatoriosOperacionais')) {
    erro_acesso('Acesso Negado', 'Você não tem acesso permitido à essa página! Deslogado por motivos de segurança.');
}

?>

<!-- </div> -->

<!DOCTYPE html>
<html lang="pt-br">


<head>

    <!-- <link rel="stylesheet" href="../../css/indexm.css">
    <link rel="stylesheet" href="../../css/servicos_m.css">
    <link rel="stylesheet" href="../../css/relatorios.css"> -->
    <link rel="stylesheet" href="../../css/formulario_relatorio.css">
    <link rel="stylesheet" href="../../css/datas.css">
    <script type="module" src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script type="module" src="../../js/formatar.js"></script>
    <script type="module" src="../../js/conta_pagar.js"></script>
</head>


<div class="Box-Dashbord">
    <div class="Conteudo-Dashbord">

        <div class="dashboard-header" id="header_dash">
            <div class="header_div">
                <div class="header-left">
                    <h1 class="page-title">Relatorios Operacionais</h1>
                    <p class="page-subtitle">Gerencie e acompanhe os relatórios e dados da operação</p>
                </div>
                <div class="header-controls">
                    <?php include_once __DIR__ . ('/../../datas/calendario_formulario_resumo.php'); ?>
                </div>
            </div>
        </div>



        <h1>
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
        <div class="dashboard-summary">


            <?php  while ($resultado_cliente_pagamento_periodo = $relatorio_cliente_pagamento_periodo->fetch_assoc()) { ?>
                <div class="summary-card" id="01">

                    <div class="card_r">

                        <h3>Clientes pago no periodo</h3>
                        <hr>
                        <h1><?php echo $resultado_cliente_pagamento_periodo['cliente']; ?></h1>
                    </div>

                </div>



            <?php } ?>



            <?php 
                while ($relatorio_cacambas = $relatorio_cacambas_em_obra_periodo->fetch_assoc()) { ?>

                    <div class="summary-card" id="02">
                        <div class="card_r">
                        <h3>Caçambas em obra <?php echo ($is_sem_filtro) ? 'geral' : 'no período'  ?> </h3>
                            <hr>
                            <h1><?php echo $relatorio_cacambas['c']; ?></h1>
                        </div>
                    </div>

            <?php } ?>

            <?php 
                while ($valor_cacambas = $relatorio_valor_cacambas_em_obra->fetch_assoc()) { ?>

                    <div class="summary-card" >
                        <div class="card_r">
                            <h3>Valor das caçambas em obra</h3>
                            <hr>
                        <h1 class="numeroFormat"><?php echo isset($valor_cacambas['valor_em_obra']) ? $valor_cacambas['valor_em_obra'] : 0; ?></h1>
                        </div>
                    </div>

            <?php } ?>



            <?php
                while ($resultado_clientes_periodo = $relatorio_clientes_periodo->fetch_assoc()) {
		?>

                <div class="summary-card" id="03">

                    <div class="card_r">
                    <h3>Qtde de Clientes no Periodo</h3>
                    <hr>
                    <h1><?php echo $resultado_clientes_periodo['cliente']; ?></h1>
                    </div>
                </div>
            <?php } ?>





            <?php while ($resultado_Novos_clientes_periodo = $relatorio_Novos_clientes_periodo->fetch_assoc()) { ?>

                <div class="summary-card" id="04">

                    <div class="summary-card" id="02">
                        <div class="card_r">
                            <h3>Qtde de Novos Clientes no Periodo</h3>
                            <hr>
                            <h1><?php echo $resultado_Novos_clientes_periodo['cliente']; ?></h1>
                        </div>
                    </div>

                </div>
            <?php } ?>


                <div class="summary-card" id="05">

                    <div class="summary-card" id="03">
                        <div class="card_r">
                            <h3>Gastos no período</h3>
                            <hr>
                     <h1 class="numeroFormat"><?php echo isset($variavel_total) ? $variavel_total : 0 ?></h1>
                        </div>
                    </div>

                </div>



            <?php while ($resultado_resumos_pedido = $resumos_pedido->fetch_assoc()) { ?>

                <div class="summary-card" id="21">

                    <div class="card_r">

                        <h3>Quantidade de Caçamba <br> Vendidas no Periodo</h3>
                        <hr>
                        <h1><?php echo $resultado_resumos_pedido['caçamba']; ?> un.</h1>
                    </div>


                </div>



                <div class="summary-card" id="22">

                    <div class="card_r">

                        <h3>Receita no periodo</h3>
                        <hr>
                        <h1 class="numeroFormat"><?php echo isset($resultado_resumos_pedido['valor']) ? $resultado_resumos_pedido['valor'] : 0; ?></h1>


                    </div>
                </div>




            <?php while ($resultado_valores_pagamento_periodo = $relatorio_valores_pagamento_periodo->fetch_assoc()) {

                $valor_receita = isset($resultado_resumos_pedido['valor']) ? (float)$resultado_resumos_pedido['valor'] : 0;
                $valor_pago = isset($resultado_valores_pagamento_periodo['pago']) ? (float)$resultado_valores_pagamento_periodo['pago'] : 0;
                
                $diferenca_receita_pago = $valor_receita - $valor_pago;
            ?>

                <div class="summary-card" id="01">

                    <div class="card_r">

                        <h3>Valor pago no periodo</h3>
                        <hr>
                        <h1 class="numeroFormat"><?php echo isset($resultado_valores_pagamento_periodo['pago']) ? $resultado_valores_pagamento_periodo['pago'] : 0; ?></h1>
                    </div>
                </div>


                <div class="summary-card" >
                        <div class="card_r">
                            <h3>Valor a receber</h3>
                            <hr>
                            <h1 class="numeroFormat"><?php echo isset($diferenca_receita_pago) ? $diferenca_receita_pago : 0; ?></h1>
                        </div>
                </div>

            <?php } ?>

        <?php } ?>



        </div>






        <div class="Quadro_resumo_tabelas">


            <div class="div_table">
                <table class="table-wrapper">


                    <div class="texto_resumo">

                        <h3>TOP 10 CLIENTES</h3>

                    </div>



                    <thead>



                        <tr>

                            <th style="text-align:center">Cliente</th>

                            <th style="text-align:center">n° caçambas</th>



                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        while ($resultado_top10ciente = $top10cliente->fetch_assoc()) {


                        ?>

                            <tr>

                                <td><a><?php echo $resultado_top10ciente['nome_cliente']; ?></a>

                                </td>

                                <td><a><?php echo $resultado_top10ciente['caçambas']; ?></a>

                                </td>



                            </tr>



                        <?php } ?>



                    </tbody>

                </table>



            </div>
            <div class="div_table">
                <table class="table-wrapper">


                    <div class="texto_resumo">

                        <h3>TOP 10 RECEITA POR CLIENTE</h3>

                    </div>



                    <thead>



                        <tr>

                            <th style="text-align:start">Cliente</th>

                            <th style="text-align:start">Valor</th>



                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        while ($resultado_top10valor = $top10valor->fetch_assoc()) {









                        ?>

                            <tr>





                                <td><a><?php echo $resultado_top10valor['nome_cliente']; ?></a>

                                </td>

                                <td><a><?php echo 'R$' ?><?php echo $resultado_top10valor['valor']; ?></a>

                                </td>



                            </tr>



                        <?php } ?>



                    </tbody>

                </table>



            </div>

            <div class="div_table">
                <table class="table-wrapper">


                    <div class="texto_resumo">

                        <h3>RECEITA POR MOTORISTA</h3>

                    </div>

                    <thead>





                        <tr>

                            <th style="text-align:start">Motorista</th>

                            <th style="text-align:center">Caçamba</th>

                            <th style="text-align:center">Valor</th>



                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        while ($resultado_motorista = $relatorio_motorista->fetch_assoc()) {

                        ?>

                            <tr>





                                <td><a><?php echo $resultado_motorista['Motorista_retirada']; ?></a>

                                </td>

                                <td><a><?php echo $resultado_motorista['qtde']; ?></a>

                                </td>

                                <td><a><?php echo 'R$' ?><?php echo $resultado_motorista['valor']; ?></a>

                                </td>



                            </tr>



                        <?php } ?>

                    </tbody>

                </table>





            </div>

        </div>



        <div class="Quadro_resumo_dados">
            <div class="summary-card chart-container">
                <h2>Top 10 Clientes</h2>
                <canvas id="salesChart"></canvas>

            </div>
            <div class="summary-card chart-container2">
                <h2>Receita por Motorista</h2>
                <canvas id="receitasMotoChart"></canvas>
            </div>


            <!-- <div style="display: flex; gap: 2rem;"> 
            
            <div class="summary-card chart-container">
                <h2>Receita por Motorista</h2>
                <canvas id="receitasMotoChart2"></canvas>
            </div>
            </div> -->



        </div>
        <div class="Quadro_resumo_dados">

            <div class="summary-card chart-container">
                <h2>Top 10 Receita por Cliente</h2>
                <canvas id="receitasChart"></canvas>
            </div>


        </div>



    </div>
</div>


<script src="../../js/charts/charts.js"></script>

</html>
<?php
//include('rodape.php'); 
?>
