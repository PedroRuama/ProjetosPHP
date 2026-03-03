<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

include_once __DIR__ . ('/../Elements/menu.php');


require_once __DIR__ . '/../../security/acesso.php';
if (!temAcesso('CadUser') ) {
    erro_acesso('Acesso Negado', 'Você não tem acesso permitido à essa página! Deslogado por motivos de segurança.');
}


?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=0.9">
    <link rel="stylesheet" href="../../css/datas.css">
    <link rel="stylesheet" href="../../css/form_cadastro_usuario.css">


</head>

<?php

$user = $_SESSION['usuario'];

// VISÃO consulta pedido em aberto

$sessin_tabela =  mysqli_query($conexao, "select * from cadastro where USUARIO = '$user' and (sessao = 'USUARIO' or sessao = 'ADMINISTRADOR')") or die($mysqli_error);

while ($pagina = $sessin_tabela->fetch_assoc()) {

    $row = mysqli_num_rows($sessin_tabela);

    $_SESSION['pagina'] =  $pagina['USUARIO'];
}

?>





<body>




    <div class="Box-Dashbord">
        <div class="Conteudo-Dashbord">
            <br>
            <div class="dashboard-header" id="header_dash">
                <div class="header_div">
                    <div class="header-left">
                        <h1 class="page-title">Cadastro de Usuários do Sistema</h1>
                        <p class="page-subtitle">Gerencie novos Usuários, acesso à telas e permissões</p>
                    </div>
                    <div class="header-controls">


                        <button class="btn-add-order" name="NewUser" type="button" onclick="show_Add_div(this)"> + Novo Usuário</button>
                        <!-- <button type="button" class="btn-add-order3" name="limpar" onclick="busc(this)"> Limpar Filtro Tabela </button> -->



                    </div>

                </div>
                <br>

                <div class="div_AdicionarNovo2" name="NewUser">
                    <form action="../../controllers/cadastrar_usuario.php" method="post">

                        <h2> Cadastro Usuário</h2>
                        <div class="forms__">
                            <div class="inputGroup">
                                <label>Ativar/Desativar</label>

                                <input type="hidden" value="" name="codigo_user">
                                <input type="checkbox" id="lock" value="1" name="token_user">
                                <label for="lock" class="lock-label">
                                    <span class="lock-wrapper">
                                        <span class="shackle"></span>
                                        <svg
                                            class="lock-body"
                                            viewBox="0 0 28 28"
                                            fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                fill-rule="evenodd"
                                                clip-rule="evenodd"
                                                d="M0 5C0 2.23858 2.23858 0 5 0H23C25.7614 0 28 2.23858 28 5V23C28 25.7614 25.7614 28 23 28H5C2.23858 28 0 25.7614 0 23V5ZM16 13.2361C16.6137 12.6868 17 11.8885 17 11C17 9.34315 15.6569 8 14 8C12.3431 8 11 9.34315 11 11C11 11.8885 11.3863 12.6868 12 13.2361V18C12 19.1046 12.8954 20 14 20C15.1046 20 16 19.1046 16 18V13.2361Z"
                                                fill="white"></path>
                                        </svg>
                                    </span>
                                </label>
                            </div>
                            <div class="inputGroup">
                                <label>Usuario</label>
                                <input size="30" onkeyup="maiuscula(this)" minlength="3" maxlength="45" type="name" name="nome_user" id="nome_user" value="" required>
                            </div>
                            <div class="inputGroup">
                                <label>Senha</label>
                                <input minlength="3" type="password" name="senha_user" id="senha_user" value="" required>
                            </div>
                            <div class="inputGroup">
                                <label>Email</label>
                                <input size="25" minlength="1" onkeyup="minuscula(this)" maxlength="35" type="email" name="email_user" id="email_user" value="" required>
                            </div>
                            <div class="inputGroup">
                                <label>Telefone de contato</label>
                                <input size="10" minlength="11" maxlength="11" type="numero" name="telefone_user" id="telefone" value="" required>
                            </div>
                            <div class="inputGroup">
                                <p class="label_select">Tipo Usuário</p>

                                <select name="ACESSO_user" required>
                                    <option value=""></option>

                                    <option value="ADMIN">ADMINISTRADOR</option> <!-- tem acesso a todos os cadastros dentro do sistema -->
                                    <option value="USER">USER</option> <!-- tem acesso apenas aos cadastros que ele mesmo cria dentro do sistema -->

                                </select>
                            </div>
                            <div class="inputGroup">
                                <p class="label_select">Tipo Acesso</p>

                                <select name="acao_user" id="acao_user" onchange="verificarOpcao(this)" required>
                                    <option value=""></option>
                                    <option value="Geral">Acesso Geral</option> <!-- tem acesso padrão a todas as telas do sistema -->
                                    <option value="Resumos">Resumos e Serviços</option> <!-- tem acesso padrão apenas aos resumos e serviços dos motoristas -->
                                    <option value="Observador">Observador Motorista</option>
                                    <option value="Consulta">Consulta</option> <!-- tem acesso padrão a todas as paginas mas não consegue fazer ações de -->

                                </select>
                            </div>

                            <div class="inputGroup" style="display: none;" id="inpt_obs_m">
                                <p class="label_select">Motorista Observado</p>

                                <select name="obs_m_user">
                                    <option value=""></option>
                                    <?php

                                    $sql_c_motorista =  mysqli_query($conexao, "select * from base_motorista order by nome_motorista") or die($mysqli_error);

                                    while ($b_motorista = $sql_c_motorista->fetch_assoc()) { ?>

                                        <option value='<?php echo $b_motorista['nome_motorista']; ?>'>

                                            <?php echo $b_motorista['nome_motorista']; ?></option>

                                    <?php } ?>

                                </select>
                            </div>
                            <div class="inputGroup" style="align-items: center;">
                                <label class="label_select">Acesso Telas do Usuario</label>
                                <i class="fas fa-cog icon_Config" name='AcessPages' onclick="show_Add_div_modal(this)"></i>
                            </div>

                            <div class="div_AdicionarNovo" name="AcessPages">


                                <div style="display: flex; justify-content: space-between;">
                                    <h2>Configurar acesso específico do Usuário</h2>
                                    <div class="inputGroup"> <button type="button" class="new_btn" onclick="cancel_Add_div_modal()">Fechar</button> </div>
                                </div>
                                <br>
                                <div class="tabela-base">
                                    <div class="table-wrapper">
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th style="text-align:center">Tela</th>
                                                    <th style="text-align:center">Acesso</th>

                                                </tr>

                                            </thead>

                                            <tbody>


                                                <tr>
                                                    <td>Base Pedidos</td>
                                                    <td> <input class="switch" name="BasePedidos" type="checkbox" checked="true"></td>
                                                </tr>
                                                <tr>
                                                    <td>Serviços Motoristas</td>
                                                    <td> <input class="switch" name="ServicosMotoristas" type="checkbox" checked="true"></td>
                                                </tr>
                                                <tr>
                                                    <td>Resumos</td>
                                                    <td> <input class="switch" name="Resumos" type="checkbox" checked="true"></td>
                                                </tr>
                                                <tr>
                                                    <td>Relatórios Operacionais</td>
                                                    <td> <input class="switch" name="RelatoriosOperacionais" type="checkbox" checked="true"></td>
                                                </tr>
                                                <tr>
                                                    <td>Relatórios Financeiros</td>
                                                    <td> <input class="switch" name="RelatoriosFinanceiros" type="checkbox" checked="true"></td>
                                                </tr>
                                                <tr>
                                                    <td>Contas à Receber</td>
                                                    <td> <input class="switch" name="ContasReceber" type="checkbox" checked="true"></td>
                                                </tr>
                                                <tr>
                                                    <td>Contas à Pagar</td>
                                                    <td> <input class="switch" name="ContasPagar" type="checkbox" checked="true"></td>
                                                </tr>
                                                <tr>
                                                    <td>Faturas</td>
                                                    <td> <input class="switch" name="FaturasCora" type="checkbox" checked="true"></td>
                                                </tr>
                                                <tr>
                                                    <td>Cad. Clientes</td>
                                                    <td> <input class="switch" name="CadCliente" type="checkbox" checked="true"></td>
                                                </tr>
                                                <tr>
                                                    <td>Cad. Veiculos</td>
                                                    <td> <input class="switch" name="CadVeiculos" type="checkbox" checked="true"></td>
                                                </tr>
                                                <tr>
                                                    <td>Cad. Motoristas</td>
                                                    <td> <input class="switch" name="CadMotorista" type="checkbox" checked="true"></td>
                                                </tr>
                                                <tr>
                                                    <td>Cad. Caçambas</td>
                                                    <td> <input class="switch" name="CadCacambas" type="checkbox" checked="true"></td>
                                                </tr>
                                                <tr>
                                                    <td>Cad. Aterros</td>
                                                    <td> <input class="switch" name="CadAterros" type="checkbox" checked="true"></td>
                                                </tr>
                                                <tr>
                                                    <td>Cad. Usuários</td>
                                                    <td> <input class="switch" name="CadUser" type="checkbox" checked="true"></td>
                                                </tr>

                                            </tbody>
                                        </table>
                                    </div>
                                    <br>

                                </div>

                            </div>

                            <div class="inputGroup">
                                <p class="label_select">Ação</p>

                                <select id="edicao" name="acao_form" required>

                                    <option value=""></option>

                                    <option value="NewUser">Adicionar novo Usuário</option>

                                    <option value="UpToken">Ativar/Desativar</option>

                                    <option value="EditContato">Editar Email/Telefone</option>

                                    <option value="EditTipoUser">Editar Tipo Usuário</option>

                                    <option value="EditTipoAcao">Editar Tipo Acesso</option>

                                    <!-- <option value="NewPass">Definir Nova Senha</option> -->

                                    <option value="UpdateAcessoTelas">Atualizar Acesso Páginas </option>
                                </select>
                            </div>
                        </div>
                        <button input type="submit" name="acao" class="btn consulta_block">Salvar</button>
                        <button class="new_btn" type="button" onclick="cancel_Add_div()">Cancelar</button>

                    </form>
                </div>

            </div>







            <div class="tabela-base">
                <!-- table-orders -->
                <div id="table_scroll" class="table-wrapper">
                    <table>



                        <thead>



                            <tr>


                                <th>ATIVO / DESATIVADO</th>

                                <th>USUARIO</th>

                                <th>TELEFONE</th>

                                <!-- <th>ACESSO</th>

                                                <th>TIPO</th> -->

                                <th>TIPO USUÁRIO</th>

                                <th>ACESSO</th>

                                <th>EMAIL</th>

                                <th>&nbsp;❌&nbsp;</th>

                        </thead>

                        <tbody>

                            <?php



                            $user_s =  mysqli_query($conexao, "select * from cadastro  order by Codigo_cliente DESC") or die($mysqli_error);

                            while ($cad = $user_s->fetch_assoc()) {

                            ?>

                                <tr>

                                    <td>
                                        <input type="checkbox" class="lock" name="token" <?php echo ($cad['TOKEN']) ? 'checked' : ''; ?> />
                                        <label for="lock" class="lock-label">
                                            <span class="lock-wrapper">
                                                <span class="shackle"></span>
                                                <svg
                                                    class="lock-body"
                                                    width=""
                                                    height=""
                                                    viewBox="0 0 28 28"
                                                    fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        fill-rule="evenodd"
                                                        clip-rule="evenodd"
                                                        d="M0 5C0 2.23858 2.23858 0 5 0H23C25.7614 0 28 2.23858 28 5V23C28 25.7614 25.7614 28 23 28H5C2.23858 28 0 25.7614 0 23V5ZM16 13.2361C16.6137 12.6868 17 11.8885 17 11C17 9.34315 15.6569 8 14 8C12.3431 8 11 9.34315 11 11C11 11.8885 11.3863 12.6868 12 13.2361V18C12 19.1046 12.8954 20 14 20C15.1046 20 16 19.1046 16 18V13.2361Z"
                                                        fill="white"></path>
                                                </svg>
                                            </span>
                                        </label>
                                    </td>

                                    <td><?php echo $cad['USUARIO']; ?></td>

                                    <td><?php echo $cad['telefone']; ?></td>

                                    <!--  <td><?php echo $cad['sessao']; ?></td> -->

                                    <td><?php echo $cad['ACESSO']; ?></td>

                                    <td><?php echo $cad['acao']; ?></td>


                                    <td><?php echo $cad['email']; ?></td>

                                    <td onclick="event.stopPropagation();" style="display: flex; gap: 10px; justify-content: center;">
                                        <button type="button" class="btn btn-primary"
                                            name="NewUser"
                                            style="padding: 5px 10px; margin: 0; background: var(--secondary-blue);"
                                            onclick="show_Add_div_(this, '<?php echo $cad['USUARIO']; ?>'), blockEditNamePass() ">
                                            <i class="fas fa-pencil-alt"></i>
                                        </button>

                                        <form action="../../controllers/delete.php" method="post" onsubmit="return confirm('Tem certeza que deseja deletar <?php echo $cad['USUARIO']; ?>?')">
                                            <input type="text" style="display: none;" value="<?php echo $cad['Codigo_cliente']; ?>" name="id">
                                            <input type="text" style="display: none;" value="cadastro" name="tabela">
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



        </div>





    </div>

</body>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
    function verificarOpcao(elemento) {
        // Verifica se o valor selecionado é 'Observador'
        var inpt_Observado = document.getElementById('inpt_obs_m');
        if (elemento.value === "Observador") {
            inpt_Observado.style = 'display: flex;'
        } else {
            inpt_Observado.style = 'display: none;'
        }
    }

    function blockEditNamePass() {
        let inpt_nome_user = document.getElementById('nome_user');
        let inpt_senha_user = document.getElementById('senha_user');
        inpt_nome_user.classList.add('disabled');
        inpt_senha_user.classList.add('disabled');
        inpt_senha_user.style = 'backgroundColor: #605c5c;'

    }

    // function autoFillTealsOpcao(elemento) {

    //     let AcessTelas_checks = document.getElementsByClassName('switch');
    //     if (elemento.value === "Observador") {

    //         for (let i = 0; i < AcessTelas_checks.length; i++) {
    //             const tela = AcessTelas_checks[i];
    //             const tela_nome = AcessTelas_checks[i].getAttribute('name');

    //             if (tela_nome != 'ServicosMotoristas' && tela_nome != 'resumos') {

    //             }

    //         }

    //     } else {
    //         inpt_Observado.style = 'display: none;'
    //     }
    // }

    $(document).ready(function() {


        $("input[name='nome_user']").blur(function() {


            var $codigo_user = $("input[name='codigo_user']");

            var $telefone_user_pedido = $("input[name='telefone_user']");

            var $email_user = $("input[name='email_user']");

            var $senha_user = $("input[name='senha_user']");

            var $acesso_user = $("select[name='ACESSO_user']");

            var $acao_user = $("select[name='acao_user']");

            var $obs_m_user = $("select[name='obs_m_user']");

            var $token_user = $("input[name='token_user']");



            var $checkboxLock = $("#lock");



            $.getJSON('../../funcoes/f_usuario.php', {

                matricula: $(this).val()

            }, function(json) {

                $codigo_user.val(json.codigo_user);

                $telefone_user_pedido.val(json.telefone_user);

                $senha_user.val(json.senha_user);

                $email_user.val(json.email_user);

                $acesso_user.val(json.ACESSO_user);

                $acao_user.val(json.acao_user);

                $obs_m_user.val(json.obs_m_user);

                $token_user.val(json.TOKEN_user);



                $checkboxLock.val(json.TOKEN_user);

                if (json.TOKEN_user == "1") {
                    $checkboxLock.prop("checked", true);
                } else {
                    $checkboxLock.prop("checked", false);
                }

                if (json.permissoes) {
                    atualizarSwitches(json.permissoes);

                    // Opcional: Se quiser ver o JSON string no input de texto "permissoes"
                    // console.log(JSON.stringify(json.permissoes))

                }

                let inpt_acao_user = document.getElementById('acao_user');
                verificarOpcao(inpt_acao_user);



                ;


            });





        });

    });
</script>
<script>
    $(document).ready(function() {

        // 1. Lógica do CLIQUE (Interface -> Value)
        // Toda vez que o usuário alterar o checkbox, atualiza o value
        $("#lock").change(function() {
            if ($(this).is(":checked")) {
                $(this).val("1");
            } else {
                $(this).val("0");
            }

            // Console log apenas para você testar se está mudando
            // console.log("Novo value do input: " + $(this).val());
        });




    });
</script>
<script>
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

    function show_Add_div_modal(btn) {
        const name = btn.getAttribute('name');
        // const blackout = document.getElementById('blackout');
        const divs = document.querySelectorAll('.div_AdicionarNovo');
        // cancel_Add_div_()
        // Hide all dialogs first
        divs.forEach(div => {
            div.classList.remove('active');
        });

        // Show the selected dialog
        const targetDiv = document.querySelector(`.div_AdicionarNovo[name="${name}"]`);
        if (targetDiv) {
            targetDiv.classList.add('active');
            // blackout.classList.add('active');
        }
    }



    function cancel_Add_div_modal() {
        // const blackout = document.getElementById('blackout');
        const divs = document.querySelectorAll('.div_AdicionarNovo');

        divs.forEach(div => {
            div.classList.remove('active');
        });

        // blackout.classList.remove('active');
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
        // o id aqui esta sendo o nome do usuario
        let divs = document.getElementsByClassName('div_AdicionarNovo2');
        let name = btn.getAttribute('name');
        console.log(id);

        for (let i = 0; i < divs.length; i++) {
            const element = divs[i];
            const divName = element.getAttribute('name');

            if (name == divName) {
                console.log('encontrado: ', element)
                element.style.display = 'flex'

                switch (name) {
                    case "NewUser":
                        let campo = element.querySelector("input[name='nome_user']");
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

    function atualizarSwitches(permissoesObj) {
        // 1. Percorre todos os inputs que tenham a classe 'switch'
        $('.switch').each(function() {

            // Pega o nome do input (ex: 'BasePedidos', 'CadUser')
            var nomeDaTela = $(this).attr('name');

            // 2. Verifica se esse nome existe dentro do objeto que veio do PHP
            if (permissoesObj && permissoesObj.hasOwnProperty(nomeDaTela)) {

                // Pega o valor (1 ou 0)
                var status = permissoesObj[nomeDaTela];

                // 3. Aplica o check. Se for 1 ou "1", marca. Se não, desmarca.
                $(this).prop('checked', (status == 1));

            } else {
                // Se a permissão não vier no JSON, desmarca por segurança
                $(this).prop('checked', false);
            }
        });
    }
</script>


</html>