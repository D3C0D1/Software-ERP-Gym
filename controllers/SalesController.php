<?php

class SalesController
{
    public function orders()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        require_once 'views/sales/orders.php';
    }

    public function cashRegister()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        require_once 'views/sales/cash_register.php';
    }

    public function pos()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        require_once 'views/sales/pos.php';
    }
}