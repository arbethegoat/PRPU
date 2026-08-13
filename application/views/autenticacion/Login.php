<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-sm-10 col-md-6 col-lg-4">

      <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-flash d-flex align-items-center gap-2">
          <i class="fa-solid fa-circle-exclamation"></i>
          <?= $this->session->flashdata('error') ?>
        </div>
      <?php endif; ?>
      <?php if ($this->session->flashdata('exito')): ?>
        <div class="alert alert-success alert-flash d-flex align-items-center gap-2">
          <i class="fa-solid fa-circle-check"></i>
          <?= $this->session->flashdata('exito') ?>
        </div>
      <?php endif; ?>

      <div class="card border-0 shadow-sm" style="border-radius:14px; overflow:hidden;">
        <div class="p-3 text-white text-center" style="background:var(--verde);">
          <i class="fa-solid fa-map-location-dot fa-2x" style="color:#ff9800;"></i>
          <h6 class="mt-2 mb-0 fw-bold">PRPU El Concejo</h6>
          <small class="opacity-75">Plataforma de Reportes Urbanos</small>
        </div>
        <div class="card-body p-4">
          <h5 class="fw-bold mb-4">Iniciar sesión</h5>

          <?= form_open('autenticacion/login') ?>

            <div class="mb-3">
              <label class="form-label fw-semibold small">Correo electrónico</label>
              <input type="email" name="correo" class="form-control"
                     placeholder="tu@correo.com" required
                     value="<?= set_value('correo') ?>">
            </div>

            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label fw-semibold small mb-0">Contraseña</label>
                <a href="<?= base_url('autenticacion/recuperar') ?>"
                   class="small" style="color:var(--verde);">
                  ¿Olvidaste tu contraseña?
                </a>
              </div>
              <div class="input-group">
                <input type="password" name="password" id="password"
                       class="form-control" placeholder="••••••••" required>
                <button type="button" class="btn btn-outline-secondary"
                        onclick="togglePassword()">
                  <i class="fa-solid fa-eye" id="icono-ojo"></i>
                </button>
              </div>
            </div>

            <button type="submit" class="btn btn-verde w-100 fw-semibold py-2">
              <i class="fa-solid fa-right-to-bracket me-2"></i>Ingresar
            </button>

          <?= form_close() ?>

          <hr class="my-3">
          <p class="text-center small mb-0">
            ¿No tienes cuenta?
            <a href="<?= base_url('autenticacion/registro') ?>" style="color:var(--verde);">Regístrate</a>
          </p>
        </div>
      </div>

      <p class="text-center text-muted small mt-3">
        <i class="fa-solid fa-circle-info me-1"></i>
        No necesitas cuenta para
        <a href="<?= base_url('reporte/crear') ?>" style="color:var(--naranja-suave);">reportar un problema</a>
      </p>
    </div>
  </div>
</div>

<script>
function togglePassword() {
    const input  = document.getElementById('password');
    const icono  = document.getElementById('icono-ojo');
    const visible = input.type === 'text';
    input.type      = visible ? 'password' : 'text';
    icono.className = visible ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash';
}
</script>
