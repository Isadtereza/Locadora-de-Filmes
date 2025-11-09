<?php
include_once __DIR__ . '/../../controllers/ClienteController.php';

$controller = new ClienteController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nome' => $_POST['nome'],
        'cpf' => $_POST['cpf'] ?? '',
        'telefone' => $_POST['telefone'] ?? '',
        'email' => $_POST['email'] ?? ''
    ];

    if ($controller->create($data)) {
    header('Location: index.php?page=clientes');
        exit();
    } else {
        echo "<p class='error'>Não foi possível cadastrar o cliente.</p>";
    }
}

include __DIR__ . '/../../views/includes/header.php';
?>

<h2>Cadastrar Cliente</h2>

<form action="index.php?page=clientes&action=create" method="POST">
    <label for="nome">Nome</label>
    <input type="text" id="nome" name="nome" required>

    <label for="cpf">CPF</label>
    <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00">

    <label for="telefone">Telefone</label>
    <input type="text" id="telefone" name="telefone" placeholder="(00) 00000-0000">

    <label for="email">Email</label>
    <input type="text" id="email" name="email">

    <button type="submit" class="button">Salvar</button>
<a href="index.php?page=clientes" class="button">Cancelar</a>
</form>

<?php include __DIR__ . '/../../views/includes/footer.php'; ?>