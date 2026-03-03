<?php
if (file_exists("./BD/conexao.php")) include("./BD/conexao.php");

if (session_status() === PHP_SESSION_NONE) session_start();

$is_logged_in = isset($_SESSION['usuario']) ? true : false;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ystrategy / Login</title>
    <link rel="shortcut icon" href="./logo/logo.png" type="image/x-icon">
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.2/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <link rel="stylesheet" href="css/login.css?v=<?php echo time(); ?>">

    <style>
        div:where(.swal2-container) div:where(.swal2-popup) {
            background: rgba(2, 26, 15, 0.95) !important;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff !important;
        }
        div:where(.swal2-container) button.swal2-confirm { background: #04AA6D !important; color: white !important; }
    </style>
</head>

<body class="<?php echo $is_logged_in ? 'logged-in' : ''; ?>">

    <?php if ($is_logged_in): 
        ?>
        <div class="logged-container">
            <a href="./controllers/logout.php" style="position:fixed; top:20px; right:20px; z-index:9999; color:black;">[ SAIR ]</a>
            
        </div>
    <?php else: ?>

        <div class="background-orbits">
            <div class="orbit o1"></div>
            <div class="orbit o2"></div>
        </div>

        <div class="earth-container">
            <div class="earth-loader">
                <svg viewBox="0 0 500 500"><path d="M250,100 Q400,100 450,250 T250,400 Q100,400 50,250 T250,100 Z M150,200 L200,220 L180,250 Z M300,180 L350,200 L320,280 Z" /></svg>
                <svg viewBox="0 0 500 500"><path d="M100,150 L150,180 L120,220 Z M350,300 L400,320 L380,380 Z" /></svg>
                <svg viewBox="0 0 500 500"><path d="M200,100 L250,120 L220,180 Z M300,350 L350,380 L320,420 Z" /></svg>
                <svg viewBox="0 0 500 500"><path d="M50,250 L100,280 L80,320 Z M400,150 L450,180 L420,220 Z" /></svg>
            </div>
        </div>

        <div class="wrapper">
            <form action="./controllers/logar.php" method="post">
                <div class="divLogo"><img src="./logo/logo.png" alt="logo YStrategy"></div>
                <h1 class="form-title">Acesso Ystratgy</h1>
                
                <div class="input-box">
                    <input type="text" name="nome" id="nome2" placeholder="Usuário" required autocomplete="username">
                </div>
                <div class="input-box">
                    <input type="password" name="senha" id="senha2" placeholder="Senha" required autocomplete="current-password">
                </div>

                <button type="submit" class="btn">ENTRAR</button>
            </form>
        </div>

    <?php endif; ?>

    <?php if (isset($_SESSION['swal_alert'])): ?>
        <script>
            Swal.fire({
                title: "<?php echo $_SESSION['swal_alert']['title']; ?>",
                text: "<?php echo $_SESSION['swal_alert']['text']; ?>",
                icon: "<?php echo $_SESSION['swal_alert']['icon']; ?>",
                confirmButtonText: 'OK'
            });
        </script>
        <?php unset($_SESSION['swal_alert']); ?>
    <?php endif; ?>

</body>
</html>
