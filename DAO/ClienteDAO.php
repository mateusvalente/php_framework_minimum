<?php 

namespace App\DAO;
use App\Core\Database;
use App\Models\Cliente;
use PDO;

class ClienteDAO {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function create(Cliente $cliente) {

        
        $sql = "INSERT INTO clientes (nome, email, telefone, status) VALUES (:nome, :email, :telefone, :status)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':nome' => $cliente->nome,
            ':email' => $cliente->email,
            ':telefone' => $cliente->telefone,
            ':status' => $cliente->status
        ]);
        return $this->conn->lastInsertId();
    }

    public function read($id) {
        $sql = "SELECT * FROM clientes WHERE cliente = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update(Cliente $cliente) {
        $sql = "UPDATE clientes SET nome = :nome, email = :email, telefone = :telefone, status = :status WHERE cliente = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id' => $cliente->id,
            ':nome' => $cliente->nome,
            ':email' => $cliente->email,
            ':telefone' => $cliente->telefone,
            ':status' => $cliente->status
        ]);
    }

    public function delete($id) {
        $sql = "DELETE FROM clientes WHERE cliente = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function listAll() {
        $sql = "SELECT * FROM clientes";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}

   
?>