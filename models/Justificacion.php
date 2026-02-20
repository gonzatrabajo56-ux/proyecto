<?php
class Justificacion {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Registrar un permiso o licencia
    public function crear($id_personal, $inicio, $fin, $motivo) {
        $query = "INSERT INTO justificaciones (id_personal, fecha_inicio, fecha_fin, motivo) 
                  VALUES (:id_p, :ini, :fin, :motivo)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_p", $id_personal);
        $stmt->bindParam(":ini", $inicio);
        $stmt->bindParam(":fin", $fin);
        $stmt->bindParam(":motivo", $motivo);
        return $stmt->execute();
    }
}
?>