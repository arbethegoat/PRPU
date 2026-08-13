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
      <?php if ($this->session->flashdata('exito')): ?>
        <div class="alert alert-success alert-flash d-flex align-items-center gap-2">
          <i class="fa-solid fa-circle-check"></i>
          <?= $this->session->flashdata('exito') ?>
        </div>
      <?php endif; ?>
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

<?php if ($this->session->flashdata('enlace_debug')): ?>
  <div class="alert alert-warning alert-flash small">
    <i class="fa-solid fa-link me-2"></i>
    <strong>Enlace de recuperación:</strong><br>
    <a href="<?= $this->session->flashdata('enlace_debug') ?>">
      Haz clic aquí para cambiar tu contraseña
    </a>
  </div>
<?php endif; ?>

      <div class="text-center mb-4">
        <i class="fa-solid fa-unlock-alt fa-2x mb-2" style="color:var(--verde);"></i>
        <h4 class="fw-bold">Recuperar contraseña</h4>
        <p class="text-muted small">Te enviaremos un enlace a tu correo registrado</p>
      </div>

      <div class="card shadow-sm border-0" style="border-radius:14px;">
        <div class="card-body p-4">
          <?= form_open('autenticacion/enviar_recuperacion') ?>
            <div class="mb-4">
              <label class="form-label fw-semibold">Correo electrónico</label>
              <div class="input-group">
                <span class="input-group-text">
                  <i class="fa-solid fa-envelope"></i>
                </span>
                <input type="email" name="correo" class="form-control"
                       placeholder="tu@correo.com" required autofocus>
              </div>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-verde btn-lg fw-semibold">
                <i class="fa-solid fa-paper-plane me-2"></i>Enviar enlace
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
