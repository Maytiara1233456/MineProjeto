<?php

class Usuarios extends CRUD
{
    protected $table = "usuarios";
    private $id;
    private $nome;
    private $email;
    private $senha;
    private $foto;

    // Getters e Setters
    public function getId() {
         return $this->id; 
        }
    public function setId($id) { 
        $this->id = $id;
     }

    public function getNome() {
         return $this->nome;
         }
    public function setNome($nome) { 
        $this->nome = $nome; 
    }

    public function getEmail() { 
        return $this->email;
    
    }
    public function setEmail($email) { 
        $this->email = $email;
     }

    public function getSenha() { 
        return $this->senha;
     }
    public function setSenha($senha) {
         $this->senha = $senha;
         }

    public function getFoto() { 
        return $this->foto;
     }
    public function setFoto($foto) {
         $this->foto = $foto;
         }

  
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

    
    public function update(string $campo, int $id)
    {
        try {
            $camposPermitidos = ['nome', 'email', 'senha', 'foto'];
            if (!in_array($campo, $camposPermitidos)) {
                return "Campo inválido para atualização.";
            }

            $sql = "UPDATE {$this->table} SET $campo = :valor WHERE id_usuario = :id";
            $stmt = $this->db->prepare($sql);
            $valor = $this->$campo;

            if ($campo === 'senha') {
                $valor = password_hash($valor, PASSWORD_DEFAULT);
            }

            $stmt->bindParam(':valor', $valor);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (PDOException $e) {
            return "Erro ao atualizar: " . $e->getMessage();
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



  
    public function listarTodos()
    {
        try {
            $sql = "SELECT * FROM {$this->table}";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return []; 
        }
    }
}
