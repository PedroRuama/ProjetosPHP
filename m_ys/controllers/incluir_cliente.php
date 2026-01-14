<?php
// 1. Iniciar sessão e definir cabeçalho JSON
session_start();
header('Content-Type: application/json; charset=utf-8');

// 2. Incluir conexão
include_once __DIR__ . '/../BD/conexao.php';

// 3. Receber dados
$dados = filter_input_array(INPUT_POST, FILTER_DEFAULT);

// Validação básica
if (empty($dados['nomecliente'])) {
    echo json_encode(['status' => false, 'msg' => "<div class='alert alert-danger'>Erro: Necessário preencher o campo nome!</div>"]);
    exit;
}

try {
    // --- PASSO 1: GERAR O PRÓXIMO CÓDIGO DO CLIENTE ---
    // Busca o maior codigo_cliente cadastrado atualmente
    $query_max = "SELECT MAX(codigo_cliente) AS maior_codigo FROM base_clientes";
    $result_max = $conexao->query($query_max);
    
    if (!$result_max) {
        throw new Exception("Erro ao consultar último código: " . $conexao->error);
    }
    
    $row_max = $result_max->fetch_assoc();
    
    // Se existir algum cliente, soma +1. Se a tabela estiver vazia, começa do 1.
    $novo_codigo_cliente = ($row_max['maior_codigo']) ? $row_max['maior_codigo'] + 1 : 1;
    $nome_cliente = $dados['nomecliente'];

    // --- PASSO 2: PREPARAR O INSERT ---
    // Inserimos Nome e Código (obrigatórios pela sua lógica).
    // Enviamos '' (vazio) para Email e CPF para evitar o erro "Field doesn't have a default value" em servidores rigorosos.
    // O resto dos dados será preenchido depois via UPDATE no formulário completo.
    
    $query_cliente = "INSERT INTO base_clientes 
                     (codigo_cliente, nome_cliente) 
                     VALUES (?, ?)";

    $inc_cli = $conexao->prepare($query_cliente);

    if (!$inc_cli) {
        throw new Exception("Erro na preparação do SQL: " . $conexao->error);
    }

    // Bind dos parâmetros:
    // 'is' = Integer (codigo_cliente), String (nome_cliente)
    $inc_cli->bind_param('is', 
        $novo_codigo_cliente, 
        $dados['nomecliente']
    );

    // --- PASSO 3: EXECUÇÃO ---
    if ($inc_cli->execute()) {
        $retorna = [
            'status' => true, 
            'marca_id' => $conexao->insert_id, // ID interno do banco (chave primária)
            'codigo_cliente' => $novo_codigo_cliente, // Código de negócio gerado
            'nome_cliente' => $dados['nomecliente'], 
            'msg' => "Cliente $nome_cliente Adicionado à LISTA! Código: $novo_codigo_cliente</div>"
        ];
    } else {
        throw new Exception("Erro ao inserir no banco: " . $inc_cli->error);
    }

} catch (Exception $e) {
    // Retorna erro técnico formatado para o JS ler
    $retorna = [
        'status' => false, 
        'msg' => "<div class='alert alert-danger'>Erro técnico: " . $e->getMessage() . "</div>"
    ];
}

// Retorna o JSON final
echo json_encode($retorna);