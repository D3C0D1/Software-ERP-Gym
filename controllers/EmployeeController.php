<?php
require_once 'models/EmployeeModel.php';

class EmployeeController
{
    private EmployeeModel $model;

    public function __construct()
    {
        $this->model = new EmployeeModel();
    }

    private function requireLogin(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }

    // ── Listado principal ─────────────────────────────────────────────────────
    public function index(): void
    {
        $this->requireLogin();
        $busqueda = trim($_GET['q'] ?? '');
        $employees = $this->model->getAll($busqueda);
        require_once 'views/employees/index.php';
    }

    // ── Crear ─────────────────────────────────────────────────────────────────
    public function store(): void
    {
        $this->requireLogin();
        header('Content-Type: application/json');

        $data = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'cedula' => trim($_POST['cedula'] ?? ''),
            'direccion' => trim($_POST['direccion'] ?? ''),
            'telefono' => trim($_POST['telefono'] ?? ''),
            'cargo' => trim($_POST['cargo'] ?? ''),
            'fecha_nacimiento' => trim($_POST['fecha_nacimiento'] ?? ''),
            'eps' => trim($_POST['eps'] ?? ''),
            'arl' => trim($_POST['arl'] ?? ''),
            'usuario' => trim($_POST['usuario'] ?? ''),
            'contrasena' => trim($_POST['contrasena'] ?? ''),
            'rol_sistema' => trim($_POST['rol_sistema'] ?? 'empleado'),
        ];

        if (empty($data['nombre'])) {
            echo json_encode(['success' => false, 'message' => 'El nombre es obligatorio.']);
            return;
        }

        if (!empty($data['usuario']) && $this->model->usuarioExiste($data['usuario'])) {
            echo json_encode(['success' => false, 'message' => 'El nombre de usuario ya está en uso.']);
            return;
        }

        $ok = $this->model->create($data);
        echo json_encode(['success' => $ok, 'message' => $ok ? 'Empleado creado exitosamente.' : 'Error al crear empleado.']);
    }

    // ── Obtener uno (JSON para modal editar) ─────────────────────────────────
    public function show(): void
    {
        $this->requireLogin();
        header('Content-Type: application/json');
        $id = (int)($_GET['id'] ?? 0);
        $emp = $this->model->getById($id);
        // No enviamos la contraseña al frontend
        if ($emp) {
            unset($emp['contrasena']);
        }
        echo json_encode($emp ?: ['error' => 'No encontrado']);
    }

    // ── Actualizar ────────────────────────────────────────────────────────────
    public function update(): void
    {
        $this->requireLogin();
        header('Content-Type: application/json');
        $id = (int)($_POST['id'] ?? 0);

        $data = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'cedula' => trim($_POST['cedula'] ?? ''),
            'direccion' => trim($_POST['direccion'] ?? ''),
            'telefono' => trim($_POST['telefono'] ?? ''),
            'cargo' => trim($_POST['cargo'] ?? ''),
            'fecha_nacimiento' => trim($_POST['fecha_nacimiento'] ?? ''),
            'eps' => trim($_POST['eps'] ?? ''),
            'arl' => trim($_POST['arl'] ?? ''),
            'usuario' => trim($_POST['usuario'] ?? ''),
            'contrasena' => trim($_POST['contrasena'] ?? ''),
            'rol_sistema' => trim($_POST['rol_sistema'] ?? 'empleado'),
        ];

        if (empty($data['nombre'])) {
            echo json_encode(['success' => false, 'message' => 'El nombre es obligatorio.']);
            return;
        }

        if (!empty($data['usuario']) && $this->model->usuarioExiste($data['usuario'], $id)) {
            echo json_encode(['success' => false, 'message' => 'El nombre de usuario ya está en uso.']);
            return;
        }

        $ok = $this->model->update($id, $data);
        echo json_encode(['success' => $ok, 'message' => $ok ? 'Empleado actualizado.' : 'Error al actualizar.']);
    }

    // ── Eliminar ──────────────────────────────────────────────────────────────
    public function delete(): void
    {
        $this->requireLogin();
        header('Content-Type: application/json');
        $id = (int)($_POST['id'] ?? 0);
        $ok = $this->model->delete($id);
        echo json_encode(['success' => $ok, 'message' => $ok ? 'Empleado eliminado.' : 'Error al eliminar.']);
    }

    // ── Toggle activo/inactivo ────────────────────────────────────────────────
    public function toggle(): void
    {
        $this->requireLogin();
        header('Content-Type: application/json');
        $id = (int)($_POST['id'] ?? 0);
        $ok = $this->model->toggleActivo($id);
        echo json_encode(['success' => $ok]);
    }
}