<?php include 'views/layouts/header.php'; ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .pj-hero {
        background: linear-gradient(135deg, #1e3a5f, #0d2137);
        border-radius: 18px;
        padding: 26px 30px;
        color: #fff;
        margin-bottom: 24px
    }

    .pj-hero h1 {
        font-family: 'Orbitron', sans-serif;
        font-size: 1.3rem;
        letter-spacing: 1px;
        margin: 0
    }

    .pj-hero p {
        margin: 4px 0 0;
        opacity: .75;
        font-size: .85rem
    }

    .search-card {
        background: #fff;
        border-radius: 14px;
        padding: 16px 20px;
        box-shadow: 0 3px 14px rgba(0, 0, 0, .06);
        border: 1px solid #f0f0f0;
        margin-bottom: 20px
    }

    .table-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 24px rgba(0, 0, 0, .07);
        border: 1px solid #f0f0f0;
        overflow: hidden
    }

    /* Tabla horizontal con scroll */
    .pj-tbl {
        min-width: 1800px
    }

    .pj-tbl thead th {
        background: #1e3a5f;
        color: #fff !important;
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .6px;
        text-transform: uppercase;
        padding: 11px 9px;
        border-right: 1px solid rgba(255, 255, 255, .15);
        white-space: nowrap
    }

    .pj-tbl thead th:last-child {
        border-right: none
    }

    .pj-tbl tbody td {
        padding: 9px 9px;
        font-size: .8rem;
        border-bottom: 1px solid #f3f3f3;
        vertical-align: middle;
        white-space: nowrap
    }

    .pj-tbl tbody tr:hover {
        background: #f0f6ff
    }

    /* Group headers */
    .th-group {
        background: #0d2137 !important;
        text-align: center;
        font-size: .6rem !important;
        letter-spacing: 1px;
        padding: 5px 4px !important
    }

    .act-btn {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: .72rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all .18s
    }

    .act-btn.edit {
        background: #ede9fe;
        color: #5b21b6
    }

    .act-btn.edit:hover {
        background: #5b21b6;
        color: #fff
    }

    .act-btn.del {
        background: #fee2e2;
        color: #991b1b
    }

    .act-btn.del:hover {
        background: #991b1b;
        color: #fff
    }

    /* Modal */
    .modal-content {
        border-radius: 18px;
        border: none;
        box-shadow: 0 20px 50px rgba(0, 0, 0, .15)
    }

    .modal-header {
        background: linear-gradient(135deg, #1e3a5f, #0d2137);
        color: #fff;
        border-radius: 18px 18px 0 0;
        padding: 18px 26px
    }

    .modal-header .btn-close {
        filter: invert(1)
    }

    .modal-body {
        padding: 22px 26px
    }

    .modal-footer {
        padding: 12px 26px;
        border-top: 1px solid #f1f5f9
    }

    .sec-label {
        font-size: .67rem;
        font-weight: 900;
        color: #94a3b8;
        letter-spacing: 1px;
        text-transform: uppercase;
        border-bottom: 2px solid #f1f5f9;
        padding-bottom: 4px;
        margin: 14px 0 10px
    }

    .form-label {
        font-size: .75rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        margin-bottom: 3px
    }

    .form-control,
    .form-select {
        border-radius: 9px;
        border: 1px solid #e2e8f0;
        font-size: .85rem;
        padding: 7px 11px
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #1e3a5f;
        box-shadow: 0 0 0 3px rgba(30, 58, 95, .12)
    }

    .btn-navy {
        background: linear-gradient(135deg, #1e3a5f, #0d2137);
        border: none;
        color: #fff;
        border-radius: 9px;
        font-weight: 700;
        padding: 8px 22px
    }

    .btn-navy:hover {
        opacity: .9;
        color: #fff
    }
</style>

<div class="container-fluid px-4" style="max-width:100%;margin:0 auto">

    <!-- Hero -->
    <div class="pj-hero d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="fas fa-running me-2"></i>Datos del Jugador</h1>
            <p>Registro completo de jugadores: personales, académicos, deportivos y de contacto</p>
        </div>
        <button class="btn btn-light fw-bold px-4 rounded-pill" onclick="abrirModal('nuevo')" id="btn-nuevo-jugador">
            <i class="fas fa-user-plus me-2" style="color:#1e3a5f"></i>Nuevo Jugador
        </button>
    </div>

    <!-- Búsqueda -->
    <div class="search-card d-flex gap-2 flex-wrap align-items-center">
        <form method="GET" action="index.php" class="d-flex gap-2 flex-grow-1" style="max-width:560px">
            <input type="hidden" name="action" value="player_data">
            <input type="text" name="q" class="form-control" id="q-jugador"
                placeholder="Buscar por nombre, código o categoría…" value="<?= htmlspecialchars($_GET['q'] ?? '')?>">
            <button type="submit" class="btn btn-navy px-4" id="btn-buscar-jug">
                <i class="fas fa-search me-1"></i>Buscar
            </button>
            <?php if (!empty($_GET['q'])): ?>
            <a href="index.php?action=player_data" class="btn btn-outline-secondary rounded-pill px-3"
                id="btn-limpiar-jug">
                <i class="fas fa-times"></i>
            </a>
            <?php
endif; ?>
        </form>
        <span class="ms-auto text-muted small fw-semibold">
            <?= count($players ?? [])?> jugador
            <?= count($players ?? []) != 1 ? 'es' : ''?>
        </span>
    </div>

    <!-- Tabla principal -->
    <div class="table-card">
        <div class="table-responsive">
            <table class="table pj-tbl mb-0 align-middle">
                <thead>
                    <!-- Fila 1: Grupos -->
                    <tr>
                        <th rowspan="2" class="text-center" style="background:#0d2137">#</th>
                        <th rowspan="2" class="text-center" style="background:#0d2137">Código</th>
                        <th rowspan="2" style="background:#0d2137">Nombre Completo</th>
                        <th rowspan="2" class="text-center" style="background:#0d2137">Posición</th>
                        <th rowspan="2" class="text-center" style="background:#0d2137">Categoría</th>
                        <th rowspan="2" class="text-center" style="background:#0d2137">Fecha Nac.</th>
                        <th rowspan="2" class="text-center" style="background:#0d2137">Edad</th>
                        <!-- Grupo AYUDA -->
                        <th colspan="3" class="text-center th-group">📋 AYUDA / APOYO</th>
                        <!-- Grupo ESTUDIO -->
                        <th colspan="2" class="text-center th-group">🎓 ESTUDIO</th>
                        <!-- Grupo DATOS FÍSICOS -->
                        <th colspan="2" class="text-center th-group">📏 FÍSICO</th>
                        <th rowspan="2" class="text-center" style="background:#0d2137">Municipio</th>
                        <!-- Grupo IDENTIFICACIÓN -->
                        <th colspan="2" class="text-center th-group">🪪 IDENTIFICACIÓN</th>
                        <!-- Grupo SEGURIDAD -->
                        <th rowspan="2" class="text-center" style="background:#0d2137">EPS</th>
                        <!-- Grupo ACUDIENTE -->
                        <th colspan="3" class="text-center th-group">👨‍👩‍👧 ACUDIENTE</th>
                        <!-- Grupo DOCUMENTOS -->
                        <th colspan="3" class="text-center th-group">📄 DOCUMENTOS</th>
                        <th rowspan="2" class="text-center" style="background:#0d2137">Acciones</th>
                    </tr>
                    <!-- Fila 2: Sub-columnas -->
                    <tr>
                        <!-- AYUDA -->
                        <th class="text-center">Fed. Deportiva</th>
                        <th class="text-center">Club</th>
                        <th class="text-center">Responsabilidad</th>
                        <!-- ESTUDIO -->
                        <th class="text-center">Nivel</th>
                        <th class="text-center">Grado</th>
                        <!-- FÍSICO -->
                        <th class="text-center">Postura</th>
                        <th class="text-center">Talla</th>
                        <!-- IDENTIFICACIÓN -->
                        <th class="text-center">Tipo Doc.</th>
                        <th class="text-center">No. Doc.</th>
                        <!-- ACUDIENTE -->
                        <th>Nombre Acudiente</th>
                        <th class="text-center">Tipo Doc. Acud.</th>
                        <th class="text-center">No. Doc. Acud.</th>
                        <!-- DOCUMENTOS -->
                        <th class="text-center">Circulares</th>
                        <th class="text-center">Permiso</th>
                        <th class="text-center">Pago</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($players)): ?>
                    <tr>
                        <td colspan="28" class="text-center py-5 text-muted">
                            <i class="fas fa-futbol fa-2x mb-2 d-block"></i>
                            Sin jugadores registrados
                            <?=!empty($_GET['q']) ? ' para "' . htmlspecialchars($_GET['q']) . '"' : ''?>
                        </td>
                    </tr>
                    <?php
else:
    foreach ($players as $i => $p): ?>
                    <tr>
                        <td class="text-muted fw-bold text-center">
                            <?= $i + 1?>
                        </td>
                        <td class="text-center"><code
                                style="font-size:.75rem;background:#f0f6ff;padding:2px 6px;border-radius:5px"><?= htmlspecialchars($p['codigo'] ?? '—')?></code>
                        </td>
                        <td class="fw-bold">
                            <?= htmlspecialchars($p['nombre_completo'] ?? '—')?>
                        </td>
                        <td class="text-center">
                            <?= htmlspecialchars($p['posicion'] ?? '—')?>
                        </td>
                        <td class="text-center"><span
                                style="background:#dbeafe;color:#1e40af;padding:2px 8px;border-radius:12px;font-size:.72rem;font-weight:800">
                                <?= htmlspecialchars($p['categoria'] ?? '—')?>
                            </span></td>
                        <td class="text-center">
                            <?= htmlspecialchars($p['fecha_nacimiento'] ?? '—')?>
                        </td>
                        <td class="text-center">
                            <?= htmlspecialchars($p['edad'] ?? '—')?>
                        </td>
                        <!-- AYUDA -->
                        <td class="text-center">
                            <?= htmlspecialchars($p['fed_deportiva'] ?? '—')?>
                        </td>
                        <td class="text-center">
                            <?= htmlspecialchars($p['club'] ?? '—')?>
                        </td>
                        <td class="text-center">
                            <?= htmlspecialchars($p['responsabilidad'] ?? '—')?>
                        </td>
                        <!-- ESTUDIO -->
                        <td class="text-center">
                            <?= htmlspecialchars($p['estudio_nivel'] ?? '—')?>
                        </td>
                        <td class="text-center">
                            <?= htmlspecialchars($p['estudio_grado'] ?? '—')?>
                        </td>
                        <!-- FÍSICO -->
                        <td class="text-center">
                            <?= htmlspecialchars($p['postura'] ?? '—')?>
                        </td>
                        <td class="text-center">
                            <?= htmlspecialchars($p['talla'] ?? '—')?>
                        </td>
                        <!-- MUNICIPIO -->
                        <td>
                            <?= htmlspecialchars($p['municipio'] ?? '—')?>
                        </td>
                        <!-- IDENTIFICACIÓN -->
                        <td class="text-center">
                            <?= htmlspecialchars($p['tipo_documento'] ?? '—')?>
                        </td>
                        <td class="text-center">
                            <?= htmlspecialchars($p['numero_documento'] ?? '—')?>
                        </td>
                        <!-- EPS -->
                        <td class="text-center">
                            <?= htmlspecialchars($p['eps'] ?? '—')?>
                        </td>
                        <!-- ACUDIENTE -->
                        <td>
                            <?= htmlspecialchars($p['nombre_acudiente'] ?? '—')?>
                        </td>
                        <td class="text-center">
                            <?= htmlspecialchars($p['tipo_doc_acudiente'] ?? '—')?>
                        </td>
                        <td class="text-center">
                            <?= htmlspecialchars($p['num_doc_acudiente'] ?? '—')?>
                        </td>
                        <!-- DOCUMENTOS -->
                        <td class="text-center">
                            <?php $circ = $p['circulares'] ?? 0; ?>
                            <span
                                style="background:<?= $circ ? '#dcfce7' : '#fee2e2'?>;color:<?= $circ ? '#166534' : '#991b1b'?>;padding:2px 8px;border-radius:12px;font-size:.7rem;font-weight:700">
                                <?= $circ ? '✔ Sí' : '✘ No'?>
                            </span>
                        </td>
                        <td class="text-center">
                            <?php $perm = $p['permiso'] ?? 0; ?>
                            <span
                                style="background:<?= $perm ? '#dcfce7' : '#fee2e2'?>;color:<?= $perm ? '#166534' : '#991b1b'?>;padding:2px 8px;border-radius:12px;font-size:.7rem;font-weight:700">
                                <?= $perm ? '✔ Sí' : '✘ No'?>
                            </span>
                        </td>
                        <td class="text-center">
                            <?php $pago = $p['pago'] ?? 0; ?>
                            <span
                                style="background:<?= $pago ? '#dcfce7' : '#fee2e2'?>;color:<?= $pago ? '#166534' : '#991b1b'?>;padding:2px 8px;border-radius:12px;font-size:.7rem;font-weight:700">
                                <?= $pago ? '✔ Sí' : '✘ No'?>
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1 justify-content-center">
                                <button class="act-btn edit" title="Editar"
                                    onclick="abrirModal('editar', <?= $p['id']?>)" id="edit-jug-<?= $p['id']?>">
                                    <i class="fas fa-pen"></i>
                                </button>
                                <button class="act-btn del" title="Eliminar"
                                    onclick="borrarJugador(<?= $p['id']?>, '<?= addslashes(htmlspecialchars($p['nombre_completo']))?>')"
                                    id="del-jug-<?= $p['id']?>">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php
    endforeach;
endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ═══════════════ MODAL CREAR / EDITAR JUGADOR ═══════════════ -->
<div class="modal fade" id="modalJugador" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-futbol me-2"></i>
                    <span id="modal-jug-titulo">Nuevo Jugador</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-jugador" autocomplete="off">
                <div class="modal-body">
                    <input type="hidden" id="jug-id" name="id" value="">

                    <div class="sec-label">⚽ Datos Deportivos</div>
                    <div class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label">Código</label>
                            <input type="text" class="form-control" name="codigo" placeholder="J-001">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Nombre Completo <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="jug-nombre" name="nombre_completo"
                                placeholder="Nombre completo del jugador" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Posición</label>
                            <select class="form-select" name="posicion">
                                <option value="">— Seleccionar —</option>
                                <option>Portero</option>
                                <option>Defensa</option>
                                <option>Lateral</option>
                                <option>Mediocampista</option>
                                <option>Volante</option>
                                <option>Extremo</option>
                                <option>Enganche</option>
                                <option>Delantero</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Categoría</label>
                            <select class="form-select" name="categoria">
                                <option value="">— Categoría —</option>
                                <option>Sub-7</option>
                                <option>Sub-8</option>
                                <option>Sub-9</option>
                                <option>Sub-10</option>
                                <option>Sub-11</option>
                                <option>Sub-12</option>
                                <option>Sub-13</option>
                                <option>Sub-14</option>
                                <option>Sub-15</option>
                                <option>Sub-16</option>
                                <option>Sub-17</option>
                                <option>Sub-18</option>
                                <option>Sub-20</option>
                                <option>Sub-23</option>
                                <option>Adulto</option>
                            </select>
                        </div>
                    </div>

                    <div class="sec-label">👤 Datos Personales</div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Fecha de Nacimiento</label>
                            <input type="date" class="form-control" name="fecha_nacimiento">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Edad</label>
                            <input type="number" class="form-control" name="edad" min="4" max="99" placeholder="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Municipio</label>
                            <input type="text" class="form-control" name="municipio" placeholder="Ciudad">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Tipo Documento</label>
                            <select class="form-select" name="tipo_documento">
                                <option value="">— Tipo —</option>
                                <option value="TI">TI - Tarjeta de Identidad</option>
                                <option value="CC">CC - Cédula de Ciudadanía</option>
                                <option value="CE">CE - Cédula Extranjería</option>
                                <option value="RC">RC - Registro Civil</option>
                                <option value="PA">PA - Pasaporte</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">No. Documento</label>
                            <input type="text" class="form-control" name="numero_documento" placeholder="Número">
                        </div>
                    </div>

                    <div class="sec-label">📋 Apoyo / Ayuda</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Federación Deportiva</label>
                            <input type="text" class="form-control" name="fed_deportiva"
                                placeholder="Nombre de la Federación">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Club</label>
                            <input type="text" class="form-control" name="club" placeholder="Nombre del club anterior">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Responsabilidad</label>
                            <input type="text" class="form-control" name="responsabilidad"
                                placeholder="Tipo de responsabilidad">
                        </div>
                    </div>

                    <div class="sec-label">🎓 Estudio</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Nivel Educativo</label>
                            <select class="form-select" name="estudio_nivel">
                                <option value="">— Nivel —</option>
                                <option>Preescolar</option>
                                <option>Primaria</option>
                                <option>Secundaria</option>
                                <option>Media</option>
                                <option>Técnico</option>
                                <option>Tecnológico</option>
                                <option>Universitario</option>
                                <option>Posgrado</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Grado / Semestre</label>
                            <input type="text" class="form-control" name="estudio_grado"
                                placeholder="Ej: 7°, Semestre 3">
                        </div>
                    </div>

                    <div class="sec-label">📏 Datos Físicos</div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Postura</label>
                            <select class="form-select" name="postura">
                                <option value="">— Seleccionar —</option>
                                <option value="Diestro">Diestro</option>
                                <option value="Zurdo">Zurdo</option>
                                <option value="Ambidiestro">Ambidiestro</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Talla (cm)</label>
                            <input type="number" class="form-control" name="talla" min="80" max="230"
                                placeholder="Ej: 175">
                        </div>
                    </div>

                    <div class="sec-label">🏥 Salud</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">EPS</label>
                            <input type="text" class="form-control" name="eps" placeholder="Entidad de salud">
                        </div>
                    </div>

                    <div class="sec-label">👨‍👩‍👧 Acudiente</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Nombre Acudiente</label>
                            <input type="text" class="form-control" name="nombre_acudiente"
                                placeholder="Nombre completo del acudiente">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tipo Doc. Acudiente</label>
                            <select class="form-select" name="tipo_doc_acudiente">
                                <option value="">— Tipo —</option>
                                <option value="CC">CC</option>
                                <option value="TI">TI</option>
                                <option value="CE">CE</option>
                                <option value="PA">PA</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">No. Doc. Acudiente</label>
                            <input type="text" class="form-control" name="num_doc_acudiente" placeholder="Número">
                        </div>
                    </div>

                    <div class="sec-label">📄 Documentos Entregados</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-check form-switch ps-0">
                                <label class="form-label d-block mb-2">Circulares firmadas</label>
                                <div class="form-check form-switch ms-2">
                                    <input class="form-check-input" type="checkbox" name="circulares" value="1"
                                        id="chk-circ">
                                    <label class="form-check-label" for="chk-circ">Entregadas</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check form-switch ps-0">
                                <label class="form-label d-block mb-2">Permiso de imagen</label>
                                <div class="form-check form-switch ms-2">
                                    <input class="form-check-input" type="checkbox" name="permiso" value="1"
                                        id="chk-perm">
                                    <label class="form-check-label" for="chk-perm">Firmado</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check form-switch ps-0">
                                <label class="form-label d-block mb-2">Pago / Matrícula</label>
                                <div class="form-check form-switch ms-2">
                                    <input class="form-check-input" type="checkbox" name="pago" value="1" id="chk-pago">
                                    <label class="form-check-label" for="chk-pago">Pagado</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-navy px-5 rounded-pill" id="btn-save-jug">
                        <i class="fas fa-save me-2"></i><span id="save-jug-txt">Guardar</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const _jugModal = new bootstrap.Modal(document.getElementById('modalJugador'));
    let _jugEdit = false;

    function abrirModal(modo, id) {
        _jugEdit = (modo === 'editar');
        document.getElementById('form-jugador').reset();
        document.getElementById('jug-id').value = '';

        if (_jugEdit) {
            document.getElementById('modal-jug-titulo').textContent = 'Editar Jugador';
            document.getElementById('save-jug-txt').textContent = 'Actualizar';
            fetch('index.php?action=player_show&id=' + id)
                .then(r => r.json())
                .then(d => {
                    if (d.error) return Swal.fire('Error', d.error, 'error');
                    document.getElementById('jug-id').value = d.id;
                    // Rellenar campos
                    ['codigo', 'nombre_completo', 'posicion', 'categoria', 'fecha_nacimiento', 'edad',
                        'municipio', 'tipo_documento', 'numero_documento', 'fed_deportiva', 'club',
                        'responsabilidad', 'estudio_nivel', 'estudio_grado', 'postura', 'talla',
                        'eps', 'nombre_acudiente', 'tipo_doc_acudiente', 'num_doc_acudiente']
                        .forEach(k => {
                            const el = document.querySelector('[name="' + k + '"]');
                            if (el) el.value = d[k] || '';
                        });
                    ['circulares', 'permiso', 'pago'].forEach(k => {
                        const el = document.querySelector('[name="' + k + '"]');
                        if (el) el.checked = !!d[k];
                    });
                    _jugModal.show();
                })
                .catch(() => Swal.fire('Error', 'No se pudo cargar el jugador', 'error'));
        } else {
            document.getElementById('modal-jug-titulo').textContent = 'Nuevo Jugador';
            document.getElementById('save-jug-txt').textContent = 'Guardar';
            _jugModal.show();
        }
    }

    document.getElementById('form-jugador').addEventListener('submit', function (e) {
        e.preventDefault();
        const btn = document.getElementById('btn-save-jug');
        const action = _jugEdit ? 'player_update' : 'player_store';

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Guardando…';

        fetch('index.php?action=' + action, { method: 'POST', body: new FormData(this) })
            .then(r => r.json())
            .then(res => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-save me-2"></i>' + (_jugEdit ? 'Actualizar' : 'Guardar');
                if (res.success) {
                    _jugModal.hide();
                    Swal.fire({
                        icon: 'success', title: '¡Listo!', text: res.message,
                        confirmButtonColor: '#1e3a5f', timer: 2000, timerProgressBar: true
                    })
                        .then(() => location.reload());
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: res.message, confirmButtonColor: '#1e3a5f' });
                }
            })
            .catch(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-save me-2"></i>Guardar';
                Swal.fire('Error de red', 'No se pudo conectar', 'error');
            });
    });

    function borrarJugador(id, nombre) {
        Swal.fire({
            title: '¿Eliminar jugador?',
            html: 'Vas a eliminar a <b>' + nombre + '</b>.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d5023a',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fas fa-trash me-1"></i>Eliminar',
            cancelButtonText: 'Cancelar'
        }).then(r => {
            if (!r.isConfirmed) return;
            const fd = new FormData();
            fd.append('id', id);
            fetch('index.php?action=player_delete', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        Swal.fire({
                            icon: 'success', title: 'Eliminado', confirmButtonColor: '#1e3a5f',
                            timer: 1800, timerProgressBar: true
                        }).then(() => location.reload());
                    } else {
                        Swal.fire('Error', res.message, 'error');
                    }
                });
        });
    }
</script>

<?php include 'views/layouts/footer.php'; ?>