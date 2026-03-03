<?php

include_once __DIR__ . ('/../Elements/menu.php');



require_once __DIR__ . '/../../security/acesso.php';
if (!temAcesso('ContasPagar') ) {
    erro_acesso('Acesso Negado', 'Você não tem acesso permitido à essa página! Deslogado por motivos de segurança.');
}



// error_reporting(E_ALL);
// ini_set('display_errors', 1);

?>

<?php

$user = $_SESSION['usuario'];

// VISÃO consulta pedido em aberto

$sessin_tabela =  mysqli_query($conexao, "select * from cadastro where USUARIO = '$user' and (sessao = 'VALORES' or sessao = 'ADMINISTRADOR')") or die($mysqli_error);

while ($pagina = $sessin_tabela->fetch_assoc()) {

    $row = mysqli_num_rows($sessin_tabela);

    $_SESSION['pagina'] =  $pagina['USUARIO'];
}

$CentroCusto = mysqli_query($conexao, "SELECT * FROM CentroCusto order by id_custo asc") or die($mysqli_error);
$Categoria = mysqli_query($conexao, "SELECT * FROM CategoriaCusto order by id_cat asc") or die($mysqli_error);;
$SubCategoria = mysqli_query($conexao, "SELECT * FROM SubCategoriaCusto order by id_subcat asc") or die($mysqli_error);;



?>



<head>

    <!-- <link rel="stylesheet" href="./css/reset.css"> -->

    <!-- <link rel="stylesheet" href="../../css/indexm.css">
    <link rel="stylesheet" href="../../css/servicos_m.css">
    <link rel="stylesheet" href="../../css/aPagar.css"> -->
    <link rel="stylesheet" href="../../css/form_cadastro_valores.css">
    <!-- <link rel="stylesheet" href="../../css/form_rt.css"> -->
    <link rel="stylesheet" href="../../css/datas.css">

    <meta charset="UTF-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width">
    <link rel="shortcut icon" href="../../logo/logo.png" type="image/x-icon">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta8PVbWefxJoR2z/QfwO/6oRM/ryPz2oXX/e969VzOVpNA==" crossorigin="anonymous" referrerpolicy="no-referrer" /> -->
    <title>Mundial Entulhos / Cadastros</title>
    <script src="../../js/formatar.js"></script>
    <!-- <script src="../../js/conta_pagar.js"></script> -->

</head>









<div id="blackout"></div>
<div class="Box-Dashbord">
    <div class="Conteudo-Dashbord">
        <!-- <div class="quadro-pedidos" id="pedidos_div">
            <br>
            <div class="div_forms"> -->
        <div class="dashboard-header" id="header_dash">
            <div class="header_div">
                <div class="header-left">
                    <h1 class="page-title">Contas à Pagar / Despesas</h1>
                    <p class="page-subtitle">Gerenciamento dos gastos</p>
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

                    <button class="btn-add-order" name="NewContaPagar" type="button" onclick="show_Add_div_(this)"> + Conta a Pagar</button>

                    <button class="btn-add-order" name="NewCentroCusto" type="button" onclick="show_Add_div(this)">Novo Centro de Custo</button>
                    <button class="btn-add-order" name="NewCat" type="button" onclick="show_Add_div(this)">Novo Categoria de Custo</button>
                    <button class="btn-add-order" name="NewSubCat" type="button" onclick="show_Add_div(this)">Nova Sub-Categoria</button>
                    <!-- class="new_btn"  -->
                    <button type="button" class="btn-add-order3" name="limpar" onclick="busc(this)"> Limpar Filtro Tabela </button>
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

            <div class="div_AdicionarNovo2" name="NewContaPagar">
                <form action="../../controllers/cadastrar_conta_pagar.php" method="post">
                    <h2>Contas à Pagar</h2>
                    <div class="forms__">
                        <div class="inputGroup">
                            <label for="">Id Conta</label>
                            <input size="7" maxlength="45" type="" id="id_conta" name="id_conta">
                        </div>


                        <div class="inputGroup">
                            <p class="label_select">Centro de Custo</p>
                            <select id="CentroCustoSelect" name="CentroCusto" oninput="preencher_id_cc(this)" required>
                                <option value=""></option>
                                <?php
                                $CentroCusto_S = mysqli_query($conexao, "SELECT * FROM CentroCusto WHERE padrao_m = 1 OR user = '" . $user . "'");
                                while ($CentroCusto_ = $CentroCusto_S->fetch_assoc()) { ?>

                                    <option value='<?php echo $CentroCusto_['id_custo']; ?>'>

                                        <?php echo $CentroCusto_['tipo_custo']; ?></option>

                                <?php } ?>

                            </select>
                        </div>

                        <div class="inputGroup">
                            <label for="">Id CC</label>
                            <input size="5" minlength="2" onkeyup="maiuscula(this)" class="disabled" maxlength="45" type="name" id="id_CC"

                                name="id_CC" value="">

                        </div>


                        <!-- <div class="inputGroup">
                            <p class="label_select">Categoria</p>
                            <select id="CategoriaSelect_forms" name="Categoria" oninput="preencher_id_cat_by_select(this)" required>
                                <option value=""></option>
                                <?php
                                $CentroCusto_S = mysqli_query($conexao, "SELECT * FROM CategoriaCusto WHERE padrao_m = 1 OR user = '" . $user . "'");
                                while ($CentroCusto_ = $CentroCusto_S->fetch_assoc()) { ?>

                                    <option value='<?php echo $CentroCusto_['id_cat']; ?>'>

                                        <?php echo $CentroCusto_['nome_cat']; ?></option>

                                <?php } ?>

                            </select>
                        </div> -->

                        <div class="inputGroup">
                            <label for="">ID Cat</label>
                            <input size="5" minlength="2" onkeyup="maiuscula(this)" class="disabled" maxlength="45" type="name" id="id_cat_"

                                name="id_cat" value="" require>

                        </div>

                        <div class="inputGroup">
                            <p class="label_select">Sub Categoria</p>
                            <select id="SubCatSelect" name="SubCatSelect" onchange="preencher_id_SubCat(this)" oninput="preencher_id_SubCat(this)" required>
                                <option value=""></option>
                                <?php
                                $SubCat = mysqli_query($conexao, "SELECT * FROM SubCategoriaCusto WHERE padrao_m = 1 OR user = '$user'");
                                while ($SubCat_ = $SubCat->fetch_assoc()) {
                                    // Agora, id_cat_select_from_sub está sendo usado para preencher um atributo de dados
                                    $id_cat_select_from_sub = $SubCat_['id_cat'];
                                ?>
                                    <option value='<?php echo $SubCat_['id_subcat']; ?>' data-id-cat='<?php echo $id_cat_select_from_sub; ?>'>
                                        <?php echo $SubCat_['nome_subcat']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="inputGroup">
                            <label for="">Id SubCat</label>
                            <input size="8" minlength="2" onkeyup="maiuscula(this)" class="disabled" maxlength="45" type="name" id="id_subcat"

                                name="id_subcat" value="" require>

                        </div>




                        <div class="inputGroup">
                            <label for="">Data Pagamento</label>
                            <input size="45" minlength="0" maxlength="45" type="date" name="d_pagamento" id="d_pagamento"
                                value='<?php echo date("Y-m-d"); ?>' require>
                        </div>

                        <div class="inputGroup">
                            <label for="">Data Vencimento</label>
                            <input size="45" minlength="0" maxlength="45" type="date" name="d_vencimento" id="d_vencimento"
                                value='<?php echo date("Y-m-d"); ?>' require>
                        </div>

                        <div class="inputGroup">
                            <label for="">Valor</label>
                            <input size="10" id="valor" oninput="mascaraMoeda(this, event)" name="valor" required>
                        </div>
                        <div class="inputGroup">
                            <label for="">Valor pago</label>
                            <input size="10" minlength="1" required maxlength="30" oninput="mascaraMoeda(this, event)" name="valor_p" value="" require>
                        </div>

                        <div class="inputGroup">
                            <p class="label_select">Pago?</p>
                            <select id="tipo_se" name="pago" required>
                                <option value=""></option>
                                <option value="SIM">SIM</option>
                                <option value="NAO">NÃO</option>

                            </select>
                        </div>





                        <div class="inputGroup">
                            <p class="label_select">Banco</p>

                            <select id="banco" name="banco" required>
                                <option value=""></option>
                                <option value="OFF-BOOK">OFF-BOOK</option>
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
                            <label for="">Descrição</label>
                            <input size="20" minlength="1" required maxlength="30" type="text" name="desc" id="desc" value="" require>
                        </div>

                        <div class="inputGroup">
                            <label for="">Responsável</label>
                            <input size="20" minlength="1" required maxlength="30" type="text" name="responsavel" id="responsavel" value="" require>
                        </div>

                        <div class="inputGroup">
                            <p class="label_select">Ação</p>

                            <select id="acao" name="acao" required>

                                <option value=""></option>

                                <option value="lancar_baixar">Lançar Despesa</option>

                                <option value="baixa">Baixar Despesa</option>

                                <!-- <option value="edit_CC">Editar Centro Custo</option> -->

                                <!-- <option value="edit_Cat">Editar Categoria</option> -->

                                <!-- <option value="edit_SubCat">Editar Sub-Categoria</option> -->

                                <option value="edit_d_V">Editar Data Vencimento</option>

                                <option value="edidt_d_p">Editar Data Pagamento</option>

                                <option value="edit_v_p">Editar Valor Pago</option>

                                <option value="edit_banco"> Editar Banco</option>

                                <option value="edit_responsavel"> Editar Responsável</option>

                                <option value="excluir">Excluir</option>

                            </select>
                        </div>
                        <button input type="submit" class="btn consulta_block">Salvar</button>
                        <button class="new_btn" type="button" onclick="cancel_Add_div_()">Cancelar</button>

                    </div>


                </form>
            </div>
            <div class="div_AdicionarNovo" name="NewCentroCusto">
                <?php
                $ultimo_CC = mysqli_query($conexao, "SELECT id_custo FROM CentroCusto ORDER BY id DESC LIMIT 1");
                $ultimo_CC = $ultimo_CC->fetch_assoc();

                ?>
                <h2>Adicionar Novo Centro Custo</h2>
                <form action="../../controllers/addCentroCusto.php" method="post">
                    <div class="inputGroup">

                        <label for="">Id CC</label>
                        <input size="5" require minlength="2" onkeyup="maiuscula(this)" maxlength="45" class="disabled" type="text"
                            name="id_CC" value="<?php echo $ultimo_CC['id_custo'] + 1; ?>" placeholder="Id CC">
                    </div>
                    <br>
                    <div class="inputGroup">
                        <label for="">Nome Centro Custo</label>
                        <input size="25" minlength="2" require onkeyup="maiuscula(this)" maxlength="45" type="name"

                            name="nome_CC" value="" placeholder="Nome">

                    </div>
                    <br>
                    <button class="btn" type="submit">Cadastrar</button>
                    <button class="new_btn" type="button" onclick="cancel_Add_div()">Cancelar</button>
                </form>
            </div>
            <div class="div_AdicionarNovo" name="NewCat">
                <?php
                $ultimo_Cat = mysqli_query($conexao, "SELECT id_cat FROM CategoriaCusto ORDER BY id DESC LIMIT 1");
                $ultimo_Cat = $ultimo_Cat->fetch_assoc();

                ?>
                <h2>Adicionar Nova Categoria de Custo</h2>
                <form action="../../controllers/addCat.php" method="post">


                    <div class="inputGroup">
                        <label for="">Id Cat</label>
                        <input size="5" minlength="2" onkeyup="maiuscula(this)" class="disabled" maxlength="45" type="number" require
                            name="id_Cat" value="<?php echo $ultimo_Cat['id_cat'] + 100 ?>">
                    </div>

                    <!-- <div class="inputGroup">
                        <input size="5" minlength="2" onkeyup="maiuscula(this)" disabled="disabled" maxlength="45" type="name" id="id_SubCat"
    
                            name="id_SubCat" value="" placeholder="Id">
    
                        <label for="">Id SubCat</label>
                    </div> -->
                    <br>
                    <div class="inputGroup">
                        <label for="">Nome Categoria</label>
                        <input size="25" minlength="2" onkeyup="maiuscula(this)" maxlength="45" type="text" require
                            name="nome_Cat" placeholder="Nome">
                    </div>


                    <div class="inputGroup">
                        <p class="label_select">Tipo Categoria</p>
                        <select name="tipo_Cat" oninput="preencher_id_categoriaNew(this)" required>
                            <option value=""></option>
                            <option value="redutora">Redutora</option>
                            <option value="somadora">Somadora</option>

                        </select>
                    </div>

                    <br>
                    <button class="btn" type="submit">Cadastrar</button>
                    <button class="new_btn" type="button" onclick="cancel_Add_div()">Cancelar</button>
                </form>
            </div>
            <div class="div_AdicionarNovo" name="NewSubCat">
                <?php
                $ultimo_SubCat = mysqli_query($conexao, "SELECT id_subcat FROM SubCategoriaCusto ORDER BY id_subcat DESC LIMIT 1");
                $ultimo_SubCat = $ultimo_SubCat->fetch_assoc();

                ?>
                <h2>Adicionar Nova Sub Categoria de Custo</h2>
                <form action="../../controllers/addSubCat.php" method="post">


                    <div class="inputGroup">
                        <p class="label_select">Categoria</p>
                        <select id="CategoriaSelect" name="Categoria" oninput="preencher_id_categoriaNew(this)" required>
                            <option value=""></option>
                            <?php
                            $CentroCusto_S = mysqli_query($conexao, "SELECT * FROM CategoriaCusto WHERE padrao_m = 1 OR user = '" . $user . "'");
                            while ($CentroCusto_ = $CentroCusto_S->fetch_assoc()) { ?>

                                <option value='<?php echo $CentroCusto_['id_cat']; ?>'>

                                    <?php echo $CentroCusto_['nome_cat']; ?></option>

                            <?php } ?>

                        </select>
                    </div>
                    <br>
                    <div class="inputGroup">
                        <label for="">Id Cat</label>
                        <input size="5" minlength="2" onkeyup="maiuscula(this)" class="disabled" maxlength="45" type="name" id="id_Cat" require
                            name="id_Cat" value="">
                    </div>
                    <br>
                    <!-- <div class="inputGroup">
                        <input size="5" minlength="2" onkeyup="maiuscula(this)" disabled="disabled" maxlength="45" type="name" id="id_SubCat"
    
                            name="id_SubCat" value="" placeholder="Id">
    
                        <label for="">Id SubCat</label>
                    </div> -->

                    <div class="inputGroup">
                        <label for="">Nome Sub Categoria</label>
                        <input size="25" minlength="2" onkeyup="maiuscula(this)" maxlength="45" type="name" require

                            name="nome_subCat" value="" placeholder="Nome">

                    </div>
                    <br>

                    <button class="btn" type="submit">Cadastrar</button>
                    <button class="new_btn" type="button" onclick="cancel_Add_div()">Cancelar</button>
                </form>
            </div>

        </div>

        <br>

        <div class="tabela-base">


            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th class="th_financeiro">Id conta</th>

                            <th class="th_financeiro">Hiper Id</th>
                            <!-- <th class="th_financeiro">Centro de Custo</th> -->
                            <th class="th_financeiro">Categoria</th>
                            <th class="th_financeiro">Sub-Categoria</th>

                            <th class="th_financeiro th_big">Data<br>Vencimento</th>

                            <th class="th_financeiro">Data<br>Pagamento</th>

                            <th class="th_financeiro">Valor</th>

                            <th class="th_financeiro">Valor Pago</th>

                            <th class="th_financeiro">Pago?</th>

                            <th class="th_financeiro">Banco</th>

                            <th class="th_financeiro">Descrição</th>

                            <th class="th_financeiro">Respondável</th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr class="filtros_on_table">
                            <td>
                                <!-- id_conta -->
                                <div class="inputGroup table_f_in">
                                    <input size="" onkeyup="busc(this)" maxlength="45" type="name" name="id_conta_f"
                                        value="">

                                </div>
                            </td>
                            <td>
                                <!-- hiper_id -->
                                <div class="inputGroup table_f_in">
                                    <input size="" onkeyup="busc(this)" maxlength="45" type="name" name="hiper_id_f"
                                        value="">

                                </div>
                            </td>

                            <!-- Centro Custo -->
                            <!-- <td>

                                <div class="inputGroup table_f_in">
                                    <p class="label_select">Centro de Custo</p>
                                    <select id="CentroCustoSelect" name="CentroCusto_f" oninput="busc(this)" required>
                                        <option value=""></option>
                                        <?php
                                        // $CentroCusto_S = mysqli_query($conexao, "SELECT * FROM CentroCusto WHERE padrao_m = 1 OR user = '" . $user . "'");
                                        // while ($CentroCusto_ = $CentroCusto_S->fetch_assoc()) { 
                                        ?>
                                            <option value='<?php echo $CentroCusto_['id_custo']; ?>'><?php echo $CentroCusto_['tipo_custo']; ?></option>
                                        <?php //} 
                                        ?>

                                    </select>
                                </div>
                            </td> -->

                            <!-- Categoria -->
                            <td>

                                <div class="inputGroup table_f_in">

                                    <select id="CategoriaSelect" name="Categoria_f" oninput="busc(this)" required>
                                        <option value=""></option>
                                        <?php
                                        $CentroCusto_S = mysqli_query($conexao, "SELECT * FROM CategoriaCusto WHERE padrao_m = 1 OR user = '" . $user . "'");
                                        while ($CentroCusto_ = $CentroCusto_S->fetch_assoc()) { ?>

                                            <option value='<?php echo $CentroCusto_['id_cat']; ?>'><?php echo $CentroCusto_['nome_cat']; ?></option>

                                        <?php } ?>

                                    </select>
                                </div>
                            </td>
                            <!-- Sub Categoria -->
                            <td>

                                <div class="inputGroup table_f_in">

                                    <select id="SubCatSelect" name="SubCatSelect_f" oninput="busc(this)" required>
                                        <option value=""></option>
                                        <?php
                                        $SubCat = mysqli_query($conexao, "SELECT * FROM SubCategoriaCusto WHERE padrao_m = 1 OR user = '$user'");
                                        while ($SubCat_ = $SubCat->fetch_assoc()) {
                                        ?>
                                            <option value='<?php echo $SubCat_['id_subcat']; ?>'><?php echo $SubCat_['nome_subcat']; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </td>


                            <td>
                                <!-- d_vencimento -->
                                <div class="inputGroup table_f_in">
                                    <input minlength="0" maxlength="45" type="date" name="d_vencimento_f" id="d_vencimento_f"
                                        value='' oninput="busc(this)">

                                </div>

                            </td>
                            <td>
                                <!-- d_pagamento -->
                                <div class="inputGroup table_f_in">
                                    <input minlength="0" maxlength="45" type="date" name="d_pagamento_f" id="d_pagamento_f"
                                        value='' oninput="busc(this)">

                                </div>

                            </td>
                            <td>
                                <!-- Valdor -->
                                <div class="inputGroup table_f_in">


                                    <input size="" onkeyup="busc(this)" maxlength="45" type="name" name="valor_f"
                                        value="">


                                </div>

                            </td>
                            <td>
                                <!-- Valdor pago -->
                                <div class="inputGroup table_f_in">


                                    <input size="" onkeyup="busc(this)" maxlength="45" type="name" name="valor_p_f"
                                        value="">


                                </div>

                            </td>
                            <td>
                                <!-- pago? -->
                                <div class="inputGroup table_f_in">

                                    <select name="pago_f" class='status_pag' oninput="busc(this)" required>
                                        <option value=""></option>

                                        <option value='SIM'>SIM</option>
                                        <option value='NÃO'>NÃO</option>
                                    </select>

                                </div>

                            </td>
                            <td>
                                <!-- banco -->
                                <div class="inputGroup table_f_in">



                                    <select id="banco" name="banco_f" oninput="busc(this)" required>
                                        <option value=""></option>
                                        <option value="OFF-BOOK">OFF-BOOK</option>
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
                                <!-- desc -->
                                <div class="inputGroup table_f_in">


                                    <input size="" onkeyup="busc(this)" maxlength="45" type="name" name="desc_f"
                                        value="">


                                </div>

                            </td>
                            <td>
                                <!-- responsavel -->
                                <div class="inputGroup table_f_in">


                                    <input size="" onkeyup="busc(this)" maxlength="45" type="name" name="responsavel_f"
                                        value="">


                                </div>

                            </td>



                        </tr>


                        <?php
                        $sql_lista_contas_a_pagar = mysqli_query($conexao, "SELECT * FROM contas_pagar ORDER BY id DESC");
                        while ($contas = $sql_lista_contas_a_pagar->fetch_assoc()) {



                        ?>

                            <tr class="tr_tabela_">

                                <td class="num_pedido id_conta_" name="NewContaPagar" onclick="show_Add_div__(this, <?php echo $contas['id'] ?>)"><?php echo $contas['id']; ?></td>

                                <td class="hiper_id_"><?php echo $contas['id_custo'] . "." . $contas['id_subcat']; ?></td>

                                <!-- <td class="CC_"><?php echo $contas['CentroCusto'] ?></td> -->

                                <td class="Categoria_"><?php echo $contas['Categoria'] ?></td>

                                <td class="SubCategoria_"><?php echo $contas['SubCategoria'] ?></td>

                                <td class="d_vencimento_"><?php echo date('d/m/Y', strtotime($contas['data_v'])) ?></td>

                                <td class="d_pagamento_"><?php echo date('d/m/Y', strtotime($contas['data_p'])) ?></td>

                                <td class="valor_"><?php echo str_replace(".", ",", $contas['valor']); ?></td>

                                <td class="valor_p_"><?php echo str_replace(".", ",", $contas['valor_p']); ?>

                                <td class="pago_"><?php echo $contas['pago'] ? "SIM" : "NÃO"; ?></td>

                                <td class="banco_"><?php echo $contas['banco']; ?>

                                </td>

                                <td class="desc_"><?php echo $contas['descricao']; ?>

                                </td>

                                <td class="responsavel_"><?php echo $contas['responsavel']; ?>

                                </td>

                            </tr>



                        <?php

                        }



                        ?>

                    </tbody>

                </table>


            </div>

        </div>

        <div class="tables_Cats_div">
            <div class="box_table">

                <div class="titulo-box">
                    <h3>Centros de Custo</h3>
                    <div class="hr_"></div>

                </div>
                <table class="table-wrapper">

                    <thead>

                        <tr class="th_box">

                            <th style="text-align:center" class="td_small">ID CC</th>
                            <th class="">Tipo Custo</th>

                            <!-- <th></th> -->

                        </tr>

                    </thead>

                    <tbody>

                        <?php
                        $i = 0;
                        while ($cc = $CentroCusto->fetch_assoc()) {

                        ?>

                            <tr class="tr_tabela">
                                <td class="td_small"><?php echo $cc['id_custo'] ?> </td>

                                <td><?php echo $cc['tipo_custo'] ?> </td>
                                <!-- <td>
                                    <form action="./controllers/delete.php" method="post" onsubmit="return confirm('Tem certeza que deseja deletar <?php echo $cc['tipo_custo'] ?> da tabela CENTRO DE CUSTO?')">
                                        <input type="text" style="display: none;" value="<?php echo $cc['id'] ?>" name="id">
                                        <input type="text" style="display: none;" value="CentroCusto" name="tabela">

                                        <button type="submit" class="delete_btn">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>

                                </td> -->

                            </tr>



                        <?php } ?>

                    </tbody>

                </table>
            </div>

            <div class="box_table">

                <div class="titulo-box">
                    <h3>Categorias</h3>

                    <div class="hr_"></div>
                </div>

                <table class="table-wrapper">

                    <thead>
                        <tr class="th_box">

                            <th style="text-align:center" class="td_small">

                                ID Cat</th>
                            <th>Nome Categoria</th>
                            <th>(+) / (-)</th>
                            <!-- <th></th> -->



                        </tr>

                    </thead>

                    <tbody>

                        <?php
                        $i = 0;
                        while ($cat = $Categoria->fetch_assoc()) {

                        ?>

                            <tr class="tr_tabela">
                                <td><?php echo $cat['id_cat'] ?> </td>

                                <td><?php echo $cat['nome_cat'] ?> </td>

                                <td class="<?php echo ($cat['tipo'] == 'redutora') ? 'red-bold' : 'green-bold'; ?>"><?php echo $cat['tipo'] ?></td>

                                <!-- <td>
                                    <form action="../../controllers/delete.php" method="post" onsubmit="return confirm('Tem certeza que deseja deletar <?php echo $cat['nome_cat'] ?> da tabela CATEGORIA?')">
                                        <input type="text" style="display: none;" value="<?php echo $cat['id'] ?>" name="id">
                                        <input type="text" style="display: none;" value="CategoriaCusto" name="tabela">

                                        <button type="submit" class="delete_btn">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>

                                </td> -->
                            </tr>



                        <?php } ?>

                    </tbody>

                </table>
            </div>
        </div>
        <div class="tables_Cats_div">
            <div class="box_table">

                <div class="titulo-box">
                    <h3>Sub-Categorias</h3>
                    <div class="hr_"></div>
                </div>

                <table class="table-wrapper">
                    <thead>
                        <tr>
                            <th style="text-align:center" class="td_small">ID SubCat</th>
                            <th>Nome Categoria</th>
                            <th>Categoria</th>
                            <th>❌</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        $i = 0;
                        while ($sub_cat = $SubCategoria->fetch_assoc()) {

                        ?>

                            <tr class="tr_tabela">
                                <td><?php echo $sub_cat['id_subcat'] ?> </td>

                                <td><?php echo $sub_cat['nome_subcat'] ?> </td>
                                <td><?php echo $sub_cat['categoria'] ?> </td>
                                <td>
                                    <form action="../../controllers/delete.php" method="post" onsubmit="return confirm('Tem certeza que deseja deletar <?php echo $sub_cat['nome_subcat'] ?> da tabela SUB-CATEGORIA?')">
                                        <input type="text" style="display: none;" value="<?php echo $sub_cat['id'] ?>" name="id">
                                        <input type="text" style="display: none;" value="SubCategoriaCusto" name="tabela">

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




    </div>
</div>


<script src="../../js/mudar.js"></script>

<script src="../../js/jquery.min.js"></script>

<script src="../../js/jquery-ui.min.js"></script>

<script src="../../js/jquery-ui.multidatespicker.js"></script>
<script>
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


    function show_Add_div__(btn, id) {

        let divs = document.getElementsByClassName('div_AdicionarNovo2');
        let name = btn.getAttribute('name');

        for (let i = 0; i < divs.length; i++) {
            const element = divs[i];
            const divName = element.getAttribute('name');

            if (name == divName) {
                console.log('encontrado: ', element)
                element.style.display = 'flex'

                switch (name) {
                    case "NewContaPagar":
                        let campo = element.querySelector("input[name='id_conta']");
                        
                        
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

    function cancel_Add_div() {
        const blackout = document.getElementById('blackout');
        const divs = document.querySelectorAll('.div_AdicionarNovo');

        divs.forEach(div => {
            div.classList.remove('active');
        });

        blackout.classList.remove('active');
    }



    // Close on blackout click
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



    function cancel_Add_div_() {
        let divs = document.getElementsByClassName('div_AdicionarNovo2');
        for (let i = 0; i < divs.length; i++) {
            const element = divs[i];
            element.style.display = 'none';
        }
        // blackout.style.display = 'none'
    }




    // Filter table function
    let obj_filtro = {
        id_conta: "",
        hiper_id: "",
        categoria: "",
        subcat: "",
        d_venc: "",
        d_pag: "",
        valor: "",
        valor_p: "",
        pago: "",
        banco: "",
        desc: "",
        responsavel: ""
    };

    function busc(input) {
        const name = input.name;

        switch (name) {
            case 'id_conta_f':
                obj_filtro.id_conta = input.value.toLowerCase();
                break;
            case 'hiper_id_f':
                obj_filtro.hiper_id = input.value.toLowerCase();
                break;
            case 'Categoria_f':
                obj_filtro.categoria = input.options[input.selectedIndex].text.toLowerCase();
                break;
            case 'SubCatSelect_f':
                obj_filtro.subcat = input.options[input.selectedIndex].text.toLowerCase();
                break;
            case 'd_vencimento_f':
                const partes1 = input.value.split('-');
                obj_filtro.d_venc = partes1[2] + '/' + partes1[1] + '/' + partes1[0];
                break;
            case 'd_pagamento_f':
                const partes2 = input.value.split('-');
                obj_filtro.d_pag = partes2[2] + '/' + partes2[1] + '/' + partes2[0];
                break;
            case 'valor_f':
                obj_filtro.valor = input.value.toLowerCase();
                break;
            case 'valor_p_f':
                obj_filtro.valor_p = input.value.toLowerCase();
                break;
            case 'pago_f':
                obj_filtro.pago = input.value.toLowerCase();
                break;
            case 'banco_f':
                obj_filtro.banco = input.value.toLowerCase();
                break;
            case 'desc_f':
                obj_filtro.desc = input.value.toLowerCase();
                break;
            case 'responsavel_f':
                obj_filtro.responsavel = input.value.toLowerCase();
                break;
            case 'limpar':
                // Reset all filters
                Object.keys(obj_filtro).forEach(key => obj_filtro[key] = "");
                break;
        }

        filtrar();
    }

    function filtrar() {
        const rows = document.querySelectorAll('.tr_tabela_');

        rows.forEach(row => {
            const id_conta = row.querySelector('.id_conta_')?.innerHTML.toLowerCase() || '';
            const hiper_id = row.querySelector('.hiper_id_')?.innerHTML.toLowerCase() || '';
            const categoria = row.querySelector('.Categoria_')?.innerHTML.toLowerCase() || '';
            const subcat = row.querySelector('.SubCategoria_')?.innerHTML.toLowerCase() || '';
            const d_venc = row.querySelector('.d_vencimento_')?.innerHTML.toLowerCase() || '';
            const d_pag = row.querySelector('.d_pagamento_')?.innerHTML.toLowerCase() || '';
            const valor = row.querySelector('.valor_')?.innerHTML.toLowerCase() || '';
            const valor_p = row.querySelector('.valor_p_')?.innerHTML.toLowerCase() || '';
            const pago = row.querySelector('.pago_')?.innerHTML.toLowerCase() || '';
            const banco = row.querySelector('.banco_')?.innerHTML.toLowerCase() || '';
            const desc = row.querySelector('.desc_')?.innerHTML.toLowerCase() || '';
            const responsavel = row.querySelector('.responsavel_')?.innerHTML.toLowerCase() || '';

            if (id_conta.includes(obj_filtro.id_conta) &&
                hiper_id.includes(obj_filtro.hiper_id) &&
                categoria.includes(obj_filtro.categoria) &&
                subcat.includes(obj_filtro.subcat) &&
                d_venc.includes(obj_filtro.d_venc) &&
                d_pag.includes(obj_filtro.d_pag) &&
                valor.includes(obj_filtro.valor) &&
                valor_p.includes(obj_filtro.valor_p) &&
                pago.includes(obj_filtro.pago) &&
                banco.includes(obj_filtro.banco) &&
                desc.includes(obj_filtro.desc) &&
                responsavel.includes(obj_filtro.responsavel)) {
                row.style.display = 'table-row';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function preencher_id_cc(select) {
        let inputCC = document.getElementById('id_CC')
        inputCC.value = select.value;
    }

    function preencher_id_SubCat(select) {
        console.log('ok');

        let inputSub = document.getElementById("id_subcat");
        let inputCat = document.getElementById("id_cat_");
        let selectCat = document.getElementById("CategoriaSelect_forms");

        // Pega o ID da subcategoria do valor do select
        inputSub.value = select.value;

        // Pega o elemento option que foi selecionado
        let selectedOption = select.options[select.selectedIndex];

        // Verifica se a opção selecionada tem um atributo data-id-cat
        if (selectedOption && selectedOption.dataset.idCat) {
            inputCat.value = selectedOption.dataset.idCat;
            selectCat.value = selectedOption.dataset.idCat;
        } else {
            // Se nenhuma opção válida for selecionada (ex: a opção vazia), limpa o campo
            inputCat.value = '';
        }



    }

    function preencher_id_categoriaNew(select) {
        let inputCat = document.getElementById('id_Cat')
        let inputSubCat = document.getElementById('id_SubCat')
        inputCat.value = parseInt(select.value);


        inputSubCat.value = parseInt(select.value) + 1;
    }

    function preencher_id_cat_by_select(select) {
        let inputCat = document.getElementById('id_cat_')
        let selectedOption = select.options[select.selectedIndex];
        inputCat.value = selectedOption.value;
    }
</script>



<script type='text/javascript'>
    $(document).ready(function() {

        $("input[name='id_conta']").blur(function() {



            var $CentroCusto = $("select[name='CentroCusto']");

            var $id_CC = $("input[name='id_CC']");

            var $SubCatSelect = $("select[name='SubCatSelect']");

            var $CatSelect = $("select[name='Categoria']");

            var $id_cat = $("input[name='id_cat']");

            var $id_subcat = $("input[name='id_subcat']");

            var $d_vencimento = $("input[name='d_vencimento']");

            var $d_pagamento = $("input[name='d_pagamento']");

            var $valor = $("input[name='valor']");

            var $valor_p = $("input[name='valor_p']");

            var $pago = $("select[name='pago']");

            var $banco = $("select[name='banco']");

            var $desc = $("input[name='desc']");

            var $responsavel = $("input[name='responsavel']");


            $.getJSON('../../funcoes/fun_dados_a_pagar.php', {

                matricula: $(this).val()

            }, function(json) {

                $CentroCusto.val(json.id_custo);

                $id_CC.val(json.id_custo);


                $id_cat.val(json.id_cat);

                $CatSelect.val(json.id_cat);

                $id_subcat.val(json.id_subcat);

                $SubCatSelect.val(json.id_subcat);

                $d_vencimento.val(json.data_v);

                $d_pagamento.val(json.data_p);

                $valor.val(json.valor);

                $valor_p.val(json.valor_p);

                $pago.val(json.pago);

                $banco.val(json.banco);

                $desc.val(json.descricao);

                $responsavel.val(json.responsavel);

            });

        });

    });
</script>