<?php

include_once __DIR__ . '/../BD/conexao.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo $placa = mysqli_real_escape_string($conexao, $_POST['placa']);
echo '<br>';

echo $chassi = mysqli_real_escape_string($conexao, $_POST['chassi']);
echo '<br>';

echo $nome_veiculo = mysqli_real_escape_string($conexao, $_POST['nome_veiculo']);
echo '<br>';

echo $modelo = mysqli_real_escape_string($conexao, $_POST['modelo']);
echo '<br>';

echo $marca = mysqli_real_escape_string($conexao, $_POST['marca']);
echo '<br>';

echo $ano = mysqli_real_escape_string($conexao, $_POST['ano']);
echo '<br>';

echo $licenciamento = mysqli_real_escape_string($conexao, $_POST['licenciamento']);
echo '<br>';

echo $mes_licenciar = mysqli_real_escape_string($conexao, $_POST['mes_licenciar']);
echo '<br>';

$hoje = date('Y,m,d');

$query = "select * from base_veiculo ";

$result = mysqli_query($conexao, $query);

$row = mysqli_num_rows($result);



$query1 = "select * from base_veiculo where placa = '{$placa}' or chassi = '{$chassi}' ";

$result1 = mysqli_query($conexao, $query1);

$row1 = mysqli_num_rows($result1);



try {

    if ($placa === ""){

        echo "<script>alert('O campo Placa nao pode estar vazio');</script>";

        echo "<script>history.go(-1)</script>";

        

    }elseif($chassi  === ""){

        echo "<script>alert('O campo Chassi nao pode estar vazio');</script>"; 

        echo "<script>history.go(-1)</script>";  

    }elseif($modelo  === ""){

        echo "<script>alert('O campo Modelo nao pode estar vazio');</script>"; 

        echo "<script>history.go(-1)</script>";

     }elseif($marca  === ""){

        echo "<script>alert('O campo Marca nao pode estar vazio');</script>"; 

        echo "<script>history.go(-1)</script>";

    }elseif($ano  === ""){

        echo "<script>alert('O campo ano nao pode estar vazio');</script>";

        echo "<script>history.go(-1)</script>";    

    }elseif($licenciamento  === ""){

        echo "<script>alert('O campo Licenciamento nao pode estar vazio');</script>";

        echo "<script>history.go(-1)</script>";

    }elseif($mes_licenciar  === ""){

        echo "<script>alert('O campo mes_licenciar nao pode estar vazio');</script>";

        echo "<script>history.go(-1)</script>";

    }elseif($row1  >0){

        echo "<script>alert('placa e ou chassi Já Cadastrado em nosso Sistema');</script>";

        echo "<script>history.go(-1)</script>";

    }else{

        // echo "<script>alert('Cadastro sendo realizado');</script>"; 

       $incluircadastro = $conexao ->prepare("INSERT INTO base_veiculo(placa,nome_veiculo,chassi,modelo,marca,ano,licenciado,mes_licenciamento) VALUES ('$placa','$nome_veiculo','$chassi','$modelo','$marca','$ano','$licenciamento','$mes_licenciar')");

       $incluircadastro->execute();

       echo "<script>location.href='../src/pages/form_cadastro_veiculos.php';</script>";

    }

   

} catch (PDOException $e) {

    echo "erro: " . $e->getMessage();

}

