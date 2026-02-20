<?php
require_once 'models/Huella.php';
require_once 'models/Asistencia.php';

class HuellaController {
    private $db;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }

    // Mostrar formulario de enrolamiento de huella
    public function enrolar($id_personal) {
        require_once 'models/Personal.php';
        $personalModel = new Personal($this->db);
        $personal = $personalModel->obtenerPorId($id_personal);

        if(!$personal) {
            header("Location: index.php?action=admin_personal&msg=personal_no_encontrado");
            exit();
        }

        extract(get_defined_vars());
        include 'views/huella/enrolar.php';
    }

    // Procesar enrolamiento de huella
    public function guardarHuella() {
        if($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=admin_personal");
            exit();
        }

        $id_personal = $_POST['id_personal'] ?? null;
        $template = $_POST['template'] ?? null; // En implementación real, vendría del dispositivo

        if(!$id_personal || !$template) {
            header("Location: index.php?action=enrolar_huella&id=" . $id_personal . "&msg=datos_incompletos");
            exit();
        }

        $huellaModel = new Huella($this->db);

        // Verificar si ya tiene huella registrada
        $huella_existente = $huellaModel->obtenerPorPersonal($id_personal);
        if($huella_existente) {
            // Actualizar
            $huellaModel->eliminar($id_personal);
        }

        if($huellaModel->registrar($id_personal, $template)) {
            header("Location: index.php?action=admin_personal&msg=huella_registrada");
        } else {
            header("Location: index.php?action=enrolar_huella&id=" . $id_personal . "&msg=error_registro");
        }
        exit();
    }

    // API endpoint para verificación biométrica
    public function verificar() {
        header('Content-Type: application/json');

        $template = $_POST['template'] ?? null;

        if(!$template) {
            echo json_encode(['success' => false, 'message' => 'Template no proporcionado']);
            exit();
        }

        $huellaModel = new Huella($this->db);
        $resultado = $huellaModel->verificar($template);

        if($resultado) {
            // Registrar asistencia automáticamente
            $this->registrarAsistenciaAutomatica($resultado['id_personal']);

            echo json_encode([
                'success' => true,
                'personal' => $resultado,
                'message' => 'Huella verificada. Asistencia registrada.'
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Huella no reconocida']);
        }
        exit();
    }

    // Registrar asistencia automática al verificar huella
    private function registrarAsistenciaAutomatica($id_personal) {
        $asistenciaModel = new Asistencia($this->db);
        $fecha = date('Y-m-d');
        $hora = date('H:i:s');

        // Verificar si ya tiene registro para hoy
        $registro_existente = $asistenciaModel->obtenerPorFechaPersonal($fecha, $id_personal);

        if($registro_existente) {
            // Si no tiene hora de entrada, registrarla
            if(!$registro_existente['hora_entrada']) {
                $asistenciaModel->actualizarHoras($registro_existente['id'], $hora, null, 'Presente');
            } elseif(!$registro_existente['hora_salida']) {
                // Si ya tiene entrada, registrar salida
                $asistenciaModel->actualizarHoras($registro_existente['id'], null, $hora, 'Presente');
            }
        } else {
            // Nuevo registro
            $asistenciaModel->registrar($id_personal, $fecha, 'Presente', $hora, null, 'Marcado por huella');
        }
    }
}
?>