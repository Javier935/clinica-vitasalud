<?php
$usuarioNav = \App\Services\AuthService::usuarioActual();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Clínica Médica VitaSalud', ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/styles.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-clinical sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="/index.php?route=home">
            <i class="bi bi-heart-pulse-fill fs-4 me-2 text-warning"></i>
            <span>Clínica VitaSalud</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navPrincipal">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="/index.php?route=home"><i class="bi bi-house-door me-1"></i>Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/index.php?route=home#especialidades"><i class="bi bi-hospital me-1"></i>Especialidades</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/index.php?route=home#webservices"><i class="bi bi-cloud-arrow-up-down me-1"></i>Web Services API</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <?php if ($usuarioNav): ?>
                    <span class="badge bg-light text-dark py-2 px-3">
                        <i class="bi bi-person-badge me-1 text-primary"></i>
                        <?= htmlspecialchars($usuarioNav['nombre_completo'], ENT_QUOTES, 'UTF-8') ?>
                        (<?= htmlspecialchars($usuarioNav['rol'], ENT_QUOTES, 'UTF-8') ?>)
                    </span>
                    <a href="<?= htmlspecialchars($usuarioNav['ruta_inicio'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-warning btn-sm fw-semibold">
                        <i class="bi bi-speedometer2 me-1"></i>Mi Panel
                    </a>
                    <a href="/index.php?route=logout" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>Salir
                    </a>
                <?php else: ?>
                    <a href="/index.php?route=login" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Iniciar Sesión
                    </a>
                    <a href="/index.php?route=registro" class="btn btn-warning btn-sm fw-semibold">
                        <i class="bi bi-person-plus me-1"></i>Registrarse
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<main class="container py-4">
