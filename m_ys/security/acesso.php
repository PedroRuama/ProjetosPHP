<?php

function temAcesso($nomeDaTela)
{
    // Verifica se a sessão existe
    if (!isset($_SESSION['permissoes'])) {
        return false;
    }elseif($_SESSION['permissoes']->$nomeDaTela == 1){   
        // echo $_SESSION['permissoes']->$nomeDaTela;    1
        return true;
    }else{
        // echo $_SESSION['permissoes']->$nomeDaTela;    0
        return 0;
    }
    return false;

}


function erro_acesso($titulo, $texto)
{
    $_SESSION['swal_alert'] = [
        'title' => $titulo,
        'text'  => $texto,
        'icon'  => 'error'
    ];
    // header("Location: ../index.php");
    echo "<script>window.location.href = '../../index.php';</script>";
    exit;
}
