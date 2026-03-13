<?php
require_once __DIR__ . '/../../lib/fpdf/fpdf.php';

/**
 * PdfBase — Header/Footer comunes con identidad del club.
 * Color primario: #d5023a (Academia Gym CR10)
 */
class PdfBase extends FPDF
{
    protected array $clubInfo = [];
    protected string $docTitle = '';
    protected string $primaryHex = 'd5023a';

    public function __construct(array $clubInfo, string $title, string $hexColor = 'd5023a')
    {
        parent::__construct('P', 'mm', 'Letter');
        $this->clubInfo = $clubInfo;
        $this->docTitle = $title;
        $this->primaryHex = ltrim($hexColor, '#');
        $this->SetMargins(15, 15, 15);
        $this->SetAutoPageBreak(true, 20);
        $this->AddPage();
    }

    // ── Hex → RGB ──────────────────────────────────────────
    protected function hexRgb(string $hex = ''): array
    {
        $h = ltrim($hex ?: $this->primaryHex, '#');
        return [hexdec(substr($h, 0, 2)), hexdec(substr($h, 2, 2)), hexdec(substr($h, 4, 2))];
    }

    protected function applyPrimaryFill(): void
    {
        [$r, $g, $b] = $this->hexRgb();
        $this->SetFillColor($r, $g, $b);
        $this->SetDrawColor($r, $g, $b);
    }

    // ── Header ─────────────────────────────────────────────
    public function Header(): void
    {
        [$r, $g, $b] = $this->hexRgb();
        $this->SetFillColor($r, $g, $b);
        $this->Rect(0, 0, 216, 18, 'F');

        $logo = $this->clubInfo['logo_path'] ?? 'public/uploads/logo.webp';
        if ($logo && file_exists($logo)) {
            $this->Image($logo, 4, 2, 14, 14);
        }

        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 13);
        $this->SetXY(21, 4);
        $this->Cell(120, 6, strtoupper($this->clubInfo['name'] ?? 'ACADEMIA GYM CR10'));
        $this->SetFont('Arial', '', 8);
        $this->SetXY(21, 11);
        $this->Cell(120, 4, ($this->clubInfo['city'] ?? '') . '  ·  ' . ($this->clubInfo['phone'] ?? ''));

        $this->SetFont('Arial', 'B', 10);
        $this->SetXY(0, 6);
        $this->Cell(210, 6, strtoupper($this->docTitle), 0, 0, 'R');

        $this->SetTextColor(30, 30, 30);
        $this->SetY(25);
    }

    // ── Footer ─────────────────────────────────────────────
    public function Footer(): void
    {
        $this->SetY(-13);
        [$r, $g, $b] = $this->hexRgb();
        $this->SetFillColor($r, $g, $b);
        $this->Rect(0, $this->GetY(), 216, 14, 'F');
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 8,
            'Emitido: ' . date('d/m/Y H:i') .
            '  ·  NIT: ' . ($this->clubInfo['nit'] ?? '') .
            '  ·  Pág. ' . $this->PageNo(),
            0, 0, 'C');
    }

    // ── Título de sección ──────────────────────────────────
    protected function sectionTitle(string $text): void
    {
        $this->applyPrimaryFill();
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 9);
        $this->Cell(0, 7, '   ' . strtoupper($text), 0, 1, 'L', true);
        $this->SetTextColor(30, 30, 30);
        $this->Ln(2);
    }

    // ── Campo clave-valor ──────────────────────────────────
    protected function field(string $label, string $value, float $w = 52): void
    {
        $this->SetFont('Arial', 'B', 8);
        $this->SetTextColor(100, 100, 100);
        $this->Cell($w, 6, $label . ':', 0, 0);
        $this->SetFont('Arial', '', 9);
        $this->SetTextColor(20, 20, 20);
        $this->Cell(0, 6, $value, 0, 1);
    }

    // ── Línea divisora ─────────────────────────────────────
    protected function hrLine(): void
    {
        [$r, $g, $b] = $this->hexRgb();
        $this->SetDrawColor($r, $g, $b);
        $this->Line(15, $this->GetY(), 196, $this->GetY());
        $this->Ln(3);
    }

    // ── Guardar en disco ───────────────────────────────────
    public function saveToDisk(string $dir, string $filename): string
    {
        if (!is_dir($dir))
            mkdir($dir, 0755, true);
        $path = rtrim($dir, '/') . '/' . $filename;
        $this->Output('F', $path);
        return $path;
    }
}