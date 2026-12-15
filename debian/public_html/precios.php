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
?>

<section class="precios-section">
    <h1>Precios por Kilo de Chatarra Electrónica</h1>
    <p class="subtitle">Estos son precios de referencia. El pago final puede variar según el estado y la cantidad.</p>

    <table class="precios-table">
        <thead>
            <tr>
                <th>Material</th>
                <th>Descripción</th>
                <th>Precio</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categorias as $cat => $items): ?>
                <tr class="categoria">
                    <td colspan="3"><?= $iconos[$cat] ?? '📦' ?> <?= htmlspecialchars($cat) ?></td>
                </tr>
                <?php foreach ($items as $p): ?>
                <tr>
                    <td>
                        <?php if (!empty($p['imagen'])): ?>
                            <img class="thumb" src="<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['material']) ?>">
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

    <p style="text-align:center; margin-top: 30px;">
        <a href="cotizador.php" class="btn btn-primary">Cotizar mi material</a>
    </p>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

