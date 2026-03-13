<?php
require_once 'models/InventoryModel.php';
require_once 'models/ConfigModel.php';

class InventoryController
{
    private $inventoryModel;

    public function __construct()
    {
        $this->inventoryModel = new InventoryModel();
    }

    private function checkAuth()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }

    public function index()
    {
        $this->checkAuth();
        $configModel = new ConfigModel();
        $configs = $configModel->getAllConfigs();

        $search = $_GET['search'] ?? '';

        if (!empty($search)) {
            $inventory = $this->inventoryModel->search($search);
        }
        else {
            $inventory = $this->inventoryModel->getAll();
        }

        $totalCost = $this->inventoryModel->getInventoryCost();

        require_once 'views/inventory/index.php';
    }

    public function store()
    {
        $this->checkAuth();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'codigo_barras' => $_POST['codigo_barras'] ?? '',
                'nombre' => $_POST['nombre'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'cantidad' => $_POST['cantidad'] ?? 0,
                'precio_compra' => $_POST['precio_compra'] ?? 0.00,
                'precio_venta' => $_POST['precio_venta'] ?? 0.00,
                'categoria' => $_POST['categoria'] ?? ''
            ];

            $this->inventoryModel->create($data);
            header("Location: index.php?action=inventory&msg=created");
            exit;
        }
    }

    public function update()
    {
        $this->checkAuth();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $data = [
                'codigo_barras' => $_POST['codigo_barras'] ?? '',
                'nombre' => $_POST['nombre'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'cantidad' => $_POST['cantidad'] ?? 0,
                'precio_compra' => $_POST['precio_compra'] ?? 0.00,
                'precio_venta' => $_POST['precio_venta'] ?? 0.00,
                'categoria' => $_POST['categoria'] ?? ''
            ];

            $this->inventoryModel->update($id, $data);
            header("Location: index.php?action=inventory&msg=updated");
            exit;
        }
    }

    public function delete()
    {
        $this->checkAuth();
        if (isset($_GET['id'])) {
            $this->inventoryModel->delete($_GET['id']);
            header("Location: index.php?action=inventory&msg=deleted");
            exit;
        }
    }

    public function export()
    {
        $this->checkAuth();
        $inventory = $this->inventoryModel->getAll();

        header("Content-Type: application/xls");
        header("Content-Disposition: attachment; filename=inventario_" . date('Y-m-d_H-i') . ".xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        $output = '<table border="1">';
        $output .= '<tr>
                        <th>ID</th>
                        <th>Código Barras</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Categoría</th>
                        <th>Cantidad</th>
                        <th>Precio Compra</th>
                        <th>Precio Venta</th>
                    </tr>';

        foreach ($inventory as $item) {
            $output .= '<tr>';
            $output .= '<td>' . $item['id'] . '</td>';
            $output .= '<td>' . htmlspecialchars($item['codigo_barras']) . '</td>';
            $output .= '<td>' . htmlspecialchars($item['nombre']) . '</td>';
            $output .= '<td>' . htmlspecialchars($item['descripcion']) . '</td>';
            $output .= '<td>' . htmlspecialchars($item['categoria']) . '</td>';
            $output .= '<td>' . $item['cantidad'] . '</td>';
            $output .= '<td>' . $item['precio_compra'] . '</td>';
            $output .= '<td>' . $item['precio_venta'] . '</td>';
            $output .= '</tr>';
        }

        $output .= '</table>';
        echo mb_convert_encoding($output, 'UTF-16LE', 'UTF-8');
        exit;
    }

    public function combos()
    {
        $this->checkAuth();
        require_once 'views/inventory/combos.php';
    }

    public function categories()
    {
        $this->checkAuth();
        require_once 'views/inventory/categories.php';
    }

    public function providers()
    {
        $this->checkAuth();
        // require_once 'views/inventory/providers.php';
        echo "Proveedores en construccion...";
    }

    public function maintenance()
    {
        $this->checkAuth();
        require_once 'views/inventory/maintenance.php';
    }
}