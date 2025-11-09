<?php
include_once __DIR__ . '/../../controllers/FilmeController.php';

$controller = new FilmeController();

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

    if ($controller->create($data)) {
    header('Location: index.php?page=filmes');
        exit();
    } else {
        echo "<p class='error'>Não foi possível cadastrar o filme.</p>";
    }
}

include __DIR__ . '/../../views/includes/header.php';
?>

<h2>Cadastrar Filme</h2>

<form action="index.php?page=filmes&action=create" method="POST">
    <label for="titulo">Título</label>
    <input type="text" id="titulo" name="titulo" required>

    <label for="genero">Gênero</label>
    <input type="text" id="genero" name="genero">

    <label for="sinopse">Sinopse</label>
    <textarea id="sinopse" name="sinopse"></textarea>

    <label for="gif_url">Imagem do Filme (URL)</label>
    <input type="text" id="gif_url" name="gif_url" placeholder="https://exemplo.com/arquivo.jpg, .png ou .gif">

    <label for="duracao">Duração (minutos)</label>
    <input type="number" id="duracao" name="duracao" min="0">

    <label for="preco">Preço por dia</label>
    <input type="number" id="preco" name="preco" step="0.01" min="0" required>

    <label for="status">Status</label>
    <select id="status" name="status">
        <option value="disponivel">Disponível</option>
        <option value="alugado">Alugado</option>
    </select>

    <button type="submit" class="button">Salvar</button>
<a href="index.php?page=filmes" class="button">Cancelar</a>
    
</form>

<?php include __DIR__ . '/../../views/includes/footer.php'; ?>