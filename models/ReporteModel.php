<?php
/**
 * ReporteModel — Consultas BI optimizadas para Academia Gym CR10
 * Cada método devuelve ['data'=>[], 'totales'=>[], 'sql_hint'=>'']
 */
class ReporteModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // ═══════════════════════════════════════════════════════════
    // 1. CARTERA — Deuda por jugador
    // ═══════════════════════════════════════════════════════════
    /**
     * Índices sugeridos:
     *   CREATE INDEX idx_charges_status_player ON charges(status, player_id);
     *   CREATE INDEX idx_charges_period        ON charges(period);
     */
    public function cartera(array $f = [], int $page = 1, int $perPage = 25): array
    {
        $where = ["ch.status IN ('pending','partial')"];
        $params = [];

        if (!empty($f['categoria'])) {
            $where[] = 'p.category = :cat';
            $params[':cat'] = $f['categoria'];
        }
        if (!empty($f['desde'])) {
            $where[] = 'ch.period >= :desde';
            $params[':desde'] = $f['desde'];
        }
        if (!empty($f['hasta'])) {
            $where[] = 'ch.period <= :hasta';
            $params[':hasta'] = $f['hasta'];
        }
        $whereSQL = 'WHERE ' . implode(' AND ', $where);
        $offset = ($page - 1) * $perPage;

        // Total registros
        $countSQL = "SELECT COUNT(DISTINCT p.id)
                     FROM charges ch
                     JOIN players p ON p.id = ch.player_id
                     $whereSQL";
        $total = (int)$this->pdo->prepare($countSQL)->execute($params) ? $this->pdo->prepare($countSQL)->execute($params) : 0;
        $stmtC = $this->pdo->prepare($countSQL);
        $stmtC->execute($params);
        $totalRows = (int)$stmtC->fetchColumn();

        // Query principal
        $sql = "
            SELECT
                p.id                          AS player_id,
                CONCAT(p.first_name,' ',p.last_name) AS jugador,
                p.document_no,
                p.category,
                COUNT(ch.id)                  AS meses_pendientes,
                SUM(ch.amount)                AS deuda_total,
                SUM(COALESCE(pay_sum.abonado,0)) AS abonado,
                SUM(ch.amount) - SUM(COALESCE(pay_sum.abonado,0)) AS saldo_pendiente,
                MIN(ch.period)                AS periodo_mas_antiguo,
                MAX(ch.period)                AS periodo_mas_reciente
            FROM charges ch
            JOIN players p ON p.id = ch.player_id
            LEFT JOIN (
                SELECT charge_id, SUM(amount) AS abonado
                FROM payments GROUP BY charge_id
            ) pay_sum ON pay_sum.charge_id = ch.id
            $whereSQL
            GROUP BY p.id, p.first_name, p.last_name, p.document_no, p.category
            ORDER BY saldo_pendiente DESC
            LIMIT $perPage OFFSET $offset
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Totales globales (sin paginación)
        $totSQL = "
            SELECT
                COUNT(DISTINCT p.id)       AS total_deudores,
                SUM(ch.amount)             AS total_deuda,
                SUM(COALESCE(ps.abonado,0)) AS total_abonado
            FROM charges ch
            JOIN players p ON p.id = ch.player_id
            LEFT JOIN (SELECT charge_id, SUM(amount) AS abonado FROM payments GROUP BY charge_id) ps
                ON ps.charge_id = ch.id
            $whereSQL
        ";
        $stmtT = $this->pdo->prepare($totSQL);
        $stmtT->execute($params);
        $totales = $stmtT->fetch(PDO::FETCH_ASSOC);

        // Top 5 morosos (siempre)
        $topSQL = "
            SELECT CONCAT(p.first_name,' ',p.last_name) AS jugador, p.category,
                   SUM(ch.amount)-SUM(COALESCE(ps.abonado,0)) AS deuda
            FROM charges ch
            JOIN players p ON p.id=ch.player_id
            LEFT JOIN (SELECT charge_id,SUM(amount) AS abonado FROM payments GROUP BY charge_id) ps ON ps.charge_id=ch.id
            WHERE ch.status IN ('pending','partial')
            GROUP BY p.id ORDER BY deuda DESC LIMIT 5
        ";
        $top5 = $this->pdo->query($topSQL)->fetchAll(PDO::FETCH_ASSOC);

        // Por categoría
        $catSQL = "
            SELECT p.category,
                   COUNT(DISTINCT p.id) AS deudores,
                   SUM(ch.amount)-SUM(COALESCE(ps.abonado,0)) AS deuda_total
            FROM charges ch
            JOIN players p ON p.id=ch.player_id
            LEFT JOIN (SELECT charge_id,SUM(amount) AS abonado FROM payments GROUP BY charge_id) ps ON ps.charge_id=ch.id
            WHERE ch.status IN ('pending','partial')
            GROUP BY p.category ORDER BY deuda_total DESC
        ";
        $porCategoria = $this->pdo->query($catSQL)->fetchAll(PDO::FETCH_ASSOC);

        return [
            'data' => $data,
            'totales' => $totales,
            'top5' => $top5,
            'por_categoria' => $porCategoria,
            'total_rows' => $totalRows,
            'pages' => ceil($totalRows / $perPage),
        ];
    }

    // ═══════════════════════════════════════════════════════════
    // 2. INGRESOS — Mensualidad / Inscripción / Ventas
    // ═══════════════════════════════════════════════════════════
    public function ingresos(array $f = [], int $page = 1, int $perPage = 30): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($f['desde'])) {
            $where[] = 'py.payment_date >= :desde';
            $params[':desde'] = $f['desde'];
        }
        if (!empty($f['hasta'])) {
            $where[] = 'py.payment_date <= :hasta';
            $params[':hasta'] = $f['hasta'];
        }
        if (!empty($f['medio_pago'])) {
            $where[] = 'py.payment_method = :medio';
            $params[':medio'] = $f['medio_pago'];
        }
        if (!empty($f['tipo'])) {
            $where[] = 'ch.charge_type = :tipo';
            $params[':tipo'] = $f['tipo'];
        }
        $whereSQL = 'WHERE ' . implode(' AND ', $where);
        $offset = ($page - 1) * $perPage;

        $stmtC = $this->pdo->prepare(
            "SELECT COUNT(*) FROM payments py JOIN charges ch ON ch.id=py.charge_id $whereSQL");
        $stmtC->execute($params);
        $totalRows = (int)$stmtC->fetchColumn();

        $sql = "
            SELECT
                py.id, py.payment_date, py.amount, py.payment_method,
                ch.charge_type, ch.period, ch.description AS concepto,
                CONCAT(p.first_name,' ',p.last_name) AS jugador,
                p.category,
                r.consecutive AS recibo_no
            FROM payments py
            JOIN charges ch ON ch.id = py.charge_id
            JOIN players p  ON p.id  = ch.player_id
            LEFT JOIN receipts r ON r.payment_id = py.id
            $whereSQL
            ORDER BY py.payment_date DESC, py.id DESC
            LIMIT $perPage OFFSET $offset
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Totales
        $totSQL = "
            SELECT
                SUM(py.amount)                         AS total_general,
                SUM(IF(ch.charge_type='monthly',py.amount,0))      AS total_mensualidad,
                SUM(IF(ch.charge_type='enrollment',py.amount,0))   AS total_inscripcion,
                COUNT(DISTINCT py.id)                              AS num_pagos,
                COUNT(DISTINCT ch.player_id)                       AS num_jugadores
            FROM payments py JOIN charges ch ON ch.id=py.charge_id
            $whereSQL
        ";
        $stmtT = $this->pdo->prepare($totSQL);
        $stmtT->execute($params);
        $totales = $stmtT->fetch(PDO::FETCH_ASSOC);

        // Por medio de pago
        $medioSQL = "
            SELECT py.payment_method, SUM(py.amount) AS total, COUNT(*) AS cnt
            FROM payments py JOIN charges ch ON ch.id=py.charge_id
            $whereSQL
            GROUP BY py.payment_method
        ";
        $stmtM = $this->pdo->prepare($medioSQL);
        $stmtM->execute($params);
        $porMedio = $stmtM->fetchAll(PDO::FETCH_ASSOC);

        // Por mes (para gráfico)
        $mensualSQL = "
            SELECT DATE_FORMAT(py.payment_date,'%Y-%m') AS mes,
                   SUM(py.amount) AS total
            FROM payments py JOIN charges ch ON ch.id=py.charge_id
            $whereSQL GROUP BY mes ORDER BY mes ASC LIMIT 12
        ";
        $stmtMs = $this->pdo->prepare($mensualSQL);
        $stmtMs->execute($params);
        $porMes = $stmtMs->fetchAll(PDO::FETCH_ASSOC);

        return [
            'data' => $data,
            'totales' => $totales,
            'por_medio' => $porMedio,
            'por_mes' => $porMes,
            'total_rows' => $totalRows,
            'pages' => ceil($totalRows / $perPage),
        ];
    }

    // ═══════════════════════════════════════════════════════════
    // 3. INVENTARIO — Kardex + Utilidad + Stock bajo
    // ═══════════════════════════════════════════════════════════
    public function inventario(array $f = [], int $page = 1, int $perPage = 30): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($f['desde'])) {
            $where[] = "(se.entry_date >= :desde OR ss.sale_date >= :desde2)";
            $params[':desde'] = $f['desde'];
            $params[':desde2'] = $f['desde'];
        }
        if (!empty($f['hasta'])) {
            $where[] = "(se.entry_date <= :hasta OR ss.sale_date <= :hasta2)";
            $params[':hasta'] = $f['hasta'];
            $params[':hasta2'] = $f['hasta'];
        }
        if (!empty($f['producto_id'])) {
            $params[':pid'] = $f['producto_id'];
        }

        // Stock actual por producto
        $stockSQL = "
            SELECT
                pr.id, pr.name AS producto, pr.sku, pr.sale_price, pr.cost_price, pr.min_stock,
                pc.name AS categoria,
                COALESCE(e.total_entradas,0)         AS total_entradas,
                COALESCE(s.total_salidas,0)          AS total_salidas,
                COALESCE(e.total_entradas,0) - COALESCE(s.total_salidas,0) AS stock_actual,
                COALESCE(s.total_salidas,0) * (pr.sale_price - pr.cost_price) AS utilidad_bruta
            FROM products pr
            LEFT JOIN product_categories pc ON pc.id = pr.category_id
            LEFT JOIN (SELECT product_id, SUM(qty)  AS total_entradas FROM stock_entries GROUP BY product_id) e ON e.product_id=pr.id
            LEFT JOIN (SELECT product_id, SUM(qty)  AS total_salidas  FROM stock_sales   GROUP BY product_id) s ON s.product_id=pr.id
            " . (!empty($f['producto_id']) ? "WHERE pr.id = :pid" : "") . "
            ORDER BY stock_actual ASC
            LIMIT $perPage OFFSET " . (($page - 1) * $perPage);
        $stmtS = $this->pdo->prepare($stockSQL);
        $stmtS->execute(!empty($f['producto_id']) ? [':pid' => $f['producto_id']] : []);
        $data = $stmtS->fetchAll(PDO::FETCH_ASSOC);

        // Kardex para producto específico
        $kardex = [];
        if (!empty($f['producto_id'])) {
            $kardexSQL = "
                SELECT 'entrada' AS tipo, entry_date AS fecha, qty, unit_cost AS precio, notes
                FROM stock_entries WHERE product_id=:pid
                UNION ALL
                SELECT 'salida', sale_date, qty, sale_price, notes
                FROM stock_sales WHERE product_id=:pid2
                ORDER BY fecha DESC
            ";
            $stmtK = $this->pdo->prepare($kardexSQL);
            $stmtK->execute([':pid' => $f['producto_id'], ':pid2' => $f['producto_id']]);
            $kardex = $stmtK->fetchAll(PDO::FETCH_ASSOC);
        }

        // Stock bajo
        $bajosSQL = "
            SELECT pr.name, pr.min_stock,
                   COALESCE(e.te,0)-COALESCE(s.ts,0) AS stock_actual
            FROM products pr
            LEFT JOIN (SELECT product_id,SUM(qty) te FROM stock_entries GROUP BY product_id) e ON e.product_id=pr.id
            LEFT JOIN (SELECT product_id,SUM(qty) ts FROM stock_sales   GROUP BY product_id) s ON s.product_id=pr.id
            HAVING stock_actual <= pr.min_stock
            ORDER BY stock_actual ASC
        ";
        $stockBajo = $this->pdo->query($bajosSQL)->fetchAll(PDO::FETCH_ASSOC);

        // Totales
        $totSQL = "
            SELECT
                SUM(COALESCE(e.te,0)-COALESCE(s.ts,0)) AS stock_total,
                SUM(COALESCE(s.ts,0)*(pr.sale_price-pr.cost_price)) AS utilidad_total,
                COUNT(pr.id) AS total_productos
            FROM products pr
            LEFT JOIN (SELECT product_id,SUM(qty) te FROM stock_entries GROUP BY product_id) e ON e.product_id=pr.id
            LEFT JOIN (SELECT product_id,SUM(qty) ts FROM stock_sales   GROUP BY product_id) s ON s.product_id=pr.id
        ";
        $totales = $this->pdo->query($totSQL)->fetch(PDO::FETCH_ASSOC);

        $stmtCount = $this->pdo->prepare("SELECT COUNT(*) FROM products" . (!empty($f['producto_id']) ? " WHERE id=:pid" : ""));
        $stmtCount->execute(!empty($f['producto_id']) ? [':pid' => $f['producto_id']] : []);

        return [
            'data' => $data,
            'kardex' => $kardex,
            'stock_bajo' => $stockBajo,
            'totales' => $totales,
            'total_rows' => (int)$stmtCount->fetchColumn(),
            'pages' => ceil((int)$stmtCount->fetchColumn() / $perPage),
            'productos' => $this->pdo->query("SELECT id,name FROM products ORDER BY name")->fetchAll(PDO::FETCH_ASSOC),
        ];
    }

    // ═══════════════════════════════════════════════════════════
    // 4. JUGADORES — Activos / Inactivos / Nuevos / Docs pendientes
    // ═══════════════════════════════════════════════════════════
    public function jugadores(array $f = [], int $page = 1, int $perPage = 30): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($f['estado'])) {
            $where[] = 'p.status = :estado';
            $params[':estado'] = $f['estado'];
        }
        if (!empty($f['categoria'])) {
            $where[] = 'p.category = :cat';
            $params[':cat'] = $f['categoria'];
        }
        if (!empty($f['desde'])) {
            $where[] = 'p.enrollment_date >= :desde';
            $params[':desde'] = $f['desde'];
        }
        if (!empty($f['hasta'])) {
            $where[] = 'p.enrollment_date <= :hasta';
            $params[':hasta'] = $f['hasta'];
        }
        $whereSQL = 'WHERE ' . implode(' AND ', $where);
        $offset = ($page - 1) * $perPage;

        $stmtC = $this->pdo->prepare("SELECT COUNT(*) FROM players p $whereSQL");
        $stmtC->execute($params);
        $totalRows = (int)$stmtC->fetchColumn();

        $sql = "
            SELECT
                p.id, p.first_name, p.last_name, p.document_no,
                p.category, p.status, p.enrollment_date, p.phone, p.email,
                -- Cuántos documentos pendientes tiene
                (SELECT COUNT(*) FROM doc_types dt
                 LEFT JOIN player_documents pd ON pd.doc_type_id=dt.id AND pd.player_id=p.id
                 WHERE dt.is_required=1 AND (pd.status IS NULL OR pd.status='pending')) AS docs_pendientes,
                -- Cuántos meses debe
                (SELECT COUNT(*) FROM charges ch
                 WHERE ch.player_id=p.id AND ch.status IN('pending','partial')) AS meses_deuda,
                -- Total adeudado
                (SELECT COALESCE(SUM(ch.amount),0)-COALESCE(SUM(pay_s.abonado),0)
                 FROM charges ch
                 LEFT JOIN (SELECT charge_id,SUM(amount) abonado FROM payments GROUP BY charge_id) pay_s ON pay_s.charge_id=ch.id
                 WHERE ch.player_id=p.id AND ch.status IN('pending','partial')) AS deuda_total
            FROM players p
            $whereSQL
            ORDER BY p.last_name, p.first_name
            LIMIT $perPage OFFSET $offset
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Totales generales
        $totSQL = "
            SELECT
                COUNT(*)                          AS total,
                SUM(IF(p.status='active',1,0))    AS activos,
                SUM(IF(p.status='inactive',1,0))  AS inactivos,
                SUM(IF(p.status='retired',1,0))   AS retirados,
                SUM(IF(p.enrollment_date >= DATE_SUB(CURDATE(),INTERVAL 30 DAY),1,0)) AS nuevos_30d
            FROM players p
        ";
        $totales = $this->pdo->query($totSQL)->fetch(PDO::FETCH_ASSOC);

        // Por categoría
        $catSQL = "
            SELECT category, COUNT(*) AS total,
                   SUM(IF(status='active',1,0)) AS activos
            FROM players GROUP BY category ORDER BY total DESC
        ";
        $porCategoria = $this->pdo->query($catSQL)->fetchAll(PDO::FETCH_ASSOC);

        return [
            'data' => $data,
            'totales' => $totales,
            'por_categoria' => $porCategoria,
            'total_rows' => $totalRows,
            'pages' => ceil($totalRows / $perPage),
            'categorias' => array_column($this->pdo->query("SELECT DISTINCT category FROM players ORDER BY category")->fetchAll(), 'category'),
        ];
    }

    // ═══════════════════════════════════════════════════════════
    // HELPERS
    // ═══════════════════════════════════════════════════════════
    public function categorias(): array
    {
        return array_column(
            $this->pdo->query("SELECT DISTINCT category FROM players ORDER BY category")->fetchAll(),
            'category'
        );
    }
}