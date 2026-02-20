<?php
class Rol {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Listar roles para llenar selects en formularios
    public function listar() {
        $query = "SELECT * FROM roles ORDER BY nombre_rol ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>