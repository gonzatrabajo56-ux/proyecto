<?php
require_once 'models/Personal.php';
require_once 'models/Rol.php';
require_once 'models/Audit.php';

class PersonalController {
    private $db;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }

    // Listar todo el personal para gestión administrativa
    public function administrar() {
        $personalModel = new Personal($this->db);

        // Parámetros de paginación y búsqueda desde GET
        $perPage = 10;
        $page = max(1, (int)($_GET['page'] ?? 1));
        $search = trim($_GET['q'] ?? '');
        $offset = ($page - 1) * $perPage;

        $personal = $personalModel->leerPaginado($perPage, $offset, $search);
        $total = $personalModel->contarTodos($search);

        // Variables usadas por la vista: $personal (PDOStatement), $total, $perPage, $page, $search
        include 'views/personal/admin_lista.php';
    }

    // Mostrar formulario para nuevo empleado
    public function crear() {
        $rolModel = new Rol($this->db);
        $roles = $rolModel->listar();
        include 'views/personal/formulario_crear.php';
    }

    // Mostrar formulario de importación CSV
    public function importar() {
        include 'views/personal/importar.php';
    }

    // Procesar archivo CSV subido
    public function procesarImport() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=importar_personal&msg=error");
            exit();
        }

        require_once 'config/helpers.php';
        $token = $_POST['csrf_token'] ?? '';
        if (!validate_csrf_token($token)) {
            header("Location: index.php?action=importar_personal&msg=csrf_error");
            exit();
        }

        if (empty($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            header("Location: index.php?action=importar_personal&msg=upload_error");
            exit();
        }

        $tmp = $_FILES['csv_file']['tmp_name'];
        $handle = fopen($tmp, 'r');
        if (!$handle) {
            header("Location: index.php?action=importar_personal&msg=read_error");
            exit();
        }

        $personalModel = new Personal($this->db);
        $row = 0;
        $inserted = 0;
        while (($data = fgetcsv($handle, 1000, ',')) !== false) {
            $row++;
            // Esperamos columnas: nombre, apellido, dni_cedula, id_rol, fecha_ingreso
            if ($row == 1) {
                // Omitir header si detectado (simple heurística)
                $header = array_map('strtolower', $data);
                if (in_array('nombre', $header) && in_array('apellido', $header)) {
                    continue;
                }
            }
            // Normalizar
            $nombre = trim($data[0] ?? '');
            $apellido = trim($data[1] ?? '');
            $dni = trim($data[2] ?? '');
            $id_rol = (int)($data[3] ?? 3);
            $fecha = $data[4] ?? date('Y-m-d');

            if ($nombre === '' || $apellido === '') continue;

            $rowData = ['nombre'=>$nombre,'apellido'=>$apellido,'dni_cedula'=>$dni,'id_rol'=>$id_rol,'fecha_ingreso'=>$fecha];
            if ($personalModel->crear($rowData)) {
                $inserted++;
            }
        }
        fclose($handle);
        header("Location: index.php?action=admin_personal&msg=imported_".$inserted);
        exit();
    }

    // Guardar el nuevo empleado en la DB
    public function insertar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validar CSRF
            require_once 'config/helpers.php';
            $token = $_POST['csrf_token'] ?? '';
            if (!validate_csrf_token($token)) {
                header("Location: index.php?action=admin_personal&msg=csrf_error");
                exit();
            }

            $personalModel = new Personal($this->db);
            // Validar campos mínimos
            $data = [];
            $data['nombre'] = trim($_POST['nombre'] ?? '');
            $data['apellido'] = trim($_POST['apellido'] ?? '');
            $data['dni_cedula'] = trim($_POST['dni_cedula'] ?? '');
            $data['id_rol'] = (int)($_POST['id_rol'] ?? 0);
            $data['fecha_ingreso'] = $_POST['fecha_ingreso'] ?? null;

            if ($personalModel->crear($data)) {
                // Registrar auditoría si es posible
                if (class_exists('Audit')) {
                    $audit = new Audit($this->db);
                    $audit->log('system', 'create', 'personal', null, $data);
                }
                header("Location: index.php?action=admin_personal&msg=usuario_creado");
                exit();
            } else {
                header("Location: index.php?action=admin_personal&msg=error_crear");
                exit();
            }
        }
    }
    public function perfil($id = null) {
        // Usar parámetro o fallback a GET
        $id = $id ?? ($_GET['id'] ?? null);
        
        if (empty($id)) {
            header("Location: index.php?action=admin_personal");
            exit();
        }
        
        $id = (int)$id;
        $personalModel = new Personal($this->db);
        $persona = $personalModel->obtenerPorId($id);
        
        if ($persona) {
            // Cargar roles para el select
            $rolModel = new Rol($this->db);
            $roles = $rolModel->listar();
            
            include 'views/personal/editar.php';
        } else {
            header("Location: index.php?action=admin_personal&msg=no_encontrado");
            exit();
        }
    }

    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once 'config/helpers.php';
            $token = $_POST['csrf_token'] ?? '';
            if (!validate_csrf_token($token)) {
                header("Location: index.php?action=admin_personal&msg=csrf_error");
                exit();
            }

            $personalModel = new Personal($this->db);

            // Recogemos y validamos los datos del formulario
            $id = (int)($_POST['id'] ?? 0);
            $nombre = trim($_POST['nombre'] ?? '');
            $apellido = trim($_POST['apellido'] ?? '');
            $cedula = trim($_POST['dni_cedula'] ?? '');
            $rol = (int)($_POST['id_rol'] ?? 0);
            $fecha = $_POST['fecha_ingreso'] ?? null;

            // Llamamos al modelo para actualizar
            if ($personalModel->modificar($id, $nombre, $apellido, $cedula, $rol, $fecha)) {
                if (class_exists('Audit')) {
                    $audit = new Audit($this->db);
                    $audit->log('system', 'update', 'personal', $id, ['nombre'=>$nombre,'apellido'=>$apellido,'dni'=>$cedula,'id_rol'=>$rol]);
                }
                header("Location: index.php?action=admin_personal&msg=editado");
                exit();
            } else {
                header("Location: index.php?action=admin_personal&msg=error_editar");
                exit();
            }
        }
    }

    public function eliminar() {
        // Requerir POST para eliminar y validar CSRF
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once 'config/helpers.php';
            $token = $_POST['csrf_token'] ?? '';
            if (!validate_csrf_token($token)) {
                header("Location: index.php?action=admin_personal&msg=csrf_error");
                exit();
            }

            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $personalModel = new Personal($this->db);
                if ($personalModel->eliminar($id)) {
                    if (class_exists('Audit')) {
                        $audit = new Audit($this->db);
                        $audit->log('system', 'delete', 'personal', $id, null);
                    }
                    header("Location: index.php?action=admin_personal&msg=ok");
                    exit();
                }
            }
        }
        header("Location: index.php?action=admin_personal&msg=error");
        exit();
    }
}
