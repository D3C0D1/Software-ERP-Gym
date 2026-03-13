<?php
require_once __DIR__ . '/PdfBase.php';

/**
 * Genera el PDF de cierre de caja.
 * Uso: $pdf = new CajaPdf($club, $caja, $movimientos, $totales);
 * $pdf->Output('D', 'cierre_caja.pdf');
 */
class CajaPdf extends PdfBase
{
    public function __construct(array $clubInfo, array $caja, array $movimientos, array $totales)
    {
        parent::__construct($clubInfo, 'RESUMEN DE CIERRE DE CAJA', 'd5023a');
        $this->buildContent($caja, $movimientos, $totales);
    }

    private function fmt(float $n): string
    {
        return '$ ' . number_format($n, 0, ',', '.');
    }

    private function buildContent(array $caja, array $movs, array $totales): void
    {
        $medioLabel = ['cash' => 'Efectivo', 'transfer' => 'Transferencia', 'card' => 'Tarjeta', 'other' => 'Otro'];

        // ── Fecha y usuario ──────────────────────────────
        $this->SetFont('Arial', '', 10);
        $this->Cell(90, 6, 'Fecha: ' . date('d/m/Y', strtotime($caja['fecha'])), 0, 0);
        $this->Cell(0, 6, 'Cajero: ' . ($caja['usuario_nombre'] ?? '—'), 0, 1, 'R');
        $this->Ln(2);

        // ── Arqueo ───────────────────────────────────────
        $this->sectionTitle('ARQUEO DE CAJA');
        $rows = [
            ['Saldo inicial', $caja['saldo_inicial']],
            ['+ Total ingresos', $caja['total_ingresos']],
            ['− Total egresos', $caja['total_egresos']],
            ['= Saldo esperado', (float)$caja['saldo_inicial'] + (float)$caja['total_ingresos'] - (float)$caja['total_egresos']],
            ['Físico contado', $caja['saldo_final']],
        ];
        foreach ($rows as [$label, $val]) {
            $this->SetFont('Arial', '', 9);
            $this->SetTextColor(60, 60, 60);
            $this->Cell(100, 7, $label, 0, 0);
            $this->SetFont('Arial', 'B', 9);
            $this->SetTextColor(20, 20, 20);
            $this->Cell(0, 7, $this->fmt((float)$val), 0, 1, 'R');
        }
        $dif = (float)$caja['diferencia'];
        [$r, $g, $b] = $dif >= 0 ? [16, 185, 129] : [239, 68, 68];
        $this->SetTextColor($r, $g, $b);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(100, 8, 'DIFERENCIA', 0, 0);
        $this->Cell(0, 8, ($dif >= 0 ? '+ ' : '') . $this->fmt($dif), 0, 1, 'R');
        $this->SetTextColor(30, 30, 30);
        $this->Ln(3);

        // ── Por medio de pago ────────────────────────────
        $this->sectionTitle('POR MEDIO DE PAGO');
        $this->SetFont('Arial', 'B', 8);
        $this->SetFillColor(245, 245, 245);
        $this->Cell(80, 6, 'Medio', 1, 0, 'L', true);
        $this->Cell(55, 6, 'Ingresos', 1, 0, 'R', true);
        $this->Cell(0, 6, 'Egresos', 1, 1, 'R', true);
        foreach ($totales as $medio => $vals) {
            $this->SetFont('Arial', '', 8);
            $this->Cell(80, 6, $medioLabel[$medio] ?? $medio, 1, 0, 'L');
            $this->SetTextColor(16, 185, 129);
            $this->Cell(55, 6, $this->fmt($vals['ingresos']), 1, 0, 'R');
            $this->SetTextColor(239, 68, 68);
            $this->Cell(0, 6, $this->fmt($vals['egresos']), 1, 1, 'R');
            $this->SetTextColor(30, 30, 30);
        }
        $this->Ln(3);

        // ── Movimientos ──────────────────────────────────
        $this->sectionTitle('DETALLE DE MOVIMIENTOS');
        $this->SetFont('Arial', 'B', 7);
        $this->SetFillColor(245, 245, 245);
        $this->Cell(15, 5, 'Tipo', 1, 0, 'C', true);
        $this->Cell(70, 5, 'Descripción', 1, 0, 'L', true);
        $this->Cell(40, 5, 'Concepto', 1, 0, 'L', true);
        $this->Cell(25, 5, 'Medio', 1, 0, 'C', true);
        $this->Cell(0, 5, 'Valor', 1, 1, 'R', true);

        foreach ($movs as $m) {
            if ($this->GetY() > 245) {
                $this->AddPage();
            }
            $tipo = $m['tipo'] === 'ingreso' ? '▲' : '▼';
            [$r, $g, $b] = $m['tipo'] === 'ingreso' ? [16, 185, 129] : [239, 68, 68];
            $this->SetTextColor($r, $g, $b);
            $this->SetFont('Arial', 'B', 7);
            $this->Cell(15, 5, $tipo, 1, 0, 'C');
            $this->SetTextColor(30, 30, 30);
            $this->SetFont('Arial', '', 7);
            $this->Cell(70, 5, mb_substr($m['descripcion'] ?? '', 0, 35), 1, 0, 'L');
            $this->Cell(40, 5, mb_substr($m['concepto'] ?? '', 0, 20), 1, 0, 'L');
            $this->Cell(25, 5, $medioLabel[$m['payment_method'] ?? 'cash'] ?? '—', 1, 0, 'C');
            $val = ($m['tipo'] === 'egreso' ? '− ' : '+ ') . $this->fmt((float)$m['amount']);
            $this->SetTextColor($r, $g, $b);
            $this->Cell(0, 5, $val, 1, 1, 'R');
            $this->SetTextColor(30, 30, 30);
        }

        // ── Firma ────────────────────────────────────────
        $this->Ln(10);
        $ly = $this->GetY();
        $this->Line(20, $ly, 80, $ly);
        $this->Line(100, $ly, 170, $ly);
        $this->Ln(2);
        $this->SetFont('Arial', '', 8);
        $this->SetX(20);
        $this->Cell(60, 4, 'Cajero: ' . ($caja['usuario_nombre'] ?? ''), 0, 0, 'C');
        $this->SetX(100);
        $this->Cell(70, 4, 'Supervisor / Vo.Bo.', 0, 1, 'C');

        if (!empty($caja['observacion'])) {
            $this->Ln(4);
            $this->SetFont('Arial', 'I', 8);
            $this->SetTextColor(100, 100, 100);
            $this->MultiCell(0, 5, 'Observación: ' . $caja['observacion']);
        }
    }
}