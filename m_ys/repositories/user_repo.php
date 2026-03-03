<?php


class UserRepository
{

    private int $idUser;
    private int $token;
    private string $nome;
    private string $email;
    private string $senha;
    private string $telefone;
    private string $sessao;
    private string $acesso;
    private string $acao;
    private string $MotoObserver;
    private string $permissoes;

    private PDO $pdo;


    public function __construct(PDO $pdo, int $tokenUser, string $nomeUser, string $emailUser, string $senhaUser, string $telefoneUser, string $acessoUser, string $acaoUser, string $MotoObserverUser, string $permissoes = '{}')
    {
        $this->pdo = $pdo;
        // $this->idUser = $id;
        $this->token = $tokenUser;
        $this->nome = $nomeUser;
        $this->email = $emailUser;
        $this->senha = $senhaUser;
        $this->telefone = $telefoneUser;
        $this->sessao = 'Administrador';
        $this->acesso = $acessoUser;
        $this->acao = $acaoUser;
        $this->MotoObserver = $MotoObserverUser;
        $this->permissoes = $permissoes;
    }

    public function CreateUser(): bool
    {
        try {
            $incluircadastro = $this->pdo->prepare(
                "INSERT INTO cadastro (USUARIO, TOKEN, SENHA, email, ACESSO, sessao, acao, telefone, obs_m)
                VALUES (:nome,:token, md5(:senha), :email, :acesso, :sessao, :acao, :tel,:obs_Moto);"
            );


            return $incluircadastro->execute([
                ':email' => $this->email,
                ':nome'   => $this->nome,
                ':senha'   => $this->senha,
                ':token' => $this->token,
                ':tel' => $this->telefone,
                ':sessao' => $this->sessao,
                ':acao' => $this->acao,
                ':acesso' => $this->acesso,
                ':obs_Moto' => $this->MotoObserver
            ]);
        } catch (PDOException $e) {
            // Tratamento de erro básico
            // echo "Erro ao cadastrar: " . $e->getMessage();
            return false;
        }
    }


    public function Ativar_Desativar(): bool
    {
        try {
            $upTOKEN = $this->pdo->prepare(
                "UPDATE cadastro SET TOKEN = :token WHERE USUARIO = :nome"
            );

            return $upTOKEN->execute([
                ':nome'   => $this->nome,
                ':token' => $this->token,
            ]);
        } catch (PDOException $e) {
            // echo "Erro ao ativar/desativar: " . $e->getMessage();
            return false;
        }
    }
    public function EditContato(): bool
    {
        try {
            $EditContact = $this->pdo->prepare(
                "UPDATE cadastro SET email = :email, telefone = :tel WHERE USUARIO = :nome"
            );

            return $EditContact->execute([
                ':email' => $this->email,
                ':nome'   => $this->nome,
                ':tel' => $this->telefone
            ]);
        } catch (PDOException $e) {
            // echo "Erro ao editar contato: " . $e->getMessage();
            return false;
        }
    }
    public function EditTypeUser(): bool
    {
        try {
            $EditContact = $this->pdo->prepare(
                "UPDATE cadastro SET ACESSO = :acesso WHERE USUARIO = :nome"
            );

            return $EditContact->execute([
                ':acesso' => $this->acesso,
                ':nome'   => $this->nome,

            ]);
        } catch (PDOException $e) {
            // echo "Erro ao editar tipo do usuario (ACESSO): " . $e->getMessage();
            return false;
        }
    }
    public function EditAcao(): bool
    {
        try {
            $EditContact = $this->pdo->prepare(
                "UPDATE cadastro SET acao = :acao WHERE USUARIO = :nome"
            );

            return $EditContact->execute([
                ':acao' => $this->acao,
                ':nome'   => $this->nome,

            ]);
        } catch (PDOException $e) {
            // echo "Erro ao editar acao: " . $e->getMessage();
            return false;
        }
    }
    
    public function NewSenha(): bool
    {
        try {
            $EditContact = $this->pdo->prepare(
                "UPDATE cadastro SET SENHA = md5(:senha) WHERE USUARIO = :nome"
            );

            return $EditContact->execute([
                ':senha' => $this->senha,
                ':nome'   => $this->nome,

            ]);
        } catch (PDOException $e) {
            // echo "Erro ao editar senha: " . $e->getMessage();
            return false;
        }
    }


    public function AcessoTelas()
    {
        try {

            $listaPermissoes = json_decode($this->permissoes, true);

            foreach ($listaPermissoes as $nomeDaTela => $temPermissao) {
                if ($temPermissao) {
                    $sql = 'INSERT INTO usuario_telas(usuario_id, tela_id) 
                    SELECT user.Codigo_cliente, tela.id FROM cadastro user 
                    INNER JOIN telas_sistema tela on nome_ctrl = :tela
                    WHERE user.USUARIO = :user ON DUPLICATE KEY UPDATE usuario_id=usuario_id';
                } else {
                    $sql = 'DELETE FROM usuario_telas 
                    WHERE usuario_id = (SELECT Codigo_cliente FROM cadastro WHERE USUARIO = :user)
                    AND tela_id = (SELECT id FROM telas_sistema WHERE nome_ctrl = :tela);';
                }

                $cadTela = $this->pdo->prepare($sql);
                $cadTela->execute([
                    ':user' => $this->nome,
                    ':tela' => $nomeDaTela
                ]);
            }

            return true;
            

        } catch (PDOException $e) {
            // echo "Erro ao editar acao: " . $e->getMessage();
            return false;
        }
    }
}
