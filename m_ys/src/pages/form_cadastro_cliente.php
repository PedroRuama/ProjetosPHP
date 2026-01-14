<?php
include_once __DIR__ . ('/../Elements/menu.php');
include_once __DIR__ . ('/../../chamadas_sql/chamadas_sql.php');
?>

<?php

$user = $_SESSION['usuario'];

// VISÃO consulta pedido em aberto

$sessin_tabela =  mysqli_query($conexao, "select * from cadastro where USUARIO = '$user' and (sessao = 'CLIENTES' or sessao = 'ADMINISTRADOR')") or die($mysqli_error);

while ($pagina = $sessin_tabela->fetch_assoc()) {

    $row = mysqli_num_rows($sessin_tabela);

    $_SESSION['pagina'] =  $pagina['USUARIO'];
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />

    <link href="../../css/form_cadastro_cliente.css" rel="stylesheet" />
    <link href="../../css/form_rt.css" rel="stylesheet" />
    <link href="../../css/datas.css" rel="stylesheet" />


</head>




<div id="blackout"></div>
<div class="Box-Dashbord">
    <div class="Conteudo-Dashbord">
        <div class="dashboard-header" id="header_dash">
            <div class="header_div">
                <div class="header-left">
                    <h1 class="page-title">Cadastro Clientes / Dados Clientes</h1>
                    <p class="page-subtitle">Gerenciamento de Clientes</p>
                </div>
                <div class="header-controls">

                    <button class="btn-export" onclick="window.location.href='../../excelExport/Exportar_clientes.php'">Exportar</button>
                    <button class="btn-add-order" name="NewCliente" type="button" onclick="show_Add_div_(this)"> + Novo Cliente</button>

                </div>

            </div>
            <br>

            <div class="div_AdicionarNovo2" name="NewCliente">

                <form action="../../controllers/cadastrar_cliente.php" method="post">
                    <h2> Incluir Cliente</h2>
                    <div class="forms__">
                        <div class="inputGroup">
                            <label>Codigo</label>
                            <input size="10" minlength="1" disabled='disabled' maxlength="11" autocomplete="" type="numero"
                                name="codigo_cliente1" id="cod_cli" value="" placeholder="">
                            <input size="10" minlength="1" maxlength="11" autocomplete="" type="hidden" name="codigo_cliente"

                                id="cod_cli" value="" placeholder="">
                        </div>
                        <div class="inputGroup">

                            <p class="label_select">Nome</p>

                            <select size="45" id="nome_cliente" name="nome_cliente" class="select2">

                                <option value=""></option>

                                <?php

                                while ($c_cliente = $sql_cadastro_cliente->fetch_assoc()) { ?>

                                    <option value='<?php echo $c_cliente['nome_cliente']; ?>'>

                                        <?php echo $c_cliente['nome_cliente']; ?></option>

                                <?php } ?>

                            </select>
                        </div>
                        <div class="inputGroup">
                            <button class="btn btn-success" name="IncluirCliente" type="button" id="button-addon2" onclick="show_Add_div(this)"> + </button>
                                  <!-- data-bs-toggle="modal" -->
                                   <!-- data-bs-target="#cadastrocliente" -->
                        </div>

                        <div class="inputGroup">
                            <label>Senha</label>
                            <input minlength="6" maxlength="12" type="password" name="senha_cliente" autocomplete=""
                                id="senha_cliente" value="" placeholder="Senha" required>

                        </div>
                        <div class="inputGroup">
                            <label>Email</label>

                            <input size="100" minlength="1" type="email" name="email_cliente" id="email_cli" value=""
                                placeholder="email" required>
                        </div>
                        <div class="inputGroup">
                            <label>Rg/Inscrição Estadual</label>
                            <input minlength="6" maxlength="14" type="rg" name="rg_cliente" id="rg2" value="" placeholder="Rg" required>
                        </div>
                        <div class="inputGroup">
                            <label>Cpf/Cnpj</label>

                            <input size="14" maxlength="24" type="int" name="cpf_cliente" id="cpf2" value="" placeholder="Cpf" required>

                        </div>
                       
                        <div class="inputGroup">
                            <label>Telefone de contato</label>

                            <input size="10" minlength="11" maxlength="11" type="numero" name="telefone_cliente" id="telefone"
                                value="" placeholder="Telefone" required>
                        </div>

                        <div class="inputGroup">
                            <p class="label_select">Forma de Pagamento:</p>

                            <select id="for_pag" name="for_pag" required>

                                <option value=""></option>

                                <option value="avista">A vista</option>

                                <option value="BOLETO">Boleto</option>

                                <option value="Faturado">Faturado</option>

                                <option value="Antecipado">Antecipado</option>

                                <option value="Pix">Pix à vista</option>

                                <option value="TRANSFERÊNCIA">Transferencia à vista</option>

                            </select>
                        </div>
                        <div class="inputGroup">
                            <p class="label_select">Base Valor:</p>

                            <select id="tipo_val" name="tipo_val" required>

                                <option value=""></option>

                                <?php

                                while ($b_valor = $sql_b_valor->fetch_assoc()) { ?>

                                    <option value='<?php echo $b_valor['Tipo_valor']; ?>'>

                                        <?php echo $b_valor['Tipo_valor']; ?> : <?php echo $b_valor['valor']; ?> </option>

                                <?php } ?>

                            </select>
                        </div>

                        <div class="inputGroup">
                            <label>Prazo</label>

                            <input size="2" maxlength="2" type="Prazo_cred" name="Prazo_cred" id="Prazo_cred_1" value=""
                                placeholder="Prazo" required>
                        </div>
                        <div class="inputGroup">
                            <label>Desconto %</label>
                            <input size="2" maxlength="2" type="desconto" name="desconto" id="desconto" value=""
                                placeholder="Desc">
                        </div>
                        <div class="inputGroup">
                            <label>Prazo Emissão Nota/Recibo</label>
                            <input size="10" maxlength="10" type="varchar" name="Prazo_Nota" id="Prazo_Nota"" placeholder="" required>

                            </div>
                            <div class=" inputGroup">
                            <label>Comentarios</label>

                            <input size=" 45" minlength="3" type="varchar" name="com" id="com" value=""
                                placeholder="Observações Importante" required>
                        </div>
                        <div class="inputGroup">
                            <p class="label_select">Tipo Nota:</p>

                            <select id="tipo_nota" name="tipo_nota" required>

                                <option value=""></option>

                                <option name="com" value="RECIBO">RECIBO</option>

                                <option value="NF">NF</option>

                            </select>

                        </div>
                        <div class=" inputGroup">
                            <label>Administrador</label>
                            <input size=" 45" minlength="3" maxlength="45" type="varchar" name="adminis" id="adminis" value=""
                                placeholder="">
                        </div>
  
                        <div class="inputGroup">
                           
                        </div>
                        <input size="10" name="cadastro_cliente" id="cadastro2" type='hidden' value='<?php echo date("Y-m-d"); ?>' placeholder="cadastro">
                        <br>
                        <button class="btn" type="submit">Cadastrar</button>
                        <button class="new_btn" type="button" onclick="cancel_Add_div_()">Cancelar</button>
                    </div>
                </form>
            </div>
            <div class="div_AdicionarNovo" name="IncluirCliente">

                <h2>Incluir Novo NOME à LISTA </h2>
                 <form class="row g-3" id="form_nomecliente" method="POST">
                    <div class="inputGroup">

                        <label for="nomecliente">Nome do Cliente</label>

                        <input type="text" name="nomecliente" onkeyup="maiuscula(this)"
                            id="nomecliente" placeholder="" value="">
                    </div>
                    <br>
                    <button class="btn" id="inclui_nome_btn" value="Incluir" type="submit">Incluir</button>
                    <button class="new_btn" type="button" onclick="cancel_Add_div()">Cancelar</button>
                </form>

               
            </div>
	    <!-- Div pagantes -->
	    <div class="div_AdicionarNovo" name="NovoPagante">

		<h2>Cadastrar Pagante</h2>

		<form action="../../controllers/cadastrar_pagante.php" method="post">

		    <!-- FK -->
		    <input type="hidden" name="id_cliente_vinculado" id="pagante_id_cliente_form">

		    <div class="inputGroup">
			<label>Nome do Pagante</label>
			<input type="text" name="nome_pagante" required>
		    </div>

		    <div class="inputGroup">
			<label>
			    <input type="checkbox" id="chkCpf">
			    Usar CPF (senão herda CNPJ do cliente)
			</label>
		    </div>

		    <div class="inputGroup">
			<label>CPF / CNPJ</label>
			<input type="text" name="documento_identidade"
			    id="pagante_documento">

			<input type="hidden" name="tipo_documento"
			    id="pagante_tipo_documento" value="CNPJ">
		    </div>

		    <div class="inputGroup">
			<label>Email de cobrança</label>
			<input type="email" name="email_cobranca">
		    </div>

		    <div class="inputGroup">
			<label>Telefone (ex. 11912340987)</label>
			<input type="text" name="telefone">
		    </div>

		    <div class="inputGroup">
			<label>Rua</label>
			<input type="text" name="rua">
		    </div>

		    <div class="inputGroup">
			<label>Número</label>
			<input type="text" name="numero">
		    </div>

		    <div class="inputGroup">
			<label>Bairro</label>
			<input type="text" name="bairro">
		    </div>

		    <div class="inputGroup">
			<label>Cidade</label>
			<input type="text" name="cidade">
		    </div>

		    <div class="inputGroup">
			<label>Estado</label>
			<input type="text" name="estado" maxlength="2">
		    </div>

		    <div class="inputGroup">
			<label>CEP</label>
			<input type="text" name="cep">
		    </div>

		    <div class="inputGroup">
			<label>Complemento</label>
			<input type="text" name="complemento">
		    </div>

		    <button class="btn" type="submit">Salvar</button>
		    <button class="new_btn" type="button" onclick="cancel_Add_div()">Cancelar</button>

		</form>
	    </div>

	    
	    <!-- Div pagante -->
	    <div class="div_AdicionarNovo" name="PagantesCliente" id="modalPagantes">

		<h2>Pagantes do Cliente</h2>
		<p id="nome_cliente_pagantes" class="subtitle-cliente"></p>
		<div id="lista_pagantes">
		    <!-- carregado via AJAX -->
		</div>

		<br>
		<button id="btnNovoPagante" class="btn" type="button" onclick="show_Add_div(this)" name="NovoPagante">
		    + Novo Pagante
		</button>

		<button class="new_btn" type="button" onclick="cancel_Add_div()">
		    Fechar
		</button>

	    </div>



	    
        </div>

        <br>
        <?php $sql_cadastro_cliente1 =  mysqli_query($conexao, "select * from base_clientes order by  codigo_cliente desc ") or die($mysqli_error); ?>
        <div class="tabela-base">


            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>

                            <th>Codigo</th>

                            <th>Nome</th>

                            <th>Email</th>

                            <th>Credito</th>

                            <th>Cpf</th>

                            <th>telefone</th>

                            <th>❌</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        while ($arq = $sql_cadastro_cliente1->fetch_assoc()) {



                        ?>



                            <tr  class="linha-cliente"
    data-id-cliente="<?php echo $arq['codigo_cliente']; ?>"
    data-cnpj="<?php echo $arq['CPF']; ?>">

                                <td><?php echo $arq['codigo_cliente']; ?></td>

                                <td><?php echo $arq['nome_cliente']; ?></td>

                                <td><?php echo $arq['email']; ?></td>

                                <td><?php echo $arq['credito_cliente']; ?></td>

                                <td><?php echo $arq['CPF']; ?></td>

                                <td><?php echo $arq['telefone_contato']; ?></td>




                                <td>
                                    <form action="../../controllers/delete.php" method="post" onsubmit="return confirm('Tem certeza que deseja deletar <?php echo $arq['id'] ?> da base de clientes?')">
                                        <input type="text" style="display: none;" value="<?php echo $arq['id'];  ?>" name="id">
                                        <input type="text" style="display: none;" value="base_clientes" name="tabela">

                                        <button type="submit" class="delete_btn">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>

                            </tr>



                        <?php

                        }



                        ?>

                    </tbody>
                </table>
            </div>
        </div>


        <?php

        // include('../../form.php');

        ?>





        <div class="modal fade" id="cadastrocliente" name="cadastrocliente" tabindex="-1" aria-labelledby="cadastroclienteLabel"

            aria-hidden="true">



        </div>


    </div>
</div>






<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> 

<script src="./js/tentando.js"></script>

<script>
    $(document).ready(function() {

        $('.select2').select2();

    });
</script>
<!-- -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous" >

</script>

<script src="../../js/custom.js"></script>

<script type='text/javascript'>
    $(document).ready(function() {

        $("select[name='nome_cliente']").change(function() {

            var $nome_cliente_pedido1 = $("input[name='codigo_cliente1']");

            var $nome_cliente_pedido = $("input[name='codigo_cliente']");

            var $senha_cliente_pedido = $("input[name='senha_cliente']");

            var $email_cliente = $("input[name='email_cliente']");

            var $rg_cliente = $("input[name='rg_cliente']");

            var $cpf_cliente = $("input[name='cpf_cliente']");

            var $telefone_cliente = $("input[name='telefone_cliente']");

            var $credito_cliente = $("select[name='for_pag']");

            var $tipo_val = $("select[name='tipo_val']");

            var $Prazo_cred = $("input[name='Prazo_cred']");

            var $desconto = $("input[name='desconto']");

            var $Prazo_Nota = $("input[name='Prazo_Nota']");

            var $com = $("input[name='com']");

            var $tipo_nota = $("select[name='tipo_nota']");

            var $administrador = $("input[name='adminis']");

            var $id_cliente = $("input[name='id_cliente']");



            $.getJSON('../../funcoes/fun_cad_cli.php', {

                matricula: $(this).val()

            }, function(json) {

                $nome_cliente_pedido.val(json.codigo_cliente);

                $senha_cliente_pedido.val(json.senha_cliente);

                $email_cliente.val(json.email_cliente);

                $rg_cliente.val(json.rg_cliente);

                $cpf_cliente.val(json.cpf_cliente);

                $telefone_cliente.val(json.telefone_cliente);

                $credito_cliente.val(json.credito_cliente);

                $tipo_val.val(json.tipo_val);

                $Prazo_cred.val(json.Prazo_cred);

                $desconto.val(json.desconto);

                $Prazo_Nota.val(json.Prazo_Nota);

                $com.val(json.com);

                $tipo_nota.val(json.tipo_nota);

                $administrador.val(json.adminis);

                $id_cliente.val(json.id_cliente);

                $nome_cliente_pedido1.val(json.codigo_cliente);





            });

        });

    });

    function show_Add_div(btn) {
        const name = btn.getAttribute('name');
        const blackout = document.getElementById('blackout');
        const divs = document.querySelectorAll('.div_AdicionarNovo');
        cancel_Add_div_()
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


    function show_Add_div_(btn) {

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



    function cancel_Add_div_(btn) {
        let divs = document.getElementsByClassName('div_AdicionarNovo2');
        for (let i = 0; i < divs.length; i++) {
            const element = divs[i];
            element.style.display = 'none';
        }
        // blackout.style.display = 'none'
    }
</script>


<?php

?>

<!-- Script pagantes -->
<!-- Em todos os scripts abaixo o codigo_cliente está sendo passado com o nome 'id', deve ser corrigido -->
<script>
let clienteSelecionado = null;

$(document).on('click', '.linha-cliente', function () {
     
    const nomeCliente = $(this).find('td:nth-child(2)').text();
    const idCliente = $(this).data('id-cliente');
    const cnpj = $(this).data('cnpj');


    $('#nome_cliente_pagantes').text('Cliente: ' + nomeCliente.substring(0, 40));
    $('#pagante_id_cliente_form').val(idCliente);


    // herda CNPJ por padrão
    $('#pagante_documento').val(cnpj);
    $('#pagante_tipo_documento').val('CNPJ');

    // carregar lista de pagantes
    $('#lista_pagantes').load(
        '../../funcoes/listar_pagantes.php?id_cliente_vinculado=' + idCliente
    );

    show_Add_div({ getAttribute: () => 'PagantesCliente' });
});
</script>

<!-- CPF ou CNPJ do pagante -->
<script>
$('#chkCpf').on('change', function () {
    if (this.checked) {

        $('#pagante_documento').val('');
        $('#pagante_tipo_documento').val('CPF');
        $('#pagante_documento').attr('required', true);
    } else {
        $('#pagante_documento').val(
	    $('.linha-cliente[data-id-cliente="' +
	    $('#pagante_id_cliente_form').val() + '"]').data('cnpj')
        );
        $('#pagante_tipo_documento').val('CNPJ');
        $('#pagante_documento').removeAttr('required');
    }
});
</script>
