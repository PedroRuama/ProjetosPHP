<?php

// A versão 2.0 trouxe mudanças importantes na assinatura do RPS,
//  como o aumento da Inscrição Municipal para 12 posições, a substituição do 
//  valor do serviço pelo Valor Inicial/Final Cobrado e a adição do indicador NIF


class NFSeSP_V2
{
    private $certificadoPem;
    private $chavePrivadaPem;

    public function __construct($caminhoCertificado, $senha)
    {
        // Carrega o certificado .pfx e extrai as chaves
        $pfx = file_get_contents($caminhoCertificado);
        openssl_pkcs12_read($pfx, $certs, $senha);
        $this->certificadoPem = $certs['cert'];
        $this->chavePrivadaPem = $certs['pkey'];
    }

    /**
     * Gera a string do RPS conforme o layout da Versão 2.0 e assina.
     */
    public function assinarRPSv2($dadosRPS)
    {
        // 1. Inscrição Municipal do Prestador (12 posições, zeros à esquerda) [cite: 845]
        $im = str_pad($dadosRPS['im_prestador'], 12, '0', STR_PAD_LEFT);

        // 2. Série do RPS (5 posições, espaços à direita) [cite: 845]
        $serie = str_pad($dadosRPS['serie'], 5, ' ', STR_PAD_RIGHT);

        // 3. Número do RPS (12 posições, zeros à esquerda) [cite: 845]
        $numero = str_pad($dadosRPS['numero'], 12, '0', STR_PAD_LEFT);

        // 4. Data de Emissão do RPS (AAAAMMDD) [cite: 845]
        $dataEmissao = date('Ymd', strtotime($dadosRPS['data_emissao']));

        // 5. Tipo de Tributação do RPS (1 posição) [cite: 845]
        $tributacao = substr($dadosRPS['tributacao'], 0, 1);

        // 6. Status do RPS (1 posição: N ou C) [cite: 845]
        $status = substr($dadosRPS['status'], 0, 1);

        // 7. ISS Retido (1 posição: S ou N) [cite: 845]
        $issRetido = $dadosRPS['iss_retido'] ? 'S' : 'N';

        // 8. Valor Inicial ou Final Cobrado (15 posições, sem decimais, zeros à esquerda) [cite: 845]
        $valorCobrado = str_pad(number_format($dadosRPS['valor_cobrado'], 2, '', ''), 15, '0', STR_PAD_LEFT);

        // 9. Valor das Deduções (15 posições) [cite: 845]
        $valorDeducoes = str_pad(number_format($dadosRPS['valor_deducoes'], 2, '', ''), 15, '0', STR_PAD_LEFT);

        // 10. Código do Serviço Prestado (5 posições, zeros à esquerda) [cite: 845]
        $codigoServico = str_pad($dadosRPS['codigo_servico'], 5, '0', STR_PAD_LEFT);

        // 11. Indicador de CPF/CNPJ do Tomador (1 = CPF, 2 = CNPJ, 3 = Não informado, 4 = NIF) [cite: 849]
        $indTomador = $dadosRPS['ind_tomador'];

        // 12. CPF/CNPJ do Tomador (14 posições, zeros à esquerda ou 14 zeros se ind = 3 ou 4) [cite: 849]
        $docTomador = str_pad($dadosRPS['doc_tomador'], 14, '0', STR_PAD_LEFT);

        // Concatena a string base sem o intermediário
        $stringRPS = $im . $serie . $numero . $dataEmissao . $tributacao . $status . $issRetido .
            $valorCobrado . $valorDeducoes . $codigoServico . $indTomador . $docTomador;

        // Adiciona lógica de intermediário se existir (Campos 13, 14, 15) [cite: 849]
        if (!empty($dadosRPS['ind_intermediario'])) {
            $stringRPS .= $dadosRPS['ind_intermediario'];
            $stringRPS .= str_pad($dadosRPS['doc_intermediario'], 14, '0', STR_PAD_LEFT);
            $stringRPS .= $dadosRPS['iss_retido_intermediario'] ? 'S' : 'N';
        }

        // Adiciona lógica NIF (Campo 16) caso o indicador do tomador seja 4 [cite: 849]
        if ($indTomador == '4' && !empty($dadosRPS['nif'])) {
            $stringRPS .= $dadosRPS['nif'];
        } elseif (!empty($dadosRPS['nao_nif'])) {
            $stringRPS .= $dadosRPS['nao_nif'];
        }

        // Gera o Hash SHA1 e assina com RSA [cite: 175, 176]
        openssl_sign($stringRPS, $assinatura, $this->chavePrivadaPem, OPENSSL_ALGO_SHA1);

        return base64_encode($assinatura); // Retorna em Base64 [cite: 177]
    }



    public function enviarLoteRPS($xmlAssinado)
    {
        // Novo endpoint síncrono que comporta os layouts v1 e v2 [cite: 438, 439]
        $wsdl = "https://nfews.prefeitura.sp.gov.br/lotenfe.asmx?WSDL";

        $opcoesSoap = [
            'local_cert' => 'caminho/para/seu/certificado_completo.pem',
            'soap_version' => SOAP_1_2, // Padrão de troca de mensagens [cite: 200]
            'trace' => true,
            'exceptions' => true
        ];

        try {
            $client = new SoapClient($wsdl, $opcoesSoap);

            // O cabeçalho deve apontar para a Versão 2 [cite: 23]
            $parametros = [
                'VersaoSchema' => 2,
                'MensagemXML' => $xmlAssinado
            ];

            // Realiza a chamada ao método síncrono [cite: 953]
            $resposta = $client->EnvioLoteRPS($parametros);

            return $resposta;
        } catch (SoapFault $e) {
            return "Erro SOAP: " . $e->getMessage();
        }
    }
}
