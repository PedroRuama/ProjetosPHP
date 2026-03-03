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
	<link rel="stylesheet" href="../../css/form_c_receber.css">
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
						<p class="page-subtitle">Gerencie os pagamentos dos pedidos, envie recibos e cadastre valores</p>
					</div>
					<div class="header-controls">
						<!-- <select class="filter-dropdown">

							<option name="MUNDIAL"
								onclick="window.location.href='../../controllers/tipo_se_select.php?MUNDIAL'"
								<?php if ($_SESSION['TIPO_SE'] == 'MUNDIAL') echo "checked"; ?>>Filial: Mundial</option>
							<option name="FORMIGA"
								onclick="window.location.href='../../controllers/tipo_se_select.php?FORMIGA'"
								<?php if ($_SESSION['TIPO_SE'] == 'FORMIGA') echo "checked"; ?>>Filial: Formiga</option>
						</select> -->
						<!-- <select class="filter-dropdown">
				 <option>Período: Últimos 7 dias</option>
				 <option>Período: Últimos 30 dias</option>
				 </select> -->
						<!-- <button class="btn-export" onclick="window.location.href='../../controllers/tipo_se_select.php?MUNDIAL'">Exportar</button> -->

						<!--   -->

						<button class="btn-add-order" name="NewConta" type="button" onclick="show_Add_div(this)"> + Conta Receber</button>

						<button class="btn-add-order" name="SelecContas" id="btn_selectContas" type="button" onclick="alert('Clique sobre os clientes como pago NÃO na tabela principal para selecionar e ativar a ferramenta de Seleção de contas a Receber')">Multi Baixa Manual</button>

						<button class=" btn-add-order" name="FaturarCli" type="button" id="btn_faturar" onclick="alert('Clique sobre os clientes como pago NÃO na tabela principal para selecionar e ativar a ferramenta de Faturar Pedidos')"> Faturar Pedido(s)</button>
						<button type="button" class="btn-add-order3" name="limpar" onclick="busc(this)"> Limpar Filtro Tabela </button>

						<!-- 				
			    <div style="background:#333; color:#0f0; padding:10px; display:inline-block; border-radius:5px; margin-left:10px;">
					<input type="checkbox" id="chk_modo_debug">
					<label for="chk_modo_debug" style="cursor:pointer; font-weight:bold;">MODO DEBUG (Simulação)</label>
			    </div> -->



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
				<div class="div_AdicionarNovo2" name="FaturarCli">


					<h2> Lista de Clientes Faturar </h2>
					<div class="forms__ container_faturamento">

						<div class="inputGroup">
							<table>
								<tbody id="bodyTableFaturar"></tbody>
							</table>

						</div>

					</div>

					<input type="hidden" value="" name="ids_os_json" id="inpt_faturar">

					<div class="forms__" style="display: flex;">
						<button id="btn_ir_conf" class="btn consulta_block" onclick=" abrirConferenciaFinal()" style="width: 100%;">Ir para Confirmação Recibos</button>
						<form action="../../payments/NFSe/index.php" method="post" style="width: 100%;">
							<input type="hidden" value="" name="ids_os_NFSe" id="inpt_nfse">
							<button class="btn consulta_block"  id="btn_ir_conf_nfse" type="btn">Ir para Confirmação NFSe</button>
						</form>
						<button class="new_btn" type="button" onclick="cancel_Add_div()">Cancelar</button>

					</div>
				</div>



				<div class="div_AdicionarNovo2" name="SelecContas">


					<h2> Lista de Clientes Multi Baixa Manual </h2>
					<div class="forms__ container_faturamento">

						<form action="../../controllers/cadastrar_c_receber.php?multi" method="post">
							<table class="table-wrapper">
								<thead>

									<tr>
										<th class="title" style="text-align: center;">ID</th>

										<th class="title" style="text-align: center;">NOME CLIENTE</th>

										<th class="title" style="text-align: center;">
											ENDEREÇO
										</th>
										<th class="title" style="text-align: center;">
											STATUS PAGAMENTO
										</th>
										<th class="title" style="text-align: center;">
											VALOR
										</th>
										<th class="title" style="text-align: center;">
											VALOR PAGO
										</th>
										<th class="title" style="text-align: center;" style="text-align: center;">
											DATA PAGAMENTO
										</th>
										<th class="title" style="text-align: center;">
											BANCO
										</th>
									</tr>
								</thead>
								<tbody id="bodyTableSelectsReceber">

								</tbody>
							</table>

							<input type="hidden" value="Baixa" name="acao_nota">
							<input type="hidden" value="" name="ids_selectReceber" id="inpt_idsSelRece">
							<input type="hidden" value="" name="valPag_selectReceber" id="inpt_valPagSelRece">
							<input type="hidden" value="" name="dataPag_selectReceber" id="inpt_dataPagSelRece">
							<input type="hidden" value="" name="bancos_selectReceber" id="inpt_bancosagSelRece">


							<div class="forms__">
								<button class="btn consulta_block" id="btn_sub_multiBaixa" type="submit">Enviar </button>
								<button class="new_btn" type="button" onclick="cancel_Add_div()">Cancelar</button>
							</div>
						</form>



					</div>

				</div>

				<div class="div_AdicionarNovo2" name="ConfirmarFaturaDetalhada" style="display: none; z-index: 1002; overflow-y: auto;">

					<div style="width: 100%; max-width: 900px; background: white; padding: 20px; border-radius: 8px;">
						<h2>Confirmação e Emissão</h2>
						<p class="subtitle_modal">Revise os pedidos e emita os boletos separadamente por cliente.</p>

						<div class="container_faturas_clientes" id="container_faturas_clientes"></div>

						<div class="inputGroup" style="margin-top: 20px; text-align: center;">
							<button class="new_btn" type="button" onclick="fecharConferenciaFinal()">Voltar / Cancelar</button>
						</div>
					</div>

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

			<!--
		     <div style="display:flex; justify-content: flex-end; padding: 10px;">
		     <label style="margin-right: 10px; align-self: center;">Exibir por página:</label>
		     <select
		     style="text-align:center; width:150px; padding: 5px;"
		     class="input"
		     onchange="window.location.href='?limit=' + this.value + '#header_dash'">
		     <option value="10" <?php echo ($limit_sql == 10) ? 'selected' : ''; ?>>10 linhas</option>
		     <option value="50" <?php echo ($limit_sql == 50) ? 'selected' : ''; ?>>50 linhas</option>
		     <option value="500" <?php echo ($limit_sql == 500) ? 'selected' : ''; ?>>500 linhas</option>
		     <option value="1000" <?php echo ($limit_sql == 1000) ? 'selected' : ''; ?>>1000 linhas</option>
		     <option value="1500" <?php echo ($limit_sql == 1500) ? 'selected' : ''; ?>>1500 linhas</option>
		     </select>
		     </div>


		     <br> -->
			<div id="top-scrollbar-container">
				<div id="top-scrollbar-content"></div>
			</div>
			<div class="tabela-base">
				<!-- table-orders -->
				<div id="table_scroll" class="table-wrapper">
					<table>

						<thead>

							<tr>

								<th class="th_financeiro td_small" style="text-align: center;">Pedido</th>

								<th style="text-align: center;" class="th_financeiro">nome<br>Cliente</th>

								<th style="text-align: center;" class="th_financeiro">Status<br>Fatura</th>

								<th style="text-align: center;" class="th_financeiro">Prazo</th>

								<th style="text-align: center;" class="th_financeiro">Endereço</th>

								<th style="text-align: center;" class="th_financeiro">Nota Fiscal</th>

								<th style="text-align: center;" class="th_financeiro">Status Pago</th>

								<th style="text-align: center;" class="th_financeiro">Valor</th>

								<th style="text-align: center;" class="th_financeiro">Valor Pago</th>

								<th style="text-align: center;" class="th_financeiro">Banco</th>

								<th style="text-align: center;" class="th_financeiro">Tipo</th>

								<th style="text-align: center;" class="th_financeiro">Data<br>Retirada</th>

								<th style="text-align: center;" class="th_financeiro">Data<br>Emissao</th>

								<th style="text-align: center;" class="th_financeiro">Data<br>Vencimento</th>

								<th style="text-align: center;" class="th_financeiro">Data<br>Pagamento</th>

								<th style="text-align: center;" class="th_financeiro">Identificação</th>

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
								<td>
									<!-- status Fatura -->
									<div class="inputGroup table_f_in">

										<input size="15" onkeyup="busc(this);" maxlength="45" type="name" name="filtro_status_fatura"
											value="">

									</div>
								</td>

								<td>
									<!-- prazo_cliente -->
									<div class="inputGroup table_f_in">
										<select name="filtro_prazo" oninput="busc(this)">
											<option value=""></option>
											<option value="DIARIO">DIARIO</option>
											<option value="SEMANAL">SEMANAL</option>
											<option value="QUINZENAL">QUINZENAL</option>
											<option value="MENSAL">MENSAL</option>
											<option value="diferentes">DIFERENTES</option>

										</select>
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

								$data_emiss = $arquivos['data_emissao'];
								$status_pag = $arquivos['status_pagamento'];

								$is_emitido = ($data_emiss != null && $data_emiss != '0000-00-00');
								$is_pago    = ($status_pag == 'SIM');

								$classe_linha = '';
								/*
				       if ($is_pago) {
				       // CASO 1: Verde (Emitido e Pago)
				       $classe_linha = 'row-pago faturado-lock';
				       } elseif ($is_emitido && !$is_pago) {
				       // CASO 2: Amarelo (Emitido mas falta pagar)
				       $classe_linha = 'row-pendente faturado-lock';
				       } else {
				       // CASO 3: Vermelho (Nem emitido ainda)
				       $classe_linha = 'row-aberto';
                                       } */

							?>
								<!-- <tr class="tr_tabela " <?php echo $classe_linha; ?> <?php echo $classe_linha; ?> onclick="trOn(this)"> -->


								<tr class="tr_tabela" onclick="trOn(this, <?php echo $arquivos['num_pedido'] ?>)">
									<td class="num_pedido td_small" name="NewConta" onclick="show_Add_div_(this, <?php echo $arquivos['num_pedido'] ?>)">
										<?php echo $arquivos['num_pedido']; ?>
									</td>

									<td class="filtro_nome_pedido"><?php echo $arquivos['nome_cliente']; ?></td>

									<td class="filtro_status_fatura">


										<?php if ($is_pago): ?>
											<!-- <span title="Pedido já faturado em <?php echo date('d/m/Y', strtotime($data_emiss)); ?> e pago." style="cursor: help;">
						     </span> -->
											Pedido já faturado em <?php echo date('d/m/Y', strtotime($data_emiss)); ?> e pago.

										<?php endif; ?>

										<?php if ($is_emitido && !$is_pago): ?>
											<!-- <span title="Pedido já faturado em <?php echo date('d/m/Y', strtotime($data_emiss)); ?> aguardando pagamento." style="cursor: help;">
						     </span> -->
											Pedido já faturado em <?php echo date('d/m/Y', strtotime($data_emiss)); ?> aguardando pagamento.

										<?php endif; ?>

										<?php if (!$is_emitido && !$is_pago): ?>
											<!-- <span title="Pedido ainda não faturado." style="cursor: help;">
						     </span> -->
											Pedido ainda não faturado.

										<?php endif; ?>
									</td>

									<td class="prazo_cliente">
										<?php
										$prazo_valor = $arquivos['prazo_cliente'];

										if ($prazo_valor == 1 || $prazo_valor == 0) echo 'DIARIO';
										elseif ($prazo_valor == 7) echo 'SEMANAL';
										elseif ($prazo_valor == 15) echo 'QUINZENAL';
										elseif ($prazo_valor == 30) echo 'MENSAL';
										else echo $prazo_valor;
										?>
									</td>

									<td class="filtro_endereco_pedido"><?php echo $arquivos['Endereco']; ?></td>

									<td class="num_nota"><?php echo $arquivos['num_nota']; ?></td>

									<td class="status_pag"><?php echo $arquivos['status_pagamento']; ?></td>

									<td class="valor"><?php echo $arquivos['valor']; ?></td>

									<td class="val_pago"><?php echo $arquivos['valor_pago']; ?>

									<td class="banco"><?php echo $arquivos['banco']; ?></td>

									<td class="tipo_nota"><?php echo $arquivos['tipo_nota']; ?></td>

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

											<button type="button" class="delete_btn">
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
		status_fatura: "",
		prazo: "",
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
			case 'filtro_prazo':
				obj_filtro.prazo = input.value.toLowerCase();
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
			case 'filtro_status_fatura':
				obj_filtro.status_fatura = input.value.toLowerCase();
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
				obj_filtro.status_fatura = ""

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
			var prazo__ = linha.getElementsByClassName('prazo_cliente')[0].innerHTML.toLowerCase();

			let atendePrazo = false;
			if (obj_filtro.prazo === 'diferentes') {
				// Verifica se o conteúdo é um número (não vazio e não NaN)
				// Isso vai mostrar apenas linhas onde o prazo é numérico
				atendePrazo = (prazo__ !== "" && !isNaN(prazo__));
			} else {
				// Lógica original: busca por texto (ex: se selecionar "7", mostra o que tem "7")
				atendePrazo = prazo__.includes(obj_filtro.prazo);
			}
			var fatura__ = linha.getElementsByClassName('filtro_status_fatura')[0].innerHTML.toLowerCase();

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
				identificacao_pag_.includes(obj_filtro.identificacao_pag) &&
				atendePrazo &&
				fatura__.includes(obj_filtro.status_fatura)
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
		const tableWrapper = document.getElementById("table_scroll");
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

	let DadosClientes = {
		i: 0,
		num_pedido: [],
		nome: [],
		ende: [],
		status_pag: [],
		valor: [],
		valor_pago: [],
		data_pag: [],
		banco: [],
		tipo_nota: [],
		// ident: [],

	}




	function trOn(tr, num_pedido) {
		var btnFaturar = document.getElementById('btn_faturar');
		var btnSelectContasReceber = document.getElementById('btn_selectContas');
		// var btnFaturar = document.getElementById('submit_Faturar');

		var trOn = tr.classList.toggle('colorir');

		var id = num_pedido;
		var nome_cli = tr.getElementsByClassName('filtro_nome_pedido')[0].innerHTML;
		var endereco = tr.getElementsByClassName('filtro_endereco_pedido')[0].innerHTML;
		var status_p = tr.getElementsByClassName('status_pag')[0].innerHTML;
		var ident = tr.getElementsByClassName('identificacao_pag')[0].innerHTML;
		var valor = tr.getElementsByClassName('valor')[0].innerHTML;
		var tipo_nota = tr.getElementsByClassName('tipo_nota')[0].innerHTML;

		if (ident.includes('auto-fat')) {
			alert('Pedido já faturado pelo Banco CORA! para mais detalhes acesse a página Faturas.');

			tr.classList.remove('colorir');
			return;
		}

		if (trOn) {

			DadosClientes.i++;
			DadosClientes.num_pedido.push(id);
			DadosClientes.nome.push(nome_cli);
			DadosClientes.ende.push(endereco);
			DadosClientes.status_pag.push(status_p);
			DadosClientes.valor.push(valor);
			DadosClientes.tipo_nota.push(tipo_nota);
			// DadosClientes.ident.push(tipo_nota);
		} else {
			DadosClientes.i--;
			let index = DadosClientes.num_pedido.indexOf(id);
			if (index > -1) { // Só remove se achar o index
				DadosClientes.num_pedido.splice(index, 1);
				DadosClientes.nome.splice(index, 1);
				DadosClientes.ende.splice(index, 1);
				DadosClientes.status_pag.splice(index, 1);
				DadosClientes.tipo_nota.splice(index, 1);
				// DadosClientes.ident.splice(index, 1);
			}
		}

		verificarCondicaoEmissoes(DadosClientes)

		console.log("Linhas ativas: ", DadosClientes.i);
		console.log(DadosClientes);

		if (DadosClientes.i > 0) {
			// 1. Estilização de Ativo
			btnFaturar.style = "opacity: 100%; cursor: pointer; transform: scale(1.1); transition: 0.2s;";
			btnSelectContasReceber.style = "opacity: 100%; cursor: pointer; transform: scale(1.1); transition: 0.2s;";

			setTimeout(() => {
				btnFaturar.style.transform = "scale(1)";
				btnSelectContasReceber.style.transform = "scale(1)";
			}, 150);


			btnFaturar.onclick = function() {
				show_Add_div(btnFaturar);
			};
			btnSelectContasReceber.onclick = function() {
				show_Add_div(btnSelectContasReceber);
			};

			renderizarTabelaFaturar();
			renderizarTabelSelecionarReceber()

		} else {
			btnFaturar.style = "opacity: 30%; cursor: not-allowed;";
			btnSelectContasReceber.style = "opacity: 30%; cursor: not-allowed;";
			btnFaturar.onclick = function() {
				alert('Selecione pelo menos um cliente "NÃO PAGO" na tabela.');
			};
			btnSelectContasReceber.onclick = function() {
				alert('Selecione pelo menos um cliente "NÃO PAGO" na tabela.');
			};
		}

		if (DadosClientes.status_pag.includes('SIM')) {
			btnSelectContasReceber.style = "opacity: 30%; cursor: not-allowed;";
			btnSelectContasReceber.onclick = function() {
				alert('Você não pode dar baixa em serviços com "STATUS PAGO SIM"');
			};
		}
		let inputFaturar = document.getElementById("inpt_faturar");
		let inputSelectReceber = document.getElementById("inpt_idsSelRece");
		let inputNFSe = document.getElementById("inpt_nfse");


		if (inputFaturar) {
			inputFaturar.value = DadosClientes.num_pedido;
		}
		if (inputSelectReceber) {
			inputSelectReceber.value = DadosClientes.num_pedido;
		}
		if (inputNFSe) {
			inputNFSe.value = DadosClientes.num_pedido;
		}
	}

	function verificarCondicaoEmissoes(DadosClientes) {
		let btn_config_recibos = document.getElementById('btn_ir_conf')
		let btn_config_nfse = document.getElementById('btn_ir_conf_nfse')
		let btn_sub_multiBaixa = document.getElementById('btn_sub_multiBaixa')



		if (DadosClientes.status_pag.includes('SIM')) {
			
			btn_config_recibos.style = "opacity: 30%; cursor: not-allowed; width: 100%; "
			btn_sub_multiBaixa.style = "opacity: 30%; cursor: not-allowed;"
			btn_config_nfse.style = "opacity: 100%; cursor: pointer; transition: 0.2s;"
			
			btn_config_recibos.onclick = function() {
				alert('você não pode emitir recibos para serviços com status pagamento "SIM".');
				alert('Selecione apenas sobre os clientes com o status pago NÃO...');
			};

			btn_sub_multiBaixa.onclick = function() {
				alert('você não pode emitir dar baixa para serviços com status pagamento "SIM".');
				alert('Selecione apenas sobre os clientes com o status pago NÃO...');
			};

			// tr.classList.remove('colorir');
			// return;
		} else if (DadosClientes.tipo_nota.includes('NF')) {
			
			btn_config_recibos.style = "opacity: 30%; cursor: not-allowed; width: 100%;"
			btn_sub_multiBaixa.style = "opacity: 100%; cursor: pointer; transition: 0.2s;"
			btn_config_nfse.style = "opacity: 100%; cursor: pointer; transition: 0.2s;"
			
			
			btn_config_recibos.onclick = function() {
				alert('você não pode emitir recibos para serviços do tipo "NF".');
				alert('Selecione apenas sobre os clientes com o status pago NÃO...');
			};


			// tr.classList.remove('colorir');
			// return;
		} else if (DadosClientes.tipo_nota.includes('RECIBO')) {

			btn_config_recibos.style = "opacity: 100%; cursor: pointer; transition: 0.2s; width: 100%;"
			btn_sub_multiBaixa.style = "opacity: 100%; cursor: pointer; transition: 0.2s; "
			btn_config_nfse.style = "opacity: 30%; cursor: not-allowed;"
			
			btn_config_nfse.onclick = function() {
				alert('você não pode emitir NFSe para serviços com o tipo "RECIBO".');
				const resposta = confirm("Você tem certeza que deseja emitir NFSe para um serviço do tipo RECIBO?")
				if (resposta) {
					btn_config_nfse.style = "opacity: 100%; cursor: pointer; transition: 0.2s;"
					// btn_config_nfse.type = 'submit'
					alert('Configuração das informações fiscais necessaria.');
					
				} else {
					// O usuário clicou em "Cancelar" ou fechou a janela
					btn_config_nfse.type = 'button'
					btn_config_nfse.style = "opacity: 30%; cursor: not-allowed;"
				}
			};

			
		}else{
			btn_config_recibos.style = "opacity: 100%; cursor: pointer; transition: 0.2s; width: 100%;"
			btn_sub_multiBaixa.style = "opacity: 100%; cursor: pointer; transition: 0.2s;"
			btn_config_nfse.style = "opacity: 100%; cursor: pointer; transition: 0.2s;"

		};

	}



	function renderizarTabelaFaturar() {
		const tbody = document.getElementById("bodyTableFaturar");
		tbody.innerHTML = "";

		for (let k = 0; k < DadosClientes.num_pedido.length; k++) {

			let novaLinha = document.createElement("tr");

			// Define a cor dinamicamente para economizar linhas de código
			let classeCor = (DadosClientes.status_pag[k] == 'SIM') ? 'green-bold' : 'red-bold';

			novaLinha.innerHTML = `
	     <td class="${classeCor}">${DadosClientes.num_pedido[k]}</td>
	     <td class="${classeCor} title">${DadosClientes.nome[k]}</td>
	     <td class="${classeCor}">${DadosClientes.ende[k]}</td>
	     <td class="${classeCor}">${DadosClientes.status_pag[k]}</td>
	     <td class="${classeCor}">${DadosClientes.tipo_nota[k]}</td>

	     <td style="text-align: center;">
		 <button type="button"
			 class="delete_btn"
			 onclick="removerItemFatura(${k})">
		     <i class="fas fa-trash-alt"></i>
		 </button>
	     </td>
	 		`;

			tbody.appendChild(novaLinha);
		}
	}

	// --- FUNÇÃO NOVA (Vinda da SCRUM-53) ---
	// Responsável por desenhar a tabela de Baixa Manual
	function renderizarTabelSelecionarReceber() {
		const tbody = document.getElementById("bodyTableSelectsReceber");
		if (!tbody) return; // Segurança caso o elemento não exista
		tbody.innerHTML = "";

		for (let k = 0; k < DadosClientes.num_pedido.length; k++) {
			let novaLinha = document.createElement("tr");
			let classeCor = (DadosClientes.status_pag[k] == 'SIM') ? 'green-bold' : 'red-bold';

			novaLinha.innerHTML = `
             <td class="title">${DadosClientes.num_pedido[k]}</td>
             <td class="title">${DadosClientes.nome[k]}</td>
             <td class="title">${DadosClientes.ende[k]}</td>
             <td class="${classeCor}">${DadosClientes.status_pag[k]}</td>
             <td class="numeroFormat">${DadosClientes.valor[k]}</td>
             <td class="numeroFormat">
                 <div class="inputGroup">
                     <label>Pago</label>
                     <input size="5" type="text" oninput="mascaraMoeda(this, event)" onblur="preecherSelectsReceber(${DadosClientes.num_pedido[k]}, this)" name="val_pago" required>
                 </div>
             </td>
             <td>
                 <div class="inputGroup">
                     <label>D.Pagamento</label>
                     <input size="45" type="date" onblur="preecherSelectsReceber(${DadosClientes.num_pedido[k]}, this)" name="d_pag">
                 </div>
             </td>
             <td>
                 <div class="inputGroup">
                     <label>Banco</label>
                     <select name="banco" required onblur="preecherSelectsReceber(${DadosClientes.num_pedido[k]}, this)">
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
             <td style="text-align: center;">
                 <button type="button" class="delete_btn" onclick="removerItemFatura(${k})">
                     <i class="fas fa-trash-alt"></i>
                 </button>
             </td>
         `;
			tbody.appendChild(novaLinha);
		}
	}

	// --- FUNÇÃO AUXILIAR NOVA (Vinda da SCRUM-53) ---
	// Salva os dados digitados nos inputs da tabela nova
	function preecherSelectsReceber(id, inpt) {
		// Garante que os arrays existam
		if (!DadosClientes.valor_pago) DadosClientes.valor_pago = [];
		if (!DadosClientes.data_pag) DadosClientes.data_pag = [];
		if (!DadosClientes.banco) DadosClientes.banco = [];

		// let index = DadosClientes.num_pedido.indexOf(String(id));
		let index = DadosClientes.num_pedido.indexOf(id);
		if (index === -1) {
			console.error("ID do pedido não encontrado!");
			return;
		}

		let valpag_inp = document.getElementById('inpt_valPagSelRece');
		let datapag_inp = document.getElementById('inpt_dataPagSelRece');
		let bancos_inp = document.getElementById('inpt_bancosagSelRece');

		switch (inpt.getAttribute('name')) {
			case 'val_pago':
				DadosClientes.valor_pago[index] = inpt.value;
				let arrayFormatado = DadosClientes.valor_pago.map(v => v ? v.replaceAll(',', '.') : '');
				if (valpag_inp) valpag_inp.value = arrayFormatado.join(',');
				break;
			case 'd_pag':
				DadosClientes.data_pag[index] = inpt.value;
				if (datapag_inp) datapag_inp.value = DadosClientes.data_pag;
				break;
			case 'banco':
				DadosClientes.banco[index] = inpt.options[inpt.selectedIndex].value;
				if (bancos_inp) bancos_inp.value = DadosClientes.banco;
				break;
			default:
				break;
		}
		// console.log(DadosClientes);
	}

	// Remove itens e atualiza AMBAS as telas
	function removerItemFatura(index) {
		let idPedidoRemovido = DadosClientes.num_pedido[index];

		//  Remove dos arrays básicos
		DadosClientes.num_pedido.splice(index, 1);
		DadosClientes.nome.splice(index, 1);
		DadosClientes.ende.splice(index, 1);
		DadosClientes.status_pag.splice(index, 1);
		DadosClientes.tipo_nota.splice(index, 1);


		// Remove dos arrays novos - Importante para não deixar lixo na memória
		if (DadosClientes.valor) DadosClientes.valor.splice(index, 1);
		if (DadosClientes.valor_pago) DadosClientes.valor_pago.splice(index, 1);
		if (DadosClientes.data_pag) DadosClientes.data_pag.splice(index, 1);
		if (DadosClientes.banco) DadosClientes.banco.splice(index, 1);

		DadosClientes.i--;

		// Renderiza AS DUAS tabelas
		renderizarTabelaFaturar();
		renderizarTabelSelecionarReceber();
		verificarCondicaoEmissoes(DadosClientes);

		//  Efeito visual na tabela principal
		descolorirTabelaPrincipal(idPedidoRemovido);

		//  Atualiza TODOS os inputs hidden (União das lógicas)
		let inputFaturar = document.getElementById("inpt_faturar");
		let valpag_inp = document.getElementById('inpt_valPagSelRece');
		let datapag_inp = document.getElementById('inpt_dataPagSelRece');
		let bancos_inp = document.getElementById('inpt_bancosagSelRece');
		let inputSelectReceber = document.getElementById("inpt_idsSelRece");
		let inputNFSe = document.getElementById("inpt_nfse");

		if (inputFaturar) inputFaturar.value = DadosClientes.num_pedido;
		if (inputSelectReceber) inputSelectReceber.value = DadosClientes.num_pedido;
		if (inputNFSe) inputNFSe.value = DadosClientes.num_pedido;
		if (valpag_inp) valpag_inp.value = DadosClientes.valor_pago;
		if (datapag_inp) datapag_inp.value = DadosClientes.data_pag;
		if (bancos_inp) bancos_inp.value = DadosClientes.banco;

		// Controle do Botão
		var btnFaturar = document.getElementById('btn_faturar');
		var btnSelectContasReceber = document.getElementById('btn_selectContas');

		if (DadosClientes.i === 0 && btnFaturar) {
			btnFaturar.style = "opacity: 30%; cursor: not-allowed;";
			btnFaturar.onclick = function() {
				alert('Selecione pelo menos um cliente "NÃO PAGO"...');
			};
		}

		if (DadosClientes.i === 0 && btnSelectContasReceber) {
			btnSelectContasReceber.style = "opacity: 30%; cursor: not-allowed;";
			btnSelectContasReceber.onclick = function() {
				alert('Selecione pelo menos um cliente "NÃO PAGO"...');
			};
		}
	}


	// function preecherSelectsReceber(id, inpt) {
	// 	console.log('preencherSelect');
	// 	console.log(id);
	// 	console.log(DadosClientes.num_pedido);

	// 	// 1. Acha o index correto baseado no ID do pedido
	// 	let index = DadosClientes.num_pedido.indexOf(String(id));

	// 	// Se não achar o ID, para tudo para evitar erro
	// 	if (index === -1) {
	// 		console.error("ID do pedido não encontrado!");
	// 		return;
	// 	}

	// 	let valpag_inp = document.getElementById('inpt_valPagSelRece');
	// 	let datapag_inp = document.getElementById('inpt_dataPagSelRece');
	// 	let bancos_inp = document.getElementById('inpt_bancosagSelRece');

	// 	console.log(inpt.getAttribute('name'));

	// 	switch (inpt.getAttribute('name')) {
	// 		case 'val_pago':
	// 			console.log('Valor pago:', inpt.value);
	// 			// CORREÇÃO: Atribuição direta pelo index
	// 			// 1. Salva o valor no array (pode manter com vírgula na memória se quiser)
	// 			DadosClientes.valor_pago[index] = inpt.value;

	// 			// 2. Prepara uma CÓPIA formatada para jogar no input
	// 			// O map percorre item por item do array
	// 			let arrayFormatado = DadosClientes.valor_pago.map(valor => {
	// 				// Verifica se o valor existe (para não quebrar em posições vazias)
	// 				if (valor) {
	// 					// Troca ',' por '.' apenas no valor numérico
	// 					return valor.replaceAll(',', '.');
	// 				}
	// 				return ''; // Retorna vazio se a posição for undefined
	// 			});

	// 			// 3. Junta tudo com vírgulas separando os itens e joga no input
	// 			// Resultado no input: "100.50,200.00,50.00"
	// 			valpag_inp.value = arrayFormatado.join(',');
	// 			break;

	// 		case 'd_pag':
	// 			console.log('Data pag:', inpt.value);
	// 			// CORREÇÃO: Atribuição direta pelo index
	// 			DadosClientes.data_pag[index] = inpt.value;

	// 			datapag_inp.value = DadosClientes.data_pag;
	// 			break;

	// 		case 'banco':
	// 			let selectedOption = inpt.options[inpt.selectedIndex].value;
	// 			console.log('Banco selecionado:', selectedOption);
	// 			// CORREÇÃO: Atribuição direta pelo index
	// 			DadosClientes.banco[index] = selectedOption;

	// 			bancos_inp.value = DadosClientes.banco;
	// 			break;

	// 		default:
	// 			break;
	// 	}

	// }

	function descolorirTabelaPrincipal(idProcurado) {
		// Pega todos os elementos que mostram o numero do pedido na tela
		// Nota: Isso pega tanto da tabela principal quanto da tabela do modal,
		// mas como a do modal já foi reconstruída, o foco é a principal.
		let colunasId = document.getElementsByClassName('num_pedido');

		for (let i = 0; i < colunasId.length; i++) {
			// Verifica se o texto dessa coluna é igual ao ID removido
			// trim() remove espaços em branco que podem atrapalhar a comparação
			if (colunasId[i].innerText.trim() == idProcurado) {

				// O truque: .parentElement pega a tag acima (a <tr>)
				let linhaTr = colunasId[i].parentElement;

				// Remove a classe
				linhaTr.classList.remove('colorir');

				// Encerra o loop pois já achamos a linha
				break;
			}
		}
	}
</script>

<script>
	// Abre a div de confirmação e esconde o botão Continuar
	window.abrirConfirmacaoFinal = function(index) {
		// Validação simples antes de avançar
		const form = document.getElementById(`step1_btns_${index}`).closest('form');
		const sacado = form.querySelector('.pg-card.sacado-ativo');

		if (!sacado) {
			alert("Por favor, defina um SACADO (Pagador) clicando no botão azul 'Definir Sacado' antes de continuar.");
			return;
		}

		// Atualiza os emails visuais com base no que foi clicado nos cards antes de mostrar
		atualizarInputEmailsEmTempoReal(index);

		document.getElementById(`step1_btns_${index}`).style.display = 'none';
		document.getElementById(`step2_confirm_${index}`).style.display = 'block';
	};

	// Fecha a div de confirmação e volta
	window.fecharConfirmacaoFinal = function(index) {
		document.getElementById(`step2_confirm_${index}`).style.display = 'none';
		document.getElementById(`step1_btns_${index}`).style.display = 'block';
	};
	// Forçamos a função a ser global
	window.abrirConferenciaFinal = function() {
		console.log("Botão clicado! Iniciando função abrirConferenciaFinal...");

		// 1. Pega os IDs do input hidden
		let inputFaturar = document.getElementById("inpt_faturar");

		if (!inputFaturar) {
			alert("Erro: Input 'inpt_faturar' não encontrado no HTML.");
			return;
		}

		let ids = inputFaturar.value;

		if (!ids) {
			alert("Nenhum pedido selecionado na tabela.");
			return;
		}

		// 2. Chama o Controller via AJAX
		$.ajax({
			url: '../../controllers/get_dados_fatura.php',
			type: 'POST',
			data: {
				ids_pedidos: ids
			},
			dataType: 'json',
			success: function(data) {

				if (data.erro || data.erro_sql) {
					alert("Erro no Backend: " + (data.erro || data.erro_sql));
					return;
				}

				window.dadosDetalhados = data;

				// 3. Troca de Telas
				let divSelecao = document.querySelector("div[name='FaturarCli']");
				if (divSelecao) divSelecao.style.display = 'none';

				let divConfirmacao = document.querySelector("div[name='ConfirmarFaturaDetalhada']");
				if (divConfirmacao) {
					divConfirmacao.style.display = 'flex';
				} else {
					return;
				}

				// 4. Renderiza os cards
				renderizarFaturasPorCliente();
			},
			error: function(xhr, status, error) {
				console.error("Erro AJAX:", status, error);
				alert("Erro ao comunicar com o servidor.");
			}
		});
	};
	/* ========================================================================== */
	/* RENDERIZAÇÃO: SELEÇÃO HÍBRIDA (SACADO ÚNICO + MÚLTIPLOS EMAILS)            */
	/* ========================================================================== */


	// Armazena pagantes manuais temporários por cliente [index_cliente] -> [array de objs]
	window.pagantesTemporarios = {};

	/* ========================================================================== */
	/* RENDERIZAÇÃO: COM CÁLCULO AUTOMÁTICO DE VENCIMENTO (PRAZO CLIENTE)         */
	/* ========================================================================== */


	window.renderizarFaturasPorCliente = function() {
		const container = document.getElementById("container_faturas_clientes");
		if (!container) return;
		container.innerHTML = '<div style="text-align:center; padding:20px; color:#64748b;">Carregando dados...</div>';

		if (!window.dadosDetalhados) return;

		// Agrupa pedidos por cliente
		const grupos = window.dadosDetalhados.reduce((acc, pedido) => {
			(acc[pedido.nome_cliente] = acc[pedido.nome_cliente] || []).push(pedido);
			return acc;
		}, {});

		let htmlFinal = "";

		Object.keys(grupos).forEach((cliente, index) => {
			const pedidosCliente = grupos[cliente];
			const cardId = `card_cli_${index}`;
			const idsIniciais = pedidosCliente.map(p => p.num_pedido).join(',');
			const codCliente = pedidosCliente[0].codigo_cliente;

			/* --- CÁLCULO DE VENCIMENTO (PRAZO BASE_CLIENTES) --- */

			// 1. Pega o prazo do cadastro do cliente (assumindo que todos do grupo têm o mesmo cliente/prazo)
			let prazoBanco = parseInt(pedidosCliente[0].prazo_cliente);
			let diasParaSomar = 3; // Default de segurança caso venha vazio

			// 2. Validação da Regra de Negócio (1 a 28 dias)
			if (!isNaN(prazoBanco) && prazoBanco >= 1 && prazoBanco <= 28) {
				diasParaSomar = prazoBanco;
			}

			// 3. Aplica a soma na data de hoje
			const dataCalc = new Date();
			dataCalc.setDate(dataCalc.getDate() + diasParaSomar);
			const dataVencimentoCalculada = dataCalc.toISOString().split('T')[0];

			/* --------------------------------------------------- */

			if (!window.pagantesTemporarios[index]) window.pagantesTemporarios[index] = [];

			htmlFinal += `
	    <div id="${cardId}" class="quadro-pedidos" style="margin-bottom: 40px;">

		<div style="background:#f1f5f9; padding:15px; border-bottom:1px solid #cbd5e1;">
		    <h3 style="margin:0; color:#1e293b; font-size:1.1rem;">
			${cliente} <span style="font-weight:normal; font-size:0.9rem;">(Cód: ${codCliente})</span>
		    </h3>
		</div>

		<form onsubmit="enviarProcessamentoOtimizado(event, this, '${cardId}', '${index}')" style="padding:20px;">

		    <div style="overflow-x:auto; margin-bottom:20px;">
			<table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
			    <thead style="border-bottom:2px solid #cbd5e1; color:#64748b;">
				<tr><th style="padding:8px;">Pedidos Selecionados</th><th style="text-align:right;">Valor</th></tr>
			    </thead>
			    <tbody>
				${pedidosCliente.map(p => `
				<tr>
				    <td style="padding:8px;">
					<input type="checkbox" checked class="chk_pedido_${index}" value="${p.num_pedido}" data-valor="${p.valor}" onchange="atualizarIdsCliente('${index}')" style="margin-right:5px;">
					${p.num_pedido} - ${p.Endereco}
				    </td>
				    <td style="text-align:right;">R$ ${p.valor}</td>
				</tr>`).join('')}
			    </tbody>
			    <tfoot>
				<tr><td style="text-align:right; font-weight:bold;">Total:</td><td style="text-align:right; font-weight:bold; color:green;" id="total_display_${index}">R$ 0,00</td></tr>
			    </tfoot>
			</table>
		    </div>

		    <input type="hidden" name="ids_os_json" id="input_ids_${index}" value="${idsIniciais}">
		    <input type="hidden" name="cod_cliente" value="${codCliente}">
		    <input type="hidden" name="valor_total" id="input_total_${index}" value="0">
		   
		    <input type="hidden" name="sacado_payload_json" id="sacado_payload_json_${index}" value="">

		    <div style="background:white; border-top:1px dashed #cbd5e1; padding-top:20px;">
			<div id="container_pagantes_${index}">
			    <div style="margin-bottom:10px;">
				<label style="font-weight:bold; color:#334155;">Definição de Pagamento & Envio</label>
			    </div>
			    <div class="pg-grid-container" id="grid_cards_${index}">Carregando...</div>
			</div>

			<div id="form_novo_pagante_${index}" style="display:none; background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; margin-top:15px;">

			    <h4 style="margin-top:0; color:#334155; border-bottom:1px solid #e2e8f0; padding-bottom:10px; margin-bottom:15px;">
				Dados do Novo Pagante
			    </h4>

			    <div style="display:grid; grid-template-columns: 2fr 1fr 2fr; gap:10px; margin-bottom:15px;">
				<div>
				    <label style="font-size:0.8rem; font-weight:bold; color:#475569;">Nome / Razão Social <span style="color:red">*</span></label>
				    <input type="text" id="temp_nome_${index}" class="form-control" style="width:100%; border:1px solid #cbd5e1; padding:5px; border-radius:4px;">
				</div>
				<div>
				    <label style="font-size:0.8rem; font-weight:bold; color:#475569;">CPF / CNPJ <span style="color:red">*</span></label>
				    <input type="text" id="temp_doc_${index}" class="form-control" style="width:100%; border:1px solid #cbd5e1; padding:5px; border-radius:4px;">
				</div>
				<div>
				    <label style="font-size:0.8rem; font-weight:bold; color:#475569;">Email Financeiro</label>
				    <input type="email" id="temp_email_${index}" class="form-control" style="width:100%; border:1px solid #cbd5e1; padding:5px; border-radius:4px;">
				</div>
			    </div>

			    <div style="background:white; padding:15px; border-radius:5px; border:1px solid #e2e8f0;">
				<div style="font-size:0.8rem; font-weight:bold; color:#64748b; margin-bottom:10px; display:flex; align-items:center; gap:5px;">
				    <i class="fas fa-map-marker-alt"></i> Endereço de Faturamento
				</div>

				<div style="display:grid; grid-template-columns: 1fr 3fr 1fr; gap:10px; margin-bottom:10px;">
				    <div>
					<label style="font-size:0.75rem; font-weight:bold;">CEP <span style="color:red">*</span></label>
					<input type="text" id="temp_cep_${index}" onblur="buscarCep(this.value, '${index}')" class="form-control" style="width:100%; border:1px solid #cbd5e1; padding:5px; border-radius:4px;" placeholder="00000-000">
				    </div>
				    <div>
					<label style="font-size:0.75rem; font-weight:bold;">Rua <span style="color:red">*</span></label>
					<input type="text" id="temp_rua_${index}" class="form-control" style="width:100%; border:1px solid #cbd5e1; padding:5px; border-radius:4px;">
				    </div>
				    <div>
					<label style="font-size:0.75rem; font-weight:bold;">Número <span style="color:red">*</span></label>
					<input type="text" id="temp_num_${index}" class="form-control" style="width:100%; border:1px solid #cbd5e1; padding:5px; border-radius:4px;">
				    </div>
				</div>

				<div style="display:grid; grid-template-columns: 2fr 2fr 1fr 2fr; gap:10px;">
				    <div>
					<label style="font-size:0.75rem; font-weight:bold;">Bairro</label>
					<input type="text" id="temp_bairro_${index}" class="form-control" style="width:100%; border:1px solid #cbd5e1; padding:5px; border-radius:4px;">
				    </div>
				    <div>
					<label style="font-size:0.75rem; font-weight:bold;">Cidade <span style="color:red">*</span></label>
					<input type="text" id="temp_cidade_${index}" class="form-control" style="width:100%; border:1px solid #cbd5e1; padding:5px; border-radius:4px;">
				    </div>
				    <div>
					<label style="font-size:0.75rem; font-weight:bold;">UF</label>
					<input type="text" id="temp_uf_${index}" class="form-control" style="width:100%; border:1px solid #cbd5e1; padding:5px; border-radius:4px;">
				    </div>
				    <div>
					<label style="font-size:0.75rem; font-weight:bold;">Complemento</label>
					<input type="text" id="temp_comp_${index}" class="form-control" style="width:100%; border:1px solid #cbd5e1; padding:5px; border-radius:4px;">
				    </div>
				</div>
			    </div>

			    <div style="margin-top:15px; background:#f0fdf4; padding:10px; border-radius:5px; border:1px solid #bbf7d0;">
				<label style="cursor:pointer; display:flex; align-items:center; gap:8px; font-weight:bold; color:#166534;">
				    <input type="checkbox" id="chk_salvar_${index}" checked style="width:18px; height:18px;">
				    Salvar este pagante no cadastro do cliente para usos futuros?
				</label>
			    </div>

			    <div style="margin-top:20px; text-align:right; border-top:1px solid #e2e8f0; padding-top:15px;">
				<button type="button" class="btn" onclick="alternarModoPagante('${index}', 'grid')" style="background:#ef4444; color:white; margin-right:10px; padding: 8px 15px; border:none; border-radius:4px; cursor:pointer;">
				    Cancelar
				</button>
				<button type="button" class="btn" onclick="adicionarPaganteTemporario('${index}')" style="background:var(--success); color:white; padding: 8px 15px; border:none; border-radius:4px; cursor:pointer;">
				    <i class="fas fa-check"></i> Adicionar à Lista
				</button>
			    </div>

				</div>
			    </div>

			<div style="margin-top:25px;">

			<div id="step1_btns_${index}" style="text-align:right;">
			    <button type="button" onclick="abrirConfirmacaoFinal('${index}')" class="btn consulta_block" style="width:auto;">
				CONTINUAR <i class="fas fa-arrow-right"></i>
			    </button>
			</div>

			<div id="step2_confirm_${index}" class="step2-confirmation-box">

			    <h4 class="step2-title">Confirmação Final</h4>

			    <div class="step2-grid">

				<div class="inputGroup">
				    <label style="font-weight:bold; color:#333; margin-bottom:5px; display:block;">Métodos de Pagamento</label>
				    <div class="payment-toggle-group" style="gap:5px;">

					<input type="hidden" name="boleto" id="input_boleto_${index}" value="true">
					<input type="hidden" name="pix"    id="input_pix_${index}"    value="true">

					<button type="button" class="pm-btn active" id="btn_boleto_${index}" 
						onclick="toggleIndependentMethod('${index}', 'boleto')" style="border-right:1px solid #cbd5e1;">
					    <i class="fas fa-barcode"></i> Boleto
					</button>

					<button type="button" class="pm-btn active" id="btn_pix_${index}" 
						onclick="toggleIndependentMethod('${index}', 'pix')">
					    <i class="brands fa-pix"></i> Pix
					</button>

				    </div>
				    <small style="color:#64748b; font-size:0.7em;">Clique para ativar/desativar</small>
				</div>

				<div class="inputGroup">
				    <label style="font-weight:bold; color:#333;">Vencimento</label>
				    <input type="date" name="vencimento" id="vencimento_${index}" class="form-control" value="${dataVencimentoCalculada}" required style="width:100%;">
				    <small style="color:#64748b; font-size:1em;">
					Prazo Cliente: <b>${diasParaSomar} dias</b> (Hoje + ${diasParaSomar})
				    </small>
				</div>

				<div class="inputGroup">
				    <label style="font-weight:bold; color:#333;">E-mails (Cópia)</label>
				    <input type="text" name="final_emails_copia" id="final_emails_copia_${index}" class="form-control" placeholder="Separe por vírgulas..." style="width:100%;" readonly>
				    <small style="color:#64748b; font-size:0.75rem;">Emails selecionados nos cards aparecerão aqui.</small>
				</div>

			    </div>

			    <div class="step2-actions">
				<button type="button" class="btn-voltar" onclick="fecharConfirmacaoFinal('${index}')">
				    Voltar
				</button>

				<button type="btn" class="btn consulta_block" style="width:auto; background:var(--success); margin:0;">
				    <i class="fas fa-check-double"></i> EMITIR AGORA
				</button>
			    </div>

			</div>

		    </div>

		</form>
	    </div>
	    `;
		});

		container.innerHTML = htmlFinal;

		Object.keys(grupos).forEach((cliente, index) => {
			atualizarIdsCliente(index);

			// 1. Pegamos a primeira OS da lista deste cliente para usar de base
			const osBase = grupos[cliente][0];

			// 2. Montamos o objeto de endereço com os dados que JÁ TEMOS na tela
			const enderecoCompleto = {
				rua: osBase.Endereco, // Nota: Verifique se no JSON vem 'Endereco' ou 'rua'. No seu PHP get_dados_fatura parece vir 'Endereco'
				num: osBase.numero,
				bairro: osBase.bairro,
				cidade: osBase.cidade,
				uf: osBase.uf || 'SP',
				cep: osBase.cep,
				comp: '' // OS geralmente não tem complemento, enviamos vazio
			};

			// 3. Passamos o objeto completo para a função
			carregarPagantesUI(osBase.codigo_cliente, enderecoCompleto, index);
		});
	};

	/* --- LÓGICA DE DADOS --- */

	function carregarPagantesUI(codCliente, dadosEndereco, index) {
		const container = document.getElementById(`grid_cards_${index}`);

		// Se por acaso vier nulo, garante um vazio para não travar
		const end = dadosEndereco || {
			rua: '',
			num: '',
			bairro: '',
			cidade: '',
			uf: '',
			cep: '',
			comp: ''
		};

		$.ajax({
			url: '../../controllers/get_pagantes.php',
			type: 'GET',
			data: {
				cod_cliente: codCliente,
				cep_pedido: end.cep
			},
			dataType: 'json',
			success: function(response) {
				const listaBanco = response.data || [];

				// Dados do Cliente Principal (do cadastro)
				const cliPrincipal = response.cliente_principal || {};
				const nomePrincipal = cliPrincipal.nome_cliente || 'O Próprio Cliente';
				const docPrincipal = cliPrincipal.CPF || cliPrincipal.CNPJ || 'Cadastro Principal';
				const emailPrincipal = cliPrincipal.email || '';

				let html = "";

				// A. CLIENTE PADRÃO (CARD 0)
				// AQUI ESTÁ A CORREÇÃO: Usamos o 'end' (dados da OS) para preencher o card 0
				// Assim, quando você selecionar ele, o JS vai ter os dados de endereço para enviar
				html += criarCardHtml('0', nomePrincipal, docPrincipal, emailPrincipal, index, 'DB', end);

				// B. Lista do Banco (Pagantes Cadastrados)
				listaBanco.forEach(p => {
					// Mapeia o endereço salvo no banco
					const endBanco = {
						rua: p.rua,
						num: p.numero,
						bairro: p.bairro,
						cidade: p.cidade,
						uf: p.estado,
						cep: p.cep,
						comp: p.complemento
					};
					let doc = p.documento_identidade || '';
					html += criarCardHtml(p.id, p.nome_pagante, doc, p.email_cobranca, index, 'DB', endBanco);
				});

				// C. Lista Temporária (Novos adicionados na hora)
				if (window.pagantesTemporarios[index]) {
					window.pagantesTemporarios[index].forEach((p, idxTemp) => {
						html += criarCardHtml(`temp_${idxTemp}`, p.nome, p.doc, p.email, index, 'TEMP', p);
					});
				}

				// D. Botão Adicionar
				html += `
		<div class="btn-new-payer-card" onclick="alternarModoPagante('${index}', 'form')">
		    <i class="fas fa-plus-circle" style="font-size: 1.8rem; margin-bottom: 8px;"></i>
		    <span style="font-weight:600; font-size:0.9rem;">Novo Pagante / Email</span>
		</div>
		`;

				container.innerHTML = html;

				// Define o Card 0 como padrão se nenhum estiver selecionado
				if (!document.querySelector(`#grid_cards_${index} .sacado-ativo`)) {
					definirSacado(index, '0', 'DB');
				}
			}
		});
	}

	window.adicionarPaganteTemporario = function(index) {
		// Coleta os dados dos inputs
		const nome = document.getElementById(`temp_nome_${index}`).value;
		const doc = document.getElementById(`temp_doc_${index}`).value;
		const email = document.getElementById(`temp_email_${index}`).value;

		const cep = document.getElementById(`temp_cep_${index}`).value;
		const rua = document.getElementById(`temp_rua_${index}`).value;
		const num = document.getElementById(`temp_num_${index}`).value;
		const bairro = document.getElementById(`temp_bairro_${index}`).value;
		const cidade = document.getElementById(`temp_cidade_${index}`).value;
		const uf = document.getElementById(`temp_uf_${index}`).value;
		const comp = document.getElementById(`temp_comp_${index}`).value;

		// Checkbox pode não existir se o usuário não abriu o modal, mas aqui supomos que abriu
		const chkSalvar = document.getElementById(`chk_salvar_${index}`);
		const salvar = chkSalvar ? chkSalvar.checked : false;

		// Validação Obrigatória
		if (!nome || !doc || !rua || !num || !cidade) {
			alert("Por favor, preencha Nome, Documento e o Endereço completo.");
			return;
		}

		// Adiciona ao array global (UM ÚNICO PUSH COM TUDO)
		if (!window.pagantesTemporarios[index]) {
			window.pagantesTemporarios[index] = [];
		}

		window.pagantesTemporarios[index].push({
			nome: nome,
			doc: doc,
			email: email,
			salvar: salvar,
			cep: cep,
			rua: rua,
			num: num,
			bairro: bairro,
			cidade: cidade,
			uf: uf,
			comp: comp
		});

		// Limpa campos visualmente para o próximo
		document.getElementById(`temp_nome_${index}`).value = "";
		document.getElementById(`temp_doc_${index}`).value = "";
		document.getElementById(`temp_email_${index}`).value = "";
		document.getElementById(`temp_cep_${index}`).value = "";
		document.getElementById(`temp_rua_${index}`).value = "";
		document.getElementById(`temp_num_${index}`).value = "";
		document.getElementById(`temp_bairro_${index}`).value = "";
		document.getElementById(`temp_cidade_${index}`).value = "";
		document.getElementById(`temp_uf_${index}`).value = "";
		document.getElementById(`temp_comp_${index}`).value = "";

		// 5. Fecha o modal e recarrega a lista de cards
		alternarModoPagante(index, 'grid');
		const codCliente = document.querySelector(`#card_cli_${index} input[name='cod_cliente']`).value;

		// Passamos '00000000' como CEP padrão se não tiver um específico, para evitar erro na busca
		carregarPagantesUI(codCliente, '00000000', index);
	};

	// Cria o Card Visual (Sem coroa, apenas texto profissional)
	function criarCardHtml(id, nome, doc, email, index, tipo, dadosTemp = null) {
		const nomeSafe = (nome || '').replace(/'/g, "\\'");
		const emailSafe = (email || '');

		// Garante que dadosTemp exista para evitar erro
		const d = dadosTemp || {};

		// Prioridade: Dados Temp (Novo) > Dados Banco (DB) > Vazio
		const rua = d.rua || '';
		const num = d.num || d.numero || 'S/N';
		const bairro = d.bairro || '';
		const cidade = d.cidade || '';
		const uf = d.uf || d.estado || 'SP';
		const cep = d.cep || '';
		const comp = d.comp || d.complemento || ''; // Importante: Complemento estava faltando

		const salvarAttr = (d.salvar) ? '1' : '0';

		// Badge Visual
		let badges = '';
		if (tipo === 'TEMP') badges += '<span style="font-size:0.6rem; background:#e0f2fe; color:#0369a1; padding:2px 4px; border-radius:4px; margin-left:5px;">NOVO</span>';

		const iconEnd = (rua && cidade) ? `<div style="font-size:0.75rem; color:#475569; margin-top:3px;">📍 ${rua}, ${num} - ${cidade}/${uf}</div>` : '';

		// Guardamos TUDO no dataset do elemento
		return `
	    <div class="pg-card" id="card_${index}_${id}"
		onclick="selecionarPaganteCard(this, '${index}')"
		data-tipo="${tipo}" 
		data-id="${id}"
		data-nome="${nomeSafe}" 
		data-doc="${doc}" 
		data-email="${emailSafe}"
		data-salvar="${salvarAttr}"

		data-rua="${rua}" 
		data-num="${num}" 
		data-bairro="${bairro}"
		data-cidade="${cidade}" 
		data-uf="${uf}" 
		data-cep="${cep}"
		data-comp="${comp}">

		<div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
		    <span class="badge-role badge-sacado" style="display:none;">SACADO</span>
		    <span class="badge-role badge-copia" style="display:none; background:#64748b;">CÓPIA</span>
		</div>

		<div style="padding:10px; cursor:default;">
		    <div class="pg-name" style="font-weight:bold; color:#1e293b;">${nome} ${badges}</div>
		    <div class="pg-info" style="font-size:0.8rem; color:#64748b;">${doc}</div>
		    ${iconEnd}
		    <div class="pg-info" style="font-size:0.8rem; color:#64748b; margin-top:2px;">${emailSafe ? '✉ '+emailSafe : ''}</div>
		</div>

		<div class="card-actions" style="display:grid; grid-template-columns: 1fr 1fr; gap:5px; padding:5px; border-top:1px solid #f1f5f9;">
		    <button type="button" class="btn-card-action" onclick="definirSacado('${index}', '${id}'); event.stopPropagation();" style="background:var(--primary-blue); color:white; border:none; border-radius:4px; font-size:0.75rem; padding:5px;">
			Definir Sacado
		    </button>
		    <button type="button" class="btn-card-action btn-copia" onclick="toggleCopia('${index}', '${id}'); event.stopPropagation();" style="background:#e2e8f0; color:#475569; border:none; border-radius:4px; font-size:0.75rem; padding:5px;">
			+ Cópia
		    </button>
		</div>
	    </div>
	`;
	}

	// A. Define o PAGADOR oficial (Exclusivo)
	window.definirSacado = function(index, id) {
		const container = document.getElementById(`container_pagantes_${index}`);

		// Remove status de sacado de todos
		container.querySelectorAll('.pg-card').forEach(c => {
			c.classList.remove('sacado-ativo');
			c.style.borderColor = '#e2e8f0';
			c.querySelector('.badge-sacado').style.display = 'none';
		});

		// Ativa o selecionado
		const card = document.getElementById(`card_${index}_${id}`);
		if (card) {
			card.classList.add('sacado-ativo');
			card.style.borderColor = 'var(--success)'; // Verde
			card.querySelector('.badge-sacado').style.display = 'inline-block';

			//  LÓGICA DE ENDEREÇO: Se o card tem endereço, sobrescreve o input hidden.
			// Se não tem (ex: DB incompleto), mantém o da OS (que já está no input hidden).
			const ruaCard = card.getAttribute('data-rua');
			if (ruaCard && ruaCard !== 'undefined' && ruaCard !== '') {
				document.getElementById(`final_novo_rua_${index}`).value = ruaCard;
				document.getElementById(`final_novo_comp_${index}`).value = card.getAttribute('data-comp') || '';
				document.getElementById(`final_novo_num_${index}`).value = card.getAttribute('data-num');
				document.getElementById(`final_novo_bairro_${index}`).value = card.getAttribute('data-bairro');
				document.getElementById(`final_novo_cidade_${index}`).value = card.getAttribute('data-cidade');
				document.getElementById(`final_novo_uf_${index}`).value = card.getAttribute('data-uf');
				document.getElementById(`final_novo_cep_${index}`).value = card.getAttribute('data-cep');
			}
		}
	};

	window.atualizarInputEmailsEmTempoReal = function(index) {
		//  Pega o container do cliente específico
		const container = document.getElementById(`grid_cards_${index}`);
		if (!container) return;

		//  Busca todos os cards que estão visualmente marcados (.copia-ativa)
		const cardsAtivos = container.querySelectorAll('.pg-card.copia-ativa');

		let listaEmails = [];

		// Extrai o e-mail de cada um
		cardsAtivos.forEach(card => {
			const email = card.getAttribute('data-email');
			if (email && email.includes('@')) {
				listaEmails.push(email);
			}
		});

		// Joga no Input (separado por vírgula)
		const input = document.getElementById(`final_emails_copia_${index}`);
		if (input) {
			input.value = listaEmails.join(', ');
		}
	};

	// Define quem recebe CÓPIA do e-mail (Múltiplo)
	window.toggleCopia = function(index, id) {
		const card = document.getElementById(`card_${index}_${id}`);
		if (!card) return;

		// Lógica visual baseada na classe .copia-ativa
		if (card.classList.contains('copia-ativa')) {
			// DESMARCAR
			card.classList.remove('copia-ativa');
			card.querySelector('.badge-copia').style.display = 'none';

			const btn = card.querySelector('.btn-copia');
			btn.style.background = '#e2e8f0';
			btn.style.color = '#475569';
			btn.innerHTML = '+ Cópia';
		} else {
			// MARCAR
			card.classList.add('copia-ativa');
			card.querySelector('.badge-copia').style.display = 'inline-block';

			const btn = card.querySelector('.btn-copia');
			btn.style.background = '#64748b'; // A cor cinza/azulada que combinamos
			btn.style.color = 'white';
			btn.innerHTML = '✔ Cópia';
		}
		atualizarInputEmailsEmTempoReal(index);
	};

	// Adiciona ao array local (Incluindo a flag 'salvar')

	/* --- AÇÕES DO USUÁRIO --- */

	function alternarModoPagante(index, modo) {
		document.getElementById(`container_pagantes_${index}`).style.display = (modo === 'grid' ? 'block' : 'none');
		document.getElementById(`form_novo_pagante_${index}`).style.display = (modo === 'form' ? 'block' : 'none');
	}

	function definingSacado(index, id) {
		definirSacado(index, id);
	} // Alias

	window.definirSacado = function(index, id) {
		// Remove classe de todos
		const cards = document.querySelectorAll(`#grid_cards_${index} .pg-card`);
		cards.forEach(c => c.classList.remove('sacado-ativo'));

		// Adiciona ao selecionado
		const alvo = document.getElementById(`card_${index}_${id}`);
		if (alvo) {
			alvo.classList.add('sacado-ativo');
			// Regra: Sacado sempre recebe email também
			alvo.classList.add('selected');
		}
	};

	/* --- PREPARAÇÃO DO ENVIO --- */

	window.enviarProcessamentoOtimizado = function(event, form, cardId, index) {
		event.preventDefault();

		// Localiza o card visualmente marcado como SACADO
		const sacadoCard = form.querySelector('.pg-card.sacado-ativo');

		if (!sacadoCard) {
			alert("ERRO: Nenhum PAGADOR (Sacado) definido. Clique no botão azul 'Definir Sacado' no card desejado.");
			return;
		}

		// Monta o Objeto com os dados REAIS do card selecionado
		// Nota: O HTML do card já possui todos esses 'data-' atributos preenchidos corretamente
		const dadosSacado = {
			tipo: sacadoCard.getAttribute('data-tipo'), // 'DB' ou 'TEMP'
			id: sacadoCard.getAttribute('data-id'),
			nome: sacadoCard.getAttribute('data-nome'),
			doc: sacadoCard.getAttribute('data-doc'),
			email: sacadoCard.getAttribute('data-email'),
			salvar: sacadoCard.getAttribute('data-salvar') === '1', // Converte string "1" para boolean true
			endereco: {
				rua: sacadoCard.getAttribute('data-rua'),
				numero: sacadoCard.getAttribute('data-num'),
				bairro: sacadoCard.getAttribute('data-bairro'),
				cidade: sacadoCard.getAttribute('data-cidade'),
				uf: sacadoCard.getAttribute('data-uf'),
				cep: sacadoCard.getAttribute('data-cep'),
				comp: sacadoCard.getAttribute('data-comp')
			}
		};

		// Validação de Segurança para Novos Pagantes
		if (dadosSacado.tipo === 'TEMP') {
			if (!dadosSacado.endereco.rua || !dadosSacado.endereco.cep) {
				alert("O pagante novo selecionado está com endereço incompleto. Por favor, edite ou recadastre.");
				return;
			}
		}

		// Serializa para JSON e joga no Input Hidden Único
		// (Este input foi o que você adicionou no HTML renderizarFaturasPorCliente)
		const inputPayload = document.getElementById(`sacado_payload_json_${index}`);
		if (inputPayload) {
			inputPayload.value = JSON.stringify(dadosSacado);
		} else {
			alert("Erro Crítico: Campo de payload JSON não encontrado.");
			return;
		}

		// LÓGICA DE EMAILS 
		let emailsCopia = [];
		const inputTextoEmails = document.getElementById(`final_emails_copia_${index}`);

		// Coleta do input manual
		if (inputTextoEmails && inputTextoEmails.value.trim() !== "") {
			const manuais = inputTextoEmails.value.split(',');
			manuais.forEach(e => {
				if (e.trim()) emailsCopia.push(e.trim());
			});
		}

		// Coleta dos cards marcados como cópia
		const cardsCopia = form.querySelectorAll('.pg-card.copia-ativa');
		cardsCopia.forEach(card => {
			const em = card.getAttribute('data-email');
			if (em && em.includes('@')) emailsCopia.push(em);
		});

		document.getElementById(`final_emails_copia_${index}`).value = [...new Set(emailsCopia)].join(',');

		// ENVIO AJAX
		const formData = new FormData(form);

		// Checkbox de Debug
		const chkDebug = document.getElementById('chk_modo_debug');
		if (chkDebug && chkDebug.checked) formData.append('modo_debug', 'true');

		// Feedback Visual
		const btn = document.getElementById(cardId) ? document.getElementById(cardId).querySelector("button[type='submit']") : null; // Tenta achar o botão submit dentro do form ou usa o cardId genérico
		const submitBtn = form.querySelector("button[type='submit']");
		const originalText = submitBtn ? submitBtn.innerHTML : '';

		if (submitBtn) {
			submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processando...';
			submitBtn.disabled = true;
		}

		fetch('../../payments/processar_emissao.php', {
				method: 'POST',
				body: formData
			})
			.then(res => res.text())
			.then(text => {
				try {
					const json = JSON.parse(text);
					if (json.status === 'success') {
						window.open(json.link, '_blank');
						// Marca o card como concluído visualmente
						const cardDiv = document.getElementById(cardId);
						if (cardDiv) {
							cardDiv.innerHTML = `<div style="padding:40px; text-align:center; color:green;">
			    <i class="fas fa-check-circle" style="font-size:3rem;"></i><br>
			    <h4>Fatura Emitida!</h4>
			    <a href="${json.link}" target="_blank" class="btn" style="background:green; color:white;">Abrir Boleto</a>
			</div>`;
							cardDiv.classList.add('fatura-concluida');
						}
					} else if (json.status === 'debug') {
						exibirModalDebug(json.html_content);
						if (submitBtn) {
							submitBtn.innerHTML = originalText;
							submitBtn.disabled = false;
						}
					} else {
						alert("Erro: " + json.msg);
						if (submitBtn) {
							submitBtn.innerHTML = originalText;
							submitBtn.disabled = false;
						}
					}
				} catch (e) {
					exibirModalDebug(text);
					if (submitBtn) {
						submitBtn.innerHTML = originalText;
						submitBtn.disabled = false;
					}
				}
			})
			.catch(err => {
				console.error(err);
				alert("Erro de comunicação.");
				if (submitBtn) {
					submitBtn.innerHTML = originalText;
					submitBtn.disabled = false;
				}
			});
	};

	function exibirModalDebug(htmlContent) {
		const div = document.createElement('div');
		div.style.position = 'fixed';
		div.style.top = '10%';
		div.style.left = '10%';
		div.style.width = '80%';
		div.style.height = '80%';
		div.style.background = 'white';
		div.style.zIndex = '9999';
		div.style.border = '2px solid #000';
		div.style.boxShadow = '0 0 50px rgba(0,0,0,0.5)';
		div.style.overflow = 'auto';
		div.style.padding = '20px';

		div.innerHTML = htmlContent + '<button onclick="this.parentElement.remove()" style="position:absolute; top:10px; right:10px; background:red; color:white; border:none; padding:10px;">FECHAR</button>';

		document.body.appendChild(div);
	}

	window.toggleDestinatario = function(index, id, forceState = null) {
		const select = document.getElementById(`select_destinatarios_${index}`);
		const card = document.getElementById(`card_${index}_${id}`);

		// Procura a option já existente
		// Nota: value="${id}" pode ser vazio "" para cliente padrão
		let option = select.querySelector(`option[value="${id}"]`);

		let deveSelecionar = forceState !== null ? forceState : !option;

		if (deveSelecionar) {
			// Adiciona ao array de envio
			if (!option) {
				let opt = document.createElement('option');
				opt.value = id;
				opt.selected = true;
				select.appendChild(opt);
			}
			if (card) card.classList.add('selected');
		} else {
			// Remove do array de envio
			if (option) option.remove();
			if (card) card.classList.remove('selected');

			// Se tentar desmarcar o Sacado, avisa ou impede (Opcional, aqui permitimos desmarcar visualmente mas o backend garante o envio)
		}
	};

	// Lógica 3: Novo Pagante como Sacado
	window.toggleNovoSacado = function(index, checkbox) {
		if (checkbox.checked) {
			// Se marcou o Novo como Sacado, limpa o sacado visual dos cards
			document.getElementById(`input_sacado_id_${index}`).value = "NOVO"; // Flag especial
			const container = document.getElementById(`grid_cards_${index}`);
			container.querySelectorAll('.pg-card').forEach(c => c.classList.remove('sacado-ativo'));
		}
	};

	// Lógica de seleção visual
	window.selecionarPaganteCard = function(card, id, inputId, index) {
		// Reseta visual
		const grid = document.getElementById(`grid_cards_${index}`);
		grid.querySelectorAll('.pg-card').forEach(c => c.classList.remove('selected'));

		// Marca o clicado
		card.classList.add('selected');

		// Define o ID no input hidden
		document.getElementById(inputId).value = id;

		// Limpa os campos de "novo pagante" para evitar confusão no backend
		const formContainer = document.getElementById(`form_novo_pagante_${index}`);
		formContainer.querySelectorAll('input[type="text"], input[type="email"]').forEach(i => i.value = '');
	};

	// Alternar entre Grid e Formulário
	window.alternarModoPagante = function(index, modo) {
		const gridDiv = document.getElementById(`container_pagantes_${index}`);
		const formDiv = document.getElementById(`form_novo_pagante_${index}`);
		const inputHidden = document.getElementById(`final_sacado_id_${index}`);

		if (modo === 'form') {
			gridDiv.style.display = 'none';
			formDiv.style.display = 'block';
			// Limpa o ID selecionado anteriormente (pois agora vamos usar o form)
			inputHidden.value = '';
		} else {
			gridDiv.style.display = 'block';
			formDiv.style.display = 'none';
		}
	};

	window.fecharConferenciaFinal = function() {
		document.querySelector("div[name='ConfirmarFaturaDetalhada']").style.display = 'none';
		document.querySelector("div[name='FaturarCli']").style.display = 'flex';
	};

	function formatarData(dataEn) {
		if (!dataEn) return "-";
		let partes = dataEn.split('-');
		if (partes.length === 3) return `${partes[2]}/${partes[1]}/${partes[0]}`;
		return dataEn;
	}

	window.enviarProcessamento = function(event, form, cardId, nomeCliente) {
		event.preventDefault();

		// Feedback visual no botão
		const btn = form.querySelector("button[type='submit']");
		const textoOriginal = btn.innerHTML;
		btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Emitindo...';
		btn.disabled = true;

		// Pega os dados
		const formData = $(form).serialize();

		$.ajax({
			url: '../../payments/processar_emissao.php',
			type: 'POST',
			data: formData,
			success: function(responseHTML) {
				// SUCESSO!
				// Em vez de dar console.log, vamos colocar o HTML dentro do card
				const card = document.getElementById(cardId);

				if (card) {
					// Substitui o formulário inteiro pelo HTML vindo do PHP
					card.innerHTML = responseHTML;

					// Marca este card como "processado" para não atrapalhar a contagem
					card.classList.add('fatura-concluida');
					card.classList.remove('quadro-pedidos'); // Remove a classe original para sair da contagem de pendentes
				}

				// Verifica quantos cards AINDA FALTAM (excluindo os concluídos)
				const pendentes = document.querySelectorAll('.quadro-pedidos:not(.fatura-concluida)').length;

				if (pendentes === 0) {
					// Se não sobrou ninguém, aí sim damos o aviso final
					setTimeout(() => {
						// Cria um botão ou aviso para recarregar
						const container = document.getElementById("container_faturas_clientes");
						container.innerHTML += `
				<div style="text-align:center; margin-top:30px;">
				    <h3 style="color:#22c55e;">Todas as faturas selecionadas foram processadas!</h3>
				    <button onclick="location.reload()" class="btn new_btn" style="background:#1e293b; color:white; padding:10px 30px; margin-top:15px;">
					<i class="fas fa-sync-alt"></i> Atualizar Tela
				    </button>
				</div>
		     `;
						// Não recarregamos automaticamente para dar tempo do usuário baixar os boletos
					}, 1000);
				}
			},
			error: function(xhr) {
				// ERRO (ex: já faturado)
				// Mostra o erro DENTRO do card, em vez de alert
				const divErro = document.createElement('div');
				divErro.innerHTML = xhr.responseText || "Erro desconhecido";

				// Insere o erro antes do botão
				const areaBotao = form.querySelector("button[type='submit']").parentElement;
				areaBotao.insertAdjacentElement('beforebegin', divErro);

				// Reseta o botão
				btn.innerHTML = textoOriginal;
				btn.disabled = false;
			}
		});
	};

	// Função que calcula o total somando os checkboxes marcados e BLOQUEIA envio vazio
	window.atualizarIdsCliente = function(index) {
		// Pega apenas os checkboxes marcados deste cliente específico
		const checkboxes = document.querySelectorAll(`.chk_pedido_${index}:checked`);

		// Localiza o botão de submit dentro deste card específico para manipulá-lo
		const card = document.getElementById(`card_cli_${index}`);
		const btnSubmit = card ? card.querySelector("button[type='submit']") : null;

		let ids = [];
		let totalSoma = 0;

		checkboxes.forEach(cb => {
			ids.push(cb.value); // Guarda o ID do pedido

			// Soma o valor (trata vírgula e ponto)
			let valString = cb.getAttribute('data-valor');
			if (valString) {
				// Remove R$, espaços e troca vírgula por ponto
				let valFloat = parseFloat(valString.toString().replace('R$', '').trim().replace('.', '').replace(',', '.'));
				if (!isNaN(valFloat)) {
					totalSoma += valFloat;
				}
			}
		});

		// 1. Atualiza o Input Hidden com os IDs
		const inputIds = document.getElementById(`input_ids_${index}`);
		if (inputIds) inputIds.value = ids.join(',');

		// 2. Atualiza o Input Hidden do Valor Total
		const inputTotal = document.getElementById(`input_total_${index}`);
		if (inputTotal) inputTotal.value = totalSoma.toFixed(2);

		// 3. Atualiza o Display Visual (Texto verde bonito)
		const displayTotal = document.getElementById(`total_display_${index}`);
		if (displayTotal) {
			displayTotal.innerText = totalSoma.toLocaleString('pt-BR', {
				style: 'currency',
				currency: 'BRL'
			});

			// UX: Se total for 0, deixa cinza/apagado
			if (totalSoma === 0) {
				displayTotal.style.color = '#94a3b8'; // Cinza
				displayTotal.style.textDecoration = 'line-through';
			} else {
				displayTotal.style.color = 'var(--success)'; // Verde original
				displayTotal.style.textDecoration = 'none';
			}
		}

		// 4. TRAVA DE SEGURANÇA (NOVA LÓGICA)
		if (btnSubmit) {
			// Se não salvamos o texto original ainda, salva agora
			if (!btnSubmit.getAttribute('data-original-text')) {
				btnSubmit.setAttribute('data-original-text', btnSubmit.innerHTML);
			}

			if (ids.length === 0) {
				// Bloqueia
				btnSubmit.disabled = true;
				btnSubmit.style.opacity = '0.5';
				btnSubmit.style.cursor = 'not-allowed';
				btnSubmit.innerHTML = '<i class="fas fa-ban"></i> Selecione um pedido';
			} else {
				// Libera
				btnSubmit.disabled = false;
				btnSubmit.style.opacity = '1';
				btnSubmit.style.cursor = 'pointer';

				// Restaura o texto original (pois pode ser "EMITIR FATURA" ou outro ícone)
				const textoOriginal = btnSubmit.getAttribute('data-original-text');
				if (textoOriginal) btnSubmit.innerHTML = textoOriginal;
			}
		}
	};

	// Função auxiliar para formatar data (YYYY-MM-DD -> DD/MM/YYYY)
	window.formatarData = function(dataSQL) {
		if (!dataSQL) return '-';
		const partes = dataSQL.split('-');
		if (partes.length === 3) {
			return `${partes[2]}/${partes[1]}/${partes[0]}`;
		}
		return dataSQL;
	};

	/* * Função para buscar CEP automaticamente (ViaCEP)
	 * Deve ser chamada no onblur do campo CEP: onblur="buscarCep(this.value, '${index}')"
	 */
	window.buscarCep = function(valor, index) {
		// 1. Limpa o CEP (deixa só números)
		var cep = valor.replace(/\D/g, '');

		// 2. Valida se tem 8 dígitos
		if (cep != "" && /^[0-9]{8}$/.test(cep)) {

			// Feedback visual (opcional)
			document.getElementById(`temp_rua_${index}`).value = "...";
			document.getElementById(`temp_bairro_${index}`).value = "...";
			document.getElementById(`temp_cidade_${index}`).value = "...";

			// 3. Consulta a API
			fetch(`https://viacep.com.br/ws/${cep}/json/`)
				.then(response => response.json())
				.then(data => {
					if (!data.erro) {
						// 4. Preenche os campos com o ID correspondente ao index do card
						document.getElementById(`temp_rua_${index}`).value = data.logradouro;
						document.getElementById(`temp_bairro_${index}`).value = data.bairro;
						document.getElementById(`temp_cidade_${index}`).value = data.localidade;
						document.getElementById(`temp_uf_${index}`).value = data.uf;

						// Foca no número para o usuário digitar
						document.getElementById(`temp_num_${index}`).focus();
					} else {
						alert("CEP não encontrado.");
						limparCamposEndereco(index);
					}
				})
				.catch(error => {
					console.error("Erro ao buscar CEP:", error);
					alert("Erro ao buscar CEP (Falha na conexão).");
					limparCamposEndereco(index);
				});
		} else {
			// CEP inválido
			limparCamposEndereco(index);
		}
	};

	function limparCamposEndereco(index) {
		document.getElementById(`temp_rua_${index}`).value = "";
		document.getElementById(`temp_bairro_${index}`).value = "";
		document.getElementById(`temp_cidade_${index}`).value = "";
		document.getElementById(`temp_uf_${index}`).value = "";
	}

	window.toggleIndependentMethod = function(index, tipo) {
		const btn = document.getElementById(`btn_${tipo}_${index}`);
		const input = document.getElementById(`input_${tipo}_${index}`);

		// Verifica estado atual pela classe active
		const isAtivo = btn.classList.contains('active');

		if (isAtivo) {
			// Desativar
			btn.classList.remove('active');
			btn.style.opacity = '0.6'; // Feedback visual extra
			input.value = "false";
		} else {
			// Ativar
			btn.classList.add('active');
			btn.style.opacity = '1';
			input.value = "true";
		}

	};
</script>