<?php
/**
 * Dashboard de StackHub.
 *
 * Apache envía aquí las rutas del dashboard. Ver apache/dashboard.conf.
 */

declare(strict_types=1);

require __DIR__ . '/functions.php';

$route = trim((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

if ($route === 'servicios/php/phpinfo') {
    require __DIR__ . '/phpinfo.php';
    exit;
}

[$page, $title] = match ($route) {
    'proyectos' => ['projects', 'Proyectos | StackHub'],
    'servicios' => ['services', 'Servicios | StackHub'],
    default => ['services', 'StackHub'],
};

require __DIR__ . '/pages/layout.php';
