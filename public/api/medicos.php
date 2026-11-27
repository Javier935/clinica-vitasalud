<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/autoload.php';

use App\Repositories\ClinicaRepository;

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

try {
    $repo = new ClinicaRepository();
    $idEspecialidad = isset($_GET['especialidad']) ? (int) $_GET['especialidad'] : null;
    $medicos = $repo->listarMedicos($idEspecialidad);
    $especialidades = $repo->listarEspecialidades();

    echo json_encode([
        'status'         => 'success',
        'service'        => 'VitaSalud REST API - Directorio Médico v1.0',
        'timestamp'      => date('c'),
        'total_medicos'  => count($medicos),
        'especialidades' => $especialidades,
        'medicos'        => $medicos,
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
}
