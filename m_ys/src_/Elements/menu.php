<?php

    // error_reporting(0);
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    if (!isset($_SESSION)) {

        session_start();
    }

    include_once('../../BD/conexao.php');
    include_once('../../chamadas_sql/chamadas_sql.php');
    include_once('../../funcoes.php');

    if (!isset($_SESSION['usuario']) && !isset($_SESSION['motorista'])) {

        header("Location: ../../index.php");

        exit;
    } else {
        $user1 = $_SESSION['motorista'];
        $user2 = $_SESSION['usuario'];
        $n = explode(' ', $user1);
        $pN = $n[0]; // 'Carlos'
        if (isset($user2)) {

            $user = $user2;
        } else {

            $user = $pN;
        }
    }

    $current_page = basename($_SERVER['PHP_SELF']);

    ?>

<!DOCTYPE html>

<html lang="pt-br">

<head>
    <!-- <link rel="stylesheet" href="./reset.css">
    <link rel="stylesheet" href="./index.css"> -->
    <!-- <link rel="stylesheet" href="../../css/navbar.css"> -->
    <link rel="stylesheet" href="../../css/menu.css">

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=0.9">
    <link rel="shortcut icon" href="../../logo/logo.png" type="image/x-icon">
    <title>Mundial Entulhos / Cadastros</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&amp;display=swap" rel="stylesheet" />
</head>

<body>
    <div class="desktop_bar">
        <div class="sidebar">
            <div class="alingH">
                <div class="logo_nav">
                </div>
                <div id="close-btn" class="close-btn">
                    <img src="icons/close.png" alt="fechar" class="img">
                </div>
            </div>
            <br>
            <br>
            <br>
            <div class="head_logo">
                <h1 class="icon">
                    <div class="logo_div">
                        <img src="../../logo/logo.png" alt="logo" class="img">
                    </div>
                    MUNDIAL ENTULHOS
                </h1>

            </div>
            <button class="sidebar-toggle-btn" id="sidebar-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <a class="block_">
                <!-- <i class="fas fa-home"></i> -->
                <i class="fas fa-user"></i>
                <?= $user ?>
            </a>
            <br>
            <a href="../pages/form_rt.php" class="no_motorista <?= $current_page === 'form_rt.php' ? 'active' : '' ?>">
                <!-- <i class="fas fa-home"></i> -->
                <i class="fas fa-paper-plane"></i>
                Base de Pedidos
            </a>
            <a href="
            <?php
               if ($_SESSION['ACESSO'] == 'FORMIGA') {
                   echo '../pages/form_m_servicos_NEW.php?se_FORMIGA';
               } else {
                   echo '../pages/form_m_servicos_NEW.php';
               } ?>"

                class="<?php
                       if ($current_page === 'form_m_servicos_NEW.php') {
                           echo 'active';
                       } elseif ($_SESSION['acao'] == 'Observador') {
                           '';
                       } else {
                       } ?>">

                <!-- <i class="fas fa-tree"> -->
                <i class="fas fa-truck"></i>
                </i>
                Serviços Motoristas
            </a>
            <a href="../pages/form_pedido.php" class="no_motorista <?= $current_page === 'form_pedido.php' ? 'active' : '' ?>">
                <!-- <i class="fas fa-recycle"></i> -->
                <i class="fas fa-plus-circle"></i>
                Incluir Novo Pedido
            </a>
            <a href="visao_geral.php" class="<?php
                                               if ($current_page === 'visao_geral.php') {
                                                   echo 'active';
                                               } else if ($_SESSION['acao'] === 'Observador') {
                                                   ' ';
                                               } else {
                                                   echo '';
                                               } ?>">
                <i class="fas fa-file-signature"></i>
                Resumos

                <a href="../pages/formulario_relatorio.php" class="no_motorista<?= $current_page === 'formulario_relatorio.php' ? 'active' : '' ?> ">
                    <i class="fas fa-chart-line"></i>
                    Relatórios Operacionais
                </a>

                <a href="formulario_relatorio_financias.php" class="no_motorista<?= $current_page === 'formulario_relatorio_financias.php' ? 'active' : '' ?> ">
                    <i class="fas fa-percentage"></i>
                    Relatórios Financeiros
                </a>

                <?php
                   // print_r($_SESSION);

                   ?>
                <a href="../pages/form_c_receber.php" class="no_motorista <?php
                                                                           if ($current_page === 'form_c_receber.php') {
                                                                               echo 'active';
                                                                           } elseif ($_SESSION['ACESSO'] != 'ADMIN') {
                                                                               echo 'block';
                                                                           } ?> ">
                    <i class="fas fa-dollar-sign"></i>
                    Contas a Receber
                </a>

                <a href="../pages/form_cadastro_valores.php" class="no_motorista<?= $current_page === 'form_cadastro_valores.php' ? 'active' : '' ?>">
                    <i class="fas fa-tags"></i>
                    Contas à pagar
                </a>

                <br>
                <br>
                <a href="#" class="no_motorista" id="open-btn2">
                    <i class="fas fa-folder-open"></i>
                    Acessar Cadastros
                </a>
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    Sair
                </a>
        </div>
    </div>

    <div class="box_nav">
        <div class="alingV">
            <div class="alingH" id="background_nav">
                <div class="icon" id="icon_menu">
                    <img src="icons/menu.png" alt="menu" class="img no-print" id="open-btn">
                    <div class="logo_div" id="logo_mobile">
                        <img src="logo/logo.png" alt="logo" class="img">
                    </div>
                </div>

                <nav class="sidenav" id="sidenav">
                    <div class="alingH">
                        <div class="logo_nav">
                        </div>
                        <div id="close-btn" class="close-btn">
                            <img src="icons/close.png" alt="fechar" class="img">
                        </div>
                    </div>

                </nav>

                <nav class="sidenav" id="sidenav2">
                    <button id="close-btn2">Voltar</button>

                    <ul>

                        <!-- <a href="form_cadastro_usuario.php">
                            <li>
                                <i class="fas fa-users"></i>Cad. Usuarios
                                
                            </li>
                        </a> -->
                        <a href="../pages/form_cadastro_cliente.php">
                            <li>
                                <i class="fas fa-user-tie"></i>
                                Cad. Clientes
                                <!-- &nbsp; <img src="icons/setaBranca.png" class="img" alt=""> -->
                            </li>
                        </a>
                        <a href="../pages/form_cadastro_veiculos.php">
                            <li>
                                <i class="fas fa-car"></i>
                                Cad. Veiculos
                                <!-- &nbsp; <img src="icons/setaBranca.png" class="img" alt=""> -->
                            </li>
                        </a>
                        <a href="../pages/form_cadastro_motorista.php">
                            <li>
                                <i class="fas fa-id-card"></i>
                                Cad. Motoristas
                                <!-- &nbsp; <img src="icons/setaBranca.png" class="img" alt=""> -->
                            </li>
                        </a>
                        <a href="../pages/form_cadastro_cacamba.php">
                            <li>
                                <i class="fas fa-dumpster"></i>
                                Cad. Caçambas
                                <!-- &nbsp; <img src="icons/setaBranca.png" class="img" alt=""> -->
                            </li>
                        </a>
                        <a href="../pages/form_cadastro_aterro.php">
                            <li>
                                <i class="fas fa-mountain"></i>
                                Cad. Aterros
                                <!-- &nbsp; <img src="icons/setaBranca.png" class="img" alt=""> -->
                            </li>
                        </a>

                    </ul>
                </nav>
            </div>
        </div>
    </div>

</body>

</html>

<script>
    document.body.style.zoom = "0.9";

    document.addEventListener('DOMContentLoaded', function() {
        // Mobile menu toggle
        var openBtn = document.getElementById('open-btn');
        var closeBtns = document.querySelectorAll('#close-btn');
        var sidebar = document.querySelector('.sidebar');

        // Cadastros menu toggle
        var openBtn2 = document.getElementById('open-btn2');
        var closeBtn2 = document.getElementById('close-btn2');
        var sidenav2 = document.getElementById('sidenav2');

        // Mobile menu open
        if (openBtn) {
            openBtn.addEventListener('click', function(e) {
                e.preventDefault();
                if (window.innerWidth <= 1024) {
                    sidebar.style.width = '60vw';
                    sidebar.style.padding = '1.5rem 0';
                }
            });
        }

        // Mobile menu close (handle all close buttons)
        closeBtns.forEach(function(closeBtn) {
            closeBtn.addEventListener('click', function(e) {
                e.preventDefault();
                if (window.innerWidth <= 1024) {
                    sidebar.style.width = '0';
                    sidebar.style.padding = '0';
                }
            });
        });

        // Cadastros menu open
        if (openBtn2) {
            openBtn2.addEventListener('click', function(e) {
                e.preventDefault();
                if (window.innerWidth >= 1024) {
                    sidenav2.style.width = '280px';
                } else {
                    sidenav2.style.width = '60vw';
                }
            });
        }

        // Cadastros menu close
        if (closeBtn2) {
            closeBtn2.addEventListener('click', function(e) {
                e.preventDefault();
                sidenav2.style.width = '0';
            });
        }

        // Handle consulta permission blocks
        if (acao == 'Consulta') {
            var Elements_block = document.getElementsByClassName('consulta_block');
            for (let element of Elements_block) {
                element.classList.add('block');
            }
        }
    });

    function noAcessMenu() {
        var no_menu = document.getElementsByClassName("no_motorista");
        for (let i = 0; i < no_menu.length; i++) {
            const element = no_menu[i];
            element.style.display = 'none'
        }
    }

    function delay(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    async function forceReload() {
        if ('caches' in window) {
            caches.keys().then(function(names) {
                for (let name of names) {
                    caches.delete(name);
                }
            }).then(() => {
                location.reload();
            });
        }

        document.getElementById("atualizar").style = "display:none";
        document.getElementById("msg_ok").style = "display:flex";

        while (true) {
            document.getElementById("msg_ok").innerHTML = 'Recarregando'
            for (let i = 0; i < 4; i++) {
                await delay(200);
                document.getElementById("msg_ok").innerHTML += " . ";
            }
        }
    }

    let acao = "<?php echo $_SESSION['acao']; ?>";

    function toggleSidebar() {
        const sidebar = document.querySelector('.sidebar');
        const content = document.querySelector('.Conteudo-Dashbord');
        const toggleBtn = document.getElementById('sidebar-toggle');

        if (!sidebar || !toggleBtn) return;

        const icon = toggleBtn.querySelector('i');

        sidebar.classList.toggle('collapsed');

        if (content) {
            content.classList.toggle('sidebar-collapsed');
        }

        if (sidebar.classList.contains('collapsed')) {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-chevron-right');
        } else {
            icon.classList.remove('fa-chevron-right');
            icon.classList.add('fa-bars');
        }
    }
</script>

<?php

   if (isset($_SESSION['motorista']) ||  $_SESSION['acao'] != 'Geral' && $_SESSION['acao'] != 'Consulta') {
       echo '<script> noAcessMenu() </script>';
   }

   ?>
