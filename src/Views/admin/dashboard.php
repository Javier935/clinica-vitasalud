<?php
$pageTitle = 'Panel Administrativo | Clínica VitaSalud';
require __DIR__ . '/../layouts/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-primary mb-0"><i class="bi bi-speedometer2 me-2"></i>Panel de Administración Clínica</h2>
        <p class="text-muted mb-0">Control integral de citas, cuerpo médico, especialidades y expedientes</p>
    </div>
</div>

<?php if ($mensaje): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill me-2"></i>Operación realizada correctamente (<code><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></code>).
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- TARJETAS KPI -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card card-clinical stat-card p-3">
            <small class="text-muted">Médicos Activos</small>
            <h3 class="fw-bold text-primary mb-0"><?= (int)$stats['total_medicos'] ?></h3>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-clinical stat-card p-3">
            <small class="text-muted">Especialidades</small>
            <h3 class="fw-bold text-info mb-0"><?= (int)$stats['total_especialidades'] ?></h3>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-clinical stat-card p-3">
            <small class="text-muted">Pacientes Registrados</small>
            <h3 class="fw-bold text-success mb-0"><?= (int)$stats['total_pacientes'] ?></h3>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-clinical stat-card p-3">
            <small class="text-muted">Citas Activas / Completadas</small>
            <h3 class="fw-bold text-warning mb-0"><?= (int)$stats['citas_pendientes'] ?> / <?= (int)$stats['citas_completadas'] ?></h3>
        </div>
    </div>
</div>

<!-- GESTIÓN DE CITAS Y EXPEDIENTES -->
<div class="card card-clinical p-4 mb-4">
    <h4 class="fw-bold text-primary mb-3"><i class="bi bi-calendar2-week me-2"></i>Agenda General de Citas</h4>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Paciente</th>
                    <th>Médico / Especialidad</th>
                    <th>Fecha y Hora</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th>Expediente Médico</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($citas as $c): ?>
                <tr>
                    <td>#<?= (int)$c['id_cita'] ?></td>
                    <td>
                        <div class="fw-semibold"><?= htmlspecialchars($c['paciente_nombre'], ENT_QUOTES, 'UTF-8') ?></div>
                        <small class="text-muted"><?= htmlspecialchars($c['paciente_correo'], ENT_QUOTES, 'UTF-8') ?></small>
                    </td>
                    <td>
                        <div><?= htmlspecialchars($c['medico_nombre'], ENT_QUOTES, 'UTF-8') ?></div>
                        <small class="text-primary"><?= htmlspecialchars($c['especialidad_nombre'], ENT_QUOTES, 'UTF-8') ?></small>
                    </td>
                    <td><?= htmlspecialchars($c['fecha_cita'] . ' ' . substr($c['hora_cita'], 0, 5), ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="small"><?= htmlspecialchars($c['motivo'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <form action="/index.php?route=admin/cita/estado" method="POST" class="d-flex gap-1">
                            <input type="hidden" name="id_cita" value="<?= (int)$c['id_cita'] ?>">
                            <select name="estado" class="form-select form-select-sm" onchange="this.form.submit()">
                                <?php foreach (['Pendiente', 'Confirmada', 'Completada', 'Cancelada'] as $est): ?>
                                    <option value="<?= $est ?>" <?= $c['estado'] === $est ? 'selected' : '' ?>><?= $est ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                    <td>
                        <button type="button"
                                class="btn btn-sm <?= !empty($c['id_historial']) ? 'btn-success' : 'btn-outline-primary' ?>"
                                data-bs-toggle="modal"
                                data-bs-target="#modalHistorial"
                                data-idcita="<?= (int)$c['id_cita'] ?>"
                                data-paciente="<?= htmlspecialchars($c['paciente_nombre'], ENT_QUOTES, 'UTF-8') ?>">
                            <i class="bi bi-file-medical me-1"></i><?= !empty($c['id_historial']) ? 'Editar Receta' : 'Atender / Receta' ?>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ALTA DE MÉDICOS Y ESPECIALIDADES -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card card-clinical p-4 h-100">
            <h5 class="fw-bold text-primary mb-3"><i class="bi bi-person-plus me-2"></i>Registrar Nuevo Médico</h5>
            <form action="/index.php?route=admin/medico/crear" method="POST" class="row g-2 needs-validation" novalidate>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Nombre completo</label>
                    <input type="text" name="nombre_completo" class="form-control form-control-sm" required placeholder="Dr. Luis Morales">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Especialidad</label>
                    <select name="id_especialidad" class="form-select form-select-sm" required>
                        <?php foreach ($especialidades as $esp): ?>
                            <option value="<?= (int)$esp['id_especialidad'] ?>"><?= htmlspecialchars($esp['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Cédula Profesional</label>
                    <input type="text" name="cedula_profesional" class="form-control form-control-sm" required placeholder="CED-998877">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Correo</label>
                    <input type="email" name="correo" class="form-control form-control-sm" required placeholder="doctor@vitasalud.com">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Consultorio</label>
                    <input type="text" name="consultorio" class="form-control form-control-sm" required value="Consultorio 201">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Horario</label>
                    <input type="text" name="horario_atencion" class="form-control form-control-sm" required value="09:00 - 17:00">
                </div>
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary btn-sm fw-bold">Guardar Médico</button>
                </div>
            </form>

            <hr>
            <h6 class="fw-bold">Médicos Activos</h6>
            <ul class="list-group list-group-flush small">
                <?php foreach ($medicos as $m): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <span><strong><?= htmlspecialchars($m['nombre_completo'], ENT_QUOTES, 'UTF-8') ?></strong> (<?= htmlspecialchars($m['especialidad_nombre'], ENT_QUOTES, 'UTF-8') ?>)</span>
                    <a href="/index.php?route=admin/medico/eliminar&id=<?= (int)$m['id_medico'] ?>" class="btn btn-outline-danger btn-sm py-0" onclick="return confirm('¿Dar de baja a este médico?');">Baja</a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card card-clinical p-4 h-100">
            <h5 class="fw-bold text-primary mb-3"><i class="bi bi-plus-circle me-2"></i>Agregar Especialidad Médica</h5>
            <form action="/index.php?route=admin/especialidad/crear" method="POST" class="row g-2 needs-validation" novalidate>
                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Nombre de Especialidad</label>
                    <input type="text" name="nombre" class="form-control form-control-sm" required placeholder="Ej. Ginecología">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Costo ($ MXN)</label>
                    <input type="number" step="0.01" name="costo_consulta" class="form-control form-control-sm" required value="700">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Descripción</label>
                    <input type="text" name="descripcion" class="form-control form-control-sm" required placeholder="Atención clínica especializada...">
                </div>
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-success btn-sm fw-bold">Guardar Especialidad</button>
                </div>
            </form>

            <hr>
            <h6 class="fw-bold">Pacientes Registrados (<?= count($pacientes) ?>)</h6>
            <div class="table-responsive" style="max-height:190px;">
                <table class="table table-sm small mb-0">
                    <thead><tr><th>Nombre</th><th>Correo</th><th>Teléfono</th></tr></thead>
                    <tbody>
                        <?php foreach ($pacientes as $pac): ?>
                        <tr>
                            <td><?= htmlspecialchars($pac['nombre_completo'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($pac['correo'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($pac['telefono'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EXPEDIENTE MÉDICO -->
<div class="modal fade" id="modalHistorial" tabindex="-1">
    <div class="modal-dialog">
        <form action="/index.php?route=admin/historial/guardar" method="POST" class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-file-medical me-2"></i>Expediente Clínico — <span id="modal_paciente_label"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id_cita" id="modal_id_cita">
                <div class="mb-2">
                    <label class="form-label small fw-bold">Diagnóstico Clínico</label>
                    <textarea name="diagnostico" class="form-control form-control-sm" rows="2" required></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold">Tratamiento Indicado</label>
                    <textarea name="tratamiento" class="form-control form-control-sm" rows="2" required></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold">Medicamento Recetado</label>
                    <input type="text" name="medicamento_recetado" class="form-control form-control-sm" placeholder="Ej. Paracetamol 500mg cada 8 hrs">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold">Notas Adicionales</label>
                    <input type="text" name="notas_adicionales" class="form-control form-control-sm">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cerrar</button>
                <button type="submit" class="btn btn-primary btn-sm fw-bold">Guardar y Completar Cita</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
