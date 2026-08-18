<?php
// ─── Configuración de base de datos — Servicio A (Usuarios) ───
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'prpu_usuarios');

function conectar() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');
    if ($conn->connect_error) {
        http_response_code(503);
        echo json_encode([
            'error'   => 'Error de conexión con la base de datos del Servicio A',
            'detalle' => $conn->connect_error
        ]);
        exit;
    }
    return $conn;
}
