<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-sm-10 col-md-7 col-lg-5">

      <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-flash">
          <i class="fa-solid fa-circle-exclamation me-2"></i>
          <?= $this->session->flashdata('error') ?>
        </div>
      <?php endif; ?>

      <div class="card border-0 shadow-sm" style="border-radius:14px; overflow:hidden;">
        <div class="p-3 text-white text-center" style="background:var(--verde);">
          <i class="fa-solid fa-user-plus fa-2x" style="color:#ff9800;"></i>
          <h6 class="mt-2 mb-0 fw-bold">Crear cuenta</h6>
        </div>
        <div class="card-body p-4">
          <h5 class="fw-bold mb-4">Regístrate</h5>

          <?php if (validation_errors()): ?>
            <div class="alert alert-danger alert-flash small">
              <?= validation_errors('<div><i class="fa-solid fa-xmark me-1"></i>','</div>') ?>
            </div>
          <?php endif; ?>

          <?= form_open('autenticacion/registrar') ?>
            <div class="row g-3">
              <div class="col-6">
                <label class="form-label fw-semibold small">Nombre <span class="text-danger">*</span></label>
                <input type="text" name="nombre" class="form-control"
                       value="<?= set_value('nombre') ?>" required>
              </div>
              <div class="col-6">
                <label class="form-label fw-semibold small">Apellido <span class="text-danger">*</span></label>
                <input type="text" name="apellido" class="form-control"
                       value="<?= set_value('apellido') ?>" required>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold small">Correo electrónico <span class="text-danger">*</span></label>
                <input type="email" name="correo" class="form-control"
                       value="<?= set_value('correo') ?>" required>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold small">Teléfono</label>
                <input type="tel" name="telefono" class="form-control"
                       value="<?= set_value('telefono') ?>" placeholder="Opcional">
              </div>
              <div class="col-6">
                <label class="form-label fw-semibold small">Contraseña <span class="text-danger">*</span></label>
                <input type="password" name="password" class="form-control"
                       placeholder="Mín. 8 caracteres" required>
              </div>
              <div class="col-6">
                <label class="form-label fw-semibold small">Confirmar <span class="text-danger">*</span></label>
                <input type="password" name="confirmar_password" class="form-control" required>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-verde w-100 fw-semibold py-2">
                  <i class="fa-solid fa-user-check me-2"></i>Crear cuenta
                </button>
              </div>
            </div>
          <?= form_close() ?>

          <hr class="my-3">
          <p class="text-center small mb-0">
            ¿Ya tienes cuenta?
            <a href="<?= base_url('autenticacion') ?>" style="color:var(--verde);">Inicia sesión</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
