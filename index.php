<?php
require_once 'vendor/autoload.php';
// Iniciar sesión para CSRF / autenticación
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Configuración de errores según entorno (por defecto 'development')
$appEnv = getenv('APP_ENV') ?: 'development';
if ($appEnv === 'development') {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    // En producción, ocultar errores en pantalla pero registrarlos
    ini_set('display_errors', 0);
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
}

// 2. Importación de la Base de Datos y Controladores
// Cargar autoload de Composer si existe (para phpdotenv, libs opcionales)
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

require_once 'config/Database.php';
require_once 'config/helpers.php';

// Si phpdotenv está disponible, cargar variables de entorno desde .env
if (class_exists('Dotenv\Dotenv')) {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->safeLoad();
}
require_once 'controllers/AuthController.php';
require_once 'controllers/AsistenciaController.php';
require_once 'controllers/ReporteController.php';
require_once 'controllers/PersonalController.php';
require_once 'controllers/JustificacionController.php';
require_once 'controllers/HuellaController.php';
require_once 'controllers/NominaController.php';

// 3. Inicializar conexión a la DB
$database = new Database();
$db = $database->getConnection();

// 4. Capturar la acción de la URL
$action = $_GET['action'] ?? 'dashboard';

// 5. Verificar autenticación
$authController = new AuthController($db);
if (!AuthController::isLoggedIn() && !in_array($action, ['login', 'authenticate'])) {
    header("Location: index.php?action=login");
    exit();
}

// 6. Enrutador Dinámico
switch ($action) {

    // --- MÓDULO: AUTENTICACIÓN ---
    case 'login':
    case 'authenticate':
    case 'logout':
        if ($action == 'login') $authController->login();
        elseif ($action == 'authenticate') $authController->authenticate();
        elseif ($action == 'logout') $authController->logout();
        break;

    // --- MÓDULO: ASISTENCIA ---
    case 'index':
    case 'guardar':
    case 'historial':
    case 'editar_asistencia':
    case 'actualizar_registro':
        $controller = new AsistenciaController($db);
        if ($action == 'index') $controller->index();
        elseif ($action == 'guardar') $controller->guardar();
        elseif ($action == 'historial') $controller->historial();
        elseif ($action == 'editar_asistencia') $controller->editar($_GET['id']);
        else $controller->actualizar();
        break;

    // --- MÓDULO: REPORTES E INDICADORES ---
    case 'dashboard':
    case 'exportar':
    case 'reportes_json':
        $controller = new ReporteController($db);
        if ($action == 'dashboard') $controller->dashboard();
        elseif ($action == 'exportar') $controller->exportar();
        elseif ($action == 'reportes_json') $controller->jsonData();
        break;

    // --- MÓDULO: GESTIÓN DE PERSONAL ---
    case 'admin_personal':
    case 'nuevo_personal':
    case 'insertar_personal':
    case 'editar_personal':
    case 'actualizar_personal': // Agregado aquí
    case 'eliminar_personal':   // Agregado aquí
    case 'importar_personal':
    case 'procesar_importar_personal':
        if (!AuthController::isAdmin()) {
            http_response_code(403);
            include 'views/layout/header.php';
            echo "<div class='text-center mt-5'><h1>Acceso Denegado</h1><p>No tienes permisos para acceder a esta sección.</p><a href='index.php?action=dashboard' class='btn btn-primary'>Volver</a></div>";
            include 'views/layout/footer.php';
            break;
        }
        $controller = new PersonalController($db);
        
        if ($action == 'admin_personal') $controller->administrar();
        elseif ($action == 'nuevo_personal') $controller->crear();
        elseif ($action == 'insertar_personal') $controller->insertar();
        elseif ($action == 'editar_personal') $controller->perfil($_GET['id'] ?? null);
        elseif ($action == 'actualizar_personal') $controller->actualizar();
        elseif ($action == 'eliminar_personal') $controller->eliminar();
        elseif ($action == 'importar_personal') $controller->importar();
        elseif ($action == 'procesar_importar_personal') $controller->procesarImport();
        break;

    // --- MÓDULO: JUSTIFICACIONES ---
    case 'nueva_justificacion': 
    case 'guardar_justificacion':
        $controller = new JustificacionController($db);
        if ($action == 'nueva_justificacion') $controller->nueva();
        else $controller->guardar();
        break;

    // --- MÓDULO: NÓMINA ---
    case 'nomina':
    case 'exportar_nomina':
    case 'importar_nomina':
    case 'procesar_importar_nomina':
    case 'descargar_plantilla_nomina':
        $controller = new NominaController($db);
        if ($action == 'nomina') $controller->index();
        elseif ($action == 'exportar_nomina') $controller->exportar();
        elseif ($action == 'importar_nomina') $controller->importar();
        elseif ($action == 'procesar_importar_nomina') $controller->procesarImportacion();
        elseif ($action == 'descargar_plantilla_nomina') $controller->descargarPlantilla();
        break;

    // --- MÓDULO: HUELLAS DIGITALES ---
    case 'enrolar_huella':
    case 'guardar_huella':
    case 'verificar_huella':
        $controller = new HuellaController($db);
        if ($action == 'enrolar_huella') $controller->enrolar($_GET['id']);
        elseif ($action == 'guardar_huella') $controller->guardarHuella();
        elseif ($action == 'verificar_huella') $controller->verificar();
        break;

    // --- ERROR 404 ---
    default:
        http_response_code(404);
        include 'views/layout/header.php';
        echo "<div class='text-center mt-5'>
                <i class='bi bi-exclamation-octagon text-danger' style='font-size: 4rem;'></i>
                <h1 class='display-4'>404</h1>
                <p class='lead'>Lo sentimos, la página que buscas no existe en el sistema.</p>
                <a href='index.php' class='btn btn-primary'>Regresar al Inicio</a>
              </div>";
        include 'views/layout/footer.php';
        break;
}