<?php include 'views/layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-file-earmark-medical"></i> Registrar Justificación</h5>
            </div>
            <div class="card-body">
                <form action="index.php?action=guardar_justificacion" method="POST">
                    <?= csrf_input() ?>
                    <div class="mb-3">
                        <label class="form-label">Seleccionar Personal:</label>
                        <select name="id_personal" class="form-select" required>
                            <option value="">-- Seleccione a la persona --</option>
                            <?php while($p = $personal->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?php echo htmlspecialchars($p['id']); ?>"><?php echo htmlspecialchars($p['apellido'] . ", " . $p['nombre']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Fecha Inicio:</label>
                            <input type="date" name="fecha_inicio" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha Fin:</label>
                            <input type="date" name="fecha_fin" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Motivo / Descripción:</label>
                        <textarea name="motivo" class="form-control" rows="4" placeholder="Ej: Reposo médico por 48 horas..." required></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-info text-white">Guardar Justificación</button>
                        <a href="index.php?action=dashboard" class="btn btn-light">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
        <div class="alert alert-warning mt-3 small">
            <i class="bi bi-info-circle"></i> Al guardar, el estado de asistencia de esa fecha cambiará automáticamente a <strong>"Justificado"</strong>.
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>