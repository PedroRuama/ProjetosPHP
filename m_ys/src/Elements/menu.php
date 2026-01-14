 <?php

    // error_reporting(0);
    // error_reporting(E_ALL);
    // ini_set('display_errors', 1);

    if (!isset($_SESSION)) {

        session_start();
    }

    echo "<script> console.log('menu'); </script>";
    include_once __DIR__ . ('/../../BD/conexao.php');
    include_once __DIR__ . ('/../../funcoes.php');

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
        $inicial_nomeU = mb_substr($user, 0, 1, 'UTF-8');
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
     <title>Ystrategy Caçambas</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
     <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&amp;display=swap" rel="stylesheet" />
 </head>



 <body>
     <div class="desktop_bar">
         <div class="sidebar">
             <div class="alingH">
                 <div class="logo_nav">
                 </div>
                 <!-- <div id="close-btn" class="close-btn">
                     <img src="../../icons/close.png" alt="fechar" class="img">
                 </div> -->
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
                 <!-- <i class="fas fa-bars"></i> -->
                 <i class="fas fa-chevron-left"></i>
             </button>
             <a class="block_">
                 <!-- <i class="fas fa-home"></i> -->
                 <!-- <i class="fas fa-user"></i> -->
                 <!-- <div class="user-profile-icon"> -->
                 <!-- .user-profile-icon  -->
                 <div class="user-initial"><?php echo $inicial_nomeU; ?></div>
                 <span class="user-name"><?= $user ?> • <?= $_SESSION['ACESSO'] ?></span>
                 <!-- </div> -->

             </a>
             <br>
             <a href="../pages/form_rt.php" class="no_motorista <?= $current_page === 'form_rt.php' ? 'active' : '' ?>">
                 <!-- <i class="fas fa-home"></i> -->
                 <i class="fas fa-paper-plane"></i>
                 <span class="txt_menu"> Base de Pedidos </span>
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
                 <span class="txt_menu"> Serviços Motoristas </span>
             </a>
             <!-- <a href="../pages/form_pedido.php" class="no_motorista <?= $current_page === 'form_pedido.php' ? 'active' : '' ?>">
                 // <i class="fas fa-recycle"></i>
                 <i class="fas fa-plus-circle"></i>
                 <span class="txt_menu"> Incluir Novo Pedido </span>
             </a> -->
             <a href="visao_geral.php" class="<?php
                                                if ($current_page === 'visao_geral.php') {
                                                    echo 'active';
                                                } else if ($_SESSION['acao'] === 'Observador') {
                                                    ' ';
                                                } else {
                                                    echo '';
                                                } ?>">
                 <i class="fas fa-file-signature"></i>
                 <span class="txt_menu">Resumos</span>

                 <a href="../pages/formulario_relatorio.php" class="no_motorista <?= $current_page === 'formulario_relatorio.php' ? 'active' : '' ?> ">
                     <i class="fas fa-chart-line"></i>
                     <span class="txt_menu"> Relatórios Operacionais</span>
                 </a>

                 <a href="../pages/formulario_relatorio_financias.php?auto" class="no_motorista <?= $current_page === 'formulario_relatorio_financias.php' ? 'active' : '' ?> ">
                     <i class="fas fa-percentage"></i>
                     <span class="txt_menu"> Relatórios Financeiros</span>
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
                     <span class="txt_menu"> Contas a Receber</span>
                 </a>


                 <a href="../pages/form_cadastro_valores.php" class="no_motorista <?= $current_page === 'form_cadastro_valores.php' ? 'active' : '' ?>">
                     <i class="fas fa-tags"></i>
                     <span class="txt_menu"> Contas à pagar</span>
                 </a>

                 <a href="#" class="no_motorista" id="acess_cadastros" onclick="open_closeMenu(this)">
                     <i class="fas fa-folder-open"></i>
                     <span class="txt_menu"> Acessar Cadastros</span>
                 </a>
                 <a href="../../controllers/logout.php">
                     <i class="fas fa-sign-out-alt"></i>
                     <span class="txt_menu"> Sair </span>
                 </a>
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
             <!-- <button id="close-btn2">Voltar</button> -->
             <div id="back_btn_desk" class="close-btn" onclick="open_closeMenu(this)">
                 <img src="../../icons/setaBranca.png" style="transform: rotate(180deg);" alt="fechar" class="img">
             </div>
             <!-- <br>
             <br>
             <br>
             <br>
             <br> -->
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

                 <!-- <nav class="sidenav" id="sidenav">
                     <div class="alingH">
                         <div class="logo_nav">
                         </div>
                         
                     </div>
                 </nav> -->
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
         //   console.log("Reload em andamento")
         // Recarrega a página sem cache
         // location.reload(true); // true força o cache a ser ignorado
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
         const icon = toggleBtn.querySelector('i');

         sidebar.classList.toggle('collapsed');
         content.classList.toggle('sidebar-collapsed');

         if (sidebar.classList.contains('collapsed')) {
             icon.classList.remove('fa-chevron-left');

             icon.classList.add('fa-chevron-right');
             toggleBtn.style = "left: 15px"
             localStorage.setItem("collapsed_menu", 1);
             //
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
             for (let element of Elements_block) { // Método mais moderno (for...of)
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

    if (isset($_SESSION['motorista']) ||  $_SESSION['acao'] != 'Geral' && $_SESSION['acao'] != 'Consulta') {
        echo '<script> noAcessMenu() </script>';
    }


    ?>