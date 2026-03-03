<?php

class CoraService {
    // =============================================================
    // CHAVE DE AMBIENTE
    // =============================================================
    private $env = 'stage';
    // private $env = 'PROD';

    private $clientId = 'int-6CUX5XY7R8ZOzvYMCqUdQg';
    private $certFile;
    private $keyFile;
    private $baseUrl;

    // --- FLAG DE DEBUG ---
    public $debug = false;

    public function __construct() {
        // Define as configurações baseadas no ambiente escolhido acima
        if ($this->env === 'stage') {
            // --- CONFIGURAÇÃO STAGE (TESTES) ---
            $this->baseUrl  = 'https://matls-clients.api.stage.cora.com.br';
            
            // CAMINHOS DE TESTE (Ajuste se necessário)
            $this->certFile = __DIR__ . '/../auth/CORA/STAGE/certificate.pem'; 
            $this->keyFile  = __DIR__ . '/../auth/CORA/STAGE/private-key.key';

        } elseif ($this->env === 'PROD') {
            // --- CONFIGURAÇÃO PRODUÇÃO ---
            $this->baseUrl  = 'https://matls-clients.api.cora.com.br';
            
            $this->certFile = __DIR__ . '/../auth/CORA/PROD/certificate.pem'; 
            $this->keyFile  = __DIR__ . '/../auth/CORA/PROD/private-key.key';
        } else {
            throw new Exception("Ambiente inválido definido no CoraService: " . $this->env);
        }

        // ======================
        // VALIDAÇÃO DE SEGURANÇA 
        // ======================
        
        // Verifica se os arquivos realmente existem para evitar erro 500 silencioso
        if (!file_exists($this->certFile)) {
            // Tenta dar uma dica do caminho completo onde o PHP está procurando
            $caminhoTentado = realpath(__DIR__ . '/../auth/') . "/CORA/" . strtoupper($this->env) . "/certificate.pem";
            throw new Exception("ERRO CRÍTICO (Path): Certificado não encontrado. O sistema buscou em: " . $this->certFile . " (Caminho absoluto estimado: $caminhoTentado)");
        }
        
        if (!file_exists($this->keyFile)) {
            throw new Exception("ERRO CRÍTICO (Path): Chave privada não encontrada em: " . $this->keyFile);
        }
    }

    /*
     * Autenticação mTLS (Debug Detalhado)
     */
    private function auth() {
        $url = $this->baseUrl . '/token';
        
        // CORREÇÃO: Padrão OAuth2 exige dados de formulário, não JSON
        $payload = http_build_query([
            "grant_type" => "client_credentials",
            "client_id"  => $this->clientId 
        ]);

        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload); // Payload formatado como query string
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSLCERT, $this->certFile);
        curl_setopt($ch, CURLOPT_SSLKEY, $this->keyFile);

        // Header alterado para x-www-form-urlencoded
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($httpCode < 200 || $httpCode > 299) {
            throw new Exception("Erro Auth Cora [HTTP $httpCode] | Resposta: " . substr($response, 0, 200));
        }

        $data = json_decode($response, true);
        return $data['access_token'];
    }


    /*
     * Gera IDEMPOTENCY KEY 
     */
    private function generateIdempotencyKey($idInterno) {
        $hash = md5("MUNDIAL-" . strtoupper($this->env) . "-" . $idInterno . microtime());
        // ex. 'MUNDIAL-STAGE-30' é o que bvai passar pelo md5 pra fatura de id 30 no nosso banco de dados
        
        return sprintf('%s-%s-%s-%s-%s',
            substr($hash, 0, 8), substr($hash, 8, 4), substr($hash, 12, 4),
            substr($hash, 16, 4), substr($hash, 20, 12)
        );
    }

    /*
     * Emitir Boleto (Compatível com Controller V2)
     */
    public function emitirBoleto($cliente, $valor, $vencimento, $idInterno, $usa_boleto = true, $usa_pix = true) {
        try {
            // Se Debug estiver ativo, pulamos a autenticação real para não gastar tempo/token
            $token = ($this->debug) ? 'TOKEN_FALSO_DEBUG' : $this->auth(); 
            $uuid  = $this->generateIdempotencyKey($idInterno);
            
            // Tratamento de Documento
            $docOrigem = $cliente['doc'] ?? $cliente['documento'] ?? '';
            $docLimpo  = preg_replace('/[^0-9]/', '', $docOrigem);
            $tipoDoc   = strlen($docLimpo) > 11 ? 'CNPJ' : 'CPF'; 

            $payment_forms = [];

            // 'BANK_SLIP' = Boleto
            // 'PIX'       = Pix no Boleto (QR Code híbrido)

            if ($usa_boleto) {
                $payment_forms[] = "BANK_SLIP";
            }

            if ($usa_pix) {
                $payment_forms[] = "PIX";
            }

            // Tratamento de Endereço (API V2)
            $enderecoPayload = [
                'street'     => mb_substr($cliente['endereco_logradouro'], 0, 200), 
                'number'     => mb_substr($cliente['endereco_numero'], 0, 20),
                'district'   => mb_substr($cliente['endereco_bairro'], 0, 100),
                'city'       => mb_substr($cliente['endereco_cidade'], 0, 100),
                'state'      => substr($cliente['endereco_uf'], 0, 2), 
                'zip_code'   => preg_replace('/[^0-9]/', '', $cliente['cep']),
                //'complement' => mb_substr($cliente['complemento'] ?? 'N/A', 0, 50) 
                'complement' => 'NULL'

            ]; 

                       
            // Payload V2
            $body = [
                'code' => 'FAT-' . $idInterno,
                'customer' => [
                    'name' => mb_substr($cliente['nome'], 0, 60),
                    'email' => $cliente['email'],
                    'document' => [
                        'identity' => $docLimpo,
                        'type' => $tipoDoc
                    ],
                    'address' => $enderecoPayload 
                ],
                'services' => [
                    [
                        'name' => 'Serviços de Gestão de Resíduos', 
                        'description' => 'Prestação de serviços de locação e manejo de caçambas para coleta e destinação de resíduos, incluindo colocação, troca ou retirada conforme demanda contratada.',
                        'amount' => intval($valor * 100) // Centavos
                    ]
                ],
                    
                'payment_terms' => [
                    'due_date' => $vencimento,
                    'fine' => [ 
                        'rate' => doubleval(2) // 2%
                    ],
                    'interest' => [
                        'rate' => doubleval(6) // Taxa Percentual (6%)
                    ]
                ],
                "payment_forms" => $payment_forms,
                'notification' => [
                    'name' => mb_substr($cliente['nome'], 0, 60), // Nome de quem recebe
                    'channels' => [
                        [
                            'channel' => 'EMAIL',
                            'contact' => 'faturamento@mundialentulhos.com.br', // E-MAIL padrão
                            'rules' => [
                                'NOTIFY_ON_DUE_DATE',
                                'NOTIFY_WHEN_PAID'
                            ]
                        ]
                    ]
                ]
            ]; 

            // --- PONTO DE INTERRUPÇÃO (DEBUG) ---
            if ($this->debug) {
                return [
                    'sucesso' => true, // Simula sucesso para o controller não cair no catch
                    'modo_debug' => true,
                    'payload_json' => json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
                    'target_url' => $this->baseUrl . '/v2/invoices'
                ];
            }

            $url = $this->baseUrl . '/v2/invoices';

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            
            curl_setopt($ch, CURLOPT_SSLCERT, $this->certFile);
            curl_setopt($ch, CURLOPT_SSLKEY, $this->keyFile);

            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $token,
                'Content-Type: application/json',
                'Idempotency-Key: ' . $uuid
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $data = json_decode($response, true);

            if ($httpCode >= 200 && $httpCode < 300) {
                $link = $data['payment_options']['bank_slip']['url'] ?? '#';
                $linha = $data['payment_options']['bank_slip']['barcode'] ?? '';


                $pixEmv = $data['pix']['emv'] ?? null;

                return [
                    'sucesso' => true,
                    'cora_id' => $data['id'], 
                    'pix_emv' => $pixEmv,
                    'link'    => $link,
                    'linha'   => $linha,
                    'json'    => json_encode($data)
                ];
            }

            return [
                'sucesso' => false,
                'erro'    => $data['message'] ?? $data['error'] ?? "Erro HTTP $httpCode",
                'detalhes'=> json_encode($data)
            ];

        } catch (Exception $e) { 
            return ['sucesso' => false, 'erro' => $e->getMessage()];
        }
    }
    
    /*
     * Consultar Fatura (Para Sincronização)
     */
    public function consultarFatura($coraId) {
        try {
            $token = $this->auth();
            $url = $this->baseUrl . '/v2/invoices/' . $coraId;

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSLCERT, $this->certFile);
            curl_setopt($ch, CURLOPT_SSLKEY, $this->keyFile);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if ($httpCode == 200) {
                return json_decode($response, true);
            }
            return false;
        } catch (Exception $e) { return false; }
    }

    /*
     * Cancela uma fatura na Cora
     */
    public function cancelarFatura(string $idCora): array {
        try {
            $token = $this->auth();
            $url = rtrim($this->baseUrl, '/') . '/v2/invoices/' . urlencode($idCora);

            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $url,
                CURLOPT_CUSTOMREQUEST => 'DELETE',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_SSLCERT => $this->certFile,
                CURLOPT_SSLKEY => $this->keyFile,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $token,
                    'Accept: application/json',
                    'Content-Type: application/json'
                ],
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_TIMEOUT => 30,
            ]);

            $response = curl_exec($ch);

            // coletar info/erro antes de liberar a referência
            $errno = curl_errno($ch);
            $errMsg = $errno ? curl_error($ch) : null;
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            // sem chamar curl_close() — apenas remove a referência para o GC
            $ch = null;

            if ($response === false) {
                return [
                    'sucesso' => false,
                    'msg' => "cURL error ({$errno}): {$errMsg}",
                    'errno' => $errno
                ];
            }

            // sucesso esperado: 204 (sem corpo) — aceitar 200 se necessário
            if ($httpCode === 204 || $httpCode === 200) {
                return ['sucesso' => true, 'httpCode' => $httpCode];
            }

            // tentar decodificar corpo de erro em JSON, se existir
            $json = json_decode($response, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                // Tenta extrair a mensagem legível do JSON da Cora
                $mensagemErro = $json['message'] ?? $json['error'] ?? 'Erro JSON sem descrição';

                // Se a mensagem for um array (às vezes acontece), converte para string
                if (is_array($mensagemErro)) {
                    $mensagemErro = json_encode($mensagemErro);
                }

                return [
                    'sucesso' => false,
                    'httpCode' => $httpCode,
                    'msg'   => $mensagemErro, // <--- ADICIONADO: Agora o controller vai ler isso
                    'error' => $json,
                    'raw'   => $response
                ];
            }
        } catch (\Throwable $e) {
            return ['sucesso' => false, 'msg' => $e->getMessage()];
        }
        return ['sucesso' => false, 'msg' => 'Erro desconhecido'];
    }

    /*
     * Cria o Endpoint de Webhook na Cora (Executar apenas uma vez ou ao mudar de servidor)
     */
    public function criarWebhook($urlCallback) {
        $token = $this->auth();
        $url = $this->baseUrl . '/endpoints';
        
        $body = [
            'url' => $urlCallback,
            'resource' => 'invoice',
            'trigger' => '*', // Receber todos (paid, overdue, canceled)
            'active' => true
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSLCERT, $this->certFile);
        curl_setopt($ch, CURLOPT_SSLKEY, $this->keyFile);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json',
            'Idempotency-Key: ' . uniqid() // UUID simples para registro
        ]);

        $response = curl_exec($ch);
        return json_decode($response, true);
    }
}
?>
