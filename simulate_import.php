<?php
require_once 'vendor/autoload.php';
require_once 'config/Database.php';
require_once 'controllers/NominaController.php';

$db = new Database();
$conn = $db->getConnection();
$controller = new NominaController($conn);
$rm = new ReflectionMethod('NominaController', 'procesarExcel');
$rm->setAccessible(true);
$path = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'CARACTERIZACIÓN ENERO 2026.xlsx';
try {
    $datos = $rm->invoke($controller, $path);
    $total = count($datos);
    $found = 0;
    $missing = 0;
    $missingList = [];
    foreach ($datos as $d) {
        $dni = $d['dni_cedula'] ?? '';
        if (empty($dni)) continue;
        $stmt = $conn->prepare("SELECT id, dni_cedula, nombre, apellido FROM personal WHERE REPLACE(dni_cedula, ',', '') = :dni LIMIT 1");
        $stmt->bindParam(':dni', $dni);
        $stmt->execute();
        $p = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($p) {
            $found++;
        } else {
            $missing++;
            $missingList[] = $dni;
        }
    }

    echo "Total filas parseadas: $total\n";
    echo "Encontrados en personal: $found\n";
    echo "No encontrados: $missing\n";
    if ($missing > 0) {
        echo "Ejemplos de DNIs no encontrados (primeros 20):\n";
        $ex = array_slice($missingList, 0, 20);
        foreach ($ex as $e) echo " - $e\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>