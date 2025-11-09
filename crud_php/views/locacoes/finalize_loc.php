<?php
include_once __DIR__ . '/../../controllers/LocacaoController.php';

$controller = new LocacaoController();
$id = isset($_GET['id']) ? $_GET['id'] : die('ID da locação não fornecido.');
$filme_id = isset($_GET['filme_id']) ? $_GET['filme_id'] : die('ID do filme não fornecido.');
$data_retirada = isset($_GET['retirada']) ? $_GET['retirada'] : die('Data de retirada não fornecida.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data_devolucao = $_POST['data_devolucao'] ?: date('Y-m-d H:i:s');
    if ($controller->finalize($id, $filme_id, $data_devolucao, $data_retirada)) {
    header('Location: index.php?page=locacoes');
        exit();
    } else {
        echo "<p class='error'>Não foi possível finalizar a locação.</p>";
    }
}

include __DIR__ . '/../../views/includes/header.php';
?>

<h2>Finalizar Locação</h2>

<form action="index.php?page=locacoes&action=finalize&id=<?php echo $id; ?>&filme_id=<?php echo $filme_id; ?>&retirada=<?php echo urlencode($data_retirada); ?>" method="POST">
    <label for="data_devolucao">Data de Devolução</label>
    <input type="datetime-local" id="data_devolucao" name="data_devolucao" value="<?php echo date('Y-m-d\TH:i'); ?>">

    <button type="submit" class="button">Finalizar</button>
<a href="index.php?page=locacoes" class="button">Cancelar</a>
</form>

<?php include __DIR__ . '/../../views/includes/footer.php'; ?>