<?php
require_once __DIR__ . '/../config/database.php';

class UsuarioController {

    // GET /usuarios — listar todos
    public function listar() {
        $conn = conectar();
        $result = $conn->query("
            SELECT u.id_usuario, u.nombre, u.apellido, u.correo,
                   u.telefono, u.estado, r.nombre_rol, u.created_at
            FROM usuarios u
            INNER JOIN roles r ON u.id_rol = r.id_rol
            ORDER BY u.created_at DESC
        ");
        $usuarios = [];
        while ($row = $result->fetch_assoc()) {
            $usuarios[] = $row;
        }
        $conn->close();
        echo json_encode(['success' => true, 'data' => $usuarios, 'total' => count($usuarios)]);
    }

    // GET /usuarios/{id} — obtener uno
    public function obtener($id) {
        $conn = conectar();
        $id   = (int) $id;
        $stmt = $conn->prepare("
            SELECT u.id_usuario, u.nombre, u.apellido, u.correo,
                   u.telefono, u.estado, r.nombre_rol, u.created_at
            FROM usuarios u
            INNER JOIN roles r ON u.id_rol = r.id_rol
            WHERE u.id_usuario = ?
        ");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result  = $stmt->get_result();
        $usuario = $result->fetch_assoc();
        $stmt->close();
        $conn->close();

        if (!$usuario) {
            http_response_code(404);
            echo json_encode(['success' => false, 'error' => 'Usuario no encontrado']);
            return;
        }
        echo json_encode(['success' => true, 'data' => $usuario]);
    }

    // POST /usuarios — crear
    public function crear() {
        $body = json_decode(file_get_contents('php://input'), true);

        $campos = ['nombre', 'apellido', 'correo', 'password'];
        foreach ($campos as $c) {
            if (empty($body[$c])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => "El campo '$c' es obligatorio"]);
                return;
            }
        }

        if (!filter_var($body['correo'], FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Correo inválido']);
            return;
        }

        $conn = conectar();

        // Verificar correo duplicado
        $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
        $stmt->bind_param('s', $body['correo']);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            http_response_code(409);
            echo json_encode(['success' => false, 'error' => 'El correo ya está registrado']);
            $stmt->close(); $conn->close();
            return;
        }
        $stmt->close();

        $hash     = password_hash($body['password'], PASSWORD_BCRYPT);
        $id_rol   = isset($body['id_rol']) ? (int)$body['id_rol'] : 1;
        $telefono = $body['telefono'] ?? null;

        $stmt = $conn->prepare("
            INSERT INTO usuarios (id_rol, nombre, apellido, correo, telefono, password_hash, estado)
            VALUES (?, ?, ?, ?, ?, ?, 1)
        ");
        $stmt->bind_param('isssss', $id_rol, $body['nombre'], $body['apellido'],
                          $body['correo'], $telefono, $hash);
        $stmt->execute();
        $nuevo_id = $conn->insert_id;
        $stmt->close();
        $conn->close();

        http_response_code(201);
        echo json_encode([
            'success'    => true,
            'message'    => 'Usuario creado correctamente',
            'id_usuario' => $nuevo_id
        ]);
    }

    // PUT /usuarios/{id} — actualizar
    public function actualizar($id) {
        $id   = (int) $id;
        $body = json_decode(file_get_contents('php://input'), true);
        $conn = conectar();

        $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE id_usuario = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            http_response_code(404);
            echo json_encode(['success' => false, 'error' => 'Usuario no encontrado']);
            $stmt->close(); $conn->close();
            return;
        }
        $stmt->close();

        $campos = [];
        $valores = [];
        $tipos  = '';

        if (!empty($body['nombre']))   { $campos[] = 'nombre = ?';   $valores[] = $body['nombre'];   $tipos .= 's'; }
        if (!empty($body['apellido'])) { $campos[] = 'apellido = ?'; $valores[] = $body['apellido']; $tipos .= 's'; }
        if (!empty($body['telefono'])) { $campos[] = 'telefono = ?'; $valores[] = $body['telefono']; $tipos .= 's'; }
        if (isset($body['estado']))    { $campos[] = 'estado = ?';   $valores[] = (int)$body['estado']; $tipos .= 'i'; }

        if (empty($campos)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'No hay campos para actualizar']);
            $conn->close();
            return;
        }

        $valores[] = $id;
        $tipos    .= 'i';
        $sql       = 'UPDATE usuarios SET ' . implode(', ', $campos) . ' WHERE id_usuario = ?';
        $stmt      = $conn->prepare($sql);
        $stmt->bind_param($tipos, ...$valores);
        $stmt->execute();
        $stmt->close();
        $conn->close();

        echo json_encode(['success' => true, 'message' => 'Usuario actualizado correctamente']);
    }

    // DELETE /usuarios/{id} — eliminar (soft delete)
    public function eliminar($id) {
        $id   = (int) $id;
        $conn = conectar();

        $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE id_usuario = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            http_response_code(404);
            echo json_encode(['success' => false, 'error' => 'Usuario no encontrado']);
            $stmt->close(); $conn->close();
            return;
        }
        $stmt->close();

        $stmt = $conn->prepare("UPDATE usuarios SET estado = 0 WHERE id_usuario = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        $conn->close();

        echo json_encode(['success' => true, 'message' => 'Usuario desactivado correctamente']);
    }

    // GET /roles — listar roles disponibles
    public function roles() {
        $conn   = conectar();
        $result = $conn->query("SELECT * FROM roles");
        $roles  = [];
        while ($row = $result->fetch_assoc()) {
            $roles[] = $row;
        }
        $conn->close();
        echo json_encode(['success' => true, 'data' => $roles]);
    }
}
