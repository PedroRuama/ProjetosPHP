<?php

include_once __DIR__ . ('/../Elements/menu.php');
include_once __DIR__ . ('/../../BD/conexao.php');
include_once __DIR__ . ('/../../chamadas_sql/chamadas_sql.php');


require_once __DIR__ . '/../../security/acesso.php';
if (!temAcesso('CadVeiculos') ) {
    erro_acesso('Acesso Negado', 'Você não tem acesso permitido à essa página! Deslogado por motivos de segurança.');
}




?>

<?php
if (!isset($_SESSION)) {

    session_start();
}

$user = $_SESSION['usuario'];

// VISÃO consulta pedido em aberto

$sessin_tabela =  mysqli_query($conexao, "select * from cadastro where USUARIO = '$user' and (sessao = 'VEICULOS' or sessao = 'ADMINISTRADOR')") or die($mysqli_error);

while ($pagina = $sessin_tabela->fetch_assoc()) {

    $row = mysqli_num_rows($sessin_tabela);

    $_SESSION['pagina'] =  $pagina['USUARIO'];
}

?>


<head>
    <!-- <link rel="stylesheet" href="./reset.css">
     <link rel="stylesheet" href="./index.css"> -->
    <!-- <link rel="stylesheet" href="../../css/navbar.css"> -->
    <!-- <link rel="stylesheet" href="../../css/form_cadastro_veiculos.css"> -->
    <link rel="stylesheet" href="../../css/datas.css">
    <link rel="stylesheet" href="../../css/form_rt.css">

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=0.9">
    <link rel="shortcut icon" href="../../logo/logo.png" type="image/x-icon">

</head>

<body>
    <div class="Box-Dashbord">
        <div class="Conteudo-Dashbord">


            <div class="dashboard-header" id="header_dash">
                <div class="header_div">
                    <div class="header-left">
                        <h1 class="page-title">Cadastro Veiculo</h1>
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

                        <button class="btn-add-order" name="NewVeiculo" type="button" onclick="show_Add_div(this)"> + Novo Veículo</button>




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

                <div class="div_AdicionarNovo2" name="NewVeiculo">
                    <form action="../../controllers/cadastrar_veiculo.php" method="post">
                        <h2>Cadastro de Veiculos</h2>
                        <div class="forms__">
                            <div class="inputGroup">
                                <label for="" class="">Placa</label>
                                <input size="10" onkeyup="maiuscula(this)" minlength="7" maxlength="7" type="varchar" name="placa" id="placa" value="" placeholder="Placa">
                            </div>
                            <div class="inputGroup">
                                <label for="" class="">Nome</label>
                                <input size="29" onkeyup="maiuscula(this)" minlength="1" maxlength="25" type="varchar" name="nome_veiculo" id="nome_veiculo" value="" placeholder="">
                            </div>
                            <div class="inputGroup">
                                <label for="" class="">Chassi</label>
                                <input size="40" minlength="10" onkeyup="maiuscula(this)" maxlength="45" type="varchar" name="chassi" id="chassi" value="" placeholder="Chassi">
                            </div>
                            <div class="inputGroup">
                                <label for="" class="">Modelo</label>
                                <input minlength="1" maxlength="20" onkeyup="maiuscula(this)" type="modelo" name="modelo" id="modelo" value="" placeholder="modelo">
                            </div>
                            <div class="inputGroup">
                                <label for="" class="">Marca</label>
                                <input minlength="6" maxlength="14" onkeyup="maiuscula(this)" type="marca" name="marca" id="marca" value="" placeholder="marca">
                            </div>
                            <div class="inputGroup">
                                <label for="" class="">Ano</label>
                                <input size="14" minlength="4" maxlength="4" type="int" name="ano" id="ano" value="" placeholder="ano">
                            </div>
                            <div class="inputGroup">
                                <label for="" class="">licenciamento</label>
                                <input size="10" minlength="4" maxlength="4" type="int" name="licenciamento" id="licenciamento" value="" placeholder="licenciamento">
                            </div>
                            <div class="inputGroup">
                                <label for="" class="">Mês Licenciar</label>
                                <input type="mes_licenciar" name="mes_licenciar" id="mes_licenciar" minlength="1" maxlength="2" value="" placeholder="mes_licenciar">
                            </div>
                            
                            <button type="submit" class="btn consulta_block" name="acao">Salvar</button>
                              <button class="new_btn" type="button" onclick="cancel_Add_div()">Cancelar</button>
                        </div>
                    </form>
                </div>
            </div>







            <div class="tabela-base">
                <!-- table-orders -->
                <div id="table-wrapper">
                    <table>

                        <thead>


                            <tr>

                                <th>Id Veiculo</th>

                                <th>Placa</th>

                                <th>Nome</th>

                                <th>Chassi</th>

                                <th>Modelo</th>

                                <th>Marca</th>

                                <th>licenciado</th>
                                <th>Mês <br> licenciamento</th>

                                <th>❌</th>



                            </tr>

                        </thead>

                        <tbody>

                            <?php

                            while ($arquivos = $sql_c_placa->fetch_assoc()) { ?>



                                <tr>



                                    <td><?php echo $arquivos['id']; ?></td>

                                    <td><?php echo $arquivos['placa']; ?></td>

                                    <td><?php echo $arquivos['nome_veiculo']; ?></td>

                                    <td><?php echo $arquivos['chassi']; ?></td>

                                    <td><?php echo $arquivos['Modelo']; ?></td>

                                    <td><?php echo $arquivos['Marca']; ?></td>

                                    <td><?php echo $arquivos['Licenciado']; ?></td>

                                    <td><?php echo $arquivos['mes_licenciamento']; ?></td>

                                    <td>
                                        <form action="../../controllers/delete.php" method="post" onsubmit="return confirm('Tem certeza que deseja deletar <?php echo $arquivos['placa'] ?> da base de veículos?')">
                                            <input type="text" style="display: none;" value="<?php echo $arquivos['id'] ?>" name="id">
                                            <input type="text" style="display: none;" value="base_veiculo" name="tabela">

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
</body>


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