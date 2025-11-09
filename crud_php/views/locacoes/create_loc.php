<?php
include_once __DIR__ . '/../../controllers/LocacaoController.php';

$controller = new LocacaoController();
$filmes_stmt = $controller->getFilmesDisponiveis();
$clientes_stmt = $controller->getClientes();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $filme_id = $_POST['filme_id'];
    $cliente_id = $_POST['cliente_id'];
    $data_retirada = $_POST['data_retirada'] ?: date('Y-m-d H:i:s');

    if ($controller->create($filme_id, $cliente_id, $data_retirada)) {
    header('Location: index.php?page=locacoes');
        exit();
    } else {
        echo "<p class='error'>Não foi possível registrar a locação.</p>";
    }
}

include __DIR__ . '/../../views/includes/header.php';
?>

<h2>Registrar Locação</h2>

<form action="index.php?page=locacoes&action=create" method="POST">
    <label for="filme_id">Filme</label>
    <select id="filme_id" name="filme_id" required>
        <?php
        while ($f = $filmes_stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<option value='" . $f['id'] . "'>" . htmlspecialchars($f['titulo']) . "</option>";
        }
        ?>
    </select>

    <label for="cliente_id">Cliente</label>
    <select id="cliente_id" name="cliente_id" required>
        <?php
        while ($c = $clientes_stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<option value='" . $c['id'] . "'>" . htmlspecialchars($c['nome']) . "</option>";
        }
        ?>
    </select>

    <label for="data_retirada">Data de Retirada</label>
    <input type="datetime-local" id="data_retirada" name="data_retirada" value="<?php echo date('Y-m-d\TH:i'); ?>">

    <button type="submit" class="button">Salvar</button>
<a href="index.php?page=locacoes" class="button">Cancelar</a>
</form>

<?php include __DIR__ . '/../../views/includes/footer.php'; ?>