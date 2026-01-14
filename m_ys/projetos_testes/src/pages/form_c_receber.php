<?php

include('../Elements/menu.php');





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
    <link rel="stylesheet" href="../../css/indexm.css">
    <link rel="stylesheet" href="../../css/relatorios.css">
    <script src="../../js/formatar.js"></script>
</head>

<body>
    <div class="Box-Dashbord">
        <div class="Conteudo-Dashbord">
            <?php include('../Elements/reload.php'); ?>
            <h1 class="h1_title">Contas a Receber:</h1>
            <br>
            <div class="form">
                <div class="quadro-pedidos" id="contas_div">

                    <div class="div_forms">
                        <form action="../../controllers/cadastrar_c_receber.php" method="post">
                            <h2>
                                Contas a Receber
                            </h2>


                            &nbsp;&nbsp;&nbsp;
                            <div class="forms__">
                                <div class="inputGroup">
                                    <input size="10" minlength="1" maxlength="8" type="numero" name="c_r_ped" value="" required>
                                    <label for="">Pedido</label>
                                </div>

                                &nbsp;&nbsp;&nbsp;

                                <div class="inputGroup">
                                    <input size="35" name="c_r_cliente" value="" required disabled="disabled">
                                    <label for="">Cliente</label>
                                </div>

                                <div class="inputGroup">
                                    <input size="20" name="c_r_endereco" id="c_r_endereco" value="" required>
                                    <label>ENDEREÇO</label>
                                </div>



                                <div class="inputGroup">
                                    <input size="5" maxlength="7" oninput="mascaraMoeda(this)" type="int" name="total" value="" required>
                                    <label>Valor </label>
                                </div>

                                <div class="inputGroup">
                                    <input size="5" maxlength="7" oninput="mascaraMoeda(this)" type="int" name="val_pago" value="" required>
                                    <label>Valor Pago</label>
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
                                    <input size="10" maxlength="7" type="int" name="nota" value="" required>
                                    <label>Nº Nota</label>
                                </div>

                                &nbsp;&nbsp;

                                <div class="inputGroup">
                                    <input size="45" minlength="0" maxlength="45" type="date" name="d_emiss" value='<?php echo date("Y-m-d"); ?>'>
                                    <label>D.Emissão</label>
                                </div>
                                <div class="inputGroup">
                                    <input size="45" minlength="0" maxlength="45" type="date" name="d_venc" value='<?php echo date("Y-m-d"); ?>'>
                                    <label>D. Vencimento</label>
                                </div>
                                <div class="inputGroup">
                                    <input size="45" minlength="0" maxlength="45" type="date" name="d_pag" value='<?php echo date("Y-m-d"); ?>'>
                                    <label>D.Pagamento</label>
                                </div>



                                <div class="inputGroup">
                                    <input size="25" type="varchar" name="identificacao_pagamento" id="identificacao_pagamento" value="">
                                    <label>Identificação de Pagamento</label>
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

                                <button input type="submit" name="acao" class="btn consulta_block"><img>&nbsp;&nbsp;Salvar&nbsp;&nbsp;</button>
                            </div>

                        </form>
                    </div>

                </div>

            </div>


<!-- 
            <div class="dropdown-container">
                <button class="dropdown-button" id="dropdownButton">Dar Baixa Contas Mensais</button>
                <div class="dropdown-menu" id="dropdownMenu">
                    <form action="cadastrar_c_receber.php?mensal" method="post" id="monthForm">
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





            <br>
            <br>

            <div class="tabela-base">





                <div class="table-wrapper">

                    <table BORDER="1" cellpadding="15">

                        <thead>

                            <tr>

                                <th class="th_financeiro">Pedido</th>

                                <th class="th_financeiro">Cliente</th>

                                <th class="th_financeiro">Endereço</th>

                                <th class="th_financeiro">Nota Fiscal</th>

                                <th class="th_financeiro">Pago</th>

                                <th class="th_financeiro">Valor</th>

                                <th class="th_financeiro">Valor Pago</th>

                                <th class="th_financeiro">Banco</th>

                                <th class="th_financeiro">Tipo</th>

                                <th class="th_financeiro">Retirada</th>

                                <th class="th_financeiro">Vencimento</th>

                                <th class="th_financeiro">Pagamento</th>

                                <th class="th_financeiro">Identificação</th>

                                <!-- <th>❌</th> -->

                                <!-- <th>Valor em Aberto</th> -->

                            </tr>

                        </thead>

                        <tbody>

                            <?php

                            while ($arquivos = $sql_lista_contas_a_receber->fetch_assoc()) {



                            ?>



                                <tr>



                                    <td><a><?php echo $arquivos['num_pedido']; ?></a>

                                    </td>

                                    <td><a><?php echo $arquivos['nome_cliente']; ?></a>

                                    </td>

                                    <td><a><?php echo $arquivos['Endereco']; ?></a>

                                    </td>

                                    <td><a><?php echo $arquivos['num_nota']; ?></a>

                                    </td>

                                    <td><a><?php echo $arquivos['status_pagamento']; ?></a>

                                    </td>

                                    <td><a><?php echo $arquivos['valor']; ?></a>

                                    </td>

                                    <td><a><?php echo $arquivos['valor_pago']; ?></a>

                                    <td><a><?php echo $arquivos['banco']; ?></a>

                                    </td>

                                    <td><a><?php echo $arquivos['tipo_nota']; ?></a>

                                    </td>

                                    <td><a><?php echo $arquivos['data_retirada']; ?></a>

                                    </td>

                                    <td><a><?php echo $arquivos['data_vencimento']; ?></a>

                                    </td>

                                    <td><a><?php echo $arquivos['data_pagamento']; ?></a>

                                    </td>

                                    <td><a><?php echo $arquivos['identificacao_pagamento']; ?></a>

                                    </td>



                                    <!-- <th><a href="?update2=<?PHP echo $arquivos['id'] ?>">🚫</a></th> -->

                                    <!-- <th><a href="?update3=<?PHP echo $arquivos['id'] ?>">🤦🏻</a></th> -->

                                </tr>



                            <?php

                            }



                            ?>

                        </tbody>

                    </table>
                    <?php include('../Elements/rodape.php'); ?>

                </div>
            </div>
            <br>
            <br>
            <br>
            <br>
        </div>
    </div>

</body>

</html>

<script src="../../js/jquery.min.js"></script>

<script src="../../js/jquery-ui.min.js"></script>

<script src="../../js/jquery-ui.multidatespicker.js"></script>

<script src="../../js/mudar.js"></script>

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




            $.getJSON('f_c_r.php', {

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
</script>