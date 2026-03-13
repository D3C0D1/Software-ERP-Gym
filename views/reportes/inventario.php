<?php include 'views/layouts/header.php'; ?>
<?php
$fmt = fn($n) => '$ ' . number_format((float)$n, 0, ',', '.');
$f_p = $_GET['producto_id'] ?? '';
$f_d = $_GET['desde'] ?? '';
$f_h = $_GET['hasta'] ?? '';
$urlArgs = "&producto_id=".urlencode($f_p)."&desde=".urlencode($f_d)."&hasta=".urlencode($f_h);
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
.stock-badge { border-radius:4px; padding:2px 6px; font-weight:700; font-size:11px;}
.b-critico { background:#fee2e2; color:#b91c1c; border:1px solid #fca5a5; }
.b-ok { background:#dcfce7; color:#15803d; border:1px solid #86efac; }
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <a href="index.php?action=reportes" class="text-muted text-decoration-none small d-inline-flex align-items-center mb-1"><i data-lucide="arrow-left" style="width:14px;margin-right:4px;"></i> Volver a reportes</a>
        <h1 class="fw-800 fs-4 mb-0"><i data-lucide="package-search" style="color:var(--primary);width:24px;"></i> Movimientos de Inventario</h1>
    </div>
    <div class="d-flex gap-2">
        <a href="index.php?action=reporte_inventario<?php echo $urlArgs; ?>&export=csv" class="btn btn-outline-success btn-sm fw-bold"><i data-lucide="file-spreadsheet" style="width:16px;"></i> CSV</a>
        <a href="index.php?action=reporte_inventario<?php echo $urlArgs; ?>&export=pdf" class="btn btn-outline-danger btn-sm fw-bold"><i data-lucide="file-text" style="width:16px;"></i> PDF</a>
    </div>
</div>

<!-- Filtros -->
<div class="filtro-card mb-4">
    <form method="GET" action="index.php" class="row g-2 align-items-end">
        <input type="hidden" name="action" value="reporte_inventario">
        <div class="col-md-5">
            <label class="form-label small mb-1 fw-bold">Producto específico (Kardex)</label>
            <select name="producto_id" class="form-select form-select-sm select2">
                <option value="">-- Catálogo completo --</option>
                <?php foreach($result['productos'] as $p): ?>
                <option value="<?php echo $p['id']; ?>" <?php if($f_p==$p['id']) echo 'selected'; ?>><?php echo htmlspecialchars($p['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1 fw-bold">Movis Desde</label>
            <input type="date" name="desde" class="form-control form-control-sm" value="<?php echo htmlspecialchars($f_d); ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1 fw-bold">Movis Hasta</label>
            <input type="date" name="hasta" class="form-control form-control-sm" value="<?php echo htmlspecialchars($f_h); ?>">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary btn-sm w-100" style="background:var(--primary);border:none;">
                <i data-lucide="search" style="width:14px;"></i> Construir Kardex
            </button>
        </div>
    </form>
</div>

<?php $t = $result['totales']; ?>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="stat-k"><div class="lbl">Cant. Prod. Únicos</div><div class="val"><?php echo number_format($t['total_productos']); ?> Ref.</div></div></div>
    <div class="col-md-4"><div class="stat-k" style="border-left-color:#3b82f6;"><div class="lbl">Volumen Stock Físico</div><div class="val text-primary"><?php echo number_format($t['stock_total']); ?> Unds.</div></div></div>
    <div class="col-md-4"><div class="stat-k" style="border-left-color:#10b981;"><div class="lbl">Utilidad Bruta (Gen.)</div><div class="val text-success"><?php echo $fmt($t['utilidad_total']); ?></div></div></div>
</div>

<div class="row g-4 mb-4">
    <?php if($f_p && !empty($result['kardex'])): ?>
    <!-- KARDEX DETALLADO DEL PRODUCTO -->
    <div class="col-lg-12">
        <div class="filtro-card shadow-sm border-0">
            <h6 class="fw-bold fs-6 mb-3"><i data-lucide="scroll-text" style="width:18px;color:var(--primary);"></i> Historial Kardex: <?php echo htmlspecialchars($result['data'][0]['producto']??''); ?></h6>
            <div class="table-responsive" style="max-height: 400px;">
                <table class="table table-hover table-c align-middle border-top">
                    <thead><tr><th>Fecha Movimiento</th><th class="text-center">Tipo</th><th>Nota / Ref</th><th class="text-center">Cant.</th><th class="text-end">Valor Unit/Costo</th><th class="text-end">Total Lote</th></tr></thead>
                    <tbody>
                        <?php foreach($result['kardex'] as $k): ?>
                        <tr>
                            <td class="fw-500 text-dark"><?php echo date('d/m/Y H:i', strtotime($k['fecha'])); ?></td>
                            <td class="text-center">
                                <?php if($k['tipo']==='entrada'): ?><span class="badge bg-success bg-opacity-10 text-success border border-success"><i data-lucide="arrow-down-to-line" style="width:12px;margin-right:2px;"></i> ENTRADA</span>
                                <?php else: ?><span class="badge bg-danger bg-opacity-10 text-danger border border-danger"><i data-lucide="arrow-up-right" style="width:12px;margin-right:2px;"></i> SALIDA / VENTA</span><?php endif; ?>
                            </td>
                            <td class="text-muted small"><?php echo htmlspecialchars($k['notes']??'—'); ?></td>
                            <td class="text-center fw-bold fs-6"><?php echo $k['qty']; ?></td>
                            <td class="text-end text-muted"><?php echo $fmt($k['precio']); ?></td>
                            <td class="text-end fw-bold text-dark"><?php echo $fmt((float)$k['qty']*(float)$k['precio']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php else: ?>
    <!-- ALERTA STOCK BAJO (Solo en resúmen general) -->
    <div class="col-lg-12">
        <?php if(!empty($result['stock_bajo'])): ?>
        <div class="alert alert-danger d-flex gap-3 align-items-start border border-danger bg-opacity-10 shadow-sm" style="border-radius:12px;">
            <i data-lucide="alert-triangle" style="width:24px;color:#dc2626;flex-shrink:0;"></i>
            <div class="w-100">
                <h6 class="fw-bold text-danger mb-2">¡Atención! Hay <?php echo count($result['stock_bajo']); ?> productos críticos</h6>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach(array_slice($result['stock_bajo'],0,8) as $b): ?>
                    <span class="badge bg-white text-danger border border-danger px-2 py-1"><?php echo htmlspecialchars($b['name']); ?> (Quedan: <?php echo $b['stock_actual']; ?>)</span>
                    <?php endforeach; ?>
                    <?php if(count($result['stock_bajo'])>8) echo '<span class="badge bg-white text-danger border border-danger px-2 py-1">+'.(count($result['stock_bajo'])-8).' más</span>'; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Tabla Maestros / Existencias -->
<div class="filtro-card shadow-sm p-4 border-0">
    <h6 class="fw-bold fs-6 mb-3"><?php echo $f_p ? 'Detalle de Valuación del Producto Seleccionado' : 'Valuación General y Stock en Tiempo Real'; ?></h6>
    <div class="table-responsive">
        <table class="table table-hover table-c border-top">
            <thead>
                <tr>
                    <th>Producto / SKU</th><th>Cat</th><th class="text-end">Costo</th>
                    <th class="text-end">P.Venta</th><th class="text-center">Ingresaron</th>
                    <th class="text-center">Salieron</th><th class="text-center">DISP.</th>
                    <th class="text-end text-success">Utilidad Bruta</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($result['data'] as $r): ?>
                <tr>
                    <td>
                        <div class="fw-bold" style="color:var(--primary);"><?php echo htmlspecialchars($r['producto']); ?></div>
                        <div class="small text-muted">SKU: <?php echo htmlspecialchars($r['sku']??'—'); ?></div>
                    </td>
                    <td><span class="badge bg-light text-secondary border"><?php echo htmlspecialchars($r['categoria']??'Gral'); ?></span></td>
                    <td class="text-end text-muted"><?php echo $fmt($r['cost_price']); ?></td>
                    <td class="text-end fw-500"><?php echo $fmt($r['sale_price']); ?></td>
                    <td class="text-center fw-bold text-success"><i data-lucide="plus" style="width:11px;margin-right:2px;"></i><?php echo number_format($r['total_entradas']); ?></td>
                    <td class="text-center fw-bold text-danger"><i data-lucide="minus" style="width:11px;margin-right:2px;"></i><?php echo number_format($r['total_salidas']); ?></td>
                    <td class="text-center">
                        <?php $s=$r['stock_actual']; $m=$r['min_stock']; ?>
                        <span class="stock-badge <?php echo $s<=$m?'b-critico':'b-ok'; ?> px-2 py-1 fs-6 d-inline-block" style="min-width:30px;"><?php echo $s; ?></span>
                    </td>
                    <td class="text-end text-success fw-800" style="font-size:14px;"><?php echo $fmt($r['utilidad_bruta']); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($result['data'])) echo '<tr><td colspan="8" class="text-center py-4 text-muted">No existen productos</td></tr>'; ?>
            </tbody>
        </table>
    </div>

    <?php if($totalPages > 1): ?>
    <div class="d-flex justify-content-end align-items-center mt-3 pt-3 border-top">
        <ul class="pagination pagination-sm mb-0">
            <li class="page-item <?php echo $page<=1?'disabled':''; ?>"><a class="page-link" href="?action=reporte_inventario<?php echo $urlArgs; ?>&page=<?php echo $page-1; ?>">Ant</a></li>
            <li class="page-item disabled"><span class="page-link"><?php echo $page; ?> / <?php echo $totalPages; ?></span></li>
            <li class="page-item <?php echo $page>=$totalPages?'disabled':''; ?>"><a class="page-link" href="?action=reporte_inventario<?php echo $urlArgs; ?>&page=<?php echo $page+1; ?>">Sig</a></li>
        </ul>
    </div>
    <?php endif; ?>
</div>

<script>
    lucide.createIcons();
    // jQuery necesario para select2 en caso de catálogos largos
    if(typeof $ !== 'undefined') { $(document).ready(function() { $('.select2').select2({theme:'bootstrap-5', placeholder:'Buscar...'}); }); }
</script>
<?php include 'views/layouts/footer.php'; ?>
