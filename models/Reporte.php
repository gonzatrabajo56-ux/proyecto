<?php
class Reporte {
    private $conn; // Usaremos 'conn' en todo el archivo

    public function __construct($db) {
        $this->conn = $db;
    }

    // 1. Total de personal activo
    public function getTotalPersonal() {
        $query = "SELECT COUNT(*) as total FROM personal WHERE estado = 'Activo'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }

    // 2. Porcentaje de asistencia de hoy
        public function getPorcentajeHoy() {
            $hoy = date('Y-m-d');
        // Calculamos el promedio de presentes sobre el total de registros del día
        $query = "SELECT 
                    IFNULL(ROUND((SUM(CASE WHEN estado = 'Presente' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 1), 0) as porcentaje
                FROM asistencia WHERE fecha = :hoy";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':hoy', $hoy);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['porcentaje'] ?? 0;
    }

    // Obtener porcentaje de asistencia para una fecha dada
    public function getPorcentajeByDate($fecha) {
        $query = "SELECT 
                    IFNULL(ROUND((SUM(CASE WHEN estado = 'Presente' THEN 1 ELSE 0 END) / NULLIF(COUNT(*),0)) * 100, 1), 0) as porcentaje
                FROM asistencia WHERE fecha = :fecha";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':fecha', $fecha);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['porcentaje'] ?? 0;
    }

    // 3. Total de tardanzas del mes
    public function getTardanzasMes() {
        $mes = date('m');
        $query = "SELECT COUNT(*) as total FROM asistencia 
                  WHERE estado = 'Tardanza' AND MONTH(fecha) = :mes";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':mes', $mes);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }

    // 4. Datos para el gráfico de barras (Asistencia por Rol)
    public function asistenciaPorRol() {
        $query = "SELECT r.nombre_rol,
                  IFNULL(ROUND((SUM(CASE WHEN a.estado = 'Presente' THEN 1 ELSE 0 END) / NULLIF(COUNT(a.id), 0)) * 100, 1), 0) as porcentaje
                  FROM roles r
                  LEFT JOIN personal p ON r.id = p.id_rol
                  LEFT JOIN asistencia a ON p.id = a.id_personal
                  GROUP BY r.id, r.nombre_rol";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 5. Alertas de personas con muchas faltas (3 o más)
    public function alertasFaltas() {
        $query = "SELECT p.nombre, p.apellido, COUNT(a.id) as faltas
                  FROM personal p
                  JOIN asistencia a ON p.id = a.id_personal
                  WHERE a.estado = 'Ausente'
                  GROUP BY p.id
                  HAVING faltas >= 3";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 6. Tendencia de asistencia en un rango específico de fechas
    public function asistenciaTendenciaRango($fecha_inicio, $fecha_fin) {
        $query = "SELECT fecha,
                    ROUND((SUM(CASE WHEN estado = 'Presente' THEN 1 ELSE 0 END) / NULLIF(COUNT(id), 0)) * 100, 1) as porcentaje,
                    COUNT(*) as total_registros,
                    SUM(CASE WHEN estado = 'Presente' THEN 1 ELSE 0 END) as presentes,
                    SUM(CASE WHEN estado = 'Ausente' THEN 1 ELSE 0 END) as ausentes,
                    SUM(CASE WHEN estado = 'Tardanza' THEN 1 ELSE 0 END) as tardanzas,
                    SUM(CASE WHEN estado = 'Justificado' THEN 1 ELSE 0 END) as justificados
                  FROM asistencia
                  WHERE fecha BETWEEN :inicio AND :fin
                  GROUP BY fecha
                  ORDER BY fecha ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':inicio', $fecha_inicio);
        $stmt->bindParam(':fin', $fecha_fin);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 7. Asistencia por día con detalles
    public function asistenciaPorDia($fecha_inicio, $fecha_fin) {
        $query = "SELECT
                    DATE(a.fecha) as fecha,
                    COUNT(DISTINCT a.id_personal) as total_esperado,
                    SUM(CASE WHEN a.estado = 'Presente' THEN 1 ELSE 0 END) as presentes,
                    SUM(CASE WHEN a.estado = 'Ausente' THEN 1 ELSE 0 END) as ausentes,
                    SUM(CASE WHEN a.estado = 'Tardanza' THEN 1 ELSE 0 END) as tardanzas,
                    SUM(CASE WHEN a.estado = 'Justificado' THEN 1 ELSE 0 END) as justificados,
                    ROUND((SUM(CASE WHEN a.estado = 'Presente' THEN 1 ELSE 0 END) / NULLIF(COUNT(a.id), 0)) * 100, 1) as porcentaje
                  FROM asistencia a
                  WHERE a.fecha BETWEEN :inicio AND :fin
                  GROUP BY DATE(a.fecha)
                  ORDER BY a.fecha ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':inicio', $fecha_inicio);
        $stmt->bindParam(':fin', $fecha_fin);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 8. Estadísticas generales del período
    public function getEstadisticasGenerales($fecha_inicio, $fecha_fin) {
        $query = "SELECT
                    COUNT(DISTINCT a.fecha) as dias_laborales,
                    COUNT(DISTINCT a.id_personal) as total_personal,
                    SUM(CASE WHEN a.estado = 'Presente' THEN 1 ELSE 0 END) as total_presentes,
                    SUM(CASE WHEN a.estado = 'Ausente' THEN 1 ELSE 0 END) as total_ausentes,
                    SUM(CASE WHEN a.estado = 'Tardanza' THEN 1 ELSE 0 END) as total_tardanzas,
                    SUM(CASE WHEN a.estado = 'Justificado' THEN 1 ELSE 0 END) as total_justificados,
                    ROUND(AVG(CASE WHEN a.estado = 'Presente' THEN 1 ELSE 0 END) * 100, 1) as promedio_asistencia,
                    ROUND((SUM(CASE WHEN a.estado = 'Presente' THEN 1 ELSE 0 END) / NULLIF(COUNT(a.id), 0)) * 100, 1) as porcentaje_general
                  FROM asistencia a
                  WHERE a.fecha BETWEEN :inicio AND :fin";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':inicio', $fecha_inicio);
        $stmt->bindParam(':fin', $fecha_fin);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 9. Comparativa mensual (últimos 6 meses)
    public function comparativaMensual() {
        $query = "SELECT
                    DATE_FORMAT(a.fecha, '%Y-%m') as mes,
                    COUNT(DISTINCT a.fecha) as dias_laborales,
                    ROUND((SUM(CASE WHEN a.estado = 'Presente' THEN 1 ELSE 0 END) / NULLIF(COUNT(a.id), 0)) * 100, 1) as porcentaje
                  FROM asistencia a
                  WHERE a.fecha >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                  GROUP BY DATE_FORMAT(a.fecha, '%Y-%m')
                  ORDER BY mes ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 10. Asistencia por hora del día
    public function asistenciaPorHora($fecha = null) {
        $fecha = $fecha ?? date('Y-m-d');

        $query = "SELECT
                    HOUR(a.hora_entrada) as hora,
                    COUNT(*) as total_entradas,
                    ROUND(AVG(MINUTE(a.hora_entrada)), 0) as minuto_promedio
                  FROM asistencia a
                  WHERE a.fecha = :fecha AND a.hora_entrada IS NOT NULL
                  GROUP BY HOUR(a.hora_entrada)
                  ORDER BY hora ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':fecha', $fecha);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 11. Top empleados con mejor asistencia
    public function topEmpleados($fecha_inicio, $fecha_fin, $limite = 10) {
        $query = "SELECT
                    p.nombre, p.apellido, r.nombre_rol,
                    COUNT(a.id) as total_registros,
                    SUM(CASE WHEN a.estado = 'Presente' THEN 1 ELSE 0 END) as presentes,
                    ROUND((SUM(CASE WHEN a.estado = 'Presente' THEN 1 ELSE 0 END) / NULLIF(COUNT(a.id), 0)) * 100, 1) as porcentaje
                  FROM personal p
                  LEFT JOIN roles r ON p.id_rol = r.id
                  LEFT JOIN asistencia a ON p.id = a.id_personal AND a.fecha BETWEEN :inicio AND :fin
                  WHERE p.estado = 'Activo'
                  GROUP BY p.id, p.nombre, p.apellido, r.nombre_rol
                  HAVING total_registros > 0
                  ORDER BY porcentaje DESC, presentes DESC
                  LIMIT :limite";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':inicio', $fecha_inicio);
        $stmt->bindParam(':fin', $fecha_fin);
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 7. Resumen general para exportación
    public function obtenerResumenGeneral() {
        $mes_actual = date('m');
        $anio_actual = date('Y');

        $query = "SELECT
                    r.nombre_rol as rol,
                    COUNT(DISTINCT DATE(a.fecha)) as dias,
                    SUM(CASE WHEN a.estado = 'Presente' THEN 1 ELSE 0 END) as asistencias,
                    SUM(CASE WHEN a.estado = 'Justificado' THEN 1 ELSE 0 END) as justificadas,
                    ROUND((SUM(CASE WHEN a.estado IN ('Presente', 'Justificado') THEN 1 ELSE 0 END) / NULLIF(COUNT(a.id), 0)) * 100, 1) as eficiencia
                  FROM roles r
                  LEFT JOIN personal p ON r.id = p.id_rol AND p.estado = 'Activo'
                  LEFT JOIN asistencia a ON p.id = a.id_personal AND MONTH(a.fecha) = :mes AND YEAR(a.fecha) = :anio
                  GROUP BY r.id, r.nombre_rol
                  ORDER BY r.nombre_rol";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':mes', $mes_actual);
        $stmt->bindParam(':anio', $anio_actual);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}