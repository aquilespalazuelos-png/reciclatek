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

$pageTitle   = 'ReciclaTek - Reciclaje Electrónico';
$currentPage = 'inicio';
include __DIR__ . '/includes/header.php';
?>

<!-- ============ HERO ============ -->
<section class="home-hero">
    <div class="home-hero-inner">
        <div class="home-hero-text">
            <span class="kicker">Reciclaje electrónico</span>
            <h1>Te pagamos por tus electrónicos viejos</h1>
            <p>Funcione o ya no sirva: sabes cuánto vale en minutos, gratis. Te depositamos en 1–2 días hábiles.</p>
            <div class="hero-btns">
                <a href="cotizador.php" class="btn btn-accent">Crea tu orden →</a>
                <a href="precios.php" class="btn btn-outline" style="color:#fff; border-color:#fff;">Ver lista de precios</a>
            </div>
            <ul class="hero-points">
                <li>✔ Pago en 1–2 días hábiles</li>
                <li>✔ Precios públicos, sin regateo</li>
                <li>✔ Clasificación sin costo</li>
            </ul>
        </div>
        <div class="home-hero-img">
            <div class="hero-carousel" id="heroCarousel">
                <img class="hero-slide active" src="img/emex-full/ic-ceramico-tapa-patas-oro.avif" alt="Procesador dorado" data-full="img/emex-full/ic-ceramico-tapa-patas-oro.avif" data-title="Procesador dorado">
                <img class="hero-slide" src="img/emex-full/dedos-de-oro-limpios.avif" alt="Dedos de oro limpios" data-full="img/emex-full/dedos-de-oro-limpios.avif" data-title="Dedos de oro limpios">
                <img class="hero-slide" src="img/emex-full/ram-con-dedos-de-oro.webp" alt="RAM con dedos de oro" data-full="img/emex-full/ram-con-dedos-de-oro.webp" data-title="RAM con dedos de oro">
                <img class="hero-slide" src="img/emex-full/tipo-celular.jpg" alt="Celular antiguo con teclado" data-full="img/emex-full/tipo-celular.jpg" data-title="Celular antiguo con teclado">
                <img class="hero-slide" src="img/emex-full/tipo-pines.jpg" alt="Pines chapados en oro" data-full="img/emex-full/tipo-pines.jpg" data-title="Pines chapados en oro">
                <img class="hero-slide" src="img/emex-full/intel-core-i9-14xxx.jpg" alt="Intel Core i9-14xxx" data-full="img/emex-full/intel-core-i9-14xxx.jpg" data-title="Intel Core i9-14xxx">
                <img class="hero-slide" src="img/emex-full/amd-epyc-7xx3-servidor.jpg" alt="AMD EPYC 7xx3 servidor" data-full="img/emex-full/amd-epyc-7xx3-servidor.jpg" data-title="AMD EPYC 7xx3 servidor">
                <img class="hero-slide" src="img/emex-full/ram-128-gb-ddr4-ddr5.avif" alt="RAM 128 GB DDR4/DDR5" data-full="img/emex-full/ram-128-gb-ddr4-ddr5.avif" data-title="RAM 128 GB DDR4/DDR5">
                <div class="hero-dots" id="heroDots"></div>
            </div>
        </div>
    </div>
</section>

<!-- ============ ¿CUÁL TE TOCA? ============ -->
<section class="home-cats">
    <h3 class="home-eyebrow">¿Cuál te toca?</h3>
    <div class="cat-grid">
        <a href="precios.php" class="cat-item">
            <img src="img/home/icon-cpu.svg" alt="Procesadores">
            <span>Procesadores</span>
        </a>
        <a href="precios.php" class="cat-item">
            <img src="img/home/icon-ram.svg" alt="Memorias RAM">
            <span>Memorias RAM</span>
        </a>
        <a href="precios.php" class="cat-item">
            <img src="img/home/icon-gold.svg" alt="Dedos de oro">
            <span>Dedos de oro</span>
        </a>
        <a href="precios.php" class="cat-item">
            <img src="img/home/icon-mobo.svg" alt="Tarjetas madre">
            <span>Tarjetas madre</span>
        </a>
        <a href="precios.php" class="cat-item">
            <img src="img/home/icon-phone.svg" alt="Celulares">
            <span>Celulares</span>
        </a>
        <a href="precios.php" class="cat-item">
            <img src="img/home/icon-chip.svg" alt="Chips">
            <span>Chips</span>
        </a>
    </div>
</section>

<!-- ============ ¿TU EQUIPO TODAVÍA SIRVE? ============ -->
<section class="home-split">
    <h2>¿Tu equipo todavía sirve?</h2>
    <p class="home-sub">Es la única pregunta que cambia el precio. Si prende, vale por pieza. Si ya no, vale por el material que trae adentro.</p>

    <div class="split-grid">
        <div class="split-card">
            <img src="img/home/cat-boards.webp" alt="Tarjetas de circuito electrónicas">
            <div class="split-body">
                <span class="tag">Se paga por kilo</span>
                <h3>Chatarra electrónica</h3>
                <p>Ya no prende, está incompleto o ya se desarmó. Se paga por peso, según el grado de cada material.</p>
                <ul>
                    <li>Tarjetas de circuito: placas madre, de video, telecom y de celular</li>
                    <li>Procesadores, chips y pines de oro</li>
                    <li>Memorias RAM, discos duros y SSD</li>
                    <li>Celulares y teléfonos, con o sin pantalla rota</li>
                    <li>Fuentes, disipadores, cable y equipo viejo completo</li>
                </ul>
                <a href="cotizador.php" class="btn btn-primary">Cotizar por kilo →</a>
            </div>
        </div>

        <div class="split-card">
            <img src="img/home/equipo-funcional-escritorio.webp" alt="Equipo electrónico funcional">
            <div class="split-body">
                <span class="tag tag-alt">Se paga por pieza</span>
                <h3>Equipo funcional</h3>
                <p>Enciende y trabaja sin fallas. Ese no va por peso: vale lo que vale en el mercado de usado.</p>
                <ul>
                    <li>Laptops y PC de escritorio</li>
                    <li>Tabletas</li>
                    <li>Servidores y equipo de red</li>
                    <li>Componentes que sirven: CPU, RAM, discos, tarjetas de video</li>
                </ul>
                <a href="contacto.php" class="btn btn-primary">Escríbenos y te cotizamos →</a>
            </div>
        </div>
    </div>
</section>

<!-- ============ ¿POR QUÉ ELEGIRNOS? ============ -->
<section class="home-why">
    <h2>¿Por qué elegirnos?</h2>
    <p class="home-sub">Recuperamos el valor de tus tarjetas y componentes electrónicos: tú cobras y el planeta gana. Simple, justo y sin sorpresas.</p>
    <div class="why-grid">
        <div class="why-card">
            <img src="img/home/icon-bolt.svg" alt="">
            <h3>Pagos rápidos</h3>
            <p>Te depositamos en 1–2 días hábiles después de evaluar tu material.</p>
        </div>
        <div class="why-card">
            <img src="img/home/icon-receipt.svg" alt="">
            <h3>Precios públicos</h3>
            <p>Nuestra lista es pública: sabes cuánto vale antes de enviar nada.</p>
        </div>
        <div class="why-card">
            <img src="img/home/icon-box.svg" alt="">
            <h3>Envíos baratos</h3>
            <p>Te damos la guía con tarifa comercial y se descuenta de tu pago. Empieza desde unos kilos.</p>
        </div>
    </div>
</section>

<!-- ============ ASÍ DE FÁCIL ============ -->
<section class="home-steps">
    <h2>Así de fácil te pagamos</h2>
    <div class="steps">
        <div class="step">
            <span class="step-num">1</span>
            <h3>Cotiza</h3>
            <p>Cotiza en línea en 2 minutos y separa tu material por tipo.</p>
        </div>
        <div class="step">
            <span class="step-num">2</span>
            <h3>Envía tu paquete</h3>
            <p>Empácalo, pega la guía que te damos y déjalo en la sucursal.</p>
        </div>
        <div class="step">
            <span class="step-num">3</span>
            <h3>Recibimos y te pagamos</h3>
            <p>Evaluamos y te depositamos en 1–2 días hábiles.</p>
        </div>
    </div>
</section>

<!-- ============ BAND ============ -->
<section class="home-band">
    <h2>Menos e-waste en el basurero. Más dinero en tu bolsa.</h2>
    <p>México genera más de un millón de toneladas de basura electrónica al año. Nosotros la convertimos en valor, de forma responsable.</p>
    <div class="hero-btns">
        <a href="cotizador.php" class="btn btn-accent">Crea tu orden →</a>
        <a href="precios.php" class="btn btn-outline" style="color:#fff; border-color:#fff;">Ver precios</a>
    </div>
</section>

<script>
    (function () {
        const carousel = document.getElementById('heroCarousel');
        if (!carousel) return;
        const slides = Array.from(carousel.querySelectorAll('.hero-slide'));
        const dotsBox = document.getElementById('heroDots');
        let idx = 0;

        slides.forEach((_, i) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.setAttribute('aria-label', 'Ir a la imagen ' + (i + 1));
            if (i === 0) b.classList.add('active');
            b.addEventListener('click', () => mostrar(i));
            dotsBox.appendChild(b);
        });
        const dots = Array.from(dotsBox.children);

        function mostrar(n) {
            idx = n;
            slides.forEach((s, i) => s.classList.toggle('active', i === idx));
            dots.forEach((d, i) => d.classList.toggle('active', i === idx));
        }

        function siguiente() {
            mostrar((idx + 1) % slides.length);
        }

        let timer = setInterval(siguiente, 3500);
    })();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
