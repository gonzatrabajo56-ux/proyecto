<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Sistema de Asistencia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 400px;
            width: 100%;
        }
        .login-header {
            background: #667eea;
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .login-body {
            padding: 2rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <i class="bi bi-shield-lock-fill fs-1 mb-3"></i>
                <h4>Sistema de Asistencia</h4>
                <p>Inicia sesión para continuar</p>
            </div>
            <div class="login-body">
                <?php if (isset($_GET['msg'])): ?>
                    <div class="alert alert-<?= $_GET['msg'] === 'logout' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
                        <?php
                        $messages = [
                            'csrf_error' => 'Error de seguridad. Intenta nuevamente.',
                            'empty_fields' => 'Por favor completa todos los campos.',
                            'invalid_credentials' => 'Usuario o contraseña incorrectos.',
                            'logout' => 'Sesión cerrada correctamente.'
                        ];
                        echo $messages[$_GET['msg']] ?? 'Error desconocido.';
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="index.php?action=authenticate" method="POST">
                    <?php require_once 'config/helpers.php'; echo csrf_input(); ?>
                    <div class="mb-3">
                        <label for="username" class="form-label">Usuario</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                        </button>
                    </div>
                </form>

                <hr class="my-4">
                <div class="text-center text-muted">
                    <small>Usuarios de prueba:<br>
                    Admin: admin / password<br>
                    Usuario: user / password</small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>