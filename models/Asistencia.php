<?php
class Asistencia {
    private $conn;
    private $table_name = "asistencia";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Registrar la asistencia diaria incluyendo observaciones
    public function registrar($id_personal, $fecha, $estado, $entrada = null, $salida = null, $observaciones = null) {
        // Añadimos 'observaciones' tanto al INSERT como al UPDATE
        $query = "INSERT INTO " . $this->table_name . " 
                  (id_personal, fecha, estado, hora_entrada, hora_salida, observaciones) 
                  VALUES (:id_p, :fecha, :estado, :entrada, :salida, :obs)
                  ON DUPLICATE KEY UPDATE 
                  estado = :estado_upd, 
                  hora_entrada = :entrada_upd, 
                  hora_salida = :salida_upd,
                  observaciones = :obs_upd";
                
        $stmt = $this->conn->prepare($query);
        
        // Ejecutamos pasando los parámetros directamente (más limpio que bindParam uno por uno)
        return $stmt->execute([
            ':id_p' => $id_personal,
            ':fecha' => $fecha,
            ':estado' => $estado,
            ':entrada' => $entrada,
            ':salida' => $salida,
            ':obs' => $observaciones,
            ':estado_upd' => $estado,
            ':entrada_upd' => $entrada,
            ':salida_upd' => $salida,
            ':obs_upd' => $observaciones
        ]);
    }

    // INDICADOR: Obtener porcentaje de asistencia general hoy
    public function getPorcentajeHoy() {
        $fecha_hoy = date('Y-m-d');
        // Usamos IFNULL para evitar errores si la tabla está vacía
        $query = "SELECT 
                    IFNULL((SUM(CASE WHEN estado = 'Presente' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 0) as porcentaje
                  FROM " . $this->table_name . " 
                  WHERE fecha = :hoy";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":hoy", $fecha_hoy);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return round($row['porcentaje'] ?? 0, 1);
    }

    // Obtener historial de asistencia por fecha
    public function obtenerPorFecha($fecha) {
        $query = "SELECT a.*, p.nombre, p.apellido, r.nombre_rol
                  FROM " . $this->table_name . " a
                  INNER JOIN personal p ON a.id_personal = p.id
                  LEFT JOIN roles r ON p.id_rol = r.id
                  WHERE a.fecha = :fecha
                  ORDER BY p.apellido ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':fecha', $fecha);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Contar presentes y ausentes por fecha
    public function contarEstadosPorFecha($fecha) {
        $query = "SELECT 
                    SUM(CASE WHEN estado = 'Presente' THEN 1 ELSE 0 END) as presentes,
                    SUM(CASE WHEN estado = 'Ausente' THEN 1 ELSE 0 END) as ausentes,
                    SUM(CASE WHEN estado = 'Justificado' THEN 1 ELSE 0 END) as justificados
                  FROM " . $this->table_name . " WHERE fecha = :fecha";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':fecha', $fecha);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obtener un registro por ID
    public function obtenerPorId($id) {
        $query = "SELECT a.*, p.nombre, p.apellido, CONCAT(p.apellido, ', ', p.nombre) as nombre_completo
                  FROM " . $this->table_name . " a
                  INNER JOIN personal p ON a.id_personal = p.id
                  WHERE a.id = :id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Actualizar un registro de asistencia
    public function actualizar($id, $estado, $hora_entrada, $hora_salida, $observaciones) {
        $query = "UPDATE " . $this->table_name . " 
                  SET estado = :estado, 
                      hora_entrada = :entrada, 
                      hora_salida = :salida, 
                      observaciones = :obs
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':id' => $id,
            ':estado' => $estado,
            ':entrada' => $hora_entrada ?: null,
            ':salida' => $hora_salida ?: null,
            ':obs' => $observaciones
        ]);
    }

    // Obtener registro por fecha y personal (para biometría)
    public function obtenerPorFechaPersonal($fecha, $id_personal) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE fecha = :fecha AND id_personal = :id_personal 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':fecha', $fecha);
        $stmt->bindParam(':id_personal', $id_personal, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Actualizar horas de entrada/salida (para biometría)
    public function actualizarHoras($id, $hora_entrada, $hora_salida, $estado) {
        $query = "UPDATE " . $this->table_name . " 
                  SET ";
        
        $params = [':id' => $id];
        $updates = [];
        
        if ($hora_entrada !== null) {
            $updates[] = "hora_entrada = :entrada";
            $params[':entrada'] = $hora_entrada;
        }
        
        if ($hora_salida !== null) {
            $updates[] = "hora_salida = :salida";
            $params[':salida'] = $hora_salida;
        }
        
        if ($estado !== null) {
            $updates[] = "estado = :estado";
            $params[':estado'] = $estado;
        }
        
        if (empty($updates)) {
            return false;
        }
        
        $query .= implode(", ", $updates) . " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($params);
    }
}
?>
