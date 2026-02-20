<?php include 'views/layout/header.php'; ?>

<div class="card shadow-sm border-0">
    <div class="card-body p-5">
        <div class="row mb-4">
            <div class="col-6">
                <h1 class="display-6 fw-bold">REPORTE MENSUAL</h1>
                <p class="text-muted">Periodo: <?= date('F Y') ?></p>
            </div>
            <div class="col-6 text-end">
                <a href="index.php?action=exportar&format=csv" class="btn btn-outline-secondary me-2 d-print-none"><i class="bi bi-file-earmark-csv"></i> Exportar CSV</a>
                <a href="index.php?action=exportar&format=xlsx" class="btn btn-outline-secondary me-2 d-print-none"><i class="bi bi-file-earmark-excel"></i> Exportar XLSX</a>
                <button onclick="window.print()" class="btn btn-outline-dark d-print-none">
                    <i class="bi bi-printer"></i> Imprimir Reporte
                </button>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Categoría de Personal</th>
                    <th class="text-center">Días Laborables</th>
                    <th class="text-center">Asistencias</th>
                    <th class="text-center">Faltas Justificadas</th>
                    <th class="text-center">% Eficiencia</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($tabla_resumen as $fila): ?>
                <tr>
                    <td><?= $fila['rol'] ?></td>
                    <td class="text-center"><?= $fila['dias'] ?></td>
                    <td class="text-center"><?= $fila['asistencias'] ?></td>
                    <td class="text-center"><?= $fila['justificadas'] ?></td>
                    <td class="text-center fw-bold text-primary"><?= $fila['eficiencia'] ?>%</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="mt-5">
            <p class="small text-muted">Este reporte fue generado automáticamente por el Sistema de Asistencia de la Fundación el <?= date('d/m/Y H:i') ?>.</p>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>