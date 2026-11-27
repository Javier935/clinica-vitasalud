<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/autoload.php';

use App\Services\FarmaciaExternalService;

header('Content-Type: application/json; charset=utf-8');

$q = trim($_GET['q'] ?? 'ibuprofen');
$service = new FarmaciaExternalService();
echo json_encode($service->buscarMedicamento($q), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
