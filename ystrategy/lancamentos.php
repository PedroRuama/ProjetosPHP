<?php include("./menu.php");
include("./controllers/chamadas_sql.php");
include './controllers/icons.php';

echo "<br>";
// echo print_r($_SESSION);
echo "<br>";


error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user'])) {

    header("Location: ./index.php");

    exit;
} else {
    $user = $_SESSION['user'];
}
$IconsObj = (object)$icons;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./style/lancamentos.css">
    <link rel="stylesheet" href="./style/resumos.css">
    <script src="./js/format.js"></script>
    <script src="./js/resumos.js"></script>
    <?php echo $IconsObj->link; ?>
</head>


<body>

    <div class="container">
        <div class="main">
            <div class="profile">
                <?php
                $simg = mysqli_query($conexao, "SELECT path FROM imgs_users where userID = '" . $_SESSION['userID'] . "'");
                $img = mysqli_fetch_array($simg);
                $row_img = mysqli_num_rows($simg);
                if ($row_img >= 1) {
                    $path = $img['path'];
                } else {
                    $path = './icons/user.png';
                }
                ?>
                <img alt="Profile Picture" src="<?= $path ?>" />
                <h2>
                    <?php echo $_SESSION['user']; ?>
                </h2>
                <p class="balance">
                    R$ <?= $u_financas['saldoAtual_amount'] ?>
                </p>
                <div class="hrs">
                    <div class="hr1"></div>
                    <div class="hr2"></div>
                </div>
                <br>
                <h3>Mês: <?= $text_mes[$u_financas['mes']] ?>/<?= $u_financas['ano'] ?></h3>
                <br>


                <div class="row">
                    <h3><b>-$ Hoje:</b> <br>R$ <?php echo isset($g_hoje['gastos_hj']) ? $g_hoje['gastos_hj'] : '0.00'; ?></h3>
                    <h3><b>-$ Semana:</b> <br>R$<?php echo isset($g_semana['gastos_semana']) ? $g_semana['gastos_semana'] : '0.00' ?></h3>
                </div>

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
                            <span class="value"><?= $u_financas['total_gastos'] ?></span>
                        </p>
                        <hr>
                        <div class="sub" onclick="show(this)">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="icon+">
                                <path d="M12 5V19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                <path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            </svg>
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="icon-" style="display: none;">
                                <path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
                        <div class="container_cad">

                            <form method="post" action="./controllers/addLancamento.php">
                                <div class="row">
                                    <div class="form-group">

                                        <input class="input_cad" type="number" id="valor" oninput="mascaraMoeda(this, event)" name="valor" step="0.01" min="0" placeholder="R$0,00" required>
                                    </div>

                                    <div class="form-group">
                                        <input class="input_cad" type="date" id="data" name="data" value="<?php echo date('Y-m-d') ?>" required>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="form-group">
                                        <input class="input_cad" type="text" id="descricao" name="descricao" placeholder="Descrição do gasto" required>
                                    </div>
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

                                </div>

                                <button type="submit" class="button_gasto">Adicionar Gasto</button>
                            </form>
                        </div>
                    </div>
                    <div class="summary recebimentos">
                        <h3>
                            RECEBIMENTOS
                        </h3>
                        <hr>
                        <p class="amount">
                            <span class="currency">R$</span>
                            <span class="value"> <?= $u_financas['total_recebimentos'] ?></span>
                        </p>
                        <hr>
                        <div class="add" onclick="show(this)">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="icon+">
                                <path d="M12 5V19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                <path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            </svg>
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="icon-" style="display: none;">
                                <path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
                        <div class="container_cad">

                            <form method="post" action="./controllers/addLancamento.php">
                                <div class="row">
                                    <div class="form-group">
                                        <!-- <label for="valor">R$ Valor</label> -->
                                        <input class="input_cad" type="number" oninput="mascaraMoeda(this, event)" id="valor" name="valor" step="0.01" min="0" placeholder="R$0,00" required>
                                    </div>

                                    <div class="form-group">
                                        <input class="input_cad" type="date" id="data" name="data" value="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="form-group">
                                        <input class="input_cad" type="text" id="descricao" name="descricao" placeholder="Descrição" required>
                                    </div>
                                    <div class="form-group">
                                        <?php $scat = mysqli_query($conexao, "SELECT * from categorias where (padrao_ys = 1 OR (padrao_ys = 0 AND userID=$userID)) and (tipo = 'recebimento' OR tipo='ambos')");
                                        ?>
                                        <select class="select_cad" id="categoria" name="categoria_id" required>
                                            <option value="" disabled selected>Categoria</option>
                                            <?php while ($cat = $scat->fetch_assoc()) {
                                            ?>
                                                <option value="<?= $cat['categoria_id'] ?>"><?= $cat['name'] ?></option>
                                            <?php }; ?>
                                        </select>
                                        <!-- <a href="config.php#addCat"> Add nova categoria +</a> -->
                                    </div>

                                    <!-- <div class="form-group">
                                        <label for="objetivo">Objetivo</label>
                                        <select id="objetivo" name="objetivo">
                                            <option value="" selected>Nenhum</option>
                                            <option value="viagem">Viagem</option>
                                            <option value="investimento">Investimento</option>
                                            <option value="emergencia">Fundo de Emergência</option>
                                        </select>
                                    </div> -->
                                </div>

                                <button type="submit" class="button_recebimento">Adicionar Recebimento</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="summary guardado">

                    <h3>
                        GUARDADO
                    </h3>
                    <hr>
                    <p class="amount">
                        <span class="currency">R$</span>
                        <span class="value"> <?= number_format($total_guardado, 2, '.', '') ?></span>
                    </p>
                    <hr>
                    <div class="add guardar" onclick="show(this)">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="icon+">
                            <path d="M12 5V19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            <path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        </svg>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="icon-" style="display: none;">
                            <path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        </svg>
                    </div>
                    <div class="container_cad">

                        <form method="post" action="./controllers/metas_controller.php">
                            <!-- From Uiverse.io by Yaya12085 -->
                            <div class="radio-inputs">
                                <label class="radio">
                                    <input type="radio" value="guardar_r" name="radio" checked="">
                                    <span class="name">GUARDAR</span>
                                </label>
                                <label class="radio">
                                    <input type="radio" value="resgatar_r" name="radio">
                                    <span class="name">RESGATAR</span>
                                </label>


                            </div>
                            <div class="row">

                                <div class="row">
                                    <div class="form-group">
                                        <!-- <label for="valor">R$ Valor</label> -->
                                        <input class="input_cad" type="number" oninput="mascaraMoeda(this, event)" id="valor" name="valor" step="0.01" min="0" placeholder="R$0,00" required>
                                    </div>

                                    <div class="form-group">
                                        <?php $smeta = mysqli_query($conexao, "SELECT * from metas where userID = $userID");
                                        ?>
                                        <select class="select_cad" name="meta_id" required>
                                            <option value="" disabled selected>EM</option>
                                            <?php while ($meta = $smeta->fetch_assoc()) {
                                            ?>
                                                <option value="<?= $meta['meta_id'] ?>"><?= $meta['name'] ?>: <?= $meta['atual_amount'] ?></option>
                                            <?php }; ?>
                                        </select>
                                        <!-- <a href="config.php#addCat"> Add nova categoria +</a> -->
                                    </div>
                                </div>

                            </div>

                            <button type="submit" class="button_guardado">Guardar/Resgatar</button>
                        </form>
                    </div>
                </div>
            </div>
            <div style="display: flex; flex-wrap: wrap; flex: 3; height: 50%;">

                <div class="fixed-expense">
                    <div class="alert">
                        !
                    </div>
                    <h3>
                        Próximo Gasto Fixo
                    </h3>
                    <?php
                    $s_gActives = mysqli_query($conexao, "SELECT * from gastos_fixos WHERE is_active = 1 AND userID = $userID ORDER BY start_date ASC");
                    while ($Gast = $s_gActives->fetch_assoc()) {

                    ?>

                        <div class="next-expense">
                            <p>
                                R$ <?= $Gast['amount']; ?>
                            </p>
                            <p>
                                <?= $Gast['name']; ?>
                            </p>
                            <p class="date">
                                <?= str_pad($Gast['start_date'], 2, '0', STR_PAD_LEFT) ?>/<?= str_pad($u_financas['mes'], 2, '0', STR_PAD_LEFT); ?>
                            </p>
                        </div>

                    <?php } ?>
                </div>
                <div class="monthly-budget">
                    <h3>
                        Orçamento Mensal aproximado
                    </h3>
                    <table>
                        <thead>
                            <tr>
                                <th>
                                    R$
                                </th>
                                <th>
                                    Descrição
                                </th>
                                <th>
                                    Data
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $TotalGF = 0;
                            $s_g_fixoa = mysqli_query($conexao, "SELECT * from gastos_fixos WHERE userID = $userID ORDER BY start_date ASC");
                            while ($GastF = $s_g_fixoa->fetch_assoc()) {
                            ?>
                                <tr>
                                    <td>
                                        R$ <?= $GastF['amount'];


                                            $TotalGF += $GastF['amount'];
                                            ?>
                                    </td>
                                    <td>
                                        <?= $GastF['name'] ?>
                                    </td>
                                    <td>
                                        <?= str_pad($GastF['start_date'], 2, '0', STR_PAD_LEFT) ?>/<?= str_pad($u_financas['mes'], 2, '0', STR_PAD_LEFT); ?>
                                    </td>
                                </tr>

                            <?php } ?>
                        </tbody>
                    </table>
                    <br>
                    <div class="total">
                        <p>
                            Total previsto: R$ <?php echo $TotalGF ?>
                        </p>
                    </div>
                    <div class="manage">
                        Gerenciar Gastos Fixos
                    </div>
                </div>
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
                            <th>
                                R$
                            </th>
                            <th>
                                Desc.
                            </th>
                            <th>
                                Categoria
                            </th>
                            <th>
                                Data
                            </th>
                            <!-- <th></th> -->
                        </tr>

                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="form-group">
                                    <input class="input_cad" size="5" id="valor" type="number" oninput="mascaraMoeda(this, event); busc_g(this)" name="valor" step="0.01" min="0" placeholder="0,00">
                                </div>

                            </td>
                            <td>

                                <div class="form-group">
                                    <input class="input_cad" type="text" id="descricao" oninput=" busc_g(this)" name="descricao" placeholder="Descrição do gasto" required>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <!-- <label for="categoria">Categoria</label> -->
                                    <?php $scat = mysqli_query($conexao, "SELECT * from categorias where (padrao_ys = 1 OR (padrao_ys = 0 AND userID=$userID)) and (tipo = 'gasto' OR tipo='ambos')");
                                    ?>
                                    <select class="select_cad" id="categoria" oninput=" busc_g(this)" name="categoria_id" required>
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
                                    <input class="input_cad" type="date" oninput=" busc_g(this)" id="data" name="data" value="<?php echo date('Y--d') ?>" required>
                                </div>

                            </td>
                            <td>

                                <div class="form-group">
                                    <button input class="input_cad limpar gastos" type="button" onclick=" busc_g(this)" name="limpar">LIMPAR FILTRO</button>
                                </div>

                            </td>
                        </tr>

                        <?php

                        $sgastos = mysqli_query($conexao, "SELECT * FROM transacoes WHERE userID = $userID and mes_id = " . $u_financas['mes_id'] . " AND (tipo = 'gasto' OR tipo is NULL) ORDER BY transacoes_id DESC");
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
                                $query_baixa = "UPDATE contas_pagar SET pago = 1, banco = :b, valor_p = :val_p, data_p = :dt_p";
                                $exec_baixa = $pdo->prepare($query_baixa);

                                $exec_baixa->execute([
                                // ':p' => $pago,
                                ':b' => $banco,
                                ':val_p' => $valor_p,
                                ':dt_p' => $data_p
                                ]); <td>
                                    <?php echo date('d/m/Y', strtotime($gastos['data_transacao'])) ?>
                                </td>
                                <td>
                                    <?php
                                    // if ($gastos['tipo_operacao'] == 'normal' && $u_financas_C['mes'] == $u_financas['mes']) {
                                    ?>
                                    <!-- <form action="./controllers/delete.php" method="post" onsubmit="return confirm('Tem certeza que deseja deletar <?php echo $gastos['name'] ?> ?')">
                                            <input type="text" style="display: none;" value="<?php echo $gastos['transacoes_id'] ?>" name="id">
                                            <input type="text" style="display: none;" value="transacoes" name="tabela">
                                            <input type="text" style="display: none;" value="transacoes_id" name="name_id_tb">

                                            <button type="submit" class="delete_btn">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form> -->
                                    <?php
                                    // }
                                    ?>
                                </td>
                            </tr>
                        <?php } ?>

                    </tbody>
                </table>
            </div>
            <div class="expenses ">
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
                            <th>
                                R$
                            </th>
                            <th>
                                Desc.
                            </th>
                            <th>
                                Categoria
                            </th>
                            <th>
                                Data
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $sgastos = mysqli_query($conexao, "SELECT * FROM transacoes WHERE userID = $userID and mes_id = " . $u_financas['mes_id'] . " AND (tipo = 'recebimento') ORDER BY transacoes_id DESC");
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

        </div>
    </div>

    <script>
        let f = 1;

        function show(card) {
            f = f * (-1)
            console.log('que poha ta acontecendo');

            document.getElementsByClassName
            const isMobile = window.innerWidth <= 768;
            if (f < 0) {
                card.parentElement.classList.add('extendido');
                card.style = "transform: rotate(180deg);"
                card.parentElement.getElementsByClassName('container_cad')[0].style = 'display:flex'
                card.getElementsByClassName('icon+')[0].style = "display: none"
                card.getElementsByClassName('icon-')[0].style = "display: flex"
                //  console.log(card.parentElement.parentElement);


                if (isMobile) {


                    if (card.classList.contains('add')) {
                        card.parentElement.parentElement.style = " flex-direction: column-reverse; height:auto;"
                        card.parentElement.style = " width:90%;"
                    } else {
                        card.parentElement.parentElement.style = "flex-direction: column; height:auto;"
                        card.parentElement.style = " width:90%;"
                    }



                }
            } else {
                card.parentElement.classList.remove('extendido');
                card.style = "transform: rotate(-90deg);"
                card.parentElement.getElementsByClassName('container_cad')[0].style = 'display:none'
                card.getElementsByClassName('icon-')[0].style = "display: none"
                card.getElementsByClassName('icon+')[0].style = "display: flex"
                card.parentElement.parentElement.style = "flex-direction: row; height:auto;"

                if (isMobile) {

                    if (card.classList.contains('guardar')) {
                        card.parentElement.parentElement.style = "flex-direction:;; height:; "
                        card.parentElement.style = " width:;"
                    } else {
                        card.parentElement.parentElement.style = "flex-direction: row; height: 60px;"
                        card.parentElement.style = " width:;"


                    }

                }
            }
            // console.log(f);


        }
    </script>


</body>

</html>