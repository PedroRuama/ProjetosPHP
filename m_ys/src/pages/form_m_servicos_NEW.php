<div id="div_menu">
    <?php
    include_once __DIR__ . ('/../Elements/menu.php');
    include_once __DIR__ . ('/../../chamadas_sql/chamadas_sql.php');
    include_once __DIR__ . ('/../../chamadas_sql/chamadas_fms.php');
    // style="display:none"


require_once __DIR__ . '/../../security/acesso.php';
if (!temAcesso('ServicosMotoristas') && !isset($_SESSION['motorista']) ) {
    erro_acesso('Acesso Negado', 'Você não tem acesso permitido à essa página! Deslogado por motivos de segurança.');
}


    ?>
</div>

<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width">

    <!-- <link rel="stylesheet" href="../../css/servicos_m.css">
    <link rel="stylesheet" href="../../css/indexm.css"> -->
    <link rel="stylesheet" href="../../css/form_m_servicos.css">
    <link rel="stylesheet" href="../../css/datas.css">
    <link rel="shortcut icon" href="../../logo/logo.png" type="image/x-icon">

</head>


<script>
    function maiuscula(string) {


        res = string.value.toUpperCase();

        string.value = res;



    }

    function minuscula(string) {

        min = string.value.toLowerCase();

        string.value = min;



    }

    function filtro_m_servicos(motorista) {
        // document.getElementById("div_menu").style.display = 'none'   
        document.getElementById("tr_totais").style.display = 'none'
        // document.getElementById("sair_m").style.display = 'none'
        var motorista_tr = document.getElementsByClassName("motorista_tr")
        var coluna_motorista = document.getElementsByClassName("tabela-resumo1")





        for (let index = 0; index < motorista_tr.length; index++) {
            // console.log("for");
            const LINHA = motorista_tr[index];
            let td = 0;
            while (td < LINHA.getElementsByTagName('td').length) {
                if (LINHA.getElementsByTagName('td')[td].innerHTML.includes(motorista)) {
                    LINHA.style.removeProperty("display");
                    td = LINHA.getElementsByTagName('td').length
                    // td = motorista_tr.getElementsByTagName('td').length

                } else {
                    LINHA.style.display = 'none'
                }
                td++
            }
        }
        for (let index = 0; index < coluna_motorista.length; index++) {
            console.log("for");
            const COLUNA_M = coluna_motorista[index];

            if (COLUNA_M.getElementsByTagName('th')[0].innerHTML.includes(motorista)) {
                COLUNA_M.style.removeProperty("display");
                COLUNA_M.style = 'min-width: 100%;'
                //  = COLUNA_M.getElementsByTagName('td').length
                // td = motorista_tr.getElementsByTagName('td').length

            } else {
                COLUNA_M.style.display = 'none'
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
                td_totais[index].parentElement.classList.remove('count_motorista')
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

    function editar(btn_editar) {
        const userConfirmed = confirm("Deseja realmente alterar o serviço já entregue/retirado?");
        var card = btn_editar.parentElement;
        var form_edit = card.getElementsByClassName('alteracao')[0];
        console.log(card);
        if (userConfirmed) {
            form_edit.style.display = 'flex';
            btn_editar.style.display = 'none';
        } else {

        }



    }

    function alterar(btn_editar) {
        const userConfirmed = confirm("Deseja realmente reverter o serviço já entregue/retirado?");
        if (userConfirmed) {

            btn_editar.type = 'submit';
        } else {

        }



    }




    function multi_baixa(btn_enviarAll) {
        var IDs_select = [];
        var cacamba_aterro = [];
        var _tipo_c = [];


        var coluna_moto = btn_enviarAll.parentElement.parentElement.parentElement.parentElement
        var cards_coluna = coluna_moto.getElementsByClassName('Card');


        for (let i = 0; i < cards_coluna.length; i++) {
            const card = cards_coluna[i];
            if (card.getElementsByClassName('num_cacamba').length) {
                if (card.getElementsByClassName('num_cacamba')[0].value != "") {
                    IDs_select.push(card.getElementsByClassName('num_ped')[0].innerHTML)
                    cacamba_aterro.push(card.getElementsByClassName('num_cacamba')[0].value)
                    _tipo_c.push(card.getElementsByClassName('tipo_c')[0].value)
                }
            } else if (card.getElementsByClassName('nome_aterro').length) {
                if (card.getElementsByClassName('nome_aterro')[0].value != "") {
                    IDs_select.push(card.getElementsByClassName('num_ped')[0].innerHTML)
                    cacamba_aterro.push(card.getElementsByClassName('nome_aterro')[0].value)
                }
            }

        }
        console.log(IDs_select);
        console.log(cacamba_aterro);

        coluna_moto.getElementsByClassName('ids_card')[0].value = IDs_select
        coluna_moto.getElementsByClassName('cacambas_aterros')[0].value = cacamba_aterro
        coluna_moto.getElementsByClassName('inp_tipo_c')[0].value = _tipo_c


        btn_enviarAll.type = 'submit';

    }



    function noAcessEdit() {
        var no_edit = document.getElementsByClassName("no_edit");
        for (let i = 0; i < no_edit.length; i++) {
            const element = no_edit[i];
            element.style.display = 'none'

        }
    }

    function acess() {

        let acesso = "<?php echo $_SESSION['ACESSO']; ?>";
        let radio_se = document.getElementsByClassName('select_se');

        if (acesso != "ADMIN" && acesso != "USER") {

            for (let i = 0; i < radio_se.length; i++) {
                const servicos = radio_se[i];
                if (servicos.name != acesso) {
                    servicos.parentElement.remove()
                }
            }
        }
    }
</script>


<body>
    <div class="Box-Dashbord">
        <div class="Conteudo-Dashbord">

            <!-- DASHBOARD HEADER -->

            <div class="dashboard-header" id="header_dash">
                <div class="header_div">
                    <div class="header-left">
                        <h1 class="page-title">Serviços de Motoristas</h1>
                        <p class="page-subtitle">Gerencie e acompanhe os serviços dos motoristas</p>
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

                        <!--   -->
                        <!-- <button class="btn-add-order" name="NewPedido" type="button" onclick="show_Add_div(this)"> + Gerir Pedido</button>
                        <button class="btn-add-order" name="NewConta" type="button" onclick="show_Add_div(this)"> + Conta Receber</button>
                        <button class="btn-add-order" name="IncluirPedido" type="button" onclick="show_Add_div(this)">+ Incluir Pedido</button>
                        <button class="btn-add-order2" name="FiltroBanco" type="button" onclick="show_Add_div(this)"> <i class="fas fa-filter"></i>&nbsp;&nbsp;Filtro Banco</button> -->
                        <div class="calendario-servico no-print">
                            <form action="../../datas/data_consulta_servico.php?form_m_servicos" method="post">
                                <!-- <h2>Escolher data dos serviços:</h2> -->
                                <div class="inputGroup">
                                    <input size="45" minlength="0" maxlength="45" type="date" name="d_inicio" id="d_inicio" value='<?php echo $im ?>' placeholder="">
                                </div>

                                <button input type="submit" class="btn-add-order2" name="acao">Confirmar Data serviço</button>

                            </form>
                        </div>
                    </div>

                </div>

            </div>

            <!-- DATE PICKER -->


            <!-- SUMMARY CARDS -->
            <div class="dashboard-summary no_motorista">
                <div class="summary-card">
                    <h3>Resumo Diário de Serviços</h3>
                    <div class="big-number" id="total-servicos-hoje">--</div>
                    <p class="card-info">Total de serviços realizados do dia</p>
                </div>

                <div class="summary-card">
                    <h3>Serviços por Tipo</h3>
                    <p class="card-info"><strong>Entregas:</strong> <span id="total-entregas">--</span></p>
                    <p class="card-info"><strong>Trocas:</strong> <span id="total-trocas">--</span></p>
                    <p class="card-info"><strong>Retiradas:</strong> <span id="total-retiradas">--</span></p>
                    <p class="card-info">Resumo geral serviços do dia</p>
                </div>

                <div class="summary-card">
                    <h3>Motoristas Ativos</h3>
                    <div class="big-number" id="total-motoristas">--</div>
                    <p class="card-info">Motoristas trabalhando</p>
                </div>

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
                        <h2 class="h1_title">Comissões por Motorista</h2>
                        <div class="">
                            <table class="table-wrapper">
                                <thead>
                                    <tr>

                                        <th>&nbsp;Motorista&nbsp;</th>
                                        <th class="th_financeiro">&nbsp;Diurno&nbsp;</th>
                                        <th class="th_financeiro">&nbsp;Noturno&nbsp;</th>
                                        <!-- <th class="th_financeiro">&nbsp;Sem info&nbsp;</th> -->
                                        <th>&nbsp;Total&nbsp;</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php while ($cmm = $consulta_motorista->fetch_assoc()) {

                                        $n = explode(' ', $cmm['motorista']);
                                        $pN = $n[0]; // 'Carlos'
                                    ?>



                                        <tr class="motorista_tr">

                                            <td><?php echo $pN; ?></td>

                                            <td><?php echo $cmm['diurno']; ?></td>
                                            <td><?php echo $cmm['noturno']; ?></td>
                                            <!-- <td><?php echo $cmm['vazio']; ?></td> -->
                                            <td><?php echo $cmm['qtde']; ?></td>



                                        </tr>



                                    <?php } ?>





                                </tbody>

                            </table>
                            <?php

                            include('../../datas/cal_mot.php');

                            ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="legenda2 no-print">
                <div class="topico" style="color:#485468">
                    <div class="topico-C"></div>&nbsp;&nbsp;Colocações
                </div>


                <div class="topico" style="color:#b3940c">
                    Trocas(Retirar/Colocar)&nbsp;&nbsp;<div class="topico-TR"></div>
                </div>

                <div class="topico" style="color:#882b2b">
                    <div class="topico-R"></div>&nbsp;&nbsp;Retiradas:
                </div>

                <div class="topico" style="color:#278327">
                    Serviço Ok&nbsp;&nbsp;<div class="topico-OK"></div>
                </div>

            </div>
            <div class="legenda no-print">
                <div class="topico" style="color:#485468">
                    Colocações:&nbsp;&nbsp;<div class="topico-C"></div>
                </div>

                <div class="topico" style="color:#882b2b">
                    Retiradas: &nbsp;&nbsp;<div class="topico-R"></div>
                </div>

                <div class="topico" style="color:#b3940c">
                    Trocas(Retirar/Colocar): &nbsp;&nbsp;<div class="topico-TR"></div>
                </div>

                <div class="topico" style="color:#278327">
                    Serviço Ok: &nbsp;&nbsp;<div class="topico-OK"></div>
                </div>

            </div>



            <div class="quadro">



                <?php



                while ($pedido = $pedidos_aberto->fetch_assoc()) {

                    $motorista = $pedido['motorista'];



                ?>



                    <div class="tabela-resumo1">

                        <table class="tabela-resumo-motorista" cellpadding="15">

                            <div class="hr"></div>

                            <td class="no-print no_edit">
                                <form action="../../controllers/cm_all.php" method="post">
                                    <input type="text" class="ids_card" name="ids_card" style="display: none">
                                    <input type="text" class="cacambas_aterros" name="cacambas_aterros" style="display: none">
                                    <input type="text" class="inp_tipo_c" name="inp_tipo_c" style="display: none">

                                    <button type="button" onclick="multi_baixa(this)">Enviar Todos Campos Preenchidos</button>
                                </form>

                            </td>
                            <tr>

                                <th><?php echo $motorista ?></th>



                                <?php
                                $pedido_aberto = mysqli_query($conexao, "select motorista,status,aterro,tipo_os,data_entrega,data_retirada,nome_cliente,Endereco,numero,complemento,cacamba,(select num_pedido from base_os a where a.num_pedido = x.num_pedido and a.motorista = x.motorista and data_retirada = '$im' and a.codigo_cliente = x.codigo_cliente and (status = 'Retirar' or status = 'retirado')) as Ped_ret,(select troca from base_os d where d.num_pedido = x.num_pedido and d.motorista = x.motorista and (data_retirada = '$im' or data_entrega = '$im') and d.codigo_cliente = x.codigo_cliente ) as troca,(select obs from base_os b where b.num_pedido = x.num_pedido and (data_entrega = '$im' or data_retirada = '$im') and b.motorista = x.motorista and b.codigo_cliente = x.codigo_cliente) as comentario,(select num_pedido from base_os c where c.num_pedido = x.num_pedido and c.motorista = x.motorista and data_entrega = '$im' and c.codigo_cliente = x.codigo_cliente and (status = 'Entregar' or status = 'Entregue') ) as Ped_ENT from base_os x where (data_entrega = '$im' or (data_retirada = '$im' and status <> 'Entregue') ) and motorista = '$motorista' AND $tipo_servico_filtro GROUP BY motorista,Endereco,num_pedido,troca") or die($mysqli_error);


                                // $tipo_servico_filtro = isset($_GET['se_FORMIGA']) ? "(tipo_servico='FORMIGA' OR tipo_servico='AMBOS')" : "(tipo_servico='MUNDIAL' OR tipo_servico='AMBOS' OR tipo_servico IS NULL)";

                                // $pedido_aberto = mysqli_query($conexao, "select motorista,status,aterro,tipo_os,data_entrega,data_retirada,nome_cliente,Endereco,numero,complemento,cacamba,(select num_pedido from base_os a where a.num_pedido = x.num_pedido and a.motorista = x.motorista and  data_retirada = '$im' and a.codigo_cliente = x.codigo_cliente and (status = 'Retirar' or status = 'retirado')) as Ped_ret,(select troca from base_os d where d.num_pedido = x.num_pedido and d.motorista = x.motorista and  (data_retirada = '$im' or data_entrega = '$im')  and d.codigo_cliente = x.codigo_cliente ) as troca,(select obs from base_os b where b.num_pedido = x.num_pedido and (data_entrega = '$im' or data_retirada = '$im') and b.motorista = x.motorista and b.codigo_cliente = x.codigo_cliente) as comentario,(select num_pedido from base_os c where  c.num_pedido = x.num_pedido and c.motorista = x.motorista and data_entrega = '$im' and c.codigo_cliente = x.codigo_cliente and (status = 'Entregar' or status = 'Entregue') ) as Ped_ENT from base_os x where (data_entrega = '$im' or  (data_retirada = '$im' and status <> 'Entregue') ) and motorista = '$motorista' AND $tipo_servico_filtro GROUP BY motorista,Endereco,num_pedido,troca ") or die($mysqli_error);



                                while ($peds = $pedido_aberto->fetch_assoc()) {

                                    $n = explode(' ', $peds['motorista']);

                                    $pN = $n[0]; // 'Carlos'

                                ?>

                            </tr>



                            <tr>

                                <td class="Card">
                                    <?php
                                    $base_os_Allselect = mysqli_query($conexao, "SELECT * FROM base_os where num_pedido = '" . $peds['Ped_ENT'] . "'");
                                    $base_osDados = $base_os_Allselect->fetch_assoc();
                                    // cards entregas:  entrege Verde, entregar Cinza/azul normal,  Entregar TROCA Amarelo/tbm (retirar Troca) ------------------ 
                                    if ($peds['Ped_ENT']) {
                                        // echo '-------' . $peds['troca'] . '---------' . $peds['tipo_os'] . '-------------' . $peds['status'] . '--------------------' . $peds['Ped_ENT'] .'----------- '.$base_osDados['confirm_troca'];
                                        // && $peds['status'] != 'Entregar'
                                        if ($peds['status'] != 'Retirado' && $peds['status'] != 'Entregar') { ?>

                                            <div class="servico_OK card_entregue">



                                                <h3 class="h3_ok"><b style="color: #e72727;"><?php echo $peds['status']; ?></b> -&nbsp;&nbsp;CAÇAMBA:&nbsp;&nbsp;<?php echo $peds['cacamba']; ?>
                                                    &nbsp;✓&nbsp;OK</h3>


                                                <div class="conteudo_card">
                                                    <?php echo $peds['nome_cliente']; ?>
                                                    <br>
                                                    <br>
                                                    Endereço&nbsp;:
                                                    <span class="ende okColor">
                                                        <?php echo $peds['Endereco']; ?>&nbsp;&nbsp;Nº&nbsp;: &nbsp;

                                                        <?php echo $peds['numero']; ?>
                                                    </span>
                                                    <br>
                                                    Bairro/Complemento&nbsp;: <?php echo $base_osDados['bairro']; ?>&nbsp;--&nbsp;
                                                    <?php echo $peds['complemento']; ?>
                                                    <br>

                                                    Comentario&nbsp;:&nbsp;&nbsp;
                                                    <?php echo $peds['comentario']; ?>&nbsp;&nbsp;&nbsp;

                                                    <br>

                                                    Data de Entrega&nbsp;:&nbsp;

                                                    &nbsp;<?php $dataEntrega = new DateTime($peds['data_entrega']);
                                                            echo $dataEntrega->format('d/m/Y')
                                                            ?>&nbsp;&nbsp;&nbsp;

                                                    <br>

                                                    Numero do Pedido&nbsp;:

                                                    &nbsp; <span class="num_ped"><?php echo $peds['Ped_ENT']; ?></span><br>
                                                    Tipo Caçamba&nbsp;:&nbsp;

                                                    <?php echo $base_osDados['tipo_cacamba']; ?>
                                                    <br>
                                                    <div onclick="editar(this)" class="no_edit">
                                                        <br>

                                                        <button input type="button" name="acao">EDITAR</button>

                                                        <br>
                                                    </div>

                                                    <div class="alteracao" id="alteracao">
                                                        <form action="../../controllers/cmc.php?update3=<?PHP echo $peds['Ped_ENT'] ?>" method="post">

                                                            <div class="inputs_form_cad">
                                                                <div class="inputGroup">
                                                                    <label for="">Inserir o Novo Numero da Caçamba</label>
                                                                    <input type="text" name="six" size="3" class="num_cacamba">
                                                                </div>

                                                                <div class="inputGroup">
                                                                    <p class="label_select">Tipo da Caçamba</p>
                                                                    <select name="tipo_c" class="tipo_c" required>
                                                                        <option value=""></option>
                                                                        <option value='MUNDIAL'>MUNDIAL</option>
                                                                        <option value='FORMIGA'>FORMIGA</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <button input type="submit" name="acao"> SALVAR</button>
                                                        </form>

                                                        <form action="../../controllers/reverse_servico.php" method="post">
                                                            <input type="text" name="id" value="<?PHP echo $base_osDados['num_pedido'] ?>" style="display:none">
                                                            <input type="text" name="tipo" value="<?PHP echo $peds['tipo_os'] ?>" style="display:none">
                                                            <input type="text" name="c_r" value="c" style="display:none">
                                                            <button type="button" onclick="alterar(this)">REVERTER SERVIÇO</button>
                                                        </form>

                                                    </div>
                                                </div>


                                            </div>

                                            <?php

                                        } else {

                                            if ($peds['troca']) { ?>

                                                <div class="card_trocas Ctroca">

                                                    <h3 class="h3_trocas"> <span class="aviso_troca">TROCA &nbsp;</span> (<b style="color: rgb(183, 0, 0);;"> Colocação </b>Caçamba) &nbsp;: &nbsp; <?php echo $peds['Endereco']; ?>, &nbsp;<?php echo $peds['numero']; ?></h3>

                                                    <div class="conteudo_card">
                                                        <?php echo $peds['nome_cliente']; ?>
                                                        <br>
                                                        <br>
                                                        Endereço&nbsp;:
                                                        <span class="ende trocaColor">
                                                            <?php echo $peds['Endereco']; ?>&nbsp;&nbsp;Nº:
                                                            <?php echo $peds['numero']; ?>
                                                        </span>

                                                        <br>
                                                        Bairro/Complemento&nbsp;: <?php echo $base_osDados['bairro']; ?>&nbsp;--&nbsp;
                                                        <?php echo $peds['complemento']; ?>
                                                        <br>
                                                        Comentario&nbsp;:&nbsp;
                                                        <?php echo $peds['comentario']; ?>
                                                        <br>

                                                        Data de Entrega&nbsp;:

                                                        &nbsp;<?php $dataEntrega = new DateTime($peds['data_entrega']);
                                                                echo $dataEntrega->format('d/m/Y')
                                                                ?>
                                                        <br>
                                                        Numero do Pedido&nbsp;:


                                                        &nbsp;<span class="num_ped"><?php echo $peds['Ped_ENT']; ?></span><br>


                                                        Troca do Pedido&nbsp;:

                                                        &nbsp;<span class="num_ped trocaColor"><?php echo $peds['troca']; ?> </span><br>

                                                        <br>



                                                        <form action="../../controllers/cmc.php?update3=<?PHP echo $peds['Ped_ENT'] ?>" method="post" class="no-print no_edit">


                                                            <div class="inputs_form_cad">
                                                                <div class="inputGroup">
                                                                    <label for="">Inserir o Numero da Caçamba</label>
                                                                    <input type="text" name="six" size="3" class="num_cacamba">
                                                                </div>

                                                                <div class="inputGroup">
                                                                    <p class="label_select">Tipo da Caçamba</p>
                                                                    <select name="tipo_c" class='tipo_c' required>
                                                                        <option value=""></option>
                                                                        <option value='MUNDIAL'>MUNDIAL</option>
                                                                        <option value='FORMIGA'>FORMIGA</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <button input type="submit" name="acao">COLOCAR</button>

                                                        </form>
                                                    </div>

                                                <?php } else {

                                                ?>
                                                    <div class="card_colocacao">
                                                        <h3 class="h3_colocacao">Colocação :&nbsp;<?php echo $peds['Endereco']; ?>, &nbsp;<?php echo $peds['numero']; ?></h3>


                                                        <br>
                                                        <div class="conteudo_card">
                                                            <?php echo $peds['nome_cliente']; ?>
                                                            <br>
                                                            <br>
                                                            Endereço&nbsp;:
                                                            <span class="ende colocacaoColor">
                                                                <?php echo $peds['Endereco']; ?>&nbsp;&nbsp;Nº :

                                                                <?php echo $peds['numero']; ?>
                                                            </span>
                                                            <br>
                                                            Bairro/Complemento&nbsp;: <?php echo $base_osDados['bairro']; ?>&nbsp;-&nbsp;
                                                            <?php echo $peds['complemento']; ?>
                                                            <br>

                                                            Comentario&nbsp;:&nbsp;
                                                            <?php echo $peds['comentario']; ?>&nbsp;
                                                            <br>

                                                            Data de Entrega&nbsp;:

                                                            &nbsp;<?php $dataEntrega = new DateTime($peds['data_entrega']);
                                                                    echo $dataEntrega->format('d/m/Y')
                                                                    ?>&nbsp;&nbsp;&nbsp;
                                                            <br>
                                                            Numero do Pedido&nbsp;:



                                                            &nbsp;<span class="num_ped"><?php echo $peds['Ped_ENT']; ?></span>
                                                            <br>
                                                            Tipo Serviço&nbsp;:
                                                            &nbsp;<span class="tipo_se"><?php echo $base_osDados['tipo_servico']; ?> </span>
                                                            <br>


                                                            <form action="../../controllers/cmc.php?update3=<?PHP echo $peds['Ped_ENT'] ?>" method="post" class="no-print no_edit">
                                                                <div class="inputs_form_cad">
                                                                    <div class="inputGroup">
                                                                        <label for="">Inserir o Numero da Caçamba</label>
                                                                        <input type="text" name="six" size="3" class="num_cacamba">
                                                                    </div>

                                                                    <div class="inputGroup">
                                                                        <p class="label_select">Tipo da Caçamba</p>
                                                                        <select name="tipo_c" class="tipo_c" required>
                                                                            <option value=""></option>
                                                                            <option value='MUNDIAL'>MUNDIAL</option>
                                                                            <option value='FORMIGA'>FORMIGA</option>
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <button input type="submit" name="acao">COLOCAR</button>

                                                            </form>
                                                        </div>
                                                    </div>

                                                <?php } ?>

                                        <?php


                                        }
                                    } ?>


                                        <?php

                                        if ($peds['Ped_ret']) {
                                            $base_os_Allselect = mysqli_query($conexao, "SELECT * FROM base_os where num_pedido = '" . $peds['Ped_ret'] . "'");
                                            $base_osDados = $base_os_Allselect->fetch_assoc();

                                            // echo '-------' . $peds['troca'] . '---------' . $peds['tipo_os'] . '-------------' . $peds['status'] . '--------------------' . $peds['Ped_ret'].'---------'. $base_osDados['confirm_troca'];

                                            if ($peds['status'] == 'Retirado' || $peds['status'] == 'Entregar') { ?>



                                                <div class="servico_OK card_retirado">
                                                    <h3 class="h3_ok"><b style="color: #e72727;"><?php echo $peds['status']; ?></b> - ATERRO:&nbsp;&nbsp;<?php echo $peds['aterro']; ?> &nbsp;&nbsp;
                                                        ✓&nbsp;OK</h3>

                                                    <div class="conteudo_card">
                                                        <?php echo $peds['nome_cliente']; ?>
                                                        <br>
                                                        <br>
                                                        Endereço&nbsp;:
                                                        <span class="ende okColor">
                                                            &nbsp;<?php echo $peds['Endereco']; ?>&nbsp;Nº&nbsp;:

                                                            &nbsp;<?php echo $peds['numero']; ?>
                                                        </span>
                                                        <br>
                                                        Bairro/Complemento&nbsp;: <?php echo $base_osDados['bairro']; ?>&nbsp; -&nbsp;
                                                        <?php echo $peds['complemento']; ?>
                                                        <br>

                                                        Comentario&nbsp;:&nbsp;
                                                        <?php echo $peds['comentario']; ?>&nbsp;
                                                        <br>
                                                        Data de Retirada&nbsp;:

                                                        &nbsp;<?php $dataRetirar = new DateTime($peds['data_retirada']);
                                                                echo $dataRetirar->format('d/m/Y')
                                                                ?>
                                                        <br>

                                                        Numero do Pedido&nbsp;:

                                                        <span class="num_ped"><?php echo $peds['Ped_ret']; ?></span>
                                                        <br>
                                                        Caçamba&nbsp;:

                                                        <?php echo $peds['cacamba']; ?>
                                                        <br>
                                                        Tipo Caçamba&nbsp;:

                                                        <?php echo $base_osDados['tipo_cacamba']; ?>

                                                        <div onclick="editar(this)" class="no-print no_edit">
                                                            <button input type="button" name="acao">EDITAR</button>
                                                        </div>
                                                        <div class="alteracao" id="alteracao" style="display: none;">
                                                            <div>
                                                                <form action="../../controllers/cmcr.php?update3=<?PHP echo $peds['Ped_ret'] ?>" method="post">

                                                                    <div class="inputs_form_cad">
                                                                        <div class="inputGroup">
                                                                            <label for="">Inserir o Novo Aterro da Caçamba Retirada</label>

                                                                            <select id="aterro" name="aterro" class="nome_aterro">
                                                                                <option value=""></option>

                                                                                <?php
                                                                                mysqli_data_seek($aterross, 0);

                                                                                while ($p_aterros = $aterross->fetch_assoc()) { ?>

                                                                                    <option value='<?php echo $p_aterros['Nome_aterro']; ?>'>

                                                                                        <?php echo $p_aterros['Nome_aterro']; ?></option>

                                                                                <?php } ?>

                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <button input type="submit" name="acao">SALVAR</button>
                                                                </form>
                                                            </div>
                                                            <form action="../../controllers/reverse_servico.php" method="post">
                                                                <input type="text" name="id" value="<?PHP echo $base_osDados['num_pedido'] ?>" style="display:none">
                                                                <input type="text" name="tipo" value="<?PHP echo $peds['tipo_os'] ?>" style="display:none">
                                                                <input type="text" name="c_r" value="r" style="display:none">
                                                                <button type="button" onclick="alterar(this)">REVERTER SERVIÇO</button>
                                                            </form>

                                                        </div>
                                                    </div>
                                                </div>

                                                <?php

                                            } else {

                                                if ($peds['troca'] && $peds['tipo_os'] == 'Colocacao' && $peds['status'] == 'Retirar' || $peds['troca'] && $peds['status'] == 'Retirar' && $base_osDados['confirm_troca'] == 1) {
                                                ?>

                                                    <div class="card_trocas Rtroca">
                                                        <h3 class="h3_trocas"> <span class="aviso_troca">TROCA&nbsp;</span> (<b style="color: rgb(183, 0, 0);;">Retirada</b> Caçamba) &nbsp;:&nbsp;<?php echo $peds['Endereco']; ?>, &nbsp;<?php echo $peds['numero']; ?></h3>

                                                        <div class="conteudo_card">
                                                            <?php echo $peds['nome_cliente']; ?>
                                                            <br>
                                                            <br>
                                                            Endereço&nbsp;:
                                                            <span class="ende trocaColor">
                                                                <?php echo $peds['Endereco']; ?>&nbsp;Nº&nbsp;:

                                                                &nbsp;<?php echo $peds['numero']; ?>
                                                            </span>
                                                            <br>
                                                            Bairro/Complemento&nbsp;: <?php echo $base_osDados['bairro']; ?>&nbsp;-&nbsp;
                                                            <?php echo $peds['complemento']; ?>
                                                            <br>
                                                            Comentario&nbsp;:&nbsp;
                                                            <?php echo $peds['comentario']; ?>
                                                            <br>

                                                            Data de Retirada&nbsp;:

                                                            &nbsp;<?php $dataRetirar = new DateTime($peds['data_retirada']);
                                                                    echo $dataRetirar->format('d/m/Y')
                                                                    ?>
                                                            <br>

                                                            Numero do Pedido&nbsp;:

                                                            <span class="num_ped"><?php echo $peds['Ped_ret']; ?></span>
                                                            <br>
                                                            Caçamba&nbsp;:

                                                            <?php echo $peds['cacamba']; ?><br> <br>
                                                            <form action="../../controllers/cmcr.php?update3=<?PHP echo $peds['Ped_ret'] ?>" method="post" class="no_edit">

                                                                <div class="inputs_form_cad">
                                                                    <div class="inputGroup">
                                                                        <label for="">Inserir o Novo Aterro da Caçamba Retirada</label>

                                                                        <select id="aterro" name="aterro" class="nome_aterro">
                                                                            <option value=""></option>

                                                                            <?php
                                                                            mysqli_data_seek($aterross, 0);

                                                                            while ($p_aterros = $aterross->fetch_assoc()) { ?>

                                                                                <option value='<?php echo $p_aterros['Nome_aterro']; ?>'>

                                                                                    <?php echo $p_aterros['Nome_aterro']; ?></option>

                                                                            <?php } ?>

                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <button input type="submit" class="no-print" name="acao">RETIRAR</button>

                                                            </form>
                                                        </div>
                                                    </div>
                                                <?php } else if ($peds['troca'] == "" && $peds['tipo_os'] == 'Colocacao' && $peds['status'] == 'Retirar' || $peds['troca'] && $peds['tipo_os'] == 'Troca' && $peds['status'] == 'Retirar' && $base_osDados['confirm_troca'] == 0) { ?>


                                                    <div class="card_retirar">

                                                        <h3 class="h3_retirar">Retirada :&nbsp;&nbsp;<?php echo $peds['Endereco']; ?>, &nbsp;<?php echo $peds['numero']; ?></h3>

                                                        <div class="conteudo_card">
                                                            <?php echo $peds['nome_cliente']; ?>
                                                            <br>
                                                            <br>

                                                            Endereço&nbsp;:
                                                            <span class="ende retiradaColor">

                                                                <?php echo $peds['Endereco']; ?>&nbsp;Nº&nbsp;:

                                                                <?php echo $peds['numero']; ?>
                                                            </span>
                                                            <br>

                                                            Bairro/Complemento&nbsp;: <?php echo $base_osDados['bairro']; ?>&nbsp;-&nbsp;
                                                            <?php echo $peds['complemento']; ?>
                                                            <br>

                                                            Comentario&nbsp;:&nbsp;&nbsp;
                                                            <?php echo $peds['comentario']; ?>

                                                            <br>



                                                            Data de Retirada&nbsp;:&nbsp;

                                                            &nbsp;<?php $dataRetirar = new DateTime($peds['data_retirada']);
                                                                    echo $dataRetirar->format('d/m/Y')
                                                                    ?>&nbsp;&nbsp;&nbsp;
                                                            <br>

                                                            Numero do Pedido&nbsp;:

                                                            <span class="num_ped"><?php echo $peds['Ped_ret']; ?></span>
                                                            <br>
                                                            Caçamba&nbsp;:

                                                            <?php echo $peds['cacamba']; ?><br>

                                                            <form action="../../controllers/cmcr.php?update3=<?PHP echo $peds['Ped_ret'] ?>" method="post" class="no_edit">
                                                                <div class="inputs_form_cad">
                                                                    <div class="inputGroup">
                                                                        <label for="">Inserir o Novo Aterro da Caçamba Retirada</label>

                                                                        <select id="aterro" name="aterro" class="nome_aterro">
                                                                            <option value=""></option>

                                                                            <?php
                                                                            mysqli_data_seek($aterross, 0);

                                                                            while ($p_aterros = $aterross->fetch_assoc()) { ?>

                                                                                <option value='<?php echo $p_aterros['Nome_aterro']; ?>'>

                                                                                    <?php echo $p_aterros['Nome_aterro']; ?></option>

                                                                            <?php } ?>

                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <button input type="submit" name="acao" class="no-print">RETIRAR</button>

                                                                <
                                                                    </form>
                                                        </div>

                                                    </div>

                                        <?php   }
                                            }
                                        } ?>

                                </td>

                            </tr>









                        <?php
                                } ?>







                        </table>



                    </div>

                <?php }

                ?>
                <script>
                    totais_Tresumo();

                    // Update Summary Cards
                    function updateSummaryCards() {
                        const entregas = document.getElementById('td_Tentregas').textContent || 0;
                        const trocas = document.getElementById('td_Ttrocas').textContent || 0;
                        const retiradas = document.getElementById('td_Tretiradas').textContent || 0;
                        const total = document.getElementById('td_TTotais').textContent || 0;

                        document.getElementById('total-servicos-hoje').textContent = total;
                        document.getElementById('total-entregas').textContent = entregas;
                        document.getElementById('total-trocas').textContent = trocas;
                        document.getElementById('total-retiradas').textContent = retiradas;

                        // Count active drivers
                        const motoristas = document.querySelectorAll('.count_motorista').length;
                        document.getElementById('total-motoristas').textContent = motoristas;

                        // Count OK services
                        const servicosOK = document.querySelectorAll('.servico_OK').length;
                        const servicosPendentes = document.querySelectorAll('.card_colocacao, .card_retirar, .card_trocas').length;

                        // document.getElementById('status-ok').textContent = servicosOK;
                        // document.getElementById('status-pendente').textContent = servicosPendentes;
                    }

                    // Call after page loads
                    setTimeout(updateSummaryCards, 500);
                </script>

                <?php
                // include_once('../Elements/rodape.php');




                if (isset($_SESSION['motorista'])) {
                    echo "<script>";
                    echo "filtro_m_servicos('" . $_SESSION['motorista'] . "');";
                    echo "noAcessMenu()";
                    echo "</script>";
                } else {
                    echo "<script>";
                    echo "acess();";
                    echo "</script>";
                }

                if (isset($_SESSION['acao']) && ($_SESSION['acao'] == 'Observador' || $_SESSION['acao'] == 'Consulta')) {
                    echo "<script>";
                    echo "noAcessEdit();";
                    echo "</script>";
                }


                ?>


            </div>

        </div>

    </div>

</body>



<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.5.2/jquery.min.js">



</script>

</html>