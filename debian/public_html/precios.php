<?php
$pageTitle   = 'Precios - ReciclaTek';
$currentPage = 'precios';
include __DIR__ . '/includes/header.php';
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
            <tr class="categoria"><td colspan="3">🖥️ Electrónica</td></tr>
            <tr>
                <td>Tarjeta madre</td>
                <td>Tarjetas de computadora de escritorio</td>
                <td class="precio">$85 MXN / kg</td>
            </tr>
            <tr>
                <td>Tarjeta madre laptop</td>
                <td>Tarjetas de laptop</td>
                <td class="precio">$75 MXN / kg</td>
            </tr>
            <tr>
                <td>Procesadores</td>
                <td>CPU de computadora</td>
                <td class="precio">$120 MXN / kg</td>
            </tr>
            <tr>
                <td>Memoria RAM</td>
                <td>Módulos de memoria (por pieza)</td>
                <td class="precio">$35 MXN / pieza</td>
            </tr>
            <tr>
                <td>Discos duros</td>
                <td>HDD / SSD</td>
                <td class="precio">$18 MXN / pieza</td>
            </tr>

            <tr class="categoria"><td colspan="3">🔩 Metales</td></tr>
            <tr>
                <td>Cobre</td>
                <td>Cable y lámina de cobre limpio</td>
                <td class="precio">$120 MXN / kg</td>
            </tr>
            <tr>
                <td>Bronce</td>
                <td>Piezas de bronce</td>
                <td class="precio">$90 MXN / kg</td>
            </tr>
            <tr>
                <td>Aluminio</td>
                <td>Perfiles, lámina y disipadores</td>
                <td class="precio">$28 MXN / kg</td>
            </tr>

            <tr class="categoria"><td colspan="3">♻️ Plásticos</td></tr>
            <tr>
                <td>PET</td>
                <td>Botellas de plástico</td>
                <td class="precio">$8 MXN / kg</td>
            </tr>
            <tr>
                <td>HDPE</td>
                <td>Plástico rígido</td>
                <td class="precio">$10 MXN / kg</td>
            </tr>

            <tr class="categoria"><td colspan="3">🔋 Residuos</td></tr>
            <tr>
                <td>Baterías</td>
                <td>Baterías de equipos electrónicos</td>
                <td class="precio">$15 MXN / kg</td>
            </tr>
            <tr>
                <td>Fuentes de poder</td>
                <td>Fuentes de computadora</td>
                <td class="precio">$12 MXN / pieza</td>
            </tr>
        </tbody>
    </table>

    <p style="text-align:center; margin-top: 30px;">
        <a href="cotizador.php" class="btn btn-primary">Cotizar mi material</a>
    </p>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
