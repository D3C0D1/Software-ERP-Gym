-- ══════════════════════════════════════════════════════
-- MÓDULO: Caja Diaria — Academia Gym CR10
-- Ejecutar en MySQL/MariaDB (AMPPS)
-- ══════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS cajas (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT              NOT NULL COMMENT 'Quien abre la caja',
    closed_by       INT              NULL     COMMENT 'Quien cierra',
    fecha           DATE             NOT NULL,
    saldo_inicial   DECIMAL(12,2)    NOT NULL DEFAULT 0.00,
    total_ingresos  DECIMAL(12,2)    NOT NULL DEFAULT 0.00,
    total_egresos   DECIMAL(12,2)    NOT NULL DEFAULT 0.00,
    saldo_final     DECIMAL(12,2)    NULL     COMMENT 'Físico contado al cerrar',
    diferencia      DECIMAL(12,2)    NULL     COMMENT 'saldo_final - (saldo_inicial + ingresos - egresos)',
    status          ENUM('open','closed') NOT NULL DEFAULT 'open',
    notas_apertura  TEXT             NULL,
    observacion     TEXT             NULL     COMMENT 'Novedad al cerrar',
    opened_at       TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    closed_at       TIMESTAMP        NULL,

    FOREIGN KEY (user_id)   REFERENCES users(id) ON DELETE RESTRICT,
    FOREIGN KEY (closed_by) REFERENCES users(id) ON DELETE SET NULL,

    -- Solo 1 caja abierta por día (evita doble apertura)
    UNIQUE KEY uq_caja_fecha_open (fecha, status),
    INDEX idx_caja_fecha  (fecha),
    INDEX idx_caja_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Registro de apertura y cierre de caja diaria';

-- ══════════════════════════════════════════════════════
-- TAMBIÉN necesario si no existe: tabla documentos_emitidos
-- (para el sistema de PDFs de jugadores)
-- ══════════════════════════════════════════════════════
CREATE TABLE IF NOT EXISTS documentos_emitidos (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    tipo        VARCHAR(50)  NOT NULL COMMENT 'carnet|recibo|paz_y_salvo|docs_pendientes|autorizacion',
    player_id   INT          NULL,
    charge_id   INT          NULL,
    payment_id  INT          NULL,
    file_path   VARCHAR(500) NOT NULL,
    snapshot    LONGTEXT     NULL COMMENT 'JSON con los datos usados al emitir (inmutable)',
    emitido_por INT          NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_de_player (player_id),
    INDEX idx_de_tipo   (tipo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Historial de PDFs emitidos con snapshot inmutable';
