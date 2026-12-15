<?php
if (!isset($pageTitle))   $pageTitle = 'ReciclaTek - Reciclaje Tecnológico';
if (!isset($currentPage)) $currentPage = '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="css/styles.css?v=<?= @filemtime(__DIR__ . '/../css/styles.css') ?: 1 ?>">
</head>
<body>

    <header>
        <a href="index.php" class="logo">
            <img src="img/logo.png" alt="ReciclaTek Logo">
        </a>

        <nav>
            <ul>
                <li><a href="index.php"    class="<?= $currentPage === 'inicio'    ? 'active' : '' ?>">Inicio</a></li>
                <li><a href="precios.php"  class="<?= $currentPage === 'precios'   ? 'active' : '' ?>">Precios</a></li>
                <li><a href="cotizador.php" class="<?= $currentPage === 'cotizador' ? 'active' : '' ?>">Cotizador</a></li>
                <li><a href="nosotros.php" class="<?= $currentPage === 'nosotros'  ? 'active' : '' ?>">Nosotros</a></li>
                <li><a href="faq.php"      class="<?= $currentPage === 'faq'       ? 'active' : '' ?>">FAQ</a></li>
                <li><a href="contacto.php" class="<?= $currentPage === 'contacto'  ? 'active' : '' ?>">Contacto</a></li>
                <li><a href="admin.php?logout=1" target="_blank" class="nav-admin">👑 Panel Admin</a></li>
            </ul>
        </nav>

        <div class="header-actions">
            <a href="cotizador.php" class="btn btn-accent">Cotiza gratis</a>
        </div>
    </header>
