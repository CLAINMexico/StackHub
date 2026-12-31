<?php
/**
 * Funciones del dashboard.
 */

declare(strict_types=1);

const PROJECTS_DIR = '/var/www/html';

/** Lee una variable de entorno. */
function env(string $name, string $default = ''): string
{
    $value = getenv($name);

    return $value === false || $value === '' ? $default : $value;
}

/** Escapa un texto para mostrarlo en HTML. */
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Dirección de un archivo de assets. Cambia con cada edición para que el navegador no use una copia anterior. */
function asset(string $file): string
{
    return "/_stackhub/assets/$file?v=" . filemtime(__DIR__ . "/assets/$file");
}

/** Versión de Apache, por ejemplo 2.4.72. */
function apacheVersion(): string
{
    preg_match('/Apache\/([\d.]+)/', apache_get_version() ?: '', $match);

    return $match[1] ?? '';
}

/** Dirección completa. Omite el puerto cuando es el normal de http o https. */
function siteUrl(string $host, bool $https = true): string
{
    $port = $https ? env('APACHE_HTTPS_PORT', '443') : env('APACHE_HTTP_PORT', '80');
    $isDefault = $port === ($https ? '443' : '80');

    return ($https ? 'https://' : 'http://') . $host . ($isDefault ? '' : ":$port");
}

/** Hosts de APACHE_HOSTS como [host => destino]. */
function localHosts(): array
{
    $hosts = [];
    foreach (explode(',', env('APACHE_HOSTS')) as $entry) {
        [$host, $target] = array_map('trim', explode('=', $entry, 2)) + [1 => ''];
        if ($host !== '' && $target !== '') {
            $hosts[$host] = $target;
        }
    }

    return $hosts;
}

/** Servicios activos: php, node y los que están en COMPOSE_PROFILES. */
function activeServices(): array
{
    $profiles = array_map('trim', explode(',', env('COMPOSE_PROFILES')));
    $active = array_flip(['php', 'node', ...$profiles]);
    $services = array_intersect_key(require __DIR__ . '/services.php', $active);

    foreach ($services as &$service) {
        if (isset($service['target'])) {
            $host = array_search($service['target'], localHosts(), true);
            $service['page'] = match (true) {
                $host !== false => siteUrl($host),
                // Mismo dominio que el dashboard; el puerto indica la aplicación.
                $service['https'] ?? false => 'https://' . (array_search('.', localHosts(), true) ?: 'localhost') . ":{$service['port']}",
                default => 'http://localhost' . ($service['port'] === '80' ? '' : ":{$service['port']}"),
            };
        }
    }

    return $services;
}

/** Indica si un servicio está encendido. */
function isRunning(array $service): bool
{
    if (!isset($service['check'])) {
        return true;
    }

    [$host, $port] = $service['check'];
    // Docker solo resuelve el nombre de los contenedores encendidos. Si está apagado, lo busca
    // en internet; el límite de 1 segundo evita esa espera.
    exec('timeout 1 getent ahostsv4 ' . escapeshellarg($host), $output, $exitCode);
    if ($exitCode !== 0) {
        return false;
    }
    if ($port === null) {
        return true;
    }

    $connection = @fsockopen($host, $port, $code, $message, 1);
    if ($connection === false) {
        return false;
    }
    fclose($connection);

    return true;
}

/** Proyectos de PROJECTS_PATH, del modificado más reciente al más antiguo. */
function projects(): array
{
    $projects = [];
    foreach (glob(PROJECTS_DIR . '/*', GLOB_ONLYDIR) ?: [] as $path) {
        $projects[] = project($path);
    }
    usort($projects, fn (array $a, array $b): int => $b['modified'] <=> $a['modified']);

    return $projects;
}

/** Datos de un proyecto. */
function project(string $path): array
{
    $name = basename($path);
    $has = fn (string ...$files): bool => array_any($files, fn (string $file): bool => is_file("$path/$file"));

    $type = match (true) {
        $has('artisan') => 'Laravel',
        $has('index.php', 'public/index.php', 'composer.json') => 'PHP',
        $has('package.json') => 'Node',
        $has('compose.yaml', 'compose.yml', 'docker-compose.yaml', 'docker-compose.yml') => 'Docker',
        $has('index.html', 'public/index.html') => 'HTML',
        default => 'Carpeta',
    };

    // La fecha más reciente entre la carpeta y su contenido directo.
    $modified = max(array_map(
        fn (string $item): int => @filemtime($item) ?: 0,
        [$path, ...(glob("$path/*") ?: [])]
    ));

    $hasPublic = $has('public/index.php', 'public/index.html');
    $route = $hasPublic ? "$name/public" : $name;
    $host = projectHost($name);
    $folderUrl = '/' . implode('/', array_map(rawurlencode(...), explode('/', $route))) . '/';

    $url = match (true) {
        $host !== null => siteUrl($host),
        // Con carpeta "public", mi-app abre en mi-app.localhost.
        $hasPublic && preg_match('/^[a-z0-9]([a-z0-9-]*[a-z0-9])?$/', $name) === 1
            => siteUrl("$name.localhost", https: false),
        default => $folderUrl,
    };

    return [
        'name' => $name,
        'type' => $type,
        'route' => $route,
        'host' => $host,
        'url' => $url,
        'modified' => $modified,
        'hasPage' => $host !== null || $hasPublic || $has('index.php', 'index.html'),
    ];
}

/** Host de APACHE_HOSTS que apunta a la carpeta de un proyecto. */
function projectHost(string $name): ?string
{
    return array_find_key(
        localHosts(),
        fn (string $target): bool => $target === $name || str_starts_with($target, "$name/")
    );
}

/** Fecha como "29 dic 2026, 23:29". */
function shortDate(int $time): string
{
    $months = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];

    return date('j ', $time) . $months[(int) date('n', $time) - 1] . date(' Y, H:i', $time);
}
