<?php
require_once __DIR__ . '/PdfBase.php';

class ReciboPdf extends PdfBase
{
    public function __construct(array $clubInfo, string $hexColor = 'd5023a')
    {
        parent::__construct($clubInfo, 'RECIBO DE PAGO', $hexColor);
    }

    public function generate(array $d): void
    {
        // Número de recibo destacado
        [$r, $g, $b] = $this->hexRgb();
        $this->SetFillColor($r, $g, $b);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 22);
        $this->Cell(0, 14, 'N° ' . str_pad($d['consecutivo'] ?? 0, 6, '0', STR_PAD_LEFT), 0, 1, 'R', true);
        $this->SetTextColor(30, 30, 30);
        $this->Ln(5);

        // Titular
        $this->sectionTitle('Datos del Titular');
        $this->field('Jugador / Miembro', $d['jugador_nombre'] ?? '—');
        $this->field('Identificación', $d['jugador_doc'] ?? '—');
        $this->field('Categoría', $d['categoria'] ?? '—');
        $this->Ln(3);

        // Detalle
        $this->sectionTitle('Detalle del Pago');
        $this->field('Concepto', $d['concepto'] ?? '—');
        $this->field('Período', $d['periodo'] ?? '—');
        $this->field('Fecha pago', $d['fecha_pago'] ?? date('d/m/Y'));
        $this->field('Medio pago', strtoupper($d['medio_pago'] ?? 'EFECTIVO'));
        if (!empty($d['referencia']))
            $this->field('Referencia', $d['referencia']);
        $this->Ln(4);

        // Valor
        $this->hrLine();
        $this->SetFont('Arial', '', 11);
        $this->Cell(120, 12, 'VALOR PAGADO:', 0, 0);
        $this->SetFont('Arial', 'B', 20);
        $this->SetTextColor($r, $g, $b);
        $this->Cell(0, 12, '$ ' . number_format($d['valor'] ?? 0, 0, ',', '.'), 0, 1, 'R');
        $this->SetTextColor(30, 30, 30);
        $this->hrLine();

        if (!empty($d['notas'])) {
            $this->SetFont('Arial', 'I', 8);
            $this->SetTextColor(100, 100, 100);
            $this->MultiCell(0, 5, 'Nota: ' . $d['notas']);
            $this->SetTextColor(30, 30, 30);
        }

        // Firmas
        $this->Ln(14);
        $ly = $this->GetY();
        $this->Line(25, $ly, 90, $ly);
        $this->Line(120, $ly, 190, $ly);
        $this->Ln(2);
        $this->SetFont('Arial', '', 8);
        $this->SetX(25);
        $this->Cell(65, 4, 'Firma del Pagador', 0, 0, 'C');
        $this->SetX(120);
        $this->Cell(70, 4, 'Recibió: ' . ($d['recibe_nombre'] ?? 'Cajero'), 0, 1, 'C');

        // Legal
        $this->Ln(8);
        $this->SetFont('Arial', 'I', 7);
        $this->SetTextColor(150, 150, 150);
        $this->MultiCell(0, 4, 'Este recibo es el único comprobante válido de pago. Consérvelo. '
            . ($this->clubInfo['name'] ?? '') . ' · NIT: ' . ($this->clubInfo['nit'] ?? ''));
    }
}