<?php

class AssinadorXML
{
    private $certificadoPem;
    private $chavePrivadaPem;

    public function __construct($caminhoCertificado, $senha)
    {
        $pfx = file_get_contents($caminhoCertificado);
        if (!openssl_pkcs12_read($pfx, $certs, $senha)) {
            throw new Exception("Falha ao ler o certificado PFX.");
        }
        $this->certificadoPem = $certs['cert'];
        $this->chavePrivadaPem = $certs['pkey'];
    }

    /**
     * Extrai apenas a string Base64 do certificado PEM, removendo cabeçalhos e quebras de linha.
     */
    private function limparCertificado($certificadoPem)
    {
        $cert = preg_replace('/---.*---/', '', $certificadoPem);
        return str_replace(["\r", "\n", " "], '', $cert);
    }

    /**
     * Assina o documento XML (Padrão Enveloped)
     */
    public function assinarLote($xmlString, $tagParaAssinar = 'PedidoEnvioLoteRPS')
    {
        $dom = new DOMDocument('1.0', 'utf-8');
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = false;
        $dom->loadXML($xmlString);

        $nodeParaAssinar = $dom->getElementsByTagName($tagParaAssinar)->item(0);
        if (!$nodeParaAssinar) {
            throw new Exception("Tag <{$tagParaAssinar}> não encontrada no XML.");
        }

        // 1. Canonicalização (C14N) da tag principal
        $c14nNode = $nodeParaAssinar->C14N(true, false, null, null);
        
        // 2. Geração do DigestValue (SHA1 do nó canonicalizado)
        $digestValue = base64_encode(sha1($c14nNode, true));

        // 3. Montagem do bloco <SignedInfo>
        $signedInfoXML = '
            <SignedInfo xmlns="http://www.w3.org/2000/09/xmldsig#">
                <CanonicalizationMethod Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"/>
                <SignatureMethod Algorithm="http://www.w3.org/2000/09/xmldsig#rsa-sha1"/>
                <Reference URI="">
                    <Transforms>
                        <Transform Algorithm="http://www.w3.org/2000/09/xmldsig#enveloped-signature"/>
                        <Transform Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"/>
                    </Transforms>
                    <DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"/>
                    <DigestValue>' . $digestValue . '</DigestValue>
                </Reference>
            </SignedInfo>';

        $signedInfoDom = new DOMDocument('1.0', 'utf-8');
        $signedInfoDom->preserveWhiteSpace = false;
        $signedInfoDom->formatOutput = false;
        $signedInfoDom->loadXML($signedInfoXML);

        // 4. Canonicalização do <SignedInfo>
        $c14nSignedInfo = $signedInfoDom->documentElement->C14N(true, false, null, null);

        // 5. Geração da Assinatura (RSA-SHA1 do SignedInfo canonicalizado)
        openssl_sign($c14nSignedInfo, $signatureValue, $this->chavePrivadaPem, OPENSSL_ALGO_SHA1);
        $signatureValueBase64 = base64_encode($signatureValue);

        // 6. Extração do Certificado Limpo
        $x509Certificate = $this->limparCertificado($this->certificadoPem);

        // 7. Montagem final do bloco <Signature>
        $signatureXML = '
            <Signature xmlns="http://www.w3.org/2000/09/xmldsig#">
                ' . str_replace(' xmlns="http://www.w3.org/2000/09/xmldsig#"', '', $signedInfoXML) . '
                <SignatureValue>' . $signatureValueBase64 . '</SignatureValue>
                <KeyInfo>
                    <X509Data>
                        <X509Certificate>' . $x509Certificate . '</X509Certificate>
                    </X509Data>
                </KeyInfo>
            </Signature>';

        $signatureDom = new DOMDocument('1.0', 'utf-8');
        $signatureDom->preserveWhiteSpace = false;
        $signatureDom->formatOutput = false;
        $signatureDom->loadXML($signatureXML);

        // 8. Importa o bloco <Signature> para o documento original e o anexa ao final da tag principal
        $signatureNode = $dom->importNode($signatureDom->documentElement, true);
        $nodeParaAssinar->appendChild($signatureNode);

        return $dom->saveXML();
    }
}