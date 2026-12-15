<?php
require 'conexion.php';
$pageTitle   = 'Precios - ReciclaTek';
$currentPage = 'precios';
include __DIR__ . '/includes/header.php';

$precios = $pdo->query("SELECT * FROM precios ORDER BY orden, id")->fetchAll();

// Agrupar por categoría
$categorias = [];
foreach ($precios as $p) {
    $categorias[$p['categoria']][] = $p;
}
$iconos = [
    'Procesadores y chips' => '🧠',
    'Tarjetas de circuito' => '🖥️',
    'Memoria RAM' => '💾',
    'Celulares y tabletas' => '📱',
    'Hardware diverso' => '🔧',
    'Equipo completo y aparatos' => '🖨️',
    'Premium — CPUs Intel (funcionando)' => '⭐',
    'Premium — CPUs AMD y servidor (funcionando)' => '⭐',
    'Premium — RAM (funcionando)' => '⭐',
];
$mapaFull = require __DIR__ . '/includes/imagenes_full.php';
?>

<section class="precios-section">
    <h1>Precios por Kilo de Chatarra Electrónica</h1>
    <p class="subtitle">Estos son precios de referencia. El pago final puede variar según el estado y la cantidad.</p>

    <div class="buscador">
        <input type="search" id="buscar" placeholder="🔎 Buscar material (ej. RAM, procesador, cobre...)" autocomplete="off">
        <span id="contador" class="contador"></span>
    </div>

    <table class="precios-table">
        <thead>
            <tr>
                <th>Material</th>
                <th>Descripción</th>
                <th>Precio</th>
            </tr>
        </thead>
        <tbody id="precios-tbody">
            <?php foreach ($categorias as $cat => $items): ?>
                <tr class="categoria">
                    <td colspan="3"><?= $iconos[$cat] ?? '📦' ?> <?= htmlspecialchars($cat) ?></td>
                </tr>
                <?php foreach ($items as $p): ?>
                <tr class="item-row" data-search="<?= htmlspecialchars(mb_strtolower($p['material'] . ' ' . $p['descripcion'])) ?>">
                    <td>
                        <?php if (!empty($p['imagen'])):
                            $mini = basename($p['imagen']);
                            $orig = $mapaFull[$mini] ?? null;
                            $fullUrl = $orig ? 'img/emex-full/' . $orig : $p['imagen'];
                        ?>
                            <img class="thumb" src="<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['material']) ?>" loading="lazy" data-full="<?= htmlspecialchars($fullUrl) ?>" data-title="<?= htmlspecialchars($p['material']) ?>" data-sub="<?= number_format((float)$p['precio'], 0) ?> MXN / <?= htmlspecialchars($p['unidad']) ?>">
                        <?php endif; ?>
                        <strong><?= htmlspecialchars($p['material']) ?></strong>
                    </td>
                    <td><?= htmlspecialchars($p['descripcion']) ?></td>
                    <td class="precio">$<?= number_format((float)$p['precio'], 0) ?> MXN / <?= htmlspecialchars($p['unidad']) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p id="sin-resultados" class="sin-resultados" style="display:none;">No se encontraron materiales con ese nombre.</p>

    <p style="text-align:center; margin-top: 30px;">
        <a href="cotizador.php" class="btn btn-primary">Cotizar mi material</a>
    </p>
</section>

<script>
    const buscar = document.getElementById('buscar');
    const tbody = document.getElementById('precios-tbody');
    const contador = document.getElementById('contador');
    const sinResultados = document.getElementById('sin-resultados');

    function filtrar() {
        const q = buscar.value.toLowerCase().trim();
        const filas = tbody.querySelectorAll('tr.item-row');
        let visibles = 0;

        filas.forEach(fila => {
            const coincide = fila.dataset.search.includes(q);
            fila.style.display = coincide ? '' : 'none';
            if (coincide) visibles++;
        });

        // Ocultar categorías que no tienen ningún item visible
        tbody.querySelectorAll('tr.categoria').forEach(catRow => {
            let hay = false;
            let sig = catRow.nextElementSibling;
            while (sig && !sig.classList.contains('categoria')) {
                if (sig.classList.contains('item-row') && sig.style.display !== 'none') { hay = true; break; }
                sig = sig.nextElementSibling;
            }
            catRow.style.display = hay ? '' : 'none';
        });

        contador.textContent = q ? ('Mostrando ' + visibles + ' de ' + filas.length) : '';
        sinResultados.style.display = (visibles === 0) ? 'block' : 'none';
    }

    buscar.addEventListener('input', filtrar);
    filtrar();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
