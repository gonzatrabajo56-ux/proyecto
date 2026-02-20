<?php
class User {
    private $conn;
    private $table_name = "usuarios";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Verificar credenciales
    public function authenticate($username, $password) {
        $query = "SELECT id, username, password_hash, email, is_admin FROM " . $this->table_name . " WHERE username = :username LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $row['password_hash'])) {
                return $row;
            }
        }
        return false;
    }

    // Obtener usuario por ID
    public function getById($id) {
        $query = "SELECT id, username, email, is_admin, created_at FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Crear nuevo usuario
    public function create($username, $password, $email, $is_admin = 0) {
        $query = "INSERT INTO " . $this->table_name . " (username, password_hash, email, is_admin) VALUES (:username, :password_hash, :email, :is_admin)";
        $stmt = $this->conn->prepare($query);

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":password_hash", $password_hash);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":is_admin", $is_admin);

        return $stmt->execute();
    }

    // Listar usuarios (solo admin)
    public function listar() {
        $query = "SELECT id, username, email, is_admin, created_at FROM " . $this->table_name . " ORDER BY username ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Cambiar contraseña
    public function cambiarPassword($id, $new_password) {
        $query = "UPDATE " . $this->table_name . " SET password_hash = :password_hash WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt->bindParam(":password_hash", $password_hash);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
?>