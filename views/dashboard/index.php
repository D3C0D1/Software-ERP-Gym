<?php include 'views/layouts/header.php'; ?>

<style>
    :root {
        --color-ingreso: #7367f0;
        --color-egreso: #ea5455;
        --color-utilidad: #28c76f;
        --color-deuda: #ff9f43;
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .dashboard-title {
        font-family: 'Orbitron', sans-serif;
        font-weight: 700;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #1e293b;
    }

    .filter-controls {
        display: flex;
        gap: 10px;
    }

    .filter-controls select {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        padding: 5px 15px;
        font-size: 14px;
        background: white;
    }

    /* Info Cards */
    .summary-card {
        border-radius: 12px;
        padding: 20px;
        color: white;
        position: relative;
        overflow: hidden;
        min-height: 100px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: none;
    }

    .card-ingreso {
        background: linear-gradient(118deg, #7367f0, rgba(115, 103, 240, 0.7));
    }

    .card-egreso {
        background: linear-gradient(118deg, #ea5455, rgba(234, 84, 85, 0.7));
    }

    .card-utilidad {
        background: linear-gradient(118deg, #28c76f, rgba(40, 199, 111, 0.7));
    }

    .card-deuda {
        background: linear-gradient(118deg, #ff9f43, rgba(255, 159, 67, 0.7));
    }

    .summary-card .label {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        opacity: 0.9;
        letter-spacing: 1px;
    }

    .summary-card .value {
        font-size: 24px;
        font-weight: 800;
        margin-top: 5px;
    }

    .summary-card .icon-bg {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        opacity: 0.3;
    }

    /* Containers */
    .chart-box {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        height: 100%;
        border: 1px solid #f1f5f9;
    }

    .box-title {
        font-weight: 700;
        font-size: 14px;
        color: #475569;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Tables */
    .dashboard-table {
        width: 100%;
        font-size: 13px;
    }

    .dashboard-table th {
        color: #94a3b8;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 11px;
        padding-bottom: 10px;
    }

    .dashboard-table td {
        padding: 12px 0;
        border-bottom: 1px solid #f8fafc;
        vertical-align: middle;
    }

    .badge-sector {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        color: white;
    }

    .bg-escuela {
        background-color: #7367f0;
    }

    .bg-gym {
        background-color: #334155;
    }

    .text-deuda {
        color: #ea5455;
        font-weight: 700;
    }

    .status-badge {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #64748b;
    }

    .stock-badge {
        width: 30px;
        height: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        color: white;
        font-weight: 700;
    }

    .stock-danger {
        background-color: #ea5455;
    }

    .stock-warning {
        background-color: #ff9f43;
    }

    .stock-ok {
        background-color: #28c76f;
    }

    .link-more {
        display: block;
        text-align: right;
        font-size: 11px;
        margin-top: 15px;
        color: #7367f0;
        text-decoration: none;
        font-weight: 600;
    }
</style>

<div class="dashboard-header">
    <div class="dashboard-title">
        <i data-lucide="layout-grid" style="color: #334155;"></i>
        Panorama Operativo 360°
    </div>
    <div class="filter-controls">
        <select>
            <option>Febrero</option>
        </select>
        <select>
            <option>2026</option>
        </select>
        <button class="btn btn-dark btn-sm rounded-3"><i data-lucide="filter" style="width: 16px;"></i></button>
    </div>
</div>

<!-- Stats row -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="summary-card card-ingreso">
            <div class="label">Ingreso Mensual</div>
            <div class="value">$ 1,320,000</div>
            <div class="icon-bg"><i data-lucide="trending-up" style="width: 45px; height: 45px;"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="summary-card card-egreso">
            <div class="label">Egreso Mensual</div>
            <div class="value">$ 250,000</div>
            <div class="icon-bg"><i data-lucide="trending-down" style="width: 45px; height: 45px;"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="summary-card card-utilidad">
            <div class="label">Utilidad Neta</div>
            <div class="value">$ 1,070,000</div>
            <div class="icon-bg"><i data-lucide="wallet" style="width: 45px; height: 45px;"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="summary-card card-deuda">
            <div class="label">Fugas o Deudas (Cartera)</div>
            <div class="value">$ 170,000</div>
            <div class="icon-bg"><i data-lucide="hand-metal" style="width: 45px; height: 45px;"></i></div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="chart-box">
            <div class="box-title"><i data-lucide="bar-chart-3"></i> Flujo Semestral (Ingresos vs Egresos)</div>
            <canvas id="flujoChart" height="200"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="chart-box">
            <div class="box-title"><i data-lucide="pie-chart"></i> Unidades de Negocio</div>
            <div style="height: 250px;">
                <canvas id="unidadesChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="chart-box" style="border-top: 3px solid #ea5455;">
            <div class="box-title" style="color: #ea5455;"><i data-lucide="alert-triangle"></i> PRÓXIMOS VENCIMIENTOS Y
                MORA</div>
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Sector</th>
                        <th>Deuda Pendiente</th>
                        <th>Aviso</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Pedrito Gomez</strong></td>
                        <td><span class="badge-sector bg-escuela">Escuela</span></td>
                        <td class="text-deuda">$ 50,000</td>
                        <td>
                            <div class="status-badge"><i data-lucide="clock" style="width: 14px;"></i> Pendiente</div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Juancho Perez</strong></td>
                        <td><span class="badge-sector bg-escuela">Escuela</span></td>
                        <td class="text-deuda">$ 50,000</td>
                        <td>
                            <div class="status-badge"><i data-lucide="clock" style="width: 14px;"></i> Pendiente</div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Roberto Carlos</strong></td>
                        <td><span class="badge-sector bg-gym">Gym</span></td>
                        <td class="text-deuda">$ 20,000</td>
                        <td>
                            <div class="status-badge"><i data-lucide="clock" style="width: 14px;"></i> Pendiente</div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Camila Andrea</strong></td>
                        <td><span class="badge-sector bg-gym">Gym</span></td>
                        <td class="text-deuda">$ 8,000</td>
                        <td>
                            <div class="status-badge"><i data-lucide="clock" style="width: 14px;"></i> Pendiente</div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Andres Felipe</strong></td>
                        <td><span class="badge-sector bg-gym">Gym</span></td>
                        <td class="text-deuda">$ 60,000</td>
                        <td>
                            <div class="status-badge"><i data-lucide="clock" style="width: 14px;"></i> Pendiente</div>
                        </td>
                    </tr>
                </tbody>
            </table>
            <a href="#" class="link-more">Ver todos...</a>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="chart-box" style="border-top: 3px solid #ff9f43;">
            <div class="box-title" style="color: #ff9f43;"><i data-lucide="package-search"></i> ALERTAS DE STOCK BAJO
                (AGOTÁNDOSE)</div>
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Tipo</th>
                        <th>Existencias</th>
                        <th>Aviso</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Proteina Whey Lb</strong></td>
                        <td class="text-muted">Suplementos</td>
                        <td>
                            <div class="stock-badge stock-danger">1</div>
                        </td>
                        <td><i data-lucide="arrow-down" class="text-danger" style="width: 16px;"></i></td>
                    </tr>
                    <tr>
                        <td><strong>Gatorade Azul 500ml</strong></td>
                        <td class="text-muted">Nevera</td>
                        <td>
                            <div class="stock-badge stock-danger">2</div>
                        </td>
                        <td><i data-lucide="arrow-down" class="text-danger" style="width: 16px;"></i></td>
                    </tr>
                    <tr>
                        <td><strong>Camiseta Entreno CR10</strong></td>
                        <td class="text-muted">Ropa</td>
                        <td>
                            <div class="stock-badge stock-danger">3</div>
                        </td>
                        <td><i data-lucide="arrow-down" class="text-danger" style="width: 16px;"></i></td>
                    </tr>
                    <tr>
                        <td><strong>gatorade azul</strong></td>
                        <td class="text-muted">Nevera</td>
                        <td>
                            <div class="stock-badge stock-warning">5</div>
                        </td>
                        <td><i data-lucide="arrow-down" class="text-danger" style="width: 16px;"></i></td>
                    </tr>
                    <tr>
                        <td><strong>Gorras CR10</strong></td>
                        <td class="text-muted">Ropa</td>
                        <td>
                            <div class="stock-badge stock-warning">10</div>
                        </td>
                        <td><i data-lucide="check" class="text-success" style="width: 16px;"></i></td>
                    </tr>
                </tbody>
            </table>
            <a href="index.php?action=inventory" class="link-more">Abastecer inventario...</a>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        lucide.createIcons();

        // Bar Chart (Flujo Semestral)
        const ctxFlujo = document.getElementById('flujoChart').getContext('2d');
        new Chart(ctxFlujo, {
            type: 'bar',
            data: {
                labels: ['Sep 25', 'Oct 25', 'Nov 25', 'Dic 25', 'Ene 26', 'Feb 26'],
                datasets: [
                    {
                        label: 'Ingresos Históricos',
                        data: [700, 1000, 1500, 2500, 2000, 1200],
                        backgroundColor: '#28c76f',
                        borderRadius: 5,
                        barThickness: 25,
                    },
                    {
                        label: 'Egresos / Gastos',
                        data: [1000, 500, 300, 2800, 300, 300],
                        backgroundColor: '#ea5455',
                        borderRadius: 5,
                        barThickness: 25,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', align: 'end', labels: { boxWidth: 12, usePointStyle: true } }
                },
                scales: {