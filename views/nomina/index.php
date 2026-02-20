<?php include 'views/layout/header.php'; ?>

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Gestión de Nómina</h6>
            <div class="d-flex gap-2">
                <a href="index.php?action=exportar_nomina&periodo=<?= e($periodo ?? date('Y-m')) ?>" class="btn btn-success btn-sm">
                    <i class="bi bi-download"></i> Exportar Excel
                </a>
                <a href="index.php?action=importar_nomina" class="btn btn-primary btn-sm">
                    <i class="bi bi-upload"></i> Importar Datos
                </a>
                <a href="index.php?action=descargar_plantilla_nomina" class="btn btn-info btn-sm">
                    <i class="bi bi-file-earmark-spreadsheet"></i> Plantilla
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- Filtro de período -->
            <div class="mb-3">
                <form method="get" action="index.php" class="row g-2 align-items-end">
                    <input type="hidden" name="action" value="nomina">
                    <div class="col-md-3">
                        <label class="form-label">Período</label>
                        <input type="month" name="periodo" value="<?= e($periodo ?? date('Y-m')) ?>" class="form-control" onchange="this.form.submit()">
                    </div>
                </form>
            </div>

            <!-- Mensajes -->
            <?php if(isset($_GET['msg'])): ?>
                <div class="alert alert-<?= strpos($_GET['msg'], 'error') !== false ? 'danger' : 'success' ?> alert-dismissible fade show" role="alert">
                    <?php
                    $mensajes = [
                        'importado' => 'Datos importados correctamente',
                        'error_importacion' => 'Error al importar datos',
                        'error_general' => 'Error general en la operación'
                    ];
                    $msg_key = explode('_', $_GET['msg'])[0];
                    echo $mensajes[$msg_key] ?? 'Operación completada';
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Tabla de nómina -->
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th>DNI/Cédula</th>
                            <th>Apellido</th>
                            <th>Nombre</th>
                            <th>Rol</th>
                            <th>Fecha Ingreso</th>
                            <th>Días Hábiles</th>
                            <th>Días Presentes</th>
                            <th>Ausencias</th>
                            <th>Tardanzas</th>
                            <th>Justificados</th>
                            <th>Horas Totales</th>
                            <th>% Asistencia</th>
                            <th>Salario Base</th>
                            <th>Bonificaciones</th>
                            <th>Descuentos</th>
                            <th>Total Neto</th>
                            <th>Observaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($nomina_completa)): ?>
                            <tr>
                                <td colspan="17" class="text-center py-4">
                                    <i class="bi bi-info-circle text-muted"></i>
                                    No hay datos de nómina para el período seleccionado
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($nomina_completa as $empleado): ?>
                                <tr>
                                    <td><?= e($empleado['dni_cedula']) ?></td>
                                    <td><?= e($empleado['apellido']) ?></td>
                                    <td><?= e($empleado['nombre']) ?></td>
                                    <td><?= e($empleado['nombre_rol']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($empleado['fecha_ingreso'])) ?></td>
                                    <td class="text-center"><?= (int)$empleado['dias_habiles_periodo'] ?></td>
                                    <td class="text-center"><?= (int)$empleado['dias_presentes'] ?></td>
                                    <td class="text-center"><?= (int)$empleado['dias_ausentes'] ?></td>
                                    <td class="text-center"><?= (int)$empleado['dias_tardanza'] ?></td>
                                    <td class="text-center"><?= (int)$empleado['dias_justificados'] ?></td>
                                    <td class="text-center"><?= number_format($empleado['total_horas_trabajadas'], 2) ?>h</td>
                                    <td class="text-center">
                                        <span class="badge bg-<?= $empleado['porcentaje_asistencia'] >= 90 ? 'success' : ($empleado['porcentaje_asistencia'] >= 75 ? 'warning' : 'danger') ?>">
                                            <?= number_format($empleado['porcentaje_asistencia'], 1) ?>%
                                        </span>
                                    </td>
                                    <td class="text-end">$<?= number_format($empleado['salario_base'] ?? 0, 2) ?></td>
                                    <td class="text-end">$<?= number_format($empleado['bonificaciones'] ?? 0, 2) ?></td>
                                    <td class="text-end">$<?= number_format($empleado['descuentos'] ?? 0, 2) ?></td>
                                    <td class="text-end fw-bold">
                                        $<?= number_format(($empleado['salario_base'] ?? 0) + ($empleado['bonificaciones'] ?? 0) - ($empleado['descuentos'] ?? 0), 2) ?>
                                    </td>
                                    <td><?= e($empleado['observaciones'] ?? '') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Resumen -->
            <?php if(!empty($nomina_completa)): ?>
                <div class="row mt-4">
                    <div class="col-md-3">
                        <div class="card border-left-primary">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Empleados</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= count($nomina_completa) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-success">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">% Asistencia Promedio</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= count($nomina_completa) > 0 ? number_format(array_sum(array_column($nomina_completa, 'porcentaje_asistencia')) / count($nomina_completa), 1) : 0 ?>%
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-info">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Salarios</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    $<?= number_format(array_sum(array_column($nomina_completa, 'salario_base')), 2) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-warning">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Neto</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    $<?= number_format(array_sum(array_map(function($emp) {
                                        return ($emp['salario_base'] ?? 0) + ($emp['bonificaciones'] ?? 0) - ($emp['descuentos'] ?? 0);
                                    }, $nomina_completa)), 2) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>