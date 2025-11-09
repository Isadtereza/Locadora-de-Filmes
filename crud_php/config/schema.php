<?php
// Cria tabelas necessárias para a locadora se não existirem
function ensureSchema($conn) {
    $queries = [
        // Tabela de filmes
        "CREATE TABLE IF NOT EXISTS filmes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            titulo VARCHAR(255) NOT NULL,
            sinopse TEXT,
            genero VARCHAR(100),
            gif_url VARCHAR(500),
            preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            duracao INT, -- duração em minutos
            status ENUM('disponivel','alugado') NOT NULL DEFAULT 'disponivel',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8",

        // Tabela de clientes
        "CREATE TABLE IF NOT EXISTS clientes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(255) NOT NULL,
            cpf VARCHAR(20),
            telefone VARCHAR(30),
            email VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8",

        // Tabela de locações
        "CREATE TABLE IF NOT EXISTS locacoes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            filme_id INT NOT NULL,
            cliente_id INT NOT NULL,
            data_retirada DATETIME NOT NULL,
            data_devolucao DATETIME NULL,
            valor_total DECIMAL(10,2) NULL,
            status ENUM('ativa','finalizada') NOT NULL DEFAULT 'ativa',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_locacoes_filme FOREIGN KEY (filme_id) REFERENCES filmes(id) ON DELETE CASCADE,
            CONSTRAINT fk_locacoes_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8",

        // Tabela de reviews
        "CREATE TABLE IF NOT EXISTS reviews (
            id INT AUTO_INCREMENT PRIMARY KEY,
            filme_id INT NOT NULL,
            cliente_id INT NOT NULL,
            nota INT NOT NULL,
            comentario TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_reviews_filme FOREIGN KEY (filme_id) REFERENCES filmes(id) ON DELETE CASCADE,
            CONSTRAINT fk_reviews_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8"
    ];

    foreach ($queries as $query) {
        try {
            $stmt = $conn->prepare($query);
            $stmt->execute();
        } catch (PDOException $e) {
            // Em produção, logar o erro; aqui mostramos para facilitar debug
            echo "<p class='error'>Erro ao criar tabela: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
}

?>