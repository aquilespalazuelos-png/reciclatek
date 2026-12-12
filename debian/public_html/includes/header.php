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
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

    <header>
        <!-- Envolvemos el logo en un enlace para que al darle clic vuelva al inicio -->
        <a href="index.php" class="logo" style="text-decoration: none;">
            <img src="img/logo.png" alt="ReciclaTek Logo" style="height: 120px; width: auto; object-fit: contain;">
        </a>
        
        <nav>
            <ul>
                <li><a href="index.php"    class="<?= $currentPage === 'inicio'   ? 'active' : '' ?>">Inicio</a></li>
                <li><a href="nosotros.php" class="<?= $currentPage === 'nosotros' ? 'active' : '' ?>">Nosotros</a></li>
                <li><a href="contacto.php" class="<?= $currentPage === 'contacto' ? 'active' : '' ?>">Contacto</a></li>
            </ul>
        </nav>
    </header>