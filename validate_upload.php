<?php
require_once 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$uploadsDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
$filename = $argv[1] ?? null;
$headerRowNum = isset($argv[2]) ? intval($argv[2]) : 1; // 1-based index

if (!$filename) {
    // tomar primer archivo en uploads
    $files = array_values(array_filter(scandir($uploadsDir), function($f) {
        return !in_array($f, ['.', '..']);
    }));
    if (empty($files)) {
        echo json_encode(['success' => false, 'error' => 'No hay archivos en uploads']);
        exit(0);
    }
    $filename = $files[0];
}

$path = $uploadsDir . $filename;
if (!file_exists($path)) {
    echo json_encode(['success' => false, 'error' => 'Archivo no encontrado: ' . $filename]);
    exit(0);
}

try {
    if (!class_exists('PhpOffice\\PhpSpreadsheet\\IOFactory')) {
        echo json_encode(['success' => false, 'error' => 'PhpSpreadsheet no disponible']);
        exit(0);
    }

    $spreadsheet = IOFactory::load($path);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray(null, true, true, true);

    if (empty($rows)) {
        echo json_encode(['success' => false, 'error' => 'Archivo vacío']);
        exit(0);
    }

    // Obtener headers desde la fila indicada (1-based)
    $rowsIndexed = array_values($rows);
    $totalRows = count($rowsIndexed);
    if ($headerRowNum < 1) $headerRowNum = 1;
    if ($headerRowNum > $totalRows) $headerRowNum = 1;

    $headerIndexZero = $headerRowNum - 1;
    $headerRow = $rowsIndexed[$headerIndexZero];
    $headers = [];
    $colLetters = array_keys($headerRow);
    foreach ($headerRow as $col => $val) {
        $h = $val === null ? '' : trim(mb_strtolower($val));
        $headers[] = $h;
    }

    // Mapeo heurístico a claves internas
    $mapCandidates = [
        'dni_cedula' => ['dni','dni_cedula','ci','cedula','dni/cedula','dni/cédula'],
        'nombre' => ['nombre','nombres','nombre(s)'],
        'apellido' => ['apellido','apellidos'],
        'salario_base' => ['salario','salario_base','sueldo'],
        'bonificaciones' => ['bonificacion','bonificaciones','bonus'],
        'descuentos' => ['descuento','descuentos'],
        'observaciones' => ['observacion','observaciones','nota','notas']
    ];

    $mapping = [];
    foreach ($headers as $idx => $h) {
        $found = null;
        $normalized = str_replace([" ","-","_"] , '', $h);
        foreach ($mapCandidates as $key => $variants) {
            foreach ($variants as $v) {
                if ($v === '') continue;
                if (str_replace([" ","-","_"] , '', mb_strtolower($v)) === $normalized) {
                    $found = $key;
                    break 2;
                }
            }
        }
        $mapping[$idx] = $found ?? null;
    }

    // obtener primeras 10 filas de muestra (después del headerRowNum)
    $sample = [];
    $i = 0;
    for ($r = $headerIndexZero + 1; $r < $totalRows && $i < 10; $r++, $i++) {
        $row = $rowsIndexed[$r];
        $rowAssoc = [];
        $j = 0;
        foreach ($row as $col => $val) {
            $key = $mapping[$j] ?? null;
            $rowAssoc[$key ?? ("col_".$j)] = $val;
            $j++;
        }
        $sample[] = $rowAssoc;
    }

    echo json_encode([
        'success' => true,
        'file' => $filename,
        'header_row' => $headerRowNum,
        'raw_headers' => $headers,
        'mapping' => $mapping,
        'mapped_keys' => array_values(array_unique(array_filter($mapping))),
        'sample_rows_mapped' => $sample
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

?>