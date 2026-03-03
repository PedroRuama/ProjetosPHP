<?php

require_once 'GerenciadorNFSeSP.php';
include_once __DIR__ . '/../../BD/conexao_pdo.php';
include_once __DIR__ . '/../../BD/conexao.php';
// require __DIR__. '/../vendor/autoload.php';


// $dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
// $dotenv->load();

 

// 1. Configurações de Ambiente (Ideal ler de um arquivo .env real)
$caminhoCertificado = __DIR__ . $_ENV['CERTIFICADO_CAMINHO']; // Caminho lido do seu .env
$senhaCertificado   = $_ENV['CERTIFICADO_PASS'];                        // Senha lida do seu .env
$pastaSchemasXSD    = __DIR__ . '/schemas-reformatributaria-v02-4/';


// 3. Montagem dos Dados
// (Esses dados normalmente viriam de uma consulta "SELECT * FROM servicos_pendentes")

echo $ids_os_NFSe = mysqli_escape_string($conexao, $_POST['ids_os_NFSe']);

$dadosCabecalho = [
    'cnpj_remetente' => '12345678000199', // Seu CNPJ
    'dt_inicio'      => date('Y-m-d'),
    'dt_fim'         => date('Y-m-d')
];

echo '<pre>';
echo print_r($dadosCabecalho);
echo '</pre>';


$dadosRPS = [
    'im_prestador'          => '12345678',
    'serie'                 => 'RPS  ', // 5 posições
    'numero'                => '000000000001', // 12 posições com zeros
    'tipo'                  => 'RPS',
    'data_emissao'          => date('Y-m-d'),
    'status'                => 'N', // N - Normal, C - Cancelado
    'tributacao'            => 'T', // T - Tributado em SP, F - Fora de SP
    'valor_inicial_cobrado' => '1500.00',
    'valor_final_cobrado'   => '1500.00',
    'valor_deducoes'        => '0.00',
    'c_class_trib'          => '1', // 1 - Geral, etc (Reforma Tributária)
    'nbs'                   => '1.01',
    'ncm'                   => '', 
    'codigo_servico'        => '02804',
    'aliquota'              => '0.05', // 5% de ISS
    'iss_retido'            => false,
    'valor_pis'             => '0.00',
    'valor_cofins'          => '0.00',
    'valor_inss'            => '0.00',
    'valor_ir'              => '0.00',
    'valor_csll'            => '0.00',
    'cnpj_tomador'          => '98765432000111',
    'razao_tomador'         => 'Empresa Tomadora de Servicos SA',
    'discriminacao'         => 'Servicos de Analise e Desenvolvimento de Sistemas. Referente a fatura 123.'
];



echo '<pre>';
echo print_r($dadosRPS);
echo '</pre>';

// 4. Inicia o Processo de Emissão
echo "Iniciando emissão do RPS {$dadosRPS['numero']}...\n";

exit();

$gerenciador = new GerenciadorNFSeSP($caminhoCertificado, $senhaCertificado, $pastaSchemasXSD);
$resultado   = $gerenciador->processarEmissaoSincrona($dadosCabecalho, $dadosRPS);

// 5. Trata o Retorno e Atualiza o Banco de Dados MySQL
if ($resultado['sucesso']) {
    echo "✅ [SUCESSO] Nota Emitida!\n";
    echo "NFS-e: " . $resultado['numero_nfe'] . "\n";
    echo "Código de Verificação: " . $resultado['codigo_verificacao'] . "\n";
    echo "Link de Impressão: " . $resultado['link_impressao'] . "\n";

    // Update na sua tabela
    $sql = "UPDATE notas_emitidas 
            SET status = 'EMITIDA', numero_nfe = :nfe, codigo_verificacao = :cod, link_impressao = :link 
            WHERE numero_rps = :rps";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nfe'  => $resultado['numero_nfe'],
        ':cod'  => $resultado['codigo_verificacao'],
        ':link' => $resultado['link_impressao'],
        ':rps'  => $dadosRPS['numero']
    ]);

} else {
    echo "❌ [FALHA] Erro na emissão:\n";
    foreach ($resultado['erros'] as $erro) {
        echo " - [{$erro['codigo']}] {$erro['descricao']}\n";
    }

    // Update registrando o erro na sua tabela
    $sql = "UPDATE notas_emitidas 
            SET status = 'FALHA', mensagem_erro = :erro 
            WHERE numero_rps = :rps";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':erro' => json_encode($resultado['erros']),
        ':rps'  => $dadosRPS['numero']
    ]);
}