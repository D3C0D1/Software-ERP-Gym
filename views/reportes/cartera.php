<?php include 'views/layouts/header.php'; ?>
<?php
$fmt = fn($n) => '$ ' . number_format((float)$n, 0, ',', '.');
$f_cat = $_GET['categoria'] ?? '';
$f_desde = $_GET['desde'] ?? '';
$f_hasta = $_GET['hasta'] ?? '';
$urlArgs = "&categoria=".urlencode($f_cat)."&desde=".urlencode($f_desde)."&hasta=".urlencode($f_hasta);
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
        <h1 class="fw-800 fs-4 mb-0"><i data-lucide="calculator" style="color:var(--primary);width:24px;"></i> Cartera / Deudas</h1>
    </div>
    <div class="d-flex gap-2">
        <a href="index.php?action=reporte_cartera<?php echo $urlArgs; ?>&export=csv" class="btn btn-outline-success btn-sm fw-bold">
            <i data-lucide="file-spreadsheet" style="width:16px;"></i> CSV
        </a>
        <a href="index.php?action=reporte_cartera<?php echo $urlArgs; ?>&export=pdf" class="btn btn-outline-danger btn-sm fw-bold">
            <i data-lucide="file-text" style="width:16px;"></i> PDF
        </a>
    </div>
</div>

<!-- Filtros -->
<div class="filtro-card mb-4">
    <form method="GET" action="index.php" class="row g-2 align-items-end">
        <input type="hidden" name="action" value="reporte_cartera">
        <div class="col-md-3">
            <label class="form-label small mb-1 fw-bold">Categoría</label>
            <select name="categoria" class="form-select form-select-sm">
                <option value="">Todas</option>
                <?php foreach($categorias as $c): ?>
                <option value="<?php echo htmlspecialchars($c); ?>" <?php if($f_cat===$c) echo 'selected'; ?>><?php echo htmlspecialchars($c); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small mb-1 fw-bold">Meses: Desde</label>
            <input type="month" name="desde" class="form-control form-control-sm" value="<?php echo htmlspecialchars($f_desde); ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small mb-1 fw-bold">Meses: Hasta</label>
            <input type="month" name="hasta" class="form-control form-control-sm" value="<?php echo htmlspecialchars($f_hasta); ?>">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary btn-sm w-100" style="background:var(--primary);border:none;">
                <i data-lucide="search" style="width:14px;"></i> Filtrar Resultados
            </button>
        </div>
    </form>
</div>

<!-- Totales -->
<div class="row g-3 mb-4">
    <?php $t = $result['totales']; ?>
    <div class="col-md-3"><div class="stat-k"><div class="lbl">Deudores</div><div class="val"><?php echo number_format($t['total_deudores']); ?></div></div></div>
    <div class="col-md-3"><div class="stat-k" style="border-left-color:#dc2626;"><div class="lbl">Total Deuda Acumulada</div><div class="val text-danger"><?php echo $fmt($t['total_deuda']); ?></div></div></div>
    <div class="col-md-3"><div class="stat-k" style="border-left-color:#10b981;"><div class="lbl">Abonado a deuda</div><div class="val text-success"><?php echo $fmt($t['total_abonado']); ?></div></div></div>
    <div class="col-md-3"><div class="stat-k" style="border-left-color:#dc2626;"><div class="lbl">Saldo Real Pendiente</div><div class="val text-danger"><?php echo $fmt((float)$t['total_deuda'] - (float)$t['total_abonado']); ?></div></div></div>
</div>

<div class="row g-4 mb-4">
    <!-- Top Morosos -->
    <div class="col-lg-6">
        <div class="filtro-card h-100">
            <h6 class="fw-bold fs-6 mb-3 d-flex align-items-center gap-2"><i data-lucide="alert-triangle" style="width:16px;color:#dc2626;"></i> Top 5 Mayor Deuda</h6>
            <table class="table table-borderless table-sm small align-middle">
                <?php foreach($result['top5'] as $m): ?>
                <tr class="border-bottom">
                    <td class="fw-bold py-2"><?php echo htmlspecialchars($m['jugador']); ?></td>
                    <td class="text-muted text-center"><?php echo htmlspecialchars($m['category']); ?></td>
                    <td class="text-end text-danger fw-bold"><?php echo $fmt($m['deuda']); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($result['top5'])) echo '<tr><td colspan="3" class="text-muted text-center py-3">Sin resultados</td></tr>'; ?>
            </table>
        </div>
    </div>
    <!-- Por Categoría -->
    <div class="col-lg-6">
        <div class="filtro-card h-100">
            <h6 class="fw-bold fs-6 mb-3 d-flex align-items-center gap-2"><i data-lucide="layers" style="width:16px;color:var(--primary);"></i> Morosidad por Categoría</h6>
            <table class="table table-borderless table-sm small align-middle">
                <?php foreach($result['por_categoria'] as $mc): ?>
                <tr class="border-bottom">
                    <td class="fw-bold py-2"><?php echo htmlspecialchars($mc['category']); ?></td>
                    <td class="text-muted text-center"><?php echo $mc['deudores']; ?> jug.</td>
                    <td class="text-end text-danger fw-bold"><?php echo $fmt($mc['deuda_total']); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($result['por_categoria'])) echo '<tr><td colspan="3" class="text-muted text-center py-3">Sin resultados</td></tr>'; ?>
            </table>
        </div>
    </div>
</div>

<!-- Tabla Detallada -->
<div class="filtro-card shadow-sm p-4 border-0">
    <h6 class="fw-bold fs-6 mb-3">Detalle Cuenta por Jugador</h6>
    <div class="table-responsive">
        <table class="table table-hover table-c border-top">
            <thead>
                <tr>
                    <th>Jugador</th><th>Cat</th><th class="text-center">Meses Pend.</th>
                    <th class="text-center">Rango Deuda</th><th class="text-end">Deuda</th>
                    <th class="text-end">Abonado</th><th class="text-end">SALDO FINAL</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($result['data'] as $r): ?>
                <tr>
                    <td>
                        <div class="fw-bold" style="color:var(--primary);"><?php echo htmlspecialchars($r['jugador']); ?></div>
                        <div class="small text-muted">ID: <?php echo htmlspecialchars($r['document_no']); ?></div>
                    </td>
                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($r['category']); ?></span></td>
                    <td class="text-center fw-bold text-danger"><?php echo $r['meses_pendientes']; ?></td>
                    <td class="text-center small text-muted"><?php echo substr($r['periodo_mas_antiguo'],0,7) . ' a '. substr($r['periodo_mas_reciente'],0,7); ?></td>
                    <td class="text-end"><?php echo $fmt($r['deuda_total']); ?></td>
                    <td class="text-end text-success">+ <?php echo $fmt($r['abonado']); ?></td>
                    <td class="text-end text-danger fw-800" style="font-size:14px;"><?php echo $fmt($r['saldo_pendiente']); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($result['data'])) echo '<tr><td colspan="7" class="text-center py-4 text-muted">Sin deudas que cumplan los filtros</td></tr>'; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <?php if($totalPages > 1): ?>
    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
        <small class="text-muted">Total de registros: <?php echo $result['total_rows']; ?></small>
        <ul class="pagination pagination-sm mb-0">
            <li class="page-item <?php echo $page<=1?'disabled':''; ?>">
                <a class="page-link" href="?action=reporte_cartera<?php echo $urlArgs; ?>&page=<?php echo $page-1; ?>">Anterior</a>
            </li>
            <li class="page-item disabled"><span class="page-link">Pág <?php echo $page; ?> de <?php echo $totalPages; ?></span></li>
            <li class="page-item <?php echo $page>=$totalPages?'disabled':''; ?>">
                <a class="page-link" href="?action=reporte_cartera<?php echo $urlArgs; ?>&page=<?php echo $page+1; ?>">Siguiente</a>
            </li>
        </ul>
    </div>
    <?php endif; ?>
</div>

<script>lucide.createIcons();</script>
<?php include 'views/layouts/footer.php'; ?>
