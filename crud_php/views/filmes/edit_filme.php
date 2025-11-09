<?php
include_once __DIR__ . '/../../controllers/FilmeController.php';

$controller = new FilmeController();

$id = isset($_GET['id']) ? $_GET['id'] : die('ID do filme não fornecido.');

$filme = $controller->readOne($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'titulo' => $_POST['titulo'],
        'sinopse' => $_POST['sinopse'] ?? '',
        'genero' => $_POST['genero'] ?? '',
        'gif_url' => $_POST['gif_url'] ?? '',
        'preco' => $_POST['preco'],
        'duracao' => $_POST['duracao'] ?? null,
        'status' => $_POST['status'] ?? 'disponivel'
    ];

    if ($controller->update($id, $data)) {
    header('Location: index.php?page=filmes');
        exit();
    } else {
        echo "<p class='error'>Não foi possível atualizar o filme.</p>";
    }
}

include __DIR__ . '/../../views/includes/header.php';
?>

<h2>Editar Filme</h2>

<form action="index.php?page=filmes&action=edit&id=<?php echo $id; ?>" method="POST">
    <label for="titulo">Título</label>
    <input type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($filme->titulo, ENT_QUOTES); ?>" required>

    <label for="genero">Gênero</label>
    <input type="text" id="genero" name="genero" value="<?php echo htmlspecialchars($filme->genero, ENT_QUOTES); ?>">

    <label for="sinopse">Sinopse</label>
    <textarea id="sinopse" name="sinopse"><?php echo htmlspecialchars($filme->sinopse, ENT_QUOTES); ?></textarea>

    <label for="gif_url">Imagem do Filme (URL)</label>
    <input type="text" id="gif_url" name="gif_url" value="<?php echo htmlspecialchars($filme->gif_url, ENT_QUOTES); ?>">

    <label for="duracao">Duração (minutos)</label>
    <input type="number" id="duracao" name="duracao" min="0" value="<?php echo htmlspecialchars($filme->duracao, ENT_QUOTES); ?>">

    <label for="preco">Preço por dia</label>
    <input type="number" id="preco" name="preco" step="0.01" min="0" value="<?php echo htmlspecialchars($filme->preco, ENT_QUOTES); ?>" required>

    <label for="status">Status</label>
    <select id="status" name="status">
        <?php $statusAtual = $filme->status; ?>
        <option value="disponivel" <?php echo ($statusAtual==='disponivel')?'selected':''; ?>>Disponível</option>
        <option value="alugado" <?php echo ($statusAtual==='alugado')?'selected':''; ?>>Alugado</option>
    </select>

    <button type="submit" class="button">Salvar</button>
<a href="index.php?page=filmes" class="button">Cancelar</a>
</form>

<?php include __DIR__ . '/../../views/includes/footer.php'; ?>