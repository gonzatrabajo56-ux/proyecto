<?php
require_once 'vendor/autoload.php';
require_once 'controllers/NominaController.php';

// Instanciar controlador con null (no se usa DB en procesarExcel)
$controller = new NominaController(null);
$method = new ReflectionMethod('NominaController', 'procesarExcel');
$method->setAccessible(true);

$path = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'CARACTERIZACIÓN ENERO 2026.xlsx';
try {
    $datos = $method->invoke($controller, $path);
    echo "Filas detectadas: " . count($datos) . "\n";
    echo "Primeras 5 filas:\n";
    for ($i=0; $i<min(5, count($datos)); $i++) {
        print_r($datos[$i]);
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>