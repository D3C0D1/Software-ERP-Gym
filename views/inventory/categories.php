<?php require_once 'views/layouts/header.php'; ?>

<div class="mb-4">
    <button class="btn btn-outline-secondary btn-sm px-3 rounded-2 fw-bold"><i class="fas fa-arrow-left me-1"></i>
        Volver</button>
</div>

<h2 class="fw-bold fs-3 text-dark mb-4" style="letter-spacing: -0.5px;">Gestión de Categorías de Combos</h2>

<div class="row">

    <!-- Form Area -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-bottom p-3">
                <h5 class="mb-0 text-danger fw-bold"><i class="fas fa-tag me-2"></i> Nueva Categoría</h5>
            </div>
            <div class="card-body p-4">
                <form>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary" style="font-size: 0.9rem;">Nombre</label>
                        <input type="text" class="form-control" style="border-radius: 4px;">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary"
                            style="font-size: 0.9rem;">Descripción</label>
                        <textarea class="form-control" rows="4" style="border-radius: 4px;"></textarea>
                    </div>
                    <button type="button" class="btn w-100 text-white fw-bold py-2"
                        style="background-color: var(--brand-red); border-radius: 4px;">Guardar</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Table Area -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-bottom p-3 d-flex align-items-center">
                <h5 class="mb-0 text-danger fw-bold"><i class="fas fa-list me-2"></i> Listado de Categorías</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0">
                        <thead>
                            <tr style="background-color: var(--brand-red); color: white;">
                                <th class="py-3 px-4 fw-bold" style="font-size: 0.85rem; width: 80px;">ID</th>
                                <th class="py-3 px-3 fw-bold" style="font-size: 0.85rem;">NOMBRE</th>
                                <th class="py-3 px-3 fw-bold" style="font-size: 0.85rem;">DESCRIPCIÓN</th>
                                <th class="py-3 px-4 fw-bold text-center" style="font-size: 0.85rem; width: 120px;">
                                    ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <tr class="border-bottom" style="font-size: 0.95rem;">
                                <td class="px-4 py-3 text-secondary">2</td>
                                <td class="px-3 py-3 text-dark fw-bold">Bebidas</td>
                                <td class="px-3 py-3"></td>
                                <td class="px-4 py-3 text-center">
                                    <button
                                        class="btn btn-sm text-danger border border-danger rounded-circle p-1 me-1"><i
                                            class="fas fa-edit fa-fw"></i></button>
                                    <button class="btn btn-sm btn-danger text-white rounded-circle p-1"><i
                                            class="fas fa-trash fa-fw"></i></button>
                                </td>
                            </tr>
                            <tr class="border-bottom" style="font-size: 0.95rem;">
                                <td class="px-4 py-3 text-secondary">4</td>
                                <td class="px-3 py-3 text-dark fw-bold">Entradas</td>
                                <td class="px-3 py-3"></td>
                                <td class="px-4 py-3 text-center">
                                    <button
                                        class="btn btn-sm text-danger border border-danger rounded-circle p-1 me-1"><i
                                            class="fas fa-edit fa-fw"></i></button>
                                    <button class="btn btn-sm btn-danger text-white rounded-circle p-1"><i
                                            class="fas fa-trash fa-fw"></i></button>
                                </td>
                            </tr>
                            <tr class="border-bottom" style="font-size: 0.95rem;">
                                <td class="px-4 py-3 text-secondary">5</td>
                                <td class="px-3 py-3 text-dark fw-bold">Especiales</td>
                                <td class="px-3 py-3"></td>
                                <td class="px-4 py-3 text-center">
                                    <button
                                        class="btn btn-sm text-danger border border-danger rounded-circle p-1 me-1"><i
                                            class="fas fa-edit fa-fw"></i></button>
                                    <button class="btn btn-sm btn-danger text-white rounded-circle p-1"><i
                                            class="fas fa-trash fa-fw"></i></button>
                                </td>
                            </tr>
                            <tr class="border-bottom" style="font-size: 0.95rem;">
                                <td class="px-4 py-3 text-secondary">1</td>
                                <td class="px-3 py-3 text-dark fw-bold">Platos Principales</td>
                                <td class="px-3 py-3"></td>
                                <td class="px-4 py-3 text-center">
                                    <button
                                        class="btn btn-sm text-danger border border-danger rounded-circle p-1 me-1"><i
                                            class="fas fa-edit fa-fw"></i></button>
                                    <button class="btn btn-sm btn-danger text-white rounded-circle p-1"><i
                                            class="fas fa-trash fa-fw"></i></button>
                                </td>
                            </tr>
                            <tr class="border-bottom" style="font-size: 0.95rem;">
                                <td class="px-4 py-3 text-secondary">3</td>
                                <td class="px-3 py-3 text-dark fw-bold">Postres</td>
                                <td class="px-3 py-3"></td>
                                <td class="px-4 py-3 text-center">
                                    <button
                                        class="btn btn-sm text-danger border border-danger rounded-circle p-1 me-1"><i
                                            class="fas fa-edit fa-fw"></i></button>
                                    <button class="btn btn-sm btn-danger text-white rounded-circle p-1"><i
                                            class="fas fa-trash fa-fw"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<?php require_once 'views/layouts/footer.php'; ?>