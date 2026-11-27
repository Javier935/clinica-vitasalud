<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Cita;
use App\Repositories\ClinicaRepository;
use App\Services\AuthService;

class PacienteController
{
    private ClinicaRepository $clinicaRepo;

    public function __construct()
    {
        $this->clinicaRepo = new ClinicaRepository();
    }

    public function dashboard(): void
    {
        $usuario        = AuthService::requerirRol(2);
        $especialidades = $this->clinicaRepo->listarEspecialidades();
        $medicos        = $this->clinicaRepo->listarMedicos();
        $misCitas       = $this->clinicaRepo->listarCitasPorPaciente((int) $usuario['id_usuario']);
        $mensaje        = $_GET['msg'] ?? null;
        $error          = $_GET['error'] ?? null;

        require __DIR__ . '/../Views/paciente/dashboard.php';
    }

    public function agendarCita(): void
    {
        $usuario = AuthService::requerirRol(2);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idMedico = (int) ($_POST['id_medico'] ?? 0);
            $fecha    = trim($_POST['fecha_cita'] ?? '');
            $hora     = trim($_POST['hora_cita'] ?? '');
            $motivo   = trim($_POST['motivo'] ?? '');

            if ($idMedico <= 0 || $fecha === '' || $hora === '' || mb_strlen($motivo) < 5) {
                header('Location: /index.php?route=paciente/dashboard&error=datos_invalidos');
                exit;
            }

            if ($fecha < date('Y-m-d')) {
                header('Location: /index.php?route=paciente/dashboard&error=fecha_pasada');
                exit;
            }

            if ($this->clinicaRepo->existeCruceHorario($idMedico, $fecha, $hora . ':00')) {
                header('Location: /index.php?route=paciente/dashboard&error=horario_ocupado');
                exit;
            }

            $cita = new Cita((int) $usuario['id_usuario'], $idMedico, $fecha, $hora, $motivo);
            $this->clinicaRepo->crearCita($cita);
        }
        header('Location: /index.php?route=paciente/dashboard&msg=cita_agendada');
        exit;
    }

    public function cancelarCita(): void
    {
        $usuario = AuthService::requerirRol(2);
        $idCita  = (int) ($_GET['id'] ?? 0);
        if ($idCita > 0) {
            $this->clinicaRepo->actualizarEstadoCita($idCita, 'Cancelada', (int) $usuario['id_usuario']);
        }
        header('Location: /index.php?route=paciente/dashboard&msg=cita_cancelada');
        exit;
    }
}
