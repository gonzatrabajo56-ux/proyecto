<?php
class Huella {
    private $conn;
    private $table_name = "huellas";

    public $id;
    public $id_personal;
    public $template;
    public $fecha_registro;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Registrar nueva huella
    public function registrar($id_personal, $template) {
        $query = "INSERT INTO " . $this->table_name . " (id_personal, template) VALUES (:id_personal, :template)";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->id_personal = htmlspecialchars(strip_tags($id_personal));
        $this->template = $template; // Template biométrico (blob)

        // Bind values
        $stmt->bindParam(":id_personal", $this->id_personal);
        $stmt->bindParam(":template", $this->template, PDO::PARAM_LOB);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Verificar huella (comparar template)
    public function verificar($template_proporcionado) {
        $query = "SELECT h.id_personal, h.template, p.nombre, p.apellido FROM " . $this->table_name . " h
                  JOIN personal p ON h.id_personal = p.id";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        $huellas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Aquí iría la lógica de comparación biométrica
        // Usando el SDK del dispositivo (ej. DigitalPersona)
        // Por simplicidad, simulamos comparación
        foreach($huellas as $huella) {
            // En implementación real: comparar templates usando algoritmo biométrico
            if($this->compararTemplates($template_proporcionado, $huella['template'])) {
                return $huella;
            }
        }
        return false;
    }

    // Método simulado para comparación de templates
    private function compararTemplates($template1, $template2) {
        // Implementación real dependería del SDK
        // Aquí solo un placeholder
        return $template1 === $template2;
    }

    // Obtener huella por ID personal
    public function obtenerPorPersonal($id_personal) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_personal = :id_personal LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_personal", $id_personal);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Eliminar huella
    public function eliminar($id_personal) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_personal = :id_personal";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_personal", $id_personal);

        return $stmt->execute();
    }
}
?>