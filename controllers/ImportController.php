<?php
require_once 'services/ImportService.php';

class ImportController
{
    private PDO $pdo;
    private ImportService $svc;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->svc = new ImportService($pdo);
    }

    private function checkAuth(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }

    // ── Pantalla principal de importación ────────────────────
    // index.php?action=import
    public function index(): void
    {
        $this->checkAuth();
        $tipo = $_GET['tipo'] ?? 'players';
        $preview = $_SESSION['import_preview'] ?? null;
        unset($_SESSION['import_preview']);
        require_once 'views/import/index.php';
    }

    // ── Subir CSV y previsualizar ─────────────────────────────
    // POST index.php?action=import_upload
    public function upload(): void
    {
        $this->checkAuth();
        if (empty($_FILES['csv_file']['tmp_name'])) {
            $_SESSION['import_error'] = 'No se recibió ningún archivo.';
            header("Location: index.php?action=import");
            exit;
        }
        $result = $this->svc->uploadAndPreview($_FILES['csv_file']);
        if (isset($result['error'])) {
            $_SESSION['import_error'] = $result['error'];
            header("Location: index.php?action=import");
            exit;
        }
        $_SESSION['import_preview'] = $result;
        $_SESSION['import_filename'] = $result['filename'];
        $_SESSION['import_tipo'] = $_POST['tipo'] ?? 'players';
        header("Location: index.php?action=import&step=confirm");
        exit;
    }

    // ── Ejecutar importación confirmada ──────────────────────
    // POST index.php?action=import_run
    public function run(): void
    {
        $this->checkAuth();
        $filename = $_SESSION['import_filename'] ?? '';
        $tipo = $_SESSION['import_tipo'] ?? 'players';
        $userId = (int)$_SESSION['user_id'];
        $clubId = 1; // Single-club

        if (!$filename) {
            header("Location: index.php?action=import");
            exit;
        }

        $report = match ($tipo) {
                'players' => $this->svc->importPlayers($filename, $clubId, $userId),
                'mensualidad' => $this->svc->importMensualidad($filename, $clubId, $userId, $_POST['year_hint'] ?? date('Y')),
                'inventario' => $this->svc->importInventario($filename, $userId),
                default => ['errores' => ['Tipo de importación desconocido.']],
            };

        unset($_SESSION['import_filename'], $_SESSION['import_tipo']);
        $_SESSION['import_report'] = $report;
        header("Location: index.php?action=import&step=report");
        exit;
    }
}