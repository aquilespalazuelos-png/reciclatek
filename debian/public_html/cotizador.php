<?php
require 'conexion.php';

$guardado = false;
$error = '';
$totalGuardado = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cantidades = $_POST['cant'] ?? [];
    $precios = $pdo->query("SELECT * FROM precios")->fetchAll();
    $items = [];
    $total = 0.0;

    foreach ($precios as $p) {
        $cant = isset($cantidades[$p['id']]) ? (float)$cantidades[$p['id']] : 0;
        if ($cant > 0) {
            $subtotal = $cant * (float)$p['precio'];
            $total += $subtotal;
            $items[] = [
                'material' => $p['material'],
                'cantidad' => $cant,
                'unidad'   => $p['unidad'],
                'precio'   => (float)$p['precio'],
                'subtotal' => $subtotal,
            ];
        }
    }

    if (count($items) === 0) {
        $error = 'Ingresa al menos una cantidad mayor a 0 para cotizar.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO cotizaciones (ip, items, total) VALUES (?, ?, ?)");
        $stmt->execute([
            $_SERVER['REMOTE_ADDR'] ?? null,
            json_encode($items, JSON_UNESCAPED_UNICODE),
            $total
        ]);
        $guardado = true;
        $totalGuardado = $total;
    }
}

$pageTitle   = 'Cotizador - ReciclaTek';
$currentPage = 'cotizador';
include __DIR__ . '/includes/header.php';

$precios = $pdo->query("SELECT * FROM precios ORDER BY orden, id")->fetchAll();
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

    <?php if ($guardado): ?>
        <div class="cotizador-ok">
            ✅ Tu cotización se guardó correctamente. Total estimado: <strong>$<?= number_format($totalGuardado, 2) ?> MXN</strong>
        </div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="cotizador-err">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="cotizador.php">
        <div class="cotizador-card">
            <div class="cotizador-grid">
                <?php foreach ($precios as $p): ?>
                <div class="cotizador-item">
                    <?php if (!empty($p['imagen'])): ?>
                        <img class="cotizador-thumb" src="<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['material']) ?>" loading="lazy">
                    <?php endif; ?>
                    <label for="cant-<?= (int)$p['id'] ?>">
                        <?= htmlspecialchars($p['material']) ?> — $<?= number_format((float)$p['precio'], 0) ?> / <?= htmlspecialchars($p['unidad']) ?>
                    </label>
                    <input type="number" id="cant-<?= (int)$p['id'] ?>" name="cant[<?= (int)$p['id'] ?>]" min="0" step="<?= $p['unidad'] === 'kg' ? '0.1' : '1' ?>" value="0" data-precio="<?= (float)$p['precio'] ?>">
                </div>
                <?php endforeach; ?>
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
            <button type="submit" class="btn btn-primary">Guardar cotización</button>
            <a href="precios.php" class="btn btn-outline">Ver lista completa de precios</a>
        </div>
    </form>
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

