<?php
require_once 'models/UserModel.php';

class UserController
{
    public function index()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?action=dashboard");
            exit;
        }

        $userModel = new UserModel();
        $users = $userModel->getAllUsers();

        require_once 'views/users/index.php';
    }
}