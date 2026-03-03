<!DOCTYPE html>

<html lang="pt-br">



<head>

    <!-- <link rel="stylesheet" href="./css/reset.css"> -->

    <!-- <link rel="stylesheet" href="../../css/indexm.css">
    <link rel="stylesheet" href="../../css/servicos_m.css"> -->
    <!-- <link rel="stylesheet" href="../../css/form_rt.css"> -->
    <!-- <link rel="stylesheet" href="../../css/form_m_servicos.css"> -->
    <link rel="stylesheet" href="../../css/datas.css">
    <link rel="stylesheet" href="../../css/visao_geral.css">
    <link rel="stylesheet" href="../../css/form_rt.css">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../../logo/logo (1).ico" type="image/x-icon">
    <title>Mundial Entulhos / Cadastros</title>

</head>



<?php


include_once __DIR__ . '/../Elements/menu.php';
include_once __DIR__ . '/../../BD/conexao.php';


require_once __DIR__ . '/../../security/acesso.php';
if (!temAcesso('Resumos') && !isset($_SESSION['motorista'])) {
    erro_acesso('Acesso Negado', 'Você não tem acesso permitido à essa página! Deslogado por motivos de segurança.');
}


include_once __DIR__ . ('/../../chamadas_sql/chamadas_sql.php');
include_once __DIR__ . '/../../chamadas_sql/chamadas_fms.php';

?>



<?php



// VISÃO consulta pedido em aberto

$sessin_tabela =  mysqli_query($conexao, "select * from cadastro where USUARIO = '$user' and (sessao = 'PEDIDO' or sessao = 'ADMINISTRADOR')") or die($mysqli_error);

while ($pagina = $sessin_tabela->fetch_assoc()) {

    $row = mysqli_num_rows($sessin_tabela);

    $_SESSION['pagina'] =  $pagina['USUARIO'];
}





if ($D_R_S_M = null) {

    $D_R_S_M1 = $D_R_S_M;
} else {

    $D_R_S_M1 = "'" . $D_R_S_M . "'";
}





$sql_serv_mot_resumo  =  mysqli_query($conexao, "select * from consulta where tabela = 'pedido'") or die($mysqli_error);

while ($R_S_M = $sql_serv_mot_resumo->fetch_assoc()) {

    $D_R_S_M = $R_S_M['entrega'];

    $Q = "SELECT * FROM `consulta` WHERE entrega = '' and tabela = 'pedido' ";

    $R = mysqli_query($conexao, $Q);

    $row11 = mysqli_num_rows($R);
}

?>
<script>
    function filtro_m_servicos(motorista) {

        // document.getElementById("div_menu").style.display = 'none'   
        document.getElementById("tr_totais").style.display = 'none'

        var motorista_tr = document.getElementsByClassName("motorista_tr")

        for (let index = 0; index < motorista_tr.length; index++) {
            // console.log("for");
            const LINHA = motorista_tr[index];
            let td = 0;
            while (td < LINHA.getElementsByTagName('td').length) {
                if (LINHA.getElementsByTagName('td')[td].innerHTML.includes(motorista)) {
                    LINHA.style.removeProperty("display");
                    // console.log('achado');

                    td = LINHA.getElementsByTagName('td').length
                    // td = motorista_tr.getElementsByTagName('td').length

                } else {
                    LINHA.style.display = 'none'
                }
                td++
            }
        }
    }


    function totais_Tresumo() {
        var td_entregas = document.getElementsByClassName("td_entregas");
        var td_trocas = document.getElementsByClassName("td_trocas");
        var td_retiradas = document.getElementsByClassName("td_retiradas");
        var td_totais = document.getElementsByClassName("td_totais");
        var val_entregas = 0;
        var val_trocas = 0;
        var val_retiradas = 0;
        var val_totais = 0;

        // Preencher a coluna "Total" em cada linha
        for (let index = 0; index < td_totais.length; index++) {
            const entregas = parseInt(td_entregas[index].innerHTML) || 0;
            const trocas = parseInt(td_trocas[index].innerHTML) || 0;
            const retiradas = parseInt(td_retiradas[index].innerHTML) || 0;
            const total = entregas + trocas + retiradas;

            td_totais[index].innerHTML = total; // Preenche o total na coluna
            if (!parseInt(td_totais[index].innerHTML)) {
                td_totais[index].parentElement.style.display = 'none'
            }
        }

        // Calcular os totais gerais para a última linha
        for (let index = 0; index < td_entregas.length; index++) {
            val_entregas += parseInt(td_entregas[index].innerHTML) || 0;
        }
        for (let index = 0; index < td_trocas.length; index++) {
            val_trocas += parseInt(td_trocas[index].innerHTML) || 0;
        }
        for (let index = 0; index < td_retiradas.length; index++) {
            val_retiradas += parseInt(td_retiradas[index].innerHTML) || 0;
        }
        for (let index = 0; index < td_totais.length; index++) {
            val_totais += parseInt(td_totais[index].innerHTML) || 0;
        }
        // Atualizar a última linha com os totais
        document.getElementById("td_Tentregas").innerHTML = val_entregas;
        document.getElementById("td_Ttrocas").innerHTML = val_trocas;
        document.getElementById("td_Tretiradas").innerHTML = val_retiradas;
        document.getElementById("td_TTotais").innerHTML = val_totais;
    }
</script>




<?php




?>
<div class="Box-Dashbord">
    <div class="Conteudo-Dashbord">


        <div class="dashboard-header" id="header_dash">
            <div class="header_div">
                <div class="header-left">
                    <h1 class="page-title">Resumos Diários / Visão Geral</h1>
                    <p class="page-subtitle">Dados resuidos dos serviços diários</p>
                </div>
                <div class="header-controls">


                    <!-- <button class="btn-add-order" name="NewPedido" type="button" onclick="show_Add_div(this)"> + Gerir Pedido</button>
                        <button class="btn-add-order" name="NewConta" type="button" onclick="show_Add_div(this)"> + Conta Receber</button>
                        <button class="btn-add-order" name="IncluirPedido" type="button" onclick="show_Add_div(this)">+ Incluir Pedido</button>-->


                    <div class="calendario-servico no-print">
                        <form action="../../datas/data_consulta_servico.php?resumos" method="post">
                            <!-- <select class="filter-dropdown">

                                <option name="MUNDIAL"
                                    onclick="window.location.href='../../controllers/tipo_se_select.php?MUNDIAL'"
                                    <?php if ($_SESSION['TIPO_SE'] == 'MUNDIAL') echo "checked"; ?>>Filial: Mundial</option>
                                <option name="FORMIGA"
                                    onclick="window.location.href='../../controllers/tipo_se_select.php?FORMIGA'"
                                    <?php if ($_SESSION['TIPO_SE'] == 'FORMIGA') echo "checked"; ?>>Filial: Formiga</option>
                            </select> -->
                            <!-- <h2>Escolher data dos serviços:</h2> -->
                            <div class="inputGroup">
                                <input size="45" minlength="0" maxlength="45" type="date" name="d_inicio" id="d_inicio" value='<?php echo $im ?>' placeholder="">
                            </div>
                            <div class="inputGroup">
                                <button type="submit" name="acao">Confirmar Data serviço</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
        <br>
        <div class="tabela-resumo">

            <div class="container_tabelas">
                <div class="alingV">
                    <h2 class="h1_title">Resumo por Motorista</h2>
                    <table id="tabela-resumo">

                        <thead>

                            <tr>

                                <th>Motorista</th>

                                <th>&nbsp;ENTREGAS&nbsp;</th>

                                <th>&nbsp;TROCAS&nbsp;</th>

                                <th>&nbsp;RETIRADAS&nbsp;</th>

                                <th>&nbsp;Total&nbsp;</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php

                            while ($peds = $e_a_p_m->fetch_assoc()) {

                                $n = explode(' ', $peds['motorista']);
                                $pN = $n[0]; // 'Carlos'

                            ?>

                                <tr class="motorista_tr count_motorista">
                                    <td><?php echo $pN; ?></td>

                                    <td class="td_entregas"><?php echo $peds['Entregar']; ?></td>

                                    <td class="td_trocas"><?php echo $peds['Trocar']; ?></td>

                                    <td class="td_retiradas"><?php echo $peds['Retirar']; ?></td>

                                    <td class="td_totais"></td>
                                </tr>

                            <?php } ?>

                            <tr id="tr_totais" style="font-weight: bold;">
                                <td>TOTAIS:</td>
                                <td id="td_Tentregas"></td>
                                <td id="td_Ttrocas"></td>
                                <td id="td_Tretiradas"></td>
                                <td id="td_TTotais"></td>

                            </tr>



                        </tbody>

                    </table>

                </div>

                <div class="alingV">
                    <h2 class="h1_title">Resumo por Motorista</h2>
                    <div class="summary-card" id="status_motorista">
                        <h3>Status dos Serviços</h3>
                        <div class="card_status_by_m">
                            <?php while ($statusM = $status_by_moto->fetch_assoc()) {
                                $n = explode(' ', $statusM['motorista']);
                                $pN = $n[0]; // 'Carlos'
                            ?>
                                <div class="inputGroup">
                                    <label for=""><?php echo $pN ?></label>
                                    <p class="card-info"><strong style="color: #22c55e;">✓ Finalizados:</strong> <span id="status-ok"><?php echo $statusM['realizados'] ?></span></p>
                                    <p class="card-info"><strong style="color: #3b82f6;">◉ Pendentes:</strong> <span id="status-pendente"><?php echo $statusM['pendentes']  ?></span></p>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>


            </div>
        </div>


        <!-- <div class="formulario_pesquisa_aterro_" id="div-01_">

            <?php

            // include('./datas/cal_at.php');

            ?>



            <table BORDER="1" cellpadding="15">


                <thead>

                    <tr>

                        <th>Aterro</th>

                        <th>Qntd</th>

                        <th>Valor Total</th>

                    </tr>

                </thead>
                <tbody>

                    <?php while ($arquivos = $consulta_aterro__->fetch_assoc()) { ?>



                        <tr>



                            <td><a>&nbsp;&nbsp;&nbsp;<?php echo $arquivos['aterro']; ?>&nbsp;&nbsp;&nbsp;</a></td>

                            <td><a>&nbsp;&nbsp;&nbsp;<?php echo $arquivos['qntd']; ?>&nbsp;&nbsp;&nbsp;</a></td>

                            <td><a>R$&nbsp;&nbsp;<?php echo $arquivos['Valor_total']; ?>&nbsp;&nbsp;&nbsp;</a></td>

                        </tr>


                    <?php } ?>

                </tbody>
            </table>

        </div> -->


        <div class="legenda_div no-print">
            <div class="legenda">
                <div class="topico" style="color:#485468">
                    Colocações:&nbsp;&nbsp;<div class="topico-C"></div>
                </div>
                &nbsp;&nbsp;&nbsp;
                <div class="topico" style="color:#882b2b">
                    Retiradas: &nbsp;&nbsp;<div class="topico-R"></div>
                </div>
                &nbsp;&nbsp;&nbsp;
                <div class="topico" style="color:#b3940c">
                    Trocas(Retirar/Colocar): &nbsp;&nbsp;<div class="topico-TR"></div>
                </div>
                &nbsp;&nbsp;&nbsp;
                <div class="topico" style="color:#278327">
                    Serviço Ok: &nbsp;&nbsp;<div class="topico-OK"></div>
                </div>
            </div>
            <button class="btn-add-order2" name="limpar" type="button" onclick="busc(this)"> <i class="fas fa-filter"></i>&nbsp;&nbsp;Limpar Filtro Tabela</button>
        </div>

        <div id="top-scrollbar-container">
            <div id="top-scrollbar-content"></div>
        </div>
        <div class="tabela-base">
            <!-- table-orders -->
            <div id="table-wrapper">
                <table>

                    <thead>

                        <tr>
                            <th style="text-align:center">N°</th>

                            <th></th>

                            <th style="text-align:center">Status<br> Serviço</th>

                            <th style="text-align:center">Cliente</th>

                            <th style="text-align:center">Endereço</th>

                            <th style="text-align:center">Nº Ende.</th>

                            <th style="text-align:center">Bairro</th>

                            <th style="text-align:center">Complemente</th>

                            <th style="text-align:center">Aterro</th>

                            <th style="text-align:center">Troca</th>

                            <th style="text-align:center">Motorista</th>

                            <th style="text-align:center">Data <br> Entrega</th>

                            <th style="text-align:center">Data <br>Retirada</th>






                        </tr>

                    </thead>


                    <?php
                    if (isset($_SESSION['motorista'])) {
                        $select_Bydata = mysqli_query($conexao, "SELECT * FROM `base_os` WHERE ((data_entrega = '$im' AND (status != 'Retirar' AND status != 'Retirado')) or (data_retirada = '$im' AND (status != 'Entregar' AND status != 'Entregue'))) AND  motorista like '%$user%' AND confirm_troca = 0

                        UNION ALL
                        -- separação/junção de trocas com base na relação de serviços do campo troca
                        SELECT * FROM `base_os` b 
                        WHERE (
                            b.data_retirada = '$im' 
                            AND b.status NOT IN ('Entregar', 'Entregue')
                            AND b.motorista LIKE '%$user%' 
                            AND b.confirm_troca = 1 
                            AND b.troca = (
                                SELECT b2.num_pedido 
                                FROM `base_os` b2 
                                WHERE b2.data_entrega = '$im' 
                                AND b2.status NOT IN ('Retirar', 'Retirado') 
                                AND b2.num_pedido = b.troca
                                LIMIT 1 
                            )
                        );
                        
                        ") or die($mysqli_error);;
                    } else {
                        $select_Bydata = mysqli_query($conexao, "SELECT * FROM `base_os` WHERE ((data_entrega = '$im' AND (status != 'Retirar' AND status != 'Retirado')) or (data_retirada = '$im' AND (status != 'Entregar' AND status != 'Entregue'))) AND confirm_troca = 0


                            UNION ALL
                        -- separação/junção de trocas com base na relação de serviços do campo troca
                            SELECT * FROM `base_os` b 
                            WHERE (
                                b.data_retirada = '$im' 
                                AND b.status NOT IN ('Entregar', 'Entregue')
                                AND b.confirm_troca = 1 
                                AND b.troca = (
                                    SELECT b2.num_pedido 
                                    FROM `base_os` b2 
                                    WHERE b2.data_entrega = '$im' 
                                    AND b2.status NOT IN ('Retirar', 'Retirado') 
                                    AND b2.num_pedido = b.troca
                                    LIMIT 1 -- Garante que a subquery retorne apenas um valor
                                )
                            );
                        ") or die($mysqli_error);;
                    }
                    ?>
                    <tbody id="tabela_resumos">


                        <tr class="filtros_on_table">
                            <td class="td_small">
                                <!-- n° -->
                                <div class="inputGroup table_f_in">
                                    <input size="" onkeyup="busc(this)" maxlength="45" type="name" name="filtro_pedido"
                                        value="">
                                </div>
                            </td>
                            <td></td>
                            <td>
                                <div class="inputGroup table_f_in">



                                    <select name="filtro_status" oninput="busc(this)">

                                        <option value=""></option>

                                        <?php

                                        $sql_status__ = mysqli_query($conexao, "select status from base_os GROUP BY status;") or die($mysqli_error);

                                        while ($status = $sql_status__->fetch_assoc()) { ?>

                                            <option value='<?php echo $status['status']; ?>'>

                                                <?php echo $status['status']; ?></option>

                                        <?php } ?>

                                    </select>
                                </div>
                            </td>

                            <td class="td_big">
                                <!-- cliente -->
                                <div class="inputGroup table_f_in">
                                    <input size="15" onkeyup="maiuscula(this); busc(this)" maxlength="45" type="name" name="filtro_nome_c"
                                        value="">

                                </div>
                            </td>

                            <td class="">
                                <!-- endereco -->
                                <div class="inputGroup table_f_in">

                                    <input onkeyup="busc(this)" maxlength="45" type="name" name="filtro_endereco_pedido"
                                        value="">
                                </div>

                            </td>


                            <td class="td_small">
                                <!-- nº ende -->
                                <div class="inputGroup table_f_in">

                                    <input size="7" onkeyup="busc(this)" maxlength="45" type="name" name="filtro_n_ende"
                                        value="">

                                </div>

                            </td>
                            <td>
                                <!-- bairro -->
                                <div class="inputGroup table_f_in">

                                    <input size="10" onkeyup="busc(this)" maxlength="45" type="name" name="filtro_bairro"
                                        value="">

                                </div>

                            </td>

                            <td>
                                <!-- complemento -->
                                <div class="inputGroup table_f_in">

                                    <input size="7" onkeyup="busc(this)" maxlength="45" type="name" name="filtro_complemento"
                                        value="">

                                </div>

                            </td>


                            <td>
                                <div class="inputGroup table_f_in">


                                    <select name="filtro_aterro_pedido" oninput="busc(this)">

                                        <option value=""></option>



                                        <?php
                                        $aterros_f__ = mysqli_query($conexao, "select * from base_aterro") or die($mysqli_error);


                                        while ($p_aterro_f = $aterros_f__->fetch_assoc()) { ?>

                                            <option value='<?php echo $p_aterro_f['Nome_aterro']; ?>'>

                                                <?php echo $p_aterro_f['Nome_aterro']; ?></option>

                                        <?php } ?>

                                    </select>


                                </div>
                            </td>


                            <td class="td_small">
                                <!-- troca -->
                                <div class="inputGroup table_f_in">
                                    <input maxlength="15" type="text" name="f_troca" onkeyup="busc(this)" value="">
                                </div>
                            </td>

                            <td>
                                <!-- motorista -->
                                <div class="inputGroup table_f_in">
                                    <select id="motorista" name="filtro_motorista" oninput="busc(this)" required>
                                        <option value=""></option>
                                        <?php
                                        $sql_c_motorista__ = mysqli_query($conexao, "select * from base_motorista") or die($mysqli_error);
                                        while ($b_motorista = $sql_c_motorista__->fetch_assoc()) {
                                            $i =  explode(' ', $b_motorista['nome_motorista']);
                                            $moto = $i[0];
                                        ?>

                                            <option value='<?php echo $b_motorista['nome_motorista']; ?>'>

                                                <?php echo $moto ?></option>

                                        <?php } ?>

                                    </select>

                                </div>

                            </td>

                            <td>
                                <!-- data entrega -->
                                <div class="inputGroup table_f_in">
                                    <input size="3" minlength="0" maxlength="45" type="date" name="d_entrega" id="d_entrega"
                                        value='' oninput="busc(this)">

                                </div>
                            </td>
                            <td>
                                <!-- d_retirada -->
                                <div class="inputGroup table_f_in">
                                    <input minlength="0" maxlength="45" type="date" name="d_retirada" id="d_retirada"
                                        value='' oninput="busc(this)">

                                </div>

                            </td>


                        </tr>
                        <?php

                        while ($ped = $select_Bydata->fetch_assoc()) {

                            $n = explode(' ', $ped['motorista']);

                            $pN = $n[0]; // 'Carlos'

                        ?>

                            <?php
                            // if ($ped['status'] == 'Retirado' || $ped['status'] == 'Entregue') {
                            // servico_OK
                            ?>


                            <tr class="tr_tabela">
                                <td class="num_pedido">

                                    <?php echo $ped['num_pedido']; ?>

                                </td>
                                <td class="status_tipo_td">
                                    <?php
                                    switch ($ped['status']) {
                                        case 'Retirar':
                                            // echo $ped['confirm_troca'] ? '<div class="topico-TR"></div><div class="topico-R"></div>' : '<div class="topico-R"></div>';
                                            echo $ped['confirm_troca'] ? '<div class="topico-TR"></div>' : '<div class="topico-R"></div>';

                                            break;

                                        case 'Entregar':
                                            // echo $ped['confirm_troca'] ? '<div class="topico-TR"></div><div class="topico-C">' : '<div class="topico-C"></div>';
                                            echo $ped['confirm_troca'] ? '<div class="topico-TR"></div>' : '<div class="topico-C"></div>';
                                            break;

                                        case 'Retirado' || 'Entregue':
                                            // echo $ped['confirm_troca'] ? '<div class="topico-TR"></div><div class="topico-OK"></div>' : '<div class="topico-OK"></div>';
                                            echo '<div class="topico-OK"></div>';
                                            # code...
                                            break;

                                        default:
                                            # code...
                                            break;
                                    }

                                    ?>

                                </td>
                              
                                <td class="status_" ><?php echo $ped['confirm_troca'] ? 'Troca' : $ped['status']; ?></td>

                                <td class="nome_c"><?php echo $ped['nome_cliente']; ?></td>

                                <!-- <td class="tipo_os"><?php echo  $ped['tipo_os']; ?></td> -->

                                <td class="filtro_endereco_pedido"><?php echo $ped['Endereco']; ?></td>

                                <td class="numero"><?php echo $ped['numero']; ?></td>

                                <td class="bairro"><?php echo $ped['bairro']; ?></td>

                                <td class="complemento"><?php echo $ped['complemento']; ?></td>

                                <td class="aterro_f"><?php echo $ped['aterro']; ?></td>

                                <td class="troca"><?php echo $ped['troca']; ?></td>

                                <td style="text-align:center" class="filtro_motorista"><?php echo $pN; ?></td>

                                <td class="d_entrega">
                                    <?php echo date('d/m/Y', strtotime($ped['data_entrega'])); ?>
                                </td>

                                <td class="d_retirada"><?php echo date('d/m/Y', strtotime($ped['data_retirada'])); ?></td>
                            </tr>
                            <?php
                            // } else if ($ped['troca'] && $ped['tipo_os'] == 'Colocacao' && $ped['status'] == 'Retirar' || $ped['troca'] && $ped['status'] == 'Retirar' || $ped['troca']) {
                            // card_trocas
                            ?>
                            <?php

                            // } else if ($ped['troca'] == "" && $ped['tipo_os'] == 'Colocacao' && $ped['status'] == 'Retirar' || $ped['troca'] && $ped['tipo_os'] == 'Troca' && $ped['status'] == 'Retirar') {
                            // echo 'card_retirar';
                            ?>
                            <?php
                            // } else {
                            // echo 'card_colocacao';
                            ?>


                            <?php
                            // } 
                            ?>

                        <?php } ?>

                    </tbody>

                </table>
                <?php //include('../Elements/rodape.php'); 
                ?>

            </div>

            <br>
            <br>
            <br>
        </div>
    </div>
    <script src="../../js/mudar.js"></script>

    <script src="../../js/jquery.min.js"></script>

    <script src="../../js/jquery-ui.min.js"></script>

    <script src="../../js/jquery-ui.multidatespicker.js"></script>
    <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.5.2/jquery.min.js"></script>
    <!-- script Filtro tabela aterros -->
    <script>

 document.addEventListener("DOMContentLoaded", function() {

            // 1. Encontre os elementos
            const topScrollContainer = document.getElementById("top-scrollbar-container");
            const topScrollContent = document.getElementById("top-scrollbar-content");
            const tableWrapper = document.getElementById("table-wrapper");
            const table = tableWrapper.querySelector("table");

            if (!tableWrapper || !topScrollContainer) return;

            // 2. Medir a largura real da tabela
            const tableWidth = table.offsetWidth;

            // 3. Definir a largura do conteúdo "fantasma"
            // Isso é o que faz o scrollbar de cima ter o mesmo tamanho do de baixo
            topScrollContent.style.width = tableWidth + 'px';

            // 4. Sincronizar de CIMA para BAIXO
            topScrollContainer.addEventListener("scroll", function() {
                tableWrapper.scrollLeft = topScrollContainer.scrollLeft;
            });

            // 5. Sincronizar de BAIXO para CIMA
            tableWrapper.addEventListener("scroll", function() {
                topScrollContainer.scrollLeft = tableWrapper.scrollLeft;
            });

            console.log('carregou o scroll');
        });


        let obj_filtro = {
            pedido: "",
            nome_c: "",
            bairro: "",
            complemento: "",
            n_ende: "",
            ende: "",
            tipoOS: "",
            moto: "",
            status: "",
            data_en: "",
            data_ret: "",
            aterro: "",
            nf: "",
            troca: ""



        };



        function busc(input) {
            console.log(obj_filtro);


            // console.log(tr_tabela[0].getElementsByClassName("filtro_nome_pedido")[0]);


            switch (input.name) {

                case 'filtro_endereco_pedido':
                    obj_filtro.ende = input.value.toLowerCase();


                    break;
                case 'filtro_motorista':

                    var selectedOption = input.options[input.selectedIndex].value;
                    console.log(selectedOption);
                    var primeiroNome = selectedOption.split(' ')[0];

                    obj_filtro.moto = primeiroNome.toLowerCase();


                    break;

                case 'filtro_status':
                    var selectedOption = input.options[input.selectedIndex].value;

                    obj_filtro.status = selectedOption.toLowerCase();

                    break;
                case 'd_entrega':
                    var partesData = input.value.split('-');
                    var dataFormatada = partesData[2] + '/' + partesData[1] + '/' + partesData[0];
                    obj_filtro.data_en = dataFormatada;

                    break;

                case 'd_retirada':
                    var partesData = input.value.split('-');
                    var dataFormatada = partesData[2] + '/' + partesData[1] + '/' + partesData[0];
                    obj_filtro.data_ret = dataFormatada;


                    break;
                case 'filtro_pedido':
                    obj_filtro.pedido = input.value.toLowerCase();

                    break;
                case 'filtro_nome_c':
                    obj_filtro.nome_c = input.value.toLowerCase();

                    break;
                case 'filtro_bairro':
                    obj_filtro.bairro = input.value.toLowerCase();

                    break;
                case 'filtro_n_ende':
                    obj_filtro.n_ende = input.value.toLowerCase();

                    break;
                case 'filtro_aterro_pedido':
                    obj_filtro.aterro = input.value.toLowerCase();

                    break;
                case 'filtro_NF':
                    obj_filtro.nf = input.value.toLowerCase();

                    break;
                case 'filtro_complemento':
                    obj_filtro.complemento = input.value.toLowerCase();

                    break;
                case 'f_troca':
                    obj_filtro.troca = input.value.toLowerCase();

                    break;

                case 'limpar':
                    obj_filtro.data_en = ""
                    obj_filtro.data_ret = ""
                    obj_filtro.moto = ""
                    obj_filtro.status = ""
                    obj_filtro.bairro = ""
                    obj_filtro.n_ende = ""
                    obj_filtro.nome_c = ""
                    obj_filtro.pedido = ""
                    obj_filtro.aterro = ""
                    obj_filtro.nf = ""
                    obj_filtro.ende = ""
                    obj_filtro.complemento = ""
                    document.querySelectorAll('.table_f_in').forEach(div => {
                        div.querySelectorAll('input, select, textarea').forEach(element => {
                            if (element.tagName === 'SELECT') {
                                element.selectedIndex = 0; // Reseta para a primeira opção
                            } else {
                                element.value = ''; // Limpa inputs e textareas
                            }
                        });
                    });

                    filtrar()

                    break;
                default:
                    break;
            }

            // console.log(obj_filtro);
            filtrar()

        }

        function filtrar() {

            var tr_tabela = document.getElementsByClassName("tr_tabela");
            // var td_nome = document.getElementsByClassName(input.name);
            console.log(obj_filtro);
            for (let index = 0; index < tr_tabela.length; index++) {
                // const nome_c = td_nome[index].innerHTML
                const linha = tr_tabela[index]
                var status__ = linha.getElementsByClassName('status_')[0].innerHTML.toLowerCase()
                var entrega__ = linha.getElementsByClassName('d_entrega')[0].innerHTML.toLowerCase()
                var ende__ = linha.getElementsByClassName('filtro_endereco_pedido')[0].innerHTML.toLowerCase()
                var retirada__ = linha.getElementsByClassName('d_retirada')[0].innerHTML.toLowerCase()
                var motorista__ = linha.getElementsByClassName('filtro_motorista')[0].innerHTML.toLowerCase()
                // var os__ = linha.getElementsByClassName('tipo_os')[0].innerHTML.toLowerCase()

                var n_ped = linha.getElementsByClassName('num_pedido')[0].innerHTML.toLowerCase()
                var nome__ = linha.getElementsByClassName('nome_c')[0].innerHTML.toLowerCase()
                var bairro__ = linha.getElementsByClassName('bairro')[0].innerHTML.toLowerCase()
                var n_ende__ = linha.getElementsByClassName('numero')[0].innerHTML.toLowerCase()
                var troca_ = linha.getElementsByClassName('troca')[0].innerHTML.toLowerCase()
                var complemento_ = linha.getElementsByClassName('complemento')[0].innerHTML.toLowerCase()
                var aterro__ = linha.getElementsByClassName('aterro_f')[0].innerHTML.toLowerCase()

                // var nf__ = linha.getElementsByClassName('num_nota')[0].innerHTML.toLowerCase()

                if (ende__.includes(obj_filtro.ende) && status__.includes(obj_filtro.status) &&
                    entrega__.includes(obj_filtro.data_en) && retirada__.includes(obj_filtro.data_ret) && motorista__.includes(obj_filtro.moto) && n_ped.includes(obj_filtro.pedido) && nome__.includes(obj_filtro.nome_c) &&
                    bairro__.includes(obj_filtro.bairro) && n_ende__.includes(obj_filtro.n_ende) && complemento_.includes(obj_filtro.complemento) &&
                    aterro__.includes(obj_filtro.aterro)) {
                    linha.style.display = "table-row";
                    linha.style = "width: 100%";

                } else {
                    linha.style.display = "none";
                }

            }
        }



        function orderTrocas() {
            const parentTable = document.getElementById('tabela_resumos');
            // 1. Converte a coleção HTML para um Array, para manipulação segura.
            const todasAsTrocas = Array.from(document.getElementsByClassName('card_trocas'));

            // 2. Mapeia cada 'num_pedido' ao seu respectivo elemento <tr> para busca rápida.
            const trocasMap = new Map();
            todasAsTrocas.forEach(tr => {
                const numPedidoElement = tr.querySelector('.num_pedido');
                if (numPedidoElement) {
                    const numPedido = numPedidoElement.innerHTML.trim();
                    trocasMap.set(numPedido, tr);
                }
            });

            // 3. Monta a lista na ordem correta
            const trocasOrdenadas = [];
            const processados = new Set(); // Guarda os <tr> que já foram adicionados à lista ordenada

            for (const tr of todasAsTrocas) {
                // Se o <tr> já foi processado como parte de uma cadeia, pule para o próximo
                if (processados.has(tr)) {
                    continue;
                }

                let trAtual = tr;

                // Segue a cadeia de trocas até o fim
                while (trAtual) {
                    trocasOrdenadas.push(trAtual);
                    processados.add(trAtual);

                    const trocaElement = trAtual.querySelector('.troca');
                    if (!trocaElement) break;

                    const proximoNumPedido = trocaElement.innerHTML.trim();

                    // Busca o próximo <tr> no mapa. Se não existir, a cadeia termina.
                    trAtual = trocasMap.get(proximoNumPedido);

                    // Evita loops infinitos se uma troca já foi processada
                    if (trAtual && processados.has(trAtual)) {
                        trAtual = null;
                    }
                }
            }

            // 4. Atualiza o DOM: anexa cada <tr> na nova ordem.
            // O método .appendChild() move o elemento, não cria uma cópia.
            // Isso efetivamente reordena os elementos dentro do <tbody>.
            trocasOrdenadas.forEach(tr => {
                parentTable.appendChild(tr);
            });

            console.log("Tabela ordenada!");
        }


        function show_Add_div(btn) {

            let divs = document.getElementsByClassName('div_AdicionarNovo2');

            let name = btn.getAttribute('name');

            for (let i = 0; i < divs.length; i++) {
                const element = divs[i];

                const divName = element.getAttribute('name');


                if (name == divName) {
                    console.log('encontrado: ', element)
                    element.style.display = 'flex'
                    // blackout.style.display = 'flex'
                } else {
                    element.style.display = 'none';
                }

            }
        }

        function show_Add_div_(btn, id) {

            let divs = document.getElementsByClassName('div_AdicionarNovo2');
            let name = btn.getAttribute('name');

            for (let i = 0; i < divs.length; i++) {
                const element = divs[i];
                const divName = element.getAttribute('name');

                if (name == divName) {
                    console.log('encontrado: ', element)
                    element.style.display = 'flex'

                    switch (name) {
                        case "NewPedido":
                            let campo = element.querySelector("input[name='num_pedido']");
                            if (campo) {
                                console.log(campo);
                                campo.value = id;
                            }

                            if (campo.value.length > 0) {
                                // Dispara o evento "blur"
                                campo.dispatchEvent(new Event('blur'));
                                // location.href='#header_dash'
                                const head_ = document.getElementById('header_dash');

                                // 2. Manda a tela rolar suavemente até ele
                                if (head_) {
                                    head_.scrollIntoView({
                                        behavior: 'smooth'
                                    });
                                }
                            }
                            break;

                        default:
                            break;
                    }


                    // blackout.style.display = 'flex'


                } else {
                    element.style.display = 'none';
                }

            }
        }

        function cancel_Add_div(btn) {
            let divs = document.getElementsByClassName('div_AdicionarNovo2');
            for (let i = 0; i < divs.length; i++) {
                const element = divs[i];
                element.style.display = 'none';
            }
            // blackout.style.display = 'none'
        }



       
    </script>

    <?php

    echo "<script>";
    echo "totais_Tresumo();";
    echo "orderTrocas();";
    echo "</script>";

    if (isset($_SESSION['motorista'])) {
        echo "<script>";
        echo "filtro_m_servicos('" . $_SESSION['motorista'] . "');";
        echo "</script>";
    }


    ?>