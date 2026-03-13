<?php include 'views/layouts/header.php'; ?>

<?php
$step = $_GET['step'] ?? 'upload';
$tipo = $_GET['tipo'] ?? ($_SESSION['import_tipo'] ?? 'players');
$preview = $_SESSION['import_preview'] ?? null;
$report = $_SESSION['import_report'] ?? null;
unset($_SESSION['import_report']);
?>

<style>
    .import-card {
        background: #fff;
        border-radius: 14px;
        padding: 30px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, .04);
        border: 1px solid #f1f5f9;
    }

    .step-pill {
        padding: 6px 18px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        background: #f1f5f9;
        color: #64748b;
    }

    .step-pill.active {
        background: var(--primary);
        color: #fff;
    }

    .table-preview {
        font-size: 12px;
    }

    .table-preview th {
        background: #f8fafc;
        color: #94a3b8;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 11px;
    }

    .badge-tipo {
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        border: 2px solid transparent;
    }

    .badge-tipo.selected {
        border-color: var(--primary);
        color: var(--primary);
    }

    .report-ok {
        color: #10b981;
        font-weight: 700;
    }

    .report-warn {
        color: #f59e0b;
        font-weight: 700;
    }

    .report-err {
        color: #ef4444;
        font-size: 13px;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-800 fs-5 mb-0 d-flex align-items-center gap-2">
        <i data-lucide="upload-cloud" style="color:var(--primary);width:22px;"></i>
        Importador de Datos
    </h1>
    <div class="d-flex gap-2">
        <span class="step-pill <?php echo $step == 'upload' ? 'active' : ''; ?>">1. Subir CSV</span>
        <span class="step-pill <?php echo $step == 'confirm' ? 'active' : ''; ?>">2. Previsualizar</span>
        <span class="step-pill <?php echo $step == 'report' ? 'active' : ''; ?>">3. Resultado</span>
    </div>
</div>

<?php if (!empty($_SESSION['import_error'])): ?>
<div class="alert alert-danger rounded-3 mb-4">
    <i data-lucide="alert-circle" style="width:16px;"></i>
    <?php echo htmlspecialchars($_SESSION['import_error']);
    unset($_SESSION['import_error']); ?>
</div>
<?php
endif; ?>

<?php /* ══════════ PASO 1: SUBIR ══════════ */if ($step === 'upload'): ?>
<div class="import-card">
    <h5 class="fw-bold mb-1">Seleccionar tipo e importar archivo CSV</h5>
    <p class="text-muted small mb-4">El archivo debe tener encabezados en la primera fila. Delimitador coma o punto y
        coma.</p>

    <form method="POST" action="index.php?action=import_upload" enctype="multipart/form-data">
        <!-- Tipo -->
        <div class="mb-4">
            <label class="form-label fw-bold small text-uppercase text-muted">¿Qué deseas importar?</label>
            <div class="d-flex gap-3 flex-wrap mt-2">
                <?php foreach (['players' => '👤 Jugadores', 'mensualidad' => '📅 Mensualidad', 'inventario' => '📦 Inventario'] as $k => $label): ?>
                <label class="badge-tipo <?php echo $tipo == $k ? 'selected' : ''; ?>"
                    onclick="selectTipo('<?php echo $k; ?>')">
                    <input type="radio" name="tipo" value="<?php echo $k; ?>" <?php echo $tipo == $k ? 'checked' : ''; ?>
                    hidden>
                    <?php echo $label; ?>
                </label>
                <?php
    endforeach; ?>
            </div>
        </div>

        <!-- Zona de subida -->
        <div class="border-2 border-dashed rounded-3 p-5 text-center mb-4" id="dropZone"
            style="border-color:#e2e8f0; cursor:pointer;" onclick="document.getElementById('csvFile').click()">
            <i data-lucide="file-spreadsheet" style="width:40px;height:40px;color:#94a3b8;"></i>
            <div class="mt-3 text-muted">Arrastra tu CSV aquí o <strong style="color:var(--primary);">haz clic para
                    seleccionar</strong></div>
            <div class="mt-1 small text-muted" id="fileName">Formatos: .csv (max 10MB)</div>
            <input type="file" id="csvFile" name="csv_file" accept=".csv,.txt" class="d-none"
                onchange="document.getElementById('fileName').textContent=this.files[0].name">
        </div>

        <!-- Plantillas descargables -->
        <div class="mb-4">
            <small class="fw-bold text-muted text-uppercase">Plantillas CSV de ejemplo:</small>
            <div class="d-flex gap-3 mt-2 flex-wrap">
                <a href="storage/imports/template_players.csv" class="btn btn-outline-secondary btn-sm" download><i
                        data-lucide="download" style="width:14px;"></i> Jugadores</a>
                <a href="storage/imports/template_mensualidad.csv" class="btn btn-outline-secondary btn-sm" download><i
                        data-lucide="download" style="width:14px;"></i> Mensualidad</a>
                <a href="storage/imports/template_inventario.csv" class="btn btn-outline-secondary btn-sm" download><i
                        data-lucide="download" style="width:14px;"></i> Inventario</a>
            </div>
        </div>

        <button type="submit" class="btn btn-lg px-5 text-white fw-bold" style="background:var(--primary);">
            <i data-lucide="upload" style="width:18px;"></i> Subir y Previsualizar
        </button>
    </form>
</div>

<?php /* ══════════ PASO 2: CONFIRMAR ══════════ */
elseif ($step === 'confirm' && $preview): ?>
<div class="import-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-0">Previsualización — primeras
                <?php echo count($preview['preview']); ?> filas
            </h5>
            <small class="text-muted">Total de filas en el archivo: <strong>
                    <?php echo $preview['total']; ?>
                </strong></small>
        </div>
        <a href="index.php?action=import" class="btn btn-outline-secondary btn-sm">
            <i data-lucide="arrow-left" style="width:14px;"></i> Volver
        </a>
    </div>

    <div class="table-responsive mb-4">
        <table class="table table-preview table-bordered table-hover">
            <thead>
                <tr>
                    <?php foreach ($preview['headers'] as $h): ?>
                    <th>
                        <?php echo htmlspecialchars($h); ?>
                    </th>
                    <?php
    endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($preview['preview'] as $row): ?>
                <tr>
                    <?php foreach ($row as $cell): ?>
                    <td>
                        <?php echo htmlspecialchars($cell); ?>
                    </td>
                    <?php
        endforeach; ?>
                </tr>
                <?php
    endforeach; ?>
            </tbody>
        </table>
    </div>

    <form method="POST" action="index.php?action=import_run">
        <?php if ($_SESSION['import_tipo'] === 'mensualidad'): ?>
        <div class="mb-3" style="max-width:200px;">
            <label class="form-label small fw-bold">Año de los datos (si no está en los headers):</label>
            <input type="number" name="year_hint" class="form-control" value="<?php echo date('Y'); ?>" min="2020"
                max="2035">
        </div>
        <?php
    endif; ?>
        <div class="d-flex gap-3">
            <button type="submit" class="btn btn-lg text-white fw-bold px-5" style="background:var(--primary);">
                <i data-lucide="check-circle" style="width:18px;"></i> Confirmar e Importar
            </button>
            <a href="index.php?action=import" class="btn btn-outline-secondary btn-lg">Cancelar</a>
        </div>
    </form>
</div>

<?php /* ══════════ PASO 3: REPORTE ══════════ */
elseif ($step === 'report' && $report): ?>
<div class="import-card">
    <h5 class="fw-bold mb-4 d-flex align-items-center gap-2">
        <i data-lucide="clipboard-check" style="color:#10b981;width:20px;"></i> Resultado de la Importación
    </h5>

    <div class="row g-3 mb-4">
        <?php
    $items = [
        ['insertados', '✅ Insertados', 'success', 'user-plus'],
        ['actualizados', '🔄 Actualizados', 'primary', 'refresh-cw'],
        ['cargos_creados', '📋 Cargos creados', 'warning', 'file-plus'],
        ['pagos_registrados', '💳 Pagos', 'info', 'credit-card'],
    ];
    foreach ($items as [$key, $label, $color, $icon]):
        if (!isset($report[$key]))
            continue;
?>
        <div class="col-md-3">
            <div class="rounded-3 p-3 text-center"
                style="background:rgba(16,185,129,0.08); border:1px solid rgba(16,185,129,0.2);">
                <div style="font-size:28px; font-weight:800;" class="report-ok">
                    <?php echo $report[$key]; ?>
                </div>
                <div class="small text-muted">
                    <?php echo $label; ?>
                </div>
            </div>
        </div>
        <?php
    endforeach; ?>
    </div>

    <?php if (!empty($report['errores'])): ?>
    <div class="mb-4">
        <h6 class="fw-bold text-danger d-flex align-items-center gap-2">
            <i data-lucide="alert-triangle" style="width:16px;"></i> Advertencias / Errores (
            <?php echo count($report['errores']); ?>)
        </h6>
        <div class="rounded-3 p-3"
            style="background:#fff5f5; border:1px solid #fecaca; max-height:250px; overflow-y:auto;">
            <?php foreach ($report['errores'] as $err): ?>
            <div class="report-err mb-1">⚠
                <?php echo htmlspecialchars($err); ?>
            </div>
            <?php
        endforeach; ?>
        </div>
    </div>
    <?php
    endif; ?>

    <a href="index.php?action=import" class="btn text-white fw-bold px-4" style="background:var(--primary);">
        <i data-lucide="upload-cloud" style="width:16px;"></i> Nueva Importación
    </a>
    <a href="index.php?action=players" class="btn btn-outline-secondary ms-2">
        <i data-lucide="users" style="width:16px;"></i> Ver Jugadores
    </a>
</div>
<?php
endif; ?>

<script>
    lucide.createIcons();
    function selectTipo(val) {
        document.querySelectorAll('.badge-tipo').forEach(el => el.classList.remove('selected'));
        const el = document.querySelector(`input[value="${val}"]`);
        if (el) { el.checked = true; el.closest('.badge-tipo').classList.add('selected'); }
    }
</script>

<?php include 'views/layouts/footer.php'; ?>