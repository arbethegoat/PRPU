<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($titulo) ? htmlspecialchars($titulo) . ' | PRPU El Concejo' : 'PRPU El Concejo' ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        :root {
            --verde:        #2e7d32;
            --verde-oscuro: #1b5e20;
            --verde-claro:  #43a047;
            --naranja:      #e65100;
            --naranja-suave:#f57c00;
            --fondo:        #f4f6f4;
        }

        * { font-family: 'Inter', sans-serif; }
        body { background: var(--fondo); }

        .navbar-prpu {
            background-color: var(--verde);
            box-shadow: 0 2px 10px rgba(0,0,0,.2);
        }
        .navbar-prpu .navbar-brand {
            color: #fff !important;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: .3px;
        }
        .navbar-prpu .nav-link {
            color: rgba(255,255,255,.88) !important;
            font-size: .875rem;
            padding: .5rem .75rem;
            border-radius: 6px;
            transition: background .2s;
            display: flex;
            align-items: center;
            gap: .45rem;
        }
        .navbar-prpu .nav-link:hover { background: rgba(255,255,255,.12); }
        .navbar-prpu .nav-link i { width: 1.1rem; text-align: center; }
        .navbar-toggler { border-color: rgba(255,255,255,.3) !important; }
        .navbar-toggler-icon { filter: invert(1); }
        .dropdown-menu { border: none; box-shadow: 0 4px 16px rgba(0,0,0,.12); border-radius: 10px; }

        @media (max-width: 991.98px) {
            .navbar-prpu .navbar-collapse { padding: .75rem 0 .45rem; }
            .navbar-prpu .navbar-nav { gap: .35rem !important; }
            .navbar-prpu .nav-link { padding: .62rem .35rem; font-size: .95rem; }
            .navbar-prpu .dropdown-menu { margin-top: .25rem; }
        }

        .btn-verde {
            background: var(--verde); color: #fff; border: none;
            transition: background .2s;
        }
        .btn-verde:hover { background: var(--verde-oscuro); color: #fff; }

        .btn-naranja {
            background: var(--naranja-suave); color: #fff; border: none;
            transition: background .2s;
        }
        .btn-naranja:hover { background: var(--naranja); color: #fff; }

        .badge-estado {
            font-size: .72rem; font-weight: 600;
            padding: .3em .7em; border-radius: 20px;
        }
        .badge-pendiente   { background:#ff9800; color:#fff; }
        .badge-en_revision { background:#1e88e5; color:#fff; }
        .badge-en_proceso  { background:#8e24aa; color:#fff; }
        .badge-resuelto    { background:#43a047; color:#fff; }
        .badge-rechazado   { background:#e53935; color:#fff; }

        .card-reporte {
            border: none; border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.07);
            transition: transform .2s, box-shadow .2s;
            text-decoration: none; color: inherit;
            overflow: hidden;
        }
        .card-reporte:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,.13);
        }
        .reporte-thumb {
            width: 100%; height: 140px;
            object-fit: cover;
            background: #e8eee8;
            border-bottom: 1px solid rgba(0,0,0,.06);
        }
        .reporte-meta {
            display: flex;
            align-items: center;
            gap: .45rem;
            min-width: 0;
        }
        .reporte-meta span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .reporte-status-line {
            height: 4px;
            background: var(--verde-claro);
        }
        .reporte-status-line.estado-pendiente { background:#ff9800; }
        .reporte-status-line.estado-en_revision { background:#1e88e5; }
        .reporte-status-line.estado-en_proceso { background:#8e24aa; }
        .reporte-status-line.estado-resuelto { background:#43a047; }
        .reporte-status-line.estado-rechazado { background:#e53935; }

        #mapa-reporte { height: 320px; border-radius: 10px; border: 1px solid #ddd; }

        .alert-flash { border-radius: 10px; border: none; }

        .filtros-panel {
            background: #fff; border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
            padding: 1.25rem;
        }

        .rating-stars {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: .25rem;
        }
        .rating-stars input { display: none; }
        .rating-stars label {
            cursor: pointer;
            color: #ced4da;
            font-size: 1.7rem;
            line-height: 1;
            transition: color .15s, transform .15s;
        }
        .rating-stars label:hover,
        .rating-stars label:hover ~ label,
        .rating-stars input:checked ~ label { color: #ffb300; }
        .rating-stars label:hover { transform: scale(1.08); }
        .valoracion-estrellas { color: #ffb300; letter-spacing: .08rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-prpu sticky-top">
  <div class="container">
    <a class="navbar-brand" href="<?= base_url('inicio') ?>">
      <i class="fa-solid fa-map-location-dot me-2" style="color:#ff9800;"></i>PRPU El Concejo
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav me-auto gap-1">
        <li class="nav-item">
          <a class="nav-link" href="<?= base_url('inicio') ?>">
            <i class="fa-solid fa-list-check me-1"></i>Reportes
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= base_url('reporte/crear') ?>">
            <i class="fa-solid fa-circle-plus me-1"></i>Reportar problema
          </a>
        </li>
      </ul>
      <ul class="navbar-nav ms-auto gap-1">
        <?php if ($this->session->userdata('id_usuario')): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
              <i class="fa-solid fa-circle-user me-1"></i>
              <?= htmlspecialchars($this->session->userdata('nombre')) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <?php if ($this->session->userdata('id_rol') == 3): ?>
                <li>
                  <a class="dropdown-item" href="<?= base_url('admin') ?>">
                    <i class="fa-solid fa-gear me-2 text-secondary"></i>Panel Admin
                  </a>
                </li>
              <?php elseif ($this->session->userdata('id_rol') == 2): ?>
                <li>
                  <a class="dropdown-item" href="<?= base_url('funcionario') ?>">
                    <i class="fa-solid fa-briefcase me-2 text-secondary"></i>Panel Funcionario
                  </a>
                </li>
              <?php endif; ?>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item text-danger" href="<?= base_url('autenticacion/cerrar_sesion') ?>">
                  <i class="fa-solid fa-right-from-bracket me-2"></i>Cerrar sesión
                </a>
              </li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('autenticacion') ?>">
              <i class="fa-solid fa-right-to-bracket me-1"></i>Ingresar
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('autenticacion/registro') ?>">
              <i class="fa-solid fa-user-plus me-1"></i>Registrarse
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
