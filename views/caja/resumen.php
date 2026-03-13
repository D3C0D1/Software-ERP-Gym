<?php include 'views/layouts/header.php'; ?>

<?php
$fmt = fn($n) => '$ ' . number_format((float)$n, 0, ',', '.');
$medioLabel = ['cash' => 'Efectivo', 'transfer' => 'Transferencia', 'card' => 'Tarjeta', 'other' => 'Otro'];
$dif = (float)($caja['diferencia'] ?? 0);
?>

<style>
    :root {
        --primary: #d5023a;
    }

    .resumen-card {
        background: #fff;
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, .04);
        border: 1px solid #f1f5f9;
    }

    .stat-box {
        border-radius: 12px;
        padding: 16px 20px;
    }

    .stat-box.verde {
        background: rgba(16, 185, 129, .1);
        border: 1px solid #6ee7b7;
    }

    .stat-box.rojo {
        background: rgba(239, 68, 68, .1);
        border: 1px solid #fca5a5;
    }

    .stat-box.azul {
        background: rgba(59, 130, 246, .1);
        border: 1px solid #93c5fd;
    }

    .stat-box.amarillo {
        background: rgba(245, 158, 11, .1);
        border: 1px solid #fcd34d;
    }

    .stat-box .val {
        font-size: 22px;
        font-weight: 800;
    }

    .stat-box .lbl {
        font-size: 11px;
        color: #64748b;
        text-transform: uppercase;
    }

    .dif-ok {
        color: #059669;
    }

    .dif-err {
        color: #dc2626;
    }

    .mov-row.ingreso {
        border-left: 3px solid #10b981;
    }

    .mov-row.egreso {
        border-left: 3px solid #ef4444;
    }

    .mov-row {
        padding: 10px 14px;
        border-radius: 8px;
        background: #f8fafc;
        margin-bottom: 5px;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-800 fs-5 mb-0 d-flex align-items-center gap-2">
            <i data-lucide="check-circle" style="color:#10b981;width:22px;"></i>
            Resumen de Cierre de Caja
        </h1>
        <small class="text-muted">
            <?php echo date('d/m/Y', strtotime($caja['fecha'])); ?>
            &nbsp;·&nbsp;
            <?php echo htmlspecialchars($caja['usuario_nombre']); ?>
        </small>
    </div>
    <div class="d-flex gap-2">
        <a href="index.php?action=caja_pdf&id=<?php echo $caja['id']; ?>" class="btn btn-outline-danger"
            target="_blank">
            <i data-lucide="file-text" style="width:16px;"></i> Descargar PDF
        </a>
        <a href="index.php?action=caja" class="btn btn-outline-secondary">
            <i data-lucide="arrow-left" style="width:16px;"></i> Volver
        </a>
    </div>
</div>

<!-- Métricas de cierre -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-box azul">
            <div class="lbl">Saldo inicial</div>
            <div class="val text-primary">
                <?php echo $fmt($caja['saldo_inicial']); ?>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-box verde">
            <div class="lbl">Total ingresos</div>
            <div class="val text-success">
                <?php echo $fmt($caja['total_ingresos']); ?>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-box rojo">
            <div class="lbl">Total egresos</div>
            <div class="val text-danger">
                <?php echo $fmt($caja['total_egresos']); ?>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-box <?php echo $dif >= 0 ? 'verde' : 'rojo'; ?>">
            <div class="lbl">Diferencia</div>
            <div class="val <?php echo $dif >= 0 ? 'dif-ok' : 'dif-err'; ?>">
                <?php echo ($dif >= 0 ? '+' : '') . $fmt($dif); ?>
            </div>
        </div>
    </div>
</div>

<!-- Arqueo -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="resumen-card">
            <h6 class="fw-bold mb-3"><i data-lucide="calculator" style="width:16px;margin-right:6px;"></i>Arqueo de Caja
            </h6>
            <table class="table table-borderless" style="font-size:14px;">
                <tr>
                    <td class="text-muted">Saldo inicial</td>
                    <td class="fw-bold text-end">
                        <?php echo $fmt($caja['saldo_inicial']); ?>
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">+ Ingresos</td>
                    <td class="fw-bold text-success text-end">+
                        <?php echo $fmt($caja['total_ingresos']); ?>
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">− Egresos</td>
                    <td class="fw-bold text-danger text-end">−
                        <?php echo $fmt($caja['total_egresos']); ?>
                    </td>
                </tr>
                <tr class="border-top">
                    <td class="fw-bold">= Esperado</td>
                    <td class="fw-bold text-end">
                        <?php echo $fmt((float)$caja['saldo_inicial'] + (float)$caja['total_ingresos'] - (float)$caja['total_egresos']); ?>
                    </td>
                </tr>
                <tr>
                    <td class="fw-bold">Físico contado</td>
                    <td class="fw-bold text-end">
                        <?php echo $fmt($caja['saldo_final']); ?>
                    </td>
                </tr>
                <tr class="border-top">
                    <td class="fw-bold <?php echo $dif >= 0 ? 'text-success' : 'text-danger'; ?>">Diferencia</td>
                    <td class="fw-bold text-end <?php echo $dif >= 0 ? 'text-success' : 'text-danger'; ?>">
                        <?php echo ($dif >= 0 ? '+' : '') . $fmt($dif); ?>
                    </td>
                </tr>
            </table>
            <?php if (!empty($caja['observacion'])): ?>
            <div class="mt-2 p-2 rounded" style="background:#f8fafc;font-size:13px;">
                <strong>Obs:</strong>
                <?php echo htmlspecialchars($caja['observacion']); ?>
            </div>
            <?php
endif; ?>
        </div>
    </div>
    <div class="col-md-4">
        <div class="resumen-card">
            <h6 class="fw-bold mb-3"><i data-lucide="credit-card" style="width:16px;margin-right:6px;"></i>Por Medio de
                Pago</h6>
            <?php foreach ($totales as $medio => $vals): ?>
            <div class="d-flex justify-content-between py-2 border-bottom">
                <span>
                    <?php echo $medioLabel[$medio] ?? $medio; ?>
                </span>
                <div class="text-end">
                    <div class="text-success fw-bold" style="font-size:13px;">+
                        <?php echo $fmt($vals['ingresos']); ?>
                    </div>
                    <?php if ($vals['egresos'] > 0): ?>
                    <div class="text-danger" style="font-size:12px;">−
                        <?php echo $fmt($vals['egresos']); ?>
                    </div>
                    <?php
    endif; ?>
                </div>
            </div>
            <?php
endforeach; ?>
        </div>
    </div>
    <div class="col-md-4">
        <div class="resumen-card text-center d-flex flex-column justify-content-center">
            <?php if ($dif == 0): ?>
            <i data-lucide="check-circle-2" style="width:50px;height:50px;color:#10b981;margin:0 auto 12px;"></i>
            <div class="fw-bold fs-6 text-success">Caja cuadrada</div>
            <div class="text-muted small">Sin diferencias</div>
            <?php
elseif ($dif > 0): ?>
            <i data-lucide="trending-up" style="width:50px;height:50px;color:#10b981;margin:0 auto 12px;"></i>
            <div class="fw-bold fs-6 text-success">Sobrante</div>
            <div class="fw-bold fs-4 text-success">
                <?php echo $fmt($dif); ?>
            </div>
            <?php
else: ?>
            <i data-lucide="trending-down" style="width:50px;height:50px;color:#dc2626;margin:0 auto 12px;"></i>
            <div class="fw-bold fs-6 text-danger">Faltante</div>
            <div class="fw-bold fs-4 text-danger">
                <?php echo $fmt(abs($dif)); ?>
            </div>
            <?php
endif; ?>
        </div>
    </div>
</div>

<!-- Detalle de movimientos -->
<div class="resumen-card">
    <h6 class="fw-bold mb-3"><i data-lucide="list" style="width:16px;margin-right:6px;"></i>Detalle de Movimientos (
        <?php echo count($movimientos); ?>)
    </h6>
    <?php if (empty($movimientos)): ?>
    <div class="text-center text-muted py-3">Sin movimientos registrados.</div>
    <?php
else: ?>
    <div class="table-responsive">
        <table class="table align-middle" style="font-size:13px;">
            <thead class="table-light">
                <tr>
                    <th>Tipo</th>
                    <th>Descripción</th>
                    <th>Concepto</th>
                    <th>Medio</th>
                    <th class="text-end">Valor</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($movimientos as $m): ?>
                <tr>
                    <td>
                        <?php if ($m['tipo'] === 'ingreso'): ?>
                        <span class="badge" style="background:rgba(16,185,129,.15);color:#059669;">↑ Ingreso</span>
                        <?php
        else: ?>
                        <span class="badge" style="background:rgba(239,68,68,.12);color:#dc2626;">↓ Egreso</span>
                        <?php
        endif; ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($m['descripcion'] ?? ''); ?>
                    </td>
                    <td class="text-muted">
                        <?php echo htmlspecialchars($m['concepto'] ?? ''); ?>
                    </td>
                    <td>
                        <?php echo $medioLabel[$m['payment_method'] ?? 'cash'] ?? '—'; ?>
                    </td>
                    <td class="text-end fw-bold <?php echo $m['tipo'] === 'ingreso' ? 'text-success' : 'text-danger'; ?>">
                        <?php echo ($m['tipo'] === 'egreso' ? '− ' : '+ ') . $fmt($m['amount']); ?>
                    </td>
                </tr>
                <?php
    endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
endif; ?>
</div>

<script>lucide.createIcons();</script>
<?php include 'views/layouts/footer.php'; ?>