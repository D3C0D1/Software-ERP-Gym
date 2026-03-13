<?php include 'views/layouts/header.php'; ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .emp-hero {
        background: linear-gradient(135deg, #d5023a, #7c0120);
        border-radius: 18px;
        padding: 26px 30px;
        color: #fff;
        margin-bottom: 24px
    }

    .emp-hero h1 {
        font-family: 'Orbitron', sans-serif;
        font-size: 1.3rem;
        letter-spacing: 1px;
        margin: 0
    }

    .emp-hero p {
        margin: 4px 0 0;
        opacity: .75;
        font-size: .85rem
    }

    .search-card {
        background: #fff;
        border-radius: 14px;
        padding: 16px 20px;
        box-shadow: 0 3px 14px rgba(0, 0, 0, .06);
        border: 1px solid #f0f0f0;
        margin-bottom: 20px
    }

    .table-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 24px rgba(0, 0, 0, .07);
        border: 1px solid #f0f0f0;
        overflow: hidden
    }

    /* ─── THEAD siempre visible ─── */
    .emp-tbl thead {
        background: #d5023a
    }

    .emp-tbl thead th {
        color: #fff !important;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
        padding: 13px 10px;
        border: none;
        white-space: nowrap
    }

    .emp-tbl tbody td {
        padding: 10px 10px;
        font-size: .83rem;
        border-bottom: 1px solid #f3f3f3;
        vertical-align: middle
    }

    .emp-tbl tbody tr:hover {
        background: #fff5f7
    }

    .badge-role {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 20px;
        font-size: .7rem;
        font-weight: 800;
        letter-spacing: .3px
    }

    .r-super {
        background: #fef3c7;
        color: #92400e
    }

    .r-admin {
        background: #ede9fe;
        color: #5b21b6
    }

    .r-emp {
        background: #dcfce7;
        color: #166534
    }

    .badge-status {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 20px;
        font-size: .7rem;
        font-weight: 700
    }

    .s-on {
        background: #dcfce7;
        color: #166534
    }

    .s-off {
        background: #fee2e2;
        color: #991b1b
    }

    .act-btn {
        width: 30px;
        height: 30px;
        border-radius: 7px;
        border: none;
        cursor: pointer;
        font-size: .75rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all .18s
    }

    .act-btn.edit {
        background: #ede9fe;
        color: #5b21b6
    }

    .act-btn.edit:hover {
        background: #5b21b6;
        color: #fff
    }

    .act-btn.del {
        background: #fee2e2;
        color: #991b1b
    }

    .act-btn.del:hover {
        background: #991b1b;
        color: #fff
    }

    .act-btn.tog {
        background: #e0f2fe;
        color: #0369a1
    }

    .act-btn.tog:hover {
        background: #0369a1;
        color: #fff
    }

    /* Modal */
    .modal-content {
        border-radius: 18px;
        border: none;
        box-shadow: 0 20px 50px rgba(0, 0, 0, .15)
    }

    .modal-header {
        background: linear-gradient(135deg, #d5023a, #8b0026);
        color: #fff;
        border-radius: 18px 18px 0 0;
        padding: 18px 26px
    }

    .modal-header .btn-close {
        filter: invert(1)
    }

    .modal-body {
        padding: 24px 28px
    }

    .modal-footer {
        padding: 14px 26px;
        border-top: 1px solid #f1f5f9
    }

    .sec-label {
        font-size: .68rem;
        font-weight: 900;
        color: #94a3b8;
        letter-spacing: 1px;
        text-transform: uppercase;
        border-bottom: 2px solid #f1f5f9;
        padding-bottom: 4px;
        margin: 16px 0 12px
    }

    .form-label {
        font-size: .77rem;
        font-weight: 700;
        color: #475569;
        letter-spacing: .3px;
        text-transform: uppercase;
        margin-bottom: 3px
    }

    .form-control,
    .form-select {
        border-radius: 9px;
        border: 1px solid #e2e8f0;
        font-size: .86rem;
        padding: 8px 12px
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #d5023a;
        box-shadow: 0 0 0 3px rgba(213, 2, 58, .1)
    }

    .btn-brand {
        background: linear-gradient(135deg, #d5023a, #8b0026);
        border: none;
        color: #fff;
        border-radius: 9px;
        font-weight: 700;
        padding: 8px 22px
    }

    .btn-brand:hover {
        opacity: .9;
        color: #fff
    }
</style>

<div class="container-fluid px-4" style="max-width:1600px;margin:0 auto">

    <!-- Hero -->
    <div class="emp-hero d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="fas fa-id-badge me-2"></i>Gestión de Empleados</h1>
            <p>Datos personales, acceso al sistema y roles de cada empleado</p>
        </div>
        <button class="btn btn-light fw-bold px-4 rounded-pill" onclick="abrirModal('nuevo')" id="btn-nuevo">
            <i class="fas fa-user-plus me-2" style="color:#d5023a"></i>Nuevo Empleado
        </button>
    </div>

    <!-- Búsqueda -->
    <div class="search-card d-flex gap-2 flex-wrap align-items-center">
        <form method="GET" action="index.php" class="d-flex gap-2 flex-grow-1" style="max-width:560px">
            <input type="hidden" name="action" value="employees">
            <input type="text" name="q" class="form-control" id="q-search"
                placeholder="Buscar por nombre, cédula o cargo…" value="<?= htmlspecialchars($_GET['q'] ?? '')?>">
            <button type="submit" class="btn btn-brand px-4" id="btn-buscar">
                <i class="fas fa-search me-1"></i>Buscar
            </button>
            <?php if (!empty($_GET['q'])): ?>
            <a href="index.php?action=employees" class="btn btn-outline-secondary rounded-pill px-3" id="btn-limpiar">
                <i class="fas fa-times"></i>
            </a>
            <?php
endif; ?>
        </form>
        <span class="ms-auto text-muted small fw-semibold">
            <?= count($employees)?> empleado
            <?= count($employees) != 1 ? 's' : ''?>
        </span>
    </div>

    <!-- Tabla -->
    <div class="table-card">
        <div class="table-responsive">
            <table class="table emp-tbl mb-0 align-middle">
                <thead>
                    <tr>
                        <th style="width:36px">#</th>
                        <th>Nombre</th>
                        <th>Cédula / NIT</th>
                        <th>Teléfono</th>
                        <th>Cargo</th>
                        <th>EPS</th>
                        <th>ARL</th>
                        <th>Usuario</th>
                        <th>Rol Sistema</th>
                        <th>Estado</th>
                        <th style="width:100px">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($employees)): ?>
                    <tr>
                        <td colspan="11" class="text-center py-5 text-muted">
                            <i class="fas fa-users-slash fa-2x mb-2 d-block"></i>
                            Sin empleados registrados
                            <?=!empty($_GET['q']) ? ' para "' . htmlspecialchars($_GET['q']) . '"' : ''?>
                        </td>
                    </tr>
                    <?php
else:
    foreach ($employees as $i => $e): ?>
                    <tr>
                        <td class="text-muted fw-bold">
                            <?= $i + 1?>
                        </td>
                        <td>
                            <div class="fw-bold">
                                <?= htmlspecialchars($e['nombre'])?>
                            </div>
                            <?php if (!empty($e['direccion'])): ?>
                            <small class="text-muted">
                                <?= htmlspecialchars($e['direccion'])?>
                            </small>
                            <?php
        endif; ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($e['cedula'] ?? '—')?>
                        </td>
                        <td>
                            <?= htmlspecialchars($e['telefono'] ?? '—')?>
                        </td>
                        <td>
                            <?= htmlspecialchars($e['cargo'] ?? '—')?>
                        </td>
                        <td>
                            <?= htmlspecialchars($e['eps'] ?? '—')?>
                        </td>
                        <td>
                            <?= htmlspecialchars($e['arl'] ?? '—')?>
                        </td>
                        <td>
                            <?php if (!empty($e['usuario'])): ?>
                            <code
                                style="background:#f8fafc;padding:2px 6px;border-radius:5px;font-size:.78rem"><?= htmlspecialchars($e['usuario'])?></code>
                            <?php
        else: ?>
                            <span class="text-muted">—</span>
                            <?php
        endif; ?>
                        </td>
                        <td>
                            <?php
        $rol = $e['rol_sistema'] ?? 'empleado';
        $cls = $rol === 'superadmin' ? 'r-super' : ($rol === 'admin' ? 'r-admin' : 'r-emp');
        $ico = $rol === 'superadmin' ? '⭐' : ($rol === 'admin' ? '🔑' : '👤');
?>
                            <span class="badge-role <?= $cls?>">
                                <?= $ico?>
                                <?= strtoupper($rol)?>
                            </span>
                        </td>
                        <td>
                            <span class="badge-status <?= $e['activo'] ? 's-on' : 's-off'?>" id="st-<?= $e['id']?>">
                                <?= $e['activo'] ? '● Activo' : '○ Inactivo'?>
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <button class="act-btn edit" title="Editar" id="edit-<?= $e['id'] ?>"
                                   onclick="abrirModal('editar', <?= $e['id']?>)">
                                    <i class="fas fa-pen"></i>
                                </button>
                                <button class="act-btn tog" title="Activar/Desactivar" id="tog-<?= $e['id'] ?>"
                                   onclick="toggleEst(<?= $e['id']?>)">
                                    <i class="fas fa-power-off"></i>
                                </button>
                                <button class="act-btn del" title="Eliminar" id="del-<?= $e['id'] ?>"
                                   onclick="borrar(<?= $e['id']?>, '<?= addslashes(htmlspecialchars($e['nombre']))?>')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php
    endforeach;
endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ══════════════ MODAL CREAR / EDITAR ══════════════ -->
<div class="modal fade" id="modalEmp" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-edit me-2"></i>
                    <span id="modal-titulo">Nuevo Empleado</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-emp" autocomplete="off">
                <div class="modal-body">
                    <input type="hidden" id="f-id" name="id" value="">

                    <div class="sec-label">📋 Información Personal</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre completo <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="f-nombre" name="nombre" placeholder="Juan Pérez"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cédula / NIT</label>
                            <input type="text" class="form-control" id="f-cedula" name="cedula"
                                placeholder="Número de identificación">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="f-telefono" name="telefono"
                                placeholder="3001234567">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha de Nacimiento</label>
                            <input type="date" class="form-control" id="f-fechanac" name="fecha_nacimiento">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="f-direccion" name="direccion"
                                placeholder="Calle, barrio, ciudad">
                        </div>
                    </div>

                    <div class="sec-label">💼 Datos Laborales</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Cargo</label>
                            <input type="text" class="form-control" id="f-cargo" name="cargo"
                                placeholder="Ej: Entrenador">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">EPS</label>
                            <input type="text" class="form-control" id="f-eps" name="eps"
                                placeholder="Entidad de salud">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ARL</label>
                            <input type="text" class="form-control" id="f-arl" name="arl"
                                placeholder="Riesgos laborales">
                        </div>
                    </div>

                    <div class="sec-label">🔐 Acceso al Sistema</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Usuario</label>
                            <input type="text" class="form-control" id="f-usuario" name="usuario"
                                placeholder="Nombre de usuario" autocomplete="new-password">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">
                                Contraseña
                                <span id="pass-hint" class="text-muted"
                                    style="font-size:.7rem;font-style:italic;text-transform:none;font-weight:400">
                                    (vacío = sin cambio)</span>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="f-pass" name="contrasena"
                                    placeholder="Nueva contraseña" autocomplete="new-password"
                                    style="border-radius:9px 0 0 9px">
                                <button type="button" class="btn btn-outline-secondary"
                                    style="border-radius:0 9px 9px 0" onclick="togglePass()" id="btn-eye"
                                    title="Mostrar">
                                    <i class="fas fa-eye" id="eye-ico"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Rol en el Sistema</label>
                            <select class="form-select" id="f-rol" name="rol_sistema">
                                <option value="empleado">👤 Empleado</option>
                                <option value="admin">🔑 Admin</option>
                                <option value="superadmin">⭐ Superadmin</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-brand px-5 rounded-pill" id="btn-save">
                        <i class="fas fa-save me-2"></i><span id="save-txt">Guardar</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const _modal = new bootstrap.Modal(doct    ElementById(' dalEmp'));
let   _editar = false;

/* ── Abr    ir modal ──── ───────────────────────────────     */
 ction abrirModal(modo,     id) {
    _editar = (modo === 'editar');
    document.getElementById('form-emp')    .reset();
    document.getElementById(        d').value = '';

    if (_editar)               document.getElementById('modal-titulo').te        ntent  = 'Editar Empleado';
        document.g        ementById('save-txt            ontent      = 'Actualizar';
        document.getEl entById('pass-hint').            splay   = 'inline';

        fetch('index.php?action=employee_show&id=                        .then(r => r.json())
            .the d => {
                    if (d.error) return Swal.fire('Error', d.error,                               docume                tById('f-id').va                    ;
                document.getElementById('f-nombre').value   = d.nom                    ;
                document.getElementB la').value                         || '';
                document.getEle d('f-telefono  = d.te                    ';
                document.getElementById hanac').value ha_naci                                  document.getElementById('f-dir n').value= d.di n     |                          document.getElementById('f-cargo').val  = d.cargo         || '';
                         ent.getElementById('f-eps').value      = d.ep         || '';
                             lementById('f-arl').value      = d.arl    || '';
        docum                    Id('f-usuario').value  = d.usuario                 nt.getE                    l').value      = d.rol_sistema   || 'em            nt.getE                    ss').value     = '';
                _modal );
                                       wal.fire('Error', 'No se pudo cargar el , 'error'));
    } se {
        do                    tById('modal-titulo').textContent = 'Nuevo Emp do';
                     getElementById('                ext                = 'Guardar';
        document.getElementById('pass-hint').style.display  = '        ';
                  .show();
    }
}

/* ── Guardar ────────────────── ────────────────────            ument.getElementById('form-emp').addEventListener('submit', functio               e.preventDefault();
    const btn    = documen getElement            n-save');
    co        ac    tio    n = _editar ? 'employee_update' : 'employee_store';

    btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Guardando…';

     fe        'index.php?action='         tion, { m d: 'POST', body: new FormData(this) })
            .then(r => r.json())
        .then(res => {
            btn.disabl         false;
          btn.innerHTML =         class="fas fa-save me        </i><span>' + (_editar ? 'Actualizar' : 'Guardar') + '</span>';

                 f (res.success) {
                _modal.hide();
                Swa             icon:'success', titl            o!', text: res.                                 confi                r:'#d5023a', timer:2000, timerProgressBar:true })
                    .then(() => location.reload());
                     e {
                                   n:'error', title                    res.message
                         conf irmButtonColor:'# d5023a' });
            }
                            h(err => {
             btn.disabled  = false;
            bt n.in
                    erH                         fa-save me-2"></i>Guardar';
                   l.fire('E                    o se pudo conecta r con el servid or: ' + err, 'error');
        });
});

/* ── B orrar ────────                ──            ───            ─ */
function b                mbre) {
    Swal.fire(                tle: '¿Eliminar empleado?',
        html:  'Vas a eliminar                 bre + '</b>. Esta acción no se puede deshacer.',
        icon:  'war                       sh    owCancelButton:   true,
        confirmButtonColor: '#d5023a',
        cancelButt    onColor:  '#64748b',
        confirmB        nText:  '<i             as fa-trash me-1"></i>Eliminar               cancelButtonText:   'Cancelar'
    }).then(r => {
        if (!r.isConfirme            n;
        const              FormData();
        fd.            id', id);
        fetch('index.            on=employee_delete  { method:'            ody:fd })
           .then(r => r.json())
            .then(res                          if ( .success) {                         Swa             icon:'success', title:'Eliminado             res.message,
                            confirmButtonColor            a', timer:1800, timerProgressBar:true })
                          .then                ion.reload());
                      else {
                            .fire('Error', res.                                   
                               }
             });
     });
}

/* ── Toggle estado ──                            ───────── */
functi on toggleEst(id)  {
    const fd = new Fo rmDa
                        a()                            );
    fetch('index.php?action=e                     { method                                .then(r => r.json())
        .then                                      succ         loc    ati    on.reload();
            else Swal.fire('Error', 'No se pudo cambiar el estado',     'error');
        });
}

/*         ostrar contraseña ─────────        ───────────────── */
        tion togglePass() {
    const i = document.getEleme ntById('f-pas s');
              e = document.getElem            'eye-ico');
                   === 'password') { i.type = 'text';                  me = 'fas fa-eye-slash'; }
    else                       { i.type            word    '; e.className = 'fas fa-eye'; }
}
</script>

<?php include 'views/layouts/footer.php'; ?>