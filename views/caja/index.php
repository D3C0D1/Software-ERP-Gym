<?php include 'views/layouts/header.php'; ?>

<?php
$msg = $_SESSION['caja_msg'] ?? null;
unset($_SESSION['caja_msg']);

$fmt = fn($n) => '$ ' . number_format((float)$n, 0, ',', '.');
$medioLabel = ['cash' => 'Efectivo', 'transfer' => 'Transferencia', 'card' => 'Tarjeta', 'other' => 'Otro'];
?>

<style>
    :root {
        --primary: #d5023a;
    }

    .caja-card {
        background: #fff;
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, .04);
        border: 1px solid #f1f5f9;
    }

    .caja-stat {
        border-radius: 14px;
        padding: 20px 24px;
    }

    .caja-stat.verde {
        background: linear-gradient(135deg, #10b981, #059669);
    }

    .caja-stat.rojo {
        background: linear-gradient(135deg, #ef4444, #dc2626);
    }

    .caja-stat.azul {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    }

    .caja-stat.naranja {
        background: linear-gradient(135deg, #f59e0b, #d97706);
    }

    .caja-stat .val {
        font-size: 26px;
        font-weight: 800;
        color: #fff;
    }

    .caja-stat .lbl {
        font-size: 11px;
        color: rgba(255, 255, 255, .8);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .badge-abierta {
        background: rgba(16, 185, 129, .12);
        color: #059669;
        border: 1px solid #6ee7b7;
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .badge-cerrada {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fca5a5;
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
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

    .btn-primary-cr {
        background: var(--primary);
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 10px 24px;
        font-weight: 700;
        transition: all .2s;
    }

    .btn-primary-cr:hover {
        background: #a0012b;
        color: #fff;
        transform: translateY(-1px);
    }
</style>

<?php if ($msg): ?>
<div class="alert alert-<?php echo $msg['type']; ?> d-flex align-items-center gap-2 rounded-3 mb-4">
    <i data-lucide="<?php echo $msg['type'] === 'success' ? 'check-circle' : 'alert-circle'; ?>" style="width:18px;"></i>
    <?php echo htmlspecialchars($msg['text']); ?>
</div>
<?php
endif; ?>

<!-- Título -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-800 fs-5 mb-0 d-flex align-items-center gap-2">
            <i data-lucide="landmark" style="color:var(--primary);width:22px;"></i>
            Caja Diaria
        </h1>
        <small class="text-muted">
            <?php echo date('l, d \d\e F \d\e Y'); ?>
        </small>
    </div>
    <?php if ($cajaAbierta): ?>
    <span class="badge-abierta">🟢 CAJA ABIERTA</span>
    <?php
else: ?>
    <span class="badge-cerrada">🔴 CAJA CERRADA</span>
    <?php
endif; ?>
</div>

<!-- ═══ PANEL CAJA ABIERTA ═══ -->
<?php if ($cajaAbierta): ?>

<?php
    $totalIngresos = array_sum(array_column(array_filter($movimientos, fn($m) => $m['tipo'] === 'ingreso'), 'amount'));
    $totalEgresos = array_sum(array_column(array_filter($movimientos, fn($m) => $m['tipo'] === 'egreso'), 'amount'));
    $saldoActual = (float)$cajaAbierta['saldo_inicial'] + $totalIngresos - $totalEgresos;
?>

<!-- Métricas -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="caja-stat azul">
            <div class="lbl">Saldo inicial</div>
            <div class="val">
                <?php echo $fmt($cajaAbierta['saldo_inicial']); ?>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="caja-stat verde">
            <div class="lbl">Ingresos del día</div>
            <div class="val">
                <?php echo $fmt($totalIngresos); ?>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="caja-stat rojo">
            <div class="lbl">Egresos del día</div>
            <div class="val">
                <?php echo $fmt($totalEgresos); ?>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="caja-stat naranja">
            <div class="lbl">Saldo en caja</div>
            <div class="val">
                <?php echo $fmt($saldoActual); ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Movimientos -->
    <div class="col-lg-7">
        <div class="caja-card h-100">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i data-lucide="activity" style="width:16px;color:var(--primary);"></i>
                Movimientos del Día (
                <?php echo count($movimientos); ?>)
            </h6>
            <div style="max-height:350px;overflow-y:auto;">
                <?php if (empty($movimientos)): ?>
                <div class="text-center text-muted py-4">
                    <i data-lucide="inbox" style="width:32px;opacity:.3;"></i>
                    <div class="mt-2">Sin movimientos aún</div>
                </div>
                <?php
    else: ?>
                <?php foreach ($movimientos as $m): ?>
                <div class="mov-row <?php echo $m['tipo']; ?>">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-600 small">
                                <?php echo htmlspecialchars($m['descripcion']); ?>
                            </div>
                            <div class="text-muted" style="font-size:11px;">
                                <?php echo htmlspecialchars($m['concepto'] ?? ''); ?> &nbsp;·&nbsp;
                                <?php echo $medioLabel[$m['payment_method'] ?? 'cash'] ?? 'Cash'; ?>
                            </div>
                        </div>
                        <div class="fw-800 <?php echo $m['tipo'] === 'ingreso' ? 'text-success' : 'text-danger'; ?>">
                            <?php echo ($m['tipo'] === 'egreso' ? '- ' : '+ ') . $fmt($m['amount']); ?>
                        </div>
                    </div>
                </div>
                <?php
        endforeach; ?>
                <?php
    endif; ?>
            </div>
        </div>
    </div>

    <!-- Cierre de caja -->
    <div class="col-lg-5">
        <div class="caja-card">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i data-lucide="lock" style="width:16px;color:var(--primary);"></i>
                Cerrar Caja
            </h6>
            <!-- Totales por medio de pago -->
            <?php if (!empty($totales)): ?>
            <div class="mb-3">
                <small class="text-muted fw-bold text-uppercase">Por medio de pago</small>
                <?php foreach ($totales as $medio => $vals): ?>
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="small">
                        <?php echo $medioLabel[$medio] ?? $medio; ?>
                    </span>
                    <span class="small fw-bold text-success">+
                        <?php echo $fmt($vals['ingresos']); ?>
                    </span>
                </div>
                <?php
        endforeach; ?>
            </div>
            <?php
    endif; ?>

            <form method="POST" action="index.php?action=caja_cerrar">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Saldo físico contado <span
                            class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" step="100" name="saldo_fisico" class="form-control" placeholder="0"
                            required>
                    </div>
                    <div class="mt-1 small text-muted">
                        Saldo esperado: <strong>
                            <?php echo $fmt($saldoActual); ?>
                        </strong>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Observación</label>
                    <textarea name="observacion" class="form-control" rows="2"
                        placeholder="Diferencias, novedades..."></textarea>
                </div>
                <button type="submit" class="btn-primary-cr w-100 btn"
                    onclick="return confirm('¿Confirmas el cierre de caja?')">
                    <i data-lucide="lock" style="width:16px;"></i> Cerrar Caja
                </button>
            </form>
        </div>
    </div>
</div>

<!-- ═══ PANEL CAJA CERRADA → FORMULARIO APERTURA ═══ -->
<?php
else: ?>

<div class="row g-4">
    <div class="col-md-5">
        <div class="caja-card">
            <h6 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i data-lucide="unlock" style="width:16px;color:var(--primary);"></i>
                Apertura de Caja
            </h6>
            <p class="text-muted small mb-4">Ingresa el dinero físico disponible al abrir.</p>
            <form method="POST" action="index.php?action=caja_abrir">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Fecha</label>
                    <input type="text" class="form-control" value="<?php echo date('d/m/Y'); ?>" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Usuario</label>
                    <input type="text" class="form-control"
                        value="<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Saldo Inicial <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" step="100" name="saldo_inicial" class="form-control" placeholder="0"
                            required min="0">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Notas de apertura</label>
                    <textarea name="notas" class="form-control" rows="2" placeholder="Opcional"></textarea>
                </div>
                <button type="submit" class="btn-primary-cr w-100 btn">
                    <i data-lucide="unlock" style="width:16px;"></i> Abrir Caja Ahora
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-7">
        <div class="caja-card">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i data-lucide="history" style="width:16px;color:var(--primary);"></i>
                Últimos Cierres
            </h6>
            <?php if (empty($historial)): ?>
            <div class="text-center text-muted py-4">Sin cierres registrados aún.</div>
            <?php
    else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle" style="font-size:13px;">
                    <thead>
                        <tr class="text-muted" style="font-size:11px;text-transform:uppercase;">
                            <th>Fecha</th>
                            <th>Usuario</th>
                            <th>Ingresos</th>
                            <th>Egresos</th>
                            <th>Diferencia</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($historial as $h): ?>
                        <tr>
                            <td>
                                <?php echo date('d/m/Y', strtotime($h['fecha'])); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($h['usuario_nombre']); ?>
                            </td>
                            <td class="text-success fw-bold">
                                <?php echo $fmt($h['total_ingresos']); ?>
                            </td>
                            <td class="text-danger">
                                <?php echo $fmt($h['total_egresos']); ?>
                            </td>
                            <td class="fw-bold <?php echo (float)$h['diferencia'] < 0 ? 'text-danger' : 'text-success'; ?>">
                                <?php echo $fmt($h['diferencia']); ?>
                            </td>
                            <td>
                                <a href="index.php?action=caja_resumen&id=<?php echo $h['id']; ?>"
                                    class="btn btn-sm btn-outline-secondary" title="Ver detalle">
                                    <i data-lucide="eye" style="width:13px;"></i>
                                </a>
                                <a href="index.php?action=caja_pdf&id=<?php echo $h['id']; ?>"
                                    class="btn btn-sm btn-outline-danger" title="Descargar PDF" target="_blank">
                                    <i data-lucide="file-text" style="width:13px;"></i>
                                </a>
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
    </div>
</div>
<?php
endif; ?>

<script>lucide.createIcons();</script>
<?php include 'views/layouts/footer.php'; ?>