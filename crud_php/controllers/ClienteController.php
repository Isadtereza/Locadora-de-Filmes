<?php
include_once '../config/database.php';
include_once '../models/Cliente.php';

class ClienteController {
    private $conn;
    private $cliente;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->cliente = new Cliente($this->conn);
    }

    public function index() {
        $stmt = $this->cliente->read();
        $num = $stmt->rowCount();
        return ['stmt' => $stmt, 'num' => $num];
    }

    public function create($data) {
        $this->cliente->nome = $data['nome'];
        $this->cliente->cpf = $data['cpf'] ?? '';
        $this->cliente->telefone = $data['telefone'] ?? '';
        $this->cliente->email = $data['email'] ?? '';
        return $this->cliente->create();
    }

    public function readOne($id) {
        $this->cliente->id = $id;
        $this->cliente->readOne();
        return $this->cliente;
    }

    public function update($id, $data) {
        $this->cliente->id = $id;
        $this->cliente->nome = $data['nome'];
        $this->cliente->cpf = $data['cpf'] ?? '';
        $this->cliente->telefone = $data['telefone'] ?? '';
        $this->cliente->email = $data['email'] ?? '';
        return $this->cliente->update();
    }

    public function delete($id) {
        $this->cliente->id = $id;
        return $this->cliente->delete();
    }
}
?>