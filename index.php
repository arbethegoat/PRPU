<?php
// ═══════════════════════════════════════════════════════════
//  PRPU — Servicio A: Gestión de Usuarios
//  Base de datos: prpu_usuarios
//  URL base: localhost/prpu-servicio-usuarios
// ═══════════════════════════════════════════════════════════

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Preflight CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200); exit;
}

require_once __DIR__ . '/controllers/UsuarioController.php';

$url    = trim($_GET['url'] ?? '', '/');
$partes = explode('/', $url);
$metodo = $_SERVER['REQUEST_METHOD'];

$recurso = $partes[0] ?? '';
$id      = $partes[1] ?? null;

$ctrl = new UsuarioController();

// ── Enrutador ────────────────────────────────────────────────
match(true) {

    // GET /usuarios
    $recurso === 'usuarios' && $metodo === 'GET' && !$id
        => $ctrl->listar(),

    // GET /usuarios/{id}
    $recurso === 'usuarios' && $metodo === 'GET' && $id
        => $ctrl->obtener($id),

    // POST /usuarios
    $recurso === 'usuarios' && $metodo === 'POST'
        => $ctrl->crear(),

    // PUT /usuarios/{id}
    $recurso === 'usuarios' && $metodo === 'PUT' && $id
        => $ctrl->actualizar($id),

    // DELETE /usuarios/{id}
    $recurso === 'usuarios' && $metodo === 'DELETE' && $id
        => $ctrl->eliminar($id),

    // GET /roles
    $recurso === 'roles' && $metodo === 'GET'
        => $ctrl->roles(),

    // GET / — info del servicio
    $recurso === '' && $metodo === 'GET'
        => print(json_encode([
            'servicio'  => 'PRPU — Servicio A: Gestión de Usuarios',
            'version'   => '1.0.0',
            'estado'    => 'activo',
            'base_datos'=> 'prpu_usuarios',
            'endpoints' => [
                'GET    /usuarios'       => 'Listar todos los usuarios',
                'GET    /usuarios/{id}'  => 'Obtener un usuario',
                'POST   /usuarios'       => 'Crear usuario',
                'PUT    /usuarios/{id}'  => 'Actualizar usuario',
                'DELETE /usuarios/{id}'  => 'Desactivar usuario',
                'GET    /roles'          => 'Listar roles',
            ]
        ])),

    // Ruta no encontrada
    default => (function() {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Endpoint no encontrado']);
    })()
};
