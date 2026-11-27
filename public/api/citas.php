<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/autoload.php';

use App\Models\Cita;
use App\Repositories\ClinicaRepository;
use App\Services\AuthService;

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

try {
    $repo = new ClinicaRepository();
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') {
        $idMedico = isset($_GET['id_medico']) ? (int) $_GET['id_medico'] : 0;
        $fecha    = trim($_GET['fecha'] ?? '');

        if ($idMedico > 0 && $fecha !== '') {
            // Verifica horarios ocupados de un médico en una fecha específica
            $todas = $repo->listarTodasLasCitas();
            $ocupadas = [];
            foreach ($todas as $c) {
                if ((int) $c['id_medico'] === $idMedico && $c['fecha_cita'] === $fecha && $c['estado'] !== 'Cancelada') {
                    $ocupadas[] = substr($c['hora_cita'], 0, 5);
                }
            }
            echo json_encode([
                'status'           => 'success',
                'service'          => 'VitaSalud REST API - Disponibilidad de Citas v1.0',
                'id_medico'        => $idMedico,
                'fecha'            => $fecha,
                'horas_ocupadas'   => $ocupadas,
                'disponible_general' => count($ocupadas) < 8,
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }

        $stats = $repo->obtenerEstadisticas();
        echo json_encode([
            'status'       => 'success',
            'service'      => 'VitaSalud REST API - Estadísticas y Agenda v1.0',
            'estadisticas' => $stats,
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    if ($method === 'POST') {
        $usuario = AuthService::usuarioActual();
        $payload = json_decode(file_get_contents('php://input'), true) ?? $_POST;

        $idPaciente = $usuario ? (int) $usuario['id_usuario'] : (int) ($payload['id_paciente'] ?? 0);
        $idMedico   = (int) ($payload['id_medico'] ?? 0);
        $fecha      = trim((string) ($payload['fecha_cita'] ?? ''));
        $hora       = trim((string) ($payload['hora_cita'] ?? ''));
        $motivo     = trim((string) ($payload['motivo'] ?? ''));

        if ($idPaciente <= 0 || $idMedico <= 0 || $fecha === '' || $hora === '' || mb_strlen($motivo) < 5) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Parámetros incompletos o inválidos para agendar la cita.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if ($repo->existeCruceHorario($idMedico, $fecha, strlen($hora) === 5 ? $hora . ':00' : $hora)) {
            http_response_code(409);
            echo json_encode(['status' => 'error', 'message' => 'El médico ya tiene una cita registrada en esa fecha y hora.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $cita = new Cita($idPaciente, $idMedico, $fecha, $hora, $motivo);
        $nuevoId = $repo->crearCita($cita);

        http_response_code(201);
        echo json_encode([
            'status'  => 'created',
            'message' => 'Cita registrada correctamente vía Web Service REST.',
            'id_cita' => $nuevoId,
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Método HTTP no permitido']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
