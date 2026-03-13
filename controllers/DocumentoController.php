<?php
require_once 'models/DocumentoModel.php';
require_once 'services/pdf/CarnetPdf.php';
require_once 'services/pdf/ReciboPdf.php';
require_once 'services/pdf/PazySalvoPdf.php';
require_once 'services/pdf/DocumentosPendientesPdf.php';
require_once 'services/pdf/AutorizacionPdf.php';

class DocumentoController
{
    private PDO $pdo;
    private array $clubInfo;
    private string $storageDir = 'storage/docs';
    private string $primaryColor = 'd5023a';

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $row = $pdo->query("SELECT * FROM club_info LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        $this->clubInfo = $row ?: ['name' => 'Academia Gym CR10', 'nit' => '', 'city' => '', 'phone' => '', 'logo_path' => 'public/uploads/logo.webp'];
    }

    private function checkAuth(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }

    private function getPlayer(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT p.*, ph.photo_path
            FROM players p
            LEFT JOIN player_photos ph ON ph.player_id=p.id AND ph.is_profile=1
            WHERE p.id=:id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    private function streamPdf(string $filePath, string $name): void
    {
        if (!file_exists($filePath)) {
            http_response_code(404);
            exit('Documento no encontrado.');
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $name . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }

    // ── Carnet: index.php?action=doc_carnet&player_id=X ─────
    public function carnet(): void
    {
        $this->checkAuth();
        $id = (int)($_GET['player_id'] ?? 0);
        $p = $this->getPlayer($id);
        if (!$p) {
            http_response_code(404);
            exit('Jugador no encontrado');
        }

        $pdf = new CarnetPdf($this->clubInfo, $this->primaryColor);
        $pdf->generatePage([$p]);
        $file = $pdf->saveToDisk($this->storageDir, "carnet_{$id}_" . time() . '.pdf');

        $snap = ['nombre' => $p['first_name'] . ' ' . $p['last_name'], 'documento' => $p['document_no'],
            'categoria' => $p['category'], 'posicion' => $p['position_played'],
            'foto' => $p['photo_path'], 'emision' => date('Y-m-d H:i:s'), 'club' => $this->clubInfo['name']];
        (new DocumentoModel($this->pdo))->registrar('carnet', $file, $snap, $id, null, null, $_SESSION['user_id'] ?? null);
        $this->streamPdf($file, "Carnet_{$p['last_name']}.pdf");
    }

    // ── Recibo: index.php?action=doc_recibo&payment_id=X ────
    public function recibo(): void
    {
        $this->checkAuth();
        $pid = (int)($_GET['payment_id'] ?? 0);
        $stmt = $this->pdo->prepare("
            SELECT py.*, c.description AS concepto, c.period AS periodo,
                   c.amount AS monto_total, c.id AS charge_id, c.player_id,
                   CONCAT(p.first_name,' ',p.last_name) AS jugador_nombre,
                   p.document_type, p.document_no, p.category,
                   r.consecutive,
                   CONCAT(e.first_name,' ',e.last_name) AS recibe_nombre
            FROM payments py
            JOIN charges c ON c.id=py.charge_id
            JOIN players p ON p.id=c.player_id
            LEFT JOIN receipts r ON r.payment_id=py.id
            LEFT JOIN employees e ON e.id=py.received_by
            WHERE py.id=:id LIMIT 1");
        $stmt->execute([':id' => $pid]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            http_response_code(404);
            exit('Pago no encontrado');
        }

        $data = [
            'consecutivo' => $row['consecutive'] ?? $pid,
            'fecha_pago' => date('d/m/Y', strtotime($row['payment_date'])),
            'jugador_nombre' => $row['jugador_nombre'],
            'jugador_doc' => $row['document_type'] . ' ' . $row['document_no'],
            'categoria' => $row['category'],
            'concepto' => $row['concepto'],
            'periodo' => $row['periodo'] ?? '—',
            'medio_pago' => $row['payment_method'],
            'referencia' => $row['reference'],
            'valor' => $row['amount'],
            'recibe_nombre' => $row['recibe_nombre'] ?? ($_SESSION['username'] ?? 'Cajero'),
            'notas' => $row['notes'],
        ];
        $pdf = new ReciboPdf($this->clubInfo, $this->primaryColor);
        $pdf->generate($data);
        $file = $pdf->saveToDisk($this->storageDir, "recibo_{$pid}_" . time() . '.pdf');
        (new DocumentoModel($this->pdo))->registrar('recibo', $file, $data, $row['player_id'], $row['charge_id'], $pid, $_SESSION['user_id'] ?? null);
        $this->streamPdf($file, "Recibo_{$row['consecutive']}.pdf");
    }

    // ── Paz y salvo: index.php?action=doc_paz&player_id=X ───
    public function pazYSalvo(): void
    {
        $this->checkAuth();
        $id = (int)($_GET['player_id'] ?? 0);
        $p = $this->getPlayer($id);
        if (!$p) {
            http_response_code(404);
            exit('Jugador no encontrado');
        }

        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM charges WHERE player_id=:pid AND status IN ('pending','partial')");
        $stmt->execute([':pid' => $id]);
        if ($stmt->fetchColumn() > 0) {
            http_response_code(400);
            exit('El jugador tiene cobros pendientes.');
        }

        $data = [
            'jugador_nombre' => $p['first_name'] . ' ' . $p['last_name'],
            'jugador_doc' => $p['document_no'],
            'doc_type' => $p['document_type'],
            'categoria' => $p['category'],
            'fecha_emision' => date('d/m/Y'),
            'valido_hasta' => date('d/m/Y', strtotime('+1 month')),
            'emitido_por' => $_SESSION['username'] ?? 'Administración',
            'notas' => '',
        ];
        $pdf = new PazySalvoPdf($this->clubInfo, $this->primaryColor);
        $pdf->generate($data);
        $file = $pdf->saveToDisk($this->storageDir, "paz_salvo_{$id}_" . time() . '.pdf');

        $this->pdo->prepare("INSERT INTO paz_y_salvo (player_id,valid_until,issued_by) VALUES(:pid,:vu,:ib)")
            ->execute([':pid' => $id, ':vu' => date('Y-m-d', strtotime('+1 month')), ':ib' => $_SESSION['user_id'] ?? null]);
        (new DocumentoModel($this->pdo))->registrar('paz_y_salvo', $file, $data, $id, null, null, $_SESSION['user_id'] ?? null);
        $this->streamPdf($file, "PazYSalvo_{$p['last_name']}.pdf");
    }

    // ── Docs pendientes: index.php?action=doc_pendientes&player_id=X
    public function documentosPendientes(): void
    {
        $this->checkAuth();
        $id = (int)($_GET['player_id'] ?? 0);
        $p = $this->getPlayer($id);
        if (!$p) {
            http_response_code(404);
            exit('Jugador no encontrado');
        }

        $stmt = $this->pdo->prepare("
            SELECT dt.name AS doc_name, dt.is_required,
                   COALESCE(pd.status,'pending') AS status, pd.rejection_note
            FROM doc_types dt
            LEFT JOIN player_documents pd ON pd.doc_type_id=dt.id AND pd.player_id=:pid
            ORDER BY dt.is_required DESC, dt.name");
        $stmt->execute([':pid' => $id]);
        $docs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $pdf = new DocumentosPendientesPdf($this->clubInfo, $this->primaryColor);
        $pdf->generate($p, $docs);
        $file = $pdf->saveToDisk($this->storageDir, "docs_pendientes_{$id}_" . time() . '.pdf');
        (new DocumentoModel($this->pdo))->registrar('docs_pendientes', $file, ['player' => $p, 'docs' => $docs, 'ts' => date('c')], $id, null, null, $_SESSION['user_id'] ?? null);
        $this->streamPdf($file, "DocsPendientes_{$p['last_name']}.pdf");
    }

    // ── Autorización: index.php?action=doc_autorizacion&player_id=X
    public function autorizacion(): void
    {
        $this->checkAuth();
        $id = (int)($_GET['player_id'] ?? 0);
        $p = $this->getPlayer($id);
        if (!$p) {
            http_response_code(404);
            exit('Jugador no encontrado');
        }

        $data = [
            'jugador_nombre' => $p['first_name'] . ' ' . $p['last_name'],
            'jugador_doc' => ($p['document_type'] ?? '') . ': ' . ($p['document_no'] ?? ''),
            'jugador_dob' => $p['birth_date'] ?? '—',
            'acudiente_nombre' => $_POST['acudiente_nombre'] ?? '___________________________',
            'acudiente_doc' => $_POST['acudiente_doc'] ?? '___________________________',
            'acudiente_parentesco' => $_POST['acudiente_parentesco'] ?? '___________________________',
            'acudiente_phone' => $_POST['acudiente_phone'] ?? '___________________________',
            'fecha_autorizacion' => date('d/m/Y'),
        ];
        $pdf = new AutorizacionPdf($this->clubInfo, $this->primaryColor);
        $pdf->generate($data);
        $file = $pdf->saveToDisk($this->storageDir, "autorizacion_{$id}_" . time() . '.pdf');
        (new DocumentoModel($this->pdo))->registrar('autorizacion', $file, $data, $id, null, null, $_SESSION['user_id'] ?? null);
        $this->streamPdf($file, "Autorizacion_{$p['last_name']}.pdf");
    }
}