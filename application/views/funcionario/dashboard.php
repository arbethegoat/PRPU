<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="container py-4">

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

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold mb-1">
        <i class="fa-solid fa-briefcase me-2" style="color:var(--verde);"></i>
        Panel Funcionario
      </h4>
      <small class="text-muted">
        Bienvenido, <?= htmlspecialchars($this->session->userdata('nombre')) ?>.
        Estos son los reportes asignados a ti.
      </small>
    </div>
  </div>

  <?php if (empty($reportes)): ?>
    <div class="text-center py-5 text-muted">
      <i class="fa-solid fa-folder-open fa-3x mb-3 opacity-25"></i>
      <p class="mb-0">No tienes reportes asignados por el momento.</p>
    </div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($reportes as $r): ?>
        <div class="col-sm-6 col-lg-4">
          <div class="card card-reporte h-100 p-3">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <span class="badge-estado badge-<?= $r->estado ?>">
                <?= ucfirst(str_replace('_',' ', $r->estado)) ?>
              </span>
              <small class="text-muted">#<?= $r->id_reporte ?></small>
            </div>
            <h6 class="fw-bold mb-1"><?= htmlspecialchars($r->titulo) ?></h6>
            <p class="text-muted small mb-3" style="line-height:1.4;">
              <?= htmlspecialchars(mb_strimwidth($r->descripcion, 0, 80, '…')) ?>
            </p>
            <div class="d-flex justify-content-between align-items-center mt-auto small text-muted">
              <span>
                <i class="fa-solid fa-<?= str_replace('fa-','',$r->icono) ?> me-1"
                   style="color:<?= $r->color ?>;"></i>
                <?= htmlspecialchars($r->categoria) ?>
              </span>
              <?php if ($r->direccion_ref): ?>
                <span>
                  <i class="fa-solid fa-location-dot me-1"></i>
                  <?= htmlspecialchars(mb_strimwidth($r->direccion_ref, 0, 22, '…')) ?>
                </span>
              <?php endif; ?>
            </div>
            <a href="<?= base_url('funcionario/ver/' . $r->id_detalle) ?>"
               class="btn btn-verde btn-sm mt-3">
              <i class="fa-solid fa-eye me-1"></i>Ver y gestionar
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>
