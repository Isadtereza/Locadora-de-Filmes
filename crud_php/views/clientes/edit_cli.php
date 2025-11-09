<?php
include_once __DIR__ . '/../../controllers/ClienteController.php';

$controller = new ClienteController();
$id = isset($_GET['id']) ? $_GET['id'] : die('ID do cliente não fornecido.');
$cliente = $controller->readOne($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nome' => $_POST['nome'],
        'cpf' => $_POST['cpf'] ?? '',
        'telefone' => $_POST['telefone'] ?? '',
        'email' => $_POST['email'] ?? ''
    ];
    if ($controller->update($id, $data)) {
    header('Location: index.php?page=clientes');
        exit();
    } else {
        echo "<p class='error'>Não foi possível atualizar o cliente.</p>";
    }
}

include __DIR__ . '/../../views/includes/header.php';
?>

<h2>Editar Cliente</h2>

<form action="index.php?page=clientes&action=edit&id=<?php echo $id; ?>" method="POST">
    <label for="nome">Nome</label>
    <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($cliente->nome, ENT_QUOTES); ?>" required>

    <label for="cpf">CPF</label>
    <input type="text" id="cpf" name="cpf" value="<?php echo htmlspecialchars($cliente->cpf, ENT_QUOTES); ?>">

    <label for="telefone">Telefone</label>
    <input type="text" id="telefone" name="telefone" value="<?php echo htmlspecialchars($cliente->telefone, ENT_QUOTES); ?>">

    <label for="email">Email</label>
    <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($cliente->email, ENT_QUOTES); ?>">

    <button type="submit" class="button">Salvar</button>
<a href="index.php?page=clientes" class="button">Cancelar</a>
</form>

<?php include __DIR__ . '/../../views/includes/footer.php'; ?>