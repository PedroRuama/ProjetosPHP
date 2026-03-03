<?php 


include 'conexao.php';
include 'conexao_pdo.php';


$sql = mysqli_query($conexao, "SELECT * FROM transacoes WHERE userID = 3 AND mes_id = 17 ");
$gastoTOTAL = 0;

while ($transacoes = $sql->fetch_assoc()) {
    if ($transacoes['tipo'] == 'gasto') {
      $gastoTOTAL +=  $transacoes['amount'];
    }
}


try{
$update_sql = $pdo->prepare("UPDATE financas_mes set total_gastos = :gastosT WHERE userID = 3 AND mes = 8 AND ano = 2025");

$update_sql->execute([
':gastosT' => $gastoTOTAL
]);

}catch (PDOException $e) {
    // Para produção, grave o erro em um log em vez de exibi-lo
    die("Erro ao deletar o registro: " . $e->getMessage());
}




?>