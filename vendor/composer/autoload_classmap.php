<?php
require_once 'models/Nomina.php';

// ESTAS LÍNEAS SON LAS QUE FALTABAN PARA EVITAR EL FATAL ERROR
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class NominaController {
    private $db;
    
    public function __construct($db_connection) {
        $this->db = $db_connection;
    }
    
    public function index() {
        $mes_actual = date('m');
        $anio_actual = date('Y');
        $periodo_default = "{$anio_actual}-{$mes_actual}";
        $periodo = $_GET['periodo'] ?? $periodo_default;
        
        list($anio, $mes) = explode('-', $periodo);
        $fecha_inicio = "{$anio}-{$mes}-01";
        $fecha_fin = date('Y-m-t', strtotime($fecha_inicio));
        
        $nominaModel = new Nomina($this->db);
        $datos_nomina = $nominaModel->obtenerNominaDetallada($fecha_inicio, $fecha_fin);
        $datos_complementarios = $nominaModel->obtenerDatosComplementarios($periodo);
        $nomina_completa = $this->combinarDatosNomina($datos_nomina, $datos_complementarios);
        
        include 'views/nomina/index.php';
    }

    // ... (Mantengo las funciones de exportar que ya tenías pero optimizadas con los use superiores) ...
    
    public function exportar() {
        if (!AuthController::isAdmin()) {
            header("Location: index.php?action=dashboard&msg=sin_permisos");
            exit();
        }
        
        $periodo = $_GET['periodo'] ?? date('Y-m');
        list($anio, $mes) = explode('-', $periodo);
        $fecha_inicio = "{$anio}-{$mes}-01";
        $fecha_fin = date('Y-m-t', strtotime($fecha_inicio));
        
        $nominaModel = new Nomina($this->db);
        $datos_nomina = $nominaModel->obtenerNominaDetallada($fecha_inicio, $fecha_fin);
        $datos_complementarios = $nominaModel->obtenerDatosComplementarios($periodo);
        $nomina_completa = $this->combinarDatosNomina($datos_nomina, $datos_complementarios);
        
        if (class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
            $this->exportarConPhpSpreadsheet($nomina_completa, $periodo);
        } else {
            $this->exportarCSV($nomina_completa, $periodo);
        }
    }

    private function exportarConPhpSpreadsheet($datos, $periodo) {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $sheet->setCellValue('A1', 'NÓMINA DE PERSONAL');
        $sheet->setCellValue('A2', 'Período: ' . $periodo);
        $sheet->mergeCells('A1:M1');
        $sheet->getStyle('A1:A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1:A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        $headers = ['DNI/Cédula', 'Apellido', 'Nombre', 'Rol', 'Salario Base', 'Bonificaciones', 'Descuentos', 'Total Neto'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '4', $header);
            $col++;
        }

        $row = 5;
        foreach ($datos as $empleado) {
            $total_neto = ($empleado['salario_base'] ?? 0) + ($empleado['bonificaciones'] ?? 0) - ($empleado['descuentos'] ?? 0);
            $sheet->setCellValue('A' . $row, $empleado['dni_cedula']);
            $sheet->setCellValue('B' . $row, $empleado['apellido']);
            $sheet->setCellValue('C' . $row, $empleado['nombre']);
            $sheet->setCellValue('D' . $row, $empleado['nombre_rol']);
            $sheet->setCellValue('E' . $row, $empleado['salario_base']);
            $sheet->setCellValue('F' . $row, $empleado['bonificaciones']);
            $sheet->setCellValue('G' . $row, $empleado['descuentos']);
            $sheet->setCellValue('H' . $row, $total_neto);
            $row++;
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="nomina_' . $periodo . '.xlsx"');
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save('php://output');
        exit();
    }

    public function importar() {
        if (!AuthController::isAdmin()) {
            header("Location: index.php?action=dashboard&msg=sin_permisos");
            exit();
        }
        include 'views/nomina/importar.php';
    }

    public function procesarImportacion() {
        if (!AuthController::isAdmin()) {
            header("Location: index.php?action=dashboard&msg=sin_permisos");
            exit();
        }
        
        require_once 'config/helpers.php';
        $token = $_POST['csrf_token'] ?? '';
        if (!validate_csrf_token($token)) {
            header("Location: index.php?action=importar_nomina&msg=csrf_error");
            exit();
        }

        if (empty($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
            header("Location: index.php?action=importar_nomina&msg=upload_error");
            exit();
        }

        $periodo = trim($_POST['periodo'] ?? date('Y-m'));
        $tmp_file = $_FILES['excel_file']['tmp_name'];
        $file_ext = strtolower(pathinfo($_FILES['excel_file']['name'], PATHINFO_EXTENSION));

        try {
            error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
            
            if ($file_ext === 'csv') {
                $datos_importados = $this->procesarCSV($tmp_file);
            } else {
                // Aquí ya no fallará porque IOFactory está importado arriba
                $datos_importados = $this->procesarExcel($tmp_file);
            }
            
            if (empty($datos_importados)) {
                header("Location: index.php?action=importar_nomina&msg=sin_datos");
                exit();
            }

            $nominaModel = new Nomina($this->db);
            $resultado = $nominaModel->importarDatosNomina($datos_importados, $periodo);
            
            header("Location: index.php?action=nomina&periodo={$periodo}&msg=importado_exito");
            exit();

        } catch (Exception $e) {
            $_SESSION['error_importacion'] = $e->getMessage();
            header("Location: index.php?action=importar_nomina&msg=error_general");
            exit();
        }
    }

    private function procesarExcel($file_path) {
        $datos = [];
        // IOFactory ahora es reconocido gracias al 'use' al inicio del archivo
        $spreadsheet = IOFactory::load($file_path);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        $headers = [];
        $cabecera_detectada = false;

        foreach ($rows as $row) {
            $row = array_map(function($item) { return $item !== null ? trim($item) : ''; }, $row);

            if (!$cabecera_detectada) {
                foreach ($row as $index => $celda) {
                    $celda_clean = mb_strtolower($celda, 'UTF-8');
                    // Buscamos "CI" para saber que aquí empieza la tabla de la Gobernación
                    if ($celda_clean === 'ci' || $celda_clean === 'cedula') {
                        foreach ($row as $idx => $nombre_col) {
                            $headers[$idx] = $this->normalizarHeader($nombre_col);
                        }
                        $cabecera_detectada = true;
                        continue 2;
                    }
                }
                continue;
            }

            $fila_datos = [];
            foreach ($headers as $index => $key) {
                if (isset($row[$index]) && $row[$index] !== '') {
                    $fila_datos[$key] = $row[$index];
                }
            }

            if (!empty($fila_datos['dni_cedula'])) {
                $fila_datos['dni_cedula'] = preg_replace('/[^0-9]/', '', $fila_datos['dni_cedula']);
                $datos[] = $fila_datos;
            }
        }
        return $datos;
    }

    private function normalizarHeader($header) {
        $header = mb_strtolower(trim($header), 'UTF-8');
        $mapeo = [
            'ci' => 'dni_cedula',
            'cedula' => 'dni_cedula',
            'nombres' => 'nombre',
            'apellido' => 'apellido',
            'sueldo' => 'salario_base',
            'salario' => 'salario_base',
            'bono' => 'bonificaciones',
            'descuento' => 'descuentos'
        ];
        return $mapeo[$header] ?? $header;
    }

    private function combinarDatosNomina($datos_asistencia, $datos_complementarios) {
        $comp = [];
        foreach ($datos_complementarios as $c) { $comp[$c['dni_cedula']] = $c; }
        foreach ($datos_asistencia as &$emp) {
            $dni = $emp['dni_cedula'];
            $emp['salario_base'] = $comp[$dni]['salario_base'] ?? 0;
            $emp['bonificaciones'] = $comp[$dni]['bonificaciones'] ?? 0;
            $emp['descuentos'] = $comp[$dni]['descuentos'] ?? 0;
        }
        return $datos_asistencia;
    }
}