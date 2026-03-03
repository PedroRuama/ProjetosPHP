<?php
session_start();
include_once __DIR__ . '/../BD/conexao.php';

// Função auxiliar APENAS para erros (volta para o login)

$usuario = mysqli_real_escape_string($conexao, $_POST['nome']);
$senha   = mysqli_real_escape_string($conexao, $_POST['senha']);

// QUERIES
$query_cli = "SELECT * FROM base_clientes WHERE (email = '{$usuario}' OR nome_cliente = '{$usuario}') AND senha = md5('{$senha}')";
$sql_cli   = mysqli_query($conexao, $query_cli);
$row_cli   = mysqli_num_rows($sql_cli);

$query_adm = "SELECT * FROM cadastro WHERE (usuario = '{$usuario}' OR email = '{$usuario}') AND SENHA = md5('{$senha}')";
$sql_adm   = mysqli_query($conexao, $query_adm);
$row_adm   = mysqli_num_rows($sql_adm);

$query_mot = "SELECT * FROM base_motorista WHERE UserName_motorista = '{$usuario}' AND senha_motorista = md5('{$senha}')";
$sql_mot   = mysqli_query($conexao, $query_mot);
$row_mot   = mysqli_num_rows($sql_mot);


// LÓGICA DE LOGIN


function erro_acesso($titulo, $texto)
{
    $_SESSION['swal_alert'] = [
        'title' => $titulo,
        'text'  => $texto,
        'icon'  => 'error'
    ];
    header("Location: ../index.php");
    exit;
}

if (empty($usuario)) {
    erro_acesso('Atenção', 'O campo nome não pode estar vazio.');
} elseif ($row_cli == 1) {
    // SUCESSO CLIENTE -> Direto para a página
    $dados = $sql_cli->fetch_assoc();
    $_SESSION['cliente']        = $dados['nome_cliente'];
    $_SESSION['usuario']        = $dados['nome_cliente'];
    $_SESSION['codigo_cliente'] = $dados['codigo_cliente'];
    $_SESSION['ACESSO']         = 'CLIENTE';

    header("Location: ../src/pages/form_cliente.php");
    exit;
} elseif ($row_adm == 1) {
    // SUCESSO ADMIN -> Direto para a página
    $dados = $sql_adm->fetch_assoc();

    if (!$dados['TOKEN']) {
         erro_acesso('Sem Acesso', 'Este usuário não tem acesso ao sistema, consulte o responsável para liberar o acesso');
    }

    $_SESSION['usuario'] = $dados['USUARIO'];
    $_SESSION['acao']    = $dados['acao'];
    $_SESSION['ACESSO']  = $dados['ACESSO'];
    $_SESSION['TIPO_SE'] = ($dados['ACESSO'] == 'FORMIGA') ? 'FORMIGA' : 'MUNDIAL';


    $telas_query = "SELECT nome_ctrl FROM telas_sistema";
    $telas_sistema = mysqli_query($conexao, $telas_query);

    
    $todasAsTelas = [];
    while ($row_telas_sistema = mysqli_fetch_assoc($telas_sistema)) {
        $todasAsTelas[] = $row_telas_sistema['nome_ctrl'];
    }


    // echo "<pre>";
    // print_r($todasAsTelas);
    // echo "</pre>";
    


    // B. Busca no banco quais telas esse usuário tem permissão
    // Estou assumindo que na tabela 'usuario_telas' tem uma coluna com o nome da tela (ex: nome_tela)
    // e uma coluna identificando o usuario (ex: id_usuario ou matricula)

    // Ajuste 'nome_tela' e 'usuario_matricula' conforme suas colunas reais
    $query_perms = "SELECT t.nome_ctrl FROM usuario_telas ut 
			INNER join telas_sistema t on ut.tela_id = t.id
			INNER JOIN cadastro cad on ut.usuario_id = cad.Codigo_cliente
			WHERE cad.USUARIO = '".$dados['USUARIO']."'";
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
    $_SESSION['permissoes'] = $objPermissoes;



    // echo "<pre>";
    // print_r($_SESSION['permissoes']);
    // echo "</pre>";
    
    

    $destino = '../src/pages/form_rt.php';

    if ($dados['acao'] == 'Resumos') $destino = '../src/pages/visao_geral.php';
    if ($dados['acao'] == 'Observador') {
        $destino = '../src/pages/form_m_servicos_NEW.php';
        $_SESSION['motorista'] = $dados['obs_m'] ?? $dados['USUARIO'];
    }

    header("Location: $destino");
    exit;
} elseif ($row_mot == 1) {
    // SUCESSO MOTORISTA -> Direto para a página
    $dados = $sql_mot->fetch_assoc();
    $_SESSION['motorista'] = $dados['UserName_motorista'];

    header("Location: ../src/pages/form_m_servicos_NEW.php");
    exit;
} else {
    // ERRO -> Mostra Popup no Index
    erro_acesso('Acesso Negado', 'Usuário e/ou senha incorretos.');
}
