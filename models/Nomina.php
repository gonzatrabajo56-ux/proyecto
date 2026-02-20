<?php
class Nomina {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
        // Verificar que las tablas necesarias existan
        $this->verificarTablaNomina();
    }
    
    /**
     * Obtener datos de nómina para un período específico
     * Incluye: personal, asistencias, horas trabajadas, tardanzas, ausencias
     */
    public function obtenerDatosNomina($fecha_inicio, $fecha_fin) {
        $query = "SELECT 
                    p.id,
                    p.dni_cedula,
                    p.nombre,
                    p.apellido,
                    r.nombre_rol,
                    p.fecha_ingreso,
                    COUNT(DISTINCT a.fecha) as dias_trabajados,
                    SUM(CASE WHEN a.estado = 'Presente' THEN 1 ELSE 0 END) as dias_presentes,
                    SUM(CASE WHEN a.estado = 'Ausente' THEN 1 ELSE 0 END) as dias_ausentes,
                    SUM(CASE WHEN a.estado = 'Tardanza' THEN 1 ELSE 0 END) as dias_tardanza,
                    SUM(CASE WHEN a.estado = 'Justificado' THEN 1 ELSE 0 END) as dias_justificados,
                    SUM(
                        CASE WHEN a.hora_entrada IS NOT NULL AND a.hora_salida IS NOT NULL 
                        THEN TIME_TO_SEC(TIMEDIFF(a.hora_salida, a.hora_entrada)) / 3600
                        ELSE 0 END
                    ) as total_horas_trabajadas
                  FROM personal p
                  LEFT JOIN roles r ON p.id_rol = r.id
                  LEFT JOIN asistencia a ON p.id = a.id_personal 
                        AND a.fecha BETWEEN :fecha_inicio AND :fecha_fin
                  WHERE p.estado = 'Activo'
                  GROUP BY p.id, p.dni_cedula, p.nombre, p.apellido, r.nombre_rol, p.fecha_ingreso
                  ORDER BY p.apellido, p.nombre";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':fecha_inicio', $fecha_inicio);
        $stmt->bindParam(':fecha_fin', $fecha_fin);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtener datos detallados de nómina incluyendo información salarial personalizada
     */
    public function obtenerNominaDetallada($fecha_inicio, $fecha_fin) {
        $datos_base = $this->obtenerDatosNomina($fecha_inicio, $fecha_fin);
        
        // Enriquecer datos con cálculos adicionales
        foreach ($datos_base as &$empleado) {
            // Calcular días hábiles en el período
            $dias_habiles = $this->calcularDiasHabiles($fecha_inicio, $fecha_fin);
            $empleado['dias_habiles_periodo'] = $dias_habiles;
            
            // Calcular porcentaje de asistencia
            if ($dias_habiles > 0) {
                $empleado['porcentaje_asistencia'] = round(
                    ($empleado['dias_presentes'] / $dias_habiles) * 100, 
                    2
                );
            } else {
                $empleado['porcentaje_asistencia'] = 0;
            }
            
            // Horas promedio por día
            if ($empleado['dias_presentes'] > 0) {
                $empleado['horas_promedio_dia'] = round(
                    $empleado['total_horas_trabajadas'] / $empleado['dias_presentes'], 
                    2
                );
            } else {
                $empleado['horas_promedio_dia'] = 0;
            }
        }
        
        return $datos_base;
    }
    
    /**
     * Calcular días hábiles entre dos fechas (excluyendo sábados y domingos)
     */
    private function calcularDiasHabiles($fecha_inicio, $fecha_fin) {
        $inicio = new DateTime($fecha_inicio);
        $fin = new DateTime($fecha_fin);
        $dias_habiles = 0;
        
        while ($inicio <= $fin) {
            $dia_semana = $inicio->format('N'); // 1 (lunes) a 7 (domingo)
            if ($dia_semana < 6) { // Lunes a viernes
                $dias_habiles++;
            }
            $inicio->modify('+1 day');
        }
        
        return $dias_habiles;
    }
    
    /**
     * Importar datos de nómina desde un array (procesado desde Excel)
     * Formato esperado: dni_cedula, salario_base, bonificaciones, descuentos, observaciones
     */
    /**
     * Importar datos de nómina desde un array (procesado desde Excel)
     * Formato esperado: dni_cedula, salario_base, bonificaciones, descuentos, observaciones
     */
    public function importarDatosNomina($datos_importados, $periodo) {
    $errores = [];
    $exitosos = 0;
    $actualizados = 0;
    
    // 1. IMPORTANTE: Verificar tabla FUERA de la transacción. 
    // En MySQL, DDL (CREATE/ALTER) cierra transacciones activas.
    $this->verificarTablaNomina();

    try {
        if (!$this->conn->inTransaction()) {
            $this->conn->beginTransaction();
        }
        
        foreach ($datos_importados as $index => $fila) {
            $fila_num = $index + 2;
            
            if (empty($fila['dni_cedula'])) {
                $errores[] = "Fila {$fila_num}: DNI/Cédula es obligatorio";
                continue;
            }
            
            // Búsqueda flexible (limpiando puntos o prefijos en la DB)
            $query_personal = "SELECT id FROM personal 
                               WHERE REPLACE(REPLACE(dni_cedula, '.', ''), 'V-', '') = :dni 
                               LIMIT 1";
            
            $stmt = $this->conn->prepare($query_personal);
            $stmt->execute([':dni' => $fila['dni_cedula']]);
            $personal = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$personal) {
                $errores[] = "Fila {$fila_num}: Cédula {$fila['dni_cedula']} no encontrada.";
                continue;
            }
            
            $id_personal = $personal['id'];
            
            $query = "INSERT INTO nomina_complementaria 
                      (id_personal, periodo, salario_base, bonificaciones, descuentos, observaciones)
                      VALUES (:id_personal, :periodo, :salario, :bonif, :desc, :obs)
                      ON DUPLICATE KEY UPDATE
                      salario_base = :salario_upd,
                      bonificaciones = :bonif_upd,
                      descuentos = :desc_upd,
                      observaciones = :obs_upd";
            
            $stmt = $this->conn->prepare($query);
            $salario = floatval($fila['salario_base'] ?? 0);
            $bonif = floatval($fila['bonificaciones'] ?? 0);
            $desc = floatval($fila['descuentos'] ?? 0);
            $obs = trim($fila['observaciones'] ?? '');
            
            $stmt->execute([
                ':id_personal' => $id_personal, ':periodo' => $periodo,
                ':salario' => $salario, ':bonif' => $bonif, ':desc' => $desc, ':obs' => $obs,
                ':salario_upd' => $salario, ':bonif_upd' => $bonif, ':desc_upd' => $desc, ':obs_upd' => $obs
            ]);
            
            if ($stmt->rowCount() > 0) $actualizados++;
            $exitosos++;
        }
        
        $this->conn->commit();
        
        return [
            'success' => ($exitosos > 0),
            'exitosos' => $exitosos,
            'actualizados' => $actualizados,
            'errores' => $errores
        ];
        
    } catch (Exception $e) {
        if ($this->conn && $this->conn->inTransaction()) {
            $this->conn->rollBack();
        }
        return [
            'success' => false,
            'mensaje' => $e->getMessage(),
            'errores' => $errores
        ];
    }
}
    /**
     * Verificar y crear tabla nomina_complementaria si no existe
     */
    private function verificarTablaNomina() {
        try {
            $query = "CREATE TABLE IF NOT EXISTS nomina_complementaria (
                        id INT(11) NOT NULL AUTO_INCREMENT,
                        id_personal INT(11) NOT NULL,
                        periodo VARCHAR(20) NOT NULL,
                        salario_base DECIMAL(10,2) DEFAULT 0.00,
                        bonificaciones DECIMAL(10,2) DEFAULT 0.00,
                        descuentos DECIMAL(10,2) DEFAULT 0.00,
                        observaciones TEXT,
                        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        PRIMARY KEY (id),
                        UNIQUE KEY unique_personal_periodo (id_personal, periodo),
                        FOREIGN KEY (id_personal) REFERENCES personal(id) ON DELETE CASCADE
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            
            $this->conn->exec($query);
        } catch (Exception $e) {
            // Log del error pero no detener la ejecución
            error_log("Error creando tabla nomina_complementaria: " . $e->getMessage());
            throw $e; // Re-lanzar para que sea manejado por el controlador
        }
    }
    
    /**
     * Obtener datos complementarios de nómina si existen
     */
    public function obtenerDatosComplementarios($periodo) {
        // Verificar que la tabla exista
        $this->verificarTablaNomina();
        
        $query = "SELECT 
                    p.dni_cedula,
                    p.nombre,
                    p.apellido,
                    n.salario_base,
                    n.bonificaciones,
                    n.descuentos,
                    n.observaciones
                  FROM nomina_complementaria n
                  INNER JOIN personal p ON n.id_personal = p.id
                  WHERE n.periodo = :periodo
                  ORDER BY p.apellido, p.nombre";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':periodo', $periodo);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
