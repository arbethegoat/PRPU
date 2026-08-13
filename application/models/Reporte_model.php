<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reporte_model extends CI_Model {

    // Lista detalles (problemas) con filtros opcionales
    public function listar($filtros = [], $solo_resueltos = false) {
     $this->db->select("
    dr.id_detalle, dr.titulo, dr.descripcion, dr.estado,
    dr.prioridad, dr.foto_principal, dr.created_at, dr.id_categoria,
    dr.id_funcionario,
    r.id_reporte, r.direccion_ref, r.latitud, r.longitud,
    r.nombre_anonimo,
    c.nombre AS categoria, c.icono, c.color,
    COALESCE(CONCAT(u.nombre, ' ', u.apellido), r.nombre_anonimo, 'Anónimo') AS reportado_por
") 
        ->from('detalle_reportes dr')
        ->join('reportes r', 'r.id_reporte = dr.id_reporte')
        ->join('categorias c', 'c.id_categoria = dr.id_categoria')
        ->join('usuarios u', 'u.id_usuario = r.id_usuario', 'left')
        ->order_by('dr.created_at', 'DESC');

        if ($solo_resueltos) {
            $this->db->where('dr.estado', 'resuelto');
        }
        if (!empty($filtros['id_categoria'])) {
            $this->db->where('dr.id_categoria', (int)$filtros['id_categoria']);
        }
        if (!empty($filtros['estado'])) {
            $this->db->where('dr.estado', $filtros['estado']);
        }

        return $this->db->get()->result();
    }

    // Crea reporte maestro + detalle en una transacción
    public function crear($maestro, $detalle) {
        $this->db->trans_start();
        $this->db->insert('reportes', $maestro);
        $id_reporte = $this->db->insert_id();
        $detalle['id_reporte'] = $id_reporte;
        $this->db->insert('detalle_reportes', $detalle);
        $this->db->trans_complete();
        return $this->db->trans_status() ? $id_reporte : false;
    }

    // Detalle completo de un problema
    public function obtener_detalle($id_detalle) {
        return $this->db->select("
            dr.*, r.direccion_ref, r.latitud, r.longitud,
            r.nombre_anonimo, r.correo_anonimo,
            c.nombre AS categoria, c.icono, c.color,
            COALESCE(CONCAT(u.nombre, ' ', u.apellido), r.nombre_anonimo, 'Anónimo') AS reportado_por
        ")
        ->from('detalle_reportes dr')
        ->join('reportes r', 'r.id_reporte = dr.id_reporte')
        ->join('categorias c', 'c.id_categoria = dr.id_categoria')
        ->join('usuarios u', 'u.id_usuario = r.id_usuario', 'left')
        ->where('dr.id_detalle', (int)$id_detalle)
        ->get()->row();
    }
    // Reportes asignados a un funcionario específico
public function listar_por_funcionario($id_funcionario) {
    return $this->db->select("
        dr.id_detalle, dr.titulo, dr.descripcion, dr.estado,
        dr.prioridad, dr.foto_principal, dr.created_at, dr.id_categoria,
        r.id_reporte, r.direccion_ref, r.latitud, r.longitud,
        c.nombre AS categoria, c.icono, c.color
    ")
    ->from('detalle_reportes dr')
    ->join('reportes r', 'r.id_reporte = dr.id_reporte')
    ->join('categorias c', 'c.id_categoria = dr.id_categoria')
    ->where('dr.id_funcionario', (int)$id_funcionario)
    ->order_by('dr.created_at', 'DESC')
    ->get()->result();
}

// Cambiar estado de un detalle y registrar seguimiento
public function cambiar_estado($id_detalle, $estado_nuevo, $comentario, $realizado_por, $foto = NULL) {
    $this->db->trans_start();

    // Obtener estado actual
    $detalle = $this->db->select('estado')
                        ->where('id_detalle', (int)$id_detalle)
                        ->get('detalle_reportes')->row();

    // Actualizar estado
    $this->db->where('id_detalle', (int)$id_detalle);
    $this->db->update('detalle_reportes', ['estado' => $estado_nuevo]);

    // Registrar en seguimientos
    $this->db->insert('seguimientos', [
        'id_detalle'      => (int)$id_detalle,
        'realizado_por'   => (int)$realizado_por,
        'estado_anterior' => $detalle->estado,
        'estado_nuevo'    => $estado_nuevo,
        'comentario'      => $comentario,
        'foto_evidencia'  => $foto,
    ]);

    $this->db->trans_complete();
    return $this->db->trans_status();
}

// Obtener seguimientos de un detalle
public function seguimientos($id_detalle) {
    return $this->db->select("
        s.*, 
        CONCAT(u.nombre, ' ', u.apellido) AS realizado_por_nombre
    ")
    ->from('seguimientos s')
    ->join('usuarios u', 'u.id_usuario = s.realizado_por')
    ->where('s.id_detalle', (int)$id_detalle)
    ->order_by('s.created_at', 'ASC')
    ->get()->result();
} 

public function crear_valoracion($id_detalle, $id_usuario, $calificacion, $comentario) {
    return $this->db->insert('valoraciones_reportes', [
        'id_detalle'   => (int)$id_detalle,
        'id_usuario'   => $id_usuario ? (int)$id_usuario : NULL,
        'calificacion' => (int)$calificacion,
        'comentario'   => $comentario ?: NULL,
    ]);
}

public function valoraciones($id_detalle) {
    return $this->db->select("
        vr.*,
        COALESCE(CONCAT(u.nombre, ' ', u.apellido), 'Ciudadano') AS autor
    ")
    ->from('valoraciones_reportes vr')
    ->join('usuarios u', 'u.id_usuario = vr.id_usuario', 'left')
    ->where('vr.id_detalle', (int)$id_detalle)
    ->order_by('vr.created_at', 'DESC')
    ->get()->result();
}

public function resumen_valoraciones($id_detalle) {
    return $this->db->select('COUNT(*) AS total, AVG(calificacion) AS promedio')
                    ->where('id_detalle', (int)$id_detalle)
                    ->get('valoraciones_reportes')
                    ->row();
}
}
