<?php
ini_set('display_errors', 0);
ob_start();
require 'conexion.php';
header('Content-Type: application/json; charset=utf-8');

try {
    // Modo ADMIN (Para leer todo el historial en el panel)
    if (isset($_GET['admin_view']) && $_GET['admin_view'] === 'true') {
        $stmt = $pdo->query("SELECT id, session_id, usuario, mensaje, fecha FROM chat_mensajes ORDER BY id ASC");
        ob_clean();
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC) ?: []);
        exit;
    }

    $session_id = $_REQUEST['session_id'] ?? '';
    if ($session_id === '') {
        ob_clean();
        echo json_encode([]);
        exit;
    }

    // GET (Para que el visitante lea sus mensajes)
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $stmt = $pdo->prepare("SELECT usuario, mensaje, fecha FROM chat_mensajes WHERE session_id = ? ORDER BY id ASC");
        $stmt->execute([$session_id]);
        ob_clean();
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC) ?: []);
        exit;
    }

    // POST (Para guardar mensajes, ya sea del visitante o tuyos)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $usuario = trim($_POST['usuario'] ?? 'Visitante');
        $mensaje = trim($_POST['mensaje'] ?? '');
        
        if ($mensaje === '') {
            ob_clean();
            echo json_encode(['ok' => false, 'error' => 'mensaje vacío']);
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO chat_mensajes (session_id, usuario, mensaje, fecha) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$session_id, $usuario, $mensaje]);

        ob_clean();
        echo json_encode(['ok' => true]);
        exit;
    }
} catch (Throwable $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}