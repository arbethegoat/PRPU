<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reporte extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Reporte_model', 'Categoria_model']);
        $this->load->library('upload');
    }

    public function crear() {
        $data = [
            'titulo'     => 'Reportar problema',
            'categorias' => $this->Categoria_model->obtener_activas(),
        ];
        $this->load->view('plantilla/cabeza', $data);
        $this->load->view('reporte/crear', $data);
        $this->load->view('plantilla/pie');
    }

    public function guardar() {
        if ($this->input->method() !== 'post') redirect('reporte/crear');

        $this->form_validation->set_rules('titulo',      'Título',      'required|trim|max_length[150]');
        $this->form_validation->set_rules('id_categoria','Categoría',   'required|integer');
        $this->form_validation->set_rules('descripcion', 'Descripción', 'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $data = [
                'titulo'     => 'Reportar problema',
                'categorias' => $this->Categoria_model->obtener_activas(),
            ];
            $this->load->view('plantilla/cabeza', $data);
            $this->load->view('reporte/crear', $data);
            $this->load->view('plantilla/pie');
            return;
        }

        // Validar que exista dirección o coordenadas
        $lat = $this->input->post('latitud');
        $lng = $this->input->post('longitud');
        $dir = trim($this->input->post('direccion_ref'));

        if (empty($dir) && (empty($lat) || empty($lng))) {
            $this->session->set_flashdata('error', 'Debes escribir la dirección o marcar la ubicación en el mapa.');
            redirect('reporte/crear');
            return;
        }

        // Subida de foto (opcional)
        $foto = NULL;
        if (!empty($_FILES['foto']['name'])) {
            $ruta = FCPATH . 'assets/uploads/reportes/';
            if (!is_dir($ruta)) mkdir($ruta, 0755, true);

            $this->upload->initialize([
                'upload_path'   => $ruta,
                'allowed_types' => 'jpg|jpeg|png|webp',
                'max_size'      => 5120,
                'encrypt_name'  => TRUE,
            ]);

            if ($this->upload->do_upload('foto')) {
                $foto = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error', 'Error al subir la foto: ' . $this->upload->display_errors('', ''));
                redirect('reporte/crear');
                return;
            }
        }

        $maestro = [
            'id_usuario'     => $this->session->userdata('id_usuario') ?: NULL,
            'nombre_anonimo' => $this->input->post('nombre_anonimo') ?: NULL,
            'correo_anonimo' => $this->input->post('correo_anonimo') ?: NULL,
            'latitud'        => $lat ?: NULL,
            'longitud'       => $lng ?: NULL,
            'direccion_ref'  => $dir ?: NULL,
        ];

        $detalle = [
            'id_categoria'   => (int)$this->input->post('id_categoria'),
            'titulo'         => $this->input->post('titulo'),
            'descripcion'    => $this->input->post('descripcion'),
            'foto_principal' => $foto,
        ];

        $id = $this->Reporte_model->crear($maestro, $detalle);

        if ($id) {
            $this->session->set_flashdata('exito', "¡Reporte enviado! Número de radicado: #$id");
            redirect('inicio');
        } else {
            $this->session->set_flashdata('error', 'Error al guardar el reporte. Intenta de nuevo.');
            redirect('reporte/crear');
        }
        // Si no está logueado, exigir datos de contacto
if (!$this->session->userdata('id_usuario')) {
    $this->form_validation->set_rules('nombre_anonimo', 'Nombre',            'required|trim|max_length[100]');
    $this->form_validation->set_rules('correo_anonimo', 'Teléfono o correo', 'required|trim|max_length[150]');
} 
    }
    // ── Ver detalle de un reporte ───────────────────────────
public function ver($id = NULL) {
    if (!$id) redirect('inicio');

    $reporte = $this->Reporte_model->obtener_detalle($id);

    if (!$reporte) {
        $this->session->set_flashdata('error', 'Reporte no encontrado.');
        redirect('inicio');
        return;
    }

    // Control de acceso: no logueado solo ve resueltos
    if (!$this->session->userdata('id_usuario') && $reporte->estado !== 'resuelto') {
        $this->session->set_flashdata('error', 'Debes iniciar sesión para ver este reporte.');
        redirect('autenticacion');
        return;
    }

    $data = [
        'titulo'       => $reporte->titulo,
        'reporte'      => $reporte,
        'valoraciones' => $this->Reporte_model->valoraciones($id),
        'resumen'      => $this->Reporte_model->resumen_valoraciones($id),
    ];

    $this->load->view('plantilla/cabeza', $data);
    $this->load->view('reporte/ver', $data);
    $this->load->view('plantilla/pie');
}

public function valorar($id = NULL) {
    if ($this->input->method() !== 'post' || !$id) redirect('inicio');

    $reporte = $this->Reporte_model->obtener_detalle($id);
    if (!$reporte || $reporte->estado !== 'resuelto') {
        $this->session->set_flashdata('error', 'Solo se pueden valorar reportes resueltos.');
        redirect('reporte/ver/' . (int)$id);
        return;
    }

    $calificacion = $this->input->post('calificacion');
    $comentario = trim($this->input->post('comentario'));

    if ($calificacion === NULL || $calificacion === '' || !is_numeric($calificacion) || $calificacion < 0 || $calificacion > 5) {
        $this->session->set_flashdata('error', 'Selecciona una calificacion de 0 a 5 estrellas.');
        redirect('reporte/ver/' . (int)$id);
        return;
    }

    $ok = $this->Reporte_model->crear_valoracion(
        $id,
        $this->session->userdata('id_usuario') ?: NULL,
        $calificacion,
        $comentario
    );

    $this->session->set_flashdata($ok ? 'exito' : 'error', $ok ? 'Gracias por valorar la solucion del reporte.' : 'No se pudo guardar la valoracion.');
    redirect('reporte/ver/' . (int)$id);
}
}

