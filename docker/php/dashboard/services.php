<?php
/**
 * Servicios que muestra el dashboard.
 *
 * Los datos vienen de las variables de entorno que compose.yaml le pasa al contenedor
 * php. Aquí nunca se incluyen usuarios ni passwords.
 *
 * - check:  host y puerto dentro de Docker para saber si está encendido. Node no tiene
 *           puerto porque solo responde cuando ejecutas una aplicación.
 * - target: destino que se busca en APACHE_HOSTS para mostrar su host.
 * - port:   puerto en tu equipo, para cuando no tiene un host.
 * - https:  sin un host propio, abre por HTTPS en el dominio del dashboard y su puerto. La
 *           aplicación debe servir HTTPS.
 * - button: texto del botón. "url" es su destino; si falta, abre la página del servicio.
 *           "tooltip" es el texto que aparece al poner el mouse sobre el botón.
 */

declare(strict_types=1);

$databaseHost = env('DASHBOARD_DB_HOST', 'localhost');

return [
    'php' => [
        'name' => 'PHP y Apache',
        'version' => 'PHP ' . PHP_VERSION . ' · Apache ' . apacheVersion(),
        'icon' => 'code',
        'target' => '.',
        'port' => env('APACHE_HTTP_PORT', '80'),
        'button' => 'phpinfo()',
        'tooltip' => 'Ver la configuración de PHP',
        'url' => '/servicios/php/phpinfo',
    ],
    'node' => [
        'name' => 'Node.js',
        'version' => 'Node ' . env('NODE_VERSION') . ' · PNPM ' . env('PNPM_VERSION'),
        'icon' => 'bolt',
        'check' => ['node', null],
        'target' => 'node:3000',
        'port' => env('NODE_PORT', '3000'),
        'https' => true,
    ],
    'postgres' => [
        'name' => 'PostgreSQL',
        'version' => 'Versión ' . env('POSTGRES_VERSION'),
        'icon' => 'database',
        'check' => ['postgres', 5432],
        'copy' => $databaseHost . ':' . env('POSTGRES_PORT', '5432'),
    ],
    'mysql' => [
        'name' => 'MySQL',
        'version' => 'Versión ' . env('MYSQL_VERSION'),
        'icon' => 'database',
        'check' => ['mysql', 3306],
        'copy' => $databaseHost . ':' . env('MYSQL_PORT', '3306'),
    ],
    'mssql' => [
        'name' => 'SQL Server',
        // 2025-CU11-GDR1-ubuntu-24.04 se muestra como 2025 CU11.
        'version' => 'Versión ' . implode(' ', array_slice(explode('-', env('MSSQL_VERSION')), 0, 2)),
        'icon' => 'database',
        'check' => ['mssql', 1433],
        'copy' => $databaseHost . ':' . env('MSSQL_PORT', '1433'),
    ],
    'mongo' => [
        'name' => 'MongoDB',
        'version' => 'Versión ' . env('MONGO_VERSION'),
        'icon' => 'database',
        'check' => ['mongo', 27017],
        'copy' => $databaseHost . ':' . env('MONGO_PORT', '27017'),
    ],
    'redis' => [
        'name' => 'Redis',
        'version' => 'Versión ' . env('REDIS_VERSION'),
        'icon' => 'server',
        'check' => ['redis', 6379],
        'copy' => $databaseHost . ':' . env('REDIS_PORT', '6379'),
    ],
    'mailpit' => [
        'name' => 'Mailpit',
        'version' => 'Versión ' . ltrim(env('MAILPIT_VERSION'), 'v'),
        'icon' => 'mail',
        'check' => ['mailpit', 8025],
        'target' => 'mailpit:8025',
        'port' => env('MAIL_WEB_PORT', '8025'),
        'button' => 'Ver correos',
        'tooltip' => 'Ver los correos de prueba',
    ],
    'minio' => [
        'name' => 'MinIO',
        // RELEASE.2026-12-26T00-00-00Z se muestra como 2026-12-26.
        'version' => 'Versión ' . preg_replace('/^RELEASE\.|T.*$/', '', env('MINIO_VERSION')),
        'icon' => 'cloud-upload',
        'check' => ['minio', 9001],
        'target' => 'minio:9001',
        'port' => env('MINIO_CONSOLE_PORT', '9001'),
        'button' => 'Abrir consola',
        'tooltip' => 'Abrir la consola de MinIO',
    ],
];
