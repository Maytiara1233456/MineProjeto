<?php

class Usuarios extends CRUD
{
    protected $table = "usuarios";
    private $id;
    private $nome;
    private $email;
    private $senha;
    private $foto; // campo da foto

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getNome() { return $this->nome; }
    public function setNome($nome) { $this->nome = $nome; }

    public function getEmail() { return $this->email; }
    public function setEmail($email) { $this->email = $email; }

    public function getSenha() { return $this->senha; }
    public function setSenha($senha) { $this->senha = $senha; }

    public function getFoto() { return $this->foto; }
    public function setFoto($foto) { $this->foto = $foto; }

    public function add()
    {
        try {
            $sql = "INSERT INTO {$this->table} (nome, email, senha, foto) 
                    VALUES (:nome, :email, :senha, :foto)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':nome', $this->nome);
            $stmt->bindParam(':email', $this->email);
            $stmt->bindParam(':senha', $this->senha);
            $stmt->bindParam(':foto', $this->foto);

            $stmt->execute();
            return true;

        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $msg = $e->getMessage();
                if (strpos($msg, 'emailusuario') !== false) {
                    return "Erro: este e-mail já está cadastrado!";
                } elseif (strpos($msg, 'nomeusuario') !== false) {
                    return "Erro: este usuário já está cadastrado!";
                } else {
                    return "Erro: dado duplicado em campo único!";
                }
            }
            return "Erro inesperado: " . $e->getMessage();
        }
    }

    public function uploadFoto($arquivo)
    {
        $diretorio = "uploads/";

        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0777, true);
        }

        $nomeArquivo = uniqid() . "_" . basename($arquivo['name']);
        $caminho = $diretorio . $nomeArquivo;

        if (move_uploaded_file($arquivo['tmp_name'], $caminho)) {
            $this->setFoto($caminho);
            return true;
        }
        return false;
    }

    public function login()
    {
        $sql = "SELECT * FROM {$this->table} WHERE nome = :nome";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':nome', $this->nome);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $usuario = $stmt->fetch(PDO::FETCH_OBJ);
            if (password_verify($this->senha, $usuario->senha)) {
                $_SESSION['user_id'] = $usuario->id_usuario;
                $_SESSION['user_name'] = $usuario->nome;
                header("Location: dashboard.php");
                exit();
            }
        }
        return "Usuário ou senha incorreta. Por favor, tente novamente.";
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        header("Location:index.php");
        exit();
    }

    public function atualiza_email()
    {
        try {
            $sql = "SELECT * FROM $this->table WHERE nome = :nome";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':nome', $this->nome);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                $usuario = $stmt->fetch(PDO::FETCH_OBJ);
                if (password_verify($this->senha, $usuario->senha)) {
                    $sql = "UPDATE $this->table SET email = :email WHERE nome = :nome";
                    $stmt = $this->db->prepare($sql);
                    $stmt->bindParam(':email', $this->email, PDO::PARAM_STR);
                    $stmt->bindParam(':nome', $this->nome);
                    return $stmt->execute();
                }
                return 'Usuário ou senha incorreta. Por favor, tente novamente.';
            }
        } catch (PDOException $e) {
            return 'Erro no sistema, contate o administrador';
        }
    }

    public function alterarSenha($senhaAtual)
    {
        try {
            $sql = "SELECT * FROM $this->table WHERE nome = :nome";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':nome', $this->nome, PDO::PARAM_STR);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                $usuario = $stmt->fetch(PDO::FETCH_OBJ);
                if ($usuario && password_verify($senhaAtual, $usuario->senha)) {
                    $novaSenhaHash = password_hash($this->senha, PASSWORD_DEFAULT);
                    $sql = "UPDATE $this->table SET senha = :novaSenha WHERE nome = :nome";
                    $stmt = $this->db->prepare($sql);
                    $stmt->bindParam(':novaSenha', $novaSenhaHash, PDO::PARAM_STR);
                    $stmt->bindParam(':nome', $this->nome, PDO::PARAM_STR);
                    return $stmt->execute();
                }
            } else {
                return false;
            }
        } catch (PDOException $e) {
            return false;
        }
    }
}
