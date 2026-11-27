<?php
$pageTitle = 'Registro de Paciente | Clínica VitaSalud';
require __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center py-3">
    <div class="col-md-7 col-lg-6">
        <div class="card card-clinical p-4">
            <div class="text-center mb-3">
                <i class="bi bi-person-plus-fill text-success fs-1"></i>
                <h3 class="fw-bold mt-2">Registro de Nuevo Paciente</h3>
                <p class="text-muted small">Crea tu expediente digital para agendar citas médicas</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2 small">
                    <?= $error === 'correo_duplicado'
                        ? 'Ese correo electrónico ya está registrado en la clínica.'
                        : 'Verifica tus datos: nombre (mín. 4 letras), correo válido y contraseña (mín. 6 caracteres).' ?>
                </div>
            <?php endif; ?>

            <form action="/index.php?route=registro/post" method="POST" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="nombre_completo" class="form-label fw-semibold">Nombre completo</label>
                    <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" required minlength="4" placeholder="Ej. Juan Pérez Hernández">
                    <div class="invalid-feedback">Ingresa tu nombre completo.</div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="correo" class="form-label fw-semibold">Correo electrónico</label>
                        <input type="email" class="form-control" id="correo" name="correo" required placeholder="correo@ejemplo.com">
                        <div class="invalid-feedback">Correo electrónico inválido.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="6" placeholder="Mínimo 6 caracteres">
                        <div class="invalid-feedback">Mínimo 6 caracteres.</div>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="telefono" class="form-label fw-semibold">Teléfono</label>
                        <input type="tel" class="form-control" id="telefono" name="telefono" placeholder="477-000-0000">
                    </div>
                    <div class="col-md-6">
                        <label for="fecha_nacimiento" class="form-label fw-semibold">Fecha de nacimiento</label>
                        <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento">
                    </div>
                </div>
                <button type="submit" class="btn btn-success w-100 fw-bold py-2">
                    <i class="bi bi-check2-circle me-1"></i>Completar Registro
                </button>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
