<?php
require_once 'config/Database.php';

try {
    $db = new Database();
    $conn = $db->getConnection();

    echo 'Eliminando duplicados existentes...' . PHP_EOL;

    // Primero, hacer backup de los datos más recientes para cada empleado por fecha
    echo 'Creando backup...' . PHP_EOL;
    $conn->exec('CREATE TABLE IF NOT EXISTS asistencia_backup AS
        SELECT a.* FROM asistencia a
        INNER JOIN (
            SELECT id_personal, fecha, MAX(id) as max_id
            FROM asistencia
            GROUP BY id_personal, fecha
        ) b ON a.id = b.max_id');

    // Eliminar duplicados, dejando solo el registro más reciente por empleado y fecha
    echo 'Eliminando duplicados...' . PHP_EOL;
    $conn->exec('DELETE a FROM asistencia a
        LEFT JOIN (
            SELECT id_personal, fecha, MAX(id) as max_id
            FROM asistencia
            GROUP BY id_personal, fecha
        ) b ON a.id = b.max_id
        WHERE b.max_id IS NULL');

    echo 'Duplicados eliminados.' . PHP_EOL;

    // Verificar que ya no hay duplicados
    $stmt = $conn->prepare('SELECT id_personal, COUNT(*) as cantidad FROM asistencia WHERE fecha = ? GROUP BY id_personal HAVING cantidad > 1');
    $stmt->execute([date('Y-m-d')]);
    $duplicados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($duplicados)) {
        echo 'No hay duplicados restantes.' . PHP_EOL;
    } else {
        echo 'Aún hay duplicados:' . PHP_EOL;
        foreach ($duplicados as $dup) {
            echo 'ID Personal: ' . $dup['id_personal'] . ', Registros: ' . $dup['cantidad'] . PHP_EOL;
        }
    }

    $stmt = $conn->query('SELECT COUNT(*) as total FROM asistencia WHERE fecha = \'' . date('Y-m-d') . '\'');
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo 'Total registros para hoy: ' . $row['total'] . PHP_EOL;

} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}
?>