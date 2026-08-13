<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inicio extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Reporte_model', 'Categoria_model']);
    }

    public function index() {
        $logueado      = (bool)$this->session->userdata('id_usuario');
        $solo_resueltos = !$logueado;

        $filtros = [
            'id_categoria' => $this->input->get('categoria'),
            'estado'       => $this->input->get('estado'),
        ];

        // Visitantes solo pueden ver resueltos aunque intenten filtrar otro estado
        if ($solo_resueltos) {
            $filtros['estado'] = 'resuelto';
        }

        $data = [
            'titulo'     => 'Reportes ciudadanos',
            'reportes'   => $this->Reporte_model->listar($filtros, $solo_resueltos),
            'categorias' => $this->Categoria_model->obtener_activas(),
            'filtros'    => $filtros,
            'logueado'   => $logueado,
        ];

        $this->load->view('plantilla/cabeza', $data);
        $this->load->view('inicio', $data);
        $this->load->view('plantilla/pie');
    }
}
 