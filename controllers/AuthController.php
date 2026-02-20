<?php
require_once 'models/User.php';

class AuthController {
    private $db;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }

    // Mostrar formulario de login
    public function login() {
        // Si ya está logueado, redirigir
        if (isset($_SESSION['user_id'])) {
            header("Location: index.php?action=dashboard");
            exit();
        }
        include 'views/auth/login.php';
    }

    // Procesar login
    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once 'config/helpers.php';
            $token = $_POST['csrf_token'] ?? '';
            if (!validate_csrf_token($token)) {
                header("Location: index.php?action=login&msg=csrf_error");
                exit();
            }

            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($username) || empty($password)) {
                header("Location: index.php?action=login&msg=empty_fields");
                exit();
            }

            $userModel = new User($this->db);
            $user = $userModel->authenticate($username, $password);

            if ($user) {
                // Iniciar sesión
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['is_admin'] = $user['is_admin'];
                $_SESSION['email'] = $user['email'];

                header("Location: index.php?action=dashboard&msg=login_success");
                exit();
            } else {
                header("Location: index.php?action=login&msg=invalid_credentials");
                exit();
            }
        }
    }

    // Logout
    public function logout() {
        session_destroy();
        header("Location: index.php?action=login&msg=logout");
        exit();
    }

    // Verificar si está logueado
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Verificar si es admin
    public static function isAdmin() {
        return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
    }

    // Obtener usuario actual
    public static function getCurrentUser() {
        if (self::isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'email' => $_SESSION['email'],
                'is_admin' => $_SESSION['is_admin']
            ];
        }
        return null;
    }
}
?>