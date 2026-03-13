<?php include 'views/layouts/header.php'; ?>

<div class="container-fluid px-4 py-4" style="max-width: 1400px; margin: 0 auto;">

    <div class="d-flex align-items-center mb-4">
        <button class="btn btn-outline-secondary btn-sm px-3 rounded-2 fw-semibold"><i
                class="fas fa-arrow-left me-1"></i> Volver</button>
        <h2 class="mx-auto fw-bold text-dark text-uppercase mb-0" style="letter-spacing: 1px; font-size: 1.5rem;">
            Gestión de Pedidos</h2>
    </div>

    <!-- Stats Cards Area -->
    <div class="row g-3 mb-4 text-center">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <p class="text-secondary small mb-1 fw-bold">PEDIDOS TOTALES</p>
                <h3 class="mb-0 fw-bold" style="color: var(--brand-red);">12</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <p class="text-secondary small mb-1 fw-bold">PENDIENTES</p>
                <h3 class="mb-0 fw-bold" style="color: #ffc107;">4</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <p class="text-secondary small mb-1 fw-bold">COMPLETADOS</p>
                <h3 class="mb-0 fw-bold" style="color: #198754;">8</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <p class="text-secondary small mb-1 fw-bold">VENTA TOTAL</p>
                <h3 class="mb-0 fw-bold" style="color: var(--brand-red);">$ 450.000</h3>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0">
                <thead>
                    <tr style="background-color: var(--brand-red); color: white;">
                        <th class="py-3 px-3 fw-bold small text-start">Nro Pedido</th>
                        <th class="py-3 px-3 fw-bold small text-start">Cliente</th>
                        <th class="py-3 px-3 fw-bold small text-center">Fecha</th>
                        <th class="py-3 px-3 fw-bold small text-center">Estado</th>
                        <th class="py-3 px-3 fw-bold small text-center">Total</th>
                        <th class="py-3 px-3 fw-bold small text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-bottom" style="font-size: 0.9rem;">
                        <td class="py-3 px-3 fw-bold text-dark">#00125</td>
                        <td class="py-3 px-3 text-secondary">Consumidor Final</td>
                        <td class="py-3 px-3 text-center text-secondary">2026-02-26 10:15 am</td>
                        <td class="py-3 px-3 text-center">
                            <span class="badge rounded-pill bg-success-subtle text-success px-3">Completado</span>
                        </td>
                        <td class="py-3 px-3 text-center fw-bold text-dark">$ 35.000</td>
                        <td class="py-3 px-3 text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <button class="btn btn-sm btn-outline-danger p-1 rounded-circle border-0"><i
                                        class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-outline-danger p-1 rounded-circle border-0"><i
                                        class="fas fa-print"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-bottom" style="font-size: 0.9rem;">
                        <td class="py-3 px-3 fw-bold text-dark">#00124</td>
                        <td class="py-3 px-3 text-secondary">Juan Pérez</td>
                        <td class="py-3 px-3 text-center text-secondary">2026-02-26 09:45 am</td>
                        <td class="py-3 px-3 text-center">
                            <span
                                class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3">Pendiente</span>
                        </td>
                        <td class="py-3 px-3 text-center fw-bold text-dark">$ 22.000</td>
                        <td class="py-3 px-3 text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <button class="btn btn-sm btn-outline-danger p-1 rounded-circle border-0"><i
                                        class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-outline-danger p-1 rounded-circle border-0"><i
                                        class="fas fa-print"></i></button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include 'views/layouts/footer.php'; ?>