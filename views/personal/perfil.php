<?php include 'views/layout/header.php'; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 text-center p-4">
            <div class="mb-3">
                <i class="bi bi-person-circle text-primary" style="font-size: 5rem;"></i>
            </div>
            <h4><?= $p['nombre'] . " " . $p['apellido'] ?></h4>
            <p class="badge bg-info text-dark"><?= $p['nombre_rol'] ?></p>
            <hr>
            <div class="text-start">
                <p><strong>DNI:</strong> <?= $p['dni_cedula'] ?></p>
                <p><strong>Ingreso:</strong> <?= $p['fecha_ingreso'] ?></p>
                <p><strong>Estado:</strong> <span class="text-success">● Activo</span></p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5>Resumen de Asistencia Individual</h5>
                <canvas id="graficoIndividual" height="150"></canvas>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>