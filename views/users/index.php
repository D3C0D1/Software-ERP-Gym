<?php include 'views/layouts/header.php'; ?>

<div class="container-fluid content-wrapper">
    <h2 class="mb-4" style="color: var(--junior-dark);"><i class="fas fa-users-cog"></i> Gestión de Usuarios</h2>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Usuarios Registrados</h5>
            <button class="btn btn-light btn-sm"><i class="fas fa-user-plus"></i> Nuevo Usuario</button>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover table-striped mb-0 text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Usuario</th>
                        <th scope="col">Rol</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <th scope="row">
                            <?php echo $user['id']; ?>
                        </th>
                        <td><strong>
                                <?php echo htmlspecialchars($user['username']); ?>
                            </strong></td>
                        <td>
                            <?php
    $badgeClass = 'bg-secondary';
    if ($user['role'] == 'admin')
        $badgeClass = 'bg-primary';
    if ($user['role'] == 'superusuario')
        $badgeClass = 'bg-success';
    if ($user['role'] == 'jefe_turno')
        $badgeClass = 'bg-warning text-dark';

    echo "<span class='badge $badgeClass'>" . strtoupper($user['role']) . "</span>";
?>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-info" title="Editar"><i
                                    class="fas fa-edit"></i></button>
                            <button class="btn btn-sm btn-outline-danger" title="Eliminar"><i
                                    class="fas fa-trash-alt"></i></button>
                        </td>
                    </tr>
                    <?php
endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>