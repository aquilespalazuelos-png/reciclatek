<?php
// Conexión PDO al contenedor MySQL
// Las credenciales se leen de variables de entorno (ver docker-compose.yml / .env)
$host = getenv('DB_HOST') ?: 'reciclatek_mysql';
$db   = getenv('DB_NAME') ?: 'debian';
$user = getenv('DB_USER') ?: 'debian';
$pass = getenv('DB_PASSWORD') ?: 'debian';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // No exponer detalles del servidor al visitante
    error_log('Error de conexión a MySQL: ' . $e->getMessage());
    die('Error de conexión a la base de datos. Intenta más tarde.');
}

// Crear las tablas si no existen (idempotente, evita errores en primer arranque)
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

$pdo->exec("
    CREATE TABLE IF NOT EXISTS chat_mensajes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario VARCHAR(100) NOT NULL,
        mensaje TEXT NOT NULL,
        session_id VARCHAR(100) NOT NULL,
        fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$pdo->exec("
    CREATE TABLE IF NOT EXISTS mensajes_contacto (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        mensaje TEXT NOT NULL,
        fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Tabla de precios (los precios se leen desde aquí)
$pdo->exec("
    CREATE TABLE IF NOT EXISTS precios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        slug VARCHAR(80) NOT NULL UNIQUE,
        material VARCHAR(120) NOT NULL,
        descripcion VARCHAR(255) NOT NULL DEFAULT '',
        categoria VARCHAR(80) NOT NULL DEFAULT '',
        precio DECIMAL(10,2) NOT NULL DEFAULT 0,
        unidad VARCHAR(20) NOT NULL DEFAULT 'kg',
        imagen VARCHAR(255) NOT NULL DEFAULT '',
        orden INT NOT NULL DEFAULT 0
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Tabla de cotizaciones guardadas
$pdo->exec("
    CREATE TABLE IF NOT EXISTS cotizaciones (
        id INT AUTO_INCREMENT PRIMARY KEY,
        fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        ip VARCHAR(45) NULL,
        items TEXT NOT NULL,
        total DECIMAL(12,2) NOT NULL DEFAULT 0
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Semilla de precios (solo si la tabla está vacía)
if ((int)$pdo->query("SELECT COUNT(*) FROM precios")->fetchColumn() === 0) {
    $semilla = [
        ['tarjeta-madre', 'Tarjeta madre', 'Tarjetas de computadora de escritorio', 'Electrónica', 85, 'kg', 'img/componentes/tarjeta-madre.svg', 1],
        ['tarjeta-madre-laptop', 'Tarjeta madre laptop', 'Tarjetas de laptop', 'Electrónica', 75, 'kg', 'img/componentes/tarjeta-madre-laptop.svg', 2],
        ['procesadores', 'Procesadores', 'CPU de computadora', 'Electrónica', 120, 'kg', 'img/componentes/procesadores.svg', 3],
        ['ram', 'Memoria RAM', 'Módulos de memoria', 'Electrónica', 35, 'pieza', 'img/componentes/ram.svg', 4],
        ['discos-duros', 'Discos duros', 'HDD / SSD', 'Electrónica', 18, 'pieza', 'img/componentes/discos-duros.svg', 5],
        ['cobre', 'Cobre', 'Cable y lámina de cobre limpio', 'Metales', 120, 'kg', 'img/componentes/cobre.svg', 6],
        ['bronce', 'Bronce', 'Piezas de bronce', 'Metales', 90, 'kg', 'img/componentes/bronce.svg', 7],
        ['aluminio', 'Aluminio', 'Perfiles, lámina y disipadores', 'Metales', 28, 'kg', 'img/componentes/aluminio.svg', 8],
        ['pet', 'PET', 'Botellas de plástico', 'Plásticos', 8, 'kg', 'img/componentes/pet.svg', 9],
        ['hdpe', 'HDPE', 'Plástico rígido', 'Plásticos', 10, 'kg', 'img/componentes/hdpe.svg', 10],
        ['baterias', 'Baterías', 'Baterías de equipos electrónicos', 'Residuos', 15, 'kg', 'img/componentes/baterias.svg', 11],
        ['fuentes-poder', 'Fuentes de poder', 'Fuentes de computadora', 'Residuos', 12, 'pieza', 'img/componentes/fuentes-poder.svg', 12],
    ];
    $ins = $pdo->prepare("INSERT INTO precios (slug, material, descripcion, categoria, precio, unidad, imagen, orden) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($semilla as $s) {
        $ins->execute($s);
    }
}
