<?php
// 1. INCLUDES
include_once __DIR__ . '/../BD/conexao.php';

// 2. CONFIGURAÇÃO
$hoje = date('d_m_Y');
$filename = "$hoje.CLIENTES.csv";

// 3. CABEÇALHOS (HEADERS)
// Avisa o navegador que é um CSV e força o download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');

// 4. ABRIR SAÍDA DE DADOS
// 'php://output' escreve direto no corpo da resposta HTTP (download)
$output = fopen('php://output', 'w');

// 5. CORREÇÃO DE ACENTUAÇÃO (BOM)
// Escreve o Byte Order Mark para o Excel saber que é UTF-8 e exibir acentos corretamente
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// 6. CABEÇALHO DAS COLUNAS
// O ';' é o separador padrão do Excel no Brasil
fputcsv($output, [
    'Contrato', 
    'Cliente', 
    'Email', 
    'CPF', 
    'RG', 
    'Telefone', 
    'Credito', 
    'Tipo de Nota', 
    'Administrador'
], ';'); 

// 7. BUSCA NO BANCO
// Adicionei validação de erro na query
$query = "SELECT * FROM base_clientes ORDER BY codigo_cliente DESC";
$sql_cadastro_cliente = mysqli_query($conexao, $query);

if (!$sql_cadastro_cliente) {
    // Se der erro no SQL, paramos aqui para não gerar um arquivo CSV com erro de PHP dentro
    die("Erro na consulta SQL: " . mysqli_error($conexao));
}

// 8. LOOP DOS DADOS
while ($venda = $sql_cadastro_cliente->fetch_assoc()) {
    
    // Monta o array na ordem exata das colunas do cabeçalho
    $linha = [
        $venda['codigo_cliente'],
        $venda['nome_cliente'],
        $venda['email'],
        // Uma dica: colocar um espaço antes do número evita que o Excel 
        // transforme CPF/RG em notação científica ou corte o zero à esquerda.
        // Se preferir o dado puro, remova o " " .
        " " . $venda['CPF'], 
        " " . $venda['rg'],
        $venda['telefone_contato'],
        number_format($venda['credito_cliente'], 2, ',', '.'), // Formata o dinheiro para PT-BR
        $venda['tipo_nota'],
        $venda['administrador']
    ];

    // Escreve a linha no CSV tratando automaticamente aspas e caracteres especiais
    fputcsv($output, $linha, ';');
}

// 9. FECHAMENTO
fclose($output);
// Importante: O script deve morrer aqui. Não tente redirecionar depois.
exit;
?>