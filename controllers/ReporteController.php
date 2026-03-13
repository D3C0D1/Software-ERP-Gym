<?php
require_once 'models/ReporteModel.php';
require_once 'services/pdf/ReportePdf.php';

class ReporteController
{
    private PDO $pdo;
    private ReporteModel $model;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->model = new ReporteModel($pdo);
    }

    private function checkAuth(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }

    // ── Filtros desde GET ─────────────────────────────────────
    private function filtros(array $allowed = []): array
    {
        $f = [];
        foreach ($allowed as $k) {
            $v = trim($_GET[$k] ?? '');
            if ($v !== '')
                $f[$k] = htmlspecialchars($v, ENT_QUOTES);
        }
        return $f;
    }

    private function page(): int
    {
        return max(1, (int)($_GET['page'] ?? 1));
    }
    private function perPage(): int
    {
        return (int)($_GET['pp'] ?? 25);
    }

    // ── 1. Panel de navegación ────────────────────────────────
    // index.php?action=reportes
    public function index(): void
    {
        $this->checkAuth();
        require_once 'views/reportes/index.php';
    }

    // ── 2. Cartera ────────────────────────────────────────────
    // index.php?action=reporte_cartera
    public function cartera(): void
    {
        $this->checkAuth();
        $filtros = $this->filtros(['categoria', 'desde', 'hasta']);
        $page = $this->page();
        $result = $this->model->cartera($filtros, $page, $this->perPage());
        $categorias = $this->model->categorias();

        if (isset($_GET['export'])) {
            $this->export('cartera', $result['data'], ['jugador', 'document_no', 'category', 'meses_pendientes', 'deuda_total', 'abonado', 'saldo_pendiente', 'periodo_mas_antiguo'], $_GET['export']);
            return;
        }
        require_once 'views/reportes/cartera.php';
    }

    // ── 3. Ingresos ───────────────────────────────────────────
    public function ingresos(): void
    {
        $this->checkAuth();
        $filtros = $this->filtros(['desde', 'hasta', 'medio_pago', 'tipo']);
        $page = $this->page();
        $result = $this->model->ingresos($filtros, $page, $this->perPage());

        if (isset($_GET['export'])) {
            $this->export('ingresos', $result['data'], ['payment_date', 'jugador', 'concepto', 'charge_type', 'period', 'amount', 'payment_method', 'recibo_no'], $_GET['export']);
            return;
        }
        require_once 'views/reportes/ingresos.php';
    }

    // ── 4. Inventario ─────────────────────────────────────────
    public function inventario(): void
    {
        $this->checkAuth();
        $filtros = $this->filtros(['producto_id', 'desde', 'hasta']);
        $page = $this->page();
        $result = $this->model->inventario($filtros, $page, $this->perPage());

        if (isset($_GET['export'])) {
            $this->export('inventario', $result['data'], ['producto', 'sku', 'categoria', 'cost_price', 'sale_price', 'total_entradas', 'total_salidas', 'stock_actual', 'utilidad_bruta'], $_GET['export']);
            return;
        }
        require_once 'views/reportes/inventario.php';
    }

    // ── 5. Jugadores ──────────────────────────────────────────
    public function jugadores(): void
    {
        $this->checkAuth();
        $filtros = $this->filtros(['estado', 'categoria', 'desde', 'hasta']);
        $page = $this->page();
        $result = $this->model->jugadores($filtros, $page, $this->perPage());

        if (isset($_GET['export'])) {
            $this->export('jugadores', $result['data'], ['first_name', 'last_name', 'document_no', 'category', 'status', 'enrollment_date', 'docs_pendientes', 'meses_deuda', 'deuda_total'], $_GET['export']);
            return;
        }
        require_once 'views/reportes/jugadores.php';
    }

    // ── EXPORT ────────────────────────────────────────────────
    private function export(string $nombre, array $data, array $cols, string $tipo): void
    {
        // Encabezados legibles
        $labels = [
            'jugador' => 'Jugador', 'document_no' => 'Documento', 'category' => 'Categoría',
            'meses_pendientes' => 'Meses Pendientes', 'deuda_total' => 'Deuda Total',
            'abonado' => 'Abonado', 'saldo_pendiente' => 'Saldo Pendiente',
            'periodo_mas_antiguo' => 'Período Más Antiguo',
            'payment_date' => 'Fecha Pago', 'concepto' => 'Concepto',
            'charge_type' => 'Tipo Cobro', 'period' => 'Período',
            'amount' => 'Valor', 'payment_method' => 'Medio Pago', 'recibo_no' => 'N° Recibo',
            'producto' => 'Producto', 'sku' => 'SKU', 'categoria' => 'Categoría',
            'cost_price' => 'Costo', 'sale_price' => 'Precio Venta',
            'total_entradas' => 'Entradas', 'total_salidas' => 'Salidas',
            'stock_actual' => 'Stock', 'utilidad_bruta' => 'Utilidad',
            'first_name' => 'Nombre', 'last_name' => 'Apellido',
            'status' => 'Estado', 'enrollment_date' => 'Ingreso',
            'docs_pendientes' => 'Docs Pendientes', 'meses_deuda' => 'Meses Deuda',
        ];

        if ($tipo === 'csv') {
            $this->exportCSV($nombre, $data, $cols, $labels);
        }
        else {
            $club = $this->pdo->query("SELECT * FROM club_info LIMIT 1")->fetch(PDO::FETCH_ASSOC) ?: [];
            $pdf = new ReportePdf($club, strtoupper($nombre));
            $pdf->buildTable(
                array_map(fn($c) => $labels[$c] ?? $c, $cols),
                $data, $cols
            );
            $pdf->Output('D', "reporte_{$nombre}_" . date('Ymd') . '.pdf');
        }
    }

    private function exportCSV(string $nombre, array $data, array $cols, array $labels): void
    {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="reporte_' . $nombre . '_' . date('Ymd') . '.csv"');
        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8 para Excel
        fputcsv($out, array_map(fn($c) => $labels[$c] ?? $c, $cols), ';');
        foreach ($data as $row) {
            fputcsv($out, array_map(fn($c) => $row[$c] ?? '', $cols), ';');
        }
        fclose($out);
        exit;
    }
}