<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usuario_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function correo_existe($correo) {
        return $this->db
            ->where('correo', $correo)
            ->count_all_results('usuarios') > 0;
    }

    public function registrar($datos) {
        return $this->db->insert('usuarios', $datos);
    }

    public function buscar_por_correo($correo) {
        return $this->db
            ->where('correo', $correo)
            ->where('estado', 1)
            ->get('usuarios')
            ->row();
    }
public function guardar_token($correo, $token) {
    $this->db->where('correo', $correo);
    $this->db->update('usuarios', [
        'token_recuperacion' => $token,
        'token_expira'       => date('Y-m-d H:i:s', strtotime('+1 hour')),
    ]);
    return $this->db->affected_rows() > 0;
}

public function buscar_por_token($token) {
    return $this->db
        ->where('token_recuperacion', $token)
        ->where('token_expira >', date('Y-m-d H:i:s'))
        ->get('usuarios')
        ->row();
}

public function actualizar_password($id_usuario, $nueva_password) {
    $this->db->where('id_usuario', (int)$id_usuario);
    $this->db->update('usuarios', [
        'password_hash'      => password_hash($nueva_password, PASSWORD_BCRYPT),
        'token_recuperacion' => NULL,
        'token_expira'       => NULL,
    ]);
 } 
// Obtener todos los usuarios con su rol y categoría asignada
public function todos_con_rol() {
    return $this->db
        ->select('u.*, r.nombre_rol, c.nombre AS categoria_asignada')
        ->from('usuarios u')
        ->join('roles r', 'u.id_rol = r.id_rol')
        ->join('categorias c', 'u.id_categoria_asignada = c.id_categoria', 'left')
        ->order_by('u.id_rol', 'ASC')
        ->get()->result();
}

// Actualizar rol y categoría de un usuario
public function actualizar_rol($id_usuario, $id_rol, $id_categoria = NULL) {
    $this->db->where('id_usuario', (int)$id_usuario);
    return $this->db->update('usuarios', [
        'id_rol'                => (int)$id_rol,
        'id_categoria_asignada' => $id_categoria ?: NULL,
    ]);
}

// Activar o desactivar usuario
public function cambiar_estado($id_usuario, $estado) {
    $this->db->where('id_usuario', (int)$id_usuario);
    return $this->db->update('usuarios', ['estado' => (int)$estado]);
}
}
					
