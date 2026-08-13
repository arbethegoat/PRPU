<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('id_usuario') || $this->session->userdata('id_rol') != 3) {
            redirect('autenticacion');
        }
        $this->load->model(['Usuario_model', 'Reporte_model', 'Categoria_model']);
    }

    // ── Dashboard ───────────────────────────────────────────────
    public function index() {
        $data = [
            'titulo'        => 'Panel Administrador',
            'total_reportes' => $this->db->count_all('detalle_reportes'),
            'pendientes'    => $this->db->where('estado', 'pendiente')->count_all_results('detalle_reportes'),
            'en_proceso'    => $this->db->where('estado', 'en_proceso')->count_all_results('detalle_reportes'),
            'resueltos'     => $this->db->where('estado', 'resuelto')->count_all_results('detalle_reportes'),
            'total_usuarios' => $this->db->where('id_rol', 1)->count_all_results('usuarios'),
            'reportes'      => $this->Reporte_model->listar([], false),
            'usuarios'      => $this->Usuario_model->todos_con_rol(),
            'categorias'    => $this->Categoria_model->obtener_activas(),
        ];

        $this->load->view('plantilla/cabeza', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('plantilla/pie');
    }

    // ── Cambiar rol y categoría de usuario ──────────────────────
    public function actualizar_usuario() {
        if ($this->input->method() !== 'post') redirect('admin');

        $id_usuario  = $this->input->post('id_usuario');
        $id_rol      = $this->input->post('id_rol');
        $id_categoria = $this->input->post('id_categoria_asignada') ?: NULL;

        // Si el rol no es funcionario, no asignar categoría
        if ($id_rol != 2) $id_categoria = NULL;

        $this->Usuario_model->actualizar_rol($id_usuario, $id_rol, $id_categoria);
        $this->session->set_flashdata('exito', 'Usuario actualizado correctamente.');
        redirect('admin');
    }

    // ── Activar/desactivar usuario ──────────────────────────────
    public function toggle_usuario($id_usuario) {
        $usuario = $this->db->where('id_usuario', $id_usuario)->get('usuarios')->row();
        if ($usuario) {
            $nuevo_estado = $usuario->estado ? 0 : 1;
            $this->Usuario_model->cambiar_estado($id_usuario, $nuevo_estado);
            $msg = $nuevo_estado ? 'Usuario activado.' : 'Usuario desactivado.';
            $this->session->set_flashdata('exito', $msg);
        }
        redirect('admin');
    }

    public function asignar_reporte() {
    if ($this->input->method() !== 'post') redirect('admin');

    $id_detalle     = $this->input->post('id_detalle');
    $id_funcionario = $this->input->post('id_funcionario');

    if (empty($id_funcionario)) {
        redirect('admin');
        return;
    }

    $this->db->where('id_detalle', $id_detalle);
    $this->db->update('detalle_reportes', [
        'id_funcionario' => $id_funcionario
    ]);

    $this->session->set_flashdata('exito', 'Reporte asignado correctamente.');
    redirect('admin');
}

    public function actualizar_estado_reporte() {
        if ($this->input->method() !== 'post') redirect('admin');

        $id_detalle = $this->input->post('id_detalle');
        $estado_nuevo = $this->input->post('estado_nuevo');
        $estados_validos = ['pendiente', 'en_revision', 'en_proceso', 'resuelto', 'rechazado'];

        if (empty($id_detalle) || !in_array($estado_nuevo, $estados_validos, true)) {
            $this->session->set_flashdata('error', 'No se pudo actualizar el estado del reporte.');
            redirect('admin');
            return;
        }

        $reporte = $this->Reporte_model->obtener_detalle($id_detalle);
        if (!$reporte) {
            $this->session->set_flashdata('error', 'Reporte no encontrado.');
            redirect('admin');
            return;
        }

        if ($reporte->estado === $estado_nuevo) {
            $this->session->set_flashdata('exito', 'El reporte ya tenia ese estado.');
            redirect('admin');
            return;
        }

        $comentario = 'Estado actualizado desde el panel administrador.';
        $admin_id = $this->session->userdata('id_usuario');

        if ($this->Reporte_model->cambiar_estado($id_detalle, $estado_nuevo, $comentario, $admin_id)) {
            $this->session->set_flashdata('exito', 'Estado del reporte actualizado correctamente.');
        } else {
            $this->session->set_flashdata('error', 'No se pudo actualizar el estado del reporte.');
        }

        redirect('admin');
    }

}
