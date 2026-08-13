<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <a href="<?= base_url('funcionario') ?>" class="btn btn-outline-secondary btn-sm mb-3">
        <i class="fa-solid fa-arrow-left me-1"></i>Volver a mis reportes
      </a>

      <?php if ($this->session->flashdata('exito')): ?>
        <div class="alert alert-success alert-flash">
          <i class="fa-solid fa-circle-check me-2"></i>
          <?= $this->session->flashdata('exito') ?>
        </div>
      <?php endif; ?>

      <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-flash">
          <i class="fa-solid fa-circle-exclamation me-2"></i>
          <?= $this->session->flashdata('error') ?>
        </div>
      <?php endif; ?>

      <!-- Detalle del reporte -->
      <div class="card border-0 shadow-sm mb-4" style="border-radius:14px; overflow:hidden;">
        <div class="p-4 text-white" style="background:var(--verde);">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <span class="badge-estado badge-<?= $reporte->estado ?> mb-2 d-inline-block">
                <?= ucfirst(str_replace('_',' ', $reporte->estado)) ?>
              </span>
              <h4 class="fw-bold mb-1"><?= htmlspecialchars($reporte->titulo) ?></h4>
              <small class="opacity-75">
                <i class="fa-solid fa-clock me-1"></i>
                <?= date('d/m/Y h:i a', strtotime($reporte->created_at)) ?>
              </small>
            </div>
            <span class="fs-4 fw-bold opacity-50">#<?= $reporte->id_reporte ?></span>
          </div>
        </div>
        <div class="card-body p-4">
          <span class="badge rounded-pill px-3 py-2 mb-3"
                style="background:<?= $reporte->color ?>20; color:<?= $reporte->color ?>;">
            <i class="fa-solid fa-<?= str_replace('fa-','',$reporte->icono) ?> me-1"></i>
            <?= htmlspecialchars($reporte->categoria) ?>
          </span>

          <p style="line-height:1.7;"><?= nl2br(htmlspecialchars($reporte->descripcion)) ?></p>

          <?php if ($reporte->foto_principal): ?>
            <img src="<?= base_url('assets/uploads/reportes/' . $reporte->foto_principal) ?>"
                 class="img-fluid rounded mb-3" style="max-height:300px; object-fit:cover; width:100%;">
          <?php endif; ?>

          <?php if ($reporte->direccion_ref): ?>
            <p class="text-muted small">
              <i class="fa-solid fa-location-dot me-1"></i>
              <?= htmlspecialchars($reporte->direccion_ref) ?>
            </p>
          <?php endif; ?>
        </div>
      </div>

      <!-- Historial de seguimientos -->
      <?php if (!empty($seguimientos)): ?>
        <div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
          <div class="card-body p-4">
            <h6 class="fw-bold mb-3">
              <i class="fa-solid fa-clock-rotate-left me-2" style="color:var(--verde);"></i>
              Historial de seguimientos
            </h6>
            <?php foreach ($seguimientos as $s): ?>
              <div class="d-flex gap-3 mb-3">
                <div class="text-center" style="min-width:40px;">
                  <i class="fa-solid fa-circle-check fa-lg" style="color:var(--verde);"></i>
                </div>
                <div class="flex-grow-1">
                  <div class="d-flex justify-content-between">
                    <span class="fw-semibold small"><?= htmlspecialchars($s->realizado_por_nombre) ?></span>
                    <small class="text-muted"><?= date('d/m/Y h:i a', strtotime($s->created_at)) ?></small>
                  </div>
                  <div class="small text-muted mb-1">
                    <span class="badge-estado badge-<?= $s->estado_anterior ?>" style="font-size:.65rem;">
                      <?= ucfirst(str_replace('_',' ',$s->estado_anterior)) ?>
                    </span>
                    <i class="fa-solid fa-arrow-right mx-1"></i>
                    <span class="badge-estado badge-<?= $s->estado_nuevo ?>" style="font-size:.65rem;">
                      <?= ucfirst(str_replace('_',' ',$s->estado_nuevo)) ?>
                    </span>
                  </div>
                  <p class="small mb-1"><?= nl2br(htmlspecialchars($s->comentario)) ?></p>
                  <?php if ($s->foto_evidencia): ?>
                    <img src="<?= base_url('assets/uploads/evidencias/' . $s->foto_evidencia) ?>"
                         class="img-fluid rounded mt-1" style="max-height:150px;">
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <!-- Formulario de seguimiento -->
      <?php if (!in_array($reporte->estado, ['resuelto', 'rechazado'])): ?>
        <div class="card border-0 shadow-sm" style="border-radius:14px;">
          <div class="card-body p-4">
            <h6 class="fw-bold mb-3">
              <i class="fa-solid fa-plus-circle me-2" style="color:var(--verde);"></i>
              Registrar seguimiento
            </h6>
            <?= form_open_multipart('funcionario/guardar_seguimiento') ?>
              <input type="hidden" name="id_detalle" value="<?= $reporte->id_detalle ?>">

              <div class="mb-3">
                <label class="form-label fw-semibold small">Nuevo estado</label>
                <select name="estado_nuevo" class="form-select" required>
                  <option value="en_revision"  <?= $reporte->estado=='en_revision'  ? 'selected':'' ?>>En revisión</option>
                  <option value="en_proceso"   <?= $reporte->estado=='en_proceso'   ? 'selected':'' ?>>En proceso</option>
                  <option value="resuelto">Resuelto</option>
                  <option value="rechazado">Rechazado</option>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold small">
                  Comentario <span class="text-danger">*</span>
                </label>
                <textarea name="comentario" class="form-control" rows="3"
                          placeholder="Describe el trabajo realizado o la novedad..." required></textarea>
              </div>

              <div class="mb-4">
                <label class="form-label fw-semibold small">Foto de evidencia (opcional)</label>
                <input type="file" name="foto_evidencia" class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">
              </div>

              <button type="submit" class="btn btn-verde w-100 fw-semibold py-2">
                <i class="fa-solid fa-paper-plane me-2"></i>Guardar seguimiento
              </button>
            <?= form_close() ?>
          </div>
        </div>
      <?php else: ?>
        <div class="alert alert-secondary text-center">
          <i class="fa-solid fa-lock me-2"></i>
          Este reporte está <strong><?= $reporte->estado ?></strong> y no admite más seguimientos.
        </div>
      <?php endif; ?>

    </div>
  </div>
</div>
