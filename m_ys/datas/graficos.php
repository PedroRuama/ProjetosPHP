<?php
// header('Content-Type: application/json');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION['usuario'])) {

    header("Location: ../index.php");

    exit;
} else {
    $user = $_SESSION['usuario'];
}

// Define quais endereços podem acessar este arquivo
$origem = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';

// Lista de domínios permitidos (adicione o seu específico aqui)
// Lista de domínios permitidos
$dominiosPermitidos = [
    // Ambientes Locais (Desenvolvimento)
    'https://www.localhost',
    'http://localhost', 
    'https://localhost',
    'http://127.0.0.1',

    // Ambientes Online (Produção) 
    'https://www.mundialentulhos.com.br',
    'https://mundialentulhos.com.br', // Caso acessem sem o www
    'http://mundialentulhos.com.br'   // Caso acessem sem https (redirecionamento)
];
// Se a origem estiver na lista OU se for vazia (acesso direto/mesma origem), libera
if (in_array($origem, $dominiosPermitidos) || empty($origem)) {
    // Se a origem for vazia, usamos o seu domínio principal como padrão
    $headerOrigin = empty($origem) ? 'https://www.localhost' : $origem;
    
    header("Access-Control-Allow-Origin: $headerOrigin");
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Max-Age: 86400');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
}

// Tratamento para requisições de teste (OPTIONS) do navegador
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Inicia sessão e define tipo de conteúdo
session_start();
header('Content-Type: application/json; charset=utf-8');

// --- FIM DA CONFIGURAÇÃO CORS ---

// Verifica Login
if (!isset($_SESSION['usuario']) && !isset($_SESSION['id_usuario'])) {
    http_response_code(401); 
    echo json_encode(['error' => 'Sessão expirada. Faça login novamente.']);
    exit;
}

try {
    // Captura qual gráfico o JS está requisitando
    $chartRequested = isset($_GET['chart']) ? $_GET['chart'] : null;

    // Inclui as consultas gerais (Assume-se que isso conecta ao banco e prepara vars)
    include_once __DIR__ .'/../chamadas_sql/chamadas_relatorio.php';

    $response = [];

    // --- BLOC LÓGICO: Clientes ---
    switch ($chartRequested) {
        case 'salesChart':
            $dataClientes = [
                'labels' => [],
                'values' => []
            ];

            if (isset($top10cliente)) {
                while ($row = $top10cliente->fetch_assoc()) {
                    $dataClientes['labels'][] = $row['nome_cliente'];
                    $dataClientes['values'][] = (int)$row['caçambas'];
                }
            }

            if (empty($dataClientes['labels'])) {
                // Opcional: Enviar array vazio ou erro, dependendo de como quer tratar
                throw new Exception("Nenhum dado encontrado para clientes");
            }

            $response['clientes'] = $dataClientes;
            break;


        case 'receitasChart':
            $dataReceitas = [
                'labels' => [],
                'values' => []
            ];

            if (isset($top10valor)) {
                while ($row = $top10valor->fetch_assoc()) {
                    $dataReceitas['labels'][] = $row['nome_cliente'];
                    $dataReceitas['values'][] = (float)$row['valor'];
                }
            }

            if (empty($dataReceitas['labels'])) {
                throw new Exception("Nenhum dado encontrado para receitas");
            }

            $response['receitas'] = $dataReceitas;

            break;

        case 'receitasMotoChart':
            $dataMoto = [
                'labels' => [],
                'values' => []
            ];

            if (isset($relatorio_motorista)) {
                while ($row = $relatorio_motorista->fetch_assoc()) {
                    $dataMoto['labels'][] = $row['Motorista_retirada'];
                    // $dataMoto['values_qtde'][] = $row['qtde']; // Não usado no gráfico JS atual
                    $dataMoto['values'][] = (float)$row['valor'];
                }
            }

            if (empty($dataMoto['labels'])) {
                throw new Exception("Nenhum dado encontrado para motoristas");
            }

            $response['receitaMoto'] = $dataMoto;
            break;


        default:
            // --- BLOC LÓGICO: Gráficos Financeiros (Doughnuts) ---
            // Se o pedido não for nenhum dos acima, assumimos que é um gráfico financeiro
            // que usa a estrutura $Porcent_byCat.
            // Alternativamente, poderíamos verificar com um array de nomes permitidos.

            // Montamos o array completo de porcentagens, pois o JS filtra qual campo quer usar.
            // Isso evita ter que criar um 'if' para cada um dos 15 gráficos de rosca.

            if (!isset($Porcent_byCat)) {
                throw new Exception("Dados financeiros não disponíveis");
            }

            $dataPorcent = [
                'labels' => ['Categoria', 'Restante'], // Labels genéricos
                'fat_v' => [
                    $Porcent_byCat['bruto']
                ],
                'custo_v' => [
                    $Porcent_byCat['custo'],
                    100 - $Porcent_byCat['custo']
                ],
                'pags_n_r' => [
                    $Porcent_byCat['pags_n_r'],
                    100 - $Porcent_byCat['pags_n_r']
                ],
                'imposto' => [
                    $Porcent_byCat['imposto'],
                    100 - $Porcent_byCat['imposto']
                ],
                'lucro_bruto' => [
                    $Porcent_byCat['lucro_bruto'],
                    100 - $Porcent_byCat['lucro_bruto']
                ],
                'despesa_f' => [
                    $Porcent_byCat['despesa_fixa'],
                    100 - $Porcent_byCat['despesa_fixa']
                ],
                'despesa_v' => [
                    $Porcent_byCat['despesa_variavel'],
                    100 - $Porcent_byCat['despesa_variavel']
                ],
                'entrada_saida' => [
                    $Porcent_byCat['entrada_saida'],
                    100 - $Porcent_byCat['entrada_saida']
                ],
                'custo_investimentos' => [
                    $Porcent_byCat['custo_investimentos'],
                    100 - $Porcent_byCat['custo_investimentos']
                ],
                'margem_contribuicao' => [
                    $Porcent_byCat['margem_contribuicao'],
                    100 - $Porcent_byCat['margem_contribuicao']
                ],
                'despesa_financeira' => [
                    $Porcent_byCat['despesa_financeira'],
                    100 - $Porcent_byCat['despesa_financeira']
                ],
                'receita_financeira' => [
                    $Porcent_byCat['receita_financeira'],
                    100 - $Porcent_byCat['receita_financeira']
                ],
                'outras_receitas' => [
                    $Porcent_byCat['outras_receitas'],
                    100 - $Porcent_byCat['outras_receitas']
                ],
                'lucro_liquido' => [
                    $Porcent_byCat['lucro_liquido'],
                    100 - $Porcent_byCat['lucro_liquido']
                ],
                'bonus_dividendos' => [
                    $Porcent_byCat['bonus_dividendos'],
                    100 - $Porcent_byCat['bonus_dividendos']
                ],
            ];

            $response['porcentagem_fat'] = $dataPorcent;
            // Labels gerais que alguns gráficos usam
            $response['labels'] = ['Principal', 'Restante'];




            break;
    }



    echo json_encode($response, JSON_NUMERIC_CHECK);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro no banco de dados: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
