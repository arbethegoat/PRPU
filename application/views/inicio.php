<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="container py-4">

  <?php if ($this->session->flashdata('exito')): ?>
    <div class="alert alert-success alert-flash d-flex align-items-center gap-2">
      <i class="fa-solid fa-circle-check fa-lg"></i>
      <?= $this->session->flashdata('exito') ?>
    </div>
  <?php endif; ?>

  <?php if (!$logueado): ?>
    <div class="alert alert-flash d-flex align-items-center gap-2 mb-4"
         style="background:#fff3e0; color:#e65100; border-left:4px solid #f57c00;">
      <i class="fa-solid fa-lock fa-lg"></i>
      <span>
        Estas viendo los reportes <strong>resueltos</strong>.
        <a href="<?= base_url('autenticacion') ?>" style="color:var(--verde);">Inicia sesion</a>
        para ver todos los reportes y comentar.
      </span>
    </div>
  <?php endif; ?>

  <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
    <div>
      <h4 class="fw-bold mb-1">
        <i class="fa-solid fa-list-check me-2" style="color:var(--verde);"></i>Reportes ciudadanos
      </h4>
      <small class="text-muted"><?= count($reportes) ?> reporte(s) encontrado(s)</small>
    </div>
    <a href="<?= base_url('reporte/crear') ?>" class="btn btn-verde px-3 fw-semibold">
      <i class="fa-solid fa-plus me-1"></i>Reportar problema
    </a>
  </div>

  <?php if ($logueado): ?>
  <div class="filtros-panel mb-4">
    <?= form_open('inicio', ['method'=>'get', 'id'=>'form-filtros']) ?>
      <div class="row g-2 align-items-end">
        <div class="col-sm-4">
          <label class="form-label small fw-semibold mb-1">Categoria</label>
          <select name="categoria" class="form-select form-select-sm">
            <option value="">Todas</option>
            <?php foreach ($categorias as $cat): ?>
              <option value="<?= $cat->id_categoria ?>"
                <?= ($filtros['id_categoria'] == $cat->id_categoria) ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat->nombre) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-sm-3">
          <label class="form-label small fw-semibold mb-1">Estado</label>
          <select name="estado" class="form-select form-select-sm">
            <option value="">Todos</option>
            <option value="pendiente"   <?= $filtros['estado']=='pendiente'   ? 'selected':'' ?>>Pendiente</option>
            <option value="en_revision" <?= $filtros['estado']=='en_revision' ? 'selected':'' ?>>En revision</option>
            <option value="en_proceso"  <?= $filtros['estado']=='en_proceso'  ? 'selected':'' ?>>En proceso</option>
            <option value="resuelto"    <?= $filtros['estado']=='resuelto'    ? 'selected':'' ?>>Resuelto</option>
            <option value="rechazado"   <?= $filtros['estado']=='rechazado'   ? 'selected':'' ?>>Rechazado</option>
          </select>
        </div>
        <div class="col-auto d-flex gap-2">
          <button type="submit" class="btn btn-verde btn-sm px-3">
            <i class="fa-solid fa-magnifying-glass me-1"></i>Filtrar
          </button>
          <a href="<?= base_url('inicio') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-xmark"></i>
          </a>
        </div>
      </div>
    <?= form_close() ?>
  </div>
  <?php endif; ?>

  <?php if (empty($reportes)): ?>
    <div class="text-center py-5 text-muted">
      <i class="fa-solid fa-folder-open fa-3x mb-3 opacity-25"></i>
      <p class="mb-0">No se encontraron reportes.</p>
    </div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($reportes as $r): ?>
        <div class="col-sm-6 col-lg-4">
          <a href="<?= base_url('reporte/ver/' . $r->id_detalle) ?>" class="card card-reporte h-100 d-block">
            <div class="reporte-status-line estado-<?= $r->estado ?>"></div>
            <?php if (!empty($r->foto_principal)): ?>
              <img src="<?= base_url('assets/uploads/reportes/' . $r->foto_principal) ?>" alt="Foto del reporte" class="reporte-thumb">
            <?php endif; ?>
            <div class="p-3 d-flex flex-column h-100">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="badge-estado badge-<?= $r->estado ?>">
                  <?= ucfirst(str_replace('_',' ',$r->estado)) ?>
                </span>
                <small class="text-muted">#<?= $r->id_reporte ?></small>
              </div>
              <h6 class="fw-bold mb-1"><?= htmlspecialchars($r->titulo) ?></h6>
              <p class="text-muted small mb-3" style="line-height:1.4;">
                <?= htmlspecialchars(mb_strimwidth($r->descripcion, 0, 80, '...')) ?>
              </p>
              <div class="d-flex align-items-center text-muted small mb-2">
                <i class="fa-solid fa-clock me-2"></i>
                <?= date('d/m/Y h:i a', strtotime($r->created_at)) ?>
              </div>
              <div class="d-flex justify-content-between align-items-center mt-auto small text-muted gap-3">
                <div class="reporte-meta">
                  <i class="fa-solid fa-<?= str_replace('fa-','',$r->icono) ?>" style="color:<?= $r->color ?>;"></i>
                  <span><?= htmlspecialchars($r->categoria) ?></span>
                </div>
                <?php if ($r->direccion_ref): ?>
                  <div class="reporte-meta text-end">
                    <i class="fa-solid fa-location-dot"></i>
                    <span><?= htmlspecialchars(mb_strimwidth($r->direccion_ref, 0, 24, '...')) ?></span>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>
