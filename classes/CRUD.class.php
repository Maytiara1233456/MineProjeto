<?php

abstract class CRUD{
    protected $table;

    protected $db;

    public function __construct(){
        $this->db = Database::getInstance() ->getConnection() ;
}

abstract public function add();
abstract public function update(String $campo, int $id); 

public function all() {
    $sql = "SELECT * FROM $this->table";
    $stmt = $this->db -> prepare($sql);
    $stmt -> execute();
    return $stmt->fetchALL(PDO::FETCH_OBJ);
}

public function search(string $campo, int $id) {
    $sql = "SELECT * FROM $this->table WHERE $campo = :id";
    $stmt = $this->db -> prepare($sql);
    $stmt -> bindParam(":id", $id, PDO::PARAM_INT);
    $stmt -> execute();
    return $stmt->rowCount() >0? $stmt->fetch(PDO::FETCH_OBJ) : null;
}

//método para excluir um regustro pelo ID
public function delete(string $campo, int $id){   
    $sql = "DELETE FROM $this->table WHERE $campo=:id";
    $stmt = $this->db -> prepare($sql);
    $stmt -> bindParam(":id", $id, PDO::PARAM_INT);
    try{
        return $stmt -> execute();

} catch(PDOException $e) {
    error_log("Erro ao excluir o registro".$e->getMessage());
    return false;
   }
 }

  public function sp_exibir(string $procedure) {
    $sql = "call {$procedure}";
    $stmt = $this->db->prepare($sql);
    $stmt->execute();
    return $stmt->fetchall(PDO::FETCH_OBJ);

  }

  public function iniciarTransacao(){
    $this->db->beginTransaction();
  }
  public function confirmarTransacao(){
    $this->db ->commit();
  }

  public function cancelarTransacao() {
    $this->db->rollBack();

}
}