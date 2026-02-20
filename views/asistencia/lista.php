<?php include 'views/layout/header.php'; ?>

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Control de Asistencia - <?php echo date('d/m/Y'); ?></h6>
            <span class="badge bg-success">Hoy: <?php echo $kpi_hoy; ?>% Asistencia</span>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <form class="row g-2" method="get" action="index.php">
                    <input type="hidden" name="action" value="index">
                    <div class="col-md-3">
                        <label class="form-label small">Fecha</label>
                        <input type="date" name="fecha" value="<?= e($fecha ?? date('Y-m-d')) ?>" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Rol</label>
                        <select name="role" class="form-select">
                            <option value="">Todos</option>
                            <?php foreach($roles as $r): ?>
                                <option value="<?= (int)$r['id'] ?>" <?= (isset($role) && $role == $r['id']) ? 'selected' : '' ?>><?= e($r['nombre_rol']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Buscar</label>
                        <input type="text" name="q" value="<?= e($q ?? '') ?>" class="form-control" placeholder="Nombre, apellido o documento">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary w-100">Aplicar filtros</button>
                    </div>
                </form>
            </div>

            <form action="<?= base_url('index.php?action=guardar') ?>" method="POST">
                <?= csrf_input() ?>
                <input type="hidden" name="fecha" value="<?= e($fecha ?? date('Y-m-d')) ?>">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 25%;">Personal</th>
                                <th class="text-center" style="width: 10%;">Asistencia</th>
                                <th style="width: 15%;">Hora Entrada</th>
                                <th style="width: 15%;">Hora Salida</th>
                                <th style="width: 35%;">Justificación / Observación</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($personal as $p): ?>
                            <tr>
                                <td>
                                    <strong><?= e($p['apellido'] . ", " . $p['nombre']) ?></strong>
                                    <input type="hidden" name="todos_ids[]" value="<?= (int)$p['id'] ?>">
                                </td>
                                <td class="text-center">
                                    <select name="estado[<?= (int)$p['id'] ?>]" class="form-select form-select-sm" aria-label="Estado">
                                        <?php $cur = $p['asistencia_estado'] ?? '';?>
                                        <option value="">--</option>
                                        <option value="Presente" <?= $cur === 'Presente' ? 'selected' : '' ?>>Presente</option>
                                        <option value="Justificado" <?= $cur === 'Justificado' ? 'selected' : '' ?>>Justificado</option>
                                        <option value="Ausente" <?= $cur === 'Ausente' ? 'selected' : '' ?>>Ausente</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="time" name="hora_entrada[<?= (int)$p['id'] ?>]" 
                                           class="form-control form-control-sm" value="<?= e($p['hora_entrada'] ?? '') ?>">
                                </td>
                                <td>
                                    <input type="time" name="hora_salida[<?= (int)$p['id'] ?>]" 
                                           class="form-control form-control-sm" value="<?= e($p['hora_salida'] ?? '') ?>">
                                </td>
                                <td>
                                    <input type="text" name="observaciones[<?= (int)$p['id'] ?>]" 
                                           class="form-control form-control-sm" 
                                           placeholder="Escriba el motivo si faltó o una nota..." value="<?= e($p['observaciones'] ?? $p['observacion'] ?? '') ?>">
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="text-right mt-3">
                    <a href="index.php?action=dashboard" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-5">
                        <i class="bi bi-save"></i> Guardar Asistencia de Hoy
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>