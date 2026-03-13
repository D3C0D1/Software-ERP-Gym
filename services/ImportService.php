<?php
/**
 * ImportService — Importador CSV para Academia Gym CR10
 * Soporta:  jugadores · mensualidad · inventario
 */
class ImportService
{
    private PDO $pdo;
    private string $storageDir = 'storage/imports';

    // Meses en español → número
    private array $monthMap = [
        'enero' => '01', 'febrero' => '02', 'marzo' => '03', 'abril' => '04',
        'mayo' => '05', 'junio' => '06', 'julio' => '07', 'agosto' => '08',
        'septiembre' => '09', 'octubre' => '10', 'noviembre' => '11', 'diciembre' => '12',
        'ene' => '01', 'feb' => '02', 'mar' => '03', 'abr' => '04', 'may' => '05', 'jun' => '06',
        'jul' => '07', 'ago' => '08', 'sep' => '09', 'oct' => '10', 'nov' => '11', 'dic' => '12',
    ];

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        if (!is_dir($this->storageDir))
            mkdir($this->storageDir, 0755, true);
    }

    // ─── SUBIDA Y PREVISUALIZACIÓN ────────────────────────────────────────────
    /**
     * Guarda el archivo subido y devuelve las 10 primeras filas + headers
     */
    public function uploadAndPreview(array $file): array
    {
        $allowed = ['text/csv', 'text/plain', 'application/vnd.ms-excel', 'application/octet-stream'];
        if (!in_array($file['type'], $allowed) && !str_ends_with($file['name'], '.csv')) {
            return ['error' => 'Solo se permiten archivos CSV.'];
        }

        $filename = time() . '_' . basename($file['name']);
        $dest = $this->storageDir . '/' . $filename;
        move_uploaded_file($file['tmp_name'], $dest);

        $rows = $this->parseCsv($dest);
        $headers = array_shift($rows) ?? [];
        $preview = array_slice($rows, 0, 10);

        return [
            'filename' => $filename,
            'headers' => $headers,
            'preview' => $preview,
            'total' => count($rows) + 1,
        ];
    }

    // ─── PARSEO CSV ───────────────────────────────────────────────────────────
    private function parseCsv(string $path, string $delimiter = ','): array
    {
        $rows = [];
        if (($fh = fopen($path, 'r')) === false)
            return $rows;

        // Detectar delimitador automáticamente
        $firstLine = fgets($fh);
        rewind($fh);
        $commas = substr_count($firstLine, ',');
        $semicolons = substr_count($firstLine, ';');
        $delimiter = $semicolons > $commas ? ';' : ',';

        while (($row = fgetcsv($fh, 2000, $delimiter)) !== false) {
            $rows[] = array_map('trim', $row);
        }
        fclose($fh);
        return $rows;
    }

    // ─── IMPORTAR JUGADORES ───────────────────────────────────────────────────
    /**
     * Columnas esperadas en el CSV (insensible a mayúsculas/acentos):
     * cod_carnet | nombres | apellidos | identificacion | categoria |
     * acudiente  | eps     | rh        | direccion      | telefono  |
     * estatura   | peso    | email     | fecha_ingreso  | tarifa_mensual
     */
    public function importPlayers(string $filename, int $clubId, int $userId): array
    {
        $path = $this->storageDir . '/' . $filename;
        $rows = $this->parseCsv($path);
        $headers = array_shift($rows);
        $map = $this->normalizeHeaders($headers);

        $report = ['insertados' => 0, 'actualizados' => 0, 'errores' => []];
        $lineNo = 2;

        $this->pdo->beginTransaction();
        try {
            foreach ($rows as $row) {
                $r = $this->mapRow($map, $row);

                // Validaciones básicas
                $doc = trim($r['identificacion'] ?? '');
                if (empty($doc)) {
                    $report['errores'][] = "Línea $lineNo: identificacion vacía — omitida.";
                    $lineNo++;
                    continue;
                }

                // ¿Ya existe?
                $stmt = $this->pdo->prepare(
                    "SELECT id FROM players WHERE document_no=:doc AND club_id=:cid LIMIT 1");
                $stmt->execute([':doc' => $doc, ':cid' => $clubId]);
                $existing = $stmt->fetchColumn();

                $data = [
                    'first_name' => $r['nombres'] ?? '',
                    'last_name' => $r['apellidos'] ?? '',
                    'document_no' => $doc,
                    'document_type' => 'CC',
                    'category' => $r['categoria'] ?? '',
                    'phone' => $r['telefono'] ?? '',
                    'email' => $r['email'] ?? '',
                    'address' => $r['direccion'] ?? '',
                    'enrollment_date' => $this->parseDate($r['fecha_ingreso'] ?? '') ?: date('Y-m-d'),
                    'monthly_fee' => (float)($r['tarifa_mensual'] ?? 0),
                    'notes' => trim(
                    'Acudiente: ' . ($r['acudiente'] ?? '') .
                    ' | EPS: ' . ($r['eps'] ?? '') .
                    ' | RH: ' . ($r['rh'] ?? '') .
                    ' | Estatura: ' . ($r['estatura'] ?? '') .
                    ' | Peso: ' . ($r['peso'] ?? '')
                ),
                ];

                if ($existing) {
                    // UPDATE
                    $sets = implode(',', array_map(fn($k) => "$k=:$k", array_keys($data)));
                    $stmt = $this->pdo->prepare("UPDATE players SET $sets,updated_at=NOW() WHERE id=:id");
                    $data['id'] = $existing;
                    $stmt->execute($data);
                    $report['actualizados']++;
                }
                else {
                    // INSERT
                    $cols = implode(',', array_keys($data));
                    $vals = ':' . implode(',:', array_keys($data));
                    $stmt = $this->pdo->prepare("INSERT INTO players (club_id,created_by,$cols) VALUES(:club_id,:created_by,$vals)");
                    $data['club_id'] = $clubId;
                    $data['created_by'] = $userId;
                    $stmt->execute($data);
                    $report['insertados']++;
                }
                $lineNo++;
            }
            $this->pdo->commit();
        }
        catch (Exception $e) {
            $this->pdo->rollBack();
            $report['errores'][] = "ERROR CRÍTICO en línea $lineNo: " . $e->getMessage() . ' — Se hizo rollback del lote completo.';
        }
        return $report;
    }

    // ─── IMPORTAR CONTROL MENSUALIDAD ─────────────────────────────────────────
    /**
     * Formato esperado: 
     * identificacion | nombre | mes_1 | mes_2 | ... | mes_N
     * Donde el header de cada mes es: "Ene 25", "Feb 25", "2026-01", etc.
     * Y el valor de cada celda: "X", "x", "1" = pagado / vacío = pendiente
     */
    public function importMensualidad(string $filename, int $clubId, int $userId, string $yearHint = ''): array
    {
        $path = $this->storageDir . '/' . $filename;
        $rows = $this->parseCsv($path);
        $headers = array_shift($rows);
        $map = $this->normalizeHeaders($headers);

        // Detectar columnas de mes
        $monthCols = [];
        foreach ($headers as $idx => $h) {
            $period = $this->detectPeriod($h, $yearHint);
            if ($period)
                $monthCols[$idx] = $period;
        }

        $report = ['cargos_creados' => 0, 'pagos_registrados' => 0, 'errores' => []];
        $lineNo = 2;

        $this->pdo->beginTransaction();
        try {
            foreach ($rows as $row) {
                $r = $this->mapRow($map, $row);
                $doc = trim($r['identificacion'] ?? $r['documento'] ?? '');
                if (empty($doc)) {
                    $lineNo++;
                    continue;
                }

                // Buscar jugador
                $stmt = $this->pdo->prepare(
                    "SELECT id, monthly_fee FROM players WHERE document_no=:doc AND club_id=:cid LIMIT 1");
                $stmt->execute([':doc' => $doc, ':cid' => $clubId]);
                $player = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$player) {
                    $report['errores'][] = "Línea $lineNo: jugador '$doc' no encontrado en BD.";
                    $lineNo++;
                    continue;
                }

                $pid = $player['id'];
                $fee = (float)$player['monthly_fee'];

                foreach ($monthCols as $colIdx => $period) {
                    $val = strtolower(trim($row[$colIdx] ?? ''));
                    $isPaid = in_array($val, ['x', '1', 'si', 'sí', 'pagado', '✓', 'ok', 'yes']);
                    if (!$isPaid && empty($val))
                        continue; // sin dato = sin crear cargo

                    // UPSERT charge
                    $stmtC = $this->pdo->prepare("
                        SELECT id, status FROM charges
                        WHERE player_id=:pid AND period=:per AND charge_type='monthly' LIMIT 1");
                    $stmtC->execute([':pid' => $pid, ':per' => $period]);
                    $charge = $stmtC->fetch(PDO::FETCH_ASSOC);

                    if (!$charge) {
                        $this->pdo->prepare("
                            INSERT INTO charges (player_id,charge_type,period,description,amount,status,registered_by)
                            VALUES (:pid,'monthly',:per,:desc,:amt,:st,:uid)")
                            ->execute([
                            ':pid' => $pid, ':per' => $period,
                            ':desc' => 'Mensualidad ' . strtoupper($period),
                            ':amt' => $fee ?: 50000,
                            ':st' => $isPaid ? 'paid' : 'pending',
                            ':uid' => $userId,
                        ]);
                        $chargeId = (int)$this->pdo->lastInsertId();
                        $report['cargos_creados']++;
                    }
                    else {
                        $chargeId = $charge['id'];
                    }

                    // Si es pagado y aún no tiene pago → insertar payment
                    if ($isPaid) {
                        $cnt = $this->pdo->prepare("SELECT COUNT(*) FROM payments WHERE charge_id=:cid");
                        $cnt->execute([':cid' => $chargeId]);
                        if ($cnt->fetchColumn() == 0) {
                            $this->pdo->prepare("
                                INSERT INTO payments (charge_id,amount,payment_method,payment_date,notes,created_by)
                                VALUES (:cid,:amt,'cash',:dt,'Importado desde CSV',:uid)")
                                ->execute([
                                ':cid' => $chargeId,
                                ':amt' => $fee ?: 50000,
                                ':dt' => date('Y-m-d'),
                                ':uid' => $userId,
                            ]);
                            $report['pagos_registrados']++;
                        }
                    }
                }
                $lineNo++;
            }
            $this->pdo->commit();
        }
        catch (Exception $e) {
            $this->pdo->rollBack();
            $report['errores'][] = "ERROR CRÍTICO línea $lineNo: " . $e->getMessage() . ' — Rollback aplicado.';
        }
        return $report;
    }

    // ─── IMPORTAR INVENTARIO ──────────────────────────────────────────────────
    /**
     * Columnas: sku | nombre | categoria | unidad | costo | precio | stock | stock_min
     */
    public function importInventario(string $filename, int $userId): array
    {
        $path = $this->storageDir . '/' . $filename;
        $rows = $this->parseCsv($path);
        $headers = array_shift($rows);
        $map = $this->normalizeHeaders($headers);

        $report = ['insertados' => 0, 'actualizados' => 0, 'errores' => []];
        $lineNo = 2;

        $this->pdo->beginTransaction();
        try {
            foreach ($rows as $row) {
                $r = $this->mapRow($map, $row);
                $nombre = trim($r['nombre'] ?? $r['product'] ?? $r['producto'] ?? '');
                if (empty($nombre)) {
                    $lineNo++;
                    continue;
                }

                $sku = trim($r['sku'] ?? '');

                // Categoría
                $catName = trim($r['categoria'] ?? 'General');
                $stmtCat = $this->pdo->prepare("SELECT id FROM product_categories WHERE name=:n LIMIT 1");
                $stmtCat->execute([':n' => $catName]);
                $catId = $stmtCat->fetchColumn();
                if (!$catId) {
                    $this->pdo->prepare("INSERT INTO product_categories(name) VALUES(:n)")->execute([':n' => $catName]);
                    $catId = $this->pdo->lastInsertId();
                }

                $data = [
                    'name' => $nombre,
                    'sku' => $sku ?: null,
                    'category_id' => $catId,
                    'unit' => $r['unidad'] ?? 'unidad',
                    'cost_price' => (float)str_replace(['$', '.', ',', ' '], ['', '', '.', ''], $r['costo'] ?? '0'),
                    'sale_price' => (float)str_replace(['$', '.', ',', ' '], ['', '', '.', ''], $r['precio'] ?? '0'),
                    'min_stock' => (float)($r['stock_min'] ?? $r['minimo'] ?? 0),
                ];

                // ¿Ya existe?
                $exists = false;
                if ($sku) {
                    $s = $this->pdo->prepare("SELECT id FROM products WHERE sku=:s LIMIT 1");
                    $s->execute([':s' => $sku]);
                    $existId = $s->fetchColumn();
                    if ($existId) {
                        $exists = true;
                        $data['id'] = $existId;
                    }
                }

                if ($exists) {
                    unset($data['id']);
                    $sets = implode(',', array_map(fn($k) => "$k=:$k", array_keys($data)));
                    $data['id'] = $existId;
                    $this->pdo->prepare("UPDATE products SET $sets,updated_at=NOW() WHERE id=:id")->execute($data);
                    $report['actualizados']++;
                }
                else {
                    $cols = implode(',', array_keys($data));
                    $vals = ':' . implode(',:', array_keys($data));
                    $this->pdo->prepare("INSERT INTO products($cols) VALUES($vals)")->execute($data);
                    $newId = (int)$this->pdo->lastInsertId();
                    $report['insertados']++;
                }

                // Stock inicial como stock_entry
                $stockQty = (float)($r['stock'] ?? $r['existencias'] ?? 0);
                if ($stockQty > 0) {
                    $pid = $exists ? $existId : $newId;
                    $this->pdo->prepare("
                        INSERT INTO stock_entries(product_id,qty,unit_cost,entry_type,notes,registered_by,entry_date)
                        VALUES(:pid,:qty,:cost,'initial','Importación CSV',:uid,CURDATE())")
                        ->execute([':pid' => $pid, ':qty' => $stockQty, ':cost' => $data['cost_price'], ':uid' => $userId]);
                }
                $lineNo++;
            }
            $this->pdo->commit();
        }
        catch (Exception $e) {
            $this->pdo->rollBack();
            $report['errores'][] = "ERROR CRÍTICO línea $lineNo: " . $e->getMessage() . ' — Rollback aplicado.';
        }
        return $report;
    }

    // ─── HELPERS ─────────────────────────────────────────────────────────────
    /** Normaliza headers: quita tildes, pasa a minúsculas, reemplaza espacios */
    private function normalizeHeaders(array $headers): array
    {
        $map = [];
        foreach ($headers as $i => $h) {
            $k = strtolower(trim($h));
            $k = str_replace(['á', 'é', 'í', 'ó', 'ú', 'ñ'], ['a', 'e', 'i', 'o', 'u', 'n'], $k);
            $k = preg_replace('/\s+/', '_', $k);
            $map[$k] = $i;
        }
        return $map;
    }

    /** Devuelve fila como array asociativo según el mapa de headers */
    private function mapRow(array $map, array $row): array
    {
        $out = [];
        foreach ($map as $key => $idx) {
            $out[$key] = $row[$idx] ?? '';
        }
        return $out;
    }

    /** Detecta período YYYY-MM desde header como "Ene 25", "Enero 2025", "2025-01" */
    private function detectPeriod(string $header, string $yearHint = ''): ?string
    {
        $h = strtolower(trim($header));
        $h = str_replace(['á', 'é', 'í', 'ó', 'ú', 'ñ'], ['a', 'e', 'i', 'o', 'u', 'n'], $h);

        // Formato YYYY-MM
        if (preg_match('/^(20\d{2})-(0[1-9]|1[0-2])$/', $h, $m))
            return $m[1] . '-' . $m[2];

        // "Ene 25" o "Enero 2025"
        if (preg_match('/([a-z]{3,})[\s\-_](\d{2,4})/', $h, $m)) {
            $mes = $this->monthMap[$m[1]] ?? null;
            if (!$mes)
                return null;
            $anio = strlen($m[2]) == 2 ? '20' . $m[2] : $m[2];
            return $anio . '-' . $mes;
        }
        return null;
    }

    /** Intenta parsear fecha en varios formatos */
    private function parseDate(string $v): ?string
    {
        if (empty($v))
            return null;
        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'm/d/Y'] as $fmt) {
            $dt = DateTime::createFromFormat($fmt, $v);
            if ($dt)
                return $dt->format('Y-m-d');
        }
        return null;
    }
}