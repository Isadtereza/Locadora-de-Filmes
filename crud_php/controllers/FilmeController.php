<?php
include_once '../config/database.php';
include_once '../models/Filme.php';

class FilmeController {
    private $conn;
    private $filme;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->filme = new Filme($this->conn);
    }

    public function index($filters = []) {
        $stmt = $this->filme->read($filters);
        $num = $stmt->rowCount();
        return ['stmt' => $stmt, 'num' => $num];
    }

    public function create($data) {
        $this->filme->titulo = $data['titulo'];
        $this->filme->sinopse = $data['sinopse'] ?? '';
        $this->filme->genero = $data['genero'] ?? '';
        $this->filme->gif_url = $data['gif_url'] ?? '';
        $this->filme->preco = $data['preco'];
        $this->filme->duracao = $data['duracao'] ?? null;
        $this->filme->status = $data['status'] ?? 'disponivel';
        return $this->filme->create();
    }

    public function readOne($id) {
        $this->filme->id = $id;
        $this->filme->readOne();
        return $this->filme;
    }

    public function update($id, $data) {
        $this->filme->id = $id;
        $this->filme->titulo = $data['titulo'];
        $this->filme->sinopse = $data['sinopse'] ?? '';
        $this->filme->genero = $data['genero'] ?? '';
        $this->filme->gif_url = $data['gif_url'] ?? '';
        $this->filme->preco = $data['preco'];
        $this->filme->duracao = $data['duracao'] ?? null;
        $this->filme->status = $data['status'] ?? 'disponivel';
        return $this->filme->update();
    }

    public function delete($id) {
        $this->filme->id = $id;
        return $this->filme->delete();
    }
}
?>