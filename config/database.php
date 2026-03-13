<?php
class Database
{
    private $host = "127.0.0.1";
    private $db_name = "academia_gym_cr10";
    private $username = "root";
    private $password = "mysql"; // default ampps password
    public $conn;

    public function getConnection()
    {
        $this->conn = null;
        try {
            // First connect without db name to create db if not exists
            $pdo = new PDO("mysql:host=" . $this->host, $this->username, $this->password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS " . $this->db_name);

            // Connect to actual db
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Initialize tables
            $this->initDb();

        }
        catch (PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }

    private function initDb()
    {
        $usersTable = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('admin', 'superusuario', 'empleado', 'jefe_turno') DEFAULT 'empleado'
        )";
        $this->conn->exec($usersTable);

        // Pre-insert default users if empty
        $stmt = $this->conn->query("SELECT * FROM users LIMIT 1");
        if ($stmt->rowCount() == 0) {
            $passAdmin = password_hash('admin123', PASSWORD_DEFAULT);
            $passSuper = password_hash('super123', PASSWORD_DEFAULT);
            $passEmp = password_hash('emp123', PASSWORD_DEFAULT);
            $passJefe = password_hash('jefe123', PASSWORD_DEFAULT);
            $this->conn->exec("INSERT INTO users (username, password, role) VALUES ('admin', '$passAdmin', 'admin')");
            $this->conn->exec("INSERT INTO users (username, password, role) VALUES ('super', '$passSuper', 'superusuario')");
            $this->conn->exec("INSERT INTO users (username, password, role) VALUES ('empleado', '$passEmp', 'empleado')");
            $this->conn->exec("INSERT INTO users (username, password, role) VALUES ('jefe', '$passJefe', 'jefe_turno')");
        }

        $configTable = "CREATE TABLE IF NOT EXISTS configs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(100) NOT NULL UNIQUE,
            setting_value TEXT
        )";
        $this->conn->exec($configTable);

        $inventoryTable = "CREATE TABLE IF NOT EXISTS inventario (
            id INT AUTO_INCREMENT PRIMARY KEY,
            codigo_barras VARCHAR(100),
            nombre VARCHAR(255) NOT NULL,
            descripcion TEXT,
            cantidad INT NOT NULL DEFAULT 0,
            precio_compra DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            precio_venta DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            categoria VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";
        $this->conn->exec($inventoryTable);

        $empleadosTable = "CREATE TABLE IF NOT EXISTS empleados (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(150) NOT NULL,
            cedula VARCHAR(30),
            direccion VARCHAR(255),
            telefono VARCHAR(30),
            cargo VARCHAR(100),
            fecha_nacimiento DATE,
            eps VARCHAR(100),
            arl VARCHAR(100),
            usuario VARCHAR(80) UNIQUE,
            contrasena VARCHAR(255),
            rol_sistema ENUM('superadmin','admin','empleado') DEFAULT 'empleado',
            activo TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $this->conn->exec($empleadosTable);

        $defaultConfigs = [
            'login_bg_image' => 'public/uploads/images/default_bg.jpg',
            'login_top_image' => 'public/uploads/images/default_logo.png',
            'dashboard_bg_image' => 'public/uploads/images/default_dash_bg.jpg',
            'onurix_client' => '',
            'onurix_key' => '',
            'onurix_phone' => '',
            'onurix_sms' => '',
            'onurix_groups' => ''
        ];

        $stmt = $this->conn->prepare("INSERT IGNORE INTO configs (setting_key, setting_value) VALUES (?, ?)");
        foreach ($defaultConfigs as $key => $val) {
            $stmt->execute([$key, $val]);
        }
    }
}