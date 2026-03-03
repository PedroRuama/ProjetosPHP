<?php
include_once __DIR__ . ('/../Elements/menu.php');
include_once __DIR__ . ('/../../chamadas_sql/chamadas_sql.php');


require_once __DIR__ . '/../../security/acesso.php';
if (!temAcesso('CadCliente')) {
erro_acesso('Acesso Negado', 'Você não tem acesso permitido à essa página! Deslogado por motivos de segurança.');
}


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
			<button class="btn-add-order" name="NewCliente" type="button" onclick="novoCliente()"> + Novo Cliente</button>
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
                            <!--
				 <div class="inputGroup">
				 <label>Prazo</label>

				 <input size="2" maxlength="2" type="Prazo_cred" name="Prazo_cred" id="Prazo_cred_1" value=""
                                 placeholder="Prazo" required>
				 </div>
			    -->
                            <div class="inputGroup">
				<label>Prazo</label>
				<select name="Prazo_cred" id="Prazo_cred_1" required>
                                    <option value=""></option>
                                    <option value="1">DIÁRIO</option>
                                    <option value="7">SEMANAL</option>
                                    <option value="15">QUINZENAL</option>
                                    <option value="30">MENSAL</option>
				</select>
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

		<div class="div_AdicionarNovo" name="NovoPagante" style="padding: 0; max-width: 900px; width: 100%;">

                    <div class="modal-header" style="margin-bottom: 20px;">
			<h2 class="modal-title" style="color: white; margin: 0; border: none; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-user-plus"></i> Cadastrar Pagante
			</h2>
                    </div>

                    <form action="../../controllers/cadastrar_pagante.php" method="post" style="padding: 0 25px 25px 25px;" onsubmit="return validarAntesDeEnviar()">

			<input type="hidden" name="id_cliente_vinculado" id="pagante_id_cliente_form">

			<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px;">

                            <div class="inputGroup" style="grid-column: span 2;">
				<label style="font-weight: 600; color: #475569;">Nome do Pagante / Responsável</label>
				<input type="text" name="nome_pagante" required class="form-control" style="width: 100%; box-sizing: border-box;">
                            </div>

                            <div class="inputGroup">
				<label style="font-weight: 600; color: #475569;">Senha de Acesso (Web)</label>
				<input type="password" name="senha_pagante" class="form-control" placeholder="Opcional" style="width: 100%; box-sizing: border-box;">
                            </div>

                            <div class="inputGroup">
				<label style="font-weight: 600; color: #475569; display: flex; justify-content: space-between; align-items: center;">
                                    CPF / CNPJ
                                    <span style="font-size: 0.75rem; font-weight: normal; color: #64748b;">
					<input type="checkbox" id="chkCpf" style="margin: 0;"> Usar CPF
                                    </span>
				</label>
				<input type="text" name="documento_identidade" id="pagante_documento" class="form-control" style="width: 100%; box-sizing: border-box;">
				<input type="hidden" name="tipo_documento" id="pagante_tipo_documento" value="CNPJ">
                            </div>

                            <div class="inputGroup">
				<label style="font-weight: 600; color: #475569;">Email Financeiro</label>
				<input type="text"
                                       name="email_cobranca"
                                       id="email_pagante"
                                       class="form-control"
                                       placeholder="email@empresa.com; financeiro@empresa.com"
                                       onblur="validarMultiplosEmails(this)"
                                       style="width: 100%; box-sizing: border-box;">
				<small id="email_error" style="color: red; display: none; font-size: 0.75rem;">Email inválido detectado.</small>
                            </div>

                            <div class="inputGroup">
				<label style="font-weight: 600; color: #475569;">Celular / WhatsApp</label>
				<input type="text"
                                       name="telefone"
                                       id="telefone_pagante"
                                       class="form-control"
                                       maxlength="15"
                                       placeholder="(DD) 99999-9999"
                                       onkeyup="mascaraCelular(this)"
                                       style="width: 100%; box-sizing: border-box;">
				<small id="tel_error" style="color: red; display: none; font-size: 0.75rem; margin-top: 4px;">
                                    Número incompleto. Digite (DD) + 9 dígitos.
				</small>
                            </div>

			</div>

			<div style="margin: 25px 0 15px 0; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px; color: var(--primary-blue); font-weight: 700; font-size: 1rem; display: flex; align-items: center; gap: 8px;">
                            <i class="fas fa-map-marker-alt"></i> Endereço Principal
			</div>

			<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;">

                            <div class="inputGroup">
				<label style="font-weight: 600; color: #475569;">CEP</label>
				<input type="text" name="cep" id="cep_pagante" onblur="pesquisacep(this.value);" class="form-control" style="width: 100%; box-sizing: border-box;">
                            </div>

                            <div class="inputGroup" style="grid-column: span 2;">
				<label style="font-weight: 600; color: #475569;">Rua</label>
				<input type="text" name="rua" id="rua_pagante" class="form-control" style="width: 100%; box-sizing: border-box;">
                            </div>

                            <div class="inputGroup">
				<label style="font-weight: 600; color: #475569;">Número</label>
				<input type="text" name="numero" class="form-control" style="width: 100%; box-sizing: border-box;">
                            </div>

                            <div class="inputGroup" style="grid-column: span 2;">
				<label style="font-weight: 600; color: #475569;">Bairro</label>
				<input type="text" name="bairro" id="bairro_pagante" class="form-control" style="width: 100%; box-sizing: border-box;">
                            </div>

                            <div class="inputGroup">
				<label style="font-weight: 600; color: #475569;">Cidade</label>
				<input type="text" name="cidade" id="cidade_pagante" class="form-control" style="width: 100%; box-sizing: border-box;">
                            </div>

                            <div class="inputGroup">
				<label style="font-weight: 600; color: #475569;">Estado</label>
				<input type="text" name="estado" id="uf_pagante" maxlength="2" class="form-control" style="width: 100%; box-sizing: border-box;">
                            </div>

                            <div class="inputGroup" style="grid-column: span 4;">
				<label style="font-weight: 600; color: #475569;">Complemento</label>
				<input type="text" name="complemento" class="form-control" placeholder="Apto, Bloco, Referência..." style="width: 100%; box-sizing: border-box;">
                            </div>

			</div>

			<div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px;">
                            <button class="btn" type="submit" style="display: flex; align-items: center; gap: 5px;">
				<i class="fas fa-save"></i> Salvar Pagante
                            </button>
                            <button class="new_btn" type="button" onclick="cancel_Add_div()">
				Cancelar
                            </button>
			</div>

                    </form>
		</div>

		<!-- Div pagante -->
		<div class="div_AdicionarNovo" name="PagantesCliente" id="modalPagantes" style="padding: 0;">

                    <div class="modal-header" style="margin-bottom: 20px;">
			<h2 class="modal-title" style="color: white; margin: 0; border: none;">Pagantes do Cliente</h2>
			<p id="nome_cliente_pagantes" style="color: rgba(255,255,255,0.8); font-size: 0.9rem; margin-top: 5px; margin-bottom: 0;"></p>
                    </div>

                    <div style="padding: 0 25px 25px 25px;">

			<div id="lista_pagantes">
                            <div style="text-align: center; padding: 20px; color: #64748b;">
				<i class="fas fa-spinner fa-spin"></i> Carregando dados...
                            </div>
			</div>

			<br>

			<div style="display: flex; gap: 10px; border-top: 1px solid #e2e8f0; padding-top: 20px;">
                            <button id="btnNovoPagante" class="btn" type="button" onclick="show_Add_div(this)" name="NovoPagante">
				<i class="fas fa-plus"></i> Novo Pagante
                            </button>

                            <button class="new_btn" type="button" onclick="cancel_Add_div()">
				Fechar
                            </button>
			</div>

                    </div>

		</div>



            </div>

            <br>
            <?php $sql_cadastro_cliente1 =  mysqli_query($conexao, "SELECT * from base_clientes WHERE email IS NOT NULL AND CPF IS NOT NULL order by codigo_cliente desc ") or die($mysqli_error); ?>
            <div class="tabela-base">


		<div class="table-wrapper">

                    <table>

			<thead>
                            <tr>

				<th style="text-align: center;">Codigo</th>

				<th style="text-align: center;">Nome <br> CLIENTE</th>

				<th style="text-align: center;">Email</th>

				<th style="text-align: center;">Credito</th>

				<th style="text-align: center;">Cpf</th>

				<th style="text-align: center;">telefone</th>

				<th style="text-align: center;">❌</th>

                            </tr>
			</thead>
			<tbody>
                            <tr class="filtros_on_table">
				<td class="td_small num_pedido_head">
                                    <!-- codigo -->
                                    <div class="inputGroup table_f_in">
					<input size="" onkeyup="busc(this)" maxlength="45" type="name" name="filtro_Codigocliente"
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



				<td class="td_big">
                                    <!-- email -->
                                    <div class="inputGroup table_f_in">

					<input onkeyup="busc(this)" maxlength="45" type="name" name="filtro_email_cliente"
                                               value="">
                                    </div>

				</td>
				<td>
                                    <!-- credito_cliente -->
                                    <div class="inputGroup table_f_in">



					<select name="filtro_credito_cliente" oninput="busc(this)">

                                            <option value=""></option>



                                            <?php
                                            $pagamento_cli = mysqli_query($conexao, "select credito_cliente from base_clientes group by credito_cliente ") or die($mysqli_error);


                                            while ($pagamento_cli_ = $pagamento_cli->fetch_assoc()) { ?>
						<option value='<?php
                                                               if ($pagamento_cli_['credito_cliente'] == NULL) {
                                                                   echo 'NULL';
                                                               } else {
                                                                   echo $pagamento_cli_['credito_cliente'];
                                                               } ?>'>

                                                    <?php
                                                    if ($pagamento_cli_['credito_cliente'] == NULL || $pagamento_cli_['credito_cliente'] == "") {
                                                    echo 'NULL';
                                                    } else {
                                                    echo $pagamento_cli_['credito_cliente'];
                                                    }
                                                    ?>
						</option>

                                            <?php } ?>

					</select>

                                    </div>

				</td>


				<td>
                                    <!-- cpf -->
                                    <div class="inputGroup table_f_in">

					<input size="10" onkeyup="busc(this)" maxlength="45" type="name" name="filtro_cpf"
                                               value="">

                                    </div>

				</td>

				<td>
                                    <!-- telefone -->
                                    <div class="inputGroup table_f_in">

					<input maxlength="15" type="text" name="telefone" id="telefone" onkeyup="busc(this)" value="">

                                    </div>

				</td>
				<td></td>

                            </tr>
                            <?php

                            while ($arq = $sql_cadastro_cliente1->fetch_assoc()) {



                            ?>


				<tr class="linha-cliente tr-tabela" style="cursor: pointer;"
                                    onclick="abrirModalPagantes(this)"
                                    data-id-cliente="<?php echo $arq['codigo_cliente']; ?>"
                                    data-nome="<?php echo $arq['nome_cliente']; ?>"
                                    data-cnpj="<?php echo $arq['CPF']; ?>">

                                    <td><?php echo $arq['codigo_cliente']; ?></td>
                                    <td><?php echo $arq['nome_cliente']; ?></td>
                                    <td><?php echo $arq['email']; ?></td>
                                    <td><?php echo $arq['credito_cliente']; ?></td>
                                    <td><?php echo $arq['CPF']; ?></td>
                                    <td><?php echo $arq['telefone_contato']; ?></td>

                                    <td onclick="event.stopPropagation();" style="display: flex; gap: 10px; justify-content: center;">
					<button type="button" class="btn btn-primary"
						style="padding: 5px 10px; margin: 0; background: var(--secondary-blue);"
						onclick="editarCliente('<?php echo addslashes($arq['nome_cliente']); ?>')">
                                            <i class="fas fa-pencil-alt"></i>
					</button>

					<form action="../../controllers/delete.php" method="post" onsubmit="return confirm('Tem certeza que deseja deletar este cliente?')">
                                            <input type="text" style="display: none;" value="<?php echo $arq['id']; ?>" name="id">
                                            <input type="text" style="display: none;" value="base_clientes" name="tabela">
                                            <button type="submit" class="delete_btn"><i class="fas fa-trash-alt"></i></button>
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

    <!--  <script src="./js/tentando.js"></script> -->

    <script>
     $(document).ready(function() {

         $('.select2').select2();

     });
    </script>
    <!-- -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">

    </script>

    <script src="../../js/custom.js"></script>

    <script type='text/javascript'>
     $(document).ready(function() {

         $("select[name='nome_cliente']").change(function() {

             var $nome_cliente_pedido1 = $("input[name='codigo_cliente1']");

             var $nome_cliente_pedido = $("input[name='codigo_cliente']");

             // na criação, senha é obrigatória
             var $senha_cliente_pedido = $("input[name='senha_cliente']").prop('required', true);;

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

     $(document).on('click', '.linha-cliente', function() {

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

         show_Add_div({
             getAttribute: () => 'PagantesCliente'
         });
     });
    </script>

    <!-- CPF ou CNPJ do pagante -->
    <script>
     $('#chkCpf').on('change', function() {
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

    <script>
     // Função chamada ao clicar na linha do cliente
     function abrirModalPagantes(tr) {
         //  Captura os dados da linha clicada
         // O dataset.idCliente pega o atributo 'data-id-cliente' (que agora é o ID real do banco)
         const idCliente = tr.dataset.idCliente;
         const nomeCliente = tr.dataset.nome;
         const documentoPrincipal = tr.dataset.cnpj; // CPF ou CNPJ do cadastro principal

         console.log("Abrindo pagantes para ID:", idCliente, "Nome:", nomeCliente);

         //  Preenche os dados visuais do Modal de Listagem
         $('#nome_cliente_pagantes').text('Gerenciando: ' + nomeCliente);

         // Preenche o Input Hidden do Formulário de Cadastro (NovoPagante)
         $('#pagante_id_cliente_form').val(idCliente);

         // Lógica de herança de documento (Reset do formulário)
         $('#pagante_documento').val(documentoPrincipal);
         $('#pagante_tipo_documento').val('CNPJ'); // Reset para padrão
         $('#chkCpf').prop('checked', false); // Reset do checkbox

         // Carrega a lista
         $('#lista_pagantes').html('<p style="text-align:center">Carregando...</p>');
         $('#lista_pagantes').load('../../funcoes/listar_pagantes.php?id_cliente_vinculado=' + idCliente);

         // Abre o Modal de Listagem (PagantesCliente)
         const fakeBtn = {
             getAttribute: () => 'PagantesCliente'
         };
         show_Add_div(fakeBtn);
     }

     // Lógica do Checkbox de CPF no cadastro de pagante
     $('#chkCpf').on('change', function() {
         if (this.checked) {
             // Se marcou, limpa para digitar um CPF novo
             $('#pagante_documento').val('');
             $('#pagante_tipo_documento').val('CPF');
             $('#pagante_documento').attr('placeholder', 'Digite o CPF do pagante');
             $('#pagante_documento').attr('required', true);
         } else {
             // Se desmarcou, volta a usar o CNPJ do cliente principal
             // Precisamos pegar o CNPJ novamente da linha selecionada.
             const idAtual = $('#pagante_id_cliente_form').val();
             // Busca a tr que tem esse ID
             const trOriginal = $(`.linha-cliente[data-id-cliente="${idAtual}"]`);
             const cnpjOriginal = trOriginal.data('cnpj');

             $('#pagante_documento').val(cnpjOriginal);
             $('#pagante_tipo_documento').val('CNPJ');
             $('#pagante_documento').removeAttr('required');
         }
     });

     //refiz o script de CEP pra praticar
     function pesquisacep(valor) {
         var cep = valor.replace(/\D/g, '');
         if (cep != "") {
             var validacep = /^[0-9]{8}$/;
             if (validacep.test(cep)) {
                 document.getElementById('rua_pagante').value = "...";
                 document.getElementById('bairro_pagante').value = "...";
                 document.getElementById('cidade_pagante').value = "...";
                 document.getElementById('uf_pagante').value = "...";

                 var script = document.createElement('script');
                 script.src = 'https://viacep.com.br/ws/' + cep + '/json/?callback=meu_callback';
                 document.body.appendChild(script);
             }
         }
     }

     function meu_callback(conteudo) {
         if (!("erro" in conteudo)) {
             document.getElementById('rua_pagante').value = (conteudo.logradouro);
             document.getElementById('bairro_pagante').value = (conteudo.bairro);
             document.getElementById('cidade_pagante').value = (conteudo.localidade);
             document.getElementById('uf_pagante').value = (conteudo.uf);
         }
     }
    </script>

    <script>
     /* ============================================================
	MÁSCARA DE CELULAR (DD) 9XXXX-XXXX
	============================================================ */
     function mascaraCelular(input) {
         let v = input.value;

         // Remove tudo o que não é dígito
         v = v.replace(/\D/g, "");

         // Coloca parênteses em volta dos dois primeiros dígitos
         v = v.replace(/^(\d{2})(\d)/g, "($1) $2");

         // Coloca hífen entre o quinto e o sexto dígitos
         v = v.replace(/(\d{5})(\d)/, "$1-$2");

         input.value = v;
     }

     /* ============================================================
        VALIDAR EMAILS (Suporta múltiplos separados por ;)
        ============================================================ */
     function validarMultiplosEmails(input) {
         const errorMsg = document.getElementById('email_error');
         const valor = input.value.trim();

         // Se estiver vazio, consideramos válido (pois pode ser opcional)
         // Se for obrigatório, adicione required no input HTML
         if (valor === "") {
             input.style.borderColor = "#ccc";
             errorMsg.style.display = 'none';
             return true;
         }

         // Separa por ponto e vírgula (;) e remove espaços extras
         const emails = valor.split(';').map(e => e.trim());

         // Regex simples para validar formato de email
         const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

         let temErro = false;

         for (let email of emails) {
             if (email !== "" && !regexEmail.test(email)) {
                 temErro = true;
                 break;
             }
         }

         if (temErro) {
             input.style.borderColor = "red";
             errorMsg.innerText = "Formato inválido. Use: nome@dominio.com";
             errorMsg.style.display = 'block';
             return false;
         } else {
             input.style.borderColor = "#28a745"; // Verde se ok
             errorMsg.style.display = 'none';
             return true;
         }
     }

     /* ============================================================
        VALIDAÇÃO FINAL AO SUBMETER (VERIFICA TUDO)
        ============================================================ */

     function validarAntesDeEnviar() {
         let podeSalvar = true; // Assume que está tudo certo
         let msgErro = []; // Lista para acumular mensagens de erro

         // ---------------------------------------------------------
         // 1. VALIDAR EMAIL
         // ---------------------------------------------------------
         const inputEmail = document.getElementById('email_pagante');
         if (!validarMultiplosEmails(inputEmail)) {
             podeSalvar = false;
             // O erro visual já é tratado na função validarMultiplosEmails
         }

         // ---------------------------------------------------------
         // 2. VALIDAR CELULAR
         // ---------------------------------------------------------
         const inputTel = document.getElementById('telefone_pagante');
         const errorTel = document.getElementById('tel_error');
         const telLimpo = inputTel.value.replace(/\D/g, "");

         inputTel.style.borderColor = "#ccc"; // Reset visual
         errorTel.style.display = 'none';

         if (inputTel.value.length > 0) {
             if (telLimpo.length < 10) {
                 inputTel.style.borderColor = "red";
                 errorTel.style.display = 'block';
                 podeSalvar = false;
             } else {
                 inputTel.style.borderColor = "#28a745"; // Verde se ok
             }
         }

         // ---------------------------------------------------------
         // 3. VALIDAR ENDEREÇO (Não podem estar vazios)
         // ---------------------------------------------------------
         // Lista de IDs obrigatórios
         const camposObrigatorios = [
             'chkCpf',
             'email_pagante',
             'telefone_pagante',
             'cep_pagante',
             'rua_pagante',
             'bairro_pagante',
             'cidade_pagante',
             'uf_pagante'
         ];

         let enderecoIncompleto = false;

         camposObrigatorios.forEach(function(id) {
             let elemento = document.getElementById(id);

             // Verifica se o elemento existe (para evitar erros de script)
             if (elemento) {
                 if (elemento.value.trim() === "") {
                     elemento.style.borderColor = "red";
                     podeSalvar = false;
                     enderecoIncompleto = true;
                 } else {
                     elemento.style.borderColor = "#ccc"; // Reseta para cor padrão se preenchido
                 }
             }
         });

         if (enderecoIncompleto) {
             msgErro.push("- Preencha todos os campos do endereço (Rua, Nº, Bairro, etc).");
         }


         // ---------------------------------------------------------
         // FINALIZAÇÃO
         // ---------------------------------------------------------
         if (!podeSalvar) {
             // Se tiver erros específicos, avisa. Senão, alerta genérico.
             if (msgErro.length > 0) {
                 alert("Erros encontrados:\n" + msgErro.join("\n"));
             } else {
                 alert("Existem campos incorretos ou vazios (destacados em vermelho). Verifique e tente novamente.");
             }
         }

         return podeSalvar;
     }



     let obj_filtro = {
         codigo: "",
         nome_c: "",
         email: "",
         forma_pag: "",
         cpf: "",
         telefone: "",

     };

     const mapaClasses = {
         codigo: 'codigo_cli',
         nome_c: 'nome_cli',
         email: 'email_cli',
         forma_pag: 'credito_cli',
         cpf: 'cpf_cli',
         telefone: 'tel_cli',

     };

     const mapaInputs = {
         'filtro_Codigocliente': 'codigo',
         'filtro_nome_pedido': 'nome_c',
         'filtro_email_cliente': 'email',
         'filtro_credito_cliente': 'forma_pag',
         'filtro_cpf': 'cpf',
         'telefone': 'telefone',
     };




     // --- OTIMIZAÇÃO 1: CACHE DA TABELA ---
     // Armazenaremos o conteúdo da tabela aqui para não ler o HTML toda hora
     let cacheLinhas = [];

     function indexarTabela() {
         const linhas = document.getElementsByClassName("tr_tabela");
         cacheLinhas = []; // Limpa cache anterior

         // Transforma a HTMLCollection em Array para performance
         for (let i = 0; i < linhas.length; i++) {
             const linha = linhas[i];
             let dadosLinha = {};

             // Pré-carrega o texto de cada célula baseada no mapaClasses
             for (const [chaveFiltro, classeCss] of Object.entries(mapaClasses)) {
                 const el = linha.getElementsByClassName(classeCss)[0];
                 // Guarda o texto em minúsculo para busca rápida
                 dadosLinha[chaveFiltro] = el ? el.innerText.toLowerCase() : "";
             }

             cacheLinhas.push({
                 elemento: linha, // Referência para esconder/mostrar depois
                 dados: dadosLinha
             });
         }
         console.log("Tabela indexada com sucesso. Linhas:", cacheLinhas.length);
     }

     // --- UTILITÁRIOS ---
     function formatarDataBR(valor) {
         if (!valor || !valor.includes('-')) return valor;
         const partes = valor.split('-');
         return `${partes[2]}/${partes[1]}/${partes[0]}`;
     }

     function resetarFiltros() {
         Object.keys(obj_filtro).forEach(key => obj_filtro[key] = "");

         document.querySelectorAll('.table_f_in').forEach(div => {
             div.querySelectorAll('input, select, textarea').forEach(el => {
                 el.tagName === 'SELECT' ? el.selectedIndex = 0 : el.value = '';
             });
         });
         // Reaplica o filtro (que agora está vazio, logo mostra tudo)

	 aplicarFiltroNaTabela();
     }
    let timeoutFiltro = null;

    function busc(input) {
        if (input.name === 'limpar') {
            resetarFiltros();
            return;
        }

        const chave = mapaInputs[input.name];
        if (chave) {
            let valor = input.value;

            // Tratamentos
            if (input.tagName === 'SELECT') {
                valor = input.options[input.selectedIndex].value;
            }
            // Exemplo específico que você tinha
            if (chave === 'moto') {
                valor = valor.split(' ')[0];
            }
            if (['data_en', 'data_ret', 'd_pag', 'd_vencimento', 'd_emissao'].includes(chave)) {
                valor = formatarDataBR(valor);
            }
             // Atualiza o objeto de filtro
            obj_filtro[chave] = valor.toLowerCase();
        }
         // A MÁGICA DO DEBOUNCE:
        // Se o usuário digitar de novo em menos de 300ms, cancela a busca anterior
        clearTimeout(timeoutFiltro);
        timeoutFiltro = setTimeout(() => {
            aplicarFiltroNaTabela();
        }, 300); // Espera 300ms de inatividade para rodar o filtro
    }



     // --- OTIMIZAÇÃO 2: DEBOUNCE ---
     
    </script>


    <script>
	function novoCliente() {
        const fakeBtn = {
        getAttribute: () => 'NewCliente'
        };
        show_Add_div_(fakeBtn);

        const titulo = document.querySelector("div[name='NewCliente'] h2");
        if (titulo) titulo.innerText = "Incluir Cliente";

        // Limpeza Geral
        $("div[name='NewCliente'] input").val('');
        $("div[name='NewCliente'] select").val('').trigger('change');

        // Senha Obrigatória
        $("input[name='senha_cliente']")
        .attr("placeholder", "Senha")
        .prop('required', true);

        $("input[name='codigo_cliente1']").val('');

        // --- CORREÇÃO DO NOME ---
        // Destrava o Select
        $("select[name='nome_cliente']").prop('disabled', false);

        // REMOVE O INPUT HIDDEN (Se existir) para usar o valor do Select
        $("#hidden_nome_cliente").remove();

        // Mostra botão +
        $("button[name='IncluirCliente']").show();
	}

	function editarCliente(nomeCliente) {
        const fakeBtn = document.createElement('button');
        fakeBtn.setAttribute('name', 'NewCliente');
        show_Add_div_(fakeBtn);

        const tituloModal = document.querySelector("div[name='NewCliente'] h2");
        if (tituloModal) tituloModal.innerText = "Editar Cliente: " + nomeCliente;

        $.getJSON('../../funcoes/fun_cad_cli.php', {
        matricula: nomeCliente
        }, function(json) {

        // --- IDs ---
        $("input[name='codigo_cliente']").val(json.codigo_cliente);
        $("input[name='codigo_cliente1']").val(json.codigo_cliente);
        if (json.id_cliente) $("input[name='id_cliente']").val(json.id_cliente);

        // --- NOME (CORREÇÃO DO ERRO) ---
        let selectNome = $("select[name='nome_cliente']");

        if (!selectNome.find("option[value='" + nomeCliente + "']").length) {
        let newOption = new Option(nomeCliente, nomeCliente, true, true);
        selectNome.append(newOption);
        }
        selectNome.val(nomeCliente).trigger('change.select2');
        selectNome.prop('disabled', true); // Bloqueia o visual

        // TRUQUE: Cria um input hidden para enviar o nome ao PHP, já que o select disabled não envia
        if ($("#hidden_nome_cliente").length === 0) {
        $("<input>").attr({
        type: "hidden",
        id: "hidden_nome_cliente",
        name: "nome_cliente",
        value: nomeCliente
        }).appendTo("div[name='NewCliente'] form .forms__");
        } else {
        $("#hidden_nome_cliente").val(nomeCliente).attr("name", "nome_cliente");
        }

        // ESCONDE BOTÃO +
        $("button[name='IncluirCliente']").hide();

        // --- DEMAIS CAMPOS ---
        $("input[name='email_cliente']").val(json.email_cliente);

        $("input[name='senha_cliente']")
        .val('')
        .attr("placeholder", "Deixe vazio para manter a senha atual")
        .prop('required', false);

        $("input[name='rg_cliente']").val(json.rg_cliente);
        $("input[name='cpf_cliente']").val(json.cpf_cliente);
        $("input[name='telefone_cliente']").val(json.telefone_cliente);
        $("input[name='desconto']").val(json.desconto);
        $("input[name='Prazo_Nota']").val(json.Prazo_Nota);
        $("input[name='com']").val(json.com);
        $("input[name='adminis']").val(json.adminis);

        $("select[name='for_pag']").val(json.credito_cliente);
        $("select[name='tipo_val']").val(json.tipo_val);
        $("select[name='Prazo_cred']").val(json.Prazo_cred);
        $("select[name='tipo_nota']").val(json.tipo_nota);

        }).fail(function() {
        alert("Erro ao buscar dados do cliente.");
        });
	}


	function aplicarFiltroNaTabela() {
	// Se o cache estiver vazio (primeira execução), cria o índice
	if (cacheLinhas.length === 0) indexarTabela();

	// Identifica quais chaves têm filtro ativo (otimização)
	const chavesAtivas = Object.keys(obj_filtro).filter(k => obj_filtro[k] !== "");

	// Itera sobre a MEMÓRIA (rápido), não sobre o DOM
	cacheLinhas.forEach(item => {
	let mostrar = true;

	// Verifica apenas os filtros que estão preenchidos
	for (const chave of chavesAtivas) {
	// Verifica se o texto da coluna contém o texto do filtro
	if (!item.dados[chave].includes(obj_filtro[chave])) {
	mostrar = false;
	break;
	}
	}

	// Só toca no DOM aqui, para mudar o display
	// Pequena otimização: só muda se o estado for diferente
	const displayDesejado = mostrar ? "table-row" : "none";
	if (item.elemento.style.display !== displayDesejado) {
	item.elemento.style.display = displayDesejado;
	}
	});
	}
    </script>
