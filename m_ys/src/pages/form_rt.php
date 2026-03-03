<!DOCTYPE html>


<div id="div_menu">
    <?php
    // error_reporting(E_ALL);
    // ini_set('display_errors', 1);

    // style="display:none"
    include_once __DIR__ . ('/../../BD/conexao.php');
    include_once __DIR__ . ('/../Elements/menu.php');


    require_once __DIR__ . '/../../security/acesso.php';
    if (!temAcesso('BasePedidos')) {
        erro_acesso('Acesso Negado', 'Você não tem acesso permitido à essa página! Deslogado por motivos de segurança.');
    }


    ?>
</div>

<?php
include_once __DIR__ . ('/../../chamadas_sql/chamadas_sql.php');
include_once __DIR__ . '/../../chamadas_sql/chamadas_os.php';

echo "<script> console.log('form_rt'); </script>";


?>
<html lang="pt-br">



<head>

    <!-- <link rel="stylesheet" href="./css/reset.css"> -->




    <!-- <link rel="stylesheet" href="../../css_/indexm.css"> -->
    <!-- <link rel="stylesheet" href="../../css_/servicos_m.css"> -->
    <link rel="stylesheet" href="../../css/datas.css">
    <link rel="stylesheet" href="../../css/form_rt.css">

    <meta charset="UTF-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=0.9">
    <link rel="shortcut icon" href="../../logo/logo.png" type="image/x-icon">
    <script src="../../js/formatar.js"></script>
    <!-- <script src="../../js/form_rt.js"></script> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <title>Mundial Entulhos / Cadastros</title>

</head>






<?php
$user = $_SESSION['usuario'];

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

<body>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const versaoAtual = "2.8"; // 🔄 ALTERE ESTE VALOR PARA FORÇAR NOVA MENSAGEM

            // Obtém a versão salva no navegador
            const versaoSalva = localStorage.getItem("popupVersion");

            // Se a versão mudou ou não existe, exibe o pop-up
            if (versaoSalva !== versaoAtual) {
                showPopup(versaoAtual);
            }
        });

        function showPopup(versao) {
            // Criando o overlay e o pop-up
            let overlay = document.createElement("div");
            overlay.id = "popup-overlay";
            overlay.innerHTML = `
            <div id="popup">
                
                <p><strong>O sistema recebeu atualizações!</strong></p>
                <br>
                <p>Recomendamos pressionar <strong>Ctrl + Shift + F5 (recarregar página sem a cache)</strong> se você estiver no computador, para garantir que todas as atualizações sejam carregadas corretamente.</p>
                <button onclick="closePopup('${versao}')">OK</button>
            </div>
        `;

            document.body.appendChild(overlay);

            // Evento para fechar ao clicar no X
            document.getElementById("close-popup").addEventListener("click", () => closePopup(versao));
        }

        function closePopup(versao) {
            document.getElementById("popup-overlay").remove();
            localStorage.setItem("popupVersion", versao);
        }
    </script>

    <?php
    //  include('../Elements/reload.php');

    ?>
    <script>
        $(document).ready(function() {

            // Quando o campo CEP (dentro de IncluirPedido) perde o foco
            $("div[name='IncluirPedido'] input[name='cep']").blur(function() {

                // 1. Define o contexto (a div pai específica onde você está digitando)
                var $container = $(this).closest("div[name='IncluirPedido']");

                // 2. Mapeia os inputs DENTRO dessa div (usando name em vez de id)
                var $endereco = $container.find("input[name='endereco']");
                var $bairro = $container.find("input[name='bairro']");
                var $municipio = $container.find("input[name='municipio']"); // Confirme se o name é 'cidade' ou 'municipio'
                var $uf = $container.find("input[name='uf']");
                var $ibge = $container.find("input[name='ibge']");

                // Limpa a formatação do CEP
                var cep = $(this).val().replace(/\D/g, '');

                if (cep != "") {

                    // Expressão regular para validar o CEP
                    var validacep = /^[0-9]{8}$/;

                    if (validacep.test(cep)) {

                        // Preenche os campos com "..." enquanto consulta
                        $endereco.val("...");
                        $bairro.val("...");
                        $municipio.val("...");
                        $uf.val("...");
                        $ibge.val("...");

                        // 3. Consulta o ViaCEP usando getJSON (substitui a injeção de script/callback global)
                        $.getJSON("https://viacep.com.br/ws/" + cep + "/json/?callback=?", function(dados) {

                            if (!("erro" in dados)) {
                                // Atualiza os campos encontrados dentro do $container
                                $endereco.val(dados.logradouro);
                                $bairro.val(dados.bairro);
                                $municipio.val(dados.localidade);
                                $uf.val(dados.uf);
                                $ibge.val(dados.ibge);
                            } else {
                                limpa_formulario_cep($container);
                                alert("CEP não encontrado.");
                            }
                        });
                    } else {
                        limpa_formulario_cep($container);
                        alert("Formato de CEP inválido.");
                    }
                } else {
                    limpa_formulario_cep($container);
                }
            });

            // Função auxiliar local para limpar APENAS o formulário atual
            function limpa_formulario_cep($container) {
                $container.find("input[name='endereco']").val("");
                $container.find("input[name='bairro']").val("");
                $container.find("input[name='cidade']").val("");
                $container.find("input[name='uf']").val("");
                $container.find("input[name='ibge']").val("");
            }

        });
    </script>


    <div class="Box-Dashbord">

        <div class="Conteudo-Dashbord">

            <br>    
            <!-- Dashboard Header -->
            <div class="dashboard-header" id="header_dash">
                <div class="header_div">
                    <div class="header-left">
                        <h1 class="page-title">Base Pedidos / Dashboard</h1>
                        <p class="page-subtitle">Visão geral das operações</p>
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
                        <button class="btn-export" onclick="window.location.href='../../excelExport/Exportar_OS.php'">Exportar</button>

                        <!--   -->
                        <button class="btn-add-order" name="NewPedido" type="button" onclick="show_Add_div(this)"> + Gerir Pedido</button>
                        <button class="btn-add-order" name="NewConta" type="button" onclick="show_Add_div(this)"> + Conta Receber</button>
                        <button class="btn-add-order" name="IncluirPedido" type="button" onclick="show_Add_div(this)">+ Incluir Pedido</button>
                        <button class="btn-add-order2" name="FiltroBanco" type="button" onclick="show_Add_div(this)"> <i class="fas fa-filter"></i>&nbsp;&nbsp;Filtro Banco</button>
                        <button type="button" class="btn-add-order3" name="limpar" onclick="busc(this)"> Limpar Filtro</button>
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
                <div class="div_AdicionarNovo2" name="NewPedido">

                    <form action="../../controllers/cadastrar_pedido.php" method="post">
                        <h2>Gestão Pedido Cadastrado</h2>
                        <div class="forms__">
                            <input size="5" minlength="1" maxlength="11" type="hidden" name="id_cliente" id="id_cliente" value="">

                            <input size="10" minlength="1" maxlength="11" type="hidden" type="text" name="status" id="status" value="">

                            <div class="inputGroup">
                                <label for="">Pedido</label>
                                <input class="input" size="10" required minlength="1" maxlength="11" type="search" name="num_pedido" id="num_pedido" value="">
                            </div>
                            <div class="inputGroup">
                                <p class="label_select">Tipo serviço</p>
                                <select id="tipo_se" name="tipo_se" required>
                                    <option value=""></option>
                                    <option value="MUNDIAL">MUNDIAL</option>
                                    <option value="FORMIGA">FORMIGA</option>

                                </select>
                            </div>

                            <div class="inputGroup">
                                <label for="" class="">Codigo Cliente</label>
                                <input size="10" minlength="1" maxlength="11" type="numero" name="codigo_cliente_pedido"
                                    id="codigo_cliente_pedido" value="" required>
                            </div>
                            <div class="inputGroup">
                                <label for="">Nome</label>
                                <input size="25" minlength="2" onkeyup="maiuscula(this)" disabled="disabled" maxlength="45" type="name"

                                    name="nome_cliente_pedido2" value="" placeholder="Nome">

                            </div>
                            <input size="45" minlength="2" onkeyup="maiuscula(this)" maxlength="45" type="hidden" name="nome_cliente_pedido"

                                value="" required>

                            <input size="14" name="cep" id="cep" type="hidden" value='' />

                            <input size="45" minlength="16" maxlength="45" type="hidden" name="endereco" id="endereco" value=''>

                            <input minlength="0" maxlength="6" size="3" type="hidden" name="Numero" id="Numero" value="">

                            <input minlength="0" maxlength="14" type="hidden" name="complemento" id="complemento" value="">

                            <input minlength="0" maxlength="25" type="hidden" name="bairro" id="bairro" value=''>

                            <input minlength="0" maxlength="25" type="hidden" name="municipio" id="municipio" value=''>

                            <input minlength="1" maxlength="2" size="1" type="hidden" name="qc" id="qc" value="1">

                            <input size="15" minlength="0" maxlength="45" type="hidden" name="for_pag" id="for_pag" value="">

                            <input size="8" minlength="0" type="hidden" maxlength="45" name="valor" id="valor" value="">



                            <div class="inputGroup">
                                <label for="">Entrega</label>
                                <input size="45" minlength="0" maxlength="45" type="date" name="d_entrega" id="d_entrega"
                                    value='<?php echo date("Y-m-d"); ?>'>
                            </div>


                            <div class="inputGroup">
                                <label for="">Retirada</label>
                                <input size="45" minlength="0" maxlength="45" type="date" name="d_retirada" id="d_retirada"
                                    value='<?php echo date("Y-m-d"); ?>'>
                            </div>


                            <div class="inputGroup">
                                <p class="label_select">Motorista</p>
                                <select id="motorista" name="motorista" required>
                                    <option value=""></option>
                                    <?php

                                    while ($b_motorista = $sql_c_motorista->fetch_assoc()) { ?>

                                        <option value='<?php echo $b_motorista['nome_motorista']; ?>'>

                                            <?php echo $b_motorista['nome_motorista']; ?></option>

                                    <?php } ?>

                                </select>
                            </div>
                            <div class="inputGroup">
                                <p class="label_select">Período</p>
                                <select id="periodo" name="periodo" required>
                                    <option value=""></option>
                                    <option value="DIURNO">DIURNO</option>
                                    <option value="NOTURNO">NOTURNO</option>

                                </select>
                            </div>

                            <div class="inputGroup">
                                <label for="">Comentarios</label>
                                <input size="25" minlength="1" required maxlength="30" type="varchar" name="comentario" id="comentario" value="">

                            </div>

                            <div class="inputGroup big_inpGroup">
                                <label for="" class="big_label">Telefone</label>
                                <input size="10" minlength="11" maxlength="11" disabled="disabled" type="numero" disabled="disabled"
                                    name="telefone_cliente_pedido" id="telefone_cliente_pedido" value="" placeholder="Telefone">

                            </div>


                            <div class="inputGroup">
                                <p class="label_select">Ação</p>

                                <select id="edicao" name="edicao" required>

                                    <option value=""></option>

                                    <option value="Incluir">Novo Pedido</option>

                                    <option value="Troca">Troca</option>

                                    <option value="Retirar">Retirar</option>

                                    <option value="Editar Data Entrega">Editar Data Entrega</option>

                                    <option value="Editar Data Retirada">Editar Data Retirada</option>

                                    <option value="Editar Motorista">Editar Motorista</option>

                                    <option value="Editar tipo_se"> Editar Tipo Serviço</option>

                                    <option value="Editar periodo"> Editar Período </option>

                                    <option value="Exluir Pedido">Excluir Pedido</option>
                                </select>
                            </div>
                            <br>
                            <button input type="submit" name="acao" class="btn consulta_block">Salvar</button>
                            <button class="new_btn" type="button" onclick="cancel_Add_div()">Cancelar</button>
                        </div>
                    </form>

                </div>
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
                                <input size="45" minlength="0" maxlength="45" type="date" name="d_emiss" value='<?php echo date("Y-m-d"); ?>' required>
                            </div>
                            <div class="inputGroup">
                                <label>D. Vencimento</label>
                                <input size="45" minlength="0" maxlength="45" type="date" name="d_venc" value='<?php echo date("Y-m-d"); ?>' required>
                            </div>
                            <div class="inputGroup">
                                <label>D.Pagamento</label>
                                <input size="45" minlength="0" maxlength="45" type="date" name="d_pag" value='<?php echo date("Y-m-d"); ?>' required>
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
                            <br>
                            <button input type="submit" name="acao" class="btn consulta_block">Salvar</button>
                            <button class="new_btn" type="button" onclick="cancel_Add_div()">Cancelar</button>
                        </div>

                    </form>
                </div>
                <div class="div_AdicionarNovo2" name="IncluirPedido">
                    <form method="get" action=".">
                        <input name="cep" type="hidden" id="cep" value="" size="10" maxlength="9" onblur="pesquisacep(this.value);" />
                        <input name="rua" type="hidden" id="rua" size="60" />
                        <input name="bairro1" type="hidden" id="bairro1" size="40" />
                        <input name="cidade" type="hidden" id="cidade" size="40" />
                        <input name="uf1" type="hidden" id="uf1" size="2" />
                        <input name="ibge" type="hidden" id="ibge" size="8" />
                    </form>
                    <form action="../../controllers/cadastrar_pedido.php" method="post">

                        <h2>Incluir Novo Pedido</h2>
                        <div class="forms__">
                            <div class="inputGroup">
                                <p class="label_select">Nome</p>
                                <select id="nome_cliente_pedido" name="nome_cliente_pedido" class="select2" required>
                                    <option value=""></option>
                                    <?php

                                    while ($c_cliente = $sql_cadastro_cliente->fetch_assoc()) { ?>
                                        <option value='<?php echo $c_cliente['nome_cliente']; ?>'>
                                            <?php echo $c_cliente['nome_cliente']; ?></option>

                                    <?php } ?>

                                </select>
                            </div>
                            <input size="10" minlength="1" maxlength="11" type="hidden" name="id_cliente" id="id_cliente" value="" placeholder="">
                            <input size="10" minlength="1" maxlength="11" type="hidden" name="codigo_cliente_pedido" id="codigo_cliente_pedido" value="" placeholder="">
                            <input size="45" minlength="2" onkeyup="maiuscula(this)" maxlength="45" type="hidden" name="nome_cliente_pedido2" value="" placeholder="">


                            <div class="inputGroup big_inpGroup">
                                <label for="" class="big_label">Telefone contato</label>
                                <input size="10" minlength="11" maxlength="11" type="numero" disabled="disabled" name="telefone_cliente_pedido" id="telefone_cliente_pedido" value="" placeholder="Telefone" required>
                            </div>

                            <div class="inputGroup big_inpGroup">
                                <label>Cep</label>
                                <input size="14" autocomplete="on" type="varchar" onblur="pesquisacep(this.value);" name="cep" id="ceps" value="" required />
                            </div>

                            <div class="inputGroup">
                                <label>Endereço</label>
                                <input size="30" minlength="16" maxlength="45" type="varchar" name="endereco" id="endereco" value="" required>
                            </div>
                            <div class="inputGroup">
                                <label>Numero</label>
                                <input size="4" type="int" name="Numero" id="Numero" value="" required>
                            </div>
                            <div class="inputGroup">
                                <label>Complemento</label>
                                <input size="10" minlength="0" maxlength="14" type="varchar" name="complemento" id="complemento" value="" required>
                            </div>
                            <div class="inputGroup">
                                <label>Bairro</label>
                                <input name="bairro" type="text" id="bairro" size="20" minlength="0" maxlength="25" required />
                            </div>
                            <div class="inputGroup">
                                <label>Municipio</label>
                                <input minlength="0" maxlength="25" type="varchar" name="municipio" id="municipio" required />
                            </div>
                            <div class="inputGroup">
                                <label>UF</label>
                                <input minlength="2" maxlength="2" size="1" type="varchar" name="uf" id="uf" value="" required>
                            </div>

                            <div class="inputGroup">
                                <p class="label_select">Qtde. Caçambas</p>
                                <input minlength="1" maxlength="2" size="3" type="varchar" name="qc" id="qc" value="1" placeholder="" required>

                            </div>
                            <div class="inputGroup">
                                <p class="label_select">Tipo Caçamba</p>
                                <select id="motorista" name="tipo_c" required>
                                    <option value='EM_BRANCO'>EM BRANCO</option>
                                    <option value='MUNDIAL'>MUNDIAL</option>
                                    <option value='FORMIGA'>FORMIGA</option>
                                </select>
                            </div>

                            <div class="inputGroup">
                                <label>F.Pagamento</label>
                                <input size="5" minlength="0" maxlength="45" type="varchar" disabled="disabled" name="for_pag" id="for_pag" value="" placeholder="" required>
                            </div>
                            <div class="inputGroup">
                                <label>VALOR</label>
                                <input size="3" minlength="0" maxlength="45" type="varchar" name="valor" id="valor" value="" placeholder="">
                            </div>

                            <div class="inputGroup">
                                <label for="">Entrega</label>
                                <input size="15" minlength="0" maxlength="45" type="date" name="d_entrega" id="d_entrega" value="<?php echo $de ?>" required>
                            </div>

                            <div class="inputGroup">
                                <p class="label_select">Motorista</p>
                                <select id="motorista" name="motorista" required >
                                    <option value=""></option>
                                    <?php
                                    $sql_c_motorista->data_seek(0);
                                    while ($b_motorista = $sql_c_motorista->fetch_assoc()) { ?>

                                        <option value='<?php echo $b_motorista['nome_motorista']; ?>'>

                                            <?php echo $b_motorista['nome_motorista']; ?></option>

                                    <?php } ?>

                                </select>
                            </div>
                            <div class="inputGroup">
                                <p class="label_select">Período</p>
                                <select id="periodo" name="periodo" required>
                                    <option value=""></option>
                                    <option value="DIURNO">DIURNO</option>
                                    <option value="NOTURNO">NOTURNO</option>

                                </select>
                            </div>

                            <div class="inputGroup">
                                <p class="label_select">Tipo serviço</p>
                                <select id="tipo_se" name="tipo_se" required>
                                    <option value=""></option>
                                    <option value="MUNDIAL">MUNDIAL</option>
                                    <option value="FORMIGA">FORMIGA</option>
                                    <!-- <option value="AMBOS">AMBOS</option> -->


                                </select>
                            </div>
                            <div class="inputGroup">

                                <label>Comentarios</label>
                                <input size="20" minlength="1" maxlength="100" type="varchar" name="comentario" id="comentario" value="" required>

                            </div>

                            <button type="submit" name="acao" class="btn consulta_block">Salvar</button>
                            <button class="new_btn" type="button" onclick="cancel_Add_div()">Cancelar</button>
                        </div>


                    </form>
                </div>
                <div class="div_AdicionarNovo2" name="FiltroBanco">
                    <?php
                    include_once __DIR__ . '/../../datas/calendario_base_pedidos.php';
                    ?>

                </div>
            </div>




            <!-- Summary Cards -->
            <!-- <div class="dashboard-summary">
                
                <div class="summary-card card-orders">
                    <div class="card-header">
                        <h3>Pedidos do Dia</h3>
                        <span class="card-subtitle">Atualizado há 1h</span>
                    </div>
                    <div class="card-content">
                        <div class="big-number">23</div>
                        <div class="card-progress">
                            <div class="progress-bar" style="width: 68%;"></div>
                        </div>
                        <p class="card-info">68% das rotas finalizadas</p>
                    </div>
                </div>

                <div class="summary-card card-status">
                    <h3>Status dos Pedidos</h3>
                    <div class="chart-container">
                        <canvas id="statusChart" class="donut-chart"></canvas>
                        <div class="chart-legend">
                            <div class="legend-item">
                                <span class="legend-color delivered"></span>
                                <span>Entregue 48%</span>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color in-progress"></span>
                                <span>Em andamento 32%</span>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color pending"></span>
                                <span>Pendente 20%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="summary-card card-distribution">
                    <h3>Distribuição</h3>
                    <span class="card-label">Top 3</span>
                    <div class="drivers-list">
                        <div class="driver-item">
                            <div class="driver-avatar">A</div>
                            <div class="driver-info">
                                <span class="driver-name">Ana</span>
                                <span class="driver-count">12 entregas</span>
                            </div>
                            <span class="driver-number">12</span>
                        </div>
                        <div class="driver-item">
                            <div class="driver-avatar">P</div>
                            <div class="driver-info">
                                <span class="driver-name">Pedro</span>
                                <span class="driver-count">9 entregas</span>
                            </div>
                            <span class="driver-number">9</span>
                        </div>
                        <div class="driver-item">
                            <div class="driver-avatar">C</div>
                            <div class="driver-info">
                                <span class="driver-name">Carlos</span>
                                <span class="driver-count">7 entregas</span>
                            </div>
                            <span class="driver-number">7</span>
                        </div>
                    </div>
                </div>

                <div class="summary-card card-financial">
                    <h3>Financeiro</h3>
                    <span class="card-label">Mês atual</span>
                    <div class="financial-content">
                        <div class="financial-value">R$ 24.850</div>
                        <p class="financial-label">Contas a Receber</p>
                        <div class="financial-chart">
                            <div class="chart-segment" style="width: 60%; background: #22c55e;"></div>
                            <div class="chart-segment" style="width: 40%; background: #f97316;"></div>
                        </div>
                    </div>
                </div>
            </div>

             Search Bar -->
            <!-- <div class="search-section">
                <div class="search-wrapper">
                    <input type="text" class="search-input" placeholder="🔍 Buscar pedido...">
                </div>
                <div class="quick-filters">
                    <button class="filter-btn active">Hoje</button>
                    <button class="filter-btn">7 dias</button>
                    <button class="filter-btn">30 dias</button>
                </div>
                <div class="results-info">Mostrando 1-10 de 234</div>
            </div> -->

            <!-- <div class="quadro-pedidos" id="contas_div">
                <div class="div_forms">

                   
                </div>


                <label class="checkbox-container">
                    Fixar Contas
                    <input type="checkbox" oninput="fix_con(this)" id="fix_ped">
                    <span class="checkmark"></span>
                </label>
            </div> -->
            <!-- 
            <br>
            <div class="quadro-pedidos_" id="pesquisa_banco_div">
                <div class="div_forms">
                </div>

            </div> -->

            <!-- modetable-wrapperrn-table -->


            <!-- Limite de linhas -->
            <!-- <div style="display:flex; justify-content: flex-end; padding: 10px;">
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

            <br>-->
            <div id="top-scrollbar-container">
                <div id="top-scrollbar-content"></div>
            </div>




            <div class="tabela-base">
                <!-- table-orders -->
                <div id="table-wrapper">
                    <table>

                        <thead>

                            <tr>


                                <th style="text-align:center" class="td_small num_pedido_head">
                                    Nº</th>

                                <th style="text-align:center">Colocação<br>Troca</th>

                                <th style="text-align:center">Data Entrega</th>

                                <th style="text-align:center" class="td_big">Cliente</th>

                                <th style="text-align:center">Data Retirada</th>

                                <th style="text-align:center">Motorista</th>

                                <th style="text-align:center">Aterro</th>

                                <th style="text-align:center">Período</th>

                                <th style="text-align:center" class="td_big">Endereço</th>

                                <th style="text-align:center" class="td_small">Nº Ende</th>

                                <th style="text-align:center">Bairro</th>

                                <th style="text-align:center">Complemento</th>

                                <th style="text-align:center">Cep</th>

                                <th style="text-align:center">Telefone</th>

                                <th style="text-align:center">Comentário</th>

                                <th style="text-align:center" class="td_small">Troca</th>

                                <th style="text-align:center" class="td_small">Caçamba</th>

                                <th style="text-align:center">Tipo Caçamba</th>


                                <th style="text-align:center">Status</th>


                                <th style="text-align:center" class="th_financeiro td_small">Valor<br>esperado</th>

                                <th style="text-align:center" class="th_financeiro td_small">Valor<br>pago</th>

                                <th style="text-align:center" class="th_financeiro">Forma<br>Pagamento </th>

                                <th style="text-align:center" class="th_financeiro">Identificação<br>Pagamento</th>

                                <th style="text-align:center" class="th_financeiro">Nota Fiscal</th>

                                <th style="text-align:center" class="th_financeiro">Tipo Nota</th>

                                <th style="text-align:center" class="th_financeiro">Banco</th>

                                <th style="text-align:center" class="th_financeiro">Status<br>Pagamento</th>

                                <th style="text-align:center" class="th_financeiro">Data<br>Emissão</th>

                                <th style="text-align:center" class="th_financeiro">Data<br>Vencimento</th>

                                <th style="text-align:center" class="th_financeiro">Data<br>Pagamento</th>

                                <th style="text-align:center">Tipo Serviço</th>


                            </tr>

                        </thead>

                        <tbody>
                            <tr class="filtros_on_table">
                                <td class="td_small num_pedido_head">
                                    <!-- n° -->
                                    <div class="inputGroup table_f_in">
                                        <input size="" onkeyup="busc(this)" maxlength="45" type="name" name="filtro_pedido"
                                            value="">
                                    </div>
                                </td>

                                <td>
                                    <!-- colocaco/troca -->
                                    <div class="inputGroup table_f_in">

                                        <!-- <p class="label_select">Colocação/Troca</p>; -->

                                        <select name="filtro_tipoOS" oninput="busc(this)">

                                            <option value=""></option>
                                            <option value='Colocacao'>Colocação</option>
                                            <option value='Troca'>Troca</option>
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
                                <td class="td_big">
                                    <!-- cliente -->
                                    <div class="inputGroup table_f_in">
                                        <input size="15" onkeyup="maiuscula(this); busc(this)" maxlength="45" type="name" name="filtro_nome_pedido"
                                            value="">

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
                                    <!-- motorista -->
                                    <div class="inputGroup table_f_in">
                                        <select id="motorista" name="filtro_motorista" oninput="busc(this)" required>
                                            <option value=""></option>
                                            <?php
                                            $sql_c_motorista->data_seek(0);
                                            while ($b_motorista = $sql_c_motorista->fetch_assoc()) {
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
                                    <!-- Aterro -->
                                    <div class="inputGroup table_f_in">



                                        <select name="filtro_aterro_pedido" oninput="busc(this)">

                                            <option value=""></option>



                                            <?php
                                            $aterros_f__ = mysqli_query($conexao, "select * from base_aterro") or die($mysqli_error);


                                            while ($p_aterro_f = $aterros_f__->fetch_assoc()) { ?>
                                                <option value='<?php
                                                                if ($p_aterro_f['Nome_aterro'] == 'EM_OBRA') {
                                                                    echo 'EM OBRA';
                                                                } else {
                                                                    echo $p_aterro_f['Nome_aterro'];
                                                                } ?>'>

                                                    <?php
                                                    echo $p_aterro_f['Nome_aterro'];

                                                    ?>
                                                </option>

                                            <?php } ?>

                                        </select>

                                    </div>

                                </td>
                                <td>
                                    <!-- periodo -->
                                    <div class="inputGroup table_f_in">
                                        <select id="periodo" name="f_periodo" oninput="busc(this)">
                                            <option value=""></option>
                                            <option value="DIURNO">DIURNO</option>
                                            <option value="NOTURNO">NOTURNO</option>

                                        </select>

                                    </div>

                                </td>
                                <td class="td_big">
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

                                        <input size="7" onkeyup="busc(this)" maxlength="45" type="name" name="f_complemento"
                                            value="">

                                    </div>

                                </td>
                                <td>
                                    <!-- cep -->
                                    <div class="inputGroup table_f_in">

                                        <input onkeyup="busc(this)" type="name" name="f_cep"
                                            value="">

                                    </div>

                                </td>
                                <td>
                                    <!-- telefone -->
                                    <div class="inputGroup table_f_in">

                                        <input maxlength="15" type="text" name="telefone" id="telefone" onkeyup="busc(this)" value="">

                                    </div>

                                </td>
                                <td>
                                    <!-- comentario -->
                                    <div class="inputGroup table_f_in">

                                        <input maxlength="15" type="text" name="f_comentario" id="f_comentario" onkeyup="busc(this)" value="">

                                    </div>

                                </td>
                                <td class="td_small">
                                    <!-- troca -->
                                    <div class="inputGroup table_f_in">
                                        <input maxlength="15" type="text" name="f_troca" id="f_troca" onkeyup="busc(this)" value="">
                                    </div>
                                </td>

                                <td class="td_small">
                                    <!-- cacamba  -->
                                    <div class="inputGroup table_f_in">


                                        <div class="inputGroup table_f_in">
                                            <input minlength="0" maxlength="45" type="text" name="f_cacamba" id="cacamba"
                                                value='' oninput="busc(this)">

                                        </div>

                                    </div>
                                </td>
                                <td>
                                    <!-- tipo cacamba  -->
                                    <div class="inputGroup table_f_in">

                                        <select name="f_tipo_c" class='tipo_c' oninput="busc(this)" required>
                                            <option value=""></option>
                                            <option value='---'>---</option>
                                            <option value='MUNDIAL'>MUNDIAL</option>
                                            <option value='FORMIGA'>FORMIGA</option>
                                            <option value='EM_BRANCO'>EM BRANCO</option>
                                        </select>
                                    </div>

                                </td>
                                <td>
                                    <!-- status-->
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

                                    <div class="inputGroup table_f_in">



                                        <select name="f_form_pag" oninput="busc(this)">

                                            <option value=""></option>

                                            <option value="avista">A vista</option>

                                            <option value="BOLETO">Boleto</option>

                                            <option value="Faturado">Faturado</option>

                                            <option value="Antecipado">Antecipado</option>

                                            <option value="Pix">Pix à vista</option>

                                            <option value="TRANSFERÊNCIA">Transferencia à vista</option>

                                        </select>

                                    </div>

                                </td>
                                <td>
                                    <!-- Identificação Pag  -->
                                    <div class="inputGroup table_f_in">



                                        <input minlength="0" maxlength="45" type="text" name="Identificacao_Pag" id="Identificacao_Pag"
                                            value='' oninput="busc(this)">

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
                                    <!-- tipo nota  -->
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
                                    <!-- status pag  -->
                                    <div class="inputGroup table_f_in">

                                        <select name="f_status_pag" class='status_pag' oninput="busc(this)" required>
                                            <option value=""></option>

                                            <option value='SIM'>SIM</option>
                                            <option value='NÃO'>NÃO</option>
                                        </select>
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
                                    <!-- tipo_servico -->
                                    <div class="inputGroup table_f_in">
                                        <!-- ------ -->
                                    </div>

                                </td>


                            </tr>

                            <?php
                            $i = 0;
                            while ($ped = $base_os_g->fetch_assoc()) {

                                $n = explode(' ', $ped['motorista']);

                                $pN = $n[0]; // 'Carlos'
                                $i++;
                            ?>

                                <tr class="tr_tabela">



                                    <td class="num_pedido td_small" style="text-align:center" name="NewPedido" onclick="show_Add_div_(this, <?php echo $ped['num_pedido']; ?>)">

                                        <?php echo $ped['num_pedido']; ?>

                                    </td>

                                    <td class="tipo_os"><?php echo $ped['tipo_os']; ?></td>


                                    <td class="d_entrega"><?php echo date('d/m/Y', strtotime($ped['data_entrega'])) ?>

                                    </td>

                                    <td class="filtro_nome_pedido td_big"><?php echo $ped['nome_cliente']; ?></td>

                                    <td class="d_retirada"><?php echo date('d/m/Y', strtotime($ped['data_retirada'])) ?>

                                    </td>

                                    <td style="text-align:center" class="filtro_motorista"><?php echo $pN; ?></td>

                                    <td style="text-align:center" class="filtro_aterro_pedido">
                                        <?php
                                        if ($ped['aterro'] == 'EM_OBRA') {
                                            echo 'EM OBRA';
                                        } else {
                                            echo $ped['aterro'];
                                        } ?>
                                    </td>
                                    <td style="text-align:center" class="periodo">
                                        <?php

                                        echo $ped['periodo'];
                                        ?>
                                    </td>



                                    <td class="filtro_endereco_pedido td_big"><?php echo $ped['Endereco']; ?></td>

                                    <td class="numero td_small"><?php echo $ped['numero']; ?></td>

                                    <td class="bairro"><?php echo $ped['bairro']; ?></td>

                                    <td class="complemento"><?php echo $ped['complemento']; ?></td>

                                    <td class="cep"><?php echo $ped['cep']; ?></td>

                                    <td class="telefone"><?php echo $ped['telefone']; ?></td>

                                    <td class="comentario"><?php echo $ped['obs']; ?></td>

                                    <td class="troca td_small"><?php
                                                                if ($ped['troca'] == '') {
                                                                    echo '-';
                                                                } else {
                                                                    echo $ped['troca'];
                                                                }
                                                                ?></td>


                                    <td class="cacamba td_small"><?php
                                                                    if ($ped['cacamba'] == '') {
                                                                        echo '-';
                                                                    } else {
                                                                        echo $ped['cacamba'];
                                                                    }
                                                                    ?></td>

                                    <td class="tipo_cacamba"><?php
                                                                if ($ped['tipo_cacamba'] == '') {
                                                                    echo '---';
                                                                } else {
                                                                    echo $ped['tipo_cacamba'];
                                                                } ?>
                                    </td>


                                    <td class="status_"><?php echo $ped['status']; ?></td>

                                    <td class="valor td_small"><?php echo $ped['valor']; ?></td>

                                    <td class="val_pago td_small"><?php if ($ped['valor_pago'] != null)
                                                                        echo $ped['valor_pago'];
                                                                    else echo 0;
                                                                    ?></td>

                                    <td class="forma_pag"><?php echo $ped['for_pag']; ?></td>

                                    <td class="identificacao_pagamento"><?php echo $ped['identificacao_pagamento']; ?></td>

                                    <td class="num_nota"><?php
                                                            if ($ped['num_nota'] != null) {
                                                                echo $ped['num_nota'];
                                                            } else {
                                                                echo '---';
                                                            } ?>
                                        </tdclass>

                                    <td class="tipo_nota"><?php echo $ped['tipo_nota']; ?></td>

                                    <td class="banco"><?php echo $ped['banco']; ?></td>

                                    <td style="text-align:center" class="status_pag">

                                        <?php echo $ped['status_pagamento']; ?>

                                    </td>


                                    <td class="d_emissao"><?php
                                                            if ($ped['data_emissao'] != null) {
                                                                echo date('d/m/Y', strtotime($ped['data_emissao']));
                                                            } else {
                                                                echo ' ---- ';
                                                            }

                                                            ?> </tdclas>
                                    <td class="d_vencimento"><?php
                                                                if ($ped['data_vencimento'] != null) {
                                                                    echo date('d/m/Y', strtotime($ped['data_vencimento']));
                                                                } else {
                                                                    echo ' ---- ';
                                                                }

                                                                ?> </td>
                                    <td class="d_pag"><?php
                                                        if ($ped['data_pagamento'] != null) {
                                                            echo date('d/m/Y', strtotime($ped['data_pagamento']));
                                                        } else {
                                                            echo ' ---- ';
                                                        }

                                                        ?> </td>
                                    <td><?php echo $ped['tipo_servico']; ?></td>



                                </tr>



                            <?php } ?>

                        </tbody>

                    </table>
                </div>

            </div>
            <br>
            <br>


        </div>
        <?php
        // include('rodape.php'); 
        ?>
    </div>

    <script type='text/javascript'>
        $(document).ready(function() {

            // 1. O seletor agora é mais específico: "input num_pedido que esteja DENTRO da div NewPedido"
            $("div[name='NewPedido'] input[name='num_pedido']").blur(function() {

                // 2. Aqui está o "pulo do gato":
                // $(this) é o input que você acabou de sair (blur).
                // .closest() sobe na árvore do HTML até achar a div pai "NewPedido".
                // Agora, a variável $container representa APENAS aquela div específica.
                var $container = $(this).closest("div[name='NewPedido']");

                // 3. Agora usamos $container.find() em vez de $().
                // Isso obriga o jQuery a buscar esses nomes APENAS dentro da div encontrada acima.
                var $endereco = $container.find("input[name='endereco']");
                var $nome_cliente_pedido = $container.find("input[name='nome_cliente_pedido']");
                var $nome_cliente_pedido2 = $container.find("input[name='nome_cliente_pedido2']");
                var $codigo_cliente_pedido = $container.find("input[name='codigo_cliente_pedido']");
                var $cep = $container.find("input[name='cep']");
                var $Numero = $container.find("input[name='Numero']");
                var $complemento = $container.find("input[name='complemento']");
                var $bairro = $container.find("input[name='bairro']");
                var $municipio = $container.find("input[name='municipio']");
                var $valor = $container.find("input[name='valor']");
                var $comentario = $container.find("input[name='comentario']");
                var $status = $container.find("input[name='status']");
                var $num_pedido = $container.find("input[name='num_ped']");
                var $motorista = $container.find("select[name='motorista']");
                var $telefone_cliente_pedido = $container.find("input[name='telefone_cliente_pedido']");
                var $id_cliente = $container.find("input[name='id_cliente']");
                var $credito_cliente = $container.find("input[name='for_pag']");
                var $tipo_valor = $container.find("input[name='tipo_valor']");
                var $tipo_se = $container.find("select[name='tipo_se']");
                var $periodo = $container.find("select[name='periodo']");

                $.getJSON('../../funcoes/func_copia.php', {
                    matricula: $(this).val()
                }, function(json) {
                    // O preenchimento continua igual, pois as variáveis acima já estão apontando
                    // para os elementos corretos dentro da div.
                    $endereco.val(json.endereco);
                    $nome_cliente_pedido.val(json.nome_cliente_pedido);
                    $nome_cliente_pedido2.val(json.nome_cliente_pedido);
                    $codigo_cliente_pedido.val(json.codigo_cliente_pedido);
                    $cep.val(json.cep);
                    $Numero.val(json.Numero);
                    $complemento.val(json.complemento);
                    $bairro.val(json.bairro);
                    $municipio.val(json.municipio);
                    $valor.val(json.valor);
                    $comentario.val(json.comentario);
                    $status.val(json.status);
                    $num_pedido.val(json.num_pedido);
                    $motorista.val(json.motorista);
                    $telefone_cliente_pedido.val(json.telefone_cliente_pedido);
                    $id_cliente.val(json.id_cliente);
                    $credito_cliente.val(json.for_pag);
                    $tipo_valor.val(json.tipo_valor);
                    $tipo_se.val(json.tipo_servico);
                    $periodo.val(json.periodo);
                });
            });
        });

        // let obj_filtro = {
        //     pedido: "",
        //     nome_c: "",
        //     bairro: "",
        //     n_ende: "",
        //     ende: "",
        //     complemento: "",
        //     cep: "",
        //     tipoOS: "",
        //     moto: "",
        //     status: "",
        //     data_en: "",
        //     data_ret: "",
        //     aterro: "",
        //     telefone: "",
        //     cacamba: "",
        //     tipo_cacamba: "",
        //     valor: "",
        //     val_pago: "",
        //     forma_pag: "",
        //     num_nota: "",
        //     identificacao_pagamento: "",
        //     tipo_nota: "",
        //     status_pag: "",
        //     d_vencimento: "",
        //     d_emissao: "",
        //     d_pag: "",
        //     comentario: "",
        //     troca: "",
        //     banco: "",
        //     periodo: "",
        //     nf: ""
        // };



        // function busc(input) {
        //     var tr_tabela = document.getElementsByClassName("tr_tabela");
        //     var td_nome = document.getElementsByClassName(input.name);
        //     console.log(obj_filtro);


        //     // console.log(tr_tabela[0].getElementsByClassName("filtro_nome_pedido")[0]);


        //     switch (input.name) {

        //         case 'filtro_endereco_pedido':
        //             obj_filtro.ende = input.value.toLowerCase();

        //             break;
        //         case 'filtro_motorista':

        //             var selectedOption = input.options[input.selectedIndex].value;
        //             console.log(selectedOption);
        //             var primeiroNome = selectedOption.split(' ')[0];

        //             obj_filtro.moto = primeiroNome.toLowerCase();


        //             break;

        //         case 'filtro_status':
        //             var selectedOption = input.options[input.selectedIndex].value;

        //             obj_filtro.status = selectedOption.toLowerCase();

        //             break;
        //         case 'filtro_tipoOS':
        //             var selectedOption = input.options[input.selectedIndex].value;

        //             obj_filtro.tipoOS = selectedOption.toLowerCase();

        //             break;
        //         case 'd_entrega':
        //             var partesData = input.value.split('-');
        //             var dataFormatada = partesData[2] + '/' + partesData[1] + '/' + partesData[0];
        //             obj_filtro.data_en = dataFormatada;

        //             break;

        //         case 'd_retirada':
        //             var partesData = input.value.split('-');
        //             var dataFormatada = partesData[2] + '/' + partesData[1] + '/' + partesData[0];
        //             obj_filtro.data_ret = dataFormatada;


        //             break;
        //         case 'filtro_pedido':
        //             obj_filtro.pedido = input.value.toLowerCase();

        //             break;
        //         case 'filtro_nome_pedido':
        //             obj_filtro.nome_c = input.value.toLowerCase();

        //             break;
        //         case 'filtro_bairro':
        //             obj_filtro.bairro = input.value.toLowerCase();

        //             break;
        //         case 'filtro_n_ende':
        //             obj_filtro.n_ende = input.value.toLowerCase();

        //             break;
        //         case 'filtro_aterro_pedido':
        //             obj_filtro.aterro = input.value.toLowerCase();

        //             break;
        //         case 'filtro_NF':
        //             obj_filtro.nf = input.value.toLowerCase();

        //             break;
        //         case 'f_complemento':
        //             obj_filtro.complemento = input.value.toLowerCase();

        //             break;
        //         case 'f_cep':
        //             obj_filtro.cep = input.value.toLowerCase();

        //             break;
        //         case 'telefone':
        //             obj_filtro.telefone = input.value.toLowerCase();

        //             break;
        //         case 'f_cacamba':
        //             obj_filtro.cacamba = input.value.toLowerCase();
        //         case 'f_tipo_c':
        //             obj_filtro.tipo_cacamba = input.value.toLowerCase();

        //             break;
        //         case 'f_valor':
        //             obj_filtro.valor = input.value.toLowerCase();

        //             break;
        //         case 'f_val_pago':
        //             obj_filtro.val_pago = input.value.toLowerCase();

        //             break;
        //         case 'f_form_pag':
        //             obj_filtro.forma_pag = input.value.toLowerCase();

        //             break;
        //         case 'f_num_nota':
        //             obj_filtro.num_nota = input.value.toLowerCase();

        //             break;
        //         case 'Identificacao_Pag':
        //             obj_filtro.identificacao_pagamento = input.value.toLowerCase();

        //             break;
        //         case 'f_tipo_nota':
        //             obj_filtro.tipo_nota = input.value.toLowerCase();

        //             break;
        //         case 'f_status_pag':
        //             obj_filtro.status_pag = input.value.toLowerCase();

        //             break;
        //         case 'f_d_pag':
        //             var partesData = input.value.split('-');
        //             var dataFormatada = partesData[2] + '/' + partesData[1] + '/' + partesData[0];
        //             obj_filtro.d_pag = dataFormatada;


        //             break;
        //         case 'f_d_vencimento':

        //             var partesData = input.value.split('-');
        //             var dataFormatada = partesData[2] + '/' + partesData[1] + '/' + partesData[0];
        //             obj_filtro.d_vencimento = dataFormatada;

        //             break;
        //         case 'f_d_emissao':
        //             var partesData = input.value.split('-');
        //             var dataFormatada = partesData[2] + '/' + partesData[1] + '/' + partesData[0];

        //             obj_filtro.d_emissao = dataFormatada;

        //             break;
        //         case 'f_comentario':
        //             obj_filtro.comentario = input.value.toLowerCase();
        //             break;
        //         case 'f_troca':
        //             obj_filtro.troca = input.value.toLowerCase();
        //             break;

        //         case 'f_banco':
        //             obj_filtro.banco = input.value.toLowerCase();
        //             break;
        //         case 'f_periodo':
        //             obj_filtro.periodo = input.value.toLowerCase();
        //             break;

        //         case 'limpar':
        //             obj_filtro.data_en = ""
        //             obj_filtro.data_ret = ""
        //             obj_filtro.moto = ""
        //             obj_filtro.status = ""
        //             obj_filtro.tipoOS = ""
        //             obj_filtro.bairro = ""
        //             obj_filtro.n_ende = ""
        //             obj_filtro.nome_c = ""
        //             obj_filtro.pedido = ""
        //             obj_filtro.aterro = ""
        //             obj_filtro.nf = ""
        //             obj_filtro.ende = ""
        //             obj_filtro.complemento = ""
        //             obj_filtro.cep = ""
        //             obj_filtro.telefone = ""
        //             obj_filtro.cacamba = ""
        //             obj_filtro.tipo_cacamba = ""
        //             obj_filtro.valor = ""
        //             obj_filtro.val_pago = ""
        //             obj_filtro.forma_pag = ""
        //             obj_filtro.num_nota = ""
        //             obj_filtro.identificacao_pagamento = ""
        //             obj_filtro.tipo_nota = ""
        //             obj_filtro.status_pag = ""
        //             obj_filtro.d_vencimento = ""
        //             obj_filtro.d_emissao = ""
        //             obj_filtro.d_pag = ""
        //             obj_filtro.comentario = ""
        //             obj_filtro.troca = ""
        //             obj_filtro.banco = ""
        //             obj_filtro.periodo = ""

        //             document.querySelectorAll('.table_f_in').forEach(div => {
        //                 div.querySelectorAll('input, select, textarea').forEach(element => {
        //                     if (element.tagName === 'SELECT') {
        //                         element.selectedIndex = 0; // Reseta para a primeira opção
        //                     } else {
        //                         element.value = ''; // Limpa inputs e textareas
        //                     }
        //                 });
        //             });


        //             break;
        //         default:
        //             break;
        //     }

        //     console.log(obj_filtro);

        //     for (let index = 0; index < tr_tabela.length; index++) {
        //         // const nome_c = td_nome[index].innerHTML
        //         const linha = tr_tabela[index]

        //         var status__ = linha.getElementsByClassName('status_')[0].innerHTML.toLowerCase()
        //         var entrega__ = linha.getElementsByClassName('d_entrega')[0].innerHTML.toLowerCase()
        //         var ende__ = linha.getElementsByClassName('filtro_endereco_pedido')[0].innerHTML.toLowerCase()
        //         var retirada__ = linha.getElementsByClassName('d_retirada')[0].innerHTML.toLowerCase()
        //         var motorista__ = linha.getElementsByClassName('filtro_motorista')[0].innerHTML.toLowerCase()
        //         var os__ = linha.getElementsByClassName('tipo_os')[0].innerHTML.toLowerCase()
        //         var n_ped = linha.getElementsByClassName('num_pedido')[0].innerHTML.toLowerCase()
        //         var nome__ = linha.getElementsByClassName('filtro_nome_pedido')[0].innerHTML.toLowerCase()
        //         var bairro__ = linha.getElementsByClassName('bairro')[0].innerHTML.toLowerCase()
        //         var n_ende__ = linha.getElementsByClassName('numero')[0].innerHTML.toLowerCase()
        //         var aterro__ = linha.getElementsByClassName('filtro_aterro_pedido')[0].innerHTML.toLowerCase()
        //         var complemento__ = linha.getElementsByClassName('complemento')[0].innerHTML.toLowerCase()
        //         var cep__ = linha.getElementsByClassName('cep')[0].innerHTML.toLowerCase()
        //         var telefone__ = linha.getElementsByClassName('telefone')[0].innerHTML.toLowerCase()
        //         var cacamba__ = linha.getElementsByClassName('cacamba')[0].innerHTML.toLowerCase()
        //         var tipo_cacamba__ = linha.getElementsByClassName('tipo_cacamba')[0].innerHTML.toLowerCase()
        //         var valor__ = linha.getElementsByClassName('valor')[0].innerHTML.toLowerCase()
        //         var val_pago__ = linha.getElementsByClassName('val_pago')[0].innerHTML.toLowerCase()
        //         var forma_pag__ = linha.getElementsByClassName('forma_pag')[0].innerHTML.toLowerCase()
        //         var num_nota___ = linha.getElementsByClassName('num_nota')[0].innerHTML.toLowerCase()
        //         var identificacao_pagamento_ = linha.getElementsByClassName('identificacao_pagamento')[0].innerHTML.toLowerCase()
        //         var tipo_nota___ = linha.getElementsByClassName('tipo_nota')[0].innerHTML.toLowerCase()
        //         var status_pag___ = linha.getElementsByClassName('status_pag')[0].innerHTML.toLowerCase()
        //         var d_emissao___ = linha.getElementsByClassName('d_emissao')[0].innerHTML.toLowerCase()
        //         var d_vencimento___ = linha.getElementsByClassName('d_vencimento')[0].innerHTML.toLowerCase()
        //         var d_pag___ = linha.getElementsByClassName('d_pag')[0].innerHTML.toLowerCase()
        //         var comentario___ = linha.getElementsByClassName('comentario')[0].innerHTML.toLowerCase()
        //         var troca___ = linha.getElementsByClassName('troca')[0].innerHTML.toLowerCase()
        //         var banco___ = linha.getElementsByClassName('banco')[0].innerHTML.toLowerCase()
        //         var periodo___ = linha.getElementsByClassName('periodo')[0].innerHTML.toLowerCase()
        //         // var nf__ = linha.getElementsByClassName('num_nota')[0].innerHTML.toLowerCase()

        //         if (ende__.includes(obj_filtro.ende) &&
        //             status__.includes(obj_filtro.status) &&
        //             entrega__.includes(obj_filtro.data_en) &&
        //             retirada__.includes(obj_filtro.data_ret) &&
        //             motorista__.includes(obj_filtro.moto) &&
        //             os__.includes(obj_filtro.tipoOS) &&
        //             n_ped.includes(obj_filtro.pedido) &&
        //             nome__.includes(obj_filtro.nome_c) &&
        //             bairro__.includes(obj_filtro.bairro) &&
        //             n_ende__.includes(obj_filtro.n_ende) &&
        //             aterro__.includes(obj_filtro.aterro) &&
        //             nf__.includes(obj_filtro.nf) &&
        //             complemento__.includes(obj_filtro.complemento) &&
        //             cep__.includes(obj_filtro.cep) &&
        //             telefone__.includes(obj_filtro.telefone) &&
        //             cacamba__.includes(obj_filtro.cacamba) &&
        //             tipo_cacamba__.includes(obj_filtro.tipo_cacamba) &&
        //             valor__.includes(obj_filtro.valor) &&
        //             val_pago__.includes(obj_filtro.val_pago) &&
        //             forma_pag__.includes(obj_filtro.forma_pag) &&
        //             num_nota___.includes(obj_filtro.num_nota) &&
        //             identificacao_pagamento_.includes(obj_filtro.identificacao_pagamento) &&
        //             status_pag___.includes(obj_filtro.status_pag) &&
        //             tipo_nota___.includes(obj_filtro.tipo_nota) &&
        //             d_emissao___.includes(obj_filtro.d_emissao) &&
        //             d_vencimento___.includes(obj_filtro.d_vencimento) &&
        //             d_pag___.includes(obj_filtro.d_pag) &&
        //             comentario___.includes(obj_filtro.comentario) &&
        //             troca___.includes(obj_filtro.troca) &&
        //             banco___.includes(obj_filtro.banco) &&
        //             periodo___.includes(obj_filtro.periodo)
        //         ) {
        //             linha.style.display = "table-row";

        //         } else {
        //             linha.style.display = "none";
        //         }

        //     }

        // }
        // --- CONFIGURAÇÕES E MAPAS (Mantidos do seu original) ---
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
            identificacao_pagamento: "",
            tipo_nota: "",
            status_pag: "",
            d_vencimento: "",
            d_emissao: "",
            d_pag: "",
            comentario: "",
            troca: "",
            banco: "",
            periodo: ""
        };

        const mapaClasses = {
            pedido: 'num_pedido',
            nome_c: 'filtro_nome_pedido',
            bairro: 'bairro',
            n_ende: 'numero',
            ende: 'filtro_endereco_pedido',
            complemento: 'complemento',
            cep: 'cep',
            tipoOS: 'tipo_os',
            moto: 'filtro_motorista',
            status: 'status_',
            data_en: 'd_entrega',
            data_ret: 'd_retirada',
            aterro: 'filtro_aterro_pedido',
            telefone: 'telefone',
            cacamba: 'cacamba',
            tipo_cacamba: 'tipo_cacamba',
            valor: 'valor',
            val_pago: 'val_pago',
            forma_pag: 'forma_pag',
            num_nota: 'num_nota',
            identificacao_pagamento: 'identificacao_pagamento',
            tipo_nota: 'tipo_nota',
            status_pag: 'status_pag',
            d_vencimento: 'd_vencimento',
            d_emissao: 'd_emissao',
            d_pag: 'd_pag',
            comentario: 'comentario',
            troca: 'troca',
            banco: 'banco',
            periodo: 'periodo'
        };

        const mapaInputs = {
            'filtro_endereco_pedido': 'ende',
            'filtro_motorista': 'moto',
            'filtro_status': 'status',
            'filtro_tipoOS': 'tipoOS',
            'd_entrega': 'data_en',
            'd_retirada': 'data_ret',
            'filtro_pedido': 'pedido',
            'filtro_nome_pedido': 'nome_c',
            'filtro_bairro': 'bairro',
            'filtro_n_ende': 'n_ende',
            'filtro_aterro_pedido': 'aterro',
            'filtro_NF': 'nf',
            'f_complemento': 'complemento',
            'f_cep': 'cep',
            'telefone': 'telefone',
            'f_cacamba': 'cacamba',
            'f_tipo_c': 'tipo_cacamba',
            'f_valor': 'valor',
            'f_val_pago': 'val_pago',
            'f_form_pag': 'forma_pag',
            'f_num_nota': 'num_nota',
            'Identificacao_Pag': 'identificacao_pagamento',
            'f_tipo_nota': 'tipo_nota',
            'f_status_pag': 'status_pag',
            'f_d_pag': 'd_pag',
            'f_d_vencimento': 'd_vencimento',
            'f_d_emissao': 'd_emissao',
            'f_comentario': 'comentario',
            'f_troca': 'troca',
            'f_banco': 'banco',
            'f_periodo': 'periodo'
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

        // --- OTIMIZAÇÃO 2: DEBOUNCE ---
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

        // Inicializa o índice assim que a página carregar (opcional, mas recomendado)
        document.addEventListener("DOMContentLoaded", indexarTabela);




        $(document).ready(function() {

            // 1. Ouvinte específico para inputs dentro da div NewConta
            $("div[name='NewConta'] input[name='c_r_ped']").blur(function() {

                // 2. Define o contexto: Acha a div pai "NewConta" onde este input está
                var $container = $(this).closest("div[name='NewConta']");

                // 3. Busca os outros campos SOMENTE dentro dessa div encontrada ($container)
                var $c_r_cliente = $container.find("input[name='c_r_cliente']");
                var $c_r_endereco = $container.find("input[name='c_r_endereco']");
                var $total = $container.find("input[name='total']");
                var $credito_cliente = $container.find("input[name='for_pag']");
                var $tipo_valor = $container.find("input[name='tipo_valor']");
                var $valor_pago = $container.find("input[name='val_pago']");
                var $banco = $container.find("select[name='banco']");
                var $d_emiss = $container.find("input[name='d_emiss']");
                var $d_vencimento = $container.find("input[name='d_venc']");
                var $d_pagamento = $container.find("input[name='d_pag']");

                $.getJSON('../../funcoes/f_c_r.php', {
                    matricula: $(this).val()
                }, function(json) {

                    // O preenchimento ocorre apenas nos campos encontrados dentro da div específica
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

        // function fix_ped(fix_ped) {
        //     var quadro_peds = document.getElementById("pedidos_div")
        //     if (fix_ped.checked) {
        //         quadro_peds.style.position = "sticky";
        //     } else {
        //         quadro_peds.style.position = "relative";
        //     }

        // }

        // function fix_con(fix_con) {
        //     var quadro_peds = document.getElementById("contas_div")
        //     if (fix_con.checked) {
        //         quadro_peds.style.position = "sticky";
        //     } else {
        //         quadro_peds.style.position = "relative";
        //     }

        // }


        let i = 1

        function divAcao() {
            i = i * (-1)
        }

        function maxmize(btn) {
            var minimize = btn.parentElement.parentElement.getElementsByClassName('minimize')[0];
            console.log(i);

            if (i < 0) {
                btn.style = "scale: 1; font-size=100%; transition: 0.3s;"
                btn.innerHTML = "➕"
                minimize.style = "height: 0; overflow-y: hidden;"
            } else {
                btn.style = "scale: 0.5; font-size=3rem; transition: 0.3s;"
                btn.innerHTML = "➖"
                minimize.style = "height: auto; overflow-y: visible; "
            }




        };


        let acesso = "<?php echo $_SESSION['ACESSO']; ?>"; // Obtém o valor da sessão
        let select = document.getElementById("tipo_se");
        let radio_se = document.getElementsByClassName('select_se');

        console.log(acao);


        if (acesso != "ADMIN" && acesso != "USER") {
            // Percorre todas as opções e remove as que não são iguais ao valor da sessão
            Array.from(select.options).forEach(option => {
                if (option.value !== "" && option.value !== acesso) {
                    option.remove(); // Remove a opção que não é permitida
                }
            });

            // Se apenas um valor estiver disponível, já o seleciona
            if (select.options.length === 2) {
                select.selectedIndex = 1;
            }

            document.getElementById('contas_div').style.display = 'none'

            for (let i = 0; i < radio_se.length; i++) {
                const servicos = radio_se[i];
                if (servicos.name != acesso) {
                    servicos.parentElement.remove()
                }
            }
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

        $(document).ready(function() {

            // 1. Ouvinte no select dentro da div IncluirPedido
            $("div[name='IncluirPedido'] select[name='nome_cliente_pedido']").change(function() {

                // 2. Trava o contexto na div pai "IncluirPedido"
                var $container = $(this).closest("div[name='IncluirPedido']");

                // 3. Busca os inputs SOMENTE dentro dessa div encontrada
                var $telefone_cliente_pedido = $container.find("input[name='telefone_cliente_pedido']");
                var $codigo_cliente_pedido = $container.find("input[name='codigo_cliente_pedido']");
                var $id_cliente = $container.find("input[name='id_cliente']");
                var $credito_cliente = $container.find("input[name='for_pag']");

                // Notei que no seu código original a variável se chama $tipo_valor, 
                // mas busca o input com name='valor'. Mantive essa lógica.
                var $tipo_valor = $container.find("input[name='valor']");

                $.getJSON('../../funcoes/function2.php', {
                    matricula: $(this).val()
                }, function(json) {

                    // Atualiza apenas os campos desta div específica
                    $telefone_cliente_pedido.val(json.telefone_cliente_pedido);
                    $codigo_cliente_pedido.val(json.codigo_cliente_pedido);
                    $id_cliente.val(json.id_cliente);
                    $credito_cliente.val(json.for_pag);
                    $tipo_valor.val(json.tipo_valor);

                });

            });

        });
    </script>

</body>