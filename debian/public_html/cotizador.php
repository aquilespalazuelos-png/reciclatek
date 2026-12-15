<?php
$pageTitle   = 'Cotizador - ReciclaTek';
$currentPage = 'cotizador';
include __DIR__ . '/includes/header.php';
?>

<section class="cotizador-hero">
    <h1>Cotizador</h1>
    <p>Te pagamos por los electrónicos que ya no usas</p>
</section>

<section class="cotizador-how">
    <h2>¿Cómo funciona?</h2>
    <div class="steps">
        <div class="step">
            <span class="step-num">1</span>
            <h3>Elige tu material</h3>
            <p>Identifica los materiales que tienes: tarjetas, metales, plásticos o residuos.</p>
        </div>
        <div class="step">
            <span class="step-num">2</span>
            <h3>Ingresa la cantidad</h3>
            <p>Escribe cuántos kilos o piezas tienes de cada material.</p>
        </div>
        <div class="step">
            <span class="step-num">3</span>
            <h3>Ve tu estimado</h3>
            <p>El cotizador suma todo y te muestra el precio estimado al instante.</p>
        </div>
    </div>
</section>

<section class="cotizador-section">
    <h2>Calcula tu estimado</h2>
    <p class="subtitle">Ingresa la cantidad de kilos (o piezas) de cada material. El total se calcula automáticamente.</p>

    <div class="cotizador-card">
        <div class="cotizador-grid">
            <div class="cotizador-item">
                <label for="tarjetas">Tarjeta madre — $85 / kg</label>
                <input type="number" id="tarjetas" min="0" step="0.1" value="0" data-precio="85">
            </div>
            <div class="cotizador-item">
                <label for="procesadores">Procesadores — $120 / kg</label>
                <input type="number" id="procesadores" min="0" step="0.1" value="0" data-precio="120">
            </div>
            <div class="cotizador-item">
                <label for="ram">Memoria RAM — $35 / pieza</label>
                <input type="number" id="ram" min="0" step="1" value="0" data-precio="35">
            </div>
            <div class="cotizador-item">
                <label for="discos">Discos duros — $18 / pieza</label>
                <input type="number" id="discos" min="0" step="1" value="0" data-precio="18">
            </div>
            <div class="cotizador-item">
                <label for="cobre">Cobre — $120 / kg</label>
                <input type="number" id="cobre" min="0" step="0.1" value="0" data-precio="120">
            </div>
            <div class="cotizador-item">
                <label for="bronce">Bronce — $90 / kg</label>
                <input type="number" id="bronce" min="0" step="0.1" value="0" data-precio="90">
            </div>
            <div class="cotizador-item">
                <label for="aluminio">Aluminio — $28 / kg</label>
                <input type="number" id="aluminio" min="0" step="0.1" value="0" data-precio="28">
            </div>
            <div class="cotizador-item">
                <label for="pet">Plástico PET — $8 / kg</label>
                <input type="number" id="pet" min="0" step="0.1" value="0" data-precio="8">
            </div>
            <div class="cotizador-item">
                <label for="hdpe">Plástico HDPE — $10 / kg</label>
                <input type="number" id="hdpe" min="0" step="0.1" value="0" data-precio="10">
            </div>
            <div class="cotizador-item">
                <label for="baterias">Baterías — $15 / kg</label>
                <input type="number" id="baterias" min="0" step="0.1" value="0" data-precio="15">
            </div>
            <div class="cotizador-item">
                <label for="fuentes">Fuentes de poder — $12 / pieza</label>
                <input type="number" id="fuentes" min="0" step="1" value="0" data-precio="12">
            </div>
        </div>

        <div class="cotizador-total">
            Total estimado
            <strong id="total">$0.00</strong>
            <span style="font-size:0.85rem; color:var(--gray);">MXN</span>
        </div>

        <div class="cotizador-nota">
            ⚠️ Este es un precio <strong>estimado</strong>. El precio final se confirma al pesar y clasificar tu material.
        </div>
    </div>

    <div class="cotizador-links">
        <a href="precios.php" class="btn btn-outline">Ver lista completa de precios</a>
    </div>
</section>

<script>
    const inputs = document.querySelectorAll('.cotizador-card input[type="number"]');
    const totalEl = document.getElementById('total');

    function calcular() {
        let total = 0;
        inputs.forEach(input => {
            const cant = parseFloat(input.value) || 0;
            const precio = parseFloat(input.dataset.precio) || 0;
            total += cant * precio;
        });
        totalEl.textContent = '$' + total.toFixed(2);
    }

    inputs.forEach(input => {
        input.addEventListener('input', calcular);
    });

    calcular();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
