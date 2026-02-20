<?php
require_once 'models/Reporte.php';

class ReporteController {
    private $db;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }

    // Muestra el Dashboard con todos los indicadores
        public function dashboard() {
        $reporteModel = new Reporte($this->db);
        
        // 1. Obtener datos para las tarjetas superiores (KPIs)
        // Usamos ?? 0 para que si el modelo devuelve NULL, la variable valga 0
        $kpi_asistencia_hoy = $reporteModel->getPorcentajeHoy() ?? 0;
        $total_tardanzas = $reporteModel->getTardanzasMes() ?? 0;
        $total_personal = $reporteModel->getTotalPersonal() ?? 0;
        
        // 2. Obtener alertas de faltas
        // Aseguramos que siempre sea un array, aunque esté vacío
        $alertas = $reporteModel->alertasFaltas() ?? [];
        
        // 3. Preparar datos para el gráfico de barras (Asistencia por Rol)
        $datosPorRol = $reporteModel->asistenciaPorRol();
        
        $nombres_roles = [];
        $valores_roles = [];
        
        // Validamos que sea un array antes de recorrerlo
        if (is_array($datosPorRol) || is_object($datosPorRol)) {
            foreach ($datosPorRol as $fila) {
                // Verificamos que las llaves existan para evitar "Undefined index"
                $nombres_roles[] = $fila['nombre_rol'] ?? 'Sin Nombre';
                $valores_roles[] = $fila['porcentaje'] ?? 0;
            }
        }

        // 4. Cargar la vista
        include 'views/reportes/dashboard.php';
    }

    // Endpoint JSON para gráficos y KPIs con período configurable
    public function jsonData() {
        $reporteModel = new Reporte($this->db);

        // Obtener período desde GET (diario, semanal, mensual)
        $periodo = $_GET['period'] ?? 'monthly';
        $fecha_inicio = $_GET['fecha_inicio'] ?? null;
        $fecha_fin = $_GET['fecha_fin'] ?? null;

        // Calcular fechas según período si no se especifican
        if (!$fecha_inicio || !$fecha_fin) {
            switch ($periodo) {
                case 'diario':
                    $fecha_inicio = $fecha_fin = date('Y-m-d');
                    break;
                case 'semanal':
                    $fecha_inicio = date('Y-m-d', strtotime('monday this week'));
                    $fecha_fin = date('Y-m-d', strtotime('sunday this week'));
                    break;
                case 'mensual':
                default:
                    $fecha_inicio = date('Y-m-01');
                    $fecha_fin = date('Y-m-t');
                    break;
            }
        }

        $kpi_asistencia_hoy = $reporteModel->getPorcentajeHoy() ?? 0;
        $total_tardanzas = $reporteModel->getTardanzasMes() ?? 0;
        $total_personal = $reporteModel->getTotalPersonal() ?? 0;

        $datosPorRol = $reporteModel->asistenciaPorRol();
        $tendencia = $reporteModel->asistenciaTendenciaRango($fecha_inicio, $fecha_fin);
        $alertas = $reporteModel->alertasFaltas();

        // Nuevos datos para gráficos mejorados
        $asistenciaPorDia = $reporteModel->asistenciaPorDia($fecha_inicio, $fecha_fin);
        $estadisticasGenerales = $reporteModel->getEstadisticasGenerales($fecha_inicio, $fecha_fin);
        $comparativaMensual = $reporteModel->comparativaMensual();
        $topEmpleados = $reporteModel->topEmpleados($fecha_inicio, $fecha_fin, 5);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'kpis' => [
                'asistencia_hoy' => $kpi_asistencia_hoy,
                'tardanzas_mes' => $total_tardanzas,
                'total_personal' => $total_personal,
                'periodo_actual' => $periodo,
                'fecha_inicio' => $fecha_inicio,
                'fecha_fin' => $fecha_fin
            ],
            'por_rol' => $datosPorRol,
            'tendencia' => $tendencia,
            'alertas' => $alertas,
            'asistencia_por_dia' => $asistenciaPorDia,
            'estadisticas_generales' => $estadisticasGenerales,
            'comparativa_mensual' => $comparativaMensual,
            'top_empleados' => $topEmpleados,
            'detalle_diario' => $tendencia
        ]);
        exit();
    }

    // Método para la vista de exportación/impresión
    public function exportar() {
        $reporteModel = new Reporte($this->db);
        // Si se solicita formato CSV lo generamos simple
        $format = $_GET['format'] ?? 'html';

        // Obtener resumen (si existe el método) o generar básico
        $tabla_resumen = [];
        if (method_exists($reporteModel, 'obtenerResumenGeneral')) {
            $tabla_resumen = $reporteModel->obtenerResumenGeneral();
        }

        if ($format === 'csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="reporte_general.csv"');
            $out = fopen('php://output', 'w');
            // Encabezados
            fputcsv($out, ['Rol', 'Días', 'Asistencias', 'Justificadas', 'Eficiencia']);
            // Datos
            if (is_array($tabla_resumen) && !empty($tabla_resumen)) {
                foreach ($tabla_resumen as $fila) {
                    fputcsv($out, [
                        $fila['rol'] ?? '',
                        $fila['dias'] ?? 0,
                        $fila['asistencias'] ?? 0,
                        $fila['justificadas'] ?? 0,
                        $fila['eficiencia'] ?? 0
                    ]);
                }
            }
            fclose($out);
            exit();
        }

        if ($format === 'xlsx') {
            if (class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
                $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
                $sheet = $spreadsheet->getActiveSheet();
                // Cabeceras
                $sheet->fromArray(['Categoría','Días','Asistencias','Justificadas','Eficiencia'], null, 'A1');
                $row = 2;
                if (is_array($tabla_resumen)) {
                    foreach ($tabla_resumen as $f) {
                        $sheet->fromArray([$f['rol'] ?? '', $f['dias'] ?? '', $f['asistencias'] ?? '', $f['justificadas'] ?? '', $f['eficiencia'] ?? ''], null, 'A'.$row);
                        $row++;
                    }
                }
                header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                header('Content-Disposition: attachment; filename="reporte.xlsx"');
                $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
                $writer->save('php://output');
                exit();
            } else {
                // Fallback a CSV si no está instalado
                header('Location: index.php?action=exportar&format=csv');
                exit();
            }
        }

        include 'views/reportes/exportar.php';
    }
}