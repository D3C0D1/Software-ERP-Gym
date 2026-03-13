<?php require_once 'views/layouts/header.php'; ?>

<?php require_once 'views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold fs-3 text-dark text-uppercase mb-0" style="letter-spacing: -0.5px;">Productos</h2>
    <div class="d-flex gap-2">
        <button class="btn btn-danger btn-sm px-3 rounded-2 fw-bold"><i class="fas fa-cog me-1"></i> Config</button>
        <a href="index.php?action=inventory_export" class="btn btn-success btn-sm px-3 rounded-2 fw-bold"><i
                class="fas fa-file-excel me-1"></i> Excel</a>
        <button class="btn btn-danger btn-sm px-3 rounded-2 fw-bold"><i class="fas fa-file-import me-1"></i>
            Importar</button>
        <button class="btn btn-danger btn-sm px-3 rounded-2 fw-bold" data-bs-toggle="modal"
            data-bs-target="#addInventoryModal"><i class="fas fa-plus me-1"></i> Nuevo</button>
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
            <form action="index.php" method="GET" class="m-0">
                <input type="hidden" name="action" value="inventory">
                <input type="text" name="search" class="form-control" placeholder="Buscar producto..."
                    value="<?php echo htmlspecialchars($search ?? ''); ?>" style="border-radius: 4px;">
            </form>
        </div>

        <!-- Table Area -->
        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0" style="min-width: 900px;">
                <thead>
                    <tr style="background-color: var(--brand-red); color: white;">
                        <th class="py-3 px-3 fw-bold" style="font-size: 0.85rem; border-radius: 4px 0 0 4px;">ID /
                            CÓDIGO</th>
                        <th class="py-3 px-2 fw-bold" style="font-size: 0.85rem;">PRODUCTO</th>
                        <th class="py-3 px-2 fw-bold" style="font-size: 0.85rem;">CATEGORÍA</th>
                        <th class="py-3 px-2 fw-bold text-center" style="font-size: 0.85rem;">STOCK</th>
                        <th class="py-3 px-2 fw-bold text-end" style="font-size: 0.85rem;">P. COMPRA</th>
                        <th class="py-3 px-2 fw-bold text-end" style="font-size: 0.85rem;">P. VENTA</th>
                        <th class="py-3 px-3 fw-bold text-center"
                            style="font-size: 0.85rem; border-radius: 0 4px 4px 0;">ACCIONES</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php if (count($inventory) > 0): ?>
                    <?php foreach ($inventory as $item): ?>
                    <tr class="border-bottom" style="font-size: 0.9rem;">
                        <td class="px-3 py-3 text-secondary">
                            <span class="fw-bold text-dark">#
                                <?php echo $item['id']; ?>
                            </span><br>
                            <small>
                                <?php echo htmlspecialchars($item['codigo_barras']); ?>
                            </small>
                        </td>
                        <td class="px-2 py-3">
                            <strong class="text-dark d-block">
                                <?php echo htmlspecialchars($item['nombre']); ?>
                            </strong>
                            <small class="text-muted d-block text-truncate" style="max-width: 250px;">
                                <?php echo htmlspecialchars($item['descripcion']); ?>
                            </small>
                        </td>
                        <td class="px-2 py-3">
                            <span class="text-secondary fw-semibold">
                                <?php echo htmlspecialchars($item['categoria']); ?>
                            </span>
                        </td>
                        <td class="px-2 py-3 text-center">
                            <?php
        $bgStatus = 'bg-success';
        if ($item['cantidad'] == 0)
            $bgStatus = 'bg-danger';
        elseif ($item['cantidad'] < 10)
            $bgStatus = 'bg-warning text-dark';
?>
                            <span class="badge <?php echo $bgStatus; ?> rounded-2 px-2 py-1"
                                style="font-size: 0.85rem;">
                                <?php echo $item['cantidad']; ?>
                            </span>
                        </td>
                        <td class="px-2 py-3 text-end fw-semibold text-secondary">
                            $
                            <?php echo number_format($item['precio_compra'], 2); ?>
                        </td>
                        <td class="px-2 py-3 text-end fw-bold text-dark">
                            $
                            <?php echo number_format($item['precio_venta'], 2); ?>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <div class="d-inline-flex gap-1 justify-content-center">
                                <button class="btn btn-sm btn-outline-danger rounded-pill px-3" data-bs-toggle="modal"
                                    data-bs-target="#editModal<?php echo $item['id']; ?>">
                                    <i class="fas fa-edit me-1"></i> Editar
                                </button>
                                <a href="index.php?action=inventory_delete&id=<?php echo $item['id']; ?>"
                                    class="btn btn-sm btn-danger rounded-circle px-2"
                                    onclick="return confirm('¿Eliminar producto?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Modal (Preserved logic) -->
                    <div class="modal fade" id="editModal<?php echo $item['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="index.php?action=inventory_update" method="POST" class="modal-content">
                                <div class="modal-header bg-danger text-white border-0">
                                    <h5 class="modal-title"><i class="fas fa-edit"></i> Editar Producto</h5>
                                    <button type="button" class="btn-close btn-close-white"
                                        data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Código de Barras</label>
                                            <input type="text" name="codigo_barras" class="form-control"
                                                value="<?php echo htmlspecialchars($item['codigo_barras']); ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Nombre del Producto *</label>
                                            <input type="text" name="nombre" class="form-control" required
                                                value="<?php echo htmlspecialchars($item['nombre']); ?>">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Descripción</label>
                                            <textarea name="descripcion" class="form-control"
                                                rows="2"><?php echo htmlspecialchars($item['descripcion']); ?></textarea>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Categoría</label>
                                            <input type="text" name="categoria" class="form-control"
                                                value="<?php echo htmlspecialchars($item['categoria']); ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Cantidad *</label>
                                            <input type="number" name="cantidad" class="form-control" required
                                                value="<?php echo $item['cantidad']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Precio de Compra *</label>
                                            <input type="number" step="0.01" name="precio_compra" class="form-control"
                                                required value="<?php echo $item['precio_compra']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Precio de Venta *</label>
                                            <input type="number" step="0.01" name="precio_venta" class="form-control"
                                                required value="<?php echo $item['precio_venta']; ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-0">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-danger">Guardar Cambios</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php
    endforeach; ?>
                    <?php
else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            No se encontraron productos.
                        </td>
                    </tr>
                    <?php
endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Footer Area -->
        <div class="p-3 border-top text-muted" style="font-size: 0.85rem;">
            Total:
            <?php echo count($inventory); ?> - Página: 1 / 1
        </div>

    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addInventoryModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="index.php?action=inventory_store" method="POST" class="modal-content border-0">
            <div class="modal-header bg-danger text-white border-0">
                <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Nuevo Producto</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Código de Barras</label>
                        <input type="text" name="codigo_barras" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nombre del Producto <span
                                class="text-danger">*</span></label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Categoría</label>
                        <input type="text" name="categoria" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Cantidad Inicial <span
                                class="text-danger">*</span></label>
                        <input type="number" name="cantidad" class="form-control" required value="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Precio de Compra <span
                                class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="precio_compra" class="form-control" required
                            value="0.00">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Precio de Venta <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="precio_venta" class="form-control" required value="0.00">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-danger">Registrar Producto</button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'views/layouts/footer.php'; ?>

<?php require_once 'views/layouts/footer.php'; ?>