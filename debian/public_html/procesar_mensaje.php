<?php
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nombre  = trim($_POST['nombre'] ?? '');
$email   = trim($_POST['email'] ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');

// Validación básica
if ($nombre === '' || $email === '' || $mensaje === '') {
    header('Location: index.php?mensaje=incompleto');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.php?mensaje=error');
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO mensajes_contacto (nombre, email, mensaje) VALUES (?, ?, ?)");
    $stmt->execute([$nombre, $email, $mensaje]);
    header('Location: index.php?mensaje=exito');
} catch (Exception $e) {
    error_log('Error guardando mensaje de contacto: ' . $e->getMessage());
    header('Location: index.php?mensaje=error');
}
exit;
