<?php
include_once __DIR__ . '/../BD/conexao.php';

// 1. Captura e sanitização dos dados do PAGANTE
$id_cliente_vinculado = mysqli_real_escape_string($conexao, $_POST['id_cliente_vinculado'] ?? '');
$nome_pagante         = mysqli_real_escape_string($conexao, $_POST['nome_pagante'] ?? '');
$tipo_documento       = mysqli_real_escape_string($conexao, $_POST['tipo_documento'] ?? '');
$documento_identidade = mysqli_real_escape_string($conexao, $_POST['documento_identidade'] ?? '');
$email_cobranca       = mysqli_real_escape_string($conexao, $_POST['email_cobranca'] ?? '');
$telefone             = mysqli_real_escape_string($conexao, $_POST['telefone'] ?? '');
$senha_raw            = $_POST['senha_pagante'] ?? ''; // Nova senha

// 2. Captura dos dados do ENDEREÇO
$rua                  = mysqli_real_escape_string($conexao, $_POST['rua'] ?? '');
$numero               = mysqli_real_escape_string($conexao, $_POST['numero'] ?? '');
$bairro               = mysqli_real_escape_string($conexao, $_POST['bairro'] ?? '');
$cidade               = mysqli_real_escape_string($conexao, $_POST['cidade'] ?? '');
$estado               = mysqli_real_escape_string($conexao, $_POST['estado'] ?? '');
$cep                  = mysqli_real_escape_string($conexao, $_POST['cep'] ?? '');
$complemento          = mysqli_real_escape_string($conexao, $_POST['complemento'] ?? '');

try {
    // Validações Básicas
    if (empty($id_cliente_vinculado) || empty($nome_pagante) || empty($documento_identidade)) {
        throw new Exception("Preencha os campos obrigatórios (Nome e Documento).");
    }

    // Verifica duplicidade de documento para este cliente (apenas no caso de ser cpf)
    $check = mysqli_query($conexao, "SELECT id FROM base_pagantes WHERE id_cliente_vinculado = '$id_cliente_vinculado' AND tipo_documento = 'CPF' AND documento_identidade = '$documento_identidade' LIMIT 1");
    if (mysqli_num_rows($check) > 0) {
        throw new Exception("Já existe um pagante com este documento para este cliente.");
    }

    // Inicia Transação 
    mysqli_autocommit($conexao, FALSE);

    // Inserir PAGANTE
    // caso insira uma senha, este login vai para o banco de dados e o usuário fica como ativo = 1
    $senha_hash = !empty($senha_raw) ? md5($senha_raw) : NULL; 
    $ativo = !empty($senha_raw) ? 1 : 0; 
    
    $sql_pagante = "INSERT INTO base_pagantes 
                    (id_cliente_vinculado, nome_pagante, tipo_documento, documento_identidade, email_cobranca, telefone, senha, ativo) 
                    VALUES 
                    ('$id_cliente_vinculado', '$nome_pagante', '$tipo_documento', '$documento_identidade', '$email_cobranca', '$telefone', '$senha_hash', $ativo)";
    
    if (!mysqli_query($conexao, $sql_pagante)) {
        throw new Exception("Erro ao salvar pagante: " . mysqli_error($conexao));
    }

    // Pega o ID gerado
    $id_novo_pagante = mysqli_insert_id($conexao);

    // Inserir ENDEREÇO (Vinculado ao ID acima)
    if (!empty($rua)) {
        $sql_end = "INSERT INTO base_enderecos_pagantes 
                    (id_pagante, tipo_endereco, rua, numero, bairro, cidade, estado, cep, complemento) 
                    VALUES 
                    ('$id_novo_pagante', 'PRINCIPAL', '$rua', '$numero', '$bairro', '$cidade', '$estado', '$cep', '$complemento')";
        
        if (!mysqli_query($conexao, $sql_end)) {
            throw new Exception("Erro ao salvar endereço: " . mysqli_error($conexao));
        }
    }

    // Confirma tudo
    mysqli_commit($conexao);
    
    echo "<script>location.href='../src/pages/form_cadastro_cliente.php';</script>";

} catch (Exception $e) {
    mysqli_rollback($conexao); // Desfaz se deu erro
    echo "<script>alert('" . $e->getMessage() . "');</script>";
    echo "<script>history.go(-1)</script>";
}
?>
