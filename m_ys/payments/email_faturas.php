<?php
// 1. Namespaces sempre no topo
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dotenv\Dotenv;

// 2. Carregamento de dependências e ambiente
require_once __DIR__ . '/../vendor/autoload.php';

// O dirname(__DIR__) sobe um nível a partir de onde o functions.php está.
// Certifique-se de que o .env está nessa pasta pai.
$dotenv = Dotenv::createImmutable(dirname(__DIR__, 1));
$dotenv->load();

/**
 * Envia um e-mail utilizando PHPMailer e configurações do .env
 */


// try {
//     $corpo = processar_body_pendente($pdo, $sacado_nome, $sacado_doc, $ids_raw, $vencimento);

//     enviarEmail(
//         $sacado_email,
//         $sacado_nome,
//         'Fatura serviço(s) de caçamba e coleta Mundial Entulhos disponível',
//         $corpo,
//         $emails_copia_array
//     );
//     echo "<p><strong>TODOS E-mails enviado com sucesso!</strong></p>";
// } catch (Exception $e) {

//     echo "<p><strong>Erro: " . $e->getMessage() . "</strong></p>";
// }





function enviarEmail($para_email, $para_nome, $assunto, $corpo, $copias_emails_array, $altBody = '', $url_publica = null)
{
    $mail = new PHPMailer(true);
    if (empty($_ENV['EMAIL_PASS'])) {
        die("Erro: A senha do e-mail não foi carregada do arquivo .env. Verifique o caminho.");
    }


    try {
        // Configurações do Servidor
        $mail->isSMTP();
        $mail->Host       = 'smtp.hostinger.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'faturamento@mundialentulhos.com.br';
        $mail->Password   = $_ENV['EMAIL_PASS'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

    // Remetente e Destinatário
        $mail->setFrom('faturamento@mundialentulhos.com.br', 'Mundial Entulhos');

	$mail->addAddress($para_email, $para_nome);
        if (!empty($copias_emails_array)) {
            foreach ($copias_emails_array as $destinatarios_copias) {
                $mail->addCC($destinatarios_copias); // Adiciona como cópia visível
            }
        }
    $mail->addBCC('faturamento@mundialentulhos.com.br');
        // Conteúdo
        $mail->isHTML(true);
        $mail->Subject = $assunto;
        $mail->Body    = $corpo;
        $mail->AltBody = $altBody ?: strip_tags($corpo);

	return $mail->send();
    } catch (Exception $e) {
        error_log("Erro PHPMailer: {$mail->ErrorInfo}");
        throw new Exception("Erro ao enviar e-mail: " . $e->getMessage());
    } 
}

function processar_body_pendente(PDO $pdo, $sacado, $doc_sacado, $ids_pedidos, $vencimento, $opcoes = [])
{
    if (empty($ids_pedidos)) { die("Erro: lista de ids vazia"); };

    // Configurações Padrão (Fallback)
    $padrao = [
        'usa_boleto'      => true,
        'linha_digitavel' => null,
        'link_boleto_pdf' => null,
        'usa_pix'         => true,
        'pix_emv'         => null,
        'link_publico'    => null
    ];
    $cfg = array_merge($padrao, $opcoes);

    try {
        // ... (Mantendo sua query original de pedidos) ...
        $ids_array = explode(',', $ids_pedidos);
        $placeholders = implode(',', array_fill(0, count($ids_array), '?'));
        $query = $pdo->prepare("SELECT codigo_cliente, nome_cliente, num_pedido, cep, Endereco, numero, bairro, cidade, data_entrega, valor FROM `base_os` WHERE num_pedido IN ($placeholders) ORDER BY nome_cliente ASC, data_entrega ASC");
        $query->execute($ids_array);
        $pedidos = $query->fetchAll(PDO::FETCH_ASSOC);

        $linhas_tabela = "";
        $total_fatura = 0;

        foreach ($pedidos as $pedido) {
            $endereco = $pedido['Endereco'] . ", " . $pedido['numero'];
            $valor_formatado = number_format($pedido['valor'], 2, ',', '.');
            $data_servico =  date('d/m/Y', strtotime($pedido['data_entrega']));
            $linhas_tabela .= "<tr>
                <td style='border-bottom:1px solid #ddd;padding:10px;color:#555'>$data_servico</td>
                <td style='border-bottom:1px solid #ddd;padding:10px;color:#555'>$endereco</td>
                <td style='border-bottom:1px solid #ddd;padding:10px;color:#555'>R$ $valor_formatado</td>
            </tr>";
            $total_fatura += $pedido['valor'];
        }

        $data_vencimento =  date('d/m/Y', strtotime($vencimento));
        $total_fatura_formatado = number_format($total_fatura, 2, ',', '.');
        $multa = number_format($total_fatura * 0.02, 2, ',', '.');
        $juros = "6%";

        // --- BLOCOS DINÂMICOS ---

        // 1. LINK PÚBLICO (No topo)
	$blocoLink = "
	<div style='text-align:center; padding:10px; background-color:#e8f5e9; border-bottom:1px solid #c8e6c9;'>
	    <p style='margin:0; font-size:13px; color:#2e7d32;'>
		Caso não consiga visualizar, <a href='{$cfg['link_publico']}' target='_blank' style='font-weight:bold; color:#1b5e20; text-decoration:none;'>abra a fatura no navegador ↗</a>
	    </p>
	</div>";

        // 2. PIX (Se ativado e tiver código)
        $blocoPix = "";
        if ($cfg['usa_pix'] && !empty($cfg['pix_emv'])) {
            // Gera QR Code via API pública para garantir exibição
	    $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($cfg['pix_emv']);
            
            $blocoPix = "
            <div style='text-align:center;margin:30px 0;padding:25px;border:2px dashed #04aa6d;border-radius:10px;background-color:#fafffc'>
                <span style='font-weight:bold;color:#04aa6d;font-size:18px;display:block;margin-bottom:10px'>
                    <img data-emoji='📷' class='an1' alt='📷' src='https://fonts.gstatic.com/s/e/notoemoji/16.0/1f4f7/32.png' loading='lazy'> Pague agora com Pix
                </span>
                <p style='font-size:13px;color:#666;margin:0 0 15px 0'>Abra o app do seu banco e escaneie o código:</p>
                
                <img src='{$qrUrl}' alt='QR Code Pix' style='width:180px;height:180px;display:block;margin:0 auto;border:5px solid #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);'>
                
                <p style='font-size:13px;margin-top:15px;margin-bottom:5px;color:#666'>Ou copie e cole o código abaixo:</p>
                <div style='background:#eee;padding:12px;font-family:\"Courier New\",monospace;font-size:12px;word-break:break-all;border-radius:4px;color:#555;text-align:center;border:1px solid #ddd'>
                    {$cfg['pix_emv']}
                </div>
            </div>";
        }

        // 3. BOLETO (Se ativado)
        $blocoBoleto = "";
        if ($cfg['usa_boleto']) {
            $linhaDigitavelHtml = "";
            if (!empty($cfg['linha_digitavel'])) {
                $linhaDigitavelHtml = "
                <p style='font-size:13px;margin-bottom:5px;color:#666'>Linha Digitável:</p>
                <div style='background:#f9f9f9;padding:10px;font-family:monospace;font-size:13px;border:1px solid #eee;margin-bottom:15px;'>
                    {$cfg['linha_digitavel']}
                </div>";
            }

            $botaoDownload = "";
            if (!empty($cfg['link_boleto_pdf'])) {
                $botaoDownload = "
                <a href='{$cfg['link_boleto_pdf']}' target='_blank' style='background-color:#04aa6d;color:white;text-decoration:none;padding:15px 35px;border-radius:5px;font-weight:bold;font-size:16px;display:inline-block'>
                    <img data-emoji='📄' class='an1' alt='📄' src='https://fonts.gstatic.com/s/e/notoemoji/16.0/1f4c4/32.png' loading='lazy'> Baixar Boleto PDF
                </a>";
            }

            $blocoBoleto = "
            <div style='text-align:center;margin-top:30px'>
                $linhaDigitavelHtml
                $botaoDownload
            </div>";
        }

        // --- MONTAGEM DO HTML (MANTENDO SUA ESTRUTURA HEREDOC) ---
        $body = <<<HTML
            $blocoLink
            <div class="adM"></div>
            <div style="background-color:#021a0f;padding:30px;text-align:center;border-bottom:4px solid #04aa6d">
                <div class="adM"></div>
                <img alt="Mundial Entulhos" style="max-width:150px;height:auto;display:block;margin:0 auto" src="https://ci3.googleusercontent.com/meips/ADKq_NYdNkU6oAyWswKabYhO-jW6c5-ygpl2NZIEO_WlokBvO0EOd6V2iZTieB3-OpYC8dR9eVLHCsb9YfaEi7rbFx6ssW6lnMZ8iwzdWox1WQ=s0-d-e1-ft#https://www.mundialentulhos.com.br/mundial/logo/logo.png" class="CToWUd a6T">
                <h1 style="color:#ffffff;margin:15px 0 0 0;font-size:24px;font-weight:300">Fatura Disponível</h1>
            </div>
            
            <div style="padding:30px;color:#333333">
                <p style="font-size:18px;font-weight:bold;color:#021a0f;margin-bottom:20px;margin-top:0">Olá, $sacado.</p>
                <p style="margin-bottom:20px;line-height:1.5">Sua fatura referente aos seguintes serviços de caçamba e coleta já está fechada e disponível para pagamento.</p>

                <div style="background-color:#f8f9fa;border-left:4px solid #04aa6d;padding:15px;margin:20px 0">
                    <div style="margin-bottom:8px;font-size:14px"><strong>Vencimento:</strong> $data_vencimento</div>
                    <div style="margin-bottom:8px;font-size:14px"><strong>Valor Total:</strong> R$ $total_fatura_formatado</div>
                    <div style="margin-bottom:8px;font-size:14px"><strong>Juros:</strong> $juros ao mês</div>
                    <div style="margin-bottom:8px;font-size:14px"><strong>Multa:</strong> R$ $multa</div>
                    <div style="margin-bottom:0;font-size:14px"><strong>Status:</strong> <span style="color:#d9534f">Aguardando Pagamento</span></div>
                </div>

                <p style="margin-top:20px;margin-bottom:10px">Abaixo, o detalhamento dos pedidos (OS) inclusos nesta fatura:</p>
                
                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%;border-collapse:collapse;margin-top:10px;font-size:14px">
                    <thead>
                        <tr>
                            <th style="background-color:#04aa6d;color:white;padding:12px;text-align:left;border-bottom:2px solid #038c5a">DATA</th>
                            <th style="background-color:#04aa6d;color:white;padding:12px;text-align:left;border-bottom:2px solid #038c5a">SERVIÇO</th>
                            <th style="background-color:#04aa6d;color:white;padding:12px;text-align:left;border-bottom:2px solid #038c5a">VALOR</th>
                        </tr>
                    </thead>
                    <tbody>
                        $linhas_tabela
                        <tr>
                            <td colspan="2" style="padding:12px;font-weight:bold;font-size:16px;background-color:#eefdf5;color:#021a0f;text-align:right">TOTAL:</td>
                            <td style="padding:12px;font-weight:bold;font-size:16px;background-color:#eefdf5;color:#021a0f">R$ $total_fatura_formatado</td>
                        </tr>
                    </tbody>
                </table>

                $blocoPix
                $blocoBoleto

            </div>
            
            <div style="background-color:#eeeeee;text-align:center;padding:20px;font-size:12px;color:#777;border-top:1px solid #ddd">
                <p style="margin:5px 0"><strong>Mundial Entulhos</strong><br>Gestão de Resíduos e Caçambas</p>
                <p style="margin:5px 0">Este é um e-mail automático. Em caso de dúvidas, entre em contato via <a href="https://wa.me/551137632253" style="color:#04aa6d;text-decoration:none;font-weight:bold">WhatsApp</a>.</p>
            </div>
        HTML;

        return $body;
    } catch (Exception $e) {
        throw new Exception("Erro ao construir corpo do e-mail: " . $e->getMessage());
    }
}

function processar_body_Pago(PDO $pdo, $sacado, $doc_sacado, $ids_pedidos, $pagamento)
{
    if (empty($ids_pedidos)) {
        die("Erro: lista de ids vazia");
    };

    try {
        $ids_array = explode(',', $ids_pedidos);
        $placeholders = implode(',', array_fill(0, count($ids_array), '?'));
        $query = $pdo->prepare("SELECT 
                    codigo_cliente,
                    nome_cliente, 
                    num_pedido, 
                    cep, 
                    Endereco, 
                    numero, 
                    bairro, 
                    cidade,
                    data_entrega, 
                    valor 
                  FROM `base_os` 
                  WHERE num_pedido IN ($placeholders) 
                  ORDER BY nome_cliente ASC, Endereco ASC");

        $query->execute($ids_array);
        $pedidos = $query->fetchAll(PDO::FETCH_ASSOC);

        $linhas_tabela = "";
        $total_fatura = 0;

        foreach ($pedidos as $pedido) {
            $endereco = $pedido['Endereco'] . ", " . $pedido['numero'];
            $valor_formatado = number_format($pedido['valor'], 2, ',', '.');
            $data_servico =  date('d/m/Y', strtotime($pedido['data_entrega']));
            $linhas_tabela .= "
        <tr>
            <td style='border-bottom:1px solid #ddd;padding:10px;color:#555'>$data_servico</td>
            <td style='border-bottom:1px solid #ddd;padding:10px;color:#555'>$endereco</td>
            <td style='border-bottom:1px solid #ddd;padding:10px;color:#555'>R$ $valor_formatado</td>
        </tr>
        ";

            $total_fatura += $pedido['valor'];
        }

        $dataPagamento =  date('d/m/Y', strtotime($pagamento));
        $total_fatura_formatado = number_format($total_fatura, 2, ',', '.');

        $multa = number_format($total_fatura * 0.02, 2, ',', '.');
        $juros = "6%";

        $body =
            <<<HTML
            <div class="adM">
                    
                
            </div><div style="background-color:#021a0f;padding:30px;text-align:center;border-bottom:4px solid #04aa6d"><div class="adM">
                </div><img alt="Mundial Entulhos" style="max-width:150px;height:auto;display:block;margin:0 auto" src="https://ci3.googleusercontent.com/meips/ADKq_NYdNkU6oAyWswKabYhO-jW6c5-ygpl2NZIEO_WlokBvO0EOd6V2iZTieB3-OpYC8dR9eVLHCsb9YfaEi7rbFx6ssW6lnMZ8iwzdWox1WQ=s0-d-e1-ft#https://www.mundialentulhos.com.br/mundial/logo/logo.png" class="CToWUd a6T" data-bit="iit" tabindex="0"><div class="a6S" dir="ltr" style="opacity: 0.01; left: 1127px; top: 177px;"><span data-is-tooltip-wrapper="true" class="a5q" jsaction="JIbuQc:.CLIENT"><button class="VYBDae-JX-I VYBDae-JX-I-ql-ay5-ays CgzRE" jscontroller="PIVayb" jsaction="click:h5M12e;clickmod:h5M12e;pointerdown:FEiYhc;pointerup:mF5Elf;pointerenter:EX0mI;pointerleave:vpvbp;pointercancel:xyn4sd;contextmenu:xexox;focus:h06R8; blur:zjh6rb;mlnRJb:fLiPzd;" data-idom-class="CgzRE" data-use-native-focus-logic="true" jsname="hRZeKc" aria-label="Download attachment " data-tooltip-enabled="true" data-tooltip-id="tt-c40" data-tooltip-classes="AZPksf" id="" jslog="91252; u014N:cOuCgd,Kr2w4b,xr6bB; 4:WyIjbXNnLWE6ci00NTIxNDQwOTYwMjA1OTg0NzY5Il0.; 43:WyJpbWFnZS9qcGVnIl0."><span class="XjoK4b VYBDae-JX-UHGRz"></span><span class="UTNHae" jscontroller="LBaJxb" jsname="m9ZlFb" soy-skip="" ssk="6:RWVI5c"></span><span class="VYBDae-JX-ank-Rtc0Jf" jsname="S5tZuc" aria-hidden="true"><span class="notranslate bzc-ank" aria-hidden="true"><svg viewBox="0 -960 960 960" height="20" width="20" focusable="false" class=" aoH"><path d="M480-336L288-528l51-51L444-474V-816h72v342L621-579l51,51L480-336ZM263.72-192Q234-192 213-213.15T192-264v-72h72v72H696v-72h72v72q0,29.7-21.16,50.85T695.96-192H263.72Z"></path></svg></span></span><div class="VYBDae-JX-ano"></div></button><div class="ne2Ple-oshW8e-J9" id="tt-c40" role="tooltip" aria-hidden="true">Download</div></span></div>
                <h1 style="color:#ffffff;margin:15px 0 0 0;font-size:24px;font-weight:300">Fatura Paga com Sucesso</h1>
            </div>
            
            <div style="padding:30px;color:#333333">
                <p style="font-size:18px;font-weight:bold;color:#021a0f;margin-bottom:20px;margin-top:0">Olá, $sacado.</p>
                <p style="margin-bottom:20px;line-height:1.5">Sua fatura referente aos seguintes serviços de caçamba e coleta foi paga com sucesso!.</p>

                
                <div style="background-color:#f8f9fa;border-left:4px solid #04aa6d;padding:15px;margin:20px 0">
                    <!-- <div style="margin-bottom:8px;font-size:14px"><strong>Documento Relacionado:</strong>$doc_sacado</div> -->
                    <div style="margin-bottom:8px;font-size:14px"><strong>Data Pagamento:</strong>$dataPagamento</div>
                    <div style="margin-bottom:8px;font-size:14px"><strong>Valor Total:</strong> R$ $total_fatura_formatado</div>
                    <div style="margin-bottom:0;font-size:14px"><strong>Status:</strong> <span style="color:#038c33">Pago</span></div>
                </div>

                <p style="margin-top:20px;margin-bottom:10px">Abaixo, o detalhamento dos pedidos (OS) pagos:</p>

                
                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%;border-collapse:collapse;margin-top:10px;font-size:14px">
                    <thead>
                        <tr>
                            <th style="background-color:#04aa6d;color:white;padding:12px;text-align:left;border-bottom:2px solid #038c5a">DATA</th>
                            <th style="background-color:#04aa6d;color:white;padding:12px;text-align:left;border-bottom:2px solid #038c5a">SERVIÇO</th>
                            <th style="background-color:#04aa6d;color:white;padding:12px;text-align:left;border-bottom:2px solid #038c5a">VALOR</th>
                        </tr>
                    </thead>
                    <tbody>
                        $linhas_tabela
                        <!-- <tr>
                            <td colspan="2" style="padding:12px;font-weight:bold;font-size:16px;background-color:#eefdf5;color:#021a0f;text-align:right">TOTAL:</td>
                            <td style="padding:12px;font-weight:bold;font-size:16px;background-color:#eefdf5;color:#021a0f">R$ $total_fatura_formatado</td>
                        </tr> -->
                    </tbody>
                </table>

                
               
            </div>

            
            <div style="background-color:#eeeeee;text-align:center;padding:20px;font-size:12px;color:#777;border-top:1px solid #ddd">
                <p style="margin:5px 0"><strong><span class="il">Mundial</span> <span class="il">Entulhos</span></strong><br>Gestão de Resíduos e Caçambas</p>
                <p style="margin:5px 0">Este é um e-mail automático. Em caso de dúvidas, entre em contato via <a href="https://wa.me/551137632253" style="color:#04aa6d;text-decoration:none;font-weight:bold">WhatsApp</a>.</p><div class="yj6qo"></div><div class="adL">
            </div></div><div class="adL">
        </div>
        HTML;


        return $body;
    } catch (Exception $e) {

        throw new Exception("Erro ao construir corpo do e-mail: " . $e->getMessage());
    }
}

function processar_body_cancelar(PDO $pdo, $sacado, $doc_sacado, $ids_pedidos, $vencimento)
{
    if (empty($ids_pedidos)) {
        die("Erro: lista de ids vazia");
    };

    try {
        $ids_array = explode(',', $ids_pedidos);
        $placeholders = implode(',', array_fill(0, count($ids_array), '?'));
        $query = $pdo->prepare("SELECT 
                    codigo_cliente,
                    nome_cliente, 
                    num_pedido, 
                    cep, 
                    Endereco, 
                    numero, 
                    bairro, 
                    cidade,
                    data_entrega, 
                    valor 
                  FROM base_os 
                  WHERE num_pedido IN ($placeholders) 
                  ORDER BY nome_cliente ASC, data_entrega ASC");

        $query->execute($ids_array);
        $pedidos = $query->fetchAll(PDO::FETCH_ASSOC);

        $linhas_tabela = "";
        $total_fatura = 0;

        foreach ($pedidos as $pedido) {
            $endereco = $pedido['Endereco'] . ", " . $pedido['numero'];
            $valor_formatado = number_format($pedido['valor'], 2, ',', '.');
            $data_servico =  date('d/m/Y', strtotime($pedido['data_entrega']));
            $linhas_tabela .= "
        <tr>
            <td style='border-bottom:1px solid #ddd;padding:10px;color:#555'>$data_servico</td>
            <td style='border-bottom:1px solid #ddd;padding:10px;color:#555'>$endereco</td>
            <td style='border-bottom:1px solid #ddd;padding:10px;color:#555'>R$ $valor_formatado</td>
        </tr>
        ";

            $total_fatura += $pedido['valor'];
        }

        $data_vencimento =  date('d/m/Y', strtotime($vencimento));
        $total_fatura_formatado = number_format($total_fatura, 2, ',', '.');

        $multa = number_format($total_fatura * 0.02, 2, ',', '.');
        $juros = "6%";

        $body = 
        <<<HTML
             
            </div><div style="background-color:#021a0f;padding:30px;text-align:center;border-bottom:4px solid #d9534f"><div class="adM">
                </div><img alt="Mundial Entulhos" style="max-width:150px;height:auto;display:block;margin:0 auto" src="https://ci3.googleusercontent.com/meips/ADKq_NYdNkU6oAyWswKabYhO-jW6c5-ygpl2NZIEO_WlokBvO0EOd6V2iZTieB3-OpYC8dR9eVLHCsb9YfaEi7rbFx6ssW6lnMZ8iwzdWox1WQ=s0-d-e1-ft#https://www.mundialentulhos.com.br/mundial/logo/logo.png" class="CToWUd a6T" data-bit="iit" tabindex="0"><div class="a6S" dir="ltr" style="opacity: 0.01; left: 1127px; top: 177px;"><span data-is-tooltip-wrapper="true" class="a5q" jsaction="JIbuQc:.CLIENT"><button class="VYBDae-JX-I VYBDae-JX-I-ql-ay5-ays CgzRE" jscontroller="PIVayb" jsaction="click:h5M12e;clickmod:h5M12e;pointerdown:FEiYhc;pointerup:mF5Elf;pointerenter:EX0mI;pointerleave:vpvbp;pointercancel:xyn4sd;contextmenu:xexox;focus:h06R8; blur:zjh6rb;mlnRJb:fLiPzd;" data-idom-class="CgzRE" data-use-native-focus-logic="true" jsname="hRZeKc" aria-label="Download attachment " data-tooltip-enabled="true" data-tooltip-id="tt-c40" data-tooltip-classes="AZPksf" id="" jslog="91252; u014N:cOuCgd,Kr2w4b,xr6bB; 4:WyIjbXNnLWE6ci00NTIxNDQwOTYwMjA1OTg0NzY5Il0.; 43:WyJpbWFnZS9qcGVnIl0."><span class="XjoK4b VYBDae-JX-UHGRz"></span><span class="UTNHae" jscontroller="LBaJxb" jsname="m9ZlFb" soy-skip="" ssk="6:RWVI5c"></span><span class="VYBDae-JX-ank-Rtc0Jf" jsname="S5tZuc" aria-hidden="true"><span class="notranslate bzc-ank" aria-hidden="true"><svg viewBox="0 -960 960 960" height="20" width="20" focusable="false" class=" aoH"><path d="M480-336L288-528l51-51L444-474V-816h72v342L621-579l51,51L480-336ZM263.72-192Q234-192 213-213.15T192-264v-72h72v72H696v-72h72v72q0,29.7-21.16,50.85T695.96-192H263.72Z"></path></svg></span></span><div class="VYBDae-JX-ano"></div></button><div class="ne2Ple-oshW8e-J9" id="tt-c40" role="tooltip" aria-hidden="true">Download</div></span></div>
                <h1 style="color:#ffffff;margin:15px 0 0 0;font-size:24px;font-weight:300">Fatura Cancelada</h1>
            </div>
         
            
            <div style="padding:30px;color:#333333;background-color:#ffffff">
                <p style="font-size:18px;font-weight:bold;color:#d9534f;margin-bottom:20px;margin-top:0">Olá, $sacado.</p>
                <p style="margin-bottom:20px;line-height:1.5">Informamos que a fatura abaixo foi *cancelada* em nosso sistema e não deve mais ser utilizada para pagamento.</p>

                <div style="background-color:#fff5f5;border-left:4px solid #d9534f;padding:15px;margin:20px 0">
                    <div style="margin-bottom:8px;font-size:14px"><strong>Vencimento Original:</strong> $data_vencimento</div>
                    <div style="margin-bottom:8px;font-size:14px"><strong>Valor Total:</strong> R$ $total_fatura_formatado</div>
                    <div style="margin-bottom:0;font-size:14px"><strong>Status:</strong> <span style="color:#d9534f;font-weight:bold">CANCELADA</span></div>
                </div>

                <p style="margin-top:20px;margin-bottom:10px;color:#777">Itens que compunham esta fatura:</p>
                
                <table width="100%" cellspacing="0" cellpadding="0" style="width:100%;border-collapse:collapse;margin-top:10px;font-size:14px;color:#999">
                    <thead>
                        <tr>
                            <th style="background-color:#eeeeee;color:#666;padding:12px;text-align:left;border-bottom:2px solid #ddd">DATA</th>
                            <th style="background-color:#eeeeee;color:#666;padding:12px;text-align:left;border-bottom:2px solid #ddd">SERVIÇO</th>
                            <th style="background-color:#eeeeee;color:#666;padding:12px;text-align:left;border-bottom:2px solid #ddd">VALOR</th>
                        </tr>
                    </thead>
                    <tbody>
                        $linhas_tabela
                    </tbody>
                </table>

                <div style="text-align:center;margin:30px 0;padding:25px;border:2px dashed #d9534f;border-radius:10px;background-color:#fffcfc">
                    <span style="font-weight:bold;color:#d9534f;font-size:16px;display:block">Atenção: Cobrança Suspensa</span>
                    <p style="font-size:13px;color:#666;margin:10px 0 0 0">Caso você já tenha efetuado o pagamento, por favor, desconsidere este e-mail e entre em contato conosco enviando o comprovante.</p>
                </div>

                <p style="font-size:14px;margin-top:30px;text-align:center;color:#777">
                    Se uma nova fatura for gerada, você receberá um novo e-mail com os dados atualizados.
                </p>
            </div>

            <div style="background-color:#eeeeee;text-align:center;padding:20px;font-size:12px;color:#777;border-top:1px solid #ddd">
                <p style="margin:5px 0"><strong>Mundial Entulhos</strong><br>Gestão de Resíduos e Caçambas</p>
                <p style="margin:5px 0">Dúvidas sobre o cancelamento? <a href="https://wa.me/551137632253" style="color:#d9534f;text-decoration:none;font-weight:bold">Chamar no WhatsApp</a>.</p>
            </div>
        HTML;


        return $body;
    } catch (Exception $e) {

        throw new Exception("Erro ao construir corpo do e-mail: " . $e->getMessage());
    }
}
