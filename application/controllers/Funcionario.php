<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Funcionario extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('id_usuario') || $this->session->userdata('id_rol') != 2) {
            redirect('autenticacion');
        }
        $this->load->model(['Reporte_model', 'Categoria_model']);
        $this->load->library('upload');
    }

    // ── Dashboard ───────────────────────────────────────────────
    public function index() {
        $id_funcionario = $this->session->userdata('id_usuario');

        $data = [
            'titulo'    => 'Panel Funcionario',
            'reportes'  => $this->Reporte_model->listar_por_funcionario($id_funcionario),
        ];

        $this->load->view('plantilla/cabeza', $data);
        $this->load->view('funcionario/dashboard', $data);
        $this->load->view('plantilla/pie');
    }

    // ── Ver detalle y seguimientos ──────────────────────────────
    public function ver($id_detalle = NULL) {
        if (!$id_detalle) redirect('funcionario');

        $id_funcionario = $this->session->userdata('id_usuario');
        $reporte = $this->Reporte_model->obtener_detalle($id_detalle);

        // Verificar que el reporte le pertenece
        if (!$reporte || $reporte->id_funcionario != $id_funcionario) {
            $this->session->set_flashdata('error', 'No tienes acceso a este reporte.');
            redirect('funcionario');
            return;
        }

        $data = [
            'titulo'       => $reporte->titulo,
            'reporte'      => $reporte,
            'seguimientos' => $this->Reporte_model->seguimientos($id_detalle),
        ];

        $this->load->view('plantilla/cabeza', $data);
        $this->load->view('funcionario/ver_reporte', $data);
        $this->load->view('plantilla/pie');
    }

    // ── Guardar seguimiento ─────────────────────────────────────
    public function guardar_seguimiento() {
        if ($this->input->method() !== 'post') redirect('funcionario');

        $id_detalle     = $this->input->post('id_detalle');
        $estado_nuevo   = $this->input->post('estado_nuevo');
        $comentario     = $this->input->post('comentario');
        $id_funcionario = $this->session->userdata('id_usuario');

        if (empty($comentario)) {
            $this->session->set_flashdata('error', 'El comentario es obligatorio.');
            redirect('funcionario/ver/' . $id_detalle);
            return;
        }

        // Subir foto de evidencia (opcional)
        $foto = NULL;
        if (!empty($_FILES['foto_evidencia']['name'])) {
            $ruta = FCPATH . 'assets/uploads/evidencias/';
            if (!is_dir($ruta)) mkdir($ruta, 0755, true);

            $this->upload->initialize([
                'upload_path'   => $ruta,
                'allowed_types' => 'jpg|jpeg|png|webp',
                'max_size'      => 5120,
                'encrypt_name'  => TRUE,
            ]);

            if ($this->upload->do_upload('foto_evidencia')) {
                $foto = $this->upload->data('file_name');
            }
        }

        $this->Reporte_model->cambiar_estado(
            $id_detalle, $estado_nuevo, $comentario, $id_funcionario, $foto
        );

        $this->session->set_flashdata('exito', 'Seguimiento registrado correctamente.');
        redirect('funcionario/ver/' . $id_detalle);
    }
} 