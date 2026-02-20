<?php include 'views/layout/header.php'; ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Editar Personal</h1>
        <a href="index.php?action=admin_personal" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Volver a la lista
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Datos de: <?php echo htmlspecialchars(($persona['nombre'] ?? '') . " " . ($persona['apellido'] ?? '')); ?>
            </h6>
        </div>
        <div class="card-body">
            <form action="index.php?action=actualizar_personal" method="POST">
                <?= csrf_input() ?>
                
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($persona['id'] ?? ''); ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" 
                               value="<?php echo htmlspecialchars($persona['nombre'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Apellido</label>
                        <input type="text" name="apellido" class="form-control" 
                               value="<?php echo htmlspecialchars($persona['apellido'] ?? ''); ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">DNI / Cédula</label>
                        <input type="text" name="dni_cedula" class="form-control" 
                            value="<?php echo htmlspecialchars($persona['dni_cedula'] ?? ''); ?>" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Rol</label>
                        <select name="id_rol" class="form-control" required>
                            <option value="">Seleccione un rol...</option>
                            <?php
                            // Obtener roles de la base de datos
                            require_once 'models/Rol.php';
                            require_once 'config/Database.php';
                            $database = new Database();
                            $db = $database->getConnection();
                            $rolModel = new Rol($db);
                            $roles = $rolModel->listar();
                            $rol_actual = $persona['id_rol'] ?? '';
                            while($r = $roles->fetch(PDO::FETCH_ASSOC)):
                            ?>
                                <option value="<?php echo htmlspecialchars($r['id']); ?>" 
                                        <?php echo ($rol_actual == $r['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($r['nombre_rol']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Fecha de Ingreso</label>
                        <input type="date" name="fecha_ingreso" class="form-control" 
                            value="<?php echo htmlspecialchars($persona['fecha_ingreso'] ?? ''); ?>">
                    </div>
                </div>

                <hr>

                <div class="text-right">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>