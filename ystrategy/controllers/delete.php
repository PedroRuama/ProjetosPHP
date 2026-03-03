<?php

include './conexao_pdo.php'; // Inclua apenas a conexão PDO
include './conexao.php'; // Inclua apenas a conexão PDO
include './chamadas_sql.php'; // Inclua apenas a conexão PDO

error_reporting(E_ALL);
ini_set('display_errors', 1);

// 1. Defina uma "whitelist" de tabelas e colunas permitidas
$tabelas_permitidas = [
    'transacoes' => 'transacoes_id',
    // Adicione outras tabelas e suas respectivas colunas de ID aqui
];

// 2. Pegue os dados do POST
$tabela_recebida = $_POST['tabela'];
$id_recebido = $_POST['id'];


if (!array_key_exists($tabela_recebida, $tabelas_permitidas)) {
    die("Erro: Tabela inválida ou não permitida.");
}




$nome_tabela = $tabela_recebida;
$nome_coluna_id = $tabelas_permitidas[$tabela_recebida];

$dados_transacao = mysqli_query($conexao, "SELECT * FROM `$nome_tabela` WHERE `$nome_coluna_id` = $id_recebido");
$dados_transacao = $dados_transacao->fetch_assoc();

$update_financas_sql = "UPDATE financas_mes SET total_gastos = total_gastos - :valor, saldoAtual_amount = saldoAtual_amount + :valor WHERE mes_id = :mes_id AND userID = :userID";

$delete_sql = "DELETE FROM `$nome_tabela` WHERE `$nome_coluna_id` = :val_id AND userID = :userID";

try {
    $up_financas = $pdo->prepare($update_financas_sql);

    $up_financas->execute([
        ':valor' => $dados_transacao['amount'],
        ':mes_id' =>  $u_financas['mes_id'],
        ':userID' => $userID
    ]);

    $new_delete = $pdo->prepare($delete_sql);

    $new_delete->execute([
        ':val_id' => $id_recebido,
        ':userID' => $userID
    ]);
    echo "<script>setTimeout(() => { alert('Registro deletado com sucesso'); history.go(-1);}, 500);</script>";
} catch (PDOException $e) {
    // Para produção, grave o erro em um log em vez de exibi-lo
    die("Erro ao deletar o registro: " . $e->getMessage());
}
