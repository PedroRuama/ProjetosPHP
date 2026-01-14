<?php

include_once __DIR__ . ('/../Elements/menu.php');
include_once __DIR__ . '/../../chamadas_sql/chamadas_c_receber.php';



ini_set('display_errors', 1);

$user = $_SESSION['usuario'];

$hoje = date('Y-m-d');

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

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <!-- <link rel="stylesheet" href="../../css/indexm.css"> -->
    <!-- <link rel="stylesheet" href="../../css/relatorios.css"> -->
    <!-- <link rel="stylesheet" href="../../css/form_c_receber.css"> -->
    <link rel="stylesheet" href="../../css/form_rt.css">
    <link rel="stylesheet" href="../../css/datas.css">

    <script src="../../js/formatar.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

</head>

<body>
    <div class="Box-Dashbord">
        <div class="Conteudo-Dashbord">

            <div class="dashboard-header" id="header_dash">
                <div class="header_div">
                    <div class="header-left">
                        <h1 class="page-title">Contas à Receber / Faturar</h1>
                        <p class="page-subtitle">Gerenciamento geral dos recebimentos de pedidos e cadastro de valores</p>
                    </div>
                    <div class="header-controls">
                        <select class="filter-dropdown">

                            <option name="MUNDIAL"
                                onclick="window.location.href='../../controllers/tipo_se_select.php?MUNDIAL'"
                                <?php if ($_SESSION['TIPO_SE'] == 'MUNDIAL') echo "checked"; ?>>Filial: Mundial</option>
                            <option name="FORMIGA"
                                onclick="window.location.href='../../controllers/tipo_se_select.php?FORMIGA'"
                                <?php if ($_SESSION['TIPO_SE'] == 'FORMIGA') echo "checked"; ?>>Filial: Formiga</option>
                        </select>
                        <!-- <select class="filter-dropdown">
                        <option>Período: Últimos 7 dias</option>
                        <option>Período: Últimos 30 dias</option>
                    </select> -->
                        <!-- <button class="btn-export" onclick="window.location.href='../../controllers/tipo_se_select.php?MUNDIAL'">Exportar</button> -->

                        <!--   -->

                        <button class="btn-add-order" name="NewConta" type="button" onclick="show_Add_div(this)"> + Conta Receber</button>



                    </div>
                    <!-- <div class="acoes_tabela_">
                    <div class="mydict no_motorista">
                        <div class="mydict_div_base_pedido">



                        </div>
                    </div>

                    <button input type="reset" onclick="busc(this); alert('Filtro rapido na tabela limpo com sucesso');" name="limpar">LIMPAR FILTRO RÁPIDO TABELA</button>
                </div> -->
                </div>
                <br>

                <div class="div_AdicionarNovo2" name="NewConta">

                    <form action="../../controllers/cadastrar_c_receber.php" method="post">

                        <h2> Contas a Receber </h2>
                        <div class="forms__">
                            <div class="inputGroup">
                                <label for="">Pedido</label>
                                <input size="10" minlength="1" maxlength="8" type="numero" name="c_r_ped" value="" required>
                            </div>

                            <div class="inputGroup">
                                <label for="">Cliente</label>
                                <input size="35" name="c_r_cliente" value="" required disabled="disabled">
                            </div>

                            <div class="inputGroup">
                                <label>ENDEREÇO</label>
                                <input size="20" name="c_r_endereco" id="c_r_endereco" value="" required>
                            </div>



                            <div class="inputGroup">
                                <label>Valor </label>
                                <input size="5" maxlength="7" type="int" oninput="mascaraMoeda(this, event)" name="total" step="0.01" min="0" value="" required>
                            </div>

                            <div class="inputGroup">
                                <label>Pago</label>
                                <input size="5" maxlength="7" type="int" oninput="mascaraMoeda(this, event)" step="0.01" min="0" name="val_pago" value="" required>
                            </div>


                            <div class="inputGroup">
                                <p class="label_select">Banco</p>

                                <select id="banco" name="banco" required>

                                    <option value=""></option>
                                    <option value="Banco do Brasil">Banco do Brasil</option>
                                    <option value="Itau">Itau</option>
                                    <option value="Caixa">Caixa</option>
                                    <option value="Santander">Santander</option>
                                    <option value="Bradesco">Bradesco</option>
                                    <option value="CORA">CORA</option>
                                    <option value="PicPay">PicPay</option>
                                    <option value="Nubank">Nubank</option>
                                    <option value="PagBank">PagBank</option>
                                    <option value="PayPal">PayPal</option>

                                </select>
                            </div>
                            <div class="inputGroup">
                                <label>Nº Nota</label>
                                <input size="5" maxlength="7" type="int" name="nota" value="" required>
                            </div>

                            <div class="inputGroup">
                                <label>D.Emissão</label>
                                <input size="45" minlength="0" maxlength="45" type="date" name="d_emiss" value='<?php echo date("Y-m-d"); ?>'>
                            </div>
                            <div class="inputGroup">
                                <label>D. Vencimento</label>
                                <input size="45" minlength="0" maxlength="45" type="date" name="d_venc" value='<?php echo date("Y-m-d"); ?>'>
                            </div>
                            <div class="inputGroup">
                                <label>D.Pagamento</label>
                                <input size="45" minlength="0" maxlength="45" type="date" name="d_pag" value='<?php echo date("Y-m-d"); ?>'>
                            </div>



                            <div class="inputGroup">
                                <label>Identificação de Pagamento</label>
                                <input size="25" type="varchar" name="identificacao_pagamento" id="identificacao_pagamento" value="">
                            </div>



                            <div class="inputGroup">
                                <p class="label_select">Ação Nota</p>

                                <select id="edicao" name="acao_nota" required>

                                    <option value=""></option>

                                    <option value="Emitir">Emitir Nota</option>

                                    <option value="Baixa">Dar Baixa Nota</option>

                                    <option value="Edit_d_emiss">Editar Data Emissão</option>

                                    <option value="Edit_d_venc">Editar Data vencimento</option>

                                    <option value="Edit_d_pag"> Editar Data Pagamento</option>

                                    <option value="Edit_val_pag"> Editar Valor Pagamento</option>

                                </select>
                            </div>


                            <button input type="submit" name="acao" class="btn consulta_block">Salvar</button>
                            <button class="new_btn" type="button" onclick="cancel_Add_div()">Cancelar</button>
                        </div>

                    </form>
                </div>

            </div>



            <!-- <div class="dropdown-container">
                <button class="dropdown-button" id="dropdownButton">Dar Baixa Contas Mensais</button>
                <div class="dropdown-menu" id="dropdownMenu">
                    <form action="../../controllers/cadastrar_c_receber.php?mensal" method="post" id="monthForm">
                        <div class="form-content">
                            <div class="month-grid">
                                <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="1"> Janeiro</label>
                                <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="2"> Fevereiro</label>
                                <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="3"> Março</label>
                                <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="4"> Abril</label>
                                <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="5"> Maio</label>
                                <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="6"> Junho</label>
                                <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="7"> Julho</label>
                                <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="8"> Agosto</label>
                                <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="9"> Setembro</label>
                                <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="10"> Outubro</label>
                                <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="11"> Novembro</label>
                                <label class="month-option"><input type="checkbox" class="month-input_r" name="mes[]" value="12"> Dezembro</label>
                            </div>

                            <div class="form-controls">
                                <select id="select-year" name="ano" class="year-select">

                                </select>

                                <input type="text" id="output-dates" name="data" class="dates-output" style="display: none;" readonly>

                                <div class="buttons-container">
                                    <button type="button" id="generate-dates" class="action-button" style="display: none;">Gravar Datas</button>
                                    <button type="submit" class="submit-button">Enviar</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div> -->




            
            <div id="top-scrollbar-container">
                <div id="top-scrollbar-content"></div>
            </div>
            <div class="tabela-base">
                <!-- table-orders -->
                <div id="table-wrapper">
                    <table>

                        <thead>

                            <tr>

                                <th class="th_financeiro td_small">Pedido</th>

                                <th class="th_financeiro">nome<br>Cliente</th>

                                <th class="th_financeiro">Endereço</th>

                                <th class="th_financeiro">Nota Fiscal</th>

                                <th class="th_financeiro">Pago</th>

                                <th class="th_financeiro">Valor</th>

                                <th class="th_financeiro">Valor Pago</th>

                                <th class="th_financeiro">Banco</th>

                                <th class="th_financeiro">Tipo</th>

                                <th class="th_financeiro">Data<br>Retirada</th>

                                <th class="th_financeiro">Data<br>Emissao</th>

                                <th class="th_financeiro">Data<br>Vencimento</th>

                                <th class="th_financeiro">Data<br>Pagamento</th>

                                <th class="th_financeiro">Identificação</th>

                                <!-- <th>❌</th> -->

                                <!-- <th>Valor em Aberto</th> -->

                            </tr>

                        </thead>

                        <tbody>
                            <tr class="filtros_on_table">
                                <td class="td_small">
                                    <!-- n° -->
                                    <div class="inputGroup table_f_in">
                                        <input size="" onkeyup="busc(this)" maxlength="45" type="name" name="filtro_pedido"
                                            value="">
                                    </div>
                                </td>

                                <td class="td_big">
                                    <!-- cliente -->
                                    <div class="inputGroup table_f_in">
                                        <input size="15" onkeyup="maiuscula(this); busc(this)" maxlength="45" type="name" name="filtro_nome_pedido"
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

                                <td>
                                    <!-- num nota  -->
                                    <div class="inputGroup table_f_in">



                                        <input minlength="0" maxlength="45" type="text" name="f_num_nota" id="f_num_nota"
                                            value='' oninput="busc(this)">

                                    </div>

                                </td>
                                <td>
                                    <!-- status pag  -->
                                    <div class="inputGroup table_f_in">

                                        <select name="f_status_pag" class='status_pag' oninput="busc(this)" required>
                                            <option value=""></option>

                                            <option value='SIM'>SIM</option>
                                            <option value='NÃO'>NÃO</option>
                                        </select>
                                    </div>

                                </td>


                                <td class="td_small">
                                    <!-- val esperado  -->
                                    <div class="inputGroup table_f_in">


                                        <div class="inputGroup table_f_in">
                                            <input minlength="0" maxlength="45" type="text" name="f_valor" id="f_valor"
                                                value='' oninput="busc(this)">

                                        </div>

                                    </div>

                                </td>
                                <td class="td_small">
                                    <!-- val pago  -->
                                    <div class="inputGroup table_f_in">

                                        <input minlength="0" maxlength="45" type="text" name="f_val_pago" id="f_val_pago"
                                            value='' oninput="busc(this)">

                                    </div>

                                </td>
                                <td>
                                    <!-- banco  -->
                                    <div class="inputGroup table_f_in">


                                        <select id="banco" name="f_banco" oninput="busc(this)">

                                            <option value=""></option>
                                            <option value="Banco do Brasil">Banco do Brasil</option>
                                            <option value="Itau">Itau</option>
                                            <option value="Caixa">Caixa</option>
                                            <option value="Santander">Santander</option>
                                            <option value="Bradesco">Bradesco</option>
                                            <option value="CORA">CORA</option>
                                            <option value="PicPay">PicPay</option>
                                            <option value="Nubank">Nubank</option>
                                            <option value="PagBank">PagBank</option>
                                            <option value="PayPal">PayPal</option>

                                        </select>
                                    </div>

                                </td>

                                <td>
                                    <!-- tipo nota  -->
                                    <div class="inputGroup table_f_in">

                                        <select name="f_tipo_nota" class='tipo_nota' oninput="busc(this)" required>
                                            <option value=""></option>

                                            <option value='NF'>NF</option>
                                            <option value='RECIBO'>RECIBO</option>
                                        </select>
                                    </div>

                                </td>




                                <td>
                                    <!-- d_retirada -->
                                    <div class="inputGroup table_f_in">
                                        <input minlength="0" maxlength="45" type="date" name="d_retirada" id="d_retirada"
                                            value='' oninput="busc(this)">

                                    </div>

                                </td>

                                <td>
                                    <!-- d_emissao -->
                                    <div class="inputGroup table_f_in">
                                        <input minlength="0" maxlength="45" type="date" name="f_d_emissao" id="d_emissao"
                                            value='' oninput="busc(this)">

                                    </div>

                                </td>
                                <td>
                                    <!-- d_vencimento -->
                                    <div class="inputGroup table_f_in">
                                        <input minlength="0" maxlength="45" type="date" name="f_d_vencimento" id="d_vencimento"
                                            value='' oninput="busc(this)">

                                    </div>

                                </td>
                                <td>
                                    <!-- d_pag-->
                                    <div class="inputGroup table_f_in">
                                        <input minlength="0" maxlength="45" type="date" name="f_d_pag" id="d_pag"
                                            value='' oninput="busc(this)">

                                    </div>

                                </td>

                                <td>
                                    <!-- Identificação Pag  -->
                                    <div class="inputGroup table_f_in">



                                        <input minlength="0" maxlength="45" type="text" name="identificacao_pag" id="Identificação_Pag"
                                            value=''>

                                    </div>

                                </td>


                            </tr>

                            <?php

                            while ($arquivos = $sql_lista_contas_a_receber->fetch_assoc()) {



                            ?>



                                <tr class="tr_tabela">



                                    <td class="num_pedido td_small" name="NewConta" onclick="show_Add_div_(this, <?php echo $arquivos['num_pedido'] ?>)"><?php echo $arquivos['num_pedido']; ?>

                                    </td>

                                    <td class="filtro_nome_pedido"><?php echo $arquivos['nome_cliente']; ?>

                                    </td>

                                    <td class="filtro_endereco_pedido"><?php echo $arquivos['Endereco']; ?>

                                    </td>

                                    <td class="num_nota"><?php echo $arquivos['num_nota']; ?>

                                    </td>

                                    <td class="status_pag"><?php echo $arquivos['status_pagamento']; ?>

                                    </td>

                                    <td class="valor"><?php echo $arquivos['valor']; ?>

                                    </td>

                                    <td class="val_pago"><?php echo $arquivos['valor_pago']; ?>

                                    <td class="banco"><?php echo $arquivos['banco']; ?>

                                    </td>

                                    <td class="tipo_nota"><?php echo $arquivos['tipo_nota']; ?>

                                    </td>

                                    <td class="d_retirada">
                                        <?php


                                        if ($arquivos['data_retirada'] != null) {
                                            echo date('d/m/Y', strtotime($arquivos['data_retirada']));
                                        } else {
                                            echo ' ---- ';
                                        }


                                        ?>

                                    </td>
                                    <td class="d_emissao">
                                        <?php
                                        if ($arquivos['data_emissao'] != null) {
                                            echo date('d/m/Y', strtotime($arquivos['data_emissao']));
                                        } else {
                                            echo ' ---- ';
                                        }

                                        ?>

                                    </td>

                                    <td class="d_vencimento">
                                        <?php
                                        if ($arquivos['data_vencimento'] != null) {
                                            echo date('d/m/Y', strtotime($arquivos['data_vencimento']));
                                        } else {
                                            echo ' ---- ';
                                        }

                                        ?>

                                        

                                    </td>

                                    <td class="d_pag">
                                        <?php

                                        if ($arquivos['data_pagamento'] != null) {
                                            echo date('d/m/Y', strtotime($arquivos['data_pagamento']));
                                        } else {
                                            echo ' ---- ';
                                        }

                                        ?>

                                    </td>

                                    <td class="identificacao_pag"><?php echo $arquivos['identificacao_pagamento']; ?>

                                    </td>



                                    <!-- <th><a href="?update2=<?PHP echo $arquivos['id'] ?>">🚫</th> -->

                                    <!-- <th><a href="?update3=<?PHP echo $arquivos['id'] ?>">🤦🏻</th> -->

                                </tr>



                            <?php

                            }



                            ?>

                        </tbody>

                    </table>
                    <?php
                    //  include('../Elements/rodape.php'); 
                    ?>

                </div>
            </div>
            <div class="tables_Cats_div">
                <div class="box_table">

                    <div class="titulo-box">
                        <h3>Cadastro de Valores</h3>
                    </div>
                    <div class="hr_"></div>
                    <br>
                    <form action="../../controllers/cadastrar_valores.php" method="post">
                        <div class="forms__">
                            <h4>Novo Valor:</h4>
                            <div class="inputGroup">
                                <!-- <label for="">Tipo</label> -->

                                <input size="10" minlength="1" maxlength="15" onkeyup="maiuscula(this)" type="Desc" name="Desc" id="Desc"

                                    value="" placeholder="Descrição">

                            </div>
                            <div class="inputGroup">
                                <!-- <label for="">Valor</label> -->

                                <input size="10" minlength="0" maxlength="10" type="int" name="valor" id="valor" value="" placeholder="Valor">

                            </div>

                            <button input type="submit" class="new_btn" name="acao">Salvar</button>
                        </div>
                    </form>
                    <br>
                    <div class="hr_"></div>
                    <br>
                    <table class="table-wrapper">
                        <thead>
                            <tr>
                                <th>TIPO</th>

                                <th>VALOR</th>

                                <th style="text-align: center;">❌</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php



                            $user_s =  mysqli_query($conexao, "select * from base_valores  order by Tipo_valor") or die($mysqli_error);

                            while ($cad = $user_s->fetch_assoc()) { ?>

                                <tr>



                                    <td><?php echo $cad['Tipo_valor']; ?></td>

                                    <td><?php echo $cad['valor']; ?></td>

                                    <td>
                                        <form action="../../controllers/delete.php" method="post" onsubmit="return confirm('Tem certeza que deseja deletar <?php echo $cad['Tipo_valor'] ?> da base de valores?')">
                                            <input type="text" style="display: none;" value="<?php echo $cad['id'] ?>" name="id">
                                            <input type="text" style="display: none;" value="base_valores" name="tabela">

                                            <button type="submit" class="delete_btn">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>
                </div>
            </div>
            <br>
            <br>
        </div>
    </div>

</body>

</html>
<!-- 
<script src="../../js/jquery.min.js"></script>

<script src="../../js/jquery-ui.min.js"></script>

<script src="../../js/jquery-ui.multidatespicker.js"></script>

<script src="../../js/mudar.js"></script> -->

<script type='text/javascript'>
    $(document).ready(function() {


        $("input[name='c_r_ped']").blur(function() {

            var $c_r_cliente = $("input[name='c_r_cliente']");

            var $c_r_endereco = $("input[name='c_r_endereco']");

            var $total = $("input[name='total']");

            var $credito_cliente = $("input[name='for_pag']");

            var $tipo_valor = $("input[name='tipo_valor']");

            var $valor_pago = $("input[name='val_pago']");

            var $banco = $("select[name='banco']");

            var $d_emiss = $("input[name='d_emiss']");

            var $d_vencimento = $("input[name='d_venc']");

            var $d_pagamento = $("input[name='d_pag']");




            $.getJSON('../../funcoes/f_c_r.php', {

                matricula: $(this).val()

            }, function(json) {

                $c_r_cliente.val(json.c_r_cliente);

                $c_r_endereco.val(json.c_r_endereco);

                $total.val(json.total);

                $credito_cliente.val(json.for_pag);

                $tipo_valor.val(json.tipo_valor);

                $valor_pago.val(json.valor_pago);

                $banco.val(json.banco);

                $d_vencimento.val(json.d_vencimento);

                $d_pagamento.val(json.d_pagamento);

                $d_emiss.val(json.d_emiss);









            });

        });

    });

    document.addEventListener('DOMContentLoaded', function() {
        const dropdownButton = document.getElementById('dropdownButton');
        const dropdownMenu = document.getElementById('dropdownMenu');
        const dropdownContainer = document.querySelector('.dropdown-container');
        const yearSelect = document.getElementById('select-year');

        // Preencher anos (exemplo: 2020-2030)
        const currentYear = new Date().getFullYear();
        for (let year = currentYear - 3; year <= currentYear; year++) {
            const option = document.createElement('option');
            option.value = year;
            option.textContent = year;
            yearSelect.appendChild(option);
        }
        yearSelect.value = currentYear; // Definir ano atual como padrão

        // Controle do dropdown
        dropdownButton.addEventListener('click', function() {
            dropdownContainer.classList.toggle('open');
        });

        // Fechar dropdown ao clicar fora
        document.addEventListener('click', function(event) {
            if (!dropdownContainer.contains(event.target)) {
                dropdownContainer.classList.remove('open');
            }
        });





    });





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

    function cancel_Add_div(btn) {
        let divs = document.getElementsByClassName('div_AdicionarNovo2');
        for (let i = 0; i < divs.length; i++) {
            const element = divs[i];
            element.style.display = 'none';
        }
        // blackout.style.display = 'none'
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
                    case "NewConta":
                        let campo = element.querySelector("input[name='c_r_ped']");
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




    let obj_filtro = {
        pedido: "",
        nome_c: "",
        bairro: "",
        n_ende: "",
        ende: "",
        complemento: "",
        cep: "",
        tipoOS: "",
        moto: "",
        status: "",
        data_en: "",
        data_ret: "",
        aterro: "",
        telefone: "",
        cacamba: "",
        tipo_cacamba: "",
        valor: "",
        val_pago: "",
        forma_pag: "",
        num_nota: "",
        identificacao_pag: "",
        tipo_nota: "",
        status_pag: "",
        d_vencimento: "",
        d_emissao: "",
        d_pag: "",
        comentario: "",
        troca: "",
        banco: "",
        periodo: "",
        nf: ""
    };



    function busc(input) {
        var tr_tabela = document.getElementsByClassName("tr_tabela");
        var td_nome = document.getElementsByClassName(input.name);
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
            case 'filtro_tipoOS':
                var selectedOption = input.options[input.selectedIndex].value;

                obj_filtro.tipoOS = selectedOption.toLowerCase();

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
            case 'filtro_nome_pedido':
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
            case 'f_complemento':
                obj_filtro.complemento = input.value.toLowerCase();

                break;
            case 'f_cep':
                obj_filtro.cep = input.value.toLowerCase();

                break;
            case 'telefone':
                obj_filtro.telefone = input.value.toLowerCase();

                break;
            case 'f_cacamba':
                obj_filtro.cacamba = input.value.toLowerCase();
            case 'f_tipo_c':
                obj_filtro.tipo_cacamba = input.value.toLowerCase();

                break;
            case 'f_valor':
                obj_filtro.valor = input.value.toLowerCase();

                break;
            case 'f_val_pago':
                obj_filtro.val_pago = input.value.toLowerCase();

                break;
            case 'f_form_pag':
                obj_filtro.forma_pag = input.value.toLowerCase();

                break;
            case 'f_num_nota':
                obj_filtro.num_nota = input.value.toLowerCase();

                break;
            case 'f_tipo_nota':
                obj_filtro.tipo_nota = input.value.toLowerCase();

                break;
            case 'f_status_pag':
                obj_filtro.status_pag = input.value.toLowerCase();

                break;
            case 'f_d_pag':
                var partesData = input.value.split('-');
                var dataFormatada = partesData[2] + '/' + partesData[1] + '/' + partesData[0];
                obj_filtro.d_pag = dataFormatada;


                break;
            case 'f_d_vencimento':

                var partesData = input.value.split('-');
                var dataFormatada = partesData[2] + '/' + partesData[1] + '/' + partesData[0];
                obj_filtro.d_vencimento = dataFormatada;

                break;
            case 'f_d_emissao':
                var partesData = input.value.split('-');
                var dataFormatada = partesData[2] + '/' + partesData[1] + '/' + partesData[0];

                obj_filtro.d_emissao = dataFormatada;

                break;
            case 'f_comentario':
                obj_filtro.comentario = input.value.toLowerCase();
                break;
            case 'f_troca':
                obj_filtro.troca = input.value.toLowerCase();
                break;

            case 'f_banco':
                obj_filtro.banco = input.value.toLowerCase();
                break;
            case 'f_periodo':
                obj_filtro.periodo = input.value.toLowerCase();
                break;
            case 'identificacao_pag':
                obj_filtro.identificacao_pag = input.value.toLowerCase();
                break;

            case 'limpar':
                obj_filtro.data_en = ""
                obj_filtro.data_ret = ""
                obj_filtro.moto = ""
                obj_filtro.status = ""
                obj_filtro.tipoOS = ""
                obj_filtro.bairro = ""
                obj_filtro.n_ende = ""
                obj_filtro.nome_c = ""
                obj_filtro.pedido = ""
                obj_filtro.aterro = ""
                obj_filtro.nf = ""
                obj_filtro.ende = ""
                obj_filtro.complemento = ""
                obj_filtro.cep = ""
                obj_filtro.telefone = ""
                obj_filtro.cacamba = ""
                obj_filtro.tipo_cacamba = ""
                obj_filtro.valor = ""
                obj_filtro.val_pago = ""
                obj_filtro.forma_pag = ""
                obj_filtro.num_nota = ""
                obj_filtro.tipo_nota = ""
                obj_filtro.status_pag = ""
                obj_filtro.d_vencimento = ""
                obj_filtro.d_emissao = ""
                obj_filtro.d_pag = ""
                obj_filtro.comentario = ""
                obj_filtro.troca = ""
                obj_filtro.banco = ""
                obj_filtro.periodo = ""

                document.querySelectorAll('.table_f_in').forEach(div => {
                    div.querySelectorAll('input, select, textarea').forEach(element => {
                        if (element.tagName === 'SELECT') {
                            element.selectedIndex = 0; // Reseta para a primeira opção
                        } else {
                            element.value = ''; // Limpa inputs e textareas
                        }
                    });
                });


                break;
            default:
                break;
        }

        console.log(obj_filtro);
        for (let index = 0; index < tr_tabela.length; index++) {
            const linha = tr_tabela[index];

            // Variáveis ativas
            var ende__ = linha.getElementsByClassName('filtro_endereco_pedido')[0].innerHTML.toLowerCase();
            var retirada__ = linha.getElementsByClassName('d_retirada')[0].innerHTML.toLowerCase();
            var n_ped = linha.getElementsByClassName('num_pedido')[0].innerHTML.toLowerCase();
            var nome__ = linha.getElementsByClassName('filtro_nome_pedido')[0].innerHTML.toLowerCase();
            var valor__ = linha.getElementsByClassName('valor')[0].innerHTML.toLowerCase();
            var val_pago__ = linha.getElementsByClassName('val_pago')[0].innerHTML.toLowerCase();
            var num_nota___ = linha.getElementsByClassName('num_nota')[0].innerHTML.toLowerCase();
            var tipo_nota___ = linha.getElementsByClassName('tipo_nota')[0].innerHTML.toLowerCase();
            var status_pag___ = linha.getElementsByClassName('status_pag')[0].innerHTML.toLowerCase();
            var d_emissao___ = linha.getElementsByClassName('d_emissao')[0].innerHTML.toLowerCase();
            var d_vencimento___ = linha.getElementsByClassName('d_vencimento')[0].innerHTML.toLowerCase();
            var d_pag___ = linha.getElementsByClassName('d_pag')[0].innerHTML.toLowerCase();
            var banco___ = linha.getElementsByClassName('banco')[0].innerHTML.toLowerCase();
            var identificacao_pag_ = linha.getElementsByClassName('identificacao_pag')[0].innerHTML.toLowerCase();

            if (
                ende__.includes(obj_filtro.ende) &&
                retirada__.includes(obj_filtro.data_ret) &&
                n_ped.includes(obj_filtro.pedido) &&
                nome__.includes(obj_filtro.nome_c) &&
                valor__.includes(obj_filtro.valor) &&
                val_pago__.includes(obj_filtro.val_pago) &&
                num_nota___.includes(obj_filtro.num_nota) &&
                status_pag___.includes(obj_filtro.status_pag) &&
                tipo_nota___.includes(obj_filtro.tipo_nota) &&
                d_emissao___.includes(obj_filtro.d_emissao) &&
                d_vencimento___.includes(obj_filtro.d_vencimento) &&
                d_pag___.includes(obj_filtro.d_pag) &&
                banco___.includes(obj_filtro.banco) &&
                identificacao_pag_.includes(obj_filtro.identificacao_pag)
            ) {
                linha.style.display = "table-row";
            } else {
                linha.style.display = "none";
            }
        }
    }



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
</script>