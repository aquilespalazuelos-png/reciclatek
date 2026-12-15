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

<!-- SECCIÓN HERO -->
<section class="hero" style="background-image: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), url('img/medio_ambiente.jpg'); background-size: cover; background-position: center;">
    <img src="img/logo.png" alt="ReciclaTek" style="max-width: 260px; width: 100%; height: auto; margin-bottom: 20px;">
    <h1>Vende tu chatarra electrónica</h1>
    <p>Reciclamos tarjetas, metales, plásticos y residuos electrónicos. Te pagamos bien y cuidamos el medio ambiente.</p>
    <div class="hero-btns">
        <a href="precios.php" class="btn btn-accent">Ver precios</a>
        <a href="cotizador.php" class="btn btn-outline" style="color:#fff; border-color:#fff;">Cotizar ahora</a>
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