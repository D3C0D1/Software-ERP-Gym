<?php
session_start();

require_once 'config/database.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/DashboardController.php';
require_once 'controllers/ConfigController.php';
require_once 'controllers/UserController.php';
require_once 'controllers/InventoryController.php';
require_once 'controllers/SalesController.php';
require_once 'controllers/DocumentoController.php';
require_once 'controllers/ImportController.php';
require_once 'controllers/CajaController.php';
// Los siguientes tienen requireLogin() en el constructor,
// por eso se cargan con require_once aquí pero se instancian DENTRO de cada case
require_once 'models/EmployeeModel.php';
require_once 'controllers/EmployeeController.php';
require_once 'models/PlayerModel.php';
require_once 'controllers/PlayerController.php';

$action = $_GET['action'] ?? 'login';

// Controladores que NO redirigen en el constructor (seguros de instanciar siempre)
$authController = new AuthController();
$dashboardController = new DashboardController();
$configController = new ConfigController();
$userController = new UserController();
$inventoryController = new InventoryController();
$salesController = new SalesController();

switch ($action) {
    case 'login':
        $authController->login();
        break;
    case 'logout':
        $authController->logout();
        break;
    case 'dashboard':
        $dashboardController->index();
        break;
    case 'config':
        $configController->index();
        break;
    case 'saveConfig':
        $configController->save();
        break;
    case 'saveOnurix':
        $configController->saveOnurix();
        break;
    case 'integrations':
        $configController->integrations();
        break;
    case 'users':
        $userController->index();
        break;
    case 'inventory':
        $inventoryController->index();
        break;
    case 'inventory_store':
        $inventoryController->store();
        break;
    case 'inventory_update':
        $inventoryController->update();
        break;
    case 'inventory_delete':
        $inventoryController->delete();
        break;
    case 'cajas':
        $configController->cajas();
        break;
    // ── Empleados ─────────────────────────────────────────
    case 'employees':
        (new EmployeeController())->index();
        break;
    case 'employee_store':
        (new EmployeeController())->store();
        break;
    case 'employee_show':
        (new EmployeeController())->show();
        break;
    case 'employee_update':
        (new EmployeeController())->update();
        break;
    case 'employee_delete':
        (new EmployeeController())->delete();
        break;
    case 'employee_toggle':
        (new EmployeeController())->toggle();
        break;
    // ── Jugadores ─────────────────────────────────────────
    case 'player_data':
        (new PlayerController())->index();
        break;
    case 'player_store':
        (new PlayerController())->store();
        break;
    case 'player_show':
        (new PlayerController())->show();
        break;
    case 'player_update':
        (new PlayerController())->update();
        break;
    case 'player_delete':
        (new PlayerController())->delete();
        break;
    // ── Registros contables ───────────────────────────────
    case 'sales_orders':
        $salesController->orders();
        break;
    case 'sales_cash_register':
        $salesController->cashRegister();
        break;
    case 'pos':
        $salesController->pos();
        break;
    case 'inventory_combos':
        $inventoryController->combos();
        break;
    case 'inventory_categories':
        $inventoryController->categories();
        break;
    case 'inventory_providers':
        $inventoryController->providers();
        break;
    case 'inventory_maintenance':
        $inventoryController->maintenance();
        break;
    // ── Caja Diaria ───────────────────────────────────────
    case 'caja':
        (new CajaController($pdo))->index();
        break;
    case 'caja_abrir':
        (new CajaController($pdo))->abrir();
        break;
    case 'caja_cerrar':
        (new CajaController($pdo))->cerrar();
        break;
    case 'caja_resumen':
        (new CajaController($pdo))->resumen();
        break;
    case 'caja_pdf':
        (new CajaController($pdo))->pdf();
        break;
    // ── PDFs ──────────────────────────────────────────────
    case 'doc_carnet':
        (new DocumentoController($pdo))->carnet();
        break;
    case 'doc_recibo':
        (new DocumentoController($pdo))->recibo();
        break;
    case 'doc_paz':
        (new DocumentoController($pdo))->pazYSalvo();
        break;
    case 'doc_pendientes':
        (new DocumentoController($pdo))->documentosPendientes();
        break;
    case 'doc_autorizacion':
        (new DocumentoController($pdo))->autorizacion();
        break;
    // ── Importación ───────────────────────────────────────
    case 'import':
        (new ImportController($pdo))->index();
        break;
    case 'import_upload':
        (new ImportController($pdo))->upload();
        break;
    case 'import_run':
        (new ImportController($pdo))->run();
        break;
    default:
        $authController->login();
        break;
}