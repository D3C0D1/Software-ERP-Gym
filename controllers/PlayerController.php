<?php
require_once 'models/PlayerModel.php';

class PlayerController
{
    private $model;

    public function __construct()
    {
        $this->requireLogin();
        $this->model = new PlayerModel();
    }

    /* ── Vista principal ─────────────────────────────── */
    public function index()
    {
        $busqueda = trim($_GET['q'] ?? '');
        $players = $this->model->getAll($busqueda);
        include 'views/players/index.php';
    }

    /* ── Obtener un jugador (AJAX) ───────────────────── */
    public function show()
    {
        header('Content-Type: application/json');
        $id = (int)($_GET['id'] ?? 0);
        $player = $this->model->getById($id);
        if (!$player) {
            echo json_encode(['error' => 'Jugador no encontrado']);
        }
        else {
            echo json_encode($player);
        }
    }

    /* ── Crear jugador ───────────────────────────────── */
    public function store()
    {
        header('Content-Type: application/json');
        $data = $_POST;

        if (empty(trim($data['nombre_completo'] ?? ''))) {
            echo json_encode(['success' => false, 'message' => 'El nombre del jugador es obligatorio.']);
            return;
        }

        $ok = $this->model->create($data);
        echo json_encode([
            'success' => $ok,
            'message' => $ok ? 'Jugador registrado correctamente.' : 'Error al registrar el jugador.'
        ]);
    }

    /* ── Actualizar jugador ──────────────────────────── */
    public function update()
    {
        header('Content-Type: application/json');
        $id = (int)($_POST['id'] ?? 0);
        $data = $_POST;

        if (empty(trim($data['nombre_completo'] ?? ''))) {
            echo json_encode(['success' => false, 'message' => 'El nombre del jugador es obligatorio.']);
            return;
        }

        $ok = $this->model->update($id, $data);
        echo json_encode([
            'success' => $ok,
            'message' => $ok ? 'Jugador actualizado correctamente.' : 'Error al actualizar el jugador.'
        ]);
    }

    /* ── Eliminar jugador ────────────────────────────── */
    public function delete()
    {
        header('Content-Type: application/json');
        $id = (int)($_POST['id'] ?? 0);
        $ok = $this->model->delete($id);
        echo json_encode([
            'success' => $ok,
            'message' => $ok ? 'Jugador eliminado correctamente.' : 'Error al eliminar el jugador.'
        ]);
    }

    /* ── Verificar sesión ────────────────────────────── */
    private function requireLogin()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
    }
}