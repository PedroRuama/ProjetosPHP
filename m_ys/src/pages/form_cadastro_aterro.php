<?php

include_once __DIR__ . ('/../Elements/menu.php');
include_once __DIR__ . ('/../../chamadas_sql/chamadas_sql.php');



require_once __DIR__ . '/../../security/acesso.php';
if (!temAcesso('CadAterros')) {
    erro_acesso('Acesso Negado', 'Você não tem acesso permitido à essa página! Deslogado por motivos de segurança.');
}



?>

<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);


if (!isset($_SESSION)) {

    session_start();
}

$user = $_SESSION['usuario'];

// VISÃO consulta pedido em aberto

$sessin_tabela =  mysqli_query($conexao, "select * from cadastro where USUARIO = '$user' and (sessao = 'ATERRO' or sessao = 'ADMINISTRADOR')") or die($mysqli_error);

while ($pagina = $sessin_tabela->fetch_assoc()) {

    $row = mysqli_num_rows($sessin_tabela);

    $_SESSION['pagina'] =  $pagina['USUARIO'];
}

?>





<?php

$data_comissao =  mysqli_query($conexao, "select * from consulta where tabela = 'aterro';") or die($mysqli_error);

while ($d_c_ = $data_comissao->fetch_assoc()) {

    $d_c_i =  $d_c_['entrega'];
}

?>


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=0.9">
    <!-- <link rel="stylesheet" href="../../css/form_cadastro_aterro.css"> -->
    <link rel="stylesheet" href="../../css/datas.css">
    <link rel="stylesheet" href="../../css/form_m_servicos.css">
    <link rel="stylesheet" href="../../css/form_rt.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>




<script>
    $(document).ready(function() {

        // Quando o campo CEP (dentro de NewAterro) perde o foco
        $("div[name='NewAterro'] input[name='cep_aterro']").blur(function() {

            // 1. Define o contexto (a div pai específica onde você está digitando)
            var $container = $(this).closest("div[name='NewAterro']");

            // 2. Mapeia os inputs DENTRO dessa div (usando name em vez de id)
            var $endereco = $container.find("input[name='endereco_aterro']");
            var $bairro = $container.find("input[name='bairro_aterro']");
            var $municipio = $container.find("input[name='municipio_aterro']"); // Confirme se o name é 'cidade' ou 'municipio'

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
            // Corrigido para usar os nomes com "_aterro" conforme seu HTML
            $container.find("input[name='endereco_aterro']").val("");
            $container.find("input[name='bairro_aterro']").val("");
            $container.find("input[name='municipio_aterro']").val(""); // Note que no HTML é municipio_aterro

        }

    });
</script>


<div class="Box-Dashbord">
    <div class="Conteudo-Dashbord">
        <div class="dashboard-header" id="header_dash">
            <div class="header_div">
                <div class="header-left">
                    <h1 class="page-title">Cadastro Aterros</h1>
                    <p class="page-subtitle">Gerencie o cadastro Aterros disponiveis</p>
                </div>
                <div class="header-controls">

                    <!-- <select class="filter-dropdown">
                        <option>Período: Últimos 7 dias</option>
                        <option>Período: Últimos 30 dias</option>
                        </select> -->
                    <!-- <button class="btn-export" onclick="window.location.href='../../controllers/tipo_se_select.php?MUNDIAL'">Exportar</button> -->

                    <!--   -->

                    <button class="btn-add-order" name="NewAterro" type="button" onclick="show_Add_div(this)"> + Novo Aterro</button>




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

            <div class="div_AdicionarNovo2" name="NewAterro">
                <form method="get" action=".">

                    <input name="cep" type="hidden" id="cep" value="" size="10" maxlength="9" onblur="pesquisacep(this.value);" />

                    <input name="rua" type="hidden" id="rua" size="60" />

                    <input name="bairro1" type="hidden" id="bairro1" size="40" />

                    <input name="cidade" type="hidden" id="cidade" size="40" />

                    <input name="uf1" type="hidden" id="uf1" size="2" />

                    <input name="ibge" type="hidden" id="ibge" size="8" />

                </form>


                <form action="../../controllers/cadastrar_aterro.php" method="post">
                    <h2>Cadastrar Novo Aterro:</h2>
                    <br>
                    <div class="forms__">
                        <!-- <div class="inputGroup">
                            <label for="">Código atero</label>
                            <input size="10" minlength="1" maxlength="9" type="numero" name="codigo_aterro" id="numero">
                        </div> -->
                        <div class="inputGroup">

                            <label for="">Nome</label>
                            <input size="60" minlength="1" onkeyup="maiuscula(this)" maxlength="45" type="name" name="nome_aterro" id="nome2" value="">

                        </div>
                        <div class="inputGroup">

                            <label for="">Cep</label>
                            <input size="14" maxlength="25" type="int" name="cep_aterro" id="cep">
                        </div>
                        <div class="inputGroup">
                            <label for="">Endereço</label>
                            <input size="47" minlength="1" onkeyup="maiuscula(this)" maxlength="45" type="endereco"
                                name="endereco_aterro" id="endereco" value="">
                        </div>
                        <div class="inputGroup">
                            <label for="">Numero</label>
                            <input minlength="0" maxlength="14" type="int" name="Numero_aterro" id="Numero">
                        </div>
                        <div class="inputGroup">
                            <label for="">Bairro</label>
                            <input minlength="0" maxlength="25" size="22" onkeyup="maiuscula(this)" type="varchar" name="bairro_aterro"
                                id="bairro">
                        </div>
                        <div class="inputGroup">
                            <label for="">Municipio</label>
                            <input minlength="0" maxlength="25" onkeyup="maiuscula(this)" type="varchar" name="municipio_aterro"
                                id="municipio" value="">
                        </div>
                        <div class="inputGroup">

                            <label for="">Complemento</label>
                            <input minlength="0" maxlength="14" onkeyup="maiuscula(this)" type="varchar" name="complemento_aterro"

                                id="complemento" value="">


                        </div>
                        <div class="inputGroup">
                            <label for="">Comissão</label>
                            <input size="6" type="decimal" name="valor_aterro" id="valor_aterro" value="">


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
                    <h2 class="h1_title">Quantidade e valores gerados por Aterro</h2>
                    <div class="">
                        <table class="table-wrapper">





                            <thead>

                                <tr>

                                    <th style="text-align: center;">Aterro</th>

                                    <!-- <th>Valor</th> -->

                                    <th style="text-align: center;">Quantidade</th>

                                    <th style="text-align: center;">Valor Total</th>

                                    <!-- <th>❌</th> -->



                                </tr>

                            </thead>



                            <tbody>

                                <?php while ($arquivos = $consulta_aterro__->fetch_assoc()) { ?>



                                    <tr>



                                        <td><a><?php echo $arquivos['aterro']; ?></a></td>

                                        <!-- <td><a><?php echo $arquivos['valor']; ?></a></td> -->

                                        <td><a><?php echo $arquivos['qntd']; ?></a></td>

                                        <td><a>R$<?php echo $arquivos['Valor_total']; ?></a></td>



                                        <!-- <th><a href="?update2=<?PHP echo $arquivos['id'] ?>">🚫</a></th> -->



                                    </tr>



                                <?php } ?>





                            </tbody>

                        </table>
                        <?php

                        include_once __DIR__ . ('/../../datas/cal_at.php');

                        ?>
                    </div>
                </div>
            </div>
        </div>




        <div class="tabela-base">


            <table class="table-wrapper">





                <thead>



                    <tr>

                        <th style="text-align: center;">Nome</th>
                        <th style="text-align: center;">Endereço</th>
                        <th style="text-align: center;">Bairro</th>
                        <th style="text-align: center;">Cidade</th>
                        <th style="text-align: center;">❌</th>

                    </tr>

                </thead>

                <tbody>

                    <?php while ($consulta_aterro = $aterros_f->fetch_assoc()) { ?>



                        <tr>



                            <td style="text-align: center;"><?php echo $consulta_aterro['Nome_aterro']; ?>

                            </td>

                            <td style="text-align: center;"><?php echo $consulta_aterro['Endereco_aterro']; ?>

                            </td>

                            <td style="text-align: center;"><?php echo $consulta_aterro['Bairro_aterro']; ?>

                            </td>

                            <td style="text-align: center;"><?php echo $consulta_aterro['Cidade_aterro']; ?>

                            </td>

                            <td style="text-align: center;">
                                <form action="../../controllers/delete.php" method="post" onsubmit="return confirm('Tem certeza que deseja deletar <?php echo $consulta_aterro['Nome_aterro']; ?> da base de aterros?')">
                                    <input type="text" style="display: none;" value="<?php echo $consulta_aterro['id'] ?>" name="id">
                                    <input type="text" style="display: none;" value="base_aterro" name="tabela">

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