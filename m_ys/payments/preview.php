<?php
include '../BD/conexao_pdo.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1. Recebe os IDs da OS
$ids_os = $_POST['pedidos']; // Array [1001, 1002]
$lista_ids = implode(",", array_map('intval', $ids_os));

// 2. Busca OS e Dados do Cliente (JOIN manual ou duas queries para não travar tabela grande)
// Como base_os é grande, melhor buscar OS primeiro e depois cliente
$sql_os = "SELECT num_pedido, valor, codigo_cliente FROM base_os WHERE num_pedido IN ($lista_ids)";
$stmt = $pdo->query($sql_os);
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$pedidos) die("Nenhum pedido encontrado.");

// Verifica consistência (todos do mesmo cliente?)
$cod_cliente = $pedidos[0]['codigo_cliente'];
$valor_total = 0;

foreach ($pedidos as $p) {
    if ($p['codigo_cliente'] != $cod_cliente) die("Erro: Selecione pedidos do mesmo cliente!");
    $valor_total += $p['valor'];
}

// 3. Busca dados sensíveis na base_clientes (CPF, Email)
$sql_cli = "SELECT nome_cliente, CPF, email FROM base_clientes WHERE codigo_cliente = :cod";
$stmt_cli = $pdo->prepare($sql_cli);
$stmt_cli->execute(['cod' => $cod_cliente]);
$dados_cliente = $stmt_cli->fetch(PDO::FETCH_ASSOC);

if (empty($dados_cliente['CPF'])) {
    die("Erro: O cliente " . $dados_cliente['nome_cliente'] . " não possui CPF cadastrado na base_clientes.");
}

// Cálculo da Taxa Absorvida
$taxa = 1.70;
$liquido = $valor_total - $taxa;
?>

<form action="processar_emissao.php" method="POST">
    <h3>Fatura para: <?php echo $dados_cliente['nome_cliente']; ?></h3>
    <p>CPF/CNPJ: <?php echo $dados_cliente['CPF']; ?></p>
    
    <ul>
        <?php foreach($pedidos as $p) { echo "<li>OS: {$p['num_pedido']} - R$ {$p['valor']}</li>"; } ?>
    </ul>

    <hr>
    <p>Total a Cobrar: <strong>R$ <?php echo number_format($valor_total, 2, ',', '.'); ?></strong></p>
    <p style="color:red; font-size: 12px;">Custo boleto (empresa): R$ 1,70</p>

    <input type="hidden" name="ids_os_json" value="<?php echo htmlspecialchars(json_encode($ids_os)); ?>">
    <input type="hidden" name="cod_cliente" value="<?php echo $cod_cliente; ?>">
    <input type="hidden" name="valor_total" value="<?php echo $valor_total; ?>">
    
    <label>Vencimento:</label>
    <input type="date" name="vencimento" required value="<?php echo date('Y-m-d', strtotime('+3 days')); ?>">
    
    <button type="submit">EMITIR BOLETO</button>
</form>
