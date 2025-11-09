<?php
include_once __DIR__ . '/../../controllers/LocacaoController.php';

$controller = new LocacaoController();
$status = $_GET['status'] ?? '';

$data = $controller->index($status);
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

<h2>Locações</h2>

<a href="index.php?page=locacoes&action=create" class="button">Registrar Nova Locação</a>

<form action="index.php" method="GET">
    <input type="hidden" name="page" value="locacoes"/>
    <input type="hidden" name="action" value="index"/>
    <label for="status">Filtrar por status</label>
    <select id="status" name="status">
        <option value="">Todos</option>
        <option value="ativa" <?php echo ($status==='ativa')?'selected':''; ?>>Ativa</option>
        <option value="finalizada" <?php echo ($status==='finalizada')?'selected':''; ?>>Finalizada</option>
    </select>
    <button type="submit" class="button">Filtrar</button>
</form>

<?php
if($num > 0){
    echo "<table class=\"table-modern\">";
        echo "<tr>";
            echo "<th>ID</th>";
            echo "<th>Capa</th>";
            echo "<th>Filme</th>";
            echo "<th>Cliente</th>";
            echo "<th>Retirada</th>";
            echo "<th>Devolução</th>";
            echo "<th>Valor</th>";
            echo "<th>Status</th>";
            echo "<th>Ações</th>";
        echo "</tr>";

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            // coluna da capa do filme
            if (!empty($row['gif_url']) && is_image_url($row['gif_url'])) {
                $img = '<img src="' . htmlspecialchars($row['gif_url']) . '" alt="Capa do Filme" loading="lazy" referrerpolicy="no-referrer" style="width:56px;height:56px;border-radius:8px;object-fit:cover;border:1px solid rgba(255,255,255,0.2);" onerror="this.style.display=\'none\'" />';
            } else {
                $img = '<div style="width:56px;height:56px;border-radius:8px;background:linear-gradient(135deg, rgba(255,255,255,0.08), rgba(255,255,255,0.02));border:1px dashed rgba(255,255,255,0.2);"></div>';
            }
            echo "<td>" . $img . "</td>";
            echo "<td>" . htmlspecialchars($row['filme_titulo']) . "</td>";
            echo "<td>" . htmlspecialchars($row['cliente_nome']) . "</td>";
            echo "<td>" . htmlspecialchars($row['data_retirada']) . "</td>";
            echo "<td>" . htmlspecialchars($row['data_devolucao']) . "</td>";
            echo "<td>" . ($row['valor_total'] ? 'R$ ' . number_format((float)$row['valor_total'], 2, ',', '.') : '-') . "</td>";
            $badge = $row['status']==='ativa' ? '<span style=\"color:#ffc107;font-weight:bold;\">Ativa</span>' : '<span style=\"color:#28a745;font-weight:bold;\">Finalizada</span>';
            echo "<td>" . $badge . "</td>";
            echo "<td>";
                if ($row['status'] === 'ativa') {
                    // botão de finalizar
                    echo "<a href=\"index.php?page=locacoes&action=finalize&id=" . $row['id'] . "&filme_id=" . $row['filme_id'] . "&retirada=" . urlencode($row['data_retirada']) . "\" class=\"button\">Finalizar</a>";
                }
            echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>Nenhuma locação encontrada.</p>";
}
?>

<?php include __DIR__ . '/../../views/includes/footer.php'; ?>