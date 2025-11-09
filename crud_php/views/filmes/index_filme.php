<?php
include_once __DIR__ . '/../../controllers/FilmeController.php';

$controller = new FilmeController();

// Captura filtros da query string
$data = $controller->index();
$stmt = $data['stmt'];
$num = $data['num'];

// Valida rigorosamente se a URL é uma imagem válida (evita URLs concatenadas e domínios que retornam páginas)
function is_image_url($url) {
    if (empty($url)) return false;
    $url = trim($url);
    if (!filter_var($url, FILTER_VALIDATE_URL)) return false;
    // evita URLs concatenadas (ex.: https://site1...https://site2...)
    if (strpos($url, 'http', 1) !== false) return false;
    $parsed = parse_url($url);
    if (!$parsed || empty($parsed['scheme']) || empty($parsed['host'])) return false;
    $path = strtolower($parsed['path'] ?? '');
    if (!preg_match('/\.(jpg|jpeg|png|gif|webp)$/', $path)) return false;
    // bloqueia hosts que normalmente servem páginas HTML (evita ORB)
    $blocked_hosts = ['tenor.com', 'makeagif.com'];
    foreach ($blocked_hosts as $blocked) {
        if (stripos($parsed['host'], $blocked) !== false) return false;
    }
    return true;
}

include __DIR__ . '/../../views/includes/header.php';
?>

<h2>Filmes</h2>

<a href="index.php?page=filmes&action=create" class="button">Cadastrar Novo Filme</a>

<!-- Área de filtros removida conforme solicitação -->

<?php if($num > 0){ ?>
    <div class="film-grid">
    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ ?>
        <div class="film-card">
            <div class="thumb">
                <?php if (!empty($row['gif_url']) && is_image_url($row['gif_url'])) { ?>
                    <img src="<?php echo htmlspecialchars($row['gif_url']); ?>" alt="Capa do filme" loading="lazy" referrerpolicy="no-referrer" onerror="this.style.display='none'">
                <?php } else { ?>
                    <span style="color:#ccc">Sem imagem</span>
                <?php } ?>
            </div>
            <div class="content">
                <div class="title"><?php echo htmlspecialchars($row['titulo']); ?></div>
                <div class="meta">
                    <?php echo htmlspecialchars($row['genero']); ?> • <?php echo (int)$row['duracao']; ?> min
                </div>
                <div class="meta">Preço: R$ <?php echo number_format((float)$row['preco'], 2, ',', '.'); ?></div>
                <span class="badge <?php echo ($row['status']==='disponivel') ? 'available' : 'rented'; ?>">
                    <?php echo ($row['status']==='disponivel') ? 'Disponível' : 'Alugado'; ?>
                </span>
                <div class="card-actions">
            <a href="index.php?page=filmes&action=edit&id=<?php echo $row['id']; ?>" class="button edit">Editar</a>
            <a href="index.php?page=filmes&action=delete&id=<?php echo $row['id']; ?>" class="button delete">Deletar</a>
                </div>
            </div>
        </div>
    <?php } ?>
    </div>
<?php } else { ?>
    <p>Nenhum filme encontrado.</p>
<?php } ?>

<?php include __DIR__ . '/../../views/includes/footer.php'; ?>