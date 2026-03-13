<?php require_once 'views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold fs-3 text-dark text-uppercase mb-0" style="letter-spacing: -0.5px;">Gestión de Combos</h2>
    <div class="d-flex gap-2">
        <button class="btn btn-danger btn-sm px-3 rounded-2 fw-bold"><i class="fas fa-cog me-1"></i> Config</button>
        <button class="btn btn-danger btn-sm px-3 rounded-2 fw-bold"><i class="fas fa-file-import me-1"></i>
            Importar</button>
        <button class="btn btn-danger btn-sm px-3 rounded-2 fw-bold" data-bs-toggle="modal"
            data-bs-target="#addComboModal"><i class="fas fa-plus me-1"></i> Nuevo</button>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">

        <!-- Filters Area -->
        <div class="p-3 border-bottom d-flex flex-wrap gap-2">
            <button class="btn btn-sm btn-outline-dark rounded-pill px-3 active fw-bold">Todos</button>
            <button class="btn btn-sm btn-light text-secondary rounded-pill px-3">Bebidas</button>
            <button class="btn btn-sm btn-light text-secondary rounded-pill px-3">Entradas</button>
            <button class="btn btn-sm btn-light text-secondary rounded-pill px-3">Especiales</button>
            <button class="btn btn-sm btn-light text-secondary rounded-pill px-3">Platos Principales</button>
            <button class="btn btn-sm btn-light text-secondary rounded-pill px-3">Postres</button>
        </div>

        <!-- Search Area -->
        <div class="p-3 border-bottom bg-white">
            <input type="text" class="form-control" placeholder="Buscar combo..." style="border-radius: 4px;">
        </div>

        <div class="p-3 border-bottom bg-white d-flex align-items-center text-danger fw-bold">
            <i class="fas fa-list me-2"></i> Listado de Combos
        </div>

        <!-- Table Area -->
        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0" style="min-width: 900px;">
                <thead>
                    <tr style="background-color: var(--brand-red); color: white;">
                        <th class="py-3 px-3 fw-bold" style="font-size: 0.85rem; border-radius: 4px 0 0 4px;">CATEGORÍA
                        </th>
                        <th class="py-3 px-2 fw-bold" style="font-size: 0.85rem;">NOMBRE</th>
                        <th class="py-3 px-2 fw-bold" style="font-size: 0.85rem;">PRECIO</th>
                        <th class="py-3 px-2 fw-bold" style="font-size: 0.85rem;">COSTO</th>
                        <th class="py-3 px-2 fw-bold" style="font-size: 0.85rem;">IMPUESTO(S)</th>
                        <th class="py-3 px-2 fw-bold" style="font-size: 0.85rem;">UTILIDAD</th>
                        <th class="py-3 px-2 fw-bold text-center" style="font-size: 0.85rem;">VARIANTES</th>
                        <th class="py-3 px-2 fw-bold text-center" style="font-size: 0.85rem;">ESTADO</th>
                        <th class="py-3 px-3 fw-bold text-center"
                            style="font-size: 0.85rem; border-radius: 0 4px 4px 0;">ACCIONES</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <tr class="border-bottom" style="font-size: 0.9rem;">
                        <td class="px-3 py-3 text-secondary d-flex align-items-center gap-2">
                            <div
                                style="width: 28px; height: 28px; border-radius: 50%; background-color: #198754; color: white; display:flex; align-items:center; justify-content:center; font-weight: bold; font-size:12px;">
                                A</div>
                            Especiales
                        </td>
                        <td class="px-2 py-3 text-dark fw-semibold">
                            Aguardiente Botella
                        </td>
                        <td class="px-2 py-3 fw-bold text-dark">
                            $ 35.000,00
                        </td>
                        <td class="px-2 py-3 text-secondary">
                            $ 12.250,00
                        </td>
                        <td class="px-2 py-3 text-secondary text-uppercase" style="font-size: 0.75rem;">
                            I CONSUMO (8%)
                        </td>
                        <td class="px-2 py-3">
                            <strong class="text-dark d-block" style="font-size: 0.9rem;">$ 19.950,00</strong>
                            <small class="text-secondary">57.00%</small>
                        </td>
                        <td class="px-2 py-3 text-center text-secondary">
                            -
                        </td>
                        <td class="px-2 py-3 text-center">
                            <span
                                style="display:inline-block; width: 35px; height: 12px; background-color: #198754; border-radius: 4px;"></span>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <div class="d-inline-flex gap-1 justify-content-center">
                                <button class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                    <i class="fas fa-edit me-1"></i> Editar
                                </button>
                                <button class="btn btn-sm btn-danger rounded-pill px-3">
                                    <i class="fas fa-trash me-1"></i> Eliminar
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr class="border-bottom" style="font-size: 0.9rem;">
                        <td class="px-3 py-3 text-secondary d-flex align-items-center gap-2">
                            <div
                                style="width: 28px; height: 28px; border-radius: 50%; background-color: #198754; color: white; display:flex; align-items:center; justify-content:center; font-weight: bold; font-size:12px;">
                                A</div>
                            Bebidas
                        </td>
                        <td class="px-2 py-3 text-dark fw-semibold">
                            Ajiaco Bogotano
                        </td>
                        <td class="px-2 py-3 fw-bold text-dark">
                            $ 22.000,00
                        </td>
                        <td class="px-2 py-3 text-secondary">
                            $ 7.700,00
                        </td>
                        <td class="px-2 py-3 text-secondary text-uppercase" style="font-size: 0.75rem;">
                            I CONSUMO (8%)
                        </td>
                        <td class="px-2 py-3">
                            <strong class="text-dark d-block" style="font-size: 0.9rem;">$ 12.540,00</strong>
                            <small class="text-secondary">57.00%</small>
                        </td>
                        <td class="px-2 py-3 text-center text-secondary">
                            -
                        </td>
                        <td class="px-2 py-3 text-center">
                            <span
                                style="display:inline-block; width: 35px; height: 12px; background-color: #198754; border-radius: 4px;"></span>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <div class="d-inline-flex gap-1 justify-content-center">
                                <button class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                    <i class="fas fa-edit me-1"></i> Editar
                                </button>
                                <button class="btn btn-sm btn-danger rounded-pill px-3">
                                    <i class="fas fa-trash me-1"></i> Eliminar
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr class="border-bottom" style="font-size: 0.9rem;">
                        <td class="px-3 py-3 text-secondary d-flex align-items-center gap-2">
                            <div
                                style="width: 28px; height: 28px; border-radius: 50%; background-color: #198754; color: white; display:flex; align-items:center; justify-content:center; font-weight: bold; font-size:12px;">
                                B</div>
                            Platos Principales
                        </td>
                        <td class="px-2 py-3 text-dark fw-semibold">
                            Bandeja Paisa
                        </td>
                        <td class="px-2 py-3 fw-bold text-dark">
                            $ 28.000,00
                        </td>
                        <td class="px-2 py-3 text-secondary">
                            $ 9.800,00
                        </td>
                        <td class="px-2 py-3 text-secondary text-uppercase" style="font-size: 0.75rem;">
                            I CONSUMO (8%)
                        </td>
                        <td class="px-2 py-3">
                            <strong class="text-dark d-block" style="font-size: 0.9rem;">$ 15.960,00</strong>
                            <small class="text-secondary">57.00%</small>
                        </td>
                        <td class="px-2 py-3 text-center text-secondary">
                            -
                        </td>
                        <td class="px-2 py-3 text-center">
                            <span
                                style="display:inline-block; width: 35px; height: 12px; background-color: #198754; border-radius: 4px;"></span>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <div class="d-inline-flex gap-1 justify-content-center">
                                <button class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                    <i class="fas fa-edit me-1"></i> Editar
                                </button>
                                <button class="btn btn-sm btn-danger rounded-pill px-3">
                                    <i class="fas fa-trash me-1"></i> Eliminar
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr class="border-bottom" style="font-size: 0.9rem;">
                        <td class="px-3 py-3 text-secondary d-flex align-items-center gap-2">
                            <div
                                style="width: 28px; height: 28px; border-radius: 50%; background-color: #198754; color: white; display:flex; align-items:center; justify-content:center; font-weight: bold; font-size:12px;">
                                C</div>
                            Platos Principales
                        </td>
                        <td class="px-2 py-3 text-dark fw-semibold">
                            Cerveza Poker
                        </td>
                        <td class="px-2 py-3 fw-bold text-dark">
                            $ 7.000,00
                        </td>
                        <td class="px-2 py-3 text-secondary">
                            $ 2.450,00
                        </td>
                        <td class="px-2 py-3 text-secondary text-uppercase" style="font-size: 0.75rem;">
                            I CONSUMO (8%)
                        </td>
                        <td class="px-2 py-3">
                            <strong class="text-dark d-block" style="font-size: 0.9rem;">$ 3.990,00</strong>
                            <small class="text-secondary">57.00%</small>
                        </td>
                        <td class="px-2 py-3 text-center text-secondary">
                            -
                        </td>
                        <td class="px-2 py-3 text-center">
                            <span
                                style="display:inline-block; width: 35px; height: 12px; background-color: #198754; border-radius: 4px;"></span>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <div class="d-inline-flex gap-1 justify-content-center">
                                <button class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                    <i class="fas fa-edit me-1"></i> Editar
                                </button>
                                <button class="btn btn-sm btn-danger rounded-pill px-3">
                                    <i class="fas fa-trash me-1"></i> Eliminar
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php require_once 'views/layouts/footer.php'; ?>