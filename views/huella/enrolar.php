<?php include 'views/layout/header.php'; ?>

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Enrolar Huella Digital - <?php echo e($personal['nombre'] . ' ' . $personal['apellido']); ?></h6>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <strong>Instrucciones:</strong> Coloque el dedo en el lector de huellas y presione "Capturar Huella".
                Se requieren múltiples capturas para crear un template confiable.
            </div>

            <form action="index.php?action=guardar_huella" method="POST" id="huellaForm">
                <input type="hidden" name="id_personal" value="<?php echo $personal['id']; ?>">
                <input type="hidden" name="template" id="templateInput">

                <div class="row">
                    <div class="col-md-6">
                        <div class="text-center mb-4">
                            <div id="lectorHuella" class="border p-4" style="height: 200px; background: #f8f9fa;">
                                <i class="bi bi-fingerprint text-secondary" style="font-size: 4rem;"></i>
                                <p class="mt-2">Lector de Huellas</p>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-primary" id="capturarBtn">
                                <i class="bi bi-camera"></i> Capturar Huella
                            </button>
                            <button type="submit" class="btn btn-success" id="guardarBtn" disabled>
                                <i class="bi bi-check-circle"></i> Guardar Huella
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6>Información del Personal</h6>
                            </div>
                            <div class="card-body">
                                <p><strong>Nombre:</strong> <?php echo e($personal['nombre'] . ' ' . $personal['apellido']); ?></p>
                                <p><strong>DNI/Cédula:</strong> <?php echo e($personal['dni_cedula']); ?></p>
                                <p><strong>Estado:</strong> <span class="badge bg-<?php echo $personal['estado'] == 'Activo' ? 'success' : 'secondary'; ?>"><?php echo e($personal['estado']); ?></span></p>
                            </div>
                        </div>

                        <div class="mt-3">
                            <div class="progress" id="progresoCaptura" style="display: none;">
                                <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                            </div>
                            <div id="estadoCaptura" class="mt-2 text-muted">
                                Esperando captura...
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Simulación de captura de huella (en implementación real, integrar con SDK del dispositivo)
document.getElementById('capturarBtn').addEventListener('click', function() {
    const btn = this;
    const progreso = document.getElementById('progresoCaptura');
    const estado = document.getElementById('estadoCaptura');
    const guardarBtn = document.getElementById('guardarBtn');

    btn.disabled = true;
    progreso.style.display = 'block';
    estado.textContent = 'Capturando huella...';

    // Simular proceso de captura
    let progress = 0;
    const interval = setInterval(() => {
        progress += 10;
        progreso.querySelector('.progress-bar').style.width = progress + '%';

        if(progress >= 100) {
            clearInterval(interval);
            estado.textContent = 'Huella capturada exitosamente';
            estado.className = 'mt-2 text-success';

            // Generar template simulado
            document.getElementById('templateInput').value = 'template_simulado_' + Date.now();

            guardarBtn.disabled = false;
            btn.disabled = false;
        }
    }, 200);
});
</script>

<?php include 'views/layout/footer.php'; ?>