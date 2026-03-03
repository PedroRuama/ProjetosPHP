<?php
include_once __DIR__ . ('/../Elements/menu.php');




?>


<!DOCTYPE html>
<html lang="pt-br">

<head>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />

    <link href="../../css/form_cadastro_cliente.css" rel="stylesheet" />
    <link href="../../css/form_rt.css" rel="stylesheet" />
    <link href="../../css/datas.css" rel="stylesheet" />


</head>





<div class="Box-Dashbord">
    <div class="Conteudo-Dashbord">
        <div class="dashboard-header" id="header_dash">
            <div class="header_div">
                <div class="header-left">
                    <h1 class="page-title">Nota Fiscal Eletronica</h1>
                    <p class="page-subtitle">-------</p>
                </div>
                <div class="header-controls">
                    <button class="btn-export" onclick="window.location.href='../../excelExport/Exportar_clientes.php'">Exportar</button>
                    <button class="btn-add-order" name="NewCliente" type="button" onclick="novoCliente()"> + Novo Cliente</button>
                </div>

            </div>
        </div>

        
       
    </div>
</div>