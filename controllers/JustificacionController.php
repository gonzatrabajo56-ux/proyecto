<?php
require_once 'models/Justificacion.php';
require_once 'models/Personal.php';

class JustificacionController {
    private $db;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }

    public function nueva() {
        // Cargar lista de personal para el select
        $personalModel = new Personal($this->db);
        $personal = $personalModel->leerTodos();
        
        // Muestra el formulario para cargar un certificado médico o permiso
        include 'views/justificaciones/nueva.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validar CSRF
            require_once 'config/helpers.php';
            $token = $_POST['csrf_token'] ?? '';
            if (!validate_csrf_token($token)) {
                header("Location: index.php?action=nueva_justificacion&msg=csrf_error");
                exit();
            }

            $id_personal = (int)($_POST['id_personal'] ?? 0);
            $fecha_inicio = $_POST['fecha_inicio'] ?? '';
            $fecha_fin = $_POST['fecha_fin'] ?? '';
            $motivo = trim($_POST['motivo'] ?? '');

            if ($id_personal <= 0 || empty($fecha_inicio) || empty($fecha_fin) || empty($motivo)) {
                header("Location: index.php?action=nueva_justificacion&msg=campos_vacios");
                exit();
            }

            $modelo = new Justificacion($this->db);
            if ($modelo->crear($id_personal, $fecha_inicio, $fecha_fin, $motivo)) {
                header("Location: index.php?action=dashboard&msg=justificado");
                exit();
            } else {
                header("Location: index.php?action=nueva_justificacion&msg=error");
                exit();
            }
        }
    }
}
