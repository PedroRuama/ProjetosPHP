<?php


if (!isset($_SESSION)) {

    session_start();
}


error_reporting(E_ALL);
ini_set('display_errors', 1);


// $dbhost = '127.0.0.1:3306';
// $dbusername = 'u247855321_ystrategy';
// $dbpassword = 'B^$SJoB=b9T';
// $dbname = 'u247855321_ystrategy_bd';


$dbhost = 'localhost';
$dbusername = 'root';
$dbpassword = '';
$dbname = 'ystrategy_bd';


$dsn = "mysql:host=$dbhost;dbname=$dbname;charset=utf8mb4";


try{
    $pdo = new PDO($dsn, $dbusername, $dbpassword);

    // echo "Conexão com banco $dbname estabelecida com sucesso";

}catch(PDOException $e){
    // die("Erro ao tentar se conectar com o banco de dados: " . $e->getMessage());
}


?>