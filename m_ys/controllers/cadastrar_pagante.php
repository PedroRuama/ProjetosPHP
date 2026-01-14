<?php
/*echo '<pre>';
var_dump($_POST);
exit;*/

include_once __DIR__ . '/../BD/conexao.php';

// Captura e sanitização
$id_cliente_vinculado = mysqli_real_escape_string($conexao, $_POST['id_cliente_vinculado'] ?? '');
$nome_pagante         = mysqli_real_escape_string($conexao, $_POST['nome_pagante'] ?? '');
$tipo_documento       = mysqli_real_escape_string($conexao, $_POST['tipo_documento'] ?? '');
$documento_identidade = mysqli_real_escape_string($conexao, $_POST['documento_identidade'] ?? '');
$email_cobranca       = mysqli_real_escape_string($conexao, $_POST['email_cobranca'] ?? '');
$telefone             = mysqli_real_escape_string($conexao, $_POST['telefone'] ?? '');
$rua                  = mysqli_real_escape_string($conexao, $_POST['rua'] ?? '');
$numero               = mysqli_real_escape_string($conexao, $_POST['numero'] ?? '');
$bairro               = mysqli_real_escape_string($conexao, $_POST['bairro'] ?? '');
$cidade               = mysqli_real_escape_string($conexao, $_POST['cidade'] ?? '');
$estado               = mysqli_real_escape_string($conexao, $_POST['estado'] ?? '');
$cep                  = mysqli_real_escape_string($conexao, $_POST['cep'] ?? '');
$complemento          = mysqli_real_escape_string($conexao, $_POST['complemento'] ?? '');

try {

    if (
        empty($id_cliente_vinculado) ||
        empty($nome_pagante) ||
        empty($tipo_documento) ||
        empty($documento_identidade)
    ) {
        echo "<script>alert('Dados obrigatórios não informados');</script>";
        echo "<script>history.go(-1)</script>";
        exit;
    }

    // Validação mínima
    if ($id_cliente_vinculado == "" || $nome_pagante == "") {
        echo "<script>alert('Dados obrigatórios não informados');</script>";
        echo "<script>history.go(-1)</script>";
        exit;
    }

    // Evita duplicidade básica (mesmo cliente + mesmo documento)
    $query = "
        SELECT id 
        FROM base_pagantes 
        WHERE id_cliente_vinculado = '{$id_cliente_vinculado}'
          AND documento_identidade = '{$documento_identidade}'
          AND tipo_documento = 'CPF'
        LIMIT 1
    ";

    $result = mysqli_query($conexao, $query);
    $row = mysqli_num_rows($result);

    if ($row > 0) {
        echo "<script>alert('Já existe um pagante com este documento para este cliente');</script>";
        echo "<script>history.go(-1)</script>";
        exit;
    }

    // INSERT
    $sql = "
        INSERT INTO base_pagantes
        (
            id_cliente_vinculado,
            nome_pagante,
            tipo_documento,
            documento_identidade,
            email_cobranca,
            telefone,
            rua,
            numero,
            bairro,
            cidade,
            estado,
            complemento,
            cep
        )
        VALUES
        (
            '{$id_cliente_vinculado}',
            '{$nome_pagante}',
            '{$tipo_documento}',
            '{$documento_identidade}',
            '{$email_cobranca}',
            '{$telefone}',
            '{$rua}',
            '{$numero}',
            '{$bairro}',
            '{$cidade}',
            '{$estado}',
            '{$complemento}',
            '{$cep}'
        )
    ";

    $incluir = $conexao->prepare($sql);
    $incluir->execute();

    echo "<script>location.href='../src/pages/form_cadastro_cliente.php';</script>";

} catch (Exception $e) {

    echo "<script>alert('Erro ao cadastrar pagante');</script>";
    echo "<script>history.go(-1)</script>";

}
