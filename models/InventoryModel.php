<?php
require_once 'config/database.php';

class InventoryModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll()
    {
        $query = "SELECT * FROM inventario ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function search($term)
    {
        $query = "SELECT * FROM inventario WHERE nombre LIKE :term OR codigo_barras LIKE :term OR categoria LIKE :term ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $term = "%$term%";
        $stmt->bindParam(':term', $term);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $query = "SELECT * FROM inventario WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $query = "INSERT INTO inventario (codigo_barras, nombre, descripcion, cantidad, precio_compra, precio_venta, categoria) 
                  VALUES (:codigo_barras, :nombre, :descripcion, :cantidad, :precio_compra, :precio_venta, :categoria)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':codigo_barras' => $data['codigo_barras'],
            ':nombre' => $data['nombre'],
            ':descripcion' => $data['descripcion'],
            ':cantidad' => $data['cantidad'],
            ':precio_compra' => $data['precio_compra'],
            ':precio_venta' => $data['precio_venta'],
            ':categoria' => $data['categoria']
        ]);
    }

    public function update($id, $data)
    {
        $query = "UPDATE inventario SET 
                    codigo_barras = :codigo_barras, 
                    nombre = :nombre, 
                    descripcion = :descripcion, 
                    cantidad = :cantidad, 
                    precio_compra = :precio_compra, 
                    precio_venta = :precio_venta, 
                    categoria = :categoria 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':codigo_barras' => $data['codigo_barras'],
            ':nombre' => $data['nombre'],
            ':descripcion' => $data['descripcion'],
            ':cantidad' => $data['cantidad'],
            ':precio_compra' => $data['precio_compra'],
            ':precio_venta' => $data['precio_venta'],
            ':categoria' => $data['categoria'],
            ':id' => $id
        ]);
    }

    public function delete($id)
    {
        $query = "DELETE FROM inventario WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([':id' => $id]);
    }

    public function getInventoryCost()
    {
        $query = "SELECT SUM(cantidad * precio_compra) as total_cost FROM inventario";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total_cost'] ? $row['total_cost'] : 0.00;
    }
}
?>