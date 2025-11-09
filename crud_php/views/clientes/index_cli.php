<?php
include_once __DIR__ . '/../../controllers/ClienteController.php';

$controller = new ClienteController();
$data = $controller->index();
$stmt = $data['stmt'];
$num = $data['num'];

include __DIR__ . '/../../views/includes/header.php';
?>

<h2>Clientes</h2>

<a href="index.php?page=clientes&action=create" class="button">Cadastrar Cliente</a>

<?php
if($num > 0){
    echo "<table>";
        echo "<tr>";
            echo "<th>ID</th>";
            echo "<th>Nome</th>";
            echo "<th>CPF</th>";
            echo "<th>Telefone</th>";
            echo "<th>Email</th>";
            echo "<th>Ações</th>";
        echo "</tr>";

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['nome']) . "</td>";
            echo "<td>" . htmlspecialchars($row['cpf']) . "</td>";
            echo "<td>" . htmlspecialchars($row['telefone']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td>";
echo "<a href=\"index.php?page=clientes&action=edit&id=" . $row['id'] . "\" class=\"button edit\">Editar</a>";
echo " <a href=\"index.php?page=clientes&action=delete&id=" . $row['id'] . "\" class=\"button delete\">Deletar</a>";
            echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>Nenhum cliente cadastrado.</p>";
}
?>

<?php include __DIR__ . '/../../views/includes/footer.php'; ?>