<?php
if (!isset($_SESSION)) {
    session_start();
}


// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// echo "<script> console.log('menu'); </script>";
include_once __DIR__ . ('/../../BD/conexao.php');
include_once __DIR__ . ('/../../funcoes.php');
require_once __DIR__ . ('/../../security/acesso.php');

// Adicionado !isset($_SESSION['cliente']) para não expulsar o cliente
if (!isset($_SESSION['usuario']) && !isset($_SESSION['motorista']) && !isset($_SESSION['cliente'])) {
    header("Location: ../../index.php");
    exit;
} else {

    // LÓGICA DE NOME DO USUÁRIO (ADAPTADA PARA CLIENTE)
    if (isset($_SESSION['cliente'])) {
        // Se for cliente, usa o nome do cliente
        $user2 = $_SESSION['cliente'];
        $n = explode(' ', $user2);
        $user = $n[0];
        $tipo_acesso_display = "CLIENTE";
    } elseif (isset($_SESSION['usuario'])) {
        $user = $_SESSION['usuario'];
        $tipo_acesso_display = $_SESSION['ACESSO'];
    } else {
        // Lógica do motorista (pegar primeiro nome)
        $user1 = $_SESSION['motorista'];
        $n = explode(' ', $user1);
        $user = $n[0];
        $tipo_acesso_display = "MOTORISTA";
    }

    // Pega a inicial
    $inicial_nomeU = mb_substr($user, 0, 1, 'UTF-8');
}

$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <link rel="stylesheet" href="../../css/menu.css">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=0.9">
    <link rel="shortcut icon" href="../../logo/logo.png" type="image/x-icon">
    <title>Ystratey Caçambas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&amp;display=swap" rel="stylesheet" />
</head>

<body>
    <div class="desktop_bar">
        <div class="sidebar">
            <div class="alingH">
                <div class="logo_nav"></div>
            </div>
            <br>
            <div class="head_logo">
                <div class="logo_div">
                    <img src="../../logo/logo.png" alt="logo" class="img">
                </div>
                <h1 class="icon">
                    <span class="txt_menu"> YSTRATEGY CAÇAMBAS </span>
                </h1>
            </div>
            <button class="sidebar-toggle-btn" id="sidebar-toggle" onclick="toggleSidebar()">
                <i class="fas fa-chevron-left"></i>
            </button>

            <a class="block_">
                <div class="user-initial"><?php echo $inicial_nomeU; ?></div>
                <span class="user-name"><?= $user ?> • <?= $tipo_acesso_display ?></span>
            </a>
            <br>

            <?php
            // ============================================================
            // INÍCIO DA LÓGICA DE EXIBIÇÃO DO MENU
            // ============================================================
            if (isset($_SESSION['ACESSO']) && $_SESSION['ACESSO'] == 'CLIENTE'):
            ?>

                <a href="../pages/form_cliente.php" class="<?= $current_page === 'form_cliente.php' ? 'active' : '' ?>">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <span class="txt_menu"> Minhas Faturas </span>
                </a>

                <a href="../../controllers/logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="txt_menu"> Sair </span>
                </a>

            <?php else:

            ?>

                <?php if (temAcesso('BasePedidos')) { ?>
                    <a href="../pages/form_rt.php" class="no_motorista <?= $current_page === 'form_rt.php' ? 'active' : '' ?>">
                        <i class="fas fa-paper-plane"></i>
                        <span class="txt_menu"> Base de Pedidos </span>
                    </a>
                <?php } ?>


                <?php if (temAcesso('ServicosMotoristas') || isset($_SESSION['motorista'])) { ?>
                    <a href="<?php
                                if (isset($_SESSION['ACESSO']) && $_SESSION['ACESSO'] == 'FORMIGA') {
                                    echo '../pages/form_m_servicos_NEW.php?se_FORMIGA';
                                } else {
                                    echo '../pages/form_m_servicos_NEW.php';
                                } ?>"
                        class="<?php
                                if ($current_page === 'form_m_servicos_NEW.php') {
                                    echo 'active';
                                } ?>">
                        <i class="fas fa-truck"></i>
                        <span class="txt_menu"> Serviços Motoristas </span>
                    </a>
                <?php } ?>

                <?php if (temAcesso('Resumos') || isset($_SESSION['motorista'])) { ?>
                    <a href="visao_geral.php" class="<?= $current_page === 'visao_geral.php' ? 'active' : '' ?>">
                        <i class="fas fa-file-signature"></i>
                        <span class="txt_menu">Resumos</span>
                    </a>
                <?php } ?>

                <?php if (temAcesso('RelatoriosOperacionais')) { ?>
                    <a href="../pages/formulario_relatorio.php" class="no_motorista <?= $current_page === 'formulario_relatorio.php' ? 'active' : '' ?> ">
                        <i class="fas fa-chart-line"></i>
                        <span class="txt_menu">Relatórios Operacionais</span>
                    </a>
                <?php } ?>

                <?php if (temAcesso('RelatoriosFinanceiros')) { ?>
                    <a href="../pages/formulario_relatorio_financias.php" class="no_motorista <?= $current_page === 'formulario_relatorio_financias.php' ? 'active' : '' ?> ">
                        <i class="fas fa-percentage"></i>
                        <span class="txt_menu">Relatórios Financeiros</span>
                    </a>
                <?php } ?>

                <?php if (temAcesso('ContasReceber')) { ?>
                    <a href="../pages/form_c_receber.php" class="no_motorista <?php
                                                                                if ($current_page === 'form_c_receber.php') {
                                                                                    echo 'active';
                                                                                } elseif (isset($_SESSION['ACESSO']) && $_SESSION['ACESSO'] != 'ADMIN') {
                                                                                    echo 'block';
                                                                                } ?> ">
                        <i class="fas fa-dollar-sign"></i>
                        <span class="txt_menu"> Contas à Receber</span>
                    </a>
                <?php } ?>

                <?php if (temAcesso('ContasPagar')) { ?>
                    <a href="../pages/form_cadastro_valores.php" class="no_motorista <?= $current_page === 'form_cadastro_valores.php' ? 'active' : '' ?>">
                        <i class="fas fa-tags"></i>
                        <span class="txt_menu"> Contas à Pagar</span>
                    </a>
                <?php } ?>

                <?php if (temAcesso('FaturasCora')) { ?>
                    <a href="../pages/faturas_cora_list.php" class="no_motorista <?= $current_page === 'faturas_cora_list.php' ? 'active' : '' ?>">
                        <i class="fas fa-university"></i>
                        <span class="txt_menu"> Faturas</span>
                    </a>
                <?php } ?>

                <a href="#" class="no_motorista" id="acess_cadastros" onclick="open_closeMenu(this)">
                    <i class="fas fa-folder-open"></i>
                    <span class="txt_menu">Acessar Cadastros</span>
                </a>

                <a href="../../controllers/logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="txt_menu"> Sair </span>
                </a>

            <?php endif; // FIM DO IF/ELSE DO MENU 
            ?>

            <br>

            <a class="direitos_autorais">
                <span class="txt_menu">
                    Todos Direitos reservados: @YSTRATEGY – CONSULTORIA E GESTÃO DE NEGÓCIOS<br>
                    R. Adelino Cardana, 293 - Bethaville I, Barueri - SP, 06401-147
                    Office Innovation – SALA 411
                    CONTATO: (11) 9 6796 – 3158
                </span>
            </a>
        </div>

        <nav class="sidenav" id="sidenav2">
            <div id="back_btn_desk" class="close-btn" onclick="open_closeMenu(this)">
                <img src="../../icons/setaBranca.png" style="transform: rotate(180deg);" alt="fechar" class="img">
            </div>
            <ul>
                <?php if (temAcesso('CadCliente')) { ?>
                    <a href="../pages/form_cadastro_cliente.php">
                        <li><i class="fas fa-user-tie"></i> Cad. Clientes</li>
                    </a>
                <?php } ?>

                <?php if (temAcesso('CadVeiculos')) { ?>
                    <a href="../pages/form_cadastro_veiculos.php">
                        <li><i class="fas fa-car"></i> Cad. Veiculos</li>
                    </a>
                <?php } ?>

                <?php if (temAcesso('CadMotorista')) { ?>
                    <a href="../pages/form_cadastro_motorista.php">
                        <li><i class="fas fa-id-card"></i> Cad. Motoristas</li>
                    </a>
                <?php } ?>

                <?php if (temAcesso('CadCacambas')) { ?>
                    <a href="../pages/form_cadastro_cacamba.php">
                        <li><i class="fas fa-dumpster"></i>Cad. Caçambas</li>
                    </a>
                <?php } ?>

                <?php if (temAcesso('CadAterros')) { ?>
                    <a href="../pages/form_cadastro_aterro.php">
                        <li><i class="fas fa-mountain"></i> Cad. Aterros</li>
                    </a>
                <?php } ?>

                <?php if (temAcesso('CadUser')) { ?>
                    <a href="../pages/form_cadastro_usuario.php">
                        <li><i class="fas fa-user"></i> Cad. Usuarios Sistema</li>
                    </a>
                <?php } ?>
            </ul>
        </nav>
    </div>

    <div class="box_nav">
        <div class="alingV">
            <div class="alingH" id="background_nav">
                <div class="icon icon_menu" id="open-btn">
                    <div id="icon_menu_mobile" class="open-btn" onclick="open_closeMenu(this)">
                        <img src="../../icons/menu.png" alt="menu" class="img no-print">
                    </div>

                    <div id="close-btn" class="close-btn" onclick="open_closeMenu(this)">
                        <img src="../../icons/close.png" alt="fechar" class="img">
                    </div>
                    <div id="back_btn" class="close-btn " onclick="open_closeMenu(this)">
                        <img src="../../icons/setaBranca.png" style="transform: rotate(180deg);" alt="fechar" class="img">
                    </div>

                    <div class="logo_div" id="logo_mobile">
                        <img src="../../logo/logo.png" alt="logo" class="img">
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>

<script>
    document.body.style.zoom = "0.9";

    function open_closeMenu(btn) {
        var iconMenu = document.getElementById('icon_menu_mobile');
        var closeBtn = document.getElementById('close-btn');
        var acessCads = document.getElementById('acess_cadastros');
        var voltarBtn = document.getElementById('back_btn');
        var menuBar = document.getElementsByClassName('sidebar')[0];
        var cadastrosBar = document.getElementById('sidenav2');
        var voltarBtn_desk = cadastrosBar.getElementsByClassName('close-btn')[0];

        switch (btn) {
            case iconMenu:
                menuBar.style = "width: var(--sidebar-width) !important;";
                closeBtn.style.display = "flex"
                iconMenu.style.display = "none"
                break;
            case closeBtn:
                menuBar.style = "width: 0vw !important;";
                closeBtn.style.display = "none"
                iconMenu.style.display = "flex"
                break;
            case acessCads:
                if (window.innerWidth >= 900) {
                    cadastrosBar.style = "width: var(--sidebar-width) !important;"
                    voltarBtn_desk.style = "display: flex;"
                } else {
                    cadastrosBar.style = "width: var(--sidebar-width) !important;"
                    closeBtn.style.display = "none"
                    voltarBtn.style = "display: flex";
                }
                break;
            case voltarBtn:
                cadastrosBar.style = "width: 0vw !important;"
                if (window.innerWidth >= 900) {
                    voltarBtn_desk.style = "display: none;"
                } else {
                    voltarBtn.style = "display: none";
                    closeBtn.style.display = "flex"
                }
                break;
            case voltarBtn_desk:
                cadastrosBar.style = "width: 0vw !important;"
                voltarBtn_desk.style = "display: none;"
                break;
            default:
                break;
        }
    }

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

    // Corrigido para evitar erro se 'acao' não estiver setado
    let acao = "<?php echo isset($_SESSION['acao']) ? $_SESSION['acao'] : ''; ?>";

    function toggleSidebar() {
        const sidebar = document.querySelector('.sidebar');
        const content = document.querySelector('.Conteudo-Dashbord');
        const toggleBtn = document.getElementById('sidebar-toggle');
        const icon = toggleBtn.querySelector('i');

        sidebar.classList.toggle('collapsed');
        // Verifica se 'content' existe antes de acessar classList (para evitar erros na pág nova)
        if (content) content.classList.toggle('sidebar-collapsed');

        if (sidebar.classList.contains('collapsed')) {
            icon.classList.remove('fa-chevron-left');
            icon.classList.add('fa-chevron-right');
            toggleBtn.style = "left: 15px"
            localStorage.setItem("collapsed_menu", 1);
        } else {
            icon.classList.remove('fa-chevron-right');
            icon.classList.add('fa-chevron-left');
            toggleBtn.style = "left: calc(var(--sidebar-width) - 15px);"
            localStorage.removeItem("collapsed_menu");
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (acao == 'Consulta') {
            var Elements_block = document.getElementsByClassName('consulta_block');
            for (let element of Elements_block) {
                element.classList.add('block');
            }
        }
        const collapsed_menu = localStorage.getItem("collapsed_menu");
        if (collapsed_menu) {
            toggleSidebar()
        }
    });
</script>

<?php
// lógica de restringir menus para motoristas ou usuários com restrição
if (isset($_SESSION['motorista']) ||  (isset($_SESSION['acao']) && $_SESSION['acao'] != 'Geral' && $_SESSION['acao'] != 'Consulta')) {
    echo '<script> noAcessMenu() </script>';
}
?>