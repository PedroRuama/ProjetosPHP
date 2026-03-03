<?php

include_once __DIR__ . '/../BD/conexao.php';
function retorna($matricula, $conexao)
{
	// 1. Segurança básica (Sanitização)
	$matricula = mysqli_real_escape_string($conexao, $matricula);

	// 2. Busca os dados do usuário (Seu código original)
	$result_user = "SELECT * FROM cadastro WHERE USUARIO = '$matricula' LIMIT 1";
	$resultado_user = mysqli_query($conexao, $result_user);

	$valores = []; // Inicializa array

	if ($resultado_user->num_rows) {
		$row_aluno = mysqli_fetch_assoc($resultado_user);

		// Preenche os dados básicos
		$valores['senha_user']    = $row_aluno['SENHA'];
		$valores['telefone_user'] = $row_aluno['telefone'];
		$valores['email_user']    = $row_aluno['email'];
		$valores['ACESSO_user']   = $row_aluno['ACESSO'];
		$valores['acao_user']     = $row_aluno['acao'];
		$valores['obs_m_user']    = $row_aluno['obs_m'];
		$valores['TOKEN_user']    = $row_aluno['TOKEN'];
		$valores['codigo_user']   = $row_aluno['Codigo_cliente'];

		// --- NOVA PARTE: LÓGICA DAS TELAS ---

		// A. Lista Mestra: Todas as telas possíveis do seu sistema


		$telas_query = "SELECT nome_ctrl FROM telas_sistema";
		$telas_sistema = mysqli_query($conexao, $telas_query);


		$todasAsTelas = [];
		while ($row_telas_sistema = mysqli_fetch_assoc($telas_sistema)) {
			$todasAsTelas[] = $row_telas_sistema['nome_ctrl'];
		}



		// B. Busca no banco quais telas esse usuário tem permissão
		// Estou assumindo que na tabela 'usuario_telas' tem uma coluna com o nome da tela (ex: nome_tela)
		// e uma coluna identificando o usuario (ex: id_usuario ou matricula)

		// Ajuste 'nome_tela' e 'usuario_matricula' conforme suas colunas reais
		$query_perms = "SELECT t.nome_ctrl FROM usuario_telas ut 
			INNER join telas_sistema t on ut.tela_id = t.id
			INNER JOIN cadastro cad on ut.usuario_id = cad.Codigo_cliente
			WHERE cad.USUARIO = '$matricula'";
		$result_perms = mysqli_query($conexao, $query_perms);

		// Armazena as telas que vieram do banco num array simples
		$telasDoBanco = [];
		while ($row_tela = mysqli_fetch_assoc($result_perms)) {
			$telasDoBanco[] = $row_tela['nome_ctrl'];
		}

		// C. Cria o Objeto de Permissões (1 ou 0)
		$objPermissoes = new stdClass();

		foreach ($todasAsTelas as $tela) {
			// Se o nome da tela estiver no array que veio do banco, é 1. Senão, 0.
			if (in_array($tela, $telasDoBanco)) {
				$objPermissoes->$tela = 1;
			} else {
				$objPermissoes->$tela = 0;
			}
		}

		// D. Adiciona esse objeto dentro da resposta final
		$valores['permissoes'] = $objPermissoes;
	} else {
		$valores['email'] = 'sem cadastro';
	}

	return json_encode($valores);
}


if (isset($_GET['matricula'])) {

	echo retorna($_GET['matricula'], $conexao);
}


?>

<?php

if (!isset($_SESSION['usuario'])) {

	header("Location: index.php");

	exit;
}

?>

