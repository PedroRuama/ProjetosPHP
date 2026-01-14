<!-- <div style="display:none">  -->

<?php


// error_reporting(E_ALL);
// ini_set('display_errors', 1);

include('../Elements/menu.php');


?>

<!-- </div> -->



<?php



include_once '../../Consultas_sql/chamadas_relatorio.php';



?>

<head>

    <link rel="stylesheet" href="../../css/indexm.css">
    <link rel="stylesheet" href="../../css/servicos_m.css">
    <link rel="stylesheet" href="../../css/relatorios.css">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=1370, user-scalable=yes, maximum-scale=10.0">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../../js/formatar.js"></script>
    <script src="../../js/conta_pagar.js"></script>
</head>


<div class="Box-Dashbord">
    <div class="Conteudo-Dashbord">


        <div class="resumo12" id="20">

            <?php include_once('../../datas/calendario_formulario_resumo.php'); ?>



        </div>

        <br>

        <div class="Quadro_resumo_dados">



            <?php while ($resultado_resumos_pedido = $resumos_pedido->fetch_assoc()) { ?>

                <div class="resumo11" id="21">



                    <div class="card_r">

                        <h3>Quantidade de Caçamba <br> Vendidas no Periodo</h3>
                        <hr>
                        <h1><?php echo $resultado_resumos_pedido['caçamba']; ?> un.</h1>
                    </div>


                </div>



                <div class="resumo11" id="22">

                    <div class="card_r">

                        <h3>Receita no periodo</h3>
                        <hr>
                        <h1 class="numeroFormat"><?php echo isset($resultado_resumos_pedido['valor']) ? $resultado_resumos_pedido['valor'] : 0; ?></h1>


                    </div>
                </div>

                <div class="resumo11" id="01">



                    <?php while ($resultado_valores_pagamento_periodo = $relatorio_valores_pagamento_periodo->fetch_assoc()) { ?>


                        <div class="card_r">

                            <h3>Valor pago no periodo</h3>
                            <hr>
                            <h1 class="numeroFormat"><?php echo isset($resultado_valores_pagamento_periodo['pago']) ? $resultado_valores_pagamento_periodo['pago'] : 0; ?></h1>
                        </div>


                    <?php } ?>
                </div>

                <!-- 
                <div class="resumo11" id="02">

                    <div class="card_r">

                        <h3>Valor pago apos vencimento</h3>
                        <hr>
                        <h1><?php echo 'R$' ?><?php echo $resultado_valores_pagamento_periodo['inadimplente']; ?></h1>
                    </div>

                </div> -->



            <?php } ?>
        </div>





        <br>
        <br>



        <div class="Quadro_resumo_dados">

            <?php while ($resultado_cliente_pagamento_periodo = $relatorio_cliente_pagamento_periodo->fetch_assoc()) { ?>
                <div class="resumo11" id="01">

                    <div class="card_r">

                        <h3>Clientes pago no periodo</h3>
                        <hr>
                        <h1><?php echo $resultado_cliente_pagamento_periodo['cliente']; ?></h1>
                    </div>

                </div>



                <div class="resumo11" id="02">
                    <div class="card_r">
                        <h3>Clientes pago apos vencimento</h3>
                        <hr>
                        <h1><?php echo $resultado_cliente_pagamento_periodo['inadimplentes']; ?></h1>
                    </div>
                </div>



            <?php } ?>

        </div>

        <br>
        <br>

        <div class="Quadro_resumo_dados">
            <div class="resumo11" id="03">

                <?php while ($resultado_clientes_periodo = $relatorio_clientes_periodo->fetch_assoc()) { ?>

                    <div class="resumo11" id="02">
                        <div class="card_r">
                            <h3>Qtde de Clientes no Periodo</h3>
                            <hr>
                            <h1><?php echo $resultado_clientes_periodo['cliente']; ?></h1>
                        </div>
                    </div>
                <?php } ?>
            </div>




            <div class="resumo11" id="04">

                <?php while ($resultado_Novos_clientes_periodo = $relatorio_Novos_clientes_periodo->fetch_assoc()) { ?>

                    <div class="resumo11" id="02">
                        <div class="card_r">
                            <h3>Qtde de Novos Clientes no Periodo</h3>
                            <hr>
                            <h1><?php echo $resultado_Novos_clientes_periodo['cliente']; ?></h1>
                        </div>
                    </div>

                <?php } ?>
            </div>

        </div>
        <br>
        <br>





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

                            <th style="text-align:center">Cliente</th>

                            <th style="text-align:center">Valor</th>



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

                            <th style="text-align:center">Motorista</th>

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
        <br>


        <div class="Quadro_resumo_dados">
            <div class="chart-container">
                <h2>Top 10 Clientes</h2>
                <canvas id="salesChart"></canvas>
            </div>

            <div class="chart-container2">
                <h2>Top 10 Receita por Cliente</h2>
                <canvas id="receitasChart"></canvas>
            </div>
            <div class="chart-container2">
                <h2>Receita por Motorista</h2>
                <canvas id="receitasMotoChart"></canvas>
            </div>

            <!-- <div style="display: flex; gap: 2rem;"> 
            
            <div class="chart-container">
                <h2>Receita por Motorista</h2>
                <canvas id="receitasMotoChart2"></canvas>
            </div>
            </div> -->



        </div>

      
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