<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-calendar-check"></i> Historial de Asistencia</h2>
    <form class="d-flex gap-2">
        <input type="date" name="fecha" class="form-control" value="<?php echo $_GET['fecha'] ?? date('Y-m-d'); ?>">
        <button type="submit" class="btn btn-secondary">Consultar</button>
    </form>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white shadow-sm">
            <div class="card-body">
                <h6>Total Presentes</h6>
                <h3><?php echo $total_presentes; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-danger text-white shadow-sm">
            <div class="card-body">
                <h6>Total Ausentes</h6>
                <h3><?php echo $total_ausentes; ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="card shadow border-0">
    <div class="table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Nombre</th>
                    <th>Rol</th>
                    <th>Hora Registro</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($registros as $r): ?>
                <tr>
                    <td><?= e($r['apellido'] . ", " . $r['nombre']) ?></td>
                    <td><?= e($r['nombre_rol'] ?? '') ?></td>
                    <td><?= e($r['hora_entrada'] ?? '--:--') ?></td>
                    <td>
                        <?php 
                        $estado = $r['estado'] ?? 'Ausente';
                        $clase = ($estado == 'Presente') ? 'success' : (($estado == 'Justificado') ? 'warning' : 'danger');
                        echo "<span class='badge bg-{$clase}'>" . e($estado) . "</span>";
                        ?>
                    </td>
                    <td>
                        <a href="index.php?action=editar_asistencia&id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>