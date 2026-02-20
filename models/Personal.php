<?php
class Personal {
    private $conn;
    private $table_name = "personal";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Leer todos los registros
        public function leerTodos() {
        // Esta consulta une la tabla personal con roles para traer el nombre real
        $query = "SELECT p.*, r.nombre_rol 
                FROM " . $this->table_name . " p
                LEFT JOIN roles r ON p.id_rol = r.id
                ORDER BY p.apellido ASC";
                
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Listar personal junto con asistencia para una fecha concreta y filtros opcionales
    // $onlyActive: si true, filtra solo personal con estado = 'Activo'
    public function listarParaFecha($fecha, $id_rol = null, $search = null, $onlyActive = true) {
        $where = "WHERE 1=1";
        $params = [':fecha' => $fecha];

        if (!empty($id_rol)) {
            $where .= " AND p.id_rol = :id_rol";
            $params[':id_rol'] = (int)$id_rol;
        }

        if (!empty($search)) {
            $where .= " AND (p.nombre LIKE :s OR p.apellido LIKE :s OR p.dni_cedula LIKE :s)";
            $params[':s'] = '%' . $search . '%';
        }

        if ($onlyActive) {
            $where .= " AND (p.estado = 'Activo' OR p.estado IS NULL)";
        }

        $query = "SELECT p.*, r.nombre_rol, a.estado as asistencia_estado, a.hora_entrada, a.hora_salida, a.observaciones
                  FROM " . $this->table_name . " p
                  LEFT JOIN roles r ON p.id_rol = r.id
                  LEFT JOIN asistencia a ON p.id = a.id_personal AND a.fecha = :fecha
                  {$where}
                  ORDER BY p.apellido ASC";

        $stmt = $this->conn->prepare($query);
        foreach ($params as $k => $v) {
            if ($k === ':id_rol') $stmt->bindValue($k, $v, PDO::PARAM_INT);
            else $stmt->bindValue($k, $v, PDO::PARAM_STR);
        }
        $stmt->execute();
        return $stmt;
    }

        // Leer registros paginados con búsqueda opcional
        public function leerPaginado($limit = 10, $offset = 0, $search = null) {
            $params = [];
            $where = '';
            if (!empty($search)) {
                $where = "WHERE p.nombre LIKE :s OR p.apellido LIKE :s OR p.dni_cedula LIKE :s";
                $params[':s'] = '%' . $search . '%';
            }

            $query = "SELECT p.*, r.nombre_rol 
                      FROM " . $this->table_name . " p
                      LEFT JOIN roles r ON p.id_rol = r.id
                      {$where}
                      ORDER BY p.apellido ASC
                      LIMIT :offset, :limit";

            $stmt = $this->conn->prepare($query);

            // Bind search if provided
            if (isset($params[':s'])) {
                $stmt->bindValue(':s', $params[':s'], PDO::PARAM_STR);
            }

            // Bind offset/limit as integers
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);

            $stmt->execute();
            return $stmt;
        }

        // Contar total de registros con búsqueda opcional
        public function contarTodos($search = null) {
            $params = [];
            $where = '';
            if (!empty($search)) {
                $where = "WHERE nombre LIKE :s OR apellido LIKE :s OR dni_cedula LIKE :s";
                $params[':s'] = '%' . $search . '%';
            }

            $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " {$where}";
            $stmt = $this->conn->prepare($query);
            if (isset($params[':s'])) {
                $stmt->bindValue(':s', $params[':s'], PDO::PARAM_STR);
            }
            $stmt->execute();
            $r = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)($r['total'] ?? 0);
        }

    // Crear nuevo personal - Ajustado a dni_cedula e id_rol
    public function crear($datos) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (nombre, apellido, dni_cedula, id_rol, fecha_ingreso, estado) 
                  VALUES (:nombre, :apellido, :dni, :id_rol, :fecha, 'Activo')";
        
        $stmt = $this->conn->prepare($query);

        // Sanitización
        $nombre = htmlspecialchars(strip_tags($datos['nombre']));
        $apellido = htmlspecialchars(strip_tags($datos['apellido']));
        $dni = htmlspecialchars(strip_tags($datos['dni_cedula']));
        $id_rol = $datos['id_rol'];
        $fecha = $datos['fecha_ingreso'];

        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":apellido", $apellido);
        $stmt->bindParam(":dni", $dni);
        $stmt->bindParam(":id_rol", $id_rol);
        $stmt->bindParam(":fecha", $fecha);

        return $stmt->execute();
    }
        public function eliminar($id) {
        // Usamos un borrado lógico para no perder datos históricos
        $query = "UPDATE " . $this->table_name . " SET estado = 'Inactivo' WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
    // Obtener un registro por ID - Ajustado a dni_cedula e id_rol
    public function obtenerPorId($id) {
        $query = "SELECT id, nombre, apellido, dni_cedula, id_rol, fecha_ingreso, estado 
                  FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Cambiar estado del personal (Activo / Inactivo)
    public function cambiarEstado($id, $estado) {
        $query = "UPDATE " . $this->table_name . " SET estado = :estado WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':estado', $estado);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // Método para actualizar - Ajustado a dni_cedula e id_rol
    public function modificar($id, $nombre, $apellido, $dni, $id_rol, $fecha) {
        $query = "UPDATE " . $this->table_name . " 
                  SET nombre = :nom, 
                      apellido = :ape, 
                      dni_cedula = :dni, 
                      id_rol = :id_rol, 
                      fecha_ingreso = :fecha 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        // Limpieza
        $nombre = htmlspecialchars(strip_tags($nombre));
        $apellido = htmlspecialchars(strip_tags($apellido));
        $dni = htmlspecialchars(strip_tags($dni));

        return $stmt->execute([
            ':id' => $id,
            ':nom' => $nombre,
            ':ape' => $apellido,
            ':dni' => $dni,
            ':id_rol' => $id_rol,
            ':fecha' => $fecha
        ]);
    }
}
?>