<?php include 'views/layouts/header.php'; ?>

<div class="container-fluid px-4 py-4" style="max-width: 1400px; margin: 0 auto;">

    <div class="d-flex align-items-center mb-4">
        <button class="btn btn-outline-secondary btn-sm px-3 rounded-2 fw-semibold"><i
                class="fas fa-arrow-left me-1"></i> Volver</button>
        <h2 class="mx-auto fw-bold text-dark text-uppercase mb-0" style="letter-spacing: 1px; font-size: 1.5rem;">
            Cuadres de Caja</h2>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label text-secondary small fw-bold">Desde</label>
                <input type="date" class="form-control" value="2026-02-26"
                    style="border: 1px solid #dee2e6; border-radius: 8px;">
            </div>
            <div class="col-md-6">
                <label class="form-label text-secondary small fw-bold">Hasta</label>
                <input type="date" class="form-control" value="2026-02-26"
                    style="border: 1px solid #dee2e6; border-radius: 8px;">
            </div>
            <div class="col-md-4">
                <select class="form-select" style="border: 1px solid #dee2e6; border-radius: 8px;">
                    <option selected>-- Caja --</option>
                    <option>Caja Principal</option>
                </select>
            </div>
            <div class="col-md-4">
                <select class="form-select" style="border: 1px solid #dee2e6; border-radius: 8px;">
                    <option selected>-- Responsable --</option>
                    <option>Carlos Administrador</option>
                </select>
            </div>
            <div class="col-md-4">
                <select class="form-select" style="border: 1px solid #dee2e6; border-radius: 8px;">
                    <option selected>-- Estado --</option>
                    <option>Abierta</option>
                    <option>Cerrada</option>
                </select>
            </div>
            <div class="col-12 text-end mt-4">
                <button class="btn btn-danger text-white px-4 py-2 rounded-pill fw-bold"
                    style="background-color: var(--brand-red);">Buscar</button>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <button class="btn btn-danger text-white px-4 py-2 rounded-pill fw-bold"
            style="background-color: var(--brand-red);">Nueva</button>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0">
                <thead>
                    <tr style="background-color: var(--brand-red); color: white;">
                        <th class="py-3 px-3 fw-bold small text-start">Fecha Inicio</th>
                        <th class="py-3 px-3 fw-bold small text-start">Fecha Fin</th>
                        <th class="py-3 px-3 fw-bold small text-center">Nombre de Caja</th>
                        <th class="py-3 px-3 fw-bold small text-center">Responsable</th>
                        <th class="py-3 px-3 fw-bold small text-center">Total Inicial</th>
                        <th class="py-3 px-3 fw-bold small text-center">Total Final</th>
                        <th class="py-3 px-3 fw-bold small text-center">Cerrada</th>
                        <th class="py-3 px-3 fw-bold small text-center">Productos</th>
                        <th class="py-3 px-3 fw-bold small text-center">Pedidos</th>
                        <th class="py-3 px-3 fw-bold small text-center">Comprobante diario</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-bottom" style="font-size: 0.9rem;">
                        <td class="py-3 px-3 text-secondary">2026-02-23 02:20:30 pm</td>
                        <td class="py-3 px-3 text-secondary"></td>
                        <td class="py-3 px-3 text-center text-dark opacity-75">Caja Principal</td>
                        <td class="py-3 px-3 text-center text-dark opacity-75">Carlos Administrador</td>
                        <td class="py-3 px-3 text-center fw-bold text-dark">$ 50.000</td>
                        <td class="py-3 px-3 text-center fw-bold text-dark">$ 0</td>
                        <td class="py-3 px-3 text-center text-secondary">No</td>
                        <td class="py-3 px-3 text-center">
                            <button class="btn btn-sm btn-danger px-3 rounded-pill fw-bold"
                                style="background-color: var(--brand-red); font-size: 0.75rem;">Ver</button>
                        </td>
                        <td class="py-3 px-3 text-center">
                            <button class="btn btn-sm btn-outline-danger px-4 rounded-pill fw-bold bg-white"
                                style="border: 1px solid #dc3545; font-size: 0.75rem; color: #dc3545;">Ver
                                facturas</button>
                        </td>
                        <td class="py-3 px-3 text-center">
                            <button class="btn btn-sm btn-outline-danger rounded-circle p-2"
                                style="border: 1px solid #dc3545; color: #dc3545;">
                                <i class="fas fa-print"></i>
                            </button>
                        </td>
                    </tr>
                    <tr class="border-bottom" style="font-size: 0.9rem;">
                        <td class="py-3 px-3 text-secondary">2026-02-23 02:20:16 pm</td>
                        <td class="py-3 px-3 text-secondary"></td>
                        <td class="py-3 px-3 text-center text-dark opacity-75">Caja Principal</td>
                        <td class="py-3 px-3 text-center text-dark opacity-75">Carlos Administrador</td>
                        <td class="py-3 px-3 text-center fw-bold text-dark">$ 50.000</td>
                        <td class="py-3 px-3 text-center fw-bold text-dark">$ 0</td>
                        <td class="py-3 px-3 text-center text-secondary">No</td>
                        <td class="py-3 px-3 text-center">
                            <button class="btn btn-sm btn-danger px-3 rounded-pill fw-bold"
                                style="background-color: var(--brand-red); font-size: 0.75rem;">Ver</button>
                        </td>
                        <td class="py-3 px-3 text-center">
                            <button class="btn btn-sm btn-outline-danger px-4 rounded-pill fw-bold bg-white"
                                style="border: 1px solid #dc3545; font-size: 0.75rem; color: #dc3545;">Ver
                                facturas</button>
                        </td>
                        <td class="py-3 px-3 text-center">
                            <button class="btn btn-sm btn-outline-danger rounded-circle p-2"
                                style="border: 1px solid #dc3545; color: #dc3545;">
                                <i class="fas fa-print"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-light border-0 p-3 d-flex justify-content-between align-items-center">
            <span class="text-secondary small">Total: 2 - Página: 1 / 1</span>

            <div class="d-flex align-items-center gap-2">
                <span class="text-secondary small">Mostrar:</span>
                <select class="form-select form-select-sm" style="width: auto;">
                    <option selected>10</option>
                </select>

                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item"><a class="page-link text-secondary" href="#">Primero</a></li>
                        <li class="page-item"><a class="page-link text-secondary" href="#">Anterior</a></li>
                        <li class="page-item active"><a class="page-link bg-danger border-danger text-white px-2"
                                href="#">1</a></li>
                        <li class="page-item"><a class="page-link text-danger border-0" href="#">2</a></li>
                        <li class="page-item"><a class="page-link text-danger border-0" href="#">3</a></li>
                        <li class="page-item"><a class="page-link text-danger" href="#">Siguiente</a></li>
                        <li class="page-item"><a class="page-link text-danger" href="#">Último</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

</div>

<?php include 'views/layouts/footer.php'; ?>