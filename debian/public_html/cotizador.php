<?php
$pageTitle   = 'Cotizador - ReciclaTek';
$currentPage = 'cotizador';
include __DIR__ . '/includes/header.php';
?>

<section class="cotizador-section">
    <h1>Cotizador de Material</h1>
    <p class="subtitle">Ingresa la cantidad de kilos (o piezas) y calcula un estimado de lo que te pagaríamos.</p>

    <div class="cotizador-card">
        <div class="cotizador-item">
            <label for="tarjetas">Tarjeta madre — $85 / kg</label>
            <input type="number" id="tarjetas" min="0" step="0.1" value="0" data-precio="85">
        </div>

        <div class="cotizador-item">
            <label for="cobre">Cobre — $120 / kg</label>
            <input type="number" id="cobre" min="0" step="0.1" value="0" data-precio="120">
        </div>

        <div class="cotizador-item">
            <label for="aluminio">Aluminio — $28 / kg</label>
            <input type="number" id="aluminio" min="0" step="0.1" value="0" data-precio="28">
        </div>

        <div class="cotizador-item">
            <label for="bronce">Bronce — $90 / kg</label>
            <input type="number" id="bronce" min="0" step="0.1" value="0" data-precio="90">
        </div>

        <div class="cotizador-item">
            <label for="pet">Plástico PET — $8 / kg</label>
            <input type="number" id="pet" min="0" step="0.1" value="0" data-precio="8">
        </div>

        <div class="cotizador-item">
            <label for="baterias">Baterías — $15 / kg</label>
            <input type="number" id="baterias" min="0" step="0.1" value="0" data-precio="15">
        </div>

        <div class="cotizador-total">
            Total estimado: <strong id="total">$0.00</strong> MXN
        </div>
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
