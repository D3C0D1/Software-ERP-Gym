<?php include 'views/layouts/header.php'; ?>

<div class="container-fluid" style="padding: 20px 30px; max-width: 1250px; margin: 0 auto;">

    <!-- Tab Navigation -->
    <div class="d-flex flex-wrap justify-content-center gap-3 mb-5">
        <a href="index.php?action=config" class="btn d-flex align-items-center gap-2 rounded-pill shadow-sm px-4 py-2"
            style="background-color: transparent; border: 1px solid #efefef; color: #555; font-weight: 600;">
            <i class="fas fa-store"></i> General
        </a>
        <a href="index.php?action=integrations"
            class="btn bg-white text-secondary d-flex align-items-center gap-2 rounded-pill shadow-sm border px-4 py-2"
            style="font-weight: 600;">
            <i class="fas fa-plug"></i> Integraciones
        </a>
        <a href="index.php?action=cajas"
            class="btn bg-white text-secondary d-flex align-items-center gap-2 rounded-pill shadow-sm border px-4 py-2"
            style="font-weight: 600;">
            <i class="fas fa-cash-register"></i> Cajas
        </a>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'guardado'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Configuración guardada correctamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php
endif; ?>

    <div class="card border-0 shadow-sm rounded-4 p-5" style="max-width: 800px; margin: 0 auto;">
        <h4 class="mb-4 text-center fw-bold" style="color: var(--brand-red);">Ajustes de Interfaz</h4>
        <form action="index.php?action=saveConfig" method="POST" enctype="multipart/form-data">

            <div class="mb-4">
                <label class="form-label fw-bold text-secondary">Título de la Empresa</label>
                <input type="text" name="company_title" class="form-control form-control-lg"
                    value="<?php echo htmlspecialchars($configs['company_title'] ?? 'Menory Restobar'); ?>">
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold text-secondary">Logo (Login)</label>
                <div class="d-flex align-items-center gap-3">
                    <?php if (!empty($configs['login_top_image']) && file_exists($configs['login_top_image'])): ?>
                    <img src="<?php echo $configs['login_top_image']; ?>" alt="Logo actual"
                        style="max-height: 50px; border-radius: 8px;">
                    <?php
endif; ?>
                    <input type="file" name="login_top_image" class="form-control" accept="image/*">
                </div>
            </div>

            <div class="mb-5">
                <label class="form-label fw-bold text-secondary">Imagen de Fondo (Login)</label>
                <div class="d-flex align-items-center gap-3">
                    <?php if (!empty($configs['login_bg_image']) && file_exists($configs['login_bg_image'])): ?>
                    <div
                        style="width: 80px; height: 50px; background-image: url('<?php echo $configs['login_bg_image']; ?>'); background-size: cover; background-position: center; border-radius: 8px;">
                    </div>
                    <?php
endif; ?>
                    <input type="file" name="login_bg_image" class="form-control" accept="image/*">
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-lg text-white px-5 rounded-pill fw-bold"
                    style="background-color: var(--brand-red);">Guardar Cambios</button>
            </div>

        </form>
    </div>

</div>

<?php include 'views/layouts/footer.php'; ?>