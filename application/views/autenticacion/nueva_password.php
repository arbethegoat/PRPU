<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">

      <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-flash d-flex align-items-center gap-2">
          <i class="fa-solid fa-circle-exclamation"></i>
          <?= $this->session->flashdata('error') ?>
        </div>
      <?php endif; ?>

      <div class="text-center mb-4">
        <i class="fa-solid fa-key fa-2x mb-2" style="color:var(--verde);"></i>
        <h4 class="fw-bold">Nueva contraseña</h4>
        <p class="text-muted small">Ingresa tu nueva contraseña</p>
      </div>

      <div class="card shadow-sm border-0" style="border-radius:14px;">
        <div class="card-body p-4">
          <?= form_open('autenticacion/guardar_password/' . $token) ?>
            <div class="mb-3">
              <label class="form-label fw-semibold">Nueva contraseña</label>
              <div class="input-group">
                <input type="password" name="password" id="pass1"
                       class="form-control" placeholder="Mínimo 8 caracteres"
                       required minlength="8">
                <button type="button" class="btn btn-outline-secondary"
                        onclick="toggle('pass1','ojo1')">
                  <i class="fa-solid fa-eye" id="ojo1"></i>
                </button>
              </div>
            </div>
            <div class="mb-4">
              <label class="form-label fw-semibold">Confirmar contraseña</label>
              <div class="input-group">
                <input type="password" name="password2" id="pass2"
                       class="form-control" placeholder="Repite tu contraseña" required>
                <button type="button" class="btn btn-outline-secondary"
                        onclick="toggle('pass2','ojo2')">
                  <i class="fa-solid fa-eye" id="ojo2"></i>
                </button>
              </div>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-verde btn-lg fw-semibold">
                <i class="fa-solid fa-floppy-disk me-2"></i>Guardar contraseña
              </button>
            </div>
          <?= form_close() ?>
        </div>
      </div>

      <p class="text-center mt-3">
        <a href="<?= base_url('autenticacion') ?>" class="text-muted small">
          <i class="fa-solid fa-arrow-left me-1"></i>Volver al inicio de sesión
        </a>
      </p>

    </div>
  </div>
</div>

<script>
function toggle(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icono = document.getElementById(iconId);
    const visible = input.type === 'text';
    input.type      = visible ? 'password' : 'text';
    icono.className = visible ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash';
}
</script>
