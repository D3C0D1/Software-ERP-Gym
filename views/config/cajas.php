<?php include 'views/layouts/header.php'; ?>

<div class="container-fluid" style="padding: 20px 30px; max-width: 1250px; margin: 0 auto;">

    <!-- Tab Navigation -->
    <div class="d-flex flex-wrap justify-content-center gap-3 mb-5">
        <a href="index.php?action=config"
            class="btn bg-white text-secondary d-flex align-items-center gap-2 rounded-pill shadow-sm border px-4 py-2"
            style="font-weight: 600;">
            <i class="fas fa-store"></i> General
        </a>
        <a href="index.php?action=integrations"
            class="btn bg-white text-secondary d-flex align-items-center gap-2 rounded-pill shadow-sm border px-4 py-2"
            style="font-weight: 600;">
            <i class="fas fa-plug"></i> Integraciones
        </a>
        <a href="index.php?action=cajas"
            class="btn text-white d-flex align-items-center gap-2 rounded-pill shadow-sm px-4 py-2"
            style="background-color: var(--brand-red); font-weight: 600;">
            <i class="fas fa-cash-register"></i> Cajas
        </a>
    </div>

    <!-- Content Title -->
    <div class="text-center mb-4">
        <h4 class="fw-bold" style="color: var(--brand-red);">Cajas disponibles: 1</h4>
    </div>

    <!-- Actions Area -->
    <div class="d-flex justify-content-end gap-2 mb-3">
        <button class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold bg-white"
            style="border: 1px solid #dc3545;">
            <i class="fas fa-sync-alt me-1"></i> Refrescar
        </button>
        <button class="btn btn-sm text-white rounded-pill px-3 fw-bold" style="background-color: var(--brand-red);">
            <i class="fas fa-plus me-1"></i> Nuevo
        </button>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0">
                <thead>
                    <tr style="background-color: var(--brand-red); color: white;">
                        <th class="py-3 px-4 fw-bold" style="font-size: 0.9rem;">Nombre</th>
                        <th class="py-3 px-3 fw-bold text-center" style="font-size: 0.9rem;">Estado</th>
                        <th class="py-3 px-3 fw-bold text-center" style="font-size: 0.9rem;">Responsable</th>
                        <th class="py-3 px-3 fw-bold text-center" style="font-size: 0.9rem;">Abierta</th>
                        <th class="py-3 px-3 fw-bold text-center" style="font-size: 0.9rem;">Fecha creación</th>
                        <th class="py-3 px-4 fw-bold text-center" style="font-size: 0.9rem;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="background-color: #f1f1f1;">
                        <td class="py-3 px-4 fw-bold text-dark opacity-75">Caja Principal</td>
                        <td class="py-3 px-3 text-center">
                            <span class="badge rounded-pill px-3"
                                style="background-color: #198754; font-size: 0.75rem;">Activa</span>
                        </td>
                        <td class="py-3 px-3 text-center text-dark opacity-75 fw-semibold">Carlos Administrador</td>
                        <td class="py-3 px-3 text-center fw-bold" style="color: #198754;">Abierto</td>
                        <td class="py-3 px-3 text-center text-secondary" style="font-size: 0.85rem;">2026-02-23 08:24:41
                        </td>
                        <td class="py-3 px-4 text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-sm btn-outline-danger rounded-pill bg-white px-3"
                                    style="font-size: 0.8rem; border: 1px solid #dc3545;">
                                    <i class="fas fa-pencil-alt me-1"></i> Editar
                                </button>
                                <button class="btn btn-sm btn-outline-danger rounded-pill bg-white px-3"
                                    style="font-size: 0.8rem; border: 1px solid #dc3545;">
                                    <i class="fas fa-trash-alt me-1"></i> Eliminar
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include 'views/layouts/footer.php'; ?>