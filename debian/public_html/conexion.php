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
