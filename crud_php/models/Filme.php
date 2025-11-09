<?php
class Filme {
    private $conn;
    private $table_name = "filmes";

    public $id;
    public $titulo;
    public $sinopse;
    public $genero;
    public $gif_url;
    public $preco;
    public $duracao;
    public $status; // disponivel | alugado

    public function __construct($db){
        $this->conn = $db;
    }

    // Ler filmes com filtros
    function read($filters = []){
        $query = "SELECT id, titulo, sinopse, genero, gif_url, preco, duracao, status FROM " . $this->table_name . " WHERE 1=1";
        $params = [];

        // filtro por título removido conforme solicitação
        if (!empty($filters['genero'])) {
            $query .= " AND genero = :genero";
            $params[':genero'] = $filters['genero'];
        }
        if (!empty($filters['status'])) {
            $query .= " AND status = :status";
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['preco_min'])) {
            $query .= " AND preco >= :preco_min";
            $params[':preco_min'] = $filters['preco_min'];
        }
        if (!empty($filters['preco_max'])) {
            $query .= " AND preco <= :preco_max";
            $params[':preco_max'] = $filters['preco_max'];
        }

        $query .= " ORDER BY titulo ASC";

        $stmt = $this->conn->prepare($query);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->execute();
        return $stmt;
    }

    function create(){
        $query = "INSERT INTO " . $this->table_name . " SET titulo=:titulo, sinopse=:sinopse, genero=:genero, gif_url=:gif_url, preco=:preco, duracao=:duracao, status=:status";
        $stmt = $this->conn->prepare($query);

        $this->titulo=htmlspecialchars(strip_tags($this->titulo));
        $this->sinopse=htmlspecialchars(strip_tags($this->sinopse));
        $this->genero=htmlspecialchars(strip_tags($this->genero));
        $this->gif_url=htmlspecialchars(strip_tags($this->gif_url));
        $this->preco=htmlspecialchars(strip_tags($this->preco));
        $this->duracao=htmlspecialchars(strip_tags($this->duracao));
        $this->status=htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(":titulo", $this->titulo);
        $stmt->bindParam(":sinopse", $this->sinopse);
        $stmt->bindParam(":genero", $this->genero);
        $stmt->bindParam(":gif_url", $this->gif_url);
        $stmt->bindParam(":preco", $this->preco);
        $stmt->bindParam(":duracao", $this->duracao);
        $stmt->bindParam(":status", $this->status);

        if($stmt->execute()){
            return true;
        }
        return false;
    }

    function readOne(){
        $query = "SELECT id, titulo, sinopse, genero, gif_url, preco, duracao, status FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->titulo = $row['titulo'];
            $this->sinopse = $row['sinopse'];
            $this->genero = $row['genero'];
            $this->gif_url = $row['gif_url'];
            $this->preco = $row['preco'];
            $this->duracao = $row['duracao'];
            $this->status = $row['status'];
        }
    }

    function update(){
        $query = "UPDATE " . $this->table_name . " SET titulo=:titulo, sinopse=:sinopse, genero=:genero, gif_url=:gif_url, preco=:preco, duracao=:duracao, status=:status WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        $this->titulo=htmlspecialchars(strip_tags($this->titulo));
        $this->sinopse=htmlspecialchars(strip_tags($this->sinopse));
        $this->genero=htmlspecialchars(strip_tags($this->genero));
        $this->gif_url=htmlspecialchars(strip_tags($this->gif_url));
        $this->preco=htmlspecialchars(strip_tags($this->preco));
        $this->duracao=htmlspecialchars(strip_tags($this->duracao));
        $this->status=htmlspecialchars(strip_tags($this->status));
        $this->id=htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":titulo", $this->titulo);
        $stmt->bindParam(":sinopse", $this->sinopse);
        $stmt->bindParam(":genero", $this->genero);
        $stmt->bindParam(":gif_url", $this->gif_url);
        $stmt->bindParam(":preco", $this->preco);
        $stmt->bindParam(":duracao", $this->duracao);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()){
            return true;
        }
        return false;
    }

    function delete(){
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $this->id=htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);
        if($stmt->execute()){
            return true;
        }
        return false;
    }

    // Retorna somente filmes disponíveis (para aluguel)
    function readDisponiveis(){
        $query = "SELECT id, titulo FROM " . $this->table_name . " WHERE status = 'disponivel' ORDER BY titulo";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>