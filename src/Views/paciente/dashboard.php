<?php
$pageTitle = 'Panel del Paciente | Clínica VitaSalud';
require __DIR__ . '/../layouts/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-primary mb-0"><i class="bi bi-person-heart me-2"></i>Bienvenido, <?= htmlspecialchars($usuario['nombre_completo'], ENT_QUOTES, 'UTF-8') ?></h2>
        <p class="text-muted mb-0">Gestiona tus citas médicas y consulta tus recetas e historial clínico</p>
    </div>
</div>

<?php if ($mensaje): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?= $mensaje === 'cita_agendada' ? 'Tu cita médica ha sido agendada correctamente.' : 'La cita fue cancelada.' ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= match($error) {
            'horario_ocupado' => 'El médico seleccionado ya tiene una cita en esa fecha y hora. Elige otro horario.',
            'fecha_pasada' => 'No puedes agendar una cita en una fecha anterior a hoy.',
            default => 'Por favor completa correctamente todos los campos de la cita.'
        } ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- FORMULARIO PARA AGENDAR CITA -->
    <div class="col-lg-5">
        <div class="card card-clinical p-4">
            <h4 class="fw-bold text-primary mb-3"><i class="bi bi-calendar-plus me-2"></i>Agendar Nueva Cita</h4>
            <form action="/index.php?route=paciente/cita/agendar" method="POST" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="id_medico" class="form-label fw-semibold">Médico Especialista</label>
                    <select class="form-select" id="id_medico" name="id_medico" required>
                        <option value="">Selecciona un especialista...</option>
                        <?php foreach ($medicos as $m): ?>
                            <option value="<?= (int)$m['id_medico'] ?>">
                                <?= htmlspecialchars($m['nombre_completo'] . ' — ' . $m['especialidad_nombre'] . ' ($' . number_format((float)$m['costo_consulta'], 0) . ')', ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Selecciona un médico.</div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label for="fecha_cita" class="form-label fw-semibold">Fecha</label>
                        <input type="date" class="form-control" id="fecha_cita" name="fecha_cita" min="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-6">
                        <label for="hora_cita" class="form-label fw-semibold">Hora</label>
                        <select class="form-select" id="hora_cita" name="hora_cita" required>
                            <option value="09:00">09:00 AM</option>
                            <option value="10:00">10:00 AM</option>
                            <option value="11:00">11:00 AM</option>
                            <option value="12:30">12:30 PM</option>
                            <option value="15:00">03:00 PM</option>
                            <option value="16:00">04:00 PM</option>
                            <option value="17:00">05:00 PM</option>
                        </select>
                    </div>
                </div>

                <!-- Alerta alimentada por Web Service REST (/api/citas.php) -->
                <div id="alertaDisponibilidad" class="d-none"></div>

                <div class="mb-3 mt-2">
                    <label for="motivo" class="form-label fw-semibold">Motivo de consulta o síntomas</label>
                    <textarea class="form-control" id="motivo" name="motivo" rows="3" required minlength="5" placeholder="Describe brevemente el motivo de tu consulta..."></textarea>
                    <div class="invalid-feedback">Describe el motivo de tu consulta (mínimo 5 caracteres).</div>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold">
                    <i class="bi bi-check2-square me-1"></i>Confirmar Cita
                </button>
            </form>
        </div>
    </div>

    <!-- LISTADO DE MIS CITAS E HISTORIAL MÉDICO -->
    <div class="col-lg-7">
        <div class="card card-clinical p-4">
            <h4 class="fw-bold text-primary mb-3"><i class="bi bi-journal-medical me-2"></i>Mis Citas e Historial Clínico</h4>
            <?php if (empty($misCitas)): ?>
                <p class="text-muted">Aún no tienes citas registradas. Usa el formulario de la izquierda para agendar tu primera consulta.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha / Hora</th>
                                <th>Especialista</th>
                                <th>Estado</th>
                                <th>Acciones / Receta</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($misCitas as $c): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($c['fecha_cita'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <small class="text-muted"><?= substr($c['hora_cita'], 0, 5) ?> hrs</small>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($c['medico_nombre'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <small class="text-primary"><?= htmlspecialchars($c['especialidad_nombre'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($c['consultorio'], ENT_QUOTES, 'UTF-8') ?>)</small>
                                </td>
                                <td>
                                    <span class="badge badge-estado-<?= htmlspecialchars($c['estado'], ENT_QUOTES, 'UTF-8') ?> px-2 py-1">
                                        <?= htmlspecialchars($c['estado'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($c['estado'] === 'Pendiente' || $c['estado'] === 'Confirmada'): ?>
                                        <a href="/index.php?route=paciente/cita/cancelar&id=<?= (int)$c['id_cita'] ?>"
                                           class="btn btn-outline-danger btn-sm"
                                           onclick="return confirm('¿Seguro que deseas cancelar esta cita?');">
                                            Cancelar
                                        </a>
                                    <?php elseif (!empty($c['diagnostico'])): ?>
                                        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="collapse" data-bs-target="#receta<?= (int)$c['id_cita'] ?>">
                                            <i class="bi bi-file-earmark-medical me-1"></i>Ver Receta
                                        </button>
                                    <?php else: ?>
                                        <small class="text-muted">Sin acciones</small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php if (!empty($c['diagnostico'])): ?>
                            <tr class="collapse bg-light" id="receta<?= (int)$c['id_cita'] ?>">
                                <td colspan="4" class="p-3">
                                    <div class="small">
                                        <div><strong>Diagnóstico:</strong> <?= htmlspecialchars($c['diagnostico'], ENT_QUOTES, 'UTF-8') ?></div>
                                        <div><strong>Tratamiento:</strong> <?= htmlspecialchars($c['tratamiento'], ENT_QUOTES, 'UTF-8') ?></div>
                                        <div><strong>Medicamento recetado:</strong> <span class="text-primary fw-semibold"><?= htmlspecialchars($c['medicamento_recetado'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></span></div>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
