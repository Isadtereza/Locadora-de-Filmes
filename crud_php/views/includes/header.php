<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Locadora - Painel de Gestão</title>
<?php 
  $currentPage = $_GET['page'] ?? 'filmes';
  $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
  // Versão do CSS para forçar atualização em navegadores (cache busting)
  $cssFilePath = __DIR__ . '/../../public/css/style.css';
  $cssVersion = @filemtime($cssFilePath) ?: time();
?>
<link rel="stylesheet" href="<?php echo $base; ?>/css/style.css?v=<?php echo $cssVersion; ?>">
</head>
<body>
    <div class="container">
        <h1>Locadora de Filmes - Painel</h1>
        <nav>
        <a href="<?php echo $base; ?>/index.php?page=filmes" class="<?php echo $currentPage === 'filmes' ? 'active' : ''; ?>">Filmes</a>
        <a href="<?php echo $base; ?>/index.php?page=clientes" class="<?php echo $currentPage === 'clientes' ? 'active' : ''; ?>">Clientes</a>
        <a href="<?php echo $base; ?>/index.php?page=locacoes" class="<?php echo $currentPage === 'locacoes' ? 'active' : ''; ?>">Locações</a>
        </nav>
        <hr>
