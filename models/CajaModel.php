<?php
class CajaModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // ── Estado actual de caja ──────────────────────────────
    public function cajaAbierta(): ?array
    {
        return $this->pdo->query(
            "SELECT c.*, u.username AS usuario_nombre
             FROM cajas c
             JOIN users u ON u.id = c.user_id
             WHERE c.status = 'open'
             ORDER BY c.id DESC LIMIT 1"
        )->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT c.*, u.username AS usuario_nombre
             FROM cajas c JOIN users u ON u.id=c.user_id
             WHERE c.id=:id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // ── Apertura de caja ──────────────────────────────────
    public function abrir(int $userId, float $saldoInicial, ?string $notas = null): int
    {
        $this->pdo->prepare("
            INSERT INTO cajas (user_id, fecha, saldo_inicial, status, notas_apertura)
            VALUES (:uid, CURDATE(), :si, 'open', :notas)
        ")->execute([':uid' => $userId, ':si' => $saldoInicial, ':notas' => $notas]);
        return (int)$this->pdo->lastInsertId();
    }

    // ── Movimientos de la caja ────────────────────────────
    /** Devuelve todos los ingresos (payments) y egresos (expenses) del día de caja */
    public function movimientos(int $cajaId): array
    {
        $caja = $this->getById($cajaId);
        if (!$caja)
            return [];

        $fecha = $caja['fecha'];

        // Ingresos desde payments
        $ingresos = $this->pdo->prepare("
            SELECT py.id, py.payment_date AS fecha, py.amount, py.payment_method,
                   CONCAT(p.first_name,' ',p.last_name) AS descripcion,
                   c.description AS concepto, 'ingreso' AS tipo
            FROM payments py
            JOIN charges c ON c.id = py.charge_id
            JOIN players p ON p.id = c.player_id
            WHERE py.payment_date = :fecha
            ORDER BY py.id ASC
        ");
        $ingresos->execute([':fecha' => $fecha]);

        // Egresos desde expenses
        $egresos = $this->pdo->prepare("
            SELECT e.id, e.expense_date AS fecha, e.amount, e.payment_method,
                   e.description AS descripcion, ec.name AS concepto, 'egreso' AS tipo
            FROM expenses e
            LEFT JOIN expense_categories ec ON ec.id = e.category_id
            WHERE e.expense_date = :fecha
            ORDER BY e.id ASC
        ");
        $egresos->execute([':fecha' => $fecha]);

        $mov = array_merge(
            $ingresos->fetchAll(PDO::FETCH_ASSOC),
            $egresos->fetchAll(PDO::FETCH_ASSOC)
        );

        usort($mov, fn($a, $b) => $a['id'] <=> $b['id']);
        return $mov;
    }

    /** Totales agrupados por medio de pago */
    public function totalesPorMedio(int $cajaId): array
    {
        $movs = $this->movimientos($cajaId);
        $totales = [];
        foreach ($movs as $m) {
            $medio = $m['payment_method'] ?? 'cash';
            if (!isset($totales[$medio])) {
                $totales[$medio] = ['ingresos' => 0.0, 'egresos' => 0.0];
            }
            if ($m['tipo'] === 'ingreso')
                $totales[$medio]['ingresos'] += (float)$m['amount'];
            else
                $totales[$medio]['egresos'] += (float)$m['amount'];
        }
        return $totales;
    }

    // ── Cierre de caja ────────────────────────────────────
    public function cerrar(
        int $cajaId,
        float $saldoFisico,
        string $observacion,
        int $closedBy
        ): array
    {
        $caja = $this->getById($cajaId);
        $movs = $this->movimientos($cajaId);

        $totalIngresos = array_sum(array_column(array_filter($movs, fn($m) => $m['tipo'] === 'ingreso'), 'amount'));
        $totalEgresos = array_sum(array_column(array_filter($movs, fn($m) => $m['tipo'] === 'egreso'), 'amount'));
        $saldoEsperado = (float)$caja['saldo_inicial'] + $totalIngresos - $totalEgresos;
        $diferencia = $saldoFisico - $saldoEsperado;

        $this->pdo->prepare("
            UPDATE cajas SET
                status          = 'closed',
                saldo_final     = :sf,
                total_ingresos  = :ti,
                total_egresos   = :te,
                diferencia      = :dif,
                observacion     = :obs,
                closed_by       = :cb,
                closed_at       = NOW()
            WHERE id = :id
        ")->execute([
            ':sf' => $saldoFisico,
            ':ti' => $totalIngresos,
            ':te' => $totalEgresos,
            ':dif' => $diferencia,
            ':obs' => $observacion,
            ':cb' => $closedBy,
            ':id' => $cajaId,
        ]);

        return [
            'caja_id' => $cajaId,
            'saldo_inicial' => $caja['saldo_inicial'],
            'total_ingresos' => $totalIngresos,
            'total_egresos' => $totalEgresos,
            'saldo_esperado' => $saldoEsperado,
            'saldo_fisico' => $saldoFisico,
            'diferencia' => $diferencia,
        ];
    }

    // ── Historial ─────────────────────────────────────────
    public function historial(int $limit = 30): array
    {
        return $this->pdo->query("
            SELECT c.*, u.username AS usuario_nombre,
                   cb.username AS cerrado_por
            FROM cajas c
            JOIN users u ON u.id = c.user_id
            LEFT JOIN users cb ON cb.id = c.closed_by
            WHERE c.status = 'closed'
            ORDER BY c.fecha DESC, c.id DESC
            LIMIT $limit
        ")->fetchAll(PDO::FETCH_ASSOC);
    }
}