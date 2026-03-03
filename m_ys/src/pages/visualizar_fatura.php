<?php
// src/pages/visualizar_fatura.php

// Exibe erros para facilitar o debug se algo mais der errado
/* ini_set('display_errors', 1);
 * ini_set('display_startup_errors', 1);
 * error_reporting(E_ALL); */

// 1. CORREÇÃO DOS CAMINHOS
// Sai de src/pages/ (../../) para acessar BD e payments na raiz
require_once __DIR__ . '/../../BD/conexao_pdo.php'; 
require_once __DIR__ . '/../../payments/email_faturas.php';

// 2. CAPTURA DO ID (Com tratamento para link quebrado)
$cora_id = $_GET['id'] ?? '';

// Se o ID estiver vazio, tenta pegar a primeira chave da URL (ex: ?inv_...)
if (empty($cora_id)) {
    $keys = array_keys($_GET);
    if (!empty($keys) && strpos($keys[0], 'inv_') === 0) {
        $cora_id = $keys[0];
    }
}

// 3. VALIDAÇÃO
if (strlen($cora_id) < 10 || !preg_match('/^[a-zA-Z0-9_\-]+$/', $cora_id)) {
    die("<div style='font-family:sans-serif; text-align:center; padding:50px;'>
            <h2>Link inválido ou expirado ⚠️</h2>
            <p>Verifique se o endereço está correto.</p>
         </div>");
}

try {
    // 4. BUSCA A FATURA
    $stmt = $pdo->prepare("SELECT * FROM faturas_cora WHERE cora_id = :cid LIMIT 1");
    $stmt->execute(['cid' => $cora_id]);
    $fatura = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$fatura) {
        die("<div style='font-family:sans-serif; text-align:center; padding:50px;'><h2>Fatura não encontrada 🚫</h2></div>");
    }

    // 5. BUSCA OS ITENS DA FATURA
    $stmtItens = $pdo->prepare("SELECT num_pedido_os FROM faturas_itens_os WHERE id_fatura = :fid");
    $stmtItens->execute(['fid' => $fatura['id']]);
    $idsPedidos = $stmtItens->fetchAll(PDO::FETCH_COLUMN);
    $listaIds = implode(',', $idsPedidos);

    // 6. PREPARA AS OPÇÕES DE EXIBIÇÃO
    $temBoleto = !empty($fatura['linha_digitavel']);
    $temPix    = !empty($fatura['pix_emv']);

    // 7. GERA O HTML (Usando a mesma função do e-mail)
    $htmlContent = processar_body_pendente(
        $pdo,
        $fatura['cliente_nome'],
        $fatura['cliente_doc'],
        $listaIds,
        $fatura['data_vencimento'],
        [
            'usa_boleto'      => $temBoleto,
            'linha_digitavel' => $fatura['linha_digitavel'],
            'link_boleto_pdf' => $fatura['link_boleto'],
            'usa_pix'         => $temPix,
            'pix_emv'         => $fatura['pix_emv'],
            'link_publico'    => null // Null para não gerar loop de link
        ]
    );

    // 8. RENDERIZAÇÃO FINAL
    ?>
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Fatura - Mundial Entulhos</title>
        <meta name="robots" content="noindex, nofollow">
        <style>
            body { background-color: #f0f2f5; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
            .container-fatura { max-width: 600px; margin: 30px auto; background: white; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; }
            @media (max-width: 600px) { 
                .container-fatura { margin: 0; width: 100%; border-radius: 0; box-shadow: none; }
                body { background-color: #fff; }
            }
        </style>
    </head>
    <body>
        <div class="container-fatura">
            <?php echo $htmlContent; ?>
        </div>
        
        <div style="text-align:center; margin:20px 0; color:#888; font-size:12px; padding-bottom: 20px;">
            <p>🔒 Ambiente Seguro • Mundial Entulhos</p>
        </div>
    </body>
    </html>
    <?php

} catch (Exception $e) {
    die("Erro interno ao carregar a fatura: " . $e->getMessage());
}
?>
