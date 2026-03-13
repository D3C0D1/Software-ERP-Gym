<?php
require_once 'models/CajaModel.php';
require_once 'services/pdf/PdfBase.php';

class CajaController
{
    private PDO $pdo;
    private CajaModel $model;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->model = new CajaModel($pdo);
    }

    private function checkAuth(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }

    /** index.php?action=caja  → panel principal */
    public function index(): void
    {
        $this->checkAuth();
        $cajaAbierta = $this->model->cajaAbierta();
        $historial = $this->model->historial(10);
        $movimientos = $cajaAbierta ? $this->model->movimientos($cajaAbierta['id']) : [];
        $totales = $cajaAbierta ? $this->model->totalesPorMedio($cajaAbierta['id']) : [];
        require_once 'views/caja/index.php';
    }

    /** POST index.php?action=caja_abrir */
    public function abrir(): void
    {
        $this->checkAuth();
        // Solo si no hay caja abierta
        if ($this->model->cajaAbierta()) {
            $_SESSION['caja_msg'] = ['type' => 'warning', 'text' => 'Ya hay una caja abierta hoy.'];
            header("Location: index.php?action=caja");
            exit;
        }
        $saldo = (float)str_replace(['.', '$', ' '], ['', '', ''], $_POST['saldo_inicial'] ?? '0');
        $notas = htmlspecialchars(trim($_POST['notas'] ?? ''));
        $this->model->abrir((int)$_SESSION['user_id'], $saldo, $notas);
        $_SESSION['caja_msg'] = ['type' => 'success', 'text' => 'Caja abierta correctamente.'];
        header("Location: index.php?action=caja");
        exit;
    }

    /** POST index.php?action=caja_cerrar */
    public function cerrar(): void
    {
        $this->checkAuth();
        $caja = $this->model->cajaAbierta();
        if (!$caja) {
            $_SESSION['caja_msg'] = ['type' => 'danger', 'text' => 'No hay caja abierta.'];
            header("Location: index.php?action=caja");
            exit;
        }
        $saldoFisico = (float)str_replace(['.', '$', ' '], ['', '', ''], $_POST['saldo_fisico'] ?? '0');
        $obs = htmlspecialchars(trim($_POST['observacion'] ?? ''));
        $resumen = $this->model->cerrar($caja['id'], $saldoFisico, $obs, (int)$_SESSION['user_id']);
        $_SESSION['caja_resumen'] = $resumen;
        $_SESSION['caja_msg'] = ['type' => 'success', 'text' => 'Caja cerrada correctamente.'];
        header("Location: index.php?action=caja_resumen&id=" . $caja['id']);
        exit;
    }

    /** GET index.php?action=caja_resumen&id=X → resumen del cierre */
    public function resumen(): void
    {
        $this->checkAuth();
        $cajaId = (int)($_GET['id'] ?? 0);
        $caja = $this->model->getById($cajaId);
        if (!$caja) {
            header("Location: index.php?action=caja");
            exit;
        }
        $movimientos = $this->model->movimientos($cajaId);
        $totales = $this->model->totalesPorMedio($cajaId);
        require_once 'views/caja/resumen.php';
    }

    /** GET index.php?action=caja_pdf&id=X → genera PDF del cierre */
    public function pdf(): void
    {
        $this->checkAuth();
        $cajaId = (int)($_GET['id'] ?? 0);
        $caja = $this->model->getById($cajaId);
        if (!$caja) {
            http_response_code(404);
            exit('No encontrado');
        }
        $movs = $this->model->movimientos($cajaId);
        $totales = $this->model->totalesPorMedio($cajaId);

        // Cargar info del club
        $club = $this->pdo->query("SELECT * FROM club_info LIMIT 1")->fetch(PDO::FETCH_ASSOC) ?: [];

        $pdf = new CajaPdf($club, $caja, $movs, $totales);
        $dir = 'storage/docs/cajas';
        if (!is_dir($dir))
            mkdir($dir, 0755, true);
        $file = $dir . '/caja_' . $cajaId . '_' . date('Ymd') . '.pdf';
        $pdf->Output('D', $file);
    }
}