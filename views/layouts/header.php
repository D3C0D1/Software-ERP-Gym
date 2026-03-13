<?php
require_once 'models/ConfigModel.php';
if (!isset($configs)) {
    $configModel = new ConfigModel();
    $configs = $configModel->getAllConfigs();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACADEMIA GYM | Centro de Control</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Orbitron:wght@400;700&display=swap"
        rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Lucide -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary: #d5023a;
            --primary-dark: #a0012b;
            --accent: #6b001d;
            --dark: #0f172a;
            --glass: rgba(255, 255, 255, 0.9);
            --sidebar-width: 260px;
        }

        body {
            background-color: #f1f5f9;
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            color: #1e293b;
            <?php $bgImage =$configs['dashboard_bg_image'] ?? '';
            if ( !empty($bgImage) && file_exists($bgImage)): ?> background: linear-gradient(rgba(241, 245, 249, 0.9), rgba(241, 245, 249, 0.9)), url('<?php echo $bgImage; ?>');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            <?php endif;
            ?>
        }

        /* Premium Top Bar */
        .top-bar {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 0 40px;
            height: 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .brand-logo {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.2rem;
            letter-spacing: 2px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo i {
            color: white;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.1);
            padding: 6px 15px;
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .avatar {
            width: 35px;
            height: 35px;
            background: white;
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
        }

        /* Glass Navigation */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 0;
            margin-bottom: 20px;
        }

        .navbar-custom .nav-link {
            color: #64748b;
            font-weight: 600;
            font-size: 14px;
            padding: 20px 18px !important;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            position: relative;
        }

        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: var(--primary);
        }

        .navbar-custom .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 18px;
            right: 18px;
            height: 3px;
            background: var(--primary);
            border-radius: 10px 10px 0 0;
        }

        .navbar-custom .nav-link i {
            font-size: 16px;
            opacity: 0.7;
        }

        /* Vnder — mismo estilo que resto de nav pero con acento sutil */
        .nav-vender {
            color: var(--primary) !important;
            font-weight: 700 !important;
        }

        .nav-vender::after {
            background: var(--primary) !important;
        }

        .nav-vender:hover {
            color: var(--primary-dark) !important;
        }

        /* Tooltip de contexto */
        .nav-tooltip {
            position: relative;
        }

        .nav-tooltip::before {
            content: attr(data-tip);
            position: absolute;
            bottom: -32px;
            left: 50%;
            transform: translateX(-50%);
            background: #1e293b;
            color: #fff;
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 6px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s;
            z-index: 9999;
        }

        .nav-tooltip:hover::before {
            opacity: 1;
        }

        /* Generic Container */
        .content-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border-radius: 15px;
            padding: 10px;
        }

        .dropdown-item {
            border-radius: 8px;
            padding: 10px 15px;
            font-weight: 500;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dropdown-item i {
            width: 20px;
            opacity: 0.6;
        }

        .dropdown-item:hover {
            background: rgba(213, 2, 58, 0.05);
            color: var(--primary);
        }
    </style>
</head>

<body>

    <?php if (isset($_SESSION['user_id'])): ?>

    <div class="top-bar">
        <div class="brand-logo">
            <i data-lucide="dumbbell"></i>
            <span>ACADEMIA GYM</span>
        </div>

        <div class="d-flex align-items-center gap-4">
            <div class="d-none d-md-flex gap-2">
                <button class="btn btn-link text-white p-0"><i data-lucide="search" style="width: 20px;"></i></button>
                <button class="btn btn-link text-white p-0"><i data-lucide="bell" style="width: 20px;"></i></button>
            </div>

            <div class="user-profile">
                <div class="avatar">
                    <?php echo strtoupper(substr($_SESSION['username'] ?? 'U', 0, 1)); ?>
                </div>
                <div class="d-none d-sm-block text-start">
                    <div style="font-size: 14px; font-weight: 700; line-height: 1;">
                        <?php echo htmlspecialchars($_SESSION['username'] ?? 'Usuario'); ?>
                    </div>
                    <div style="font-size: 11px; opacity: 0.7; text-transform: uppercase;">
                        <?php echo htmlspecialchars($_SESSION['role'] ?? 'Staff'); ?>
                    </div>
                </div>
                <a href="index.php?action=logout" class="ms-2 text-white opacity-50 hover-opacity-100" title="Salir">
                    <i data-lucide="log-out" style="width: 18px;"></i>
                </a>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container-fluid px-4">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav w-100 align-items-center">
                    <li class="nav-item">
                        <a class="nav-link nav-tooltip <?php echo ($_GET['action'] ?? '') == 'dashboard' ? 'active' : ''; ?>"
                            href="index.php?action=dashboard" data-tip="Vista general del negocio">
                            <i data-lucide="layout-dashboard" style="width:16px;height:16px;"></i> Resumen
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-vender nav-tooltip <?php echo ($_GET['action'] ?? '') == 'pos' ? 'active' : ''; ?>"
                            href="index.php?action=pos" data-tip="Punto de venta — registrar cobros">
                            <i data-lucide="shopping-cart" style="width:16px;height:16px;"></i> Vender
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle nav-tooltip <?php echo (strpos($_GET['action'] ?? '', 'inventory') !== false) ? 'active' : ''; ?>"
                            href="#" data-bs-toggle="dropdown" data-tip="Productos, combos y stock">
                            <i data-lucide="package" style="width:16px;height:16px;"></i> Almacén
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index.php?action=inventory"><i data-lucide="box"></i>
                                    Lista de Productos</a></li>
                            <li><a class="dropdown-item" href="index.php?action=inventory_combos"><i
                                        data-lucide="layers"></i> Gestión de Combos</a></li>
                            <li><a class="dropdown-item" href="index.php?action=inventory_categories"><i
                                        data-lucide="tag"></i> Categorías</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="index.php?action=inventory_maintenance"><i
                                        data-lucide="settings-2"></i> Mantenimiento</a></li>
                        </ul>
                    </li>
                    <!-- Jugadores -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle nav-tooltip <?php echo (($_GET['action'] ?? '') === 'players' || ($_GET['action'] ?? '') === 'player_data') ? 'active' : ''; ?>"
                            href="#" data-bs-toggle="dropdown" data-tip="Gestión de jugadores">
                            <i data-lucide="user-check" style="width:16px;height:16px;"></i> Jugadores
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index.php?action=player_data"><i
                                        data-lucide="clipboard-list" style="width:15px;height:15px;"></i> Datos del
                                    Jugador</a></li>
                            <li><a class="dropdown-item" href="index.php?action=player_ficha"><i data-lucide="file-text"
                                        style="width:15px;height:15px;"></i> Ficha Técnica</a></li>
                        </ul>
                    </li>
                    <!-- Empleados -->
                    <li class="nav-item">
                        <a class="nav-link nav-tooltip <?php echo ($_GET['action'] ?? '') == 'employees' ? 'active' : ''; ?>"
                            href="index.php?action=employees" data-tip="Gestión de empleados">
                            <i data-lucide="briefcase" style="width:16px;height:16px;"></i> Empleados
                        </a>
                    </li>
                    <!-- Registros contables -->
                    <li class="nav-item dropdown px-1">
                        <a class="nav-link dropdown-toggle nav-tooltip <?php echo (strpos($_GET['action'] ?? '', 'sales') !== false || ($_GET['action'] ?? '') === 'caja') ? 'active' : ''; ?>"
                            href="#" data-bs-toggle="dropdown" data-tip="Pedidos, caja y arqueo">
                            <i data-lucide="trending-up" style="width:16px;height:16px;"></i> Registros contables
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index.php?action=sales_orders"><i
                                        data-lucide="list-ordered" style="width:15px;height:15px;"></i> Pedidos
                                    Realizados</a></li>
                            <li><a class="dropdown-item" href="index.php?action=caja"><i data-lucide="landmark"
                                        style="width:15px;height:15px;"></i> Caja Diaria</a></li>
                            <li><a class="dropdown-item text-danger" href="index.php?action=sales_cash_register"><i
                                        data-lucide="wallet" style="width:15px;height:15px;"></i> Arqueo de Caja</a>
                            </li>
                        </ul>
                    </li>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link nav-tooltip <?php echo ($_GET['action'] ?? '') == 'users' ? 'active' : ''; ?>"
                            href="index.php?action=users" data-tip="Gestión de empleados y usuarios">
                            <i data-lucide="users" style="width:16px;height:16px;"></i> Personal
                        </a>
                    </li>
                    <?php
    endif; ?>
                    <li class="nav-item">
                        <a class="nav-link nav-tooltip <?php echo ($_GET['action'] ?? '') == 'config' ? 'active' : ''; ?>"
                            href="index.php?action=config" data-tip="Configuración del sistema">
                            <i data-lucide="settings" style="width:16px;height:16px;"></i> Ajustes
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <?php
endif; ?>

    <div class="container-fluid px-4 pb-5">