<?php

include_once __DIR__ . ('/../Elements/menu.php');
include_once __DIR__ . ('/../../chamadas_sql/chamadas_sql.php');
include_once __DIR__ . ('/../../chamadas_sql/chamadas_fms.php');



require_once __DIR__ . '/../../security/acesso.php';
if (!temAcesso('CadMotorista') ) {
    erro_acesso('Acesso Negado', 'Você não tem acesso permitido à essa página! Deslogado por motivos de segurança.');
}


?>

<?php

if (!isset($_SESSION)) {

    session_start();
}


$user = $_SESSION['usuario'];

// VISÃO consulta pedido em aberto

$sessin_tabela =  mysqli_query($conexao, "select * from cadastro where USUARIO = '$user' and (sessao = 'MOTORISTA' or sessao = 'ADMINISTRADOR')") or die($mysqli_error);

while ($pagina = $sessin_tabela->fetch_assoc()) {

    $row = mysqli_num_rows($sessin_tabela);

    $_SESSION['pagina'] =  $pagina['USUARIO'];
}

?>





<?php

$data_comissao =  mysqli_query($conexao, "select * from consulta where tabela = 'motorista';") or die($mysqli_error);

while ($d_c_ = $data_comissao->fetch_assoc()) {

    $d_c_i =  $d_c_['entrega'];
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=0.9">
    <!-- <link rel="stylesheet" href="css/indexm.css">
    <link rel="stylesheet" href="css/servicos_m.css"> -->
    <link rel="stylesheet" href="../../css/datas.css">
    <!-- <link rel="stylesheet" href="../../css/form_cadastro_motorista.css"> -->
    <link rel="stylesheet" href="../../css/form_m_servicos.css">
    <link rel="stylesheet" href="../../css/form_rt.css">
</head>

<body>
    <div class=" Box-Dashbord">
        <div class="Conteudo-Dashbord">
            <div class="dashboard-header" id="header_dash">
                <div class="header_div">
                    <div class="header-left">
                        <h1 class="page-title">Cadastro Motoristas</h1>
                        <p class="page-subtitle">Visão geral do cadastro de veiculos</p>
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

                        <button class="btn-add-order" name="NewMoto" type="button" onclick="show_Add_div(this)"> + Motoristas</button>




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

                <div class="div_AdicionarNovo2" name="NewMoto">
                    <form method="get" action=".">

                        <input name="cep" type="hidden" id="cep" value="" size="10" maxlength="9" onblur="pesquisacep(this.value);" />

                        <input name="rua" type="hidden" id="rua" size="60" />

                        <input name="bairro1" type="hidden" id="bairro1" size="40" />

                        <input name="cidade" type="hidden" id="cidade" size="40" />

                        <input name="uf1" type="hidden" id="uf1" size="2" />

                        <input name="ibge" type="hidden" id="ibge" size="8" />

                    </form>


                    <form action="../../controllers/cadastrar_motorista.php" method="post">
                        <h2>Motoristas Cadastrados:</h2>
                        <br>
                        <div class="forms__">
                            <div class="inputGroup">
                                <label for="">Nome</label>
                                <input size="35" minlength="1" onkeyup="maiuscula(this)" maxlength="45" type="name" name="nome_m" id="nome2" value="" required>
                            </div>
                            <div class="inputGroup">

                                <label for="">Senha</label>
                                <input minlength="0" maxlength="8" size="12" type="password" name="mot_senha" id="mot_senha" value="" required>
                            </div>
                            <div class="inputGroup">
                                <label for="">Cep</label>
                                <input size="14" type="varchar" onblur="pesquisacep(this.value);" name="cep" id="ceps" value="" autocomplete="on" required /><br><br>
                            </div>
                            <div class="inputGroup">
                                <label for="">Endereço</label>
                                <input size="35" minlength="1" onkeyup="maiuscula(this)" maxlength="45" type="endereco" name="endereco" id="endereco" value="" required>
                            </div>
                            <div class="inputGroup">

                                <label for="">Numero</label>
                                <input size="13" minlength="0" maxlength="14" type="int" name="Numero" id="Numero" value="" required>
                            </div>
                            <div class="inputGroup">
                                <label for="">Complento</label>
                                <input minlength="0" maxlength="14" size="14" onkeyup="maiuscula(this)" type="varchar" name="complemento" id="complemento" value="" required>
                            </div>
                            <div class="inputGroup">
                                <label for="">Bairro</label>
                                <input minlength="0" maxlength="25" onkeyup="maiuscula(this)" type="varchar" name="bairro" id="bairro" value="" required>
                            </div>
                            <div class="inputGroup">

                                <label for="">Municipio</label>
                                <input minlength="0" maxlength="25" onkeyup="maiuscula(this)" type="varchar" name="municipio" id="municipio" value="" required>
                            </div>
                            <div class="inputGroup">

                                <label for="">UF</label>
                                <input minlength="2" size="10" maxlength="2" type="varchar" onkeyup="maiuscula(this)" name="uf" id="uf" value="" required>
                            </div>

                            <div class="inputGroup">

                                <label for="">CPF</label>
                                <input size="14" maxlength="11" type="int" name="cpf" id="cpf2" value="" required>
                            </div>
                            <div class="inputGroup">
                                <label for="">Rg</label>
                                <input size="14" maxlength="25" type="int" name="rg" id="rg" value="" required>
                            </div>
                            <div class="inputGroup">
                                <label for="">CNH</label>
                                <input size="14" maxlength="11" type="int" name="cnh" id="cnh" value="" required>
                            </div>
                            <div class="inputGroup">
                                <label for="">Vencimemto</label>
                                <input type="date" name="vencimento" id="vencimento" value='<?php echo date("Y-m-d"); ?>' required>
                            </div>
                            <div class="inputGroup">
                                <label for="">Telefone</label>
                                <input size="10" minlength="11" maxlength="11" type="numero" name="telefone_m" id="telefone" value="" required>
                            </div>
                            <div class="inputGroup">
                                <label for="">Nascimento</label>
                                <input type="date" name="nascimento" id="nascimento2" value='<?php echo date("Y-m-d"); ?>' required>
                            </div>
                            <div class="inputGroup">
                                <label for="">Cadastro</label>
                                <input size="10" name="cadastro" id="cadastro2" type='date' value='<?php echo date("Y-m-d"); ?>' required>
                            </div>


                            <button type="submit" name="acao" class="btn consulta_block">Salvar</button>
                            <button class="new_btn" type="button" onclick="cancel_Add_div()">Cancelar</button>
                        </div>

                    </form>

                </div>
            </div>


            <div class="tabela-resumo">
                <div class="container_tabelas">
                    <div class="alingV">
                        <h2 class="h1_title">Comissões por Motorista</h2>
                        <div class="">
                            <table class="table-wrapper">
                                <thead>
                                    <tr>

                                        <th style="text-align: center;">Motorista</th>
                                        <th style="text-align: center;" class="th_financeiro">Diurno</th>
                                        <th style="text-align: center;" class="th_financeiro">Noturno</th>
                                        <!-- <th style="text-align: center;" class="th_financeiro">Sem info</th> -->
                                        <th style="text-align: center;">Total</th>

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

            <div class="tabela-base">


                <table class="table-wrapper">





                    <thead>



                        <tr>

                            <th style="text-align: center;">Motorista</th>

                            <th style="text-align: center;">Endereço</th>

                            <th style="text-align: center;">Bairro</th>

                            <th style="text-align: center;">Cidade</th>

                            <th style="text-align: center;">CPF</th>

                            <th style="text-align: center;">RG</th>

                            <th style="text-align: center;">CNH</th>

                            <th style="text-align: center;">Vencimento</th>

                            <th style="text-align: center;">Data Nascimento</th>

                            <th style="text-align: center;">❌</th>



                        </tr>

                    </thead>

                    <tbody>

                        <?php while ($consulta_motorista = $sql_c_motorista_g->fetch_assoc()) { ?>



                            <tr>



                                <td><?php echo $consulta_motorista['nome_motorista']; ?>

                                </td>

                                <td><?php echo $consulta_motorista['end_motorista']; ?>-<?php echo $consulta_motorista['num_end_motorista']; ?>-<?php echo $consulta_motorista['complemento']; ?>

                                </td>

                                <td><?php echo $consulta_motorista['bairro_motorista']; ?>

                                </td>

                                <td><?php echo $consulta_motorista['Municipio_motorista']; ?>

                                </td>

                                <td><?php echo $consulta_motorista['Cpf_motorista']; ?>

                                </td>

                                <td><?php echo $consulta_motorista['Rg_motorista']; ?>

                                </td>

                                <td><?php echo $consulta_motorista['cnh']; ?></td>

                                <td><?php echo $consulta_motorista['vencimento_cnh']; ?>

                                </td>

                                <td><?php echo $consulta_motorista['nascimento']; ?></td>

                                <td>
                                    <form action="../../controllers/delete.php" method="post" onsubmit="return confirm('Tem certeza que deseja deletar <?php echo $consulta_motorista['nome_motorista']; ?> da base de motoristas?')">
                                        <input type="text" style="display: none;" value="<?php echo $consulta_motorista['id_motorista'] ?>" name="id">
                                        <input type="text" style="display: none;" value="base_motorista" name="tabela">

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


    <script>
        function limpa_formulário_cep() {

            //Limpa valores do formulário de cep.

            document.getElementById('endereco').value = ("");

            document.getElementById('bairro').value = ("");

            document.getElementById('municipio').value = ("");

            document.getElementById('uf').value = ("");

            document.getElementById('ibge').value = ("");

        }



        function meu_callback(conteudo) {

            if (!("erro" in conteudo)) {

                //Atualiza os campos com os valores.

                document.getElementById('endereco').value = (conteudo.logradouro);

                document.getElementById('bairro').value = (conteudo.bairro);

                document.getElementById('municipio').value = (conteudo.localidade);

                document.getElementById('uf').value = (conteudo.uf);

                document.getElementById('ibge').value = (conteudo.ibge);

            } //end if.
            else {

                //CEP não Encontrado.

                limpa_formulário_cep();

                alert("CEP não encontrado.");

            }

        }



        function pesquisacep(valor) {



            //Nova variável "cep" somente com dígitos.

            var cep = valor.replace(/\D/g, '');



            //Verifica se campo cep possui valor informado.

            if (cep != "") {



                //Expressão regular para validar o CEP.

                var validacep = /^[0-9]{8}$/;



                //Valida o formato do CEP.

                if (validacep.test(cep)) {



                    //Preenche os campos com "..." enquanto consulta webservice.

                    document.getElementById('endereco').value = "...";

                    document.getElementById('bairro').value = "...";

                    document.getElementById('cidade').value = "...";

                    document.getElementById('uf').value = "...";

                    document.getElementById('ibge').value = "...";



                    //Cria um elemento javascript.

                    var script = document.createElement('script');



                    //Sincroniza com o callback.

                    script.src = 'https://viacep.com.br/ws/' + cep + '/json/?callback=meu_callback';



                    //Insere script no documento e carrega o conteúdo.

                    document.body.appendChild(script);



                } //end if.
                else {

                    //cep é inválido.

                    limpa_formulário_cep();

                    alert("Formato de CEP inválido.");

                }

            } //end if.
            else {

                //cep sem valor, limpa formulário.

                limpa_formulário_cep();

            }

        };
    </script>


</body>

</html>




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

    function cancel_Add_div(btn) {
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