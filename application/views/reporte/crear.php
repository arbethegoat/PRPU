<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-flash d-flex align-items-center gap-2 mb-3">
          <i class="fa-solid fa-circle-exclamation"></i>
          <?= $this->session->flashdata('error') ?>
        </div>
      <?php endif; ?>

      <div class="card border-0 shadow-sm" style="border-radius:14px; overflow:hidden;">
        <!-- Encabezado -->
        <div class="p-3 px-4 text-white" style="background:var(--verde);">
          <h5 class="mb-0 fw-bold">
            <i class="fa-solid fa-circle-plus me-2" style="color:#ff9800;"></i>
            Reportar un problema urbano
          </h5>
          <small class="opacity-75">No necesitas cuenta para enviar un reporte</small>
        </div>

        <div class="card-body p-4">
          <?= form_open_multipart('reporte/guardar', ['id'=>'form-reporte']) ?>

          <!-- ══ Datos del problema ══ -->
          <p class="fw-semibold text-muted small text-uppercase mb-3">
            <i class="fa-solid fa-file-lines me-1"></i>Datos del problema
          </p>

          <div class="mb-3">
            <label class="form-label fw-semibold">
              Título <span class="text-danger">*</span>
            </label>
            <input type="text" name="titulo" class="form-control"
                   placeholder="Ej: Hueco en la calle principal del barrio"
                   value="<?= set_value('titulo') ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">
              Categoría <span class="text-danger">*</span>
            </label>
            <select name="id_categoria" class="form-select" required>
              <option value="">Selecciona una categoría</option>
              <?php foreach ($categorias as $cat): ?>
                <option value="<?= $cat->id_categoria ?>"
                  <?= set_select('id_categoria', $cat->id_categoria) ?>>
                  <?= htmlspecialchars($cat->nombre) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">
              Descripción <span class="text-danger">*</span>
            </label>
            <textarea name="descripcion" class="form-control" rows="4"
                      placeholder="Describe el problema con el mayor detalle posible..."
                      required><?= set_value('descripcion') ?></textarea>
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold">Foto del problema</label>
            <input type="file" name="foto" class="form-control"
                   accept=".jpg,.jpeg,.png,.webp">
            <div class="form-text">JPG, PNG o WebP — máximo 5 MB (opcional)</div>
          </div>

          <hr class="my-4">

          <!-- ══ Ubicación ══ -->
          <p class="fw-semibold text-muted small text-uppercase mb-3">
            <i class="fa-solid fa-location-dot me-1"></i>Ubicación del problema
          </p>

          <div class="mb-3">
            <label class="form-label fw-semibold">
              Dirección de referencia <span class="text-danger">*</span>
            </label>
            <input type="text" name="direccion_ref" id="direccion_ref" class="form-control"
                   placeholder="Ej: Cra 100 #50-20, frente al parque principal"
                   value="<?= set_value('direccion_ref') ?>">
            <div class="form-text">
              <i class="fa-solid fa-circle-info me-1"></i>
              Escribe la dirección <strong>o</strong> haz clic en el mapa para marcarla.
            </div>
          </div>

          <!-- Campos ocultos para coordenadas del mapa -->
          <input type="hidden" name="latitud"  id="latitud">
          <input type="hidden" name="longitud" id="longitud">

          <!-- Mapa Leaflet -->
          <div id="mapa-reporte" class="mb-1"></div>
          <div class="form-text mb-4">
            <i class="fa-solid fa-hand-pointer me-1"></i>
            Haz clic en el mapa para marcar la ubicación exacta (opcional si ya escribiste la dirección).
          </div>

          <hr class="my-4">

          <!-- ══ Datos del ciudadano (opcionales si no está logueado) ══ -->
          <?php if (!$this->session->userdata('id_usuario')): ?>
<hr class="my-4">
<p class="fw-semibold text-muted small text-uppercase mb-3">
    <i class="fa-solid fa-user me-1"></i>Tus datos
</p>
<p class="text-muted small mb-3">
    Para evitar reportes falsos, necesitamos al menos un dato de contacto:
</p>
<div class="row g-3 mb-4">
    <div class="col-sm-6">
        <label class="form-label fw-semibold small">
            Nombre <span class="text-danger">*</span>
        </label>
        <input type="text" name="nombre_anonimo" class="form-control"
               placeholder="Tu nombre completo" required
               value="<?= set_value('nombre_anonimo') ?>">
    </div>
    <div class="col-sm-6">
        <label class="form-label fw-semibold small">
            Teléfono o correo <span class="text-danger">*</span>
        </label>
        <input type="text" name="correo_anonimo" class="form-control"
               placeholder="Tu teléfono o correo" required
               value="<?= set_value('correo_anonimo') ?>">
    </div>
</div>
<?php endif; ?>


          <button type="submit" class="btn btn-verde w-100 fw-semibold py-2 fs-6">
            <i class="fa-solid fa-paper-plane me-2"></i>Enviar reporte
          </button>

          <?= form_close() ?>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
// ── Mapa Leaflet centrado en El Concejo, Apartadó ──
// Ajusta estas coordenadas si el centro no es exacto
const LAT_CONCEJO = 7.8886;
const LNG_CONCEJO = -76.6259;

const mapa = L.map('mapa-reporte').setView([LAT_CONCEJO, LNG_CONCEJO], 16);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a>',
    maxZoom: 19
}).addTo(mapa);

// Icono personalizado verde
const iconoVerde = L.divIcon({
    html: '<i class="fa-solid fa-location-dot fa-2x" style="color:#e65100;"></i>',
    className: '',
    iconSize: [24, 32],
    iconAnchor: [12, 32]
});

let marcador = null;

// Clic en mapa → pone marcador y guarda coordenadas
mapa.on('click', function(e) {
    const { lat, lng } = e.latlng;

    if (marcador) marcador.remove();
    marcador = L.marker([lat, lng], { icon: iconoVerde }).addTo(mapa);

    document.getElementById('latitud').value  = lat.toFixed(7);
    document.getElementById('longitud').value = lng.toFixed(7);

    // Geocodificación inversa con Nominatim (gratuito, sin API key)
    fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`)
        .then(r => r.json())
        .then(data => {
            const dir = data.display_name || `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
            document.getElementById('direccion_ref').value = dir;
            marcador.bindPopup(`<small><b>${dir}</b></small>`).openPopup();
        })
        .catch(() => {
            document.getElementById('direccion_ref').value = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
        });
});
// Corrige que el mapa no renderice bien al cargarse
setTimeout(() => mapa.invalidateSize(), 200);
</script> 

