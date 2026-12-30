<?php
/**
 * Estructura común: navbar y contenido. Recibe $route, $page y $title de index.php.
 */

$active = fn (string $link): string => $route === $link ? ' class="uk-active"' : '';
$refresh = $page === 'projects' ? 'Actualizar Proyectos' : 'Actualizar Estatus de Servicios';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <link rel="icon" type="image/png" href="<?= asset('icono.png') ?>">
    <link rel="stylesheet" href="/_stackhub/uikit/css/uikit.min.css">
    <link rel="stylesheet" href="<?= asset('dashboard.css') ?>">
    <script>
        // Se aplica antes de pintar la página para evitar un destello.
        document.documentElement.dataset.theme = localStorage.getItem('stackhub-theme')
            || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    </script>
    <script src="/_stackhub/uikit/js/uikit.min.js" defer></script>
    <script src="/_stackhub/uikit/js/uikit-icons.min.js" defer></script>
    <script src="<?= asset('dashboard.js') ?>" defer></script>
</head>
<body>
    <header uk-sticky>
        <nav class="uk-navbar-container">
            <div class="uk-container">
                <div uk-navbar>
                    <div class="uk-navbar-left">
                        <a class="uk-navbar-item uk-logo uk-padding-remove-left sh-logo" href="/" aria-label="StackHub">
                            <img src="/_stackhub/assets/icono.png" width="46" height="46" alt="">
                            <span class="sh-name"></span>
                        </a>
                    </div>
                    <div class="uk-navbar-right">
                        <ul class="uk-navbar-nav uk-visible@m">
                            <li<?= $active('') ?>><a href="/" uk-icon="home" aria-label="Ir al Inicio" uk-tooltip="title: Ir al Inicio; pos: bottom"></a></li>
                            <li><button type="button" class="sh-refresh" uk-icon="refresh" aria-label="<?= $refresh ?>" uk-tooltip="title: <?= $refresh ?>; pos: bottom"></button></li>
                            <li<?= $active('servicios') ?>><a href="/servicios">Servicios</a></li>
                            <li<?= $active('proyectos') ?>><a href="/proyectos">Proyectos</a></li>
                        </ul>
                        <button id="theme" type="button" class="uk-navbar-item sh-theme" aria-label="Modo Claro / Oscuro" uk-tooltip="title: Modo Claro / Oscuro; pos: bottom">
                            <span class="sh-moon" uk-icon="moon"></span>
                            <span class="sh-sun" uk-icon="sun"></span>
                        </button>
                        <a class="uk-navbar-toggle uk-hidden@m" href="#menu" uk-navbar-toggle-icon uk-toggle aria-label="Abrir menú"></a>
                    </div>
                </div>
            </div>
        </nav>
        <div class="sh-line"></div>
    </header>

    <div id="menu" uk-offcanvas="flip: true; overlay: true">
        <div class="uk-offcanvas-bar">
            <button class="uk-offcanvas-close" type="button" uk-close aria-label="Cerrar menú"></button>
            <ul class="uk-nav uk-nav-default uk-margin-top">
                <li<?= $active('') ?>><a href="/"><span uk-icon="home"></span>Inicio</a></li>
                <li<?= $active('servicios') ?>><a href="/servicios"><span uk-icon="server"></span>Servicios</a></li>
                <li<?= $active('proyectos') ?>><a href="/proyectos"><span uk-icon="folder"></span>Proyectos</a></li>
                <li class="uk-nav-divider"></li>
                <li><button type="button" class="sh-refresh"><span uk-icon="refresh"></span><?= $refresh ?></button></li>
            </ul>
        </div>
    </div>

    <main>
<?php require __DIR__ . "/$page.php"; ?>
    </main>
</body>
</html>
