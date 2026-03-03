<?php

include_once __DIR__ . ('/../Elements/menu.php');
include_once __DIR__ . ('/../../chamadas_sql/chamadas_sql.php');


require_once __DIR__ . '/../../security/acesso.php';
if (!temAcesso('CadCacambas')) {
    erro_acesso('Acesso Negado', 'Você não tem acesso permitido à essa página! Deslogado por motivos de segurança.');
}

$hoje = date('Y,m,d');

?>

<?php

if (!isset($_SESSION)) {

    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);
$user = $_SESSION['usuario'];

// VISÃO consulta pedido em aberto


$sessin_tabela =  mysqli_query($conexao, "select * from cadastro where USUARIO = '$user' and (sessao = 'CAÇAMBA' or sessao = 'ADMINISTRADOR')") or die($mysqli_error);

while ($pagina = $sessin_tabela->fetch_assoc()) {

    $row = mysqli_num_rows($sessin_tabela);

    $_SESSION['pagina'] =  $pagina['USUARIO'];
}

?>



<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=0.9">
    <link rel="stylesheet" href="../../css/form_cadastro_cacamba.css">
    <link href="../../css/form_rt.css" rel="stylesheet" />
    <link href="../../css/datas.css" rel="stylesheet" />
</head>


<div class="Box-Dashbord">
    <div class="Conteudo-Dashbord">

        <div class="dashboard-header" id="header_dash">
            <div class="header_div">
                <div class="header-left">
                    <h1 class="page-title">Cadastro / Dados Caçambas</h1>
                    <p class="page-subtitle">Gerenciamento de Caçambas</p>
                </div>
                <div class="header-controls">

                    <button class="btn-export" onclick="window.location.href='../../excelExport/Exportar_clientes.php'">Exportar</button>
                    <button class="btn-add-order" name="NewCliente" type="button" onclick="show_Add_div_(this)"> + Nova Caçamba</button>

                </div>

            </div>
            <br>

            <div class="div_AdicionarNovo2" name="NewCliente">

                <form action="../../controllers/cadastrar_cacamba.php" method="post">
                    <h2> Incluir Caçamba</h2>
                    <div class="forms__">

                        <div class="inputGroup">
                            <label>Número</label>
                            <input size="10" minlength="1" maxlength="9" type="numero" name="numero" id="numero" value="" placeholder="Numero">
                        </div>

                        <div class="inputGroup">
                            <label>Observação</label>
                            <input size="50" minlength="1" maxlength="100" type="varchar" name="observacao" id="observacao" value="" placeholder=""><br><br>
                        </div>

                        <div class="inputGroup">
                            <label>Data de Compra</label>
                            <input size="45" minlength="0" maxlength="45" type="date" name="compra" id="compra" value='<?php echo date("Y-m-d"); ?>' placeholder="Data da compra">
                        </div>

                        <div class="inputGroup">
                            <label>Última Manutenção</label>
                            <input minlength="1" maxlength="20" type="date" name="manu" id="manu" value='<?php echo date("Y-m-d"); ?>' placeholder="data_manutenção"><br><br>
                        </div>

                        <div class="inputGroup">
                            <label>Quantidade de Manutenção</label>
                            <input minlength="0" maxlength="14" type="int" size="5" name="qtde_manu" id="qtde_manu" value="" placeholder="Qtde">
                        </div>

                        <div class="inputGroup">
                            <label>Data Descarte</label>
                            <input minlength="1" maxlength="20" type="date" name="data_descarte" id="manu" value='<?php echo date("Y-m-d"); ?>' placeholder="data_descarte"><br><br>
                        </div>

                        <button class="btn" type="submit">Cadastrar</button>
                        <button class="new_btn" type="button" onclick="cancel_Add_div_()">Cancelar</button>
                    </div>

                </form>
            </div>

        </div>

        <br>



        <div class="formulario_pesquisa_cacamba">



            <body>

                <div class="table-wrapper-cacamba">

                    <table BORDER="1" cellpadding="15">

                        <thead>



                            <tr>

                                <th>&nbsp;Numero&nbsp;</th>

                                <th>&nbsp;Observação&nbsp;</th>

                                <th>&nbsp;Data de Compra&nbsp;</th>

                                <th>&nbsp;Ultima Manutenção&nbsp;</th>

                                <th>&nbsp;Qtde de manutenções&nbsp;</th>

                                <th>&nbsp;Status&nbsp;</th>



                            </tr>

                        </thead>

                        <tbody>

                            <?php

                            while ($arquivos = $sql_c_cacamba->fetch_assoc()) { ?>



                                <tr>



                                    <td><a>&nbsp;<?php echo $arquivos['numero']; ?>&nbsp;</a></td>

                                    <td><a>&nbsp;<?php echo $arquivos['observacao']; ?>&nbsp;</a></td>

                                    <td><a>&nbsp;<?php echo $arquivos['data_compra']; ?>&nbsp;</a></td>

                                    <td><a>&nbsp;<?php echo $arquivos['ult_manutencao']; ?>&nbsp;</a></td>

                                    <td align="center"><a>&nbsp;<?php echo $arquivos['qtde_manutencao']; ?>&nbsp;</a></td>

                                    <td><a>&nbsp;<?php echo $arquivos['status']; ?>&nbsp;</a></td>





                                </tr>



                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </body>

        </div>
    </div>
</div>




<script src="../../js/mudar.js">

</script>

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