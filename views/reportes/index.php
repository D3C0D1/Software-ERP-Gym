<?php include 'views/layouts/header.php'; ?>

<style>
:root { --primary:#d5023a; }
.report-card { background:#fff; border-radius:18px; padding:24px; box-shadow:0 10px 25px rgba(0,0,0,0.02); border:1px solid rgba(0,0,0,0.05); transition:all .2s ease; text-decoration:none!important; color:inherit; display:flex; gap:20px; align-items:flex-start; height:100%; border-left:4px solid transparent; }
.report-card:hover { transform:translateY(-3px); box-shadow:0 15px 35px rgba(0,0,0,0.05); border-left:4px solid var(--primary); }
.rc-icon { width:52px; height:52px; background:rgba(213,2,58,.08); color:var(--primary); border-radius:14px; display:flex; align-items:center; justify-content:center; flex-shrink:0;}
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-800 fs-4 mb-0 d-flex align-items-center gap-2">
        <i data-lucide="bar-chart-3" style="color:var(--primary);width:26px;"></i>
        Centro de Reportes
    </h1>
</div>

<div class="row g-4">
    <!-- 1. Cartera -->
    <div class="col-md-6 col-lg-4">
        <a href="index.php?action=reporte_cartera" class="report-card">
            <div class="rc-icon"><i data-lucide="calculator" stroke-width="2.5" style="width:24px;"></i></div>
            <div>
                <h6 class="fw-bold mb-1">Cuentas por Cobrar</h6>
                <p class="text-muted small mb-0 lh-sm">Deuda por jugador, total adeudado, periodos pendientes y listado por categoría.</p>
            </div>
        </a>
    </div>

    <!-- 2. Ingresos -->
    <div class="col-md-6 col-lg-4">
        <a href="index.php?action=reporte_ingresos" class="report-card">
            <div class="rc-icon"><i data-lucide="trending-up" stroke-width="2.5" style="width:24px;"></i></div>
            <div>
                <h6 class="fw-bold mb-1">Ingresos y Pagos</h6>
                <p class="text-muted small mb-0 lh-sm">Historial de mensualidades e inscripciones, recaudos y cierre por medios de pago.</p>
            </div>
        </a>
    </div>

    <!-- 3. Inventario -->
    <div class="col-md-6 col-lg-4">
        <a href="index.php?action=reporte_inventario" class="report-card">
            <div class="rc-icon"><i data-lucide="package-search" stroke-width="2.5" style="width:24px;"></i></div>
            <div>
                <h6 class="fw-bold mb-1">Inventario y Stock</h6>
                <p class="text-muted small mb-0 lh-sm">Kardex por producto, alerta de stock crítico, entradas, salidas y proyecciones.</p>
            </div>
        </a>
    </div>

    <!-- 4. Jugadores -->
    <div class="col-md-6 col-lg-4">
        <a href="index.php?action=reporte_jugadores" class="report-card">
            <div class="rc-icon"><i data-lucide="users" stroke-width="2.5" style="width:24px;"></i></div>
            <div>
                <h6 class="fw-bold mb-1">Métricas de Jugadores</h6>
                <p class="text-muted small mb-0 lh-sm">Nuevos ingresos, activos vs retirados, estadísticas y documentos pendientes obligatorios.</p>
            </div>
        </a>
    </div>
</div>

<script>lucide.createIcons();</script>
<?php include 'views/layouts/footer.php'; ?>
