<?php
require_once 'config/database.php';

class PlayerModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
        $this->initTable();
    }

    private function initTable()
    {
        $sql = "CREATE TABLE IF NOT EXISTS jugadores (
            id               INT AUTO_INCREMENT PRIMARY KEY,
            codigo           VARCHAR(30),
            nombre_completo  VARCHAR(200) NOT NULL,
            posicion         VARCHAR(60),
            categoria        VARCHAR(40),
            fecha_nacimiento DATE,
            edad             TINYINT UNSIGNED,
            municipio        VARCHAR(100),
            tipo_documento   VARCHAR(20),
            numero_documento VARCHAR(40),
            fed_deportiva    VARCHAR(120),
            club             VARCHAR(120),
            responsabilidad  VARCHAR(120),
            estudio_nivel    VARCHAR(80),
            estudio_grado    VARCHAR(50),
            postura          VARCHAR(30),
            talla            SMALLINT UNSIGNED,
            eps              VARCHAR(100),
            nombre_acudiente    VARCHAR(200),
            tipo_doc_acudiente  VARCHAR(20),
            num_doc_acudiente   VARCHAR(40),
            circulares       TINYINT(1) DEFAULT 0,
            permiso          TINYINT(1) DEFAULT 0,
            pago             TINYINT(1) DEFAULT 0,
            activo           TINYINT(1) DEFAULT 1,
            created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $this->conn->exec($sql);
    }

    public function getAll($busqueda = '')
    {
        if ($busqueda !== '') {
            $like = '%' . $busqueda . '%';
            $stmt = $this->conn->prepare(
                "SELECT * FROM jugadores
                 WHERE nombre_completo LIKE :b OR codigo LIKE :b2 OR categoria LIKE :b3
                 ORDER BY nombre_completo ASC"
            );
            $stmt->bindValue(':b', $like);
            $stmt->bindValue(':b2', $like);
            $stmt->bindValue(':b3', $like);
        }
        else {
            $stmt = $this->conn->prepare(
                "SELECT * FROM jugadores ORDER BY nombre_completo ASC"
            );
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM jugadores WHERE id = :id LIMIT 1");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO jugadores
                (codigo, nombre_completo, posicion, categoria, fecha_nacimiento, edad,
                 municipio, tipo_documento, numero_documento, fed_deportiva, club,
                 responsabilidad, estudio_nivel, estudio_grado, postura, talla,
                 eps, nombre_acudiente, tipo_doc_acudiente, num_doc_acudiente,
                 circulares, permiso, pago)
             VALUES
                (:codigo, :nombre, :posicion, :categoria, :fechanac, :edad,
                 :municipio, :tipo_doc, :num_doc, :fed, :club,
                 :resp, :est_nivel, :est_grado, :postura, :talla,
                 :eps, :acudiente, :tipo_acud, :num_acud,
                 :circulares, :permiso, :pago)"
        );
        return $stmt->execute($this->buildParams($data));
    }

    public function update($id, $data)
    {
        $stmt = $this->conn->prepare(
            "UPDATE jugadores SET
                codigo=:codigo, nombre_completo=:nombre, posicion=:posicion, categoria=:categoria,
                fecha_nacimiento=:fechanac, edad=:edad, municipio=:municipio,
                tipo_documento=:tipo_doc, numero_documento=:num_doc,
                fed_deportiva=:fed, club=:club, responsabilidad=:resp,
                estudio_nivel=:est_nivel, estudio_grado=:est_grado,
                postura=:postura, talla=:talla, eps=:eps,
                nombre_acudiente=:acudiente, tipo_doc_acudiente=:tipo_acud,
                num_doc_acudiente=:num_acud,
                circulares=:circulares, permiso=:permiso, pago=:pago
             WHERE id=:id"
        );
        $params = $this->buildParams($data);
        $params[':id'] = $id;
        return $stmt->execute($params);
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM jugadores WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    private function buildParams($data)
    {
        return [
            ':codigo' => $data['codigo'] ?: null,
            ':nombre' => $data['nombre_completo'],
            ':posicion' => $data['posicion'] ?: null,
            ':categoria' => $data['categoria'] ?: null,
            ':fechanac' => $data['fecha_nacimiento'] ?: null,
            ':edad' => $data['edad'] ?: null,
            ':municipio' => $data['municipio'] ?: null,
            ':tipo_doc' => $data['tipo_documento'] ?: null,
            ':num_doc' => $data['numero_documento'] ?: null,
            ':fed' => $data['fed_deportiva'] ?: null,
            ':club' => $data['club'] ?: null,
            ':resp' => $data['responsabilidad'] ?: null,
            ':est_nivel' => $data['estudio_nivel'] ?: null,
            ':est_grado' => $data['estudio_grado'] ?: null,
            ':postura' => $data['postura'] ?: null,
            ':talla' => $data['talla'] ?: null,
            ':eps' => $data['eps'] ?: null,
            ':acudiente' => $data['nombre_acudiente'] ?: null,
            ':tipo_acud' => $data['tipo_doc_acudiente'] ?: null,
            ':num_acud' => $data['num_doc_acudiente'] ?: null,
            ':circulares' => isset($data['circulares']) ? 1 : 0,
            ':permiso' => isset($data['permiso']) ? 1 : 0,
            ':pago' => isset($data['pago']) ? 1 : 0,
        ];
    }
}