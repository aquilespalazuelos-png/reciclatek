<?php
require 'conexion.php';

try {
    $ip        = $_SERVER['REMOTE_ADDR']    ?? 'Desconocida';
    $host      = gethostbyaddr($ip) ?: 'Desconocido';
    $metodo    = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $url       = $_SERVER['REQUEST_URI']    ?? '/';
    $navegador = $_SERVER['HTTP_USER_AGENT'] ?? 'Desconocido';

    $stmt = $pdo->prepare("INSERT INTO log_actividad (ip, host, metodo, url, navegador) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$ip, $host, $metodo, $url, $navegador]);
} catch (Exception $e) {
    // Silencioso si falla el log
}

$pageTitle   = 'ReciclaTek - Reciclaje Tecnológico';
$currentPage = 'inicio';
include __DIR__ . '/includes/header.php';
?>

<!-- SECCIÓN DEL PAISAJE CON EL LOGO -->
<section class="hero" style="background-image: url('img/medio_ambiente.jpg'); background-size: cover; background-position: center; position: relative; color: white; padding: 120px 20px; display: flex; align-items: center; justify-content: center;">
    <!-- Capa oscura para que el logo resalte -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5);"></div>
    
    <!-- Contenedor del Logo -->
    <div style="position: relative; z-index: 1; text-align: center;">
        <!-- Aquí va la imagen de tu logo. Asegúrate de que el archivo exista en la carpeta img/ -->
        <img src="img/logo.png" alt="ReciclaTek" style="max-width: 400px; width: 100%; height: auto;">
    </div>
</section>

<section class="services" id="materiales">
    <h2>Materiales que Reciclamos</h2>
    <div class="grid">

        <a href="electronica.php" class="card" style="padding: 0; overflow: hidden; border-top: none;">
            <img src="img/placa_base.jpg" alt="Electrónica" style="width: 100%; height: 200px; object-fit: cover;">
            <div style="padding: 20px;">
                <h3>Electrónica</h3>
                <p>Placas, Cables, Componentes</p>
            </div>
        </a>

        <a href="metales.php" class="card" style="padding: 0; overflow: hidden; border-top: none;">
            <img src="img/bronce.jpg" alt="Metales" style="width: 100%; height: 200px; object-fit: cover;">
            <div style="padding: 20px;">
                <h3>Metales</h3>
                <p>Aluminio, Cobre, Bronce</p>
            </div>
        </a>

        <a href="plasticos.php" class="card" style="padding: 0; overflow: hidden; border-top: none;">
            <img src="img/pet.jpg" alt="Plásticos" style="width: 100%; height: 200px; object-fit: cover;">
            <div style="padding: 20px;">
                <h3>Plásticos</h3>
                <p>PET, HDPE, PVC</p>
            </div>
        </a>

        <a href="residuos.php" class="card" style="padding: 0; overflow: hidden; border-top: none;">
            <img src="img/baterias.jpg" alt="Manejo de Residuos" style="width: 100%; height: 200px; object-fit: cover;">
            <div style="padding: 20px;">
                <h3>Manejo de Residuos</h3>
                <p>Baterías, Celdas, Pantallas</p>
            </div>
        </a>

    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>