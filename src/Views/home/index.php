<?php
$pageTitle = 'Clínica Médica VitaSalud | Atención Médica Integral';
require __DIR__ . '/../layouts/header.php';
?>

<?php if (!empty($dbError)): ?>
<div class="alert alert-warning shadow-sm">
    <i class="bi bi-database-exclamation me-2"></i>
    <strong>Aviso de conexión a Base de Datos:</strong> Aún no se han configurado las variables de entorno de MySQL o no se ha importado <code>clinica_medica.sql</code>.
    <br><small class="text-muted">Detalle técnico: <?= htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8') ?></small>
</div>
<?php endif; ?>

<!-- HERO SECTION -->
<section class="hero-clinical mb-5">
    <div class="row align-items-center gy-4">
        <div class="col-lg-8">
            <span class="badge bg-warning text-dark mb-2 px-3 py-2 fw-semibold">
                <i class="bi bi-shield-check me-1"></i>Plataforma Médica Segura HTTPS • Arquitectura MVC
            </span>
            <h1 class="display-5 fw-bold mb-3">Tu salud en manos de especialistas certificados</h1>
            <p class="lead mb-4 opacity-90">
                Agenda citas médicas en línea, consulta tu historial clínico digital y verifica disponibilidad de especialistas en tiempo real desde cualquier dispositivo.
            </p>
            <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start">
                <?php if ($usuarioActual): ?>
                    <a href="<?= htmlspecialchars($usuarioActual['ruta_inicio'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-warning btn-lg fw-bold px-4">
                        <i class="bi bi-calendar2-check me-2"></i>Ir a mi Panel Clínico
                    </a>
                <?php else: ?>
                    <a href="/index.php?route=login" class="btn btn-warning btn-lg fw-bold px-4">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Agendar Cita Ahora
                    </a>
                    <a href="/index.php?route=registro" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-person-plus me-2"></i>Crear Cuenta de Paciente
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-4 text-center">
            <div class="bg-white text-dark rounded-4 p-4 shadow">
                <i class="bi bi-hospital fs-1 text-primary"></i>
                <h5 class="fw-bold mt-2">Horario de Atención</h5>
                <p class="small text-muted mb-2">Lunes a Sábado: 08:00 AM - 08:00 PM</p>
                <hr>
                <div class="d-flex justify-content-around text-center">
                    <div>
                        <div class="fw-bold text-primary fs-5"><?= count($especialidades) ?></div>
                        <small class="text-muted">Especialidades</small>
                    </div>
                    <div>
                        <div class="fw-bold text-success fs-5"><?= count($medicos) ?></div>
                        <small class="text-muted">Especialistas</small>
                    </div>
                    <div>
                        <div class="fw-bold text-info fs-5">24/7</div>
                        <small class="text-muted">Citas Web</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ESPECIALIDADES MÉDICAS -->
<section id="especialidades" class="mb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h2 class="fw-bold text-primary mb-0"><i class="bi bi-clipboard2-pulse me-2"></i>Especialidades Médicas</h2>
            <p class="text-muted mb-0">Servicios clínicos con tarifas transparentes y atención personalizada</p>
        </div>
    </div>
    <div class="row g-3">
        <?php foreach ($especialidades as $esp): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card card-clinical h-100 p-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title fw-bold text-dark mb-0"><?= htmlspecialchars($esp['nombre'], ENT_QUOTES, 'UTF-8') ?></h5>
                        <span class="badge bg-primary-subtle text-primary fs-6">$<?= number_format((float)$esp['costo_consulta'], 2) ?> MXN</span>
                    </div>
                    <p class="card-text text-muted small mt-2"><?= htmlspecialchars($esp['descripcion'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- DIRECTORIO DE MÉDICOS CON FILTRO JS EN TIEMPO REAL (MANIPULACIÓN DEL DOM) -->
<section class="mb-5">
    <div class="card card-clinical p-4">
        <div class="row g-3 align-items-end mb-4">
            <div class="col-md-5">
                <h3 class="fw-bold text-primary mb-1"><i class="bi bi-person-lines-fill me-2"></i>Directorio de Especialistas</h3>
                <span id="contadorMedicos" class="badge bg-info text-dark"><?= count($medicos) ?> especialista(s) disponible(s)</span>
            </div>
            <div class="col-md-4">
                <label for="filtroEspecialidad" class="form-label small fw-semibold">Filtrar por Especialidad</label>
                <select id="filtroEspecialidad" class="form-select">
                    <option value="all">Todas las especialidades</option>
                    <?php foreach ($especialidades as $esp): ?>
                        <option value="<?= (int)$esp['id_especialidad'] ?>"><?= htmlspecialchars($esp['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="buscadorMedico" class="form-label small fw-semibold">Buscar Doctor</label>
                <input type="text" id="buscadorMedico" class="form-control" placeholder="Ej. Sofía, Carlos...">
            </div>
        </div>

        <div class="row g-3" id="listaMedicosGrid">
            <?php foreach ($medicos as $med): ?>
            <div class="col-md-6 col-lg-4 medico-item"
                 data-especialidad="<?= (int)$med['id_especialidad'] ?>"
                 data-nombre="<?= htmlspecialchars($med['nombre_completo'] . ' ' . $med['especialidad_nombre'], ENT_QUOTES, 'UTF-8') ?>">
                <div class="border rounded-3 p-3 h-100 bg-white">
                    <div class="d-flex align-items-center mb-2">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width:46px;height:46px;">
                            <i class="bi bi-person-fill fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0"><?= htmlspecialchars($med['nombre_completo'], ENT_QUOTES, 'UTF-8') ?></h6>
                            <small class="text-primary fw-semibold"><?= htmlspecialchars($med['especialidad_nombre'], ENT_QUOTES, 'UTF-8') ?></small>
                        </div>
                    </div>
                    <ul class="list-unstyled small text-muted mb-0 mt-2">
                        <li><i class="bi bi-award me-1"></i>Cédula: <?= htmlspecialchars($med['cedula_profesional'], ENT_QUOTES, 'UTF-8') ?></li>
                        <li><i class="bi bi-door-open me-1"></i><?= htmlspecialchars($med['consultorio'], ENT_QUOTES, 'UTF-8') ?></li>
                        <li><i class="bi bi-clock me-1"></i>Horario: <?= htmlspecialchars($med['horario_atencion'], ENT_QUOTES, 'UTF-8') ?></li>
                    </ul>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SECCIÓN DE INTEROPERABILIDAD: WEB SERVICES PROPIOS + CONSUMO DE WEB SERVICE EXTERNO -->
<section id="webservices" class="mb-4">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card card-clinical h-100 p-4">
                <h4 class="fw-bold text-primary"><i class="bi bi-braces-asterisk me-2"></i>Web Services REST Propios (JSON)</h4>
                <p class="small text-muted">Endpoints diseñados y expuestos por Clínica VitaSalud para interoperabilidad con aplicaciones móviles o sistemas externos:</p>
                <div class="list-group mb-3">
                    <a href="/api/medicos.php" target="_blank" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-success me-2">GET</span>
                            <code>/api/medicos.php</code>
                            <div class="small text-muted">Devuelve catálogo JSON de médicos y especialidades</div>
                        </div>
                        <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                    <a href="/api/citas.php" target="_blank" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-success me-2">GET / POST</span>
                            <code>/api/citas.php</code>
                            <div class="small text-muted">Consulta estadísticas, disponibilidad horaria y registra citas JSON</div>
                        </div>
                        <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card card-clinical h-100 p-4">
                <h4 class="fw-bold text-success"><i class="bi bi-capsule me-2"></i>Vademécum Farmacéutico (Web Service Externo)</h4>
                <p class="small text-muted">Consumo en tiempo real de la API pública internacional <strong>OpenFDA (api.fda.gov)</strong> mediante cURL + Fetch:</p>
                <div class="input-group mb-3">
                    <input type="text" id="inputMedicamento" class="form-control" value="ibuprofen" placeholder="Ej. ibuprofen, paracetamol, amoxicillin">
                    <button class="btn btn-success fw-semibold" type="button" id="btnBuscarFarmacia">
                        <i class="bi bi-search me-1"></i>Consultar API
                    </button>
                </div>
                <div id="resultadoFarmacia" class="bg-light rounded p-2" style="max-height:220px;overflow-y:auto;">
                    <small class="text-muted">Presiona "Consultar API" para obtener información farmacológica desde el servicio web externo.</small>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
