<?php
require_once 'config/database.php';

class EmployeeModel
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
        $sql = "CREATE TABLE IF NOT EXISTS empleados (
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
        $this->conn->exec($sql);

        // Sincronizar usuarios existentes de tabla `users` → `empleados`
        $this->syncFromUsers();
    }

    /**
     * Importa los registros de la tabla `users` hacia `empleados`
     * solo si su `username` aún no existe en `empleados` (INSERT IGNORE).
     * Mapeo de roles: superusuario → superadmin | jefe_turno → admin | resto permanece
     */
    private function syncFromUsers()
    {
        try {
            $this->conn->query("SELECT COUNT(*) FROM users LIMIT 1");
        }
        catch (PDOException $e) {
            return; // tabla users no existe todavía
        }

        $users = $this->conn->query(
            "SELECT id, username, password, role FROM users"
        )->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $this->conn->prepare(
            "INSERT IGNORE INTO empleados (nombre, usuario, contrasena, rol_sistema, cargo, activo)
             VALUES (:nombre, :usuario, :contrasena, :rol, :cargo, 1)"
        );

        foreach ($users as $u) {
            // Mapeo de roles de la tabla users → empleados
            $role = $u['role'];
            if ($role === 'superusuario') {
                $rol = 'superadmin';
            }
            elseif ($role === 'admin') {
                $rol = 'admin';
            }
            elseif ($role === 'jefe_turno') {
                $rol = 'admin';
            }
            else {
                $rol = 'empleado';
            }

            $nombre = ucwords(strtolower($u['username']));

            $cargo = ($rol === 'superadmin') ? 'Superadministrador' :
                (($rol === 'admin') ? 'Administrador' : 'Empleado del Sistema');

            $stmt->execute([
                ':nombre' => $nombre,
                ':usuario' => $u['username'],
                ':contrasena' => $u['password'], // ya viene hasheada de bcrypt
                ':rol' => $rol,
                ':cargo' => $cargo,
            ]);
        }
    }

    public function getAll($busqueda = '')
    {
        if ($busqueda !== '') {
            $like = '%' . $busqueda . '%';
            $stmt = $this->conn->prepare(
                "SELECT id, nombre, cedula, direccion, telefono, cargo,
                        fecha_nacimiento, eps, arl, usuario, rol_sistema, activo
                 FROM empleados
                 WHERE nombre LIKE :b OR cedula LIKE :b2 OR cargo LIKE :b3
                 ORDER BY nombre ASC"
            );
            $stmt->bindValue(':b', $like);
            $stmt->bindValue(':b2', $like);
            $stmt->bindValue(':b3', $like);
        }
        else {
            $stmt = $this->conn->prepare(
                "SELECT id, nombre, cedula, direccion, telefono, cargo,
                        fecha_nacimiento, eps, arl, usuario, rol_sistema, activo
                 FROM empleados ORDER BY nombre ASC"
            );
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM empleados WHERE id = :id LIMIT 1");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $hash = !empty($data['contrasena']) ? password_hash($data['contrasena'], PASSWORD_DEFAULT) : null;

        $stmt = $this->conn->prepare(
            "INSERT INTO empleados
                (nombre, cedula, direccion, telefono, cargo, fecha_nacimiento,
                 eps, arl, usuario, contrasena, rol_sistema, activo)
             VALUES
                (:nombre, :cedula, :direccion, :telefono, :cargo, :fechanac,
                 :eps, :arl, :usuario, :contrasena, :rol, 1)"
        );
        return $stmt->execute([
            ':nombre' => $data['nombre'],
            ':cedula' => $data['cedula'] ?? null,
            ':direccion' => $data['direccion'] ?? null,
            ':telefono' => $data['telefono'] ?? null,
            ':cargo' => $data['cargo'] ?? null,
            ':fechanac' => $data['fecha_nacimiento'] ?: null,
            ':eps' => $data['eps'] ?? null,
            ':arl' => $data['arl'] ?? null,
            ':usuario' => $data['usuario'] ?: null,
            ':contrasena' => $hash,
            ':rol' => $data['rol_sistema'] ?? 'empleado',
        ]);
    }

    public function update($id, $data)
    {
        if (!empty($data['contrasena'])) {
            $hash = password_hash($data['contrasena'], PASSWORD_DEFAULT);
            $passClause = ", contrasena = :contrasena";
        }
        else {
            $hash = null;
            $passClause = "";
        }

        $sql = "UPDATE empleados SET
                    nombre = :nombre, cedula = :cedula, direccion = :direccion,
                    telefono = :telefono, cargo = :cargo, fecha_nacimiento = :fechanac,
                    eps = :eps, arl = :arl, usuario = :usuario,
                    rol_sistema = :rol $passClause
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        $params = [
            ':nombre' => $data['nombre'],
            ':cedula' => $data['cedula'] ?? null,
            ':direccion' => $data['direccion'] ?? null,
            ':telefono' => $data['telefono'] ?? null,
            ':cargo' => $data['cargo'] ?? null,
            ':fechanac' => $data['fecha_nacimiento'] ?: null,
            ':eps' => $data['eps'] ?? null,
            ':arl' => $data['arl'] ?? null,
            ':usuario' => $data['usuario'] ?: null,
            ':rol' => $data['rol_sistema'] ?? 'empleado',
            ':id' => $id,
        ];
        if ($hash !== null) {
            $params[':contrasena'] = $hash;
        }
        return $stmt->execute($params);
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM empleados WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function toggleActivo($id)
    {
        $stmt = $this->conn->prepare(
            "UPDATE empleados SET activo = IF(activo=1, 0, 1) WHERE id = :id"
        );
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function usuarioExiste($usuario, $exceptoId = 0)
    {
        $stmt = $this->conn->prepare(
            "SELECT id FROM empleados WHERE usuario = :u AND id != :id LIMIT 1"
        );
        $stmt->execute([':u' => $usuario, ':id' => $exceptoId]);
        return $stmt->rowCount() > 0;
    }
}