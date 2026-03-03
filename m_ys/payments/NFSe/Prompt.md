Atue como um Engenheiro de Software Sênior especialista em integrações fiscais e PHP. Preciso de ajuda para finalizar a construção de um sistema de emissão de NFS-e para a Prefeitura de São Paulo, utilizando o Web Service oficial (versão 3.3.5 do manual) e o layout XSD Versão 2 (já contemplando a Reforma Tributária de 2026).

## 1. Contexto e Arquitetura do Projeto
- **Backend:** PHP puro ou micro-framework.
- **Banco de Dados:** MySQL (para armazenar os dados dos serviços, notas e status final de emissão).
- **Segurança:** As senhas do certificado digital A1 (.pfx/.pem) e os caminhos dos arquivos devem ser lidos de um arquivo `.env`.
- **Comunicação:** `SoapClient` nativo do PHP com autenticação mútua TLS 1.2.
- **Fluxo:** Estritamente Síncrono.
- **Classes Existentes (Já implementadas):**
  1. `NFSeSP_V2`: Responsável por gerar a string de 86 posições (layout v2) e assinar com RSA-SHA1, retornando a Base64 para a tag `<Assinatura>` do RPS.
  2. `AssinadorXML`: Responsável por receber o XML bruto, aplicar a canonicalização (C14N) e gerar a estrutura Enveloped XML Digital Signature (tag `<Signature>`) no final do documento, usando `DOMDocument` e `openssl`.

## 2. O que precisa ser desenvolvido agora (Requisitos)
Escreva o código em PHP para a classe `GerenciadorNFSeSP` que orquestre o seguinte fluxo:

### Passo A: Mapeamento e Geração do XML Bruto
Crie um método que receba um array de dados do banco de dados (MySQL) e monte a string XML do nó `<PedidoEnvioLoteRPS>` de acordo com a Versão 2. 
* Atenção aos novos campos da reforma tributária exigidos dentro de `<tpRPS>`: 
  - `<cClassTrib>` (Classificação Tributária).
  - Bloco `<IBSCBS>` contendo código NBS e possivelmente NCM.
  - Retirada do campo `<ValorServicos>` (usar `<ValorInicialCobrado>` e `<ValorFinalCobrado>`).
  - Tags de PIS, COFINS, INSS, IR e CSLL que agora são obrigatórias na v2.

### Passo B: Assinatura Individual do RPS
Para cada RPS no lote, instancie a classe existente `NFSeSP_V2`, passe os dados referentes, recupere o hash assinado e injete na tag `<Assinatura>`.

### Passo C: Assinatura do XML
Após fechar a string do `<PedidoEnvioLoteRPS>`, instancie a classe existente `AssinadorXML` e passe o XML bruto para que a tag `<Signature>` seja anexada ao final do documento.

### Passo D: Envio SOAP (Fluxo Síncrono) e Tratamento de Resposta
Implemente o método que pega esse XML assinado e faz o envio para o endpoint síncrono: `https://nfews.prefeitura.sp.gov.br/lotenfe.asmx?WSDL`.
* Utilize o método SOAP `EnvioLoteRPS`.
* A resposta síncrona retornará imediatamente o processamento. O método deve fazer o parser do XML de retorno:
  - **Se Sucesso:** Extrair o Número da NFS-e (`<Numero>`) e o Código de Verificação (`<CodigoVerificacao>`). Retornar esses dados para que eu possa fazer o `UPDATE` no MySQL com o status "Emitida" e salvar o link de impressão.
  - **Se Erro:** Extrair a lista de erros (`<Codigo>` e `<Descricao>`) e retornar para atualizar o banco de dados como "Falha na Emissão".

## 3. Diretrizes de Código
- Escreva um código limpo, com tipagem e comentários explicativos nas regras de negócio (especialmente na montagem do XML e no parser do retorno síncrono usando `SimpleXMLElement`).
- Considere que a codificação do XML deve ser estritamente UTF-8 e os nós não devem conter espaços em branco desnecessários entre eles para não quebrar o C14N da assinatura.
- Forneça também um exemplo de script de execução (um `index.php` de teste) que mostre como carregar as variáveis do `.env`, buscar um dado fictício no formato esperado, passar para o `GerenciadorNFSeSP` e imprimir o resultado da nota gerada ou os erros retornados.
- Crie novas classes se necessario, descrevendo o porque e o como funciona o uso delas

## 4. Observaçĩoes
- Já existe uma base de arquivos .xsd de já de acordo com a reforma triburatia para utilização correta, estão todos em uma pasta chamada schemas-reformatributaria-v02-4/, contendo: 

ConsultaGuia_v02.xsd 
EmissaoGuiaAsync_v02.xsd        
PedidoConsultaCNPJ_v02.xsd        
PedidoConsultaNFe_v02.xsd        
PedidoEnvioRPS_v02.xsd          
RetornoConsultaCNPJ_v02.xsd       
RetornoEnvioLoteRPS_v02.xsd     
TiposNFeAsync_v02.xsd
ConsultaSituacaoGuiaAsync_v02.xsd  
PedidoCancelamentoLote_v02.xsd  
PedidoConsultaLote_v02.xsd        
PedidoEnvioLoteRPSAsync_v02.xsd  
PedidoInformacoesLote_v02.xsd   
RetornoConsulta_v02.xsd           
RetornoEnvioRPS_v02.xsd         
TiposNFe_v02.xsd
ConsultaSituacaoLoteAsync_v02.xsd  
PedidoCancelamentoNFe_v02.xsd   
PedidoConsultaNFePeriodo_v02.xsd  
PedidoEnvioLoteRPS_v02.xsd       
RetornoCancelamentoNFe_v02.xsd  
RetornoEnvioLoteRPSAsync_v02.xsd  
RetornoInformacoesLote_v02.xsd  
xmldsig-core-schema_v02.xsd