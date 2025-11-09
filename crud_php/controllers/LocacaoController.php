<?php
include_once '../config/database.php';
include_once '../models/Locacao.php';
include_once '../models/Filme.php';
include_once '../models/Cliente.php';

class LocacaoController {
    private $conn;
    private $locacao;
    private $filme;
    private $cliente;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->locacao = new Locacao($this->conn);
        $this->filme = new Filme($this->conn);
        $this->cliente = new Cliente($this->conn);
    }

    public function index($status = '') {
        $stmt = $this->locacao->read($status);
        $num = $stmt->rowCount();
        return ['stmt' => $stmt, 'num' => $num];
    }

    public function getFilmesDisponiveis() {
        return $this->filme->readDisponiveis();
    }

    public function getClientes() {
        return $this->cliente->read();
    }

    public function create($filme_id, $cliente_id, $data_retirada) {
        $this->locacao->filme_id = $filme_id;
        $this->locacao->cliente_id = $cliente_id;
        $this->locacao->data_retirada = $data_retirada;
        return $this->locacao->create();
    }

    public function finalize($id, $filme_id, $data_devolucao, $data_retirada) {
        $this->locacao->id = $id;
        $this->locacao->filme_id = $filme_id;
        $this->locacao->data_devolucao = $data_devolucao;
        $this->locacao->data_retirada = $data_retirada;
        return $this->locacao->finalize();
    }
}
?>