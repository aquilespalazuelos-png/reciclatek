<?php
require 'conexion.php';

// 1. Crear la tabla si no existe (Estructura exacta de la tarea)
$pdo->exec("
    CREATE TABLE IF NOT EXISTS log_actividad (
        id INT AUTO_INCREMENT PRIMARY KEY,
        fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        ip VARCHAR(45),
        host VARCHAR(255),
        metodo VARCHAR(10),
        url VARCHAR(500),
        navegador VARCHAR(255)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// 2. Registrar la visita actual (solo si no es una exportación CSV)
if (!isset($_GET['export'])) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Desconocida';
    $host = gethostbyaddr($ip) ?: 'Desconocido';
    $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $url = $_SERVER['REQUEST_URI'] ?? '/prueba_pdo.php';
    $navegador = $_SERVER['HTTP_USER_AGENT'] ?? 'Desconocido';

    $stmt = $pdo->prepare("INSERT INTO log_actividad (ip, host, metodo, url, navegador) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$ip, $host, $metodo, $url, $navegador]);
}

// 3. Exportación a CSV
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=log_actividad.csv');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Fecha', 'IP', 'Host', 'Método', 'URL', 'Navegador']);
    
    $stmt = $pdo->query("SELECT * FROM log_actividad ORDER BY fecha DESC");
    while ($row = $stmt->fetch()) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
}

// 4. Obtener estadísticas
$versionMySQL = $pdo->query("SELECT VERSION()")->fetchColumn();
$totalVisitas = $pdo->query("SELECT COUNT(*) FROM log_actividad")->fetchColumn();
$ipsDistintas = $pdo->query("SELECT COUNT(DISTINCT ip) FROM log_actividad")->fetchColumn();

// Obtener historial
$historial = $pdo->query("SELECT * FROM log_actividad ORDER BY fecha DESC LIMIT 50")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estadísticas - ReciclaTek</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background:#f4f6f8; margin:0; padding:30px; }
        .card { max-width: 1000px; margin:auto; background:#fff; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,.1); padding:30px; }
        h1, h2 { color:#2e7d32; }
        .stats { display: flex; gap: 20px; margin-bottom: 30px; }
        .stat-box { flex: 1; background: #e8f5e9; padding: 20px; text-align: center; border-radius: 8px; border-left: 5px solid #2e7d32; }
        .stat-box h3 { margin: 0; font-size: 2em; color: #2e7d32; }
        .stat-box p { margin: 5px 0 0; color: #555; }
        table { width:100%; border-collapse:collapse; margin-top:16px; font-size:14px; }
        th, td { border:1px solid #dde3ea; padding:10px; text-align:left; }
        th { background:#e8f5e9; color: #2e7d32; }
        .btn { display: inline-block; padding: 10px 20px; background: #2e7d32; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 20px; font-weight: bold; }
        .btn:hover { background: #1b5e20; }
        .btn-back { background: #6c757d; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Panel de Monitoreo - ReciclaTek</h1>
        <a href="?export=csv" class="btn">Descargar log_actividad.csv</a>
        <a href="index.php" class="btn btn-back">Volver al Inicio</a>

        <div class="stats">
            <div class="stat-box">
                <h3><?php echo $totalVisitas; ?></h3>
                <p>Total Visitas</p>
            </div>
            <div class="stat-box">
                <h3><?php echo $ipsDistintas; ?></h3>
                <p>IPs Distintas</p>
            </div>
            <div class="stat-box">
                <h3><?php echo htmlspecialchars($versionMySQL); ?></h3>
                <p>Versión MySQL</p>
            </div>
        </div>

        <h2>Historial de Visitas</h2>
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>IP</th>
                    <th>Host</th>
                    <th>Método</th>
                    <th>URL</th>
                    <th>Navegador</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($historial as $visita): ?>
                <tr>
                    <td><?php echo htmlspecialchars($visita['fecha']); ?></td>
                    <td><?php echo htmlspecialchars($visita['ip']); ?></td>
                    <td><?php echo htmlspecialchars($visita['host']); ?></td>
                    <td><?php echo htmlspecialchars($visita['metodo']); ?></td>
                    <td><?php echo htmlspecialchars($visita['url']); ?></td>
                    <td><?php
                        $nav = $visita['navegador'];
                        echo htmlspecialchars(mb_strlen($nav) > 40 ? mb_substr($nav, 0, 40) . '...' : $nav);
                    ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
