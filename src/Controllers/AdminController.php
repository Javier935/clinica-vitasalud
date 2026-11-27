<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Medico;
use App\Repositories\ClinicaRepository;
use App\Repositories\UsuarioRepository;
use App\Services\AuthService;

class AdminController
{
    private ClinicaRepository $clinicaRepo;
    private UsuarioRepository $usuarioRepo;

    public function __construct()
    {
        $this->clinicaRepo = new ClinicaRepository();
        $this->usuarioRepo = new UsuarioRepository();
    }

    public function dashboard(): void
    {
        $usuario        = AuthService::requerirRol(1);
        $stats          = $this->clinicaRepo->obtenerEstadisticas();
        $especialidades = $this->clinicaRepo->listarEspecialidades();
        $medicos        = $this->clinicaRepo->listarMedicos();
        $citas          = $this->clinicaRepo->listarTodasLasCitas();
        $pacientes      = $this->usuarioRepo->listarPacientes();
        $mensaje        = $_GET['msg'] ?? null;

        require __DIR__ . '/../Views/admin/dashboard.php';
    }

    public function crearMedico(): void
    {
        AuthService::requerirRol(1);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $medico = new Medico(
                (int) ($_POST['id_especialidad'] ?? 1),
                $_POST['nombre_completo'] ?? '',
                $_POST['cedula_profesional'] ?? '',
                $_POST['correo'] ?? '',
                $_POST['consultorio'] ?? 'Consultorio 101',
                $_POST['horario_atencion'] ?? '09:00 - 17:00',
                $_POST['telefono'] ?? null
            );
            $this->clinicaRepo->crearMedico($medico);
        }
        header('Location: /index.php?route=admin/dashboard&msg=medico_creado');
        exit;
    }

    public function eliminarMedico(): void
    {
        AuthService::requerirRol(1);
        $id = (int) ($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->clinicaRepo->eliminarMedico($id);
        }
        header('Location: /index.php?route=admin/dashboard&msg=medico_eliminado');
        exit;
    }

    public function crearEspecialidad(): void
    {
        AuthService::requerirRol(1);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->clinicaRepo->crearEspecialidad(
                $_POST['nombre'] ?? '',
                $_POST['descripcion'] ?? '',
                (float) ($_POST['costo_consulta'] ?? 500)
            );
        }
        header('Location: /index.php?route=admin/dashboard&msg=especialidad_creada');
        exit;
    }

    public function cambiarEstadoCita(): void
    {
        AuthService::requerirRol(1);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idCita = (int) ($_POST['id_cita'] ?? 0);
            $estado = $_POST['estado'] ?? 'Pendiente';
            if ($idCita > 0 && in_array($estado, ['Pendiente', 'Confirmada', 'Completada', 'Cancelada'], true)) {
                $this->clinicaRepo->actualizarEstadoCita($idCita, $estado);
            }
        }
        header('Location: /index.php?route=admin/dashboard&msg=cita_actualizada');
        exit;
    }

    public function guardarHistorial(): void
    {
        AuthService::requerirRol(1);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idCita = (int) ($_POST['id_cita'] ?? 0);
            if ($idCita > 0) {
                $this->clinicaRepo->guardarHistorialMedico(
                    $idCita,
                    $_POST['diagnostico'] ?? '',
                    $_POST['tratamiento'] ?? '',
                    $_POST['medicamento_recetado'] ?? '',
                    $_POST['notas_adicionales'] ?? ''
                );
            }
        }
        header('Location: /index.php?route=admin/dashboard&msg=historial_guardado');
        exit;
    }
}
