<?php include 'views/layouts/header.php'; ?>
<?php
$fmt = fn($n) => '$ ' . number_format((float)$n, 0, ',', '.');
$f_est = $_GET['estado'] ?? '';
$f_cat = $_GET['categoria'] ?? '';
$f_d = $_GET['desde'] ?? '';
$f_h = $_GET['hasta'] ?? '';
$urlArgs = "&estado=".urlencode($f_est)."&categoria=".urlencode($f_cat)."&desde=".urlencode($f_d)."&hasta=".urlencode($f_h);
$page = $result['page'] ?? max(1, (int)($_GET['page']??1));
$totalPages = $result['pages'] ?? 1;

$statusBadge = [
    'active'   => '<span class="badge bg-success bg-opacity-10 text-success border border-success px-2 py-1">Activo</span>',
    'inactive' => '<span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary px-2 py-1">Inactivo</span>',
    'retired'  => '<span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-2 py-1">Retirado</span>'
];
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
        <h1 class="fw-800 fs-4 mb-0"><i data-lucide="users" style="color:var(--primary);width:24px;"></i> Métricas de Jugadores / Clientes</h1>
    </div>
    <div class="d-flex gap-2">
        <a href="index.php?action=reporte_jugadores<?php echo $urlArgs; ?>&export=csv" class="btn btn-outline-success btn-sm fw-bold"><i data-lucide="file-spreadsheet" style="width:16px;"></i> CSV</a>
        <a href="index.php?action=reporte_jugadores<?php echo $urlArgs; ?>&export=pdf" class="btn btn-outline-danger btn-sm fw-bold"><i data-lucide="file-text" style="width:16px;"></i> PDF</a>
    </div>
</div>

<div class="filtro-card mb-4">
    <form method="GET" action="index.php" class="row g-2 align-items-end">
        <input type="hidden" name="action" value="reporte_jugadores">
        <div class="col-md-2">
            <label class="form-label small mb-1 fw-bold">Estado</label>
            <select name="estado" class="form-select form-select-sm">
                <option value="">Todos</option>
                <option value="active" <?php if($f_est==='active') echo 'selected'; ?>>Activo</option>
                <option value="inactive" <?php if($f_est==='inactive') echo 'selected'; ?>>Inactivo</option>
                <option value="retired" <?php if($f_est==='retired') echo 'selected'; ?>>Retirado</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small mb-1 fw-bold">Cat / Grupo</label>
            <select name="categoria" class="form-select form-select-sm">
                <option value="">Todas</option>
                <?php foreach($result['categorias'] as $c): ?>
                <option value="<?php echo htmlspecialchars($c); ?>" <?php if($f_cat===$c) echo 'selected'; ?>><?php echo htmlspecialchars($c); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1 fw-bold">Inscripción Desde</label>
            <input type="date" name="desde" class="form-control form-control-sm" value="<?php echo htmlspecialchars($f_d); ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1 fw-bold">Inscripción Hasta</label>
            <input type="date" name="hasta" class="form-control form-control-sm" value="<?php echo htmlspecialchars($f_h); ?>">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary btn-sm w-100" style="background:var(--primary);border:none;">
                <i data-lucide="filter" style="width:14px;"></i> Filtrar Población
            </button>
        </div>
    </form>
</div>

<?php $t = $result['totales']; ?>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-k"><div class="lbl">Masa Total Histo.</div><div class="val text-dark"><?php echo number_format($t['total']); ?> Pls.</div></div></div>
    <div class="col-md-3"><div class="stat-k" style="border-left-color:#10b981;"><div class="lbl">Activos Hoy</div><div class="val text-success"><?php echo number_format($t['activos']); ?> Pls.</div></div></div>
    <div class="col-md-3"><div class="stat-k" style="border-left-color:#dc2626;"><div class="lbl">Retirados/Inact</div><div class="val text-danger"><?php echo number_format((int)$t['inactivos']+(int)$t['retirados']); ?> Pls.</div></div></div>
    <div class="col-md-3"><div class="stat-k" style="border-left-color:#3b82f6;"><div class="lbl">Ingresos (30 d)</div><div class="val text-primary fw-800">🚀 +<?php echo number_format($t['nuevos_30d']); ?></div></div></div>
</div>

<!-- Tabla Detalle -->
<div class="filtro-card shadow-sm p-4 border-0">
    <h6 class="fw-bold fs-6 mb-3">Expediente General</h6>
    <div class="table-responsive">
        <table class="table table-hover table-c border-top">
            <thead>
                <tr>
                    <th>Nombre y Documento</th><th>Est.</th><th>Cat. y Contacto</th>
                    <th class="text-center">Antigüedad</th>
                    <th class="text-center" title="Documentos Físicos Obligatorios Faltantes">Docs <i data-lucide="info" style="width:12px"></i></th>
                    <th class="text-end" title="Deuda Monetaria">Riesgo / Deuda <i data-lucide="info" style="width:12px"></i></th>
                    <th class="text-center"></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($result['data'] as $r): ?>
                <tr>
                    <td>
                        <div class="fw-bold fs-6 text-dark" style="color:var(--primary)!important;"><?php echo htmlspecialchars($r['last_name'].', '.$r['first_name']); ?></div>
                        <div class="small text-muted"><i data-lucide="id-card" style="width:12px;margin-bottom:2px;"></i> <?php echo htmlspecialchars($r['document_no']); ?></div>
                    </td>
                    <td><?php echo $statusBadge[$r['status']??'inactive']; ?></td>
                    <td>
                        <div class="fw-500 mb-1"><span class="badge border text-dark"><?php echo htmlspecialchars($r['category']??'S-Cat'); ?></span></div>
                        <div class="small text-muted" style="font-size:10px;"><i data-lucide="phone" style="width:9px;"></i> <?php echo htmlspecialchars($r['phone']??'—'); ?></div>
                    </td>
                    <td class="text-center small text-muted">
                        <?php if($r['enrollment_date']): ?>
                            Desde: <?php echo date('m/Y',strtotime($r['enrollment_date'])); ?><br>
                            (<?php $d=date_diff(date_create($r['enrollment_date']),date_create()); echo $d->y>0 ? $d->y.'a '.$d->m.'m' : $d->m.'m'; ?>)
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if($r['docs_pendientes']>0): ?>
                            <span class="badge bg-danger rounded-pill fw-bold" title="Faltan documentos obligatorios!"><?php echo $r['docs_pendientes']; ?> pend.</span>
                        <?php else: ?>
                            <i data-lucide="check-circle-2" class="text-success" style="width:18px;"></i>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <?php if($r['deuda_total']>0): ?>
                            <div class="fw-800 text-danger" style="font-size:13px;"><?php echo $fmt($r['deuda_total']); ?></div>
                            <div class="text-muted" style="font-size:10px;">(Debe <?php echo $r['meses_deuda']; ?> per.)</div>
                        <?php else: ?>
                            <div class="small fw-bold text-success">Al día</div>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <a href="index.php?action=players_edit&id=<?php echo $r['id']; ?>" class="btn btn-outline-secondary btn-sm" title="Ir al Perfil" target="_blank"><i data-lucide="external-link" style="width:14px;"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($result['data'])) echo '<tr><td colspan="7" class="text-center py-4 text-muted">Sin jugadores en este cruce de filtros</td></tr>'; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <?php if($totalPages > 1): ?>
    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
        <small class="text-muted">Total de registros: <?php echo $result['total_rows']; ?></small>
        <ul class="pagination pagination-sm mb-0">
            <li class="page-item <?php echo $page<=1?'disabled':''; ?>"><a class="page-link" href="?action=reporte_jugadores<?php echo $urlArgs; ?>&page=<?php echo $page-1; ?>">Ant</a></li>
            <li class="page-item disabled"><span class="page-link">Pág <?php echo $page; ?> de <?php echo $totalPages; ?></span></li>
            <li class="page-item <?php echo $page>=$totalPages?'disabled':''; ?>"><a class="page-link" href="?action=reporte_jugadores<?php echo $urlArgs; ?>&page=<?php echo $page+1; ?>">Sig</a></li>
        </ul>
    </div>
    <?php endif; ?>
</div>

<script>lucide.createIcons();</script>
<?php include 'views/layouts/footer.php'; ?>
