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
            class="btn text-white d-flex align-items-center gap-2 rounded-pill shadow-sm px-4 py-2"
            style="background-color: var(--brand-red); font-weight: 600;">
            <i class="fas fa-plug"></i> Integraciones
        </a>
        <a href="index.php?action=cajas"
            class="btn bg-white text-secondary d-flex align-items-center gap-2 rounded-pill shadow-sm border px-4 py-2"
            style="font-weight: 600;">
            <i class="fas fa-cash-register"></i> Cajas
        </a>
    </div>

    <!-- Integraciones Content -->
    <div class="row align-items-stretch" style="gap: 1.5rem; flex-wrap: nowrap; justify-content: center;">

        <!-- n8n Card -->
        <div class="card border-0 shadow-sm rounded-4 text-center p-4 d-flex flex-column"
            style="flex: 1; min-width: 320px;">
            <div class="mb-4 mt-2">
                <!-- Using a simple text/icon layout to represent the n8n logo since we might not have it -->
                <h1 style="color: #ea3a58; font-weight: 900; letter-spacing: -2px;">
                    <i class="fas fa-share-alt fs-2 mb-2"></i><br>
                    n8n
                </h1>
            </div>

            <div class="text-start mb-auto text-secondary" style="font-size: 0.9rem;">
                <p>Al integrar con webhook n8n podrás:</p>
                <ul class="mb-0" style="padding-left: 1.2rem; line-height: 1.8;">
                    <li>Automatizar ventas con agentes de IA.</li>
                    <li>Automatizar el envío de SMS al confirmar pedidos.</li>
                    <li>Automatizar notificaciones de estado de domicilios.</li>
                    <li>Automatizar la comunicación y fidelización.</li>
                    <li>Automatizar recordatorios de pago y promociones.</li>
                </ul>
            </div>

            <button class="btn text-white mt-4 mx-auto fw-bold"
                style="background-color: var(--brand-red); border-radius: 20px; padding: 10px 30px; width: 60%;">
                <i class="fas fa-bolt"></i> Integrar
            </button>
        </div>

        <!-- Onurix Card -->
        <div class="card border-0 shadow-sm rounded-4 text-center p-4 d-flex flex-column"
            style="flex: 1; min-width: 320px;">
            <div class="mb-4 mt-2">
                <h1 style="color: #002d5c; font-weight: 900; letter-spacing: -1px; margin-top: 30px;">Onurix</h1>
            </div>

            <div class="text-start mb-auto text-secondary" style="font-size: 0.9rem;">
                <p>Al integrar con Onurix podrás:</p>
                <ul class="mb-0" style="padding-left: 1.2rem; line-height: 1.8;">
                    <li>Enviar SMS automáticos a tus clientes al confirmar pedidos.</li>
                    <li>Notificar estado de domicilios vía mensaje de texto.</li>
                    <li>Mejorar la comunicación y fidelización de clientes.</li>
                    <li>Recordatorios de pago y promociones.</li>
                </ul>
            </div>

            <button class="btn text-white mt-4 mx-auto fw-bold" data-bs-toggle="modal" data-bs-target="#onurixModal"
                style="background-color: var(--brand-red); border-radius: 20px; padding: 10px 30px; width: 60%;">
                <i class="fas fa-exchange-alt"></i> Integrar
            </button>
        </div>

        <!-- Rappi Card -->
        <div class="card border-0 shadow-sm rounded-4 text-center p-4 d-flex flex-column"
            style="flex: 1; min-width: 320px;">
            <div class="mb-4 mt-2" style="display: flex; justify-content: center;">
                <div
                    style="background-color: #ff5034; width: 80px; height: 80px; border-radius: 20px; display: flex; align-items: center; justify-content: center;">
                    <span style="color: white; font-weight: 900; font-size: 1.5rem; font-style: italic;">Rappi</span>
                </div>
            </div>

            <div class="text-start mb-auto text-secondary" style="font-size: 0.85rem;">
                <p>Al integrar Menory Tienda POS con Rappi podrás:</p>
                <ul class="mb-4" style="padding-left: 1.2rem; line-height: 1.6;">
                    <li>Configurar el Menú de Rappi desde Menory Tienda POS</li>
                    <li>Marcar si está disponible tu marca en Rappi desde Menory Tienda POS</li>
                    <li>Recibir los pedidos que te realicen en Rappi en Menory Tienda POS</li>
                    <li>Aceptar o rechazar pedidos entrantes</li>
                    <li>Notificar a Rappi cuando un pedido esté listo para recoger</li>
                    <li>Múltiples Marcas (costo adicional)</li>
                </ul>
                <p class="text-center text-secondary mb-1">Si necesitas ayuda con la integración comunícate con el
                    departamento de soporte.</p>
                <p class="text-center mb-0">Si aún no tienes una cuenta en Rappi <a href="#"
                        style="color: #0d6efd; text-decoration: none; font-weight: 600;">Regístrate Aquí</a></p>
            </div>

            <button class="btn text-white mt-4 mx-auto fw-bold"
                style="background-color: #ff8591; border-radius: 20px; padding: 10px 30px; width: 60%; cursor: not-allowed;"
                disabled>
                Próximamente
            </button>
        </div>

    </div>
</div>

<!-- Modal Onurix -->
<div class="modal fade" id="onurixModal" tabindex="-1" aria-labelledby="onurixModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0">
            <div class="modal-header text-white border-0" style="background-color: var(--brand-red);">
                <h5 class="modal-title fw-bold" id="onurixModalLabel"><i class="fas fa-sms"></i> Configurar API Onurix
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="index.php?action=saveOnurix" method="POST">
                <div class="modal-body p-4">

                    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'onurix_guardado'): ?>
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        Configuración de Onurix guardada. Si probaste el envío, revisa tu celular.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php
endif; ?>

                    <div class="mb-3">
                        <label class="fw-bold text-secondary mb-1">Client ID</label>
                        <input type="text" name="onurix_client" class="form-control"
                            value="<?php echo htmlspecialchars($configs['onurix_client'] ?? ''); ?>" required
                            placeholder="Ingresa tu Client ID">
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold text-secondary mb-1">API Key</label>
                        <input type="text" name="onurix_key" class="form-control"
                            value="<?php echo htmlspecialchars($configs['onurix_key'] ?? ''); ?>" required
                            placeholder="Ingresa tu API Key">
                    </div>

                    <hr class="my-4 text-muted">
                    <p class="fw-bold text-dark mb-3"><i class="fas fa-vial text-primary"></i> Datos de Prueba
                        (Opcional)</p>

                    <div class="mb-3">
                        <label class="fw-semibold text-secondary mb-1">Phone <small>(Destinatario para
                                pruebas)</small></label>
                        <input type="text" name="onurix_phone" class="form-control"
                            value="<?php echo htmlspecialchars($configs['onurix_phone'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="fw-semibold text-secondary mb-1">Mensaje SMS de prueba</label>
                        <input type="text" name="onurix_sms" class="form-control"
                            value="<?php echo htmlspecialchars($configs['onurix_sms'] ?? 'Prueba desde sistema Menory'); ?>">
                    </div>

                    <div class="form-check mt-4 p-3 rounded"
                        style="background-color: #f8f9fa; border: 1px dashed #ccc;">
                        <input class="form-check-input" type="checkbox" name="test_onurix" value="1" id="testOnurix"
                            style="margin-left: 0;">
                        <label class="form-check-label fw-bold ms-4" for="testOnurix" style="color: var(--brand-red);">
                            ¡Probar envío de API de Onurix al guardar!
                        </label>
                    </div>

                </div>
                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" name="save_onurix" class="btn text-white rounded-pill fw-bold"
                        style="background-color: var(--brand-red);"><i class="fas fa-save me-1"></i> Guardar y/o
                        Probar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'onurix_guardado'): ?>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var myModal = new bootstrap.Modal(document.getElementById('onurixModal'), {
            keyboard: false
        });
        myModal.show();
    });
</script>
<?php
endif; ?>

<?php include 'views/layouts/footer.php'; ?>