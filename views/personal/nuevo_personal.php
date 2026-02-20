<?php include 'views/layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-person-plus"></i> Agregar Nuevo Miembro a la Fundación</h5>
            </div>
            <div class="card-body p-4">
                <form action="index.php?action=insertar_personal" method="POST" class="row g-3">
                    <?= csrf_input() ?>
                    <div class="col-md-6">
                        <label class="form-label font-weight-bold">Nombres:</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ej: Juan Antonio" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Apellidos:</label>
                        <input type="text" name="apellido" class="form-control" placeholder="Ej: Pérez" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">DNI / Cédula:</label>
                        <input type="text" name="dni_cedula" class="form-control" placeholder="V-00000000" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Rol / Cargo:</label>
                        <select name="id_rol" class="form-select" required>
                            <option value="">Seleccione el rol...</option>
                            <?php while($r = $roles->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?= $r['id'] ?>"><?= $r['nombre_rol'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Fecha de Ingreso:</label>
                        <input type="date" name="fecha_ingreso" class="form-control" value="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="col-12 mt-4 border-top pt-3 text-end">
                        <a href="index.php?action=admin_personal" class="btn btn-light px-4 me-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-5">Registrar Personal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>