<?php
include_once __DIR__ . '/../BD/conexao.php';
include_once __DIR__ . '/../BD/conexao_pdo.php';

include_once __DIR__ . '/../chamadas_sql/chamadas_os.php';
include_once __DIR__ . '/../chamadas_sql/chamadas_sql.php';


$hoje = date('d_m_y');
$filename = "$hoje.PEDIDOS.csv";

// Headers para download CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');

// Abre o "arquivo" de saída
$output = fopen('php://output', 'w');

// Adiciona o BOM para o Excel reconhecer os acentos UTF-8
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Cabeçalhos das colunas
fputcsv($output, [
    'Nº', 'Colocação/Troca', 'Data Entrega', 'Cliente', 'Data Retirada', 
    'Motorista', 'Aterro', 'Período', 'Endereço', 'Nº', 'Bairro', 
    'Complemento', 'Cep', 'Telefone', 'Comentário', 'Troca', 'Caçamba', 
    'Tipo Caçamba', 'Status', 'Valor esperado', 'Valor pago', 'Forma Pag', 
    'Identificação Pag', 'Nota Fiscal', 'Tipo Nota', 'Banco', 'Status Pag', 
    'Data Emissão', 'Data Vencimento', 'Data Pagamento', 'Tipo Serviço'
], ';'); // Usando ponto e vírgula que é padrão Excel Brasil

if (isset($base_os_g)) {
    while ($ped = $base_os_g->fetch_assoc()) {
        
        // Tratamento simples dos dados
        $nomes = explode(' ', $ped['motorista']);
        $aterro = ($ped['aterro'] == 'EM_OBRA') ? '---' : $ped['aterro'];
        
        $linha = [
            $ped['num_pedido'],
            $ped['tipo_os'],
            $ped['data_entrega'] ? date('d/m/Y', strtotime($ped['data_entrega'])) : '',
            $ped['nome_cliente'],
            $ped['data_retirada'] ? date('d/m/Y', strtotime($ped['data_retirada'])) : '',
            $nomes[0],
            $aterro,
            $ped['periodo'],
            $ped['Endereco'],
            $ped['numero'],
            $ped['bairro'],
            $ped['complemento'],
            $ped['cep'], // Dica: formatar cep se necessário
            $ped['telefone'],
            $ped['obs'],
            $ped['troca'] ?: '-',
            $ped['cacamba'] ?: '-',
            $ped['tipo_cacamba'] ?: '---',
            $ped['status'],
            number_format($ped['valor'], 2, ',', '.'),
            $ped['valor_pago'] ? number_format($ped['valor_pago'], 2, ',', '.') : '0,00',
            $ped['for_pag'],
            $ped['identificacao_pagamento'],
            $ped['num_nota'] ?: '---',
            $ped['tipo_nota'],
            $ped['banco'],
            $ped['status_pagamento'],
            $ped['data_emissao'] ? date('d/m/Y', strtotime($ped['data_emissao'])) : '-',
            $ped['data_vencimento'] ? date('d/m/Y', strtotime($ped['data_vencimento'])) : '-',
            $ped['data_pagamento'] ? date('d/m/Y', strtotime($ped['data_pagamento'])) : '-',
            $ped['tipo_servico']
        ];

        // Escreve a linha no CSV
        fputcsv($output, $linha, ';');
    }
}

fclose($output);
exit;
?>