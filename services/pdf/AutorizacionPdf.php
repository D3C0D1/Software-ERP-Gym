<?php
require_once __DIR__ . '/PdfBase.php';

class AutorizacionPdf extends PdfBase
{
    public function __construct(array $clubInfo, string $hexColor = 'd5023a')
    {
        parent::__construct($clubInfo, 'AUTORIZACIÓN USO DE IMAGEN Y DATOS', $hexColor);
    }

    public function generate(array $d): void
    {
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 8, 'AUTORIZACIÓN DE USO DE IMAGEN, VOZ Y DATOS PERSONALES', 0, 1, 'C');
        $this->hrLine();
        $this->SetFont('Arial', '', 10);
        $intro = "En cumplimiento de la Ley 1581 de 2012 (Habeas Data), el acudiente/"
            . "representante legal cuya firma aparece al pie, autoriza de manera libre, "
            . "expresa e informada a " . strtoupper($this->clubInfo['name'] ?? 'la academia')
            . " para el tratamiento de los datos personales y la imagen del menor/jugador "
            . "que se relaciona a continuación.";
        $this->MultiCell(0, 6, $intro, 0, 'J');
        $this->Ln(4);

        $this->sectionTitle('Datos del Jugador / Miembro');
        $this->field('Nombre completo', $d['jugador_nombre'] ?? '—');
        $this->field('Identificación', $d['jugador_doc'] ?? '—');
        $this->field('Fecha nacimiento', $d['jugador_dob'] ?? '—');
        $this->Ln(4);

        $this->sectionTitle('Datos del Acudiente / Representante Legal');
        $this->field('Nombre', $d['acudiente_nombre'] ?? '___________________________');
        $this->field('Identificación', $d['acudiente_doc'] ?? '___________________________');
        $this->field('Parentesco', $d['acudiente_parentesco'] ?? '___________________________');
        $this->field('Teléfono', $d['acudiente_phone'] ?? '___________________________');
        $this->Ln(4);

        $this->sectionTitle('Alcances Autorizados');
        [$r, $g, $b] = $this->hexRgb();
        $this->SetDrawColor($r, $g, $b);
        $this->SetLineWidth(0.5);
        $checks = [
            'Publicación de fotos y videos en redes sociales y medios del club.',
            'Uso de imagen en material publicitario impreso (afiches, volantes, uniformes).',
            'Procesamiento de datos personales para gestión de membresías y cobros.',
            'Envío de comunicaciones vía WhatsApp / Email / SMS.',
            'Registro en plataformas deportivas y bases de datos de resultados.',
        ];
        foreach ($checks as $chk) {
            $cx = $this->GetX();
            $cy = $this->GetY();
            $this->Rect($cx, $cy + 1, 4, 4);
            $this->SetX($cx + 6);
            $this->SetFont('Arial', '', 9);
            $this->MultiCell(0, 5, $chk);
            $this->Ln(1);
        }

        $this->Ln(4);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(100, 100, 100);
        $this->MultiCell(0, 5, "El titular puede revocar esta autorización dirigiéndose por escrito a: "
            . ($this->clubInfo['email'] ?? 'email del club') . '.', 0, 'J');
        $this->SetTextColor(30, 30, 30);

        $this->Ln(10);
        $this->SetFont('Arial', '', 9);
        $this->Cell(0, 5, 'Fecha: ' . ($d['fecha_autorizacion'] ?? date('d/m/Y')), 0, 1, 'R');
        $this->Ln(10);
        $ly = $this->GetY();
        $this->Line(20, $ly, 90, $ly);
        $this->Line(110, $ly, 185, $ly);
        $this->Ln(2);
        $this->SetFont('Arial', '', 8);
        $this->SetX(20);
        $this->Cell(70, 4, 'Firma Acudiente', 0, 0, 'C');
        $this->SetX(110);
        $this->Cell(75, 4, 'Sello del Club', 0, 1, 'C');
        $this->SetX(20);
        $this->SetFont('Arial', 'I', 7);
        $this->SetTextColor(100, 100, 100);
        $this->Cell(70, 4, ($d['acudiente_nombre'] ?? '') . ' · ' . ($d['acudiente_doc'] ?? ''), 0, 0, 'C');
    }
}