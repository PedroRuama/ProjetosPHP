<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start(); // Garante que temos acesso à sessão
include_once __DIR__ . '/../BD/conexao.php';

// 1. Verificação de Segurança (Autenticação)
// Impede que alguém chame esse arquivo direto pelo navegador sem estar logado
if (!isset($_SESSION['usuario'])) {
    die("Acesso Negado.");
}

// 2. Recebendo os dados com filtros
// filter_input retorna FALSE se falhar, garantindo que ID seja um número
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
// echo '<br>';
$tabela_recebida = mysqli_real_escape_string($conexao,$_POST['tabela'])?? '';
// echo '<br>';

// 3. WHITELIST (O passo mais importante para segurança da tabela)
// Defina aqui EXATAMENTE quais tabelas podem sofrer delete por esse arquivo.
$tabelas_permitidas = [
    'SubCategoriaCusto',
    'base_valores',
    'base_clientes',
    'base_veiculo',
    'base_motorista',
    'base_aterro',
    'cadastro'
];

// Se o ID não for número OU a tabela não estiver na lista permitida, paramos tudo.
if (!isset($id) || !in_array($tabela_recebida, $tabelas_permitidas)) {
    // Log do erro para você saber que tentaram invadir
    error_log("Tentativa de delete invalido: Tabela=$tabela_recebida ID=$id Usuario=" . $_SESSION['usuario']);
    die("Erro: Parâmetros inválidos ou operação não permitida.");
}



switch ($tabela_recebida) {
    case 'base_motorista':
        $id_name = 'id_motorista';
        break;
    case 'cadastro':
        $id_name = 'Codigo_cliente';
        break;

    default:
        $id_name = 'id';
        break;
}


// 4. Prepared Statement Real
// Como validamos a tabela na whitelist acima, é seguro concatenar agora.
$sql = "DELETE FROM $tabela_recebida WHERE $id_name = ?";

$stmt = $conexao->prepare($sql);

if ($stmt) {
    // O "i" indica que o parâmetro é um Inteiro (Integer)
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // 5. Redirecionamento PHP (Mais seguro que JS)
        // Tenta voltar para a página anterior
        $voltar = $_SERVER['HTTP_REFERER'] ?? 'index.php'; // Se não tiver referer, vai pro index
        header("Location: $voltar");
        exit;
    } else {
        die("Erro ao executar exclusão.");
    }

    $stmt->close();
} else {
    die("Erro na preparação da query.");
}
