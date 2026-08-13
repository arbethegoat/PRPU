<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Autenticacion extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Usuario_model');
    }

    // ── Vista de login ──────────────────────────────────────────
    public function index() {
        if ($this->session->userdata('id_usuario')) {
            $this->_redirigir_por_rol($this->session->userdata('id_rol'));
            return;
        }
        $this->load->view('plantilla/cabeza', ['titulo' => 'Iniciar sesión']);
        $this->load->view('autenticacion/login');
        $this->load->view('plantilla/pie');
    }

    // ── Procesa el login ────────────────────────────────────────
    public function login() {
        if ($this->input->method() !== 'post') redirect('autenticacion');

        $correo = $this->security->xss_clean($this->input->post('correo'));
        $pass   = $this->input->post('password');
        $usuario = $this->Usuario_model->buscar_por_correo($correo);

        if ($usuario && password_verify($pass, $usuario->password_hash)) {
            $this->session->set_userdata([
                'id_usuario' => $usuario->id_usuario,
                'nombre'     => $usuario->nombre,
                'apellido'   => $usuario->apellido,
                'correo'     => $usuario->correo,
                'id_rol'     => $usuario->id_rol,
            ]);
            $this->_redirigir_por_rol($usuario->id_rol);
        } else {
            $this->session->set_flashdata('error', 'Correo o contraseña incorrectos.');
            redirect('autenticacion');
        }
    }

    // ── Vista de registro ───────────────────────────────────────
    public function registro() {
        if ($this->session->userdata('id_usuario')) {
            $this->_redirigir_por_rol($this->session->userdata('id_rol'));
            return;
        }
        $this->load->view('plantilla/cabeza', ['titulo' => 'Registrarse']);
        $this->load->view('autenticacion/registro');
        $this->load->view('plantilla/pie');
    }

    // ── Procesa el registro ─────────────────────────────────────
    public function registrar() {
        if ($this->input->method() !== 'post') redirect('autenticacion/registro');

        $this->form_validation->set_rules('nombre',   'Nombre',   'required|trim|max_length[100]');
        $this->form_validation->set_rules('apellido', 'Apellido', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('correo',   'Correo',   'required|trim|valid_email|max_length[150]');
        $this->form_validation->set_rules('telefono', 'Teléfono', 'trim|max_length[20]');
        $this->form_validation->set_rules('password', 'Contraseña', 'required|min_length[8]');
        $this->form_validation->set_rules('confirmar_password', 'Confirmar contraseña',
            'required|matches[password]');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('plantilla/cabeza', ['titulo' => 'Registrarse']);
            $this->load->view('autenticacion/registro');
            $this->load->view('plantilla/pie');
            return;
        }

        $correo = $this->input->post('correo');

        if ($this->Usuario_model->correo_existe($correo)) {
            $this->session->set_flashdata('error', 'Ese correo ya está registrado.');
            redirect('autenticacion/registro');
            return;
        }

        $datos = [
            'id_rol'        => 1,
            'nombre'        => $this->input->post('nombre'),
            'apellido'      => $this->input->post('apellido'),
            'correo'        => $correo,
            'telefono'      => $this->input->post('telefono'),
            'password_hash' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
        ];

        if ($this->Usuario_model->registrar($datos)) {
            $this->session->set_flashdata('exito', '¡Registro exitoso! Ya puedes iniciar sesión.');
            redirect('autenticacion');
        } else {
            $this->session->set_flashdata('error', 'Error al registrar. Intenta de nuevo.');
            redirect('autenticacion/registro');
        }
    }

    // ── Cierre de sesión ────────────────────────────────────────
    public function cerrar_sesion() {
        $this->session->sess_destroy();
        redirect('autenticacion');
    }

    // ── Vista de recuperación ───────────────────────────────────
    public function recuperar() {
        $this->load->view('plantilla/cabeza', ['titulo' => 'Recuperar contraseña']);
        $this->load->view('autenticacion/recuperar');
        $this->load->view('plantilla/pie');
    }

    // ── Procesa el formulario de recuperación ───────────────────
    public function enviar_recuperacion() {
        if ($this->input->method() !== 'post') {
            redirect('autenticacion/recuperar');
            return;
        }

        $correo = $this->input->post('correo');

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('error', 'Ingresa un correo válido.');
            redirect('autenticacion/recuperar');
            return;
        }

        $usuario = $this->Usuario_model->buscar_por_correo($correo);

        if ($usuario) {
            $token = bin2hex(random_bytes(32));
            $this->Usuario_model->guardar_token($correo, $token);
            $this->session->set_flashdata('enlace_debug',
                base_url('autenticacion/nueva_password/' . $token));
        }

        $this->session->set_flashdata('exito',
            'Si ese correo está registrado recibirás un enlace en breve.');

        redirect('autenticacion/recuperar');
    }

    // ── Vista nueva contraseña ───────────────────────────────────
    public function nueva_password($token = NULL) {
        if (!$token) {
            redirect('autenticacion/recuperar');
            return;
        }

        $usuario = $this->Usuario_model->buscar_por_token($token);

        if (!$usuario) {
            $this->session->set_flashdata('error', 'El enlace es inválido o ya expiró.');
            redirect('autenticacion/recuperar');
            return;
        }

        $data = [
            'titulo' => 'Nueva contraseña',
            'token'  => $token,
        ];
        $this->load->view('plantilla/cabeza', $data);
        $this->load->view('autenticacion/nueva_password', $data);
        $this->load->view('plantilla/pie');
    }

    // ── Guarda la nueva contraseña ───────────────────────────────
    public function guardar_password($token = NULL) {
        if (!$token) {
            redirect('autenticacion/recuperar');
            return;
        }

        $usuario = $this->Usuario_model->buscar_por_token($token);

        if (!$usuario) {
            $this->session->set_flashdata('error', 'El enlace es inválido o ya expiró.');
            redirect('autenticacion/recuperar');
            return;
        }

        $pass  = $this->input->post('password');
        $pass2 = $this->input->post('password2');

        if (strlen($pass) < 8 || $pass !== $pass2) {
            $this->session->set_flashdata('error',
                'Las contraseñas no coinciden o tienen menos de 8 caracteres.');
            redirect('autenticacion/nueva_password/' . $token);
            return;
        }

        $this->Usuario_model->actualizar_password($usuario->id_usuario, $pass);
        $this->session->set_flashdata('exito', '¡Contraseña actualizada! Ya puedes iniciar sesión.');
        redirect('autenticacion');
    }

    // ── Redirige según el rol del usuario ────────────────────────
    private function _redirigir_por_rol($id_rol) {
        switch ((int)$id_rol) {
            case 3: redirect('admin');       break;
            case 2: redirect('funcionario'); break;
            default: redirect('inicio');     break;
        }
    }
}
 