<?php

require_once 'NFSeSP_V2.php';
require_once 'AssinadorXML.php';

class GerenciadorNFSeSP
{
    private NFSeSP_V2 $assinadorRPS;
    private AssinadorXML $assinadorLote;
    private string $caminhoCertificado;
    private string $senhaCertificado;
    private string $wsdlUrl = 'https://nfews.prefeitura.sp.gov.br/lotenfe.asmx?WSDL';
    private string $caminhoSchemaXSD;

    public function __construct(string $caminhoCertificado, string $senhaCertificado, string $diretorioSchemas)
    {
        $this->caminhoCertificado = $caminhoCertificado;
        $this->senhaCertificado   = $senhaCertificado;
        
        $this->assinadorRPS  = new NFSeSP_V2($caminhoCertificado, $senhaCertificado);
        $this->assinadorLote = new AssinadorXML($caminhoCertificado, $senhaCertificado);
        
        // Define o caminho do XSD principal para o envio síncrono
        $this->caminhoSchemaXSD = rtrim($diretorioSchemas, '/') . '/PedidoEnvioLoteRPS_v02.xsd';
    }

    /**
     * Orquestra o fluxo completo: Geração -> Validação XSD -> Assinatura -> Envio -> Parse
     */
    public function processarEmissaoSincrona(array $dadosCabecalho, array $dadosRPS): array
    {
        try {
            // 1. Gera o XML bruto (com a assinatura em Base64 apenas do RPS)
            $xmlBruto = $this->gerarXmlLote($dadosCabecalho, $dadosRPS);

            // 2. Valida o XML bruto contra as regras da Prefeitura (XSD) localmente
            $validacao = $this->validarXmlContraXSD($xmlBruto, $this->caminhoSchemaXSD);
            if (!$validacao['valido']) {
                return [
                    'sucesso' => false,
                    'erros'   => [['codigo' => 'XSD_ERROR', 'descricao' => 'Falha de layout: ' . implode(" | ", $validacao['erros'])]]
                ];
            }

            // 3. Assina o Lote completo (Adiciona <Signature> no final do XML validado)
            $xmlAssinado = $this->assinadorLote->assinarLote($xmlBruto, 'PedidoEnvioLoteRPS');

            // 4. Dispara a requisição SOAP síncrona e faz o parse da resposta
            return $this->enviarLoteSoap($xmlAssinado);

        } catch (Exception $e) {
            return [
                'sucesso' => false,
                'erros'   => [['codigo' => 'SYS_ERROR', 'descricao' => $e->getMessage()]]
            ];
        }
    }

    /**
     * Valida o XML contra os schemas locais (XSD)
     */
    private function validarXmlContraXSD(string $xmlBruto, string $caminhoXsdPrincipal): array
    {
        if (!file_exists($caminhoXsdPrincipal)) {
            throw new Exception("Arquivo XSD não encontrado em: {$caminhoXsdPrincipal}");
        }

        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $dom->loadXML($xmlBruto);

        if (!$dom->schemaValidate($caminhoXsdPrincipal)) {
            $erros = libxml_get_errors();
            libxml_clear_errors();
            
            $listaErros = [];
            foreach ($erros as $erro) {
                $listaErros[] = "Linha {$erro->line}: {$erro->message}";
            }
            
            return ['valido' => false, 'erros'  => $listaErros];
        }

        return ['valido' => true];
    }

    /**
     * Monta a string flat do XML do lote para evitar quebra de Hash C14N
     */
    private function gerarXmlLote(array $cabecalho, array $rps): string
    {
        // Recupera a assinatura do RPS gerada pela sua classe existente
        $assinaturaRPSBase64 = $this->assinadorRPS->assinarRPSv2($rps);

        // Montagem estritamente sem espaços em branco ou tabulações entre as tags
        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<PedidoEnvioLoteRPS xmlns="http://www.prefeitura.sp.gov.br/nfe/tipos">';
        $xml .= '<Cabecalho versao="2">';
        $xml .= '<CPFCNPJRemetente><CNPJ>' . $cabecalho['cnpj_remetente'] . '</CNPJ></CPFCNPJRemetente>';
        $xml .= '<transacao>true</transacao>';
        $xml .= '<dtInicio>' . $cabecalho['dt_inicio'] . '</dtInicio>';
        $xml .= '<dtFim>' . $cabecalho['dt_fim'] . '</dtFim>';
        $xml .= '<QtdRPS>1</QtdRPS>';
        $xml .= '</Cabecalho>';
        
        $xml .= '<RPS>';
        $xml .= '<Assinatura>' . $assinaturaRPSBase64 . '</Assinatura>';
        $xml .= '<ChaveRPS>';
        $xml .= '<InscricaoPrestador>' . $rps['im_prestador'] . '</InscricaoPrestador>';
        $xml .= '<SerieRPS>' . $rps['serie'] . '</SerieRPS>';
        $xml .= '<NumeroRPS>' . $rps['numero'] . '</NumeroRPS>';
        $xml .= '</ChaveRPS>';
        $xml .= '<TipoRPS>' . $rps['tipo'] . '</TipoRPS>';
        $xml .= '<DataEmissao>' . $rps['data_emissao'] . '</DataEmissao>';
        $xml .= '<StatusRPS>' . $rps['status'] . '</StatusRPS>';
        $xml .= '<TributacaoRPS>' . $rps['tributacao'] . '</TributacaoRPS>';
        
        // Novos campos da Reforma Tributária (V2)
        $xml .= '<ValorInicialCobrado>' . $rps['valor_inicial_cobrado'] . '</ValorInicialCobrado>';
        $xml .= '<ValorFinalCobrado>' . $rps['valor_final_cobrado'] . '</ValorFinalCobrado>';
        $xml .= '<ValorDeducoes>' . $rps['valor_deducoes'] . '</ValorDeducoes>';
        
        $xml .= '<cClassTrib>' . $rps['c_class_trib'] . '</cClassTrib>';
        $xml .= '<IBSCBS>';
        $xml .= '<NBS>' . $rps['nbs'] . '</NBS>';
        if (!empty($rps['ncm'])) {
            $xml .= '<NCM>' . $rps['ncm'] . '</NCM>';
        }
        $xml .= '</IBSCBS>';

        $xml .= '<CodigoServico>' . $rps['codigo_servico'] . '</CodigoServico>';
        $xml .= '<AliquotaServicos>' . $rps['aliquota'] . '</AliquotaServicos>';
        $xml .= '<ISSRetido>' . ($rps['iss_retido'] ? 'true' : 'false') . '</ISSRetido>';
        
        $xml .= '<ValorPIS>' . $rps['valor_pis'] . '</ValorPIS>';
        $xml .= '<ValorCOFINS>' . $rps['valor_cofins'] . '</ValorCOFINS>';
        $xml .= '<ValorINSS>' . $rps['valor_inss'] . '</ValorINSS>';
        $xml .= '<ValorIR>' . $rps['valor_ir'] . '</ValorIR>';
        $xml .= '<ValorCSLL>' . $rps['valor_csll'] . '</ValorCSLL>';

        $xml .= '<CPFCNPJTomador><CNPJ>' . $rps['cnpj_tomador'] . '</CNPJ></CPFCNPJTomador>';
        $xml .= '<RazaoSocialTomador>' . htmlspecialchars($rps['razao_tomador'], ENT_XML1) . '</RazaoSocialTomador>';
        $xml .= '<Discriminacao>' . htmlspecialchars($rps['discriminacao'], ENT_XML1) . '</Discriminacao>';
        $xml .= '</RPS>';
        $xml .= '</PedidoEnvioLoteRPS>';

        return $xml;
    }

    /**
     * Envia requisição via SoapClient nativo (PHP)
     */
    private function enviarLoteSoap(string $xmlAssinado): array
    {
        $context = stream_context_create([
            'ssl' => [
                'crypto_method' => STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT,
                'verify_peer'   => false,
                'verify_peer_name' => false
            ]
        ]);

        $options = [
            'local_cert'     => $this->caminhoCertificado,
            'passphrase'     => $this->senhaCertificado,
            'stream_context' => $context,
            'soap_version'   => SOAP_1_2,
            'trace'          => true,
            'exceptions'     => true
        ];

        $client = new SoapClient($this->wsdlUrl, $options);
        
        $parametros = [
            'VersaoSchema' => 2,
            'MensagemXML'  => $xmlAssinado
        ];

        // Chama o método EnvioLoteRPS da Prefeitura
        $response = $client->EnvioLoteRPS($parametros);
        
        return $this->parserRetorno($response->EnvioLoteRPSResult);
    }

    /**
     * Analisa o retorno da Prefeitura transformando os nós XML num array simples
     */
    private function parserRetorno(string $xmlRetorno): array
    {
        $xml = simplexml_load_string($xmlRetorno);
        if ($xml === false) {
            throw new Exception("A Prefeitura retornou um XML malformado ou em branco.");
        }

        // Cenário de Sucesso
        if (isset($xml->ChaveNFe) || isset($xml->NFe->ChaveNFe)) {
            $chave = isset($xml->ChaveNFe) ? $xml->ChaveNFe : $xml->NFe->ChaveNFe;
            $numeroNFe = (string) $chave->NumeroNFe;
            $codigoVerificacao = (string) $chave->CodigoVerificacao;

            return [
                'sucesso'            => true,
                'numero_nfe'         => $numeroNFe,
                'codigo_verificacao' => $codigoVerificacao,
                'link_impressao'     => "https://nfe.prefeitura.sp.gov.br/publico/verificacao.aspx?numero={$numeroNFe}&codigo={$codigoVerificacao}"
            ];
        }

        // Cenário de Erro ou Alerta
        if (isset($xml->Alerta) || isset($xml->Erro)) {
            $erros = [];
            $nodosErro = isset($xml->Erro) ? $xml->Erro : $xml->Alerta;
            foreach ($nodosErro as $erro) {
                $erros[] = [
                    'codigo'    => (string) $erro->Codigo,
                    'descricao' => (string) $erro->Descricao
                ];
            }
            return [
                'sucesso' => false,
                'erros'   => $erros
            ];
        }

        throw new Exception("Retorno desconhecido: " . substr($xmlRetorno, 0, 100));
    }
}