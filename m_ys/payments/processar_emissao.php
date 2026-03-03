<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Segurança básica de método
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("Método não permitido.");
}

include __DIR__ . '/../BD/conexao_pdo.php';
require_once __DIR__ . '/CoraService.php';
require_once __DIR__ . '/email_faturas.php';

try {
    // =============================================================================
    // RECEBIMENTO DOS DADOS BÁSICOS
    // =============================================================================

    if (!isset($_POST['ids_os_json']) || empty($_POST['ids_os_json'])) {
        throw new Exception("Erro: Nenhum pedido selecionado.");
    }
    
    $ids_raw = preg_replace('/[^0-9,]/', '', $_POST['ids_os_json']);
    $ids_os_array = explode(',', $ids_raw);

    $valor_total = floatval($_POST['valor_total'] ?? 0.00);
    $vencimento  = $_POST['vencimento'] ?? date('Y-m-d', strtotime('+3 days'));
    $cod_cliente = $_POST['cod_cliente'] ?? '';

    // Lista de e-mails para cópia 
    $emails_copia_raw = $_POST['final_emails_copia'] ?? '';
    $emails_copia_array = array_filter(explode(',', $emails_copia_raw));

    // =============================================================================
    // RECEBIMENTO E DECODIFICAÇÃO DO(s) SACADO(s) (VIA JSON)
    // =============================================================================

    if (!isset($_POST['sacado_payload_json']) || empty($_POST['sacado_payload_json'])) {
        throw new Exception("Erro Técnico: Dados do Pagante (JSON) não recebidos.");
    }

    // Decodifica o JSON enviado pelo JS
    $sacadoObj = json_decode($_POST['sacado_payload_json'], true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Erro ao ler dados do pagante: JSON Inválido.");
    }

    // Extração dos dados principais do JSON
    $sacado_nome  = trim($sacadoObj['nome'] ?? '');
    $sacado_doc   = preg_replace('/[^0-9]/', '', $sacadoObj['doc'] ?? '');
    $sacado_email = trim($sacadoObj['email'] ?? '');
    
    // Tratamento do Endereço vindo do JSON
    $end = $sacadoObj['endereco'] ?? [];
    
    $endereco_final = [
        'cep'         => preg_replace('/[^0-9]/', '', $end['cep'] ?? ''),
        'rua'         => trim($end['rua'] ?? ''),
        'numero'      => trim($end['numero'] ?? ''),
        'bairro'      => trim($end['bairro'] ?? ''),
        'cidade'      => trim($end['cidade'] ?? ''),
        'uf'          => trim($end['uf'] ?? ''),
        'complemento' => trim($end['comp'] ?? '') // O JS envia como 'comp'
    ];

    // Validações Básicas
    if (empty($sacado_nome) || empty($sacado_doc)) {
        throw new Exception("Nome e Documento do Pagante são obrigatórios.");
    }
    if (empty($endereco_final['rua']) || empty($endereco_final['cep'])) {
        throw new Exception("Endereço do pagante está incompleto (Rua/CEP).");
    }

    // =============================================================================
    // INÍCIO DA TRANSAÇÃO
    // =============================================================================
    $pdo->beginTransaction();

    // VERIFICAÇÃO DE DUPLICIDADE
    $placeholders = implode(',', array_fill(0, count($ids_os_array), '?'));
    $sql_dup = "SELECT i.num_pedido_os 
                FROM faturas_itens_os i
                INNER JOIN faturas_cora f ON i.id_fatura = f.id
                WHERE i.num_pedido_os IN ($placeholders) 
                AND f.status = 'PENDENTE'";

    $stmt_check = $pdo->prepare($sql_dup);
    $stmt_check->execute($ids_os_array);
    $ja_faturados = $stmt_check->fetchAll(PDO::FETCH_COLUMN);

    if (count($ja_faturados) > 0) {
        throw new Exception("Os seguintes pedidos já possuem faturas: " . implode(', ', $ja_faturados));
    }

    // =============================================================================
    // LÓGICA DE CADASTRO NOVO (SE FOR TEMP + SALVAR)
    // =============================================================================
    
    // O JS envia boolean true/false
    $salvar_novo = ($sacadoObj['tipo'] === 'TEMP' && isset($sacadoObj['salvar']) && $sacadoObj['salvar'] === true);

    if ($salvar_novo) {
        // 1. Insere na base_pagantes
        $stmtP = $pdo->prepare("INSERT INTO base_pagantes (id_cliente_vinculado, nome_pagante, documento_identidade, email_cobranca, ativo) VALUES (?, ?, ?, ?, 1)");
        $stmtP->execute([$cod_cliente, $sacado_nome, $sacado_doc, $sacado_email]);
        $id_novo_pagante = $pdo->lastInsertId();

        // 2. Insere na base_enderecos_pagantes
        $stmtE = $pdo->prepare("INSERT INTO base_enderecos_pagantes (id_pagante, tipo_endereco, rua, numero, bairro, cidade, estado, cep, complemento) VALUES (?, 'PRINCIPAL', ?, ?, ?, ?, ?, ?, ?)");
        $stmtE->execute([
            $id_novo_pagante,
            $endereco_final['rua'],
            $endereco_final['numero'],
            $endereco_final['bairro'],
            $endereco_final['cidade'],
            $endereco_final['uf'],
            $endereco_final['cep'],
            $endereco_final['complemento']
        ]);
    }

    // =============================================================================
    // PREPARAÇÃO E REGISTRO INICIAL NO BANCO
    // =============================================================================

    $email_cora = 'faturamento@mundialentulhos.com.br';
    
    // Consolida destinatários para salvar no banco (log)
    $lista_destinatarios = array_merge([$sacado_email], $emails_copia_array);
    $lista_destinatarios = array_unique(array_filter($lista_destinatarios));
    $string_destinatarios_db = implode('; ', $lista_destinatarios);

    // INSERE A FATURA COMO "PROCESSANDO"
    $sql_fat = "INSERT INTO faturas_cora 
        (status, valor_total, valor_liquido, taxa_absorvida, data_vencimento, 
        cliente_codigo, cliente_nome, cliente_doc, data_emissao, lista_emails_copia) 
        VALUES 
        ('PROCESSANDO', :vt, :vt, 0, :venc, :cod, :nome, :doc, NOW(), :dest)";

    $stmt_ins = $pdo->prepare($sql_fat);
    $stmt_ins->execute([
        'vt'   => $valor_total,
        'venc' => $vencimento,
        'cod'  => $cod_cliente,
        'nome' => $sacado_nome,
        'doc'  => $sacado_doc,
        'dest' => $string_destinatarios_db,
    ]);

    $id_fatura_db = $pdo->lastInsertId();

    // =============================================================================
    // ENVIO PARA API CORA
    // =============================================================================

    $dados_envio = [
        'nome'                => $sacado_nome,
        'doc'                 => $sacado_doc,
        'email'               => $email_cora, // E-mail administrativo
        'endereco_logradouro' => $endereco_final['rua'],
        'endereco_numero'     => $endereco_final['numero'],
        'endereco_bairro'     => $endereco_final['bairro'],
        'endereco_cidade'     => $endereco_final['cidade'],
        'endereco_uf'         => $endereco_final['uf'],
        'cep'                 => $endereco_final['cep'],
        'complemento'         => $endereco_final['complemento']
    ];

    $service = new CoraService();

    $usa_boleto = (!isset($_POST['boleto']) || $_POST['boleto'] === 'true');
    $usa_pix    = (!isset($_POST['pix'])    || $_POST['pix']    === 'true');
    if (!$usa_boleto && !$usa_pix) $usa_boleto = true; // Fallback

    // Debug Mode
    if (isset($_POST['modo_debug']) && $_POST['modo_debug'] === 'true') {
        $service->debug = true;
    }

    // Chama Service
    $resp = $service->emitirBoleto($dados_envio, $valor_total, $vencimento, $id_fatura_db, $usa_boleto, $usa_pix);

    // Tratamento Debug
    if (isset($resp['modo_debug']) && $resp['modo_debug']) {
// Tratamento Debug
        // Gera o HTML do e-mail
        $htmlEmailPreview = processar_body_pendente($pdo, $sacado_nome, $sacado_doc, $ids_raw, $vencimento);
        $htmlEmailPago = processar_body_pago($pdo, $sacado_nome, $sacado_doc, $ids_raw, $vencimento);
        $htmlEmailCanc = processar_body_cancelar($pdo, $sacado_nome, $sacado_doc, $ids_raw, $vencimento);


        // Imprime HTML puro para cair no 'catch' do JS e abrir o modal
        echo "<div style='font-family: sans-serif;'>";
        echo "<h2 style='color:#d63384; border-bottom:2px dashed #d63384; padding-bottom:10px;'>MODO DEBUG ATIVO</h2>";
        
        echo "<div style='background:#f8f9fa; padding:15px; border-radius:5px; margin-bottom:20px;'>";
        echo "<p><strong>E-mail Admin (Cora):</strong> " . ($email_cora ?? 'N/A') . "</p>";
        echo "<p><strong>Log de Destinatários:</strong> " . ($string_destinatarios_db ?? 'N/A') . "</p>";
        echo "</div>";
        
        echo "<h3>Retorno Bruto da API (JSON):</h3>";
        echo "<pre style='background:#222; color:#0f0; padding:15px; border-radius:5px; max-height:300px; overflow:auto; white-space: pre-wrap;'>" 
             . json_encode(json_decode($resp['payload_json']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) 
             . "</pre>";

        echo "<h3>Prévia Visual do E-mail:</h3>";
        echo "<div style='border: 2px solid #ccc; padding: 20px; height: 500px; overflow-y: scroll; background: #fff;'>";
        if ($htmlEmailPreview) { echo $htmlEmailPreview; }
        if ($htmlEmailCanc) { echo $htmlEmailCanc; }
        if ($htmlEmailPago) { echo $htmlEmailPago; }
        echo "</div>";
        echo "</div>";
        exit;
    }

    if ($resp['sucesso']) {
        // =========================================================================
        // SUCESSO: ATUALIZAÇÃO E TRAVAMENTO
        // =========================================================================

        $stmt_up = $pdo->prepare("UPDATE faturas_cora SET status='PENDENTE', cora_id=:cid, link_boleto=:url, linha_digitavel=:bar, 
            pix_emv=:emv, linha_digitavel=:bar WHERE id=:fid");
        $stmt_up->execute([
            'cid' => $resp['cora_id'],
            'url' => $resp['link'],
            'bar' => $resp['linha'],
            'emv' => $resp['pix_emv'] ?? null,
            'fid' => $id_fatura_db
        ]);

        // Vincula Pedidos e Trava
        $stmt_item    = $pdo->prepare("INSERT INTO faturas_itens_os (id_fatura, num_pedido_os, valor_pedido) VALUES (:fid, :np, :val)");
        $stmt_os_val  = $pdo->prepare("SELECT valor FROM base_os WHERE num_pedido = :np");
        $stmt_os_lock = $pdo->prepare("UPDATE base_os SET data_emissao = NOW(), identificacao_pagamento = CONCAT(COALESCE(identificacao_pagamento, ''), ' auto-fat') WHERE num_pedido = :np");

        foreach ($ids_os_array as $np) {
            $stmt_os_val->execute(['np' => $np]);
            $val_ped = $stmt_os_val->fetchColumn() ?: 0.00;

            $stmt_item->execute(['fid' => $id_fatura_db, 'np' => $np, 'val' => $val_ped]);
            $stmt_os_lock->execute(['np' => $np]);
        }

        $pdo->commit();

        echo json_encode([
            'status' => 'success',
            'msg' => 'Fatura Gerada com Sucesso!',
            'link' => $resp['link'],
            'destinatarios' => $string_destinatarios_db
        ]);

        try {
            // Passamos o array de opções novo
            // $link_publico = 'https://www.localhost/Mundial' . '/mundial/src/pages/visualizar_fatura.php?' . $resp['cora_id'];
            $link_publico = 'https://mundialentulhos.com.br/' . 'mundial/src/pages/visualizar_fatura.php?' . $resp['cora_id'];
            
            $flagBoleto = filter_var($_POST['boleto'] ?? true, FILTER_VALIDATE_BOOLEAN);
            $flagPix    = filter_var($_POST['pix']    ?? true, FILTER_VALIDATE_BOOLEAN);
            
                
            $corpo = processar_body_pendente(
                $pdo, 
                $sacado_nome, 
                $sacado_doc, 
                $ids_raw, 
                $vencimento,
                [
                    'usa_boleto'      => $flagBoleto,
                    'linha_digitavel' => $resp['linha'],
                    'link_boleto_pdf' => $resp['link'],
                    'usa_pix'         => $flagPix,
                    'pix_emv'         => $resp['pix_emv'] ?? null,
                    'link_publico'    => $link_publico
                ]
            );

            enviarEmail(
                $sacado_email,
                $sacado_nome,
                'Fatura serviço(s) de caçamba e coleta Mundial Entulhos disponível',
                $corpo,
                $emails_copia_array
            );
        } catch (Exception $e) {
            echo "<p><strong>Erro: " . $e->getMessage() . "</strong></p>";
        }

    } else {
        $pdo->rollBack();
        throw new Exception("Cora Recusou: " . ($resp['erro'] ?? 'Erro desconhecido'));
    }

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(400);
    echo json_encode(['status' => 'error', 'msg' => $e->getMessage()]);
}
?>
