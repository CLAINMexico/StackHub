<?php
/**
 * Estado de un servicio en JSON, por ejemplo status.php?service=mysql
 */

declare(strict_types=1);

require __DIR__ . '/functions.php';

$service = activeServices()[$_GET['service'] ?? ''] ?? null;

header('Content-Type: application/json');
header('Cache-Control: no-store');

if ($service === null) {
    http_response_code(404);
    echo json_encode(['error' => 'El servicio no existe.']);
    exit;
}

echo json_encode(['running' => isRunning($service)]);
