<?php


include_once __DIR__ . '/../BD/conexao.php';

session_start(); 

if(!isset($_SESSION['usuario']))

{

	header("Location: ../index.php");

	exit;

}







function retorna($matricula, $conexao){





	$result_os = "SELECT * FROM contas_pagar where id = $matricula LIMIT 1";



	$resultado_os = mysqli_query($conexao, $result_os);

	if($resultado_os->num_rows){

		$row_os = mysqli_fetch_assoc($resultado_os);

		$valores['id_custo'] = $row_os['id_custo'];

		$valores['id_cat'] = $row_os['id_cat'];

		$valores['id_subcat'] = $row_os['id_subcat'];

		$valores['CentroCusto'] = $row_os['CentroCusto'];

		$valores['Categoria'] = $row_os['Categoria'];

		$valores['SubCategoria'] = $row_os['SubCategoria'];

		$valores['data_v'] = $row_os['data_v'];

		$valores['data_p'] = $row_os['data_p'];

		$valores['valor'] = str_replace(".", ",",  $row_os['valor']);

		$valores['valor_p'] = str_replace(".", ",",  $row_os['valor_p']);

		$row_os['pago'] ? $pago = 'SIM' : $pago = 'NAO' ;

		$valores['pago'] = $pago;

		$valores['banco'] = $row_os['banco'];

		$valores['descricao'] = $row_os['descricao'];

		$valores['responsavel'] = $row_os['responsavel'];

		
	}else{

		$valores['id_custo'] = 'sem cadastro';

	}

	return json_encode($valores);

}


if (isset($_GET['matricula']) && !empty($_GET['matricula'])) {
   
    $matricula = intval($_GET['matricula']);
    echo retorna($matricula, $conexao);
	
} else {
    
    header('Content-Type: application/json');
    echo json_encode(['erro' => 'Nenhum ID de conta fornecido.']);
}




?>