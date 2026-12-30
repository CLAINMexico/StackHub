<?php
/**
 * Configuración y extensiones de PHP.
 */

declare(strict_types=1);

ob_start();
phpinfo();
// phpinfo() genera la página completa. Aquí solo se agrega el icono de la pestaña.
echo str_replace('</head>', '<link rel="icon" type="image/svg+xml" href="' . asset('php.svg') . '" /></head>', ob_get_clean());
