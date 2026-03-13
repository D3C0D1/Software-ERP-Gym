<?php
class DocumentoModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** Registra el PDF con snapshot JSON inmutable */
    public function registrar(
        string $tipo,
        string $filePath,
        array $snapshot,
        ?int $playerId = null,
        ?int $chargeId = null,
        ?int $paymentId = null,
        ?int $userId = null
        ): int
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO documentos_emitidos
                (tipo, player_id, charge_id, payment_id, file_path, snapshot, emitido_por)
            VALUES
                (:tipo, :player_id, :charge_id, :payment_id, :file_path, :snapshot, :emitido_por)
        ");
        $stmt->execute([
            ':tipo' => $tipo,
            ':player_id' => $playerId,
            ':charge_id' => $chargeId,
            ':payment_id' => $paymentId,
            ':file_path' => $filePath,
            ':snapshot' => json_encode($snapshot, JSON_UNESCAPED_UNICODE),
            ':emitido_por' => $userId,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    /** Documentos emitidos por jugador */
    public function porJugador(int $playerId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM documentos_emitidos WHERE player_id = :pid ORDER BY created_at DESC"
        );
        $stmt->execute([':pid' => $playerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}