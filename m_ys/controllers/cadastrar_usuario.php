<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once __DIR__ . '/../BD/conexao.php';
include_once __DIR__ . '/../BD/conexao_pdo.php';
include_once __DIR__ . '/../repositories/user_repo.php';

$codigo_user = mysqli_real_escape_string($conexao, $_POST['codigo_user']);
// echo '<br>';
$token_user = isset($_POST['token_user']) ?  mysqli_real_escape_string($conexao, $_POST['token_user']) : 0;
// echo '<br>';
$nome_user = mysqli_real_escape_string($conexao, $_POST['nome_user']);
// echo '<br>';
$email_user = mysqli_real_escape_string($conexao, $_POST['email_user']);
// echo '<br>';
$senha_user = mysqli_real_escape_string($conexao, $_POST['senha_user']);
// echo '<br>';
$telefone_user = mysqli_real_escape_string($conexao, $_POST['telefone_user']);
// echo '<br>';
$acesso_user = mysqli_real_escape_string($conexao, $_POST['ACESSO_user']);
// echo '<br>';
$acao_user = mysqli_real_escape_string($conexao, $_POST['acao_user']);
// echo '<br>';
$obs_m_user = isset($_POST['token_user']) ?  mysqli_real_escape_string($conexao, $_POST['obs_m_user']) : '-';
// echo '<br>';
$acao_form = mysqli_real_escape_string($conexao, $_POST['acao_form']);
// echo '<br>';

$listaDeTelas = [
  'BasePedidos',
  'ServicosMotoristas',
  'Resumos',
  'RelatoriosOperacionais',
  'RelatoriosFinanceiros',
  'ContasReceber',
  'ContasPagar',
  'FaturasCora',
  'CadCliente',
  'CadVeiculos',
  'CadMotorista',
  'CadCacambas',
  'CadAterros',
  'CadUser'

];

// 2. Crie um objeto vazio para armazenar o resultado final
$permissoes = new stdClass();

// 3. Percorra a lista e verifique o $_POST
foreach ($listaDeTelas as $tela) {
  // Se estiver no POST, é true (1). Se não estiver, é false (0).
  $permissoes->$tela = isset($_POST[$tela]) ? 1 : 0;
}
$permissoesJson = json_encode($permissoes);

$hoje = date('Y,m,d');


$query1 = "select * from cadastro where USUARIO = '$nome_user'";

$result1 = mysqli_query($conexao, $query1);
$row1 = mysqli_num_rows($result1);





try {

  if ($nome_user === "") {

    echo "<script>alert('O campo USUARIO nao pode estar vazio');</script>";

    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
  } elseif ($senha_user  === "") {

    echo "<script>alert('O campo senha nao pode estar vazio');</script>";

    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
  } elseif ($row1 == 0 && $acao_form != 'NewUser') {
    echo "<script>alert('Não foi possiver realizar a ação, este usuário não existe!');</script>";
  } else {

    $UserConta = new UserRepository($pdo, $token_user, $nome_user, $email_user, $senha_user, $telefone_user, $acesso_user, $acao_user, $obs_m_user, $permissoesJson);

    switch ($acao_form) {
      case 'NewUser':
        if ($row1 == 1) {
          echo "<script>alert('Não foi possiver realizar o cadastro, nome de usuário já existe!');</script>";
        } else {
          echo "<script>alert('Criando cadastro...');</script>";
          if ($UserConta->CreateUser()) {
            echo "<script>alert('Novo usuário criado com sucesso');</script>";
          } else {
            echo "<script>alert('Erro ao criar novo usuário');</script>";
          }
        }
        break;
      case 'UpToken':
        if ($UserConta->Ativar_Desativar()) {
          if ($token_user) {
            echo "<script>alert('Usuário ativado com sucesso');</script>";
          } else {
            echo "<script>alert('Usuário desativado com sucesso');</script>";
          }
        } else {
          echo "<script>alert('Erro ao ativar/desativar usuário');</script>";
        }

        break;


      case 'EditContato':
        if ($UserConta->EditContato()) {
          echo "<script>alert('Email/Telefone do usuário editado com sucesso');</script>";
        } else {
          echo "<script>alert('Erro ao editar informação do usuário');</script>";
        }
        break;

      case 'EditTipoUser':
        if ($UserConta->EditTypeUser()) {
          echo "<script>alert('Tipo do usuário editado com sucesso');</script>";
        } else {
          echo "<script>alert('Erro ao editar informação do usuário');</script>";
        }
        break;
      case 'EditTipoAcao':
        if ($UserConta->EditAcao()) {
          echo "<script>alert('Tipo de acesso editado com sucesso');</script>";
        } else {
          echo "<script>alert('Erro ao editar informação do usuário');</script>";
        }
        break;
      case 'NewPass':
        if ($UserConta->NewSenha()) {
          echo "<script>alert('Senha atualizada com sucesso');</script>";
        } else {
          echo "<script>alert('Erro ao editar informação do usuário');</script>";
        }
        break;
      case 'UpdateAcessoTelas':
        if ($UserConta->AcessoTelas()) {
          echo "<script>alert('Acesso das telas atualizado com sucesso');</script>";
        } else {
          echo "<script>alert('Erro ao editar acesso à telas do usuário');</script>";
        }
        break;

      default:
        # code...
        break;
    }



    echo "<script>location.href = '../src/pages/form_cadastro_usuario.php';</script>";
    // header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
  }
} catch (PDOException $e) {

  echo "erro: " . $e->getMessage();
}
