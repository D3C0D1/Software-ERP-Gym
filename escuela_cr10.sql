-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 13-03-2026 a las 01:00:29
-- Versión del servidor: 8.0.45
-- Versión de PHP: 8.2.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `escuela_cr10`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `caja_movimientos`
--

CREATE TABLE `caja_movimientos` (
  `id` int NOT NULL,
  `tipo` enum('ingreso','egreso') COLLATE utf8mb4_general_ci NOT NULL,
  `concepto` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `detalle` text COLLATE utf8mb4_general_ci,
  `medio_pago` enum('efectivo','nequi','daviplata','bancolombia') COLLATE utf8mb4_general_ci NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `fecha` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `caja_movimientos`
--

INSERT INTO `caja_movimientos` (`id`, `tipo`, `concepto`, `detalle`, `medio_pago`, `valor`, `fecha`) VALUES
(1, 'ingreso', 'Pago Mensualidades', 'Mensualidades Sep', 'efectivo', 800000.00, '2025-09-05'),
(2, 'egreso', 'Pago Nomina', 'Profe Julian', 'bancolombia', 1200000.00, '2025-09-30'),
(3, 'ingreso', 'Pago Mensualidades', 'Mensualidades Oct', 'nequi', 950000.00, '2025-10-05'),
(4, 'ingreso', 'Venta TiendaPOS', 'Gatorades y Agua', 'efectivo', 150000.00, '2025-10-15'),
(5, 'egreso', 'Arriendo Cancha', 'Paga Cancha Sintetica', 'efectivo', 600000.00, '2025-10-20'),
(6, 'ingreso', 'Pago Mensualidades', 'Mensualidades Nov', 'efectivo', 1100000.00, '2025-11-05'),
(7, 'ingreso', 'Pago Gym - Plan Mensual', 'Varios', 'bancolombia', 450000.00, '2025-11-12'),
(8, 'egreso', 'Compra Implementos', 'Balones', 'efectivo', 300000.00, '2025-11-15'),
(9, 'ingreso', 'Inscripciones Torneo', 'Torneos', 'nequi', 1500000.00, '2025-12-05'),
(10, 'ingreso', 'Venta Uniformes', 'Uniformes completos', 'efectivo', 800000.00, '2025-12-10'),
(11, 'egreso', 'Pago Nomina Doble', 'Prima', 'bancolombia', 2400000.00, '2025-12-30'),
(12, 'ingreso', 'Mensualidades + Inscripcion', 'Ingresos Enero', 'efectivo', 1200000.00, '2026-01-05'),
(13, 'ingreso', 'Venta TiendaPOS', 'Aseo Tienda', 'nequi', 250000.00, '2026-01-15'),
(14, 'ingreso', 'Pago Gym - Plan Mensual', 'Varios', 'efectivo', 500000.00, '2026-01-20'),
(15, 'egreso', 'Mantenimiento Gym', 'Arreglo maquinas', 'efectivo', 350000.00, '2026-01-25'),
(16, 'ingreso', 'Pago Mensualidades', 'Abonos manuales Feb', 'bancolombia', 600000.00, '2026-02-05'),
(17, 'ingreso', 'Pago Gym - Plan Mensual', 'Renovaciones semanales y diarios', 'efectivo', 420000.00, '2026-02-10'),
(18, 'ingreso', 'Venta TiendaPOS', 'Gatorades y Camisetas', 'nequi', 150000.00, '2026-02-15'),
(19, 'ingreso', 'Abono Cartera', 'Abono deudas padre familia', 'efectivo', 90000.00, '2026-02-18'),
(20, 'egreso', 'Pago Internet', 'Recibos Servicios', 'efectivo', 250000.00, '2026-02-20'),
(21, 'ingreso', 'Venta TiendaPOS', 'Agua CR10', 'efectivo', 20000.00, '2026-02-22'),
(22, 'ingreso', 'Abono Cartera', 'Abono Deuda por: Padre de Juancho Perez - Uniformes Competicion', 'efectivo', 40000.00, '2026-02-23');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuentas_por_cobrar`
--

CREATE TABLE `cuentas_por_cobrar` (
  `id` int NOT NULL,
  `cliente_nombre` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `concepto` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `monto_total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `abonos` decimal(10,2) NOT NULL DEFAULT '0.00',
  `saldo_pendiente` decimal(10,2) NOT NULL DEFAULT '0.00',
  `fecha_origen` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cuentas_por_cobrar`
--

INSERT INTO `cuentas_por_cobrar` (`id`, `cliente_nombre`, `concepto`, `monto_total`, `abonos`, `saldo_pendiente`, `fecha_origen`) VALUES
(1, 'Padre de Juancho Perez', 'Uniformes Competicion', 90000.00, 80000.00, 10000.00, '2026-01-10'),
(2, 'Madre de Pedrito', 'Mensualidades Ene-Feb', 100000.00, 0.00, 100000.00, '2026-02-05'),
(3, 'Cesar Augusto (Gym)', 'Suplementos Fiao', 110000.00, 50000.00, 60000.00, '2026-02-15'),
(4, 'Luisa Martinez', 'Balon Oficial', 80000.00, 80000.00, 0.00, '2026-01-20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `id` int NOT NULL,
  `codigo` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `dni` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `direccion` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `telefono` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cargo` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fecha_nac` date DEFAULT NULL,
  `edad` int DEFAULT NULL,
  `eps` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`id`, `codigo`, `nombre`, `dni`, `direccion`, `telefono`, `cargo`, `fecha_nac`, `edad`, `eps`) VALUES
(1, 'EMP-001', 'Profesor Julian', '9001', 'Calle Falsa 123', '3000000001', 'Entrenador', NULL, NULL, 'Sura'),
(2, 'EMP-002', 'Secretaria Ana', '9002', 'Cra 12 #34', '3000000002', 'Administración', NULL, NULL, 'Sanitas'),
(3, 'EMP-003', 'Profe Martha', '9003', 'Circular 4', '3000000003', 'Entrenador', NULL, NULL, 'Salud Total');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gym_asistencia`
--

CREATE TABLE `gym_asistencia` (
  `id` int NOT NULL,
  `miembro_id` int NOT NULL,
  `fecha` date NOT NULL,
  `hora_entrada` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gym_miembros`
--

CREATE TABLE `gym_miembros` (
  `id` int NOT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `celular` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `jornada` enum('mañana','noche','rotativo') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'rotativo',
  `fecha_registro` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `gym_miembros`
--

INSERT INTO `gym_miembros` (`id`, `nombre`, `celular`, `jornada`, `fecha_registro`) VALUES
(1, 'Cesar Augusto', '3112223344', 'mañana', '2025-10-10'),
(2, 'Diana Patricia', '3123334455', 'noche', '2025-11-05'),
(3, 'Roberto Carlos', '3134445566', 'rotativo', '2025-12-15'),
(4, 'Andres Felipe', '3145556677', 'noche', '2026-01-20'),
(5, 'Camila Andrea', '3156667788', 'mañana', '2026-02-01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gym_planes`
--

CREATE TABLE `gym_planes` (
  `id` int NOT NULL,
  `miembro_id` int NOT NULL,
  `tipo_plan` enum('diario','semanal','mensual','personalizado') COLLATE utf8mb4_general_ci NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `valor_plan` decimal(10,2) NOT NULL DEFAULT '0.00',
  `estado` enum('activo','vencido') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `gym_planes`
--

INSERT INTO `gym_planes` (`id`, `miembro_id`, `tipo_plan`, `fecha_inicio`, `fecha_fin`, `valor_plan`, `estado`) VALUES
(1, 1, 'mensual', '2026-02-01', '2026-03-01', 60000.00, 'activo'),
(2, 2, 'mensual', '2026-01-15', '2026-02-15', 60000.00, 'vencido'),
(3, 3, 'semanal', '2026-02-18', '2026-02-25', 20000.00, 'vencido'),
(4, 4, 'mensual', '2026-01-20', '2026-02-20', 60000.00, 'vencido'),
(5, 5, 'diario', '2026-02-22', '2026-02-23', 8000.00, 'vencido');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario`
--

CREATE TABLE `inventario` (
  `id` int NOT NULL,
  `nombre_articulo` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `stock_inicial` int NOT NULL DEFAULT '0',
  `stock_actual` int NOT NULL DEFAULT '0',
  `precio_costo` decimal(10,2) NOT NULL DEFAULT '0.00',
  `precio_venta` decimal(10,2) NOT NULL DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inventario`
--

INSERT INTO `inventario` (`id`, `nombre_articulo`, `stock_inicial`, `stock_actual`, `precio_costo`, `precio_venta`) VALUES
(1, 'Balon Golty #5', 20, 18, 50000.00, 80000.00),
(2, 'Petos Naranjas', 30, 30, 8000.00, 0.00),
(3, 'Conos Entrenamiento', 50, 48, 2000.00, 0.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario_movimientos`
--

CREATE TABLE `inventario_movimientos` (
  `id` int NOT NULL,
  `articulo_id` int NOT NULL,
  `tipo` enum('entrada','salida') COLLATE utf8mb4_general_ci NOT NULL,
  `cantidad` int NOT NULL,
  `fecha` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jugadores`
--

CREATE TABLE `jugadores` (
  `id` int NOT NULL,
  `cod_jugador` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ref_jugador` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nombre_completo` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `posicion` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `categoria` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `dni` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ciudad_exp` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `edad` int DEFAULT NULL,
  `estatura` decimal(5,2) DEFAULT NULL,
  `peso` decimal(5,2) DEFAULT NULL,
  `direccion` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `eps` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `rh` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nombre_acudiente` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dni_acudiente` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `celular` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reg_civil` tinyint(1) DEFAULT '0',
  `consentimiento` tinyint(1) DEFAULT '0',
  `foto_ruta` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `jugadores`
--

INSERT INTO `jugadores` (`id`, `cod_jugador`, `ref_jugador`, `nombre_completo`, `posicion`, `categoria`, `fecha_nacimiento`, `dni`, `ciudad_exp`, `edad`, `estatura`, `peso`, `direccion`, `eps`, `rh`, `nombre_acudiente`, `dni_acudiente`, `celular`, `reg_civil`, `consentimiento`, `foto_ruta`) VALUES
(1, 'JUG-001', NULL, 'Juancho Perez', 'Delantero', 'Sub 15', '2010-05-15', '1001', NULL, NULL, NULL, NULL, 'Calle 123', 'Sura', 'O+', NULL, NULL, '3001234567', 0, 0, NULL),
(2, 'JUG-002', NULL, 'Maria Lopez', 'Defensa', 'Sub 13', '2012-08-20', '1002', NULL, NULL, NULL, NULL, 'Cra 45', 'Coomeva', 'A+', NULL, NULL, '3109876543', 0, 0, NULL),
(3, 'JUG-003', NULL, 'Pedrito Gomez', 'Medio', 'Sub 10', '2015-02-10', '1003', NULL, NULL, NULL, NULL, 'Av Siempre', 'Sanitas', 'O-', NULL, NULL, '3156789012', 0, 0, NULL),
(4, 'JUG-004', NULL, 'Luisa Martinez', 'Arquero', 'Sub 17', '2008-11-05', '1004', NULL, NULL, NULL, NULL, 'Calle 50', 'Sura', 'B+', NULL, NULL, '3201112233', 0, 0, NULL),
(5, 'JUG-005', NULL, 'Carlos Sanchez', 'Delantero', 'Sub 15', '2011-04-25', '1005', NULL, NULL, NULL, NULL, 'Diagonal 20', 'Salud Total', 'O+', NULL, NULL, '3005556677', 0, 0, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos_mensualidades`
--

CREATE TABLE `pagos_mensualidades` (
  `id` int NOT NULL,
  `jugador_id` int NOT NULL,
  `anio` int NOT NULL,
  `mes` int NOT NULL,
  `valor_mensualidad` decimal(10,2) NOT NULL DEFAULT '0.00',
  `valor_inscripcion` decimal(10,2) NOT NULL DEFAULT '0.00',
  `abono` decimal(10,2) NOT NULL DEFAULT '0.00',
  `fecha_pago` date DEFAULT NULL,
  `estado` enum('pago','pendiente') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pendiente'
) ;

--
-- Volcado de datos para la tabla `pagos_mensualidades`
--

INSERT INTO `pagos_mensualidades` (`id`, `jugador_id`, `anio`, `mes`, `valor_mensualidad`, `valor_inscripcion`, `abono`, `fecha_pago`, `estado`) VALUES
(1, 1, 2026, 1, 50000.00, 20000.00, 70000.00, '2026-01-05', 'pago'),
(2, 2, 2026, 1, 50000.00, 20000.00, 70000.00, '2026-01-08', 'pago'),
(3, 3, 2026, 1, 50000.00, 0.00, 0.00, NULL, 'pendiente'),
(4, 4, 2026, 2, 50000.00, 0.00, 50000.00, '2026-02-10', 'pago'),
(5, 1, 2026, 2, 50000.00, 0.00, 0.00, NULL, 'pendiente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tienda_inventario`
--

CREATE TABLE `tienda_inventario` (
  `id` int NOT NULL,
  `producto` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `categoria` enum('nevera','ropa','suplementos') COLLATE utf8mb4_general_ci NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `precio_costo` decimal(10,2) NOT NULL DEFAULT '0.00',
  `precio_venta` decimal(10,2) NOT NULL DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tienda_inventario`
--

INSERT INTO `tienda_inventario` (`id`, `producto`, `categoria`, `stock`, `precio_costo`, `precio_venta`) VALUES
(1, 'Gatorade Azul 500ml', 'nevera', 2, 2500.00, 4000.00),
(2, 'Agua Cristal 600ml', 'nevera', 15, 1000.00, 2000.00),
(3, 'Camiseta Entreno CR10', 'ropa', 3, 25000.00, 45000.00),
(4, 'Proteina Whey Lb', 'suplementos', 1, 80000.00, 110000.00),
(5, 'Barra Energetica', 'nevera', 20, 1500.00, 3000.00),
(6, 'Gorras CR10', 'ropa', 10, 15000.00, 25000.00),
(7, 'gatorade azul', 'nevera', 5, 3000.00, 3800.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `rol` varchar(20) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `username`, `password_hash`, `rol`) VALUES
(1, 'admin', '$2y$10$I6Z.X3/K2w0w4E1W.TzB/eJ6.U1E6R/l.406ZzZgU1wU1X3z1z6/m', 'admin'),
(2, 'carlos', '$2y$10$91b12OLmQTfNCOcZyZs4Vursz3Rf66SkvmsND9oUmLuTsMjr4u1qa', 'admin'),
(3, 'dios', '$2y$10$EXGO05W0V2oh97ejRccUxetC9OyBFGpNm4bXIiekpdDC/ZypcbXui', 'admin'),
(4, 'daniqueso', '$2y$10$b52pY1wQx2BEEnyV5UYLJ.wGhM0loGBr7IvoK2MH2ZslnjjZx1qFO', 'admin');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `caja_movimientos`
--
ALTER TABLE `caja_movimientos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cuentas_por_cobrar`
--
ALTER TABLE `cuentas_por_cobrar`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD UNIQUE KEY `dni` (`dni`);

--
-- Indices de la tabla `gym_asistencia`
--
ALTER TABLE `gym_asistencia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `miembro_id` (`miembro_id`);

--
-- Indices de la tabla `gym_miembros`
--
ALTER TABLE `gym_miembros`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `gym_planes`
--
ALTER TABLE `gym_planes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `miembro_id` (`miembro_id`);

--
-- Indices de la tabla `inventario`
--
ALTER TABLE `inventario`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `inventario_movimientos`
--
ALTER TABLE `inventario_movimientos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `articulo_id` (`articulo_id`);

--
-- Indices de la tabla `jugadores`
--
ALTER TABLE `jugadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cod_jugador` (`cod_jugador`),
  ADD UNIQUE KEY `dni` (`dni`);

--
-- Indices de la tabla `pagos_mensualidades`
--
ALTER TABLE `pagos_mensualidades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jugador_id` (`jugador_id`);

--
-- Indices de la tabla `tienda_inventario`
--
ALTER TABLE `tienda_inventario`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `caja_movimientos`
--
ALTER TABLE `caja_movimientos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `cuentas_por_cobrar`
--
ALTER TABLE `cuentas_por_cobrar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `gym_asistencia`
--
ALTER TABLE `gym_asistencia`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `gym_miembros`
--
ALTER TABLE `gym_miembros`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `gym_planes`
--
ALTER TABLE `gym_planes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `inventario`
--
ALTER TABLE `inventario`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `inventario_movimientos`
--
ALTER TABLE `inventario_movimientos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `jugadores`
--
ALTER TABLE `jugadores`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `pagos_mensualidades`
--
ALTER TABLE `pagos_mensualidades`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tienda_inventario`
--
ALTER TABLE `tienda_inventario`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `gym_asistencia`
--
ALTER TABLE `gym_asistencia`
  ADD CONSTRAINT `gym_asistencia_ibfk_1` FOREIGN KEY (`miembro_id`) REFERENCES `gym_miembros` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `gym_planes`
--
ALTER TABLE `gym_planes`
  ADD CONSTRAINT `gym_planes_ibfk_1` FOREIGN KEY (`miembro_id`) REFERENCES `gym_miembros` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `inventario_movimientos`
--
ALTER TABLE `inventario_movimientos`
  ADD CONSTRAINT `inventario_movimientos_ibfk_1` FOREIGN KEY (`articulo_id`) REFERENCES `inventario` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pagos_mensualidades`
--
ALTER TABLE `pagos_mensualidades`
  ADD CONSTRAINT `pagos_mensualidades_ibfk_1` FOREIGN KEY (`jugador_id`) REFERENCES `jugadores` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
