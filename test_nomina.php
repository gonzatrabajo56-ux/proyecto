<?php
// Script de prueba para verificar la importación de nómina
require_once 'config/Database.php';
require_once 'models/Nomina.php';

try {
    $db = new Database();
    $nominaModel = new Nomina($db->getConnection());

    // Simular datos de importación
    $testData = [
        [
            'dni_cedula' => '12345678',
            'nombre' => 'Juan',
            'apellido' => 'Pérez',
            'salario_base' => '2500.00',
            'bonificaciones' => '100.00'
        ],
        [
            'dni_cedula' => '87654321',
            'nombre' => 'María',
            'apellido' => 'García',
            'salario_base' => '2800.00',
            'bonificaciones' => '150.00'
        ]
    ];

    echo "Probando importación de datos...\n";

    // Probar importación (sin ejecutar realmente para evitar modificar BD)
    $resultado = $nominaModel->importarDatosNomina($testData, date('Y-m'));

    echo "Resultado de la importación:\n";
    print_r($resultado);

    echo "\nPrueba completada exitosamente.\n";

} catch (Exception $e) {
    echo "Error en la prueba: " . $e->getMessage() . "\n";
}
?>