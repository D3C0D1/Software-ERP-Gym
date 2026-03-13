<?php include 'views/layouts/header.php'; ?>
<?php
$fmt = fn($n) => '$ ' . number_format((float)$n, 0, ',', '.');
$lblMs = ['cash'=>'Efectivo','transfer'=>'Transferencia','card'=>'Tarjeta','other'=>'Otro'];
$f_d = $_GET['desde'] ?? '';
$f_h = $_GET['hasta'] ?? '';
$f_m = $_GET['medio_pago'] ?? '';
$f_t = $_GET['tipo'] ?? '';
$urlArgs = "&desde=".urlencode($f_d)."&hasta=".urlencode($f_h)."&medio_pago=".urlencode($f_m)."&tipo=".urlencode($f_t);
$page = $result['page'] ?? max(1, (int)($_GET['page']??1));
$totalPages = $result['pages'] ?? 1;
?>

<style>
:root { --primary:#d5023a; }
.filtro-card { background:#fff; border-radius:12px; padding:18px; box-shadow:0 2px 8px rgba(0,0,0,.03); border:1px solid #f1f5f9; mb-4 }
.stat-k { padding:15px; border-radius:12px; border-left:4px solid var(--primary); background:#fff; box-shadow:0 2px 6px rgba(0,0,0,.04); }
.stat-k .lbl { font-size:11px; text-transform:uppercase; color:#64748b; font-weight:700; letter-spacing:.5px; }
.stat-k .val { font-size:24px; font-weight:800; color:#0f172a; }
.table-c { font-size:13px; }
.table-c thead { font-size:11px; text-transform:uppercase; color:#64748b; background:#f8fafc; }
.table-c td { vertical-align:middle; padding:12px 10px; }
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <a href="index.php?action=reportes" class="text-muted text-decoration-none small d-inline-flex align-items-center mb-1"><i data-lucide="arrow-left" style="width:14px;margin-right:4px;"></i> Volver a reportes</a>
        <h1 class="fw-800 fs-4 mb-0"><i data-lucide="trending-up" style="color:var(--primary);width:24px;"></i> Ingresos y Recaudos</h1>
    </div>
    <div class="d-flex gap-2">
        <a href="index.php?action=reporte_ingresos<?php echo $urlArgs; ?>&export=csv" class="btn btn-outline-success btn-sm fw-bold"><i data-lucide="file-spreadsheet" style="width:16px;"></i> CSV</a>
        <a href="index.php?action=reporte_ingresos<?php echo $urlArgs; ?>&export=pdf" class="btn btn-outline-danger btn-sm fw-bold"><i data-lucide="file-text" style="width:16px;"></i> PDF</a>
    </div>
</div>

<div class="filtro-card mb-4">
    <form method="GET" action="index.php" class="row g-2 align-items-end">
        <input type="hidden" name="action" value="reporte_ingresos">
        <div class="col-md-3">
            <label class="form-label small mb-1 fw-bold">Desde</label>
            <input type="date" name="desde" class="form-control form-control-sm" value="<?php echo htmlspecialchars($f_d); ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small mb-1 fw-bold">Hasta</label>
            <input type="date" name="hasta" class="form-control form-control-sm" value="<?php echo htmlspecialchars($f_h); ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1 fw-bold">Medio</label>
            <select name="medio_pago" class="form-select form-select-sm">
                <option value="">Todos</option>
                <option value="cash" <?php if($f_m==='cash') echo 'selected'; ?>>Efectivo</option>
                <option value="transfer" <?php if($f_m==='transfer') echo 'selected'; ?>>Transf</option>
                <option value="card" <?php if($f_m==='card') echo 'selected'; ?>>Tarjeta</option>
                <option value="other" <?php if($f_m==='other') echo 'selected'; ?>>Otro</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1 fw-bold">Tipo</label>
            <select name="tipo" class="form-select form-select-sm">
                <option value="">Todos</option>
                <option value="monthly" <?php if($f_t==='monthly') echo 'selected'; ?>>Mensual</option>
                <option value="enrollment" <?php if($f_t==='enrollment') echo 'selected'; ?>>Inscrip.</option>
                <option value="sale" <?php if($f_t==='sale') echo 'selected'; ?>>Venta</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary btn-sm w-100" style="background:var(--primary);border:none;">
                <i data-lucide="filter" style="width:14px;"></i> Filtrar
            </button>
        </div>
    </form>
</div>

<?php $t = $result['totales']; ?>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-k"><div class="lbl">Total RECAUDADO</div><div class="val text-success"><?php echo $fmt($t['total_general']); ?></div><div class="small text-muted mt-1"><?php echo $t['num_pagos']; ?> pagos realizados</div></div></div>
    <div class="col-md-3"><div class="stat-k" style="border-left-color:#3b82f6;"><div class="lbl">Mensualidades</div><div class="val text-primary"><?php echo $fmt($t['total_mensualidad']); ?></div><div class="small text-muted mt-1">Ingreso recurrente</div></div></div>
    <div class="col-md-3"><div class="stat-k" style="border-left-color:#eab308;"><div class="lbl">Inscripciones</div><div class="val text-warning fw-800" style="text-shadow:0px 1px 1px rgba(0,0,0,.1);"><?php echo $fmt($t['total_inscripcion']); ?></div><div class="small text-muted mt-1">Nuevos socios</div></div></div>
    <div class="col-md-3"><div class="stat-k" style="border-left-color:#8b5cf6;"><div class="lbl">Pagadores Únicos</div><div class="val text-purple" style="color:#8b5cf6;"><?php echo number_format($t['num_jugadores']); ?></div><div class="small text-muted mt-1">Clts activos que pagaron</div></div></div>
</div>

<div class="row g-4 mb-4">
    <!-- Por medio de pago -->
    <div class="col-lg-4">
        <div class="filtro-card h-100">
            <h6 class="fw-bold fs-6 mb-3 d-flex align-items-center gap-2"><i data-lucide="wallet" style="width:16px;color:var(--primary);"></i> Por Medio de Pago</h6>
            <table class="table table-borderless table-sm small align-middle">
                <?php foreach($result['por_medio'] as $m): ?>
                <tr class="border-bottom">
                    <td class="fw-bold py-2"><i data-lucide="<?php echo $m['payment_method']==='cash'?'banknote':($m['payment_method']==='transfer'?'smartphone':'credit-card'); ?>" style="width:14px;color:#cbd5e1;margin-right:6px;"></i><?php echo $lblMs[$m['payment_method']??'other'] ?? 'Otro'; ?></td>
                    <td class="text-muted text-center"><?php echo $m['cnt']; ?> regs.</td>
                    <td class="text-end text-success fw-bold"><?php echo $fmt($m['total']); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($result['por_medio'])) echo '<tr><td colspan="3" class="text-muted text-center py-3">Sin resultados</td></tr>'; ?>
            </table>
        </div>
    </div>
    <!-- Gráfico/Tabla de tendencia -->
    <div class="col-lg-8">
        <div class="filtro-card h-100">
            <h6 class="fw-bold fs-6 mb-3 d-flex align-items-center gap-2"><i data-lucide="bar-chart" style="width:16px;color:#10b981;"></i> Tendencia de Recaudo por Mes</h6>
            <div class="row align-items-end g-2" style="height:140px;padding-top:20px;">
                <?php
                if (!empty($result['por_mes'])) {
                    $max = max(array_column($result['por_mes'], 'total'));
                    foreach($result['por_mes'] as $pm):
                        $h = $max > 0 ? ($pm['total'] / $max) * 100 : 0;
                ?>
                <div class="col" style="height:100%;">
                    <div class="d-flex flex-column justify-content-end align-items-center h-100 position-relative">
                        <div style="font-size:10px;font-weight:700;color:var(--primary);margin-bottom:4px;"><?php echo $fmt($pm['total']); ?></div>
                        <div title="<?php echo $fmt($pm['total']); ?>" style="width:100%;background:rgba(213,2,58,.8);border-radius:6px 6px 0 0;height:<?php echo $h; ?>%;min-height:2px;max-width:50px;"></div>
                        <div style="font-size:10px;color:#64748b;margin-top:6px;"><?php echo date('M y', strtotime($pm['mes'].'-01')); ?></div>
                    </div>
                </div>
                <?php endforeach; } else echo '<div class="w-100 text-center text-muted">Sin datos en el rango seleccionado</div>'; ?>
            </div>
        </div>
    </div>
</div>

<div class="filtro-card shadow-sm p-4 border-0">
    <h6 class="fw-bold fs-6 mb-3">Detalle Cronológico de Pagos</h6>
    <div class="table-responsive">
        <table class="table table-hover table-c border-top">
            <thead>
                <tr>
                    <th>Fecha</th><th>Recibo</th><th>Jugador / Origen</th>
                    <th>Subtipo</th><th>Concepto/Periodo</th><th class="text-center">Medio</th>
                    <th class="text-end">Monto Recibido</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($result['data'] as $r): ?>
                <tr>
                    <td>
                        <div class="fw-bold text-dark"><?php echo date('d/m/Y', strtotime($r['payment_date'])); ?></div>
                        <div class="small text-muted"><?php echo date('H:i', strtotime($r['payment_date'])); ?></div>
                    </td>
                    <td>
                        <?php if($r['recibo_no']): ?>
                        <span class="badge bg-light text-dark border fw-bold px-2 py-1"><i data-lucide="receipt" style="width:11px;margin-right:2px;"></i> RC-<?php echo str_pad($r['recibo_no'],5,'0',STR_PAD_LEFT); ?></span>
                        <?php else: ?><span class="text-muted small">—</span><?php endif; ?>
                    </td>
                    <td>
                        <div class="fw-bold" style="color:var(--primary);"><?php echo htmlspecialchars($r['jugador']?:'Venta Gral.'); ?></div>
                        <?php if($r['category']): ?><div class="small text-muted"><?php echo htmlspecialchars($r['category']); ?></div><?php endif; ?>
                    </td>
                    <td>
                        <?php if($r['charge_type']==='monthly'): ?><span class="badge bg-primary bg-opacity-10 text-primary">Mensualidad</span>
                        <?php elseif($r['charge_type']==='enrollment'): ?><span class="badge bg-warning bg-opacity-25 text-dark fw-bold">Inscripción</span>
                        <?php else: ?><span class="badge bg-success bg-opacity-10 text-success">Venta Directa</span><?php endif; ?>
                    </td>
                    <td class="small">
                        <div class="text-dark fw-500"><?php echo htmlspecialchars($r['concepto']); ?></div>
                        <?php if($r['period']): ?><div class="text-muted" style="font-size:11px;">Per: <?php echo substr($r['period'],0,7); ?></div><?php endif; ?>
                    </td>
                    <td class="text-center"><span class="badge border bg-white text-dark"><?php echo $lblMs[$r['payment_method']??'']??'—'; ?></span></td>
                    <td class="text-end text-success fw-800" style="font-size:14px;"><?php echo $fmt($r['amount']); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($result['data'])) echo '<tr><td colspan="7" class="text-center py-4 text-muted">Sin ingresos en el periodo</td></tr>'; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <?php if($totalPages > 1): ?>
    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
        <small class="text-muted">Mostrando página <?php echo $page; ?> de <?php echo $totalPages; ?> &nbsp;·&nbsp; <?php echo $result['total_rows']; ?> pagos en total.</small>
        <ul class="pagination pagination-sm mb-0">
            <li class="page-item <?php echo $page<=1?'disabled':''; ?>"><a class="page-link" href="?action=reporte_ingresos<?php echo $urlArgs; ?>&page=<?php echo $page-1; ?>">Ant</a></li>
            <li class="page-item <?php echo $page>=$totalPages?'disabled':''; ?>"><a class="page-link" href="?action=reporte_ingresos<?php echo $urlArgs; ?>&page=<?php echo $page+1; ?>">Sig</a></li>
        </ul>
    </div>
    <?php endif; ?>
</div>

<script>lucide.createIcons();</script>
<?php include 'views/layouts/footer.php'; ?>
