<?php
require_once __DIR__ . '/PdfBase.php';

/**
 * ReportePdf — PDF genérico de tabla para cualquier reporte.
 */
class ReportePdf extends PdfBase
{
    public function __construct(array $clubInfo, string $title)
    {
        parent::__construct($clubInfo, $title, 'd5023a');
    }

    /**
     * @param array $headers  - Etiquetas de columna
     * @param array $data     - Filas de datos
     * @param array $cols     - Claves de las columnas en cada fila
     */
    public function buildTable(array $headers, array $data, array $cols): void
    {
        if (empty($data)) {
            $this->SetFont('Arial', 'I', 10);
            $this->SetTextColor(150, 150, 150);
            $this->Cell(0, 10, 'No hay datos para este reporte.', 0, 1, 'C');
            return;
        }

        $n = count($headers);
        $pageW = $this->GetPageWidth() - 30; // margen 15 c/lado
        $colW = array_fill(0, $n, round($pageW / $n, 1));

        // Cabecera
        $this->applyPrimaryFill();
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 7);
        foreach ($headers as $i => $h) {
            $this->Cell($colW[$i], 7, mb_substr($h, 0, 18), 1, 0, 'C', true);
        }
        $this->Ln();

        // Filas
        $this->SetFillColor(248, 250, 252);
        $fill = false;
        foreach ($data as $row) {
            if ($this->GetY() > 255) {
                $this->AddPage();
                // Repetir cabecera
                $this->applyPrimaryFill();
                $this->SetTextColor(255, 255, 255);
                $this->SetFont('Arial', 'B', 7);
                foreach ($headers as $i => $h) {
                    $this->Cell($colW[$i], 7, mb_substr($h, 0, 18), 1, 0, 'C', true);
                }
                $this->Ln();
            }
            $this->SetTextColor(30, 30, 30);
            $this->SetFont('Arial', '', 7);
            foreach ($cols as $i => $k) {
                $val = $row[$k] ?? '';
                // Formatear números
                if (is_numeric($val) && in_array($k, ['deuda_total', 'saldo_pendiente', 'amount', 'abonado', 'utilidad_bruta', 'cost_price', 'sale_price', 'deuda'])) {
                    $val = '$ ' . number_format((float)$val, 0, ',', '.');
                }
                $this->Cell($colW[$i], 6, mb_substr((string)$val, 0, 22), 1, 0, 'L', $fill);
            }
            $this->Ln();
            $fill = !$fill;
        }

        // Total de registros
        $this->Ln(3);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(100, 100, 100);
        $this->Cell(0, 5, 'Total: ' . count($data) . ' registros — Generado: ' . date('d/m/Y H:i'), 0, 1, 'R');
    }
}