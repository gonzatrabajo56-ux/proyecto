<?php
require_once 'models/Personal.php';
require_once 'models/Asistencia.php';
require_once 'models/Reporte.php';

class AsistenciaController {
    private $db;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }

    // Muestra la lista para pasar asistencia
    public function index() {
        $personalModel = new Personal($this->db);
        $reporteModel = new Reporte($this->db);
        // Filtros desde GET: fecha, rol, búsqueda
        $fecha = $_GET['fecha'] ?? date('Y-m-d');
        $role = isset($_GET['role']) && $_GET['role'] !== '' ? (int)$_GET['role'] : null;
        $q = trim($_GET['q'] ?? '');

        $personal = $personalModel->listarParaFecha($fecha, $role, $q)->fetchAll(PDO::FETCH_ASSOC);
        // Obtener KPI para la fecha seleccionada
        $kpi_hoy = $reporteModel->getPorcentajeByDate($fecha) ?? 0;

        // Lista de roles para el filtro
        require_once 'models/Rol.php';
        $rolModel = new Rol($this->db);
        $roles = $rolModel->listar()->fetchAll(PDO::FETCH_ASSOC);

        // Extraer variables al scope global para la vista
        extract(get_defined_vars());

        include 'views/asistencia/lista.php';
    }

    // Procesa el guardado de la lista
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Validar CSRF
            require_once 'config/helpers.php';
            $token = $_POST['csrf_token'] ?? '';
            if (!validate_csrf_token($token)) {
                header("Location: index.php?action=index&msg=csrf_error");
                exit();
            }

            $asistenciaModel = new Asistencia($this->db);
            // Permitir que la fecha sea enviada desde el formulario (filtrado)
            $fecha = $_POST['fecha'] ?? date('Y-m-d');
            
            // Recibimos los datos del formulario
            $estados = $_POST['estado'] ?? []; // nuevo: estado explícito por fila
            $marcados = $_POST['asistencia'] ?? [];
            $entradas = $_POST['hora_entrada'] ?? [];
            $salidas = $_POST['hora_salida'] ?? [];
            $observaciones = $_POST['observaciones'] ?? [];
            $todos_ids = $_POST['todos_ids'] ?? [];

            if (!empty($todos_ids)) {
                foreach ($todos_ids as $id_personal) {
                    $texto_obs = isset($observaciones[$id_personal]) ? trim($observaciones[$id_personal]) : '';

                    // Priorizar el estado explícito enviado por select si existe
                    if (isset($estados[$id_personal]) && $estados[$id_personal] !== '') {
                        $estado = $estados[$id_personal];
                        // Si se marca Presente, tomamos horas; si no, las dejamos null
                        if ($estado === 'Presente') {
                            $hora_e = !empty($entradas[$id_personal]) ? $entradas[$id_personal] : null;
                            $hora_s = !empty($salidas[$id_personal]) ? $salidas[$id_personal] : null;
                        } else {
                            $hora_e = null;
                            $hora_s = null;
                        }
                    } else {
                        // Fallback: usar checkbox / observación para determinar estado
                        $esta_presente = isset($marcados[$id_personal]);
                        if ($esta_presente) {
                            $estado = 'Presente';
                            $hora_e = !empty($entradas[$id_personal]) ? $entradas[$id_personal] : null;
                            $hora_s = !empty($salidas[$id_personal]) ? $salidas[$id_personal] : null;
                        } else {
                            $estado = (!empty($texto_obs)) ? 'Justificado' : 'Ausente';
                            $hora_e = null;
                            $hora_s = null;
                        }
                    }
                    
                    // Llamamos al modelo pasando los 6 parámetros (incluyendo la observación)
                    $asistenciaModel->registrar(
                        $id_personal, 
                        $fecha, 
                        $estado, 
                        $hora_e, 
                        $hora_s, 
                        $texto_obs
                    );
                }
                // Redireccionamos con un mensaje de éxito
                header("Location: index.php?action=index&msg=ok");
                exit();
            }
        }
    }

    // Mostrar historial de asistencia por fecha
    public function historial() {
        $asistenciaModel = new Asistencia($this->db);
        
        $fecha = $_GET['fecha'] ?? date('Y-m-d');
        
        // Obtener registros del día
        $registros = $asistenciaModel->obtenerPorFecha($fecha);
        
        // Obtener conteos
        $conteos = $asistenciaModel->contarEstadosPorFecha($fecha);
        $total_presentes = $conteos['presentes'] ?? 0;
        $total_ausentes = $conteos['ausentes'] ?? 0;
        
        include 'views/asistencia/historial.php';
    }

    // Mostrar formulario de edición de un registro
    public function editar($id) {
        if (empty($id)) {
            header("Location: index.php?action=historial");
            exit();
        }
        
        $asistenciaModel = new Asistencia($this->db);
        $registro = $asistenciaModel->obtenerPorId((int)$id);
        
        if (!$registro) {
            header("Location: index.php?action=historial&msg=no_encontrado");
            exit();
        }
        
        include 'views/asistencia/editar.php';
    }

    // Procesar actualización de un registro
    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once 'config/helpers.php';
            $token = $_POST['csrf_token'] ?? '';
            if (!validate_csrf_token($token)) {
                header("Location: index.php?action=historial&msg=csrf_error");
                exit();
            }

            $id = (int)($_POST['id_asistencia'] ?? 0);
            $estado = $_POST['estado'] ?? 'Ausente';
            $hora_entrada = $_POST['hora_entrada'] ?? null;
            $hora_salida = $_POST['hora_salida'] ?? null;
            $observaciones = trim($_POST['observaciones'] ?? '');

            if ($id <= 0) {
                header("Location: index.php?action=historial&msg=error");
                exit();
            }

            $asistenciaModel = new Asistencia($this->db);
            if ($asistenciaModel->actualizar($id, $estado, $hora_entrada, $hora_salida, $observaciones)) {
                header("Location: index.php?action=historial&msg=actualizado");
                exit();
            } else {
                header("Location: index.php?action=historial&msg=error_actualizar");
                exit();
            }
        }
    }
}
