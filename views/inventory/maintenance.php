<?php require_once 'views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold fs-3 text-dark text-uppercase mb-0" style="letter-spacing: -0.5px;">Mantenimiento</h2>
    <div class="d-flex gap-2">
        <button class="btn btn-danger btn-sm px-3 rounded-2 fw-bold" data-bs-toggle="modal"
            data-bs-target="#addMaintenanceModal"><i class="fas fa-plus me-1"></i> Nuevo</button>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">

        <!-- Stats Area -->
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">

            <div class="d-flex gap-2">
                <button class="btn btn-sm text-white fw-bold px-3 py-2"
                    style="background-color: #0dcaf0; border-radius: 4px;">Por vencer</button>
                <button class="btn btn-sm text-white fw-bold px-3 py-2"
                    style="background-color: var(--brand-red); border-radius: 4px;">Vence hoy</button>
                <button class="btn btn-sm text-white fw-bold px-3 py-2"
                    style="background-color: #d8133b; border-radius: 4px;">Vencida</button>
                <button class="btn btn-sm text-white fw-bold px-3 py-2"
                    style="background-color: #198754; border-radius: 4px;">Vigente</button>
            </div>

            <div class="d-flex text-center px-4" style="gap: 3rem;">
                <div class="text-danger">
                    <h2 class="fw-bold mb-0">0</h2>
                    <small class="fw-bold" style="font-size: 0.75rem;">VENCIDAS</small>
                </div>
                <div class="text-secondary">
                    <h2 class="fw-bold mb-0">0</h2>
                    <small class="fw-bold" style="font-size: 0.75rem;">VENCE HOY</small>
                </div>
                <div class="text-secondary">
                    <h2 class="fw-bold mb-0">2</h2>
                    <small class="fw-bold" style="font-size: 0.75rem;">POR VENCER</small>
                </div>
                <div class="text-secondary">
                    <h2 class="fw-bold mb-0">1</h2>
                    <small class="fw-bold" style="font-size: 0.75rem;">VIGENTE</small>
                </div>
            </div>

        </div>

        <!-- Table Area -->
        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0" style="min-width: 900px;">
                <thead>
                    <tr style="background-color: var(--brand-red); color: white;">
                        <th class="py-3 px-3 fw-bold" style="font-size: 0.85rem; border-radius: 4px 0 0 4px;">EQUIPO
                        </th>
                        <th class="py-3 px-2 fw-bold" style="font-size: 0.85rem;">MANTENIMIENTO</th>
                        <th class="py-3 px-2 fw-bold" style="font-size: 0.85rem;">FECHA ÚLTIMO</th>
                        <th class="py-3 px-2 fw-bold" style="font-size: 0.85rem;">CONDICIÓN</th>
                        <th class="py-3 px-2 fw-bold" style="font-size: 0.85rem;">FRECUENCIA</th>
                        <th class="py-3 px-2 fw-bold" style="font-size: 0.85rem;">FECHA PRÓXIMO</th>
                        <th class="py-3 px-2 fw-bold text-center" style="font-size: 0.85rem;">ESTADO</th>
                        <th class="py-3 px-3 fw-bold text-center"
                            style="font-size: 0.85rem; border-radius: 0 4px 4px 0;">ACCIONES</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <tr class="border-bottom" style="font-size: 0.9rem;">
                        <td class="px-3 py-3">
                            <strong class="text-dark">Refrigerador Industrial</strong>
                        </td>
                        <td class="px-2 py-3 text-secondary">
                            Limpieza de filtros
                        </td>
                        <td class="px-2 py-3 text-secondary">
                            15/02/2026
                        </td>
                        <td class="px-2 py-3">
                            <span class="badge"
                                style="background-color: #d1e7dd; color: #0f5132; border-radius: 12px; font-weight: normal; padding: 0.35em 0.8em;">Buena</span>
                        </td>
                        <td class="px-2 py-3 text-secondary">
                            Mensual
                        </td>
                        <td class="px-2 py-3 text-secondary">
                            15/03/2026
                        </td>
                        <td class="px-2 py-3 text-center fw-bold" style="color: #198754;">
                            Vigente
                        </td>
                        <td class="px-3 py-3 text-center">
                            <button class="btn btn-sm text-danger p-0 me-2"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-sm text-danger p-0"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>

                    <tr class="border-bottom" style="font-size: 0.9rem;">
                        <td class="px-3 py-3">
                            <strong class="text-dark">Extractor de Grasa</strong>
                        </td>
                        <td class="px-2 py-3 text-secondary">
                            Limpieza profunda
                        </td>
                        <td class="px-2 py-3 text-secondary">
                            02/02/2026
                        </td>
                        <td class="px-2 py-3">
                            <span class="badge"
                                style="background-color: #d1e7dd; color: #0f5132; border-radius: 12px; font-weight: normal; padding: 0.35em 0.8em;">Buena</span>
                        </td>
                        <td class="px-2 py-3 text-secondary">
                            Mensual
                        </td>
                        <td class="px-2 py-3 text-secondary">
                            02/03/2026
                        </td>
                        <td class="px-2 py-3 text-center fw-bold text-secondary">
                            Por vencer
                        </td>
                        <td class="px-3 py-3 text-center">
                            <button class="btn btn-sm text-danger p-0 me-2"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-sm text-danger p-0"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>

                    <tr class="border-bottom" style="font-size: 0.9rem;">
                        <td class="px-3 py-3">
                            <strong class="text-dark">Estufa Industrial</strong>
                        </td>
                        <td class="px-2 py-3 text-secondary">
                            Revisión de quemadores
                        </td>
                        <td class="px-2 py-3 text-secondary">
                            01/02/2026
                        </td>
                        <td class="px-2 py-3">
                            <span class="badge"
                                style="background-color: #d1e7dd; color: #0f5132; border-radius: 12px; font-weight: normal; padding: 0.35em 0.8em;">Buena</span>
                        </td>
                        <td class="px-2 py-3 text-secondary">
                            Mensual
                        </td>
                        <td class="px-2 py-3 text-secondary">
                            01/03/2026
                        </td>
                        <td class="px-2 py-3 text-center fw-bold text-secondary">
                            Por vencer
                        </td>
                        <td class="px-3 py-3 text-center">
                            <button class="btn btn-sm text-danger p-0 me-2"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-sm text-danger p-0"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php require_once 'views/layouts/footer.php'; ?>