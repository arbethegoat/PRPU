<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <?php if ($this->session->flashdata('exito')): ?>
        <div class="alert alert-success alert-flash d-flex align-items-center gap-2">
          <i class="fa-solid fa-circle-check fa-lg"></i>
          <?= $this->session->flashdata('exito') ?>
        </div>
      <?php endif; ?>

      <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-flash d-flex align-items-center gap-2">
          <i class="fa-solid fa-circle-exclamation fa-lg"></i>
          <?= $this->session->flashdata('error') ?>
        </div>
      <?php endif; ?>

      <a href="<?= base_url('inicio') ?>" class="btn btn-outline-secondary btn-sm mb-3">
        <i class="fa-solid fa-arrow-left me-1"></i>Volver a reportes
      </a>

      <div class="card border-0 shadow-sm mb-4" style="border-radius:14px; overflow:hidden;">
        <div class="p-4 text-white" style="background:var(--verde);">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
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
            <?php if (!empty($reporte->direccion_ref) || (!empty($reporte->latitud) && !empty($reporte->longitud))): ?>
              <div class="text-end">
                <i class="fa-solid fa-map-location-dot fa-lg" style="color:#ff9800;"></i>
                <p class="mb-0">
                  <?= !empty($reporte->direccion_ref) ? htmlspecialchars($reporte->direccion_ref) : 'Ubicacion marcada en el mapa' ?>
                </p>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <div class="card-body p-4" style="background:#fff;">
          <?php if ($this->session->userdata('id_rol') == 3): ?>
            <div class="alert alert-light border d-flex align-items-center gap-2 mb-3">
              <i class="fa-solid fa-user-shield" style="color:var(--verde);"></i>
              <span>
                <strong>Reportado por:</strong>
                <?= htmlspecialchars($reporte->reportado_por) ?>
                <?php if (!empty($reporte->correo_anonimo)): ?>
                  <br>
                  <strong>Contacto:</strong>
                  <?= htmlspecialchars($reporte->correo_anonimo) ?>
                <?php endif; ?>
              </span>
            </div>
          <?php endif; ?>

          <p class="mb-3">
            <i class="fa-solid fa-tags me-1"></i>
            <strong>Categoria:</strong> <?= htmlspecialchars($reporte->categoria) ?>
          </p>

          <div class="mb-3">
            <h5 class="fw-bold">Descripcion</h5>
            <p class="mb-0"><?= nl2br(htmlspecialchars($reporte->descripcion)) ?></p>
          </div>

          <?php if ($reporte->foto_principal): ?>
            <div class="mt-4">
              <h5 class="fw-bold">Foto adjunta</h5>
              <img src="<?= base_url('assets/uploads/reportes/' . $reporte->foto_principal) ?>" alt="Foto del reporte" class="img-fluid rounded shadow-sm">
            </div>
          <?php endif; ?>
        </div>
      </div>

      <?php if ($reporte->estado === 'resuelto'): ?>
        <div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
          <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
              <div>
                <h5 class="fw-bold mb-1">Valorar solucion</h5>
                <p class="text-muted small mb-0">Cuentanos como fue el trabajo realizado. El comentario es opcional.</p>
              </div>
              <?php if (!empty($resumen) && (int)$resumen->total > 0): ?>
                <?php $promedio = (int)round($resumen->promedio); ?>
                <div class="text-end small">
                  <div class="valoracion-estrellas"><?= str_repeat('★', $promedio) . str_repeat('☆', 5 - $promedio) ?></div>
                  <span class="text-muted"><?= number_format($resumen->promedio, 1) ?>/5 en <?= (int)$resumen->total ?> valoracion(es)</span>
                </div>
              <?php endif; ?>
            </div>

            <?= form_open('reporte/valorar/' . $reporte->id_detalle) ?>
              <label class="form-label fw-semibold">Calificacion</label>
              <div class="rating-stars mb-3" aria-label="Calificacion de 0 a 5 estrellas">
                <?php for ($i = 5; $i >= 1; $i--): ?>
                  <input type="radio" name="calificacion" id="star<?= $i ?>" value="<?= $i ?>">
                  <label for="star<?= $i ?>" title="<?= $i ?> estrella(s)"><i class="fa-solid fa-star"></i></label>
                <?php endfor; ?>
                <input type="radio" name="calificacion" id="star0" value="0">
                <label for="star0" title="0 estrellas"><i class="fa-regular fa-circle"></i></label>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Comentario opcional</label>
                <textarea name="comentario" class="form-control" rows="3" maxlength="800" placeholder="Si quieres, justifica tu calificacion..."></textarea>
              </div>

              <button type="submit" class="btn btn-verde fw-semibold">
                <i class="fa-solid fa-paper-plane me-1"></i>Enviar valoracion
              </button>
            <?= form_close() ?>
          </div>
        </div>

        <?php if (!empty($valoraciones)): ?>
          <div class="card border-0 shadow-sm" style="border-radius:14px;">
            <div class="card-body p-4">
              <h5 class="fw-bold mb-3">Opiniones recibidas</h5>
              <?php foreach ($valoraciones as $v): ?>
                <div class="border-bottom pb-3 mb-3">
                  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <strong><?= htmlspecialchars($v->autor) ?></strong>
                    <small class="text-muted"><?= date('d/m/Y h:i a', strtotime($v->created_at)) ?></small>
                  </div>
                  <div class="valoracion-estrellas small my-1">
                    <?= str_repeat('★', (int)$v->calificacion) . str_repeat('☆', 5 - (int)$v->calificacion) ?>
                  </div>
                  <?php if (!empty($v->comentario)): ?>
                    <p class="mb-0 text-muted"><?= nl2br(htmlspecialchars($v->comentario)) ?></p>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      <?php endif; ?>

    </div>
  </div>
</div>
