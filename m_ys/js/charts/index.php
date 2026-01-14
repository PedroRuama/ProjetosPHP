<?php
include_once '../mundial/conexao.php';


// e se fazer uma função onde recebe qual grafico e ele retorna o bloco do grafico 
// num switch msm, sifoda 



?>



<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="../../css/relatorios.css">
    <!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
</head>

<body>

    <div class="chart-container">
        <h2>Top 10 Clientes</h2>
        <canvas id="salesChart"></canvas>
    </div>
    <div class="chart-container">
        <h2>Produtos Mais Vendidos</h2>
        <canvas id="productsChart"></canvas>
        <h2>Produtos Mais Vendidos</h2>
        <canvas id="productsChart"></canvas>
    </div>

    <!-- <script src="./charts.js"></script> -->
</body>

</html>