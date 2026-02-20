<?php
require_once 'config/helpers.php';
include 'views/layout/header.php';
?>

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Importar Datos de Nómina</h6>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <strong>Instrucciones:</strong>
                <ul class="mb-0">
                    <li>Descargue la plantilla CSV si no la tiene</li>
                    <li>Complete los datos salariales de los empleados</li>
                    <li>Seleccione el período correspondiente</li>
                    <li><strong>Formatos soportados: CSV, Excel (.xlsx, .xls)</strong></li>
                </ul>
            </div>

            <!-- Mensajes de error -->
            <?php if(isset($_GET['msg'])): ?>
                <div class="alert alert-<?= strpos($_GET['msg'], 'error') !== false || strpos($_GET['msg'], 'csrf') !== false ? 'danger' : 'warning' ?> alert-dismissible fade show" role="alert">
                    <?php
                    $mensajes = [
                        'csrf_error' => 'Error de validación de seguridad',
                        'upload_error' => 'Error al subir el archivo',
                        'formato_invalido' => 'Formato de archivo no válido. Use .xlsx, .xls o .csv',
                        'sin_datos' => 'El archivo no contiene datos válidos',
                        'error_importacion' => 'Error durante la importación',
                        'error_general' => 'Error general en la importación'
                    ];
                    echo $mensajes[$_GET['msg']] ?? 'Error desconocido';
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Errores de importación detallados -->
            <?php if(isset($_SESSION['errores_importacion'])): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong>Errores durante la importación:</strong>
                    <ul class="mb-0 mt-2">
                        <?php foreach($_SESSION['errores_importacion'] as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['errores_importacion']); ?>
            <?php endif; ?>

            <!-- Error general de importación -->
            <?php if(isset($_SESSION['error_importacion'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error de importación:</strong> <?= e($_SESSION['error_importacion']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['error_importacion']); ?>
            <?php endif; ?>

            <form action="index.php?action=procesar_importar_nomina" method="POST" enctype="multipart/form-data">
                <?= csrf_input() ?>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Período *</label>
                            <input type="month" name="periodo" value="<?= date('Y-m') ?>" class="form-control" required>
                            <div class="form-text">Seleccione el mes y año para los datos a importar</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Archivo Excel/CSV *</label>
                            <input type="file" name="excel_file" class="form-control" accept=".csv,.xlsx,.xls" required>
                            <div class="form-text">Formatos soportados: .xlsx, .xls, .csv (máx. 10MB)</div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sobrescribir" id="sobrescribir">
                                <label class="form-check-label" for="sobrescribir">
                                    Sobrescribir datos existentes para el período
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6>Estructura del Archivo</h6>
                            </div>
                            <div class="card-body">
                                <p class="small">El archivo debe contener las siguientes columnas:</p>
                                <ul class="small">
                                    <li><strong>dni_cedula:</strong> Documento de identidad (obligatorio)</li>
                                    <li><strong>salario_base:</strong> Salario mensual base</li>
                                    <li><strong>bonificaciones:</strong> Bonos y adicionales</li>
                                    <li><strong>descuentos:</strong> Deducciones y descuentos</li>
                                    <li><strong>observaciones:</strong> Notas adicionales</li>
                                </ul>
                                <p class="small text-muted">Las columnas pueden tener nombres similares (ej: "DNI", "Salario", "Bonus", etc.)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload"></i> Importar Datos
                    </button>
                    <a href="index.php?action=descargar_plantilla_nomina" class="btn btn-outline-secondary">
                        <i class="bi bi-download"></i> Descargar Plantilla
                    </a>
                    <a href="index.php?action=nomina" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Volver a Nómina
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>