<?php
class Audit {
    private $conn;
    private $table = 'audit';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function log($actor, $action, $table, $row_id, $data = null) {
        // Intentamos insertar en la tabla audit si existe
        $ts = date('Y-m-d H:i:s');
        $query = "INSERT INTO {$this->table} (actor, action_type, table_name, row_id, data, created_at)
                  VALUES (:actor, :action, :table, :row_id, :data, :created_at)";
        try {
            $stmt = $this->conn->prepare($query);
            $json = null;
            if ($data !== null) {
                $json = json_encode($data, JSON_UNESCAPED_UNICODE);
            }
            $stmt->bindParam(':actor', $actor);
            $stmt->bindParam(':action', $action);
            $stmt->bindParam(':table', $table);
            $stmt->bindParam(':row_id', $row_id);
            $stmt->bindParam(':data', $json);
            $stmt->bindParam(':created_at', $ts);
            return $stmt->execute();
        } catch (Exception $e) {
            // Si la tabla no existe o hay error no interrumpimos el flujo
            return false;
        }
    }
}
