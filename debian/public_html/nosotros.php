<?php
$pageTitle   = 'Nosotros - ReciclaTek';
$currentPage = 'nosotros';
include __DIR__ . '/includes/header.php';
?>

<section class="info-section">
    <div class="info-text">
        <h2>Reciclaje de Tecnología</h2>
        <p>En ReciclaTek nos dedicamos a la recuperación y transformación de desechos tecnológicos electrónicos. Creemos que la innovación debe ir de la mano con la responsabilidad ambiental, por lo que procesamos equipos electrónicos para darles una segunda vida a los materiales y al mismo tiempo alargar la vida de nuestro medio ambiente.</p>
        <p>Estamos comprometidos con el avance de la tecnología, pero estamos más comprometidos con la sostenibilidad.</p>
    </div>
    <div class="info-image" style="background: none; padding: 0; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.15);">
        <img src="img/medio_ambiente.jpg" alt="Reciclaje Tecnológico" style="width: 100%; height: 100%; object-fit: cover;">
    </div>
</section>

<section class="map-section" style="padding: 60px 50px; max-width: 1100px; margin: 0 auto;">
    <h2 style="color: #2e7d32; text-align: center; margin-bottom: 20px;">📍 Nuestra Ubicación</h2>
    <div style="width: 100%; height: 400px; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.15);">
        <iframe
            src="https://www.google.com/maps?q=Ruperto+L.+Paliza+1195+Sur,+Colonia+Guadalupe,+Culiac%C3%A1n,+Sinaloa&output=embed"
            width="100%" height="400" style="border: 0;" allowfullscreen loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>