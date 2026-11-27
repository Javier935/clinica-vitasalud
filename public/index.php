<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\PacienteController;
use App\Repositories\ClinicaRepository;
use App\Services\AuthService;

AuthService::iniciarSesionSegura();

$route = $_GET['route'] ?? 'home';

try {
    switch ($route) {
        case 'home':
            $usuarioActual = AuthService::usuarioActual();
            $dbError = null;
            $especialidades = [];
            $medicos = [];
            try {
                $repo = new ClinicaRepository();
                $especialidades = $repo->listarEspecialidades();
                $medicos = $repo->listarMedicos();
            } catch (Throwable $e) {
                $dbError = $e->getMessage();
            }
            require __DIR__ . '/../src/Views/home/index.php';
            break;

        case 'login':
            (new AuthController())->mostrarLogin();
            break;

        case 'login/post':
            (new AuthController())->procesarLogin();
            break;

        case 'registro':
            (new AuthController())->mostrarRegistro();
            break;

        case 'registro/post':
            (new AuthController())->procesarRegistro();
            break;

        case 'logout':
            (new AuthController())->logout();
            break;

        // Rutas Administrador
        case 'admin/dashboard':
            (new AdminController())->dashboard();
            break;
        case 'admin/medico/crear':
            (new AdminController())->crearMedico();
            break;
        case 'admin/medico/eliminar':
            (new AdminController())->eliminarMedico();
            break;
        case 'admin/especialidad/crear':
            (new AdminController())->crearEspecialidad();
            break;
        case 'admin/cita/estado':
            (new AdminController())->cambiarEstadoCita();
            break;
        case 'admin/historial/guardar':
            (new AdminController())->guardarHistorial();
            break;

        // Rutas Paciente (Usuario normal)
        case 'paciente/dashboard':
            (new PacienteController())->dashboard();
            break;
        case 'paciente/cita/agendar':
            (new PacienteController())->agendarCita();
            break;
        case 'paciente/cita/cancelar':
            (new PacienteController())->cancelarCita();
            break;

        default:
            http_response_code(404);
            echo '<h1>404 - Página no encontrada</h1><a href="/index.php?route=home">Volver al inicio</a>';
            break;
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo '<div style="font-family:sans-serif;padding:2rem;max-width:700px;margin:2rem auto;border:1px solid #f5c2c7;background:#f8d7da;color:#842029;border-radius:8px;">';
    echo '<h2>Error interno del sistema</h2>';
    echo '<p>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<a href="/index.php?route=home">Regresar al inicio</a></div>';
}
