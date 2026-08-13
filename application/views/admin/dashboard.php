<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="container-fluid py-4">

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

  <h4 class="fw-bold mb-4">
    <i class="fa-solid fa-gear me-2" style="color:var(--verde);"></i>Panel Administrador
  </h4>

  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm text-center p-3" style="border-radius:12px;">
        <div class="fs-2 fw-bold" style="color:var(--verde);"><?= $total_reportes ?></div>
        <small class="text-muted">Total reportes</small>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm text-center p-3" style="border-radius:12px;">
        <div class="fs-2 fw-bold" style="color:#ff9800;"><?= $pendientes ?></div>
        <small class="text-muted">Pendientes</small>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm text-center p-3" style="border-radius:12px;">
        <div class="fs-2 fw-bold" style="color:#8e24aa;"><?= $en_proceso ?></div>
        <small class="text-muted">En proceso</small>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm text-center p-3" style="border-radius:12px;">
        <div class="fs-2 fw-bold" style="color:#43a047;"><?= $resueltos ?></div>
        <small class="text-muted">Resueltos</small>
      </div>
    </div>
  </div>

  <div class="row g-4">

    <div class="col-lg-8">
      <div class="card border-0 shadow-sm" style="border-radius:12px;">
        <div class="card-body p-0">
          <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0">
              <i class="fa-solid fa-list-check me-2" style="color:var(--verde);"></i>
              Todos los reportes
            </h6>
          </div>
          <div class="table-responsive">
            <table class="table table-hover mb-0 small align-middle">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>Titulo</th>
                  <th>Categoria</th>
                  <th>Estado</th>
                  <th>Cambiar estado</th>
                  <th>Asignar a</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($reportes)): ?>
                  <tr>
                    <td colspan="7" class="text-center text-muted py-3">No hay reportes</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($reportes as $r): ?>
                    <tr>
                      <td class="text-muted">#<?= $r->id_reporte ?></td>
                      <td><?= htmlspecialchars($r->titulo) ?></td>
                      <td>
                        <span class="badge rounded-pill"
                              style="background:<?= $r->color ?>20; color:<?= $r->color ?>;">
                          <?= htmlspecialchars($r->categoria) ?>
                        </span>
                      </td>
                      <td>
                        <span class="badge-estado badge-<?= $r->estado ?>">
                          <?= ucfirst(str_replace('_',' ',$r->estado)) ?>
                        </span>
                      </td>
                      <td>
                        <?= form_open('admin/actualizar_estado_reporte') ?>
                          <input type="hidden" name="id_detalle" value="<?= $r->id_detalle ?>">
                          <div class="d-flex gap-1">
                            <select name="estado_nuevo" class="form-select form-select-sm">
                              <option value="pendiente" <?= $r->estado == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                              <option value="en_revision" <?= $r->estado == 'en_revision' ? 'selected' : '' ?>>En revision</option>
                              <option value="en_proceso" <?= $r->estado == 'en_proceso' ? 'selected' : '' ?>>En proceso</option>
                              <option value="resuelto" <?= $r->estado == 'resuelto' ? 'selected' : '' ?>>Resuelto</option>
                              <option value="rechazado" <?= $r->estado == 'rechazado' ? 'selected' : '' ?>>Rechazado</option>
                            </select>
                            <button type="submit" class="btn btn-outline-success btn-sm px-2" title="Guardar estado">
                              <i class="fa-solid fa-floppy-disk"></i>
                            </button>
                          </div>
                        <?= form_close() ?>
                      </td>
                      <td>
                        <?= form_open('admin/asignar_reporte') ?>
                          <input type="hidden" name="id_detalle" value="<?= $r->id_detalle ?>">
                          <div class="d-flex gap-1">
                            <select name="id_funcionario" class="form-select form-select-sm">
                              <option value="">Sin asignar</option>
                              <?php foreach ($usuarios as $u): ?>
                                <?php if ($u->id_rol == 2 && $u->id_categoria_asignada == $r->id_categoria): ?>
                                  <option value="<?= $u->id_usuario ?>" <?= $r->id_funcionario == $u->id_usuario ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($u->nombre . ' ' . $u->apellido) ?>
                                  </option>
                                <?php endif; ?>
                              <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-verde btn-sm px-2" title="Asignar funcionario">
                              <i class="fa-solid fa-check"></i>
                            </button>
                          </div>
                        <?= form_close() ?>
                      </td>
                      <td>
                        <a href="<?= base_url('reporte/ver/' . $r->id_detalle) ?>"
                           class="btn btn-outline-secondary btn-sm">
                          <i class="fa-solid fa-eye"></i>
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card border-0 shadow-sm" style="border-radius:12px;">
        <div class="card-body p-0">
          <div class="p-3 border-bottom">
            <h6 class="fw-bold mb-0">
              <i class="fa-solid fa-users me-2" style="color:var(--verde);"></i>
              Gestion de usuarios
            </h6>
          </div>
          <div class="p-3">
            <?php foreach ($usuarios as $u): ?>
              <div class="card border-0 bg-light mb-2 p-3" style="border-radius:10px;">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <div class="fw-semibold small">
                      <?= htmlspecialchars($u->nombre . ' ' . $u->apellido) ?>
                      <?php if (!$u->estado): ?>
                        <span class="badge bg-danger ms-1">Inactivo</span>
                      <?php endif; ?>
                    </div>
                    <div class="text-muted" style="font-size:.75rem;">
                      <?= htmlspecialchars($u->correo) ?>
                    </div>
                    <?php if ($u->categoria_asignada): ?>
                      <div style="font-size:.75rem; color:var(--verde);">
                        <i class="fa-solid fa-briefcase me-1"></i><?= $u->categoria_asignada ?>
                      </div>
                    <?php endif; ?>
                  </div>
                  <a href="<?= base_url('admin/toggle_usuario/' . $u->id_usuario) ?>"
                     class="btn btn-sm <?= $u->estado ? 'btn-outline-danger' : 'btn-outline-success' ?>">
                    <i class="fa-solid fa-<?= $u->estado ? 'ban' : 'check' ?>"></i>
                  </a>
                </div>

                <?= form_open('admin/actualizar_usuario') ?>
                  <input type="hidden" name="id_usuario" value="<?= $u->id_usuario ?>">
                  <div class="row g-1 mt-2">
                    <div class="col-5">
                      <select name="id_rol" class="form-select form-select-sm" onchange="toggleCategoria(this)">
                        <option value="1" <?= $u->id_rol==1 ? 'selected':'' ?>>Ciudadano</option>
                        <option value="2" <?= $u->id_rol==2 ? 'selected':'' ?>>Funcionario</option>
                        <option value="3" <?= $u->id_rol==3 ? 'selected':'' ?>>Admin</option>
                      </select>
                    </div>
                    <div class="col-5 categoria-select" <?= $u->id_rol!=2 ? 'style="display:none;"':'' ?>>
                      <select name="id_categoria_asignada" class="form-select form-select-sm">
                        <option value="">Sin categoria</option>
                        <?php foreach ($categorias as $cat): ?>
                          <option value="<?= $cat->id_categoria ?>"
                            <?= $u->id_categoria_asignada == $cat->id_categoria ? 'selected':'' ?>>
                            <?= htmlspecialchars($cat->nombre) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="col-2">
                      <button type="submit" class="btn btn-verde btn-sm w-100">
                        <i class="fa-solid fa-floppy-disk"></i>
                      </button>
                    </div>
                  </div>
                <?= form_close() ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<script>
function toggleCategoria(select) {
    const contenedor = select.closest('.card').querySelector('.categoria-select');
    contenedor.style.display = select.value == 2 ? 'block' : 'none';
}
</script>
