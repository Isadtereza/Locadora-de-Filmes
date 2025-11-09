<?php
class Locacao {
    private $conn;
    private $table_name = "locacoes";

    public $id;
    public $filme_id;
    public $cliente_id;
    public $data_retirada;
    public $data_devolucao;
    public $valor_total;
    public $status; // ativa | finalizada

    public function __construct($db){
        $this->conn = $db;
    }

    function read($status = ''){
        $query = "SELECT l.id, l.filme_id, l.cliente_id, l.data_retirada, l.data_devolucao, l.valor_total, l.status,
                         f.titulo as filme_titulo, f.gif_url as gif_url, c.nome as cliente_nome
                  FROM " . $this->table_name . " l
                  JOIN filmes f ON l.filme_id = f.id
                  JOIN clientes c ON l.cliente_id = c.id";
        if ($status === 'ativa' || $status === 'finalizada') {
            $query .= " WHERE l.status = :status";
        }
        $query .= " ORDER BY l.data_retirada DESC";
        $stmt = $this->conn->prepare($query);
        if ($status === 'ativa' || $status === 'finalizada') {
            $stmt->bindParam(':status', $status);
        }
        $stmt->execute();
        return $stmt;
    }

    function create(){
        // cria locação e marca filme como alugado
        try {
            $this->conn->beginTransaction();

            $query = "INSERT INTO " . $this->table_name . " SET filme_id=:filme_id, cliente_id=:cliente_id, data_retirada=:data_retirada, status='ativa'";
            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(":filme_id", $this->filme_id);
            $stmt->bindParam(":cliente_id", $this->cliente_id);
            $stmt->bindParam(":data_retirada", $this->data_retirada);
            $stmt->execute();

            // Atualiza status do filme
            $stmt2 = $this->conn->prepare("UPDATE filmes SET status='alugado' WHERE id=:filme_id");
            $stmt2->bindParam(":filme_id", $this->filme_id);
            $stmt2->execute();

            $this->conn->commit();
            return true;
        } catch (PDOException $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    function finalize(){
        // finaliza locação, calcula valor e marca filme como disponível
        try {
            $this->conn->beginTransaction();

            // obter preço do filme
            $stmtP = $this->conn->prepare("SELECT preco FROM filmes WHERE id = :filme_id");
            $stmtP->bindParam(':filme_id', $this->filme_id);
            $stmtP->execute();
            $precoRow = $stmtP->fetch(PDO::FETCH_ASSOC);
            $precoDia = $precoRow ? (float)$precoRow['preco'] : 0.0;

            // calcular dias entre retirada e devolução (mínimo 1)
            $dtRet = new DateTime($this->data_retirada);
            $dtDev = new DateTime($this->data_devolucao);
            $diff = $dtRet->diff($dtDev);
            $dias = max(1, (int)$diff->format('%a'));
            $valor = $precoDia * $dias;

            // atualizar locação
            $stmt = $this->conn->prepare("UPDATE " . $this->table_name . " SET data_devolucao=:data_devolucao, valor_total=:valor_total, status='finalizada' WHERE id=:id");
            $stmt->bindParam(':data_devolucao', $this->data_devolucao);
            $stmt->bindParam(':valor_total', $valor);
            $stmt->bindParam(':id', $this->id);
            $stmt->execute();

            // marcar filme como disponível
            $stmt2 = $this->conn->prepare("UPDATE filmes SET status='disponivel' WHERE id=:filme_id");
            $stmt2->bindParam(':filme_id', $this->filme_id);
            $stmt2->execute();

            $this->conn->commit();
            return true;
        } catch (PDOException $e) {
            $this->conn->rollBack();
            return false;
        }
    }
}
?>