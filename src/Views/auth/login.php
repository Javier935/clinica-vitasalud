<?php
$pageTitle = 'Iniciar Sesión | Clínica VitaSalud';
require __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center py-4">
    <div class="col-md-6 col-lg-5">
        <div class="card card-clinical p-4">
            <div class="text-center mb-3">
                <i class="bi bi-shield-lock-fill text-primary fs-1"></i>
                <h3 class="fw-bold mt-2">Acceso al Sistema</h3>
                <p class="text-muted small">Ingresa con tu cuenta de Paciente o Administrador</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2 small">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    <?= match($error) {
                        'credenciales_incorrectas' => 'Correo o contraseña incorrectos.',
                        'sesion_requerida' => 'Debes iniciar sesión para acceder a ese módulo.',
                        default => 'Verifica que los campos tengan un formato válido.'
                    } ?>
                </div>
            <?php endif; ?>

            <?php if ($success === 'registrado'): ?>
                <div class="alert alert-success py-2 small">
                    <i class="bi bi-check-circle me-1"></i>Cuenta creada con éxito. Ya puedes iniciar sesión.
                </div>
            <?php endif; ?>

            <form action="/index.php?route=login/post" method="POST" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="correo" class="form-label fw-semibold">Correo electrónico</label>
                    <input type="email" class="form-control" id="correo" name="correo" required placeholder="usuario@vitasalud.com">
                    <div class="invalid-feedback">Ingresa un correo electrónico válido.</div>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" required minlength="6" placeholder="••••••••">
                    <div class="invalid-feedback">Ingresa tu contraseña (mínimo 6 caracteres).</div>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Ingresar
                </button>
            </form>

            <hr>
            <div class="bg-light rounded p-3 small">
                <div class="fw-bold text-dark mb-1"><i class="bi bi-key me-1 text-warning"></i>Cuentas de prueba rápidas:</div>
                <div><strong>Admin:</strong> <code>admin@vitasalud.com</code> / <code>Admin123*</code></div>
                <div><strong>Paciente:</strong> <code>paciente@vitasalud.com</code> / <code>Paciente123*</code></div>
            </div>

            <div class="text-center mt-3 small">
                ¿Eres paciente nuevo? <a href="/index.php?route=registro" class="fw-bold">Regístrate aquí</a>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
