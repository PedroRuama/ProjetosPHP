<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'menu.php';

include './controllers/icons.php';
$IconsObj = (object)$icons;
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="./style/lancamentos.css">
    <link rel="stylesheet" href="./style/resumos.css">
    <?php echo $IconsObj->link; ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>


<body>

    <form action="./controllers/consulta.php" method="post" class="form_mes_select" id="forms_mes">

        <?php
        $financas_hitoric_S = mysqli_query($conexao, "SELECT mes, ano from  financas_mes where userID = $userID");

        while ($financas_hitoric = $financas_hitoric_S->fetch_assoc()) {
            $mesS = $financas_hitoric['mes'];
            $anoS = $financas_hitoric['ano'];
            //  echo ($Consulta['mes'] == $mesS && $Consulta['ano'] == $anoS) ? 'active_div_mes_consulta' : 'div_mes_consulta' 
        ?>
            <div class="<?php echo (($Consulta['mes'] == $mesS && $Consulta['ano'] == $anoS)) ? 'active_div_mes_consulta' : 'div_mes_consulta' ?>" onclick="MesConsulta(this)">
                <h3><?php echo $text_mes[$mesS] ?>/<?= $anoS ?></h3>
                <span class="mes" style="display: none;"> <?php echo $financas_hitoric['mes'] ?></span>
                <span class="ano" style="display: none;"><?php echo $financas_hitoric['ano'] ?></span>

            </div>


        <?php
        }
        ?>

        <input type="text" name="mes" class="mes_s" id="mes_s" style="display: none;">
        <input type="text" name="ano" class="ano_s" id="ano_s" style="display: none;">
        <button input type="submit" name="acao" class="btn_sub" style="display: none;"></button>


    </form>
    <div class="container">
        <div class="main">

            <div class="profile">

                <h3>Mês: <?= $text_mes[$u_financas_C['mes']] ?>/<?= $u_financas['ano'] ?></h3>
                <p class="balance2">
                    Inicial R$ <?= $u_financas_C['inicial_amount'] ?>
                </p>
                <div class="hrs">
                    <div class="hr2"></div>
                    <div class="hr1"></div>
                </div>
                <p class="balance">
                    Final R$ <?= $u_financas_C['saldoAtual_amount'] ?>
                </p>
                <br>
                <br>
            </div>


            <div class="gerencia_financas_div">
                <div class="lancamentos_div">

                    <div class="summary gastos">
                        <h3>
                            GASTOS
                        </h3>
                        <hr>
                        <p class="amount">

                            <span class="currency">R$</span>
                            <span class="value"><?= $u_financas_C['total_gastos'] ?></span>
                        </p>
                        <hr>
                        <br>
                    </div>
                    <div class="summary recebimentos">
                        <h3>
                            RECEBIMENTOS
                        </h3>
                        <hr>
                        <p class="amount">
                            <span class="currency">R$</span>
                            <span class="value"> <?= $u_financas_C['total_recebimentos'] ?></span>
                        </p>
                        <hr>
                        <br>

                    </div>
                </div>
            </div>
            <div class="container_categ">
                <h2>Category Icons</h2>
                <ul class="list-with-text">

                    <?php

                    while ($Cat_dados = mysqli_fetch_array($CatS_C)) {
                        $categoria = $Cat_dados['categoria'];
                    ?>
                        <li>
                            <div class="icon-box"><?php echo isset($IconsObj->$categoria) ? $IconsObj->$categoria : $IconsObj->default;
                                                    ?></div>
                            <div class="text-content">
                                <p class="title"><?= $categoria ?></p>
                                <p>Descrição da categoria</p>
                            </div>
                            <div class="amount">R$ <?= $Cat_dados['total'] ?></div>
                        </li>

                    <?php }
                    ?>
                </ul>
            </div>




            <div class="expenses">
                <h3 class="gastos">
                    LISTA GASTOS


                </h3>

                <!-- <div class="sub">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 5V19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        <path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </div> -->
                <table>
                    <thead>
                        <tr>
                            <th>R$</th>
                            <th>Desc.</th>
                            <th>Categoria</th>
                            <th>Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="form-group">

                                    <input class="input_cad" type="number" id="valor" oninput="mascaraMoeda(this, event)" name="valor" step="0.01" min="0" placeholder="R$0,00" required>
                                </div>

                            </td>
                            <td>

                                <div class="form-group">
                                    <input class="input_cad" type="text" id="descricao" name="descricao" placeholder="Descrição do gasto" required>
                                </div>
                            </td>
                            <td>
                                 <div class="form-group">
                                        <!-- <label for="categoria">Categoria</label> -->
                                        <?php $scat = mysqli_query($conexao, "SELECT * from categorias where (padrao_ys = 1 OR (padrao_ys = 0 AND userID=$userID)) and (tipo = 'gasto' OR tipo='ambos')");
                                        ?>
                                        <select class="select_cad" id="categoria" name="categoria_id" required>
                                            <option value="" disabled selected>Categoria</option>
                                            <?php while ($cat = $scat->fetch_assoc()) {

                                            ?>
                                                <option value="<?= $cat['categoria_id'] ?>"><?= $cat['name'] ?></option>
                                            <?php }; ?>
                                        </select>
                                        <!-- <a href="config.php#addCat"> Add nova categoria + </a> -->
                                    </div>
                            </td>
                            <td>

                                <div class="form-group">
                                    <input class="input_cad" type="date" id="data" name="data" value="<?php echo date('Y--d') ?>" required>
                                </div>

                            </td>
                        </tr>
                        <?php

                        $sgastos = mysqli_query($conexao, "SELECT * FROM transacoes WHERE userID = $userID and mes_id = " . $u_financas_C['mes_id'] . " AND (tipo = 'gasto' OR tipo is NULL) ORDER BY transacoes_id DESC");
                        while ($gastos = mysqli_fetch_array($sgastos)) {
                        ?>
                            <tr>
                                <td class="gastos">
                                    R$ <?= $gastos['amount']; ?>
                                </td>
                                <td>
                                    <?= $gastos['name']; ?>
                                </td>
                                <td>
                                    <?= $gastos['categoria']; ?>
                                </td>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($gastos['data_transacao'])) ?>
                                </td>
                            </tr>
                        <?php } ?>

                    </tbody>
                </table>
            </div>
            <div class="expenses">
                <h3 class="recebimentos">
                    LISTA RECEBIMENTOS


                </h3>

                <!-- <div class="sub">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 5V19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        <path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </div> -->
                <table>
                    <thead>
                        <tr>
                            <th> R$</th>
                            <th>Desc.</th>
                            <th>Categoria</th>
                            <th>Data</th>
                        </tr>
                       
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $sgastos = mysqli_query($conexao, "SELECT * FROM transacoes WHERE userID = $userID and mes_id = " . $u_financas_C['mes_id'] . " AND (tipo = 'recebimento') ORDER BY transacoes_id DESC");
                        while ($gastos = mysqli_fetch_array($sgastos)) {
                        ?>
                            <tr>
                                <td class="recebimentos">
                                    R$ <?= $gastos['amount']; ?>
                                </td>
                                <td>
                                    <?= $gastos['name']; ?>
                                </td>
                                <td>
                                    <?= $gastos['categoria']; ?>
                                </td>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($gastos['data_transacao'])) ?>
                                </td>
                            </tr>
                        <?php } ?>

                    </tbody>
                </table>
            </div>

            <div class="chart-container">
                <h2>Gráfico valor gasto por Categorias</h2>
                <canvas id="salesChart"></canvas>
            </div>

            <div class="chart-container">
                <h2>Gráficos Recebimentos por tempo</h2>
                <canvas id="recebimentosChart"></canvas>
            </div>


            <script src="./js/charts/charts.js"></script>

        </div>
    </div>

</body>
<script>
    function MesConsulta(mes_select) {
        var forms = document.getElementById('forms_mes');
        console.log(forms);

        var mes_s = forms.getElementsByClassName("mes_s")[0];
        var ano_s = forms.getElementsByClassName("ano_s")[0];



        // console.log(mes_select.getElementsByClassName('mes')[0]);

        mes_s.value = mes_select.getElementsByClassName('mes')[0].innerHTML
        ano_s.value = mes_select.getElementsByClassName('ano')[0].innerHTML

        forms.getElementsByClassName("btn_sub")[0].click()



    }
</script>


</html>