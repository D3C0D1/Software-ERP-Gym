<?php
require_once 'config/database.php';

class ConfigModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAllConfigs()
    {
        $query = "SELECT * FROM configs";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $configs = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $configs[$row['setting_key']] = $row['setting_value'];
        }
        return $configs;
    }

    public function updateConfig($key, $value)
    {
        $query = "UPDATE configs SET setting_value = :value WHERE setting_key = :key";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':value', $value);
        $stmt->bindParam(':key', $key);
        return $stmt->execute();
    }
}