<?php
require_once __DIR__ . '/PdfBase.php';

class DocumentosPendientesPdf extends PdfBase
{
    public function __construct(array $clubInfo, string $hexColor = 'd5023a')
    {
        parent::__construct($clubInfo, 'DOCUMENTOS PENDIENTES', $hexColor);
    }

    public function generate(array $player, array $documentos): void
    {
        $this->sectionTitle('Datos del Jugador');
        $this->field('Nombre', $player['first_name'] . ' ' . $player['last_name']);
        $this->field('Identificación', ($player['document_type'] ?? '') . ' ' . ($player['document_no'] ?? ''));
        $this->field('Categoría', $player['category'] ?? '—');
        $this->field('Ingreso', $player['enrollment_date'] ?? '—');
        $this->Ln(4);

        $total = count($documentos);
        $entregados = count(array_filter($documentos, fn($d) => in_array($d['status'] ?? 'pending', ['uploaded', 'verified'])));
        $pendientes = $total - $entregados;

        [$r, $g, $b] = $this->hexRgb();
        $this->SetFillColor($r, $g, $b);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(60, 8, "  Total: $total", 0, 0, 'L', true);
        $this->SetFillColor(16, 185, 129);
        $this->Cell(60, 8, "  Entregados: $entregados", 0, 0, 'L', true);
        $this->SetFillColor(239, 68, 68);
        $this->Cell(61, 8, "  Pendientes: $pendientes ", 0, 1, 'R', true);
        $this->SetTextColor(30, 30, 30);
        $this->Ln(5);

        $this->sectionTitle('Checklist de Documentos');
        $this->SetFont('Arial', 'B', 8);
        $this->SetFillColor(245, 245, 245);
        $this->Cell(10, 7, '#', 1, 0, 'C', true);
        $this->Cell(90, 7, 'Documento', 1, 0, 'L', true);
        $this->Cell(25, 7, 'Obligatorio', 1, 0, 'C', true);
        $this->Cell(30, 7, 'Estado', 1, 0, 'C', true);
        $this->Cell(26, 7, 'Nota', 1, 1, 'C', true);

        $labels = ['pending' => 'PENDIENTE', 'uploaded' => 'ENTREGADO', 'verified' => 'VERIFICADO', 'rejected' => 'RECHAZADO'];
        $colors = ['pending' => [239, 68, 68], 'uploaded' => [59, 130, 246], 'verified' => [16, 185, 129], 'rejected' => [245, 158, 11]];

        foreach ($documentos as $i => $doc) {
            $st = $doc['status'] ?? 'pending';
            [$sr, $sg, $sb] = $colors[$st] ?? [150, 150, 150];
            $this->SetFont('Arial', '', 8);
            $this->SetFillColor(255, 255, 255);
            $this->SetTextColor(30, 30, 30);
            $this->Cell(10, 6, $i + 1, 1, 0, 'C');
            $this->Cell(90, 6, $doc['doc_name'] ?? '—', 1, 0, 'L');
            $this->Cell(25, 6, ($doc['is_required'] ?? 0) ? 'SÍ' : 'NO', 1, 0, 'C');
            $this->SetFillColor($sr, $sg, $sb);
            $this->SetTextColor(255, 255, 255);
            $this->SetFont('Arial', 'B', 7);
            $this->Cell(30, 6, $labels[$st] ?? $st, 1, 0, 'C', true);
            $this->SetFillColor(255, 255, 255);
            $this->SetTextColor(30, 30, 30);
            $this->SetFont('Arial', 'I', 7);
            $this->Cell(26, 6, substr($doc['rejection_note'] ?? '', 0, 22), 1, 1, 'L');
        }

        $this->Ln(5);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(120, 120, 120);
        $this->MultiCell(0, 4, 'Entregue los documentos pendientes en secretaría. La verificación puede tardar hasta 3 días hábiles.');
    }
}