<?php
require_once 'models/UserModel.php';
require_once 'models/ConfigModel.php';

class AuthController
{

    public function login()
    {
        if (isset($_SESSION['user_id'])) {
            header("Location: index.php?action=dashboard");
            exit;
        }

        $configModel = new ConfigModel();
        $configs = $configModel->getAllConfigs();

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $userModel = new UserModel();
            $user = $userModel->login($username, $password);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['username'] = $user['username'];
                header("Location: index.php?action=dashboard");
                exit;
            }
            else {
                $error = "Credenciales incorrectas";
            }
        }

        require_once 'views/auth/login.php';
    }

    public function logout()
    {
        session_destroy();
        header("Location: index.php?action=login");
    }
}