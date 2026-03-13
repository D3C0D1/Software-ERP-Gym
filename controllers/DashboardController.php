<?php
require_once 'models/ConfigModel.php';

class DashboardController
{
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        $configModel = new ConfigModel();
        $configs = $configModel->getAllConfigs();

        require_once 'views/dashboard/index.php';
    }
}