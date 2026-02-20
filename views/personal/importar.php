<?php include 'views/layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="bi bi-upload"></i> Importar Personal desde CSV</h5>
            </div>
            <div class="card-body">
                <form action="index.php?action=procesar_importar_personal" method="POST" enctype="multipart/form-data">
                    <?= csrf_input() ?>
                    <div class="mb-3">
                        <label class="form-label">Archivo CSV</label>
                        <input type="file" name="csv_file" accept=".csv" class="form-control" required>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php?action=admin_personal" class="btn btn-light">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Importar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>