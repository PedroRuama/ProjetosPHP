<?php

class CoraService {
    // Defina como TRUE enquanto não tiver o certificado. 
    // Mude para FALSE quando assinar o plano Pro e colocar os arquivos .pem/.key
    private $isSandboxMock = true; 

    private $certPath = __DIR__ . '/certs/certificado.pem';
    private $keyPath  = __DIR__ . '/certs/chave.key';

    public function criarBoleto($cliente, $valorTotal, $vencimento, $idInterno) {
        
        // --- MODO MOCK (Simulação para Desenvolvimento) ---
        if ($this->isSandboxMock) {
            return [
                'success' => true,
                'id' => 'id_falso_cora_' . time(),
                'payment_options' => [
                    'bank_slip' => [
                        'url' => 'https://www.google.com/search?q=boleto+exemplo', // Link falso
                        'barcode' => '00090000000000000000000000000000000000000000'
                    ]
                ]
            ];
        }

        // --- MODO REAL (Só vai funcionar com Certificado + Plano Pro) ---
        try {
            $token = $this->auth(); // Função de pegar token (código anterior)
            
            // Monta o JSON Real
            $payload = [
                "code" => "FAT-" . $idInterno,
                "customer" => [
                    "name" => $cliente['nome'],
                    "email" => $cliente['email'],
                    "document" => [
                        "identity" => preg_replace('/[^0-9]/', '', $cliente['cpf']), // Só números
                        "type" => "IDENTITY" // Cora aceita IDENTITY para CPF ou CNPJ genérico
                    ]
                ],
                "payment_options" => [
                    "bank_slip" => [
                        "amount" => intval($valorTotal * 100), // Centavos
                        "due_date" => $vencimento
                    ]
                ]
            ];

            // Aqui iria o cURL real postando para https://api.cora.com.br/invoices
            // ... código cURL ...
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // Função auth() seria implementada aqui conforme código anterior
}
?>
