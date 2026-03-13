<?php
require_once 'models/ConfigModel.php';

// Composer autoloader for Guzzle (Onurix API)
if (file_exists('vendor/autoload.php')) {
    require_once 'vendor/autoload.php';
}

class ConfigController
{
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        $configModel = new ConfigModel();
        $configs = $configModel->getAllConfigs();

        require_once 'views/config/index.php';
    }

    public function save()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        $configModel = new ConfigModel();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $uploadDir = 'public/uploads/images/';

            // Handle title or any standard POST variables:
            $textKeys = ['company_title'];
            foreach ($textKeys as $k) {
                if (isset($_POST[$k])) {
                    $configModel->updateConfig($k, $_POST[$k]);
                }
            }

            // Handle file uploads for images
            $images = ['login_top_image', 'login_bg_image', 'dashboard_bg_image'];
            foreach ($images as $img_key) {
                if (isset($_FILES[$img_key]) && $_FILES[$img_key]['error'] == 0) {
                    $filename = basename($_FILES[$img_key]['name']);
                    $targetPath = $uploadDir . time() . '_' . $filename;
                    if (move_uploaded_file($_FILES[$img_key]['tmp_name'], $targetPath)) {
                        $configModel->updateConfig($img_key, $targetPath);
                    }
                }
            }

            header("Location: index.php?action=config&msg=guardado");
        }
    }

    public function integrations()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        $configModel = new ConfigModel();
        $configs = $configModel->getAllConfigs();

        require_once 'views/config/integrations.php';
    }

    public function cajas()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        $configModel = new ConfigModel();
        $configs = $configModel->getAllConfigs();

        require_once 'views/config/cajas.php';
    }

    public function saveOnurix()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        $configModel = new ConfigModel();
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_onurix'])) {
            $keys = ['onurix_client', 'onurix_key', 'onurix_phone', 'onurix_sms', 'onurix_groups'];
            foreach ($keys as $key) {
                if (isset($_POST[$key])) {
                    $configModel->updateConfig($key, $_POST[$key]);
                }
            }

            // Test Onurix if user wants
            if (isset($_POST['test_onurix'])) {
                $this->testOnurix($_POST['onurix_client'], $_POST['onurix_key'], $_POST['onurix_phone'], $_POST['onurix_sms'], $_POST['onurix_groups']);
            }

            header("Location: index.php?action=config&msg=onurix_guardado");
        }
    }

    private function testOnurix($client, $key, $phone, $sms, $groups)
    {
        if (class_exists('\GuzzleHttp\Client')) {
            $headers = array(
                'Content-Type' => 'application/x-www-form-urlencoded',
                'Accept' => 'application/json',
            );
            $clientGuzzle = new \GuzzleHttp\Client();
            $request_body = array(
                "client" => $client,
                "key" => $key,
                "phone" => $phone,
                "sms" => $sms,
                "groups" => $groups
            );
            try {
                $response = $clientGuzzle->request('POST', 'https://www.onurix.com/api/v1/sms/send', array(
                    'headers' => $headers,
                    'form_params' => $request_body,
                ));
            }
            catch (\GuzzleHttp\Exception\BadResponseException $e) {
            // Ignore error in this simple handler
            }
        }
    }
}