<?php include 'views/layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Corregir Registro de Asistencia</h5>
            </div>
            <div class="card-body">
                <form action="index.php?action=actualizar_registro" method="POST">
                    <?= csrf_input() ?>
                    <input type="hidden" name="id_asistencia" value="<?= (int)$registro['id'] ?>">
                    
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Personal:</label>
                        <input type="text" class="form-control bg-light" value="<?= e($registro['nombre_completo'] ?? '') ?>" readonly>
                        <small class="text-muted">Fecha del registro: <?= e(date('d/m/Y', strtotime($registro['fecha']))) ?></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Estado:</label>
                        <select name="estado" class="form-select border-warning">
                            <option value="Presente" <?= ($registro['estado'] ?? '') == 'Presente' ? 'selected' : '' ?>>Presente</option>
                            <option value="Ausente" <?= ($registro['estado'] ?? '') == 'Ausente' ? 'selected' : '' ?>>Ausente</option>
                            <option value="Justificado" <?= ($registro['estado'] ?? '') == 'Justificado' ? 'selected' : '' ?>>Justificado</option>
                        </select>
                    </div>

                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label">Hora Entrada:</label>
                            <input type="time" name="hora_entrada" class="form-control" value="<?= e($registro['hora_entrada'] ?? '') ?>">
                        </div>
                        <div class="col">
                            <label class="form-label">Hora Salida:</label>
                            <input type="time" name="hora_salida" class="form-control" value="<?= e($registro['hora_salida'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Observación/Motivo del cambio:</label>
                        <textarea name="observaciones" class="form-control" rows="3" placeholder="Ej: Olvidó marcar, llegó tarde con permiso..."><?= e($registro['observaciones'] ?? '') ?></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Guardar Cambios
                        </button>
                        <a href="index.php?action=historial" class="btn btn-light border">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>