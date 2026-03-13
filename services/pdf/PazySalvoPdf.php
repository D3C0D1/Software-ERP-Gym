<?php
require_once __DIR__ . '/PdfBase.php';

class PazySalvoPdf extends PdfBase
{
    public function __construct(array $clubInfo, string $hexColor = 'd5023a')
    {
        parent::__construct($clubInfo, 'PAZ Y SALVO', $hexColor);
    }

    public function generate(array $d): void
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 8, 'CERTIFICADO DE PAZ Y SALVO', 0, 1, 'C');
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 6, strtoupper($this->clubInfo['name'] ?? ''), 0, 1, 'C');
        $this->hrLine();
        $this->Ln(4);

        $nombre = $d['jugador_nombre'] ?? '—';
        $docType = $d['doc_type'] ?? 'CC';
        $docNo = $d['jugador_doc'] ?? '—';
        $cat = $d['categoria'] ?? '';

        $this->SetFont('Arial', '', 11);
        $texto = "El suscrito certifica que el jugador/miembro " . strtoupper($nombre)
            . ", identificado(a) con " . $docType . " N° " . $docNo
            . ($cat ? ", categoría " . $cat : "")
            . ", se encuentra a PAZ Y SALVO con " . ($this->clubInfo['name'] ?? 'esta academia')
            . " por concepto de mensualidades, inscripciones y demás obligaciones financieras"
            . " adquiridas hasta la fecha de emisión.";
        $this->MultiCell(0, 7, $texto, 0, 'J');
        $this->Ln(6);

        [$r, $g, $b] = $this->hexRgb();
        $this->SetFillColor($r, $g, $b);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(95, 10, '  Fecha emisión: ' . ($d['fecha_emision'] ?? date('d/m/Y')), 0, 0, 'L', true);
        $this->Cell(86, 10, 'Válido hasta: ' . ($d['valido_hasta'] ?? date('d/m/Y', strtotime('+1 month'))) . '  ', 0, 1, 'R', true);
        $this->SetTextColor(30, 30, 30);
        $this->Ln(8);

        $this->sectionTitle('Información del Miembro');
        $this->field('Nombre completo', $nombre);
        $this->field('Identificación', $docType . ' ' . $docNo);
        $this->field('Categoría', $cat ?: '—');
        $this->field('Estado', 'ACTIVO — SIN DEUDAS PENDIENTES');
        $this->Ln(6);

        if (!empty($d['notas'])) {
            $this->SetFont('Arial', 'I', 9);
            $this->SetTextColor(100, 100, 100);
            $this->MultiCell(0, 5, 'Observaciones: ' . $d['notas']);
            $this->SetTextColor(30, 30, 30);
        }

        $this->Ln(18);
        $ly = $this->GetY();
        $this->Line(70, $ly, 145, $ly);
        $this->Ln(2);
        $this->SetFont('Arial', '', 9);
        $this->Cell(0, 5, 'Firma y sello: ' . ($d['emitido_por'] ?? 'Administración'), 0, 1, 'C');
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(150, 150, 150);
        $this->Cell(0, 4, ($this->clubInfo['name'] ?? '') . ' · ' . ($this->clubInfo['city'] ?? ''), 0, 1, 'C');
    }
}