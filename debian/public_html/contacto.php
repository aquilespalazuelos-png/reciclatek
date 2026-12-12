<?php
$pageTitle   = 'Contacto - ReciclaTek';
$currentPage = 'contacto';
include __DIR__ . '/includes/header.php';
?>

<section class="contact-section">
    <h2>Contáctanos</h2>
    <p>¿Tienes alguna pregunta o quieres reciclar con nosotros? Déjanos un mensaje.</p>

    <?php if (isset($_GET['mensaje'])): ?>
        <?php if ($_GET['mensaje'] == 'exito'): ?>
            <p style="color: green; font-weight: bold;">¡Mensaje enviado con éxito! Te contactaremos pronto.</p>
        <?php elseif ($_GET['mensaje'] == 'error'): ?>
            <p style="color: red; font-weight: bold;">Hubo un error al enviar el mensaje. Intenta de nuevo.</p>
        <?php elseif ($_GET['mensaje'] == 'incompleto'): ?>
            <p style="color: orange; font-weight: bold;">Por favor, llena todos los campos.</p>
        <?php endif; ?>
    <?php endif; ?>

    <form action="procesar_mensaje.php" method="POST" class="contact-form">
        <div class="form-group">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>
        <div class="form-group">
            <label for="email">Correo Electrónico:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="mensaje">Mensaje:</label>
            <textarea id="mensaje" name="mensaje" rows="5" required></textarea>
        </div>
        <button type="submit">Enviar Mensaje</button>
    </form>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>