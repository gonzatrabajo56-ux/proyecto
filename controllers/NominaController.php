<?php
require_once 'models/Nomina.php';

// Importación de librerías de PhpSpreadsheet
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class NominaController {
    private $db;
    
    public function __construct($db_connection) {
        $this->db = $db_connection;
    }
    
    /**
     * Muestra la tabla de nómina principal
     */
    public function index() {
        $mes_actual = date('m');
        $anio_actual = date('Y');
        $periodo_default = "{$anio_actual}-{$mes_actual}";
        $periodo = $_GET['periodo'] ?? $periodo_default;
        
        list($anio, $mes) = explode('-', $periodo);
        $fecha_inicio = "{$anio}-{$mes}-01";
        $fecha_fin = date('Y-m-t', strtotime($fecha_inicio));
        
        $nominaModel = new Nomina($this->db);
        // Obtener datos de asistencia desde la base de datos
        $datos_asistencia = $nominaModel->obtenerNominaDetallada($fecha_inicio, $fecha_fin);
        
        // Obtener montos (sueldos/bonos) importados previamente
        $datos_complementarios = $nominaModel->obtenerDatosComplementarios($periodo);
        
        // Combinar ambos datos
        $nomina_completa = $this->combinarDatosNomina($datos_asistencia, $datos_complementarios);
        
        include 'views/nomina/index.php';
    }

    /**
     * Muestra la vista de importación
     */
    public function importar() {
                        if (!AuthController::isAdmin()) {
                            header("Location: index.php?action=dashboard&msg=sin_permisos");
                            exit();
                        }
                        include 'views/nomina/importar.php';
                    }

                /**
                 * Procesa el archivo subido (Excel o CSV)
                 */
    public function procesarImportacion() {
    // ... (código previo de validación de archivos)
    
    try {
        // ... (procesamiento de Excel/CSV)

        $nominaModel = new Nomina($this->db);
        $resultado = $nominaModel->importarDatosNomina($datos_importados, $periodo);
        
        if ($resultado['success']) {
            // Guardamos los errores menores (ej: cédulas no encontradas) en la sesión
            if (!empty($resultado['errores'])) {
                $_SESSION['errores_importacion'] = $resultado['errores'];
            }
            header("Location: index.php?action=nomina&periodo={$periodo}&msg=importado_exito");
        } else {
            $_SESSION['error_importacion'] = $resultado['mensaje'] ?? 'No se procesó ningún dato válido.';
            header("Location: index.php?action=importar_nomina&msg=error_importacion");
        }
        exit();

    } catch (Exception $e) {
        $_SESSION['error_importacion'] = $e->getMessage();
        header("Location: index.php?action=importar_nomina&msg=error_general");
        exit();
    }
}

    private function procesarCSV($file_path) {
        $datos = [];
        ini_set('auto_detect_line_endings', true);
        $handle = fopen($file_path, 'r');
        $headers = [];
        $cabecera_encontrada = false;
        
        while (($row = fgetcsv($handle, 0, ",")) !== FALSE) {
            $row = array_map('trim', $row);
            if (!$cabecera_encontrada) {
                foreach ($row as $index => $celda) {
                    $celda_limpia = mb_strtolower($celda, 'UTF-8');
                    if ($celda_limpia === 'ci' || $celda_limpia === 'cedula') {
                        foreach ($row as $idx => $nombre_col) { $headers[$idx] = $this->normalizarHeader($nombre_col); }
                        $cabecera_encontrada = true;
                        continue 2;
                    }
                }
                continue;
            }
            $fila_datos = [];
            foreach ($headers as $index => $key) {
                if (isset($row[$index])) {
                    $fila_datos[$key] = in_array($key, ['salario_base', 'bonificaciones', 'descuentos']) 
                                        ? $this->parseNumber($row[$index]) : $row[$index];
                }
            }
            if (!empty($fila_datos['dni_cedula'])) {
                $fila_datos['dni_cedula'] = preg_replace('/[^0-9]/', '', $fila_datos['dni_cedula']);
                $datos[] = $fila_datos;
            }
        }
        fclose($handle);
        return $datos;
    }

    private function normalizarHeader($header) {
        $header = mb_strtolower(trim($header), 'UTF-8');
        $mapeo = [
            'ci' => 'dni_cedula',
            'cedula' => 'dni_cedula',
            'nombres' => 'nombre',
            'apellido' => 'apellido',
            // Si el excel no tiene estas columnas, dales un nombre por defecto
            'sueldo' => 'salario_base',
            'salario base' => 'salario_base',
            'bono' => 'bonificaciones',
            'descuento' => 'descuentos'
        ];
        return $mapeo[$header] ?? $header;
    }

    private function combinarDatosNomina($datos_asistencia, $datos_complementarios) {
        $comp = [];
        foreach ($datos_complementarios as $c) {
            $dni = preg_replace('/[^0-9]/', '', $c['dni_cedula']);
            $comp[$dni] = $c;
        }
        foreach ($datos_asistencia as &$emp) {
            $dni_emp = $emp['dni_cedula'];
            $emp['salario_base'] = $comp[$dni_emp]['salario_base'] ?? 0;
            $emp['bonificaciones'] = $comp[$dni_emp]['bonificaciones'] ?? 0;
            $emp['descuentos'] = $comp[$dni_emp]['descuentos'] ?? 0;
            $emp['observaciones'] = $comp[$dni_emp]['observaciones'] ?? '';
        }
        return $datos_asistencia;
    }

    private function parseNumber($valor) {
        $valor = str_replace(['.', ','], ['', '.'], $valor);
        return (float) $valor;
    }
}