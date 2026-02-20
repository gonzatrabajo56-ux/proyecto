<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="text-dark"><i class="bi bi-person-badge"></i> Gestión de Personal</h2>
        <p class="text-muted">Administra los obreros, guías y directivos de la fundación.</p>
    </div>
    <a href="index.php?action=nuevo_personal" class="btn btn-success btn-lg">
        <i class="bi bi-person-plus-fill"></i> Nuevo Personal
    </a>
</div>

<?php if(isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Operación realizada con éxito.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php
// 1. Definir el mapeo de roles fuera del bucle para mayor eficiencia
$rolConfig = [
    '1' => ['label' => 'Admin', 'color' => 'dark'],
    '2' => ['label' => 'Guía', 'color' => 'info'],
    '3' => ['label' => 'Obrero', 'color' => 'secondary'],
    'Obrero' => ['label' => 'Obrero', 'color' => 'secondary'],
    'Guía' => ['label' => 'Guía', 'color' => 'info']
];
?>

<div class="card shadow-sm border-0 overflow-hidden">
    <div class="card-body p-0">
        <div class="p-3">
            <form method="get" action="index.php" class="row g-2 align-items-center">
                <input type="hidden" name="action" value="admin_personal">
                <div class="col-auto">
                    <input type="text" name="q" value="<?= e($search ?? '') ?>" class="form-control" placeholder="Buscar por nombre, apellido o documento">
                </div>
                <div class="col-auto">
                    <button class="btn btn-outline-primary">Buscar</button>
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4 py-3 fw-bold">Personal</th>
                        <th class="py-3 fw-bold">Rol / Departamento</th>
                        <th class="py-3 fw-bold">Fecha Ingreso</th>
                        <th class="py-3 fw-bold">Estado</th>
                        <th class="text-end pe-4 py-3 fw-bold">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($total === 0): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No se encontraron registros.</td>
                        </tr>
                    <?php else: ?>
                    <?php while ($p = $personal->fetch(PDO::FETCH_ASSOC)): 
                        // Determinar datos del rol
                        $rolKey = $p['nombre_rol'] ?? $p['id_rol'];
                        $rolLabel = $rolConfig[$rolKey]['label'] ?? $rolKey;
                        $rolColor = $rolConfig[$rolKey]['color'] ?? null;

                        // Preparar clases seguras para el badge
                        if ($rolColor) {
                            $borderClass = 'border-' . $rolColor;
                            $textClass = 'text-' . $rolColor;
                        } else {
                            $borderClass = 'border-light';
                            $textClass = 'text-dark';
                        }

                        // Iniciales para el avatar (soporte multibyte)
                        $iniciales = strtoupper((mb_substr($p['nombre'] ?? '', 0, 1) ?? '') . (mb_substr($p['apellido'] ?? '', 0, 1) ?? ''));
                    ?>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 38px; height: 38px; font-size: 0.85rem; font-weight: 600;">
                                    <?= htmlspecialchars($iniciales, ENT_QUOTES, 'UTF-8') ?>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($p['apellido'] . ", " . $p['nombre'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($p['dni_cedula'] ?? '', ENT_QUOTES, 'UTF-8') ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge rounded-pill <?= $borderClass ?> <?= $textClass ?> bg-transparent fw-normal">
                                <?= htmlspecialchars($rolLabel, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>
                        <td>
                            <span class="text-secondary small">
                                <i class="bi bi-calendar3 me-1"></i>
                                <?= $p['fecha_ingreso'] ? date('d/m/Y', strtotime($p['fecha_ingreso'])) : '' ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($p['estado'] == 'Activo'): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-3">
                                    <i class="bi bi-check-circle-fill me-1" style="font-size: 0.7rem;"></i> Activo
                                </span>
                            <?php else: ?>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3">
                                    <i class="bi bi-x-circle-fill me-1" style="font-size: 0.7rem;"></i> Inactivo
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group shadow-sm">
                                <a href="index.php?action=editar_personal&id=<?= (int)$p['id'] ?>" 
                                   class="btn btn-sm btn-white border" 
                                   title="Editar">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                                <a href="index.php?action=enrolar_huella&id=<?= (int)$p['id'] ?>" 
                                   class="btn btn-sm btn-white border" 
                                   title="Enrolar Huella">
                                    <i class="bi bi-fingerprint text-info"></i>
                                </a>
                                <form method="post" action="index.php?action=eliminar_personal" style="display:inline;">
                                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                    <?= csrf_input() ?>
                                    <button type="submit" class="btn btn-sm btn-white border" title="Dar de baja" onclick="return confirm('¿Estás seguro de que deseas dar de baja a <?= e(($p['nombre'] ?? '') . ' ' . ($p['apellido'] ?? '')) ?>?')">
                                        <i class="bi bi-person-x text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (!empty($total)): ?>
    <?php $totalPages = (int)ceil($total / $perPage); ?>
    <nav aria-label="Paginación" class="mt-3">
        <ul class="pagination justify-content-center">
            <?php for ($pageno = 1; $pageno <= $totalPages; $pageno++): ?>
                <?php
                    $qs = http_build_query(['action' => 'admin_personal', 'page' => $pageno, 'q' => $search]);
                ?>
                <li class="page-item <?= $pageno == $page ? 'active' : '' ?>">
                    <a class="page-link" href="index.php?<?= $qs ?>"><?= $pageno ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>

<script>
function confirmarBaja(id, nombre) {
    if (confirm("¿Estás seguro de que deseas dar de baja a " + nombre + "?")) {
        window.location.href = "index.php?action=eliminar_personal&id=" + id;
    }
}
</script>

<?php include 'views/layout/footer.php'; ?>