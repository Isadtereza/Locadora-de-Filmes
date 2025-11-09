<?php
// Bootstrap: garantir que o schema exista
include_once __DIR__ . '/../config/database.php';
include_once __DIR__ . '/../config/schema.php';

$database = new Database();
$conn = $database->getConnection();
ensureSchema($conn);

$page = isset($_GET["page"]) ? $_GET["page"] : "filmes";
$action = isset($_GET["action"]) ? $_GET["action"] : "index";
$id = isset($_GET["id"]) ? $_GET["id"] : null;

switch ($page) {
    case "filmes":
        switch ($action) {
            case "index":
                include __DIR__ . '/../views/filmes/index_filme.php';
                break;
            case "create":
                include __DIR__ . '/../views/filmes/create_filme.php';
                break;
            case "edit":
                include __DIR__ . '/../views/filmes/edit_filme.php';
                break;
            case "delete":
                include_once __DIR__ . '/../controllers/FilmeController.php';
                $controller = new FilmeController();
                if ($controller->delete($id)) {
        header("Location: index.php?page=filmes");
                    exit();
                } else {
                    echo "<p class=\'error\'>Não foi possível deletar o filme.</p>";
                }
                break;
            default:
                include __DIR__ . '/../views/filmes/index_filme.php';
                break;
        }
        break;
    case "clientes":
        switch ($action) {
            case "index":
                include __DIR__ . '/../views/clientes/index_cli.php';
                break;
            case "create":
                include __DIR__ . '/../views/clientes/create_cli.php';
                break;
            case "edit":
                include __DIR__ . '/../views/clientes/edit_cli.php';
                break;
            case "delete":
                include_once __DIR__ . '/../controllers/ClienteController.php';
                $controller = new ClienteController();
                if ($controller->delete($id)) {
        header("Location: index.php?page=clientes");
                    exit();
                } else {
                    echo "<p class=\'error\'>Não foi possível deletar o cliente.</p>";
                }
                break;
            default:
                include __DIR__ . '/../views/clientes/index_cli.php';
                break;
        }
        break;
    case "locacoes":
        switch ($action) {
            case "index":
                include __DIR__ . '/../views/locacoes/index_loc.php';
                break;
            case "create":
                include __DIR__ . '/../views/locacoes/create_loc.php';
                break;
            case "finalize":
                include __DIR__ . '/../views/locacoes/finalize_loc.php';
                break;
            default:
                include __DIR__ . '/../views/locacoes/index_loc.php';
                break;
        }
        break;
    default:
        include __DIR__ . '/../views/filmes/index_filme.php';
        break;
}

?>
