<?php
require_once __DIR__ . '/PdfBase.php';

/**
 * Genera carnet tamaño crédito (85.6×54mm).
 * 4 carnets por hoja Letter apaisada.
 */
class CarnetPdf extends FPDF
{
    private array $clubInfo;
    private string $primaryHex;

    public function __construct(array $clubInfo, string $hexColor = 'd5023a')
    {
        parent::__construct('L', 'mm', 'Letter');
        $this->clubInfo = $clubInfo;
        $this->primaryHex = ltrim($hexColor, '#');
        $this->SetMargins(8, 8, 8);
        $this->SetAutoPageBreak(false);
    }

    private function hexRgb(string $hex = ''): array
    {
        $h = ltrim($hex ?: $this->primaryHex, '#');
        return [hexdec(substr($h, 0, 2)), hexdec(substr($h, 2, 2)), hexdec(substr($h, 4, 2))];
    }

    public function drawCarnet(float $x, float $y, array $p): void
    {
        $w = 85.6;
        $h = 54;
        [$r, $g, $b] = $this->hexRgb();

        // Fondo blanco + borde
        $this->SetFillColor(255, 255, 255);
        $this->SetDrawColor($r, $g, $b);
        $this->SetLineWidth(0.5);
        $this->Rect($x, $y, $w, $h, 'DF');

        // Banda superior
        $this->SetFillColor($r, $g, $b);
        $this->Rect($x, $y, $w, 13, 'F');

        // Logo en banda
        $logo = $this->clubInfo['logo_path'] ?? 'public/uploads/logo.webp';
        if ($logo && file_exists($logo)) {
            $this->Image($logo, $x + 2, $y + 1.5, 10, 10);
        }

        // Nombre club en banda
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 9);
        $this->SetXY($x + 14, $y + 3);
        $this->Cell(60, 5, strtoupper($this->clubInfo['name'] ?? 'ACADEMIA GYM'));
        $this->SetFont('Arial', '', 6);
        $this->SetXY($x + 14, $y + 8.5);
        $this->Cell(60, 3, 'CARNET OFICIAL DE MIEMBRO');

        // Foto
        $photo = $p['photo_path'] ?? '';
        if ($photo && file_exists($photo)) {
            $this->Image($photo, $x + 2, $y + 15, 22, 28);
        }
        else {
            $this->SetFillColor(220, 220, 220);
            $this->Rect($x + 2, $y + 15, 22, 28, 'F');
            $this->SetTextColor(150, 150, 150);
            $this->SetFont('Arial', '', 6);
            $this->SetXY($x + 2, $y + 27);
            $this->Cell(22, 4, 'SIN FOTO', 0, 0, 'C');
        }

        // Datos
        $this->SetTextColor(20, 20, 20);
        $this->SetFont('Arial', 'B', 10);
        $this->SetXY($x + 26, $y + 15);
        $this->Cell(58, 5, strtoupper(($p['first_name'] ?? '') . ' ' . ($p['last_name'] ?? '')));

        $rows = [
            ['Categoría', $p['category'] ?? '—'],
            ['Posición', $p['position_played'] ?? '—'],
            ['Doc.', ($p['document_type'] ?? '') . ': ' . ($p['document_no'] ?? '')],
        ];
        $yy = $y + 21;
        foreach ($rows as [$label, $val]) {
            $this->SetFont('Arial', '', 7);
            $this->SetTextColor(100, 100, 100);
            $this->SetXY($x + 26, $yy);
            $this->Cell(16, 4, $label . ':');
            $this->SetFont('Arial', 'B', 8);
            $this->SetTextColor(20, 20, 20);
            $this->Cell(0, 4, $val);
            $yy += 6;
        }

        // ID badge
        $this->SetFillColor($r, $g, $b);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 8);
        $this->SetXY($x + 26, $y + 39);
        $this->Cell(58, 7, '  ID: ' . str_pad($p['id'] ?? 0, 6, '0', STR_PAD_LEFT), 0, 0, 'L', true);

        // Vigencia
        $this->SetTextColor(100, 100, 100);
        $this->SetFont('Arial', 'I', 6);
        $this->SetXY($x + 2, $y + 46);
        $this->Cell($w - 4, 4, 'Válido: ' . date('Y') . '  ·  ' . ($this->clubInfo['city'] ?? ''), 0, 0, 'C');
    }

    /** Genera página con hasta 4 carnets (2×2) */
    public function generatePage(array $players): void
    {
        $pos = [[8, 8], [105, 8], [8, 72], [105, 72]];
        $this->AddPage();
        foreach ($players as $i => $p) {
            if ($i >= 4)
                break;
            $this->drawCarnet($pos[$i][0], $pos[$i][1], $p);
        }
    }

    public function saveToDisk(string $dir, string $filename): string
    {
        if (!is_dir($dir))
            mkdir($dir, 0755, true);
        $path = rtrim($dir, '/') . '/' . $filename;
        $this->Output('F', $path);
        return $path;
    }
}