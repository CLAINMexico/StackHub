<?php
/**
 * Proyectos: carpetas de PROJECTS_PATH.
 */

$projects = projects();
$total = count($projects);
$types = array_unique(array_column($projects, 'type'));
sort($types);
?>
        <div class="sh-hero">
            <div class="uk-container">
                <div class="uk-flex-middle" uk-grid>
                    <div class="uk-width-expand@m">
                        <h1 class="uk-margin-small-bottom">Proyectos</h1>
                        <p id="count" class="uk-margin-remove"><?= $total === 1 ? '1 proyecto' : "$total proyectos" ?> en tu carpeta</p>
                    </div>
                    <div class="uk-width-auto@m">
                        <form class="uk-search uk-search-default uk-width-medium" role="search">
                            <span uk-search-icon></span>
                            <input id="search" class="uk-search-input" type="search" placeholder="Buscar proyecto" aria-label="Buscar proyecto">
                        </form>
                        <div id="tags" class="sh-tags uk-flex uk-flex-wrap uk-width-medium" role="group" aria-label="Filtrar por tipo">
<?php foreach ($types as $type): ?>
                            <button type="button" class="uk-label sh-<?= strtolower($type) ?>" data-type="<?= $type ?>" aria-pressed="false"><?= $type ?></button>
<?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="uk-container sh-pull uk-margin-large-bottom">
            <div id="list" class="uk-card uk-card-default uk-border-rounded sh-table uk-overflow-auto">
<?php if ($total > 0): ?>
                <table class="uk-table uk-table-divider uk-table-middle uk-margin-remove">
                    <thead>
                        <tr><th>Nombre</th><th>Tipo</th><th>Ruta</th><th>Modificado</th><th></th></tr>
                    </thead>
                    <tbody id="projects">
<?php foreach ($projects as $project): ?>
                        <tr data-type="<?= $project['type'] ?>">
                            <td class="uk-text-nowrap uk-text-bold"><span class="uk-margin-small-right" uk-icon="folder"></span><span><?= e($project['name']) ?></span></td>
                            <td><span class="uk-label sh-<?= strtolower($project['type']) ?>"><?= $project['type'] ?></span></td>
                            <td class="uk-text-nowrap">
<?php if ($project['host'] !== null): ?>
                                <a class="sh-host" href="<?= e($project['url']) ?>" target="_blank" rel="noopener"><?= e($project['host']) ?></a>
<?php else: ?>
                                <code><?= e($project['route']) ?></code>
<?php endif; ?>
                            </td>
                            <td class="uk-text-nowrap uk-text-muted"><span><?= shortDate($project['modified']) ?></span></td>
                            <td class="uk-text-right">
                                <a class="uk-button uk-button-primary uk-button-small uk-text-nowrap" href="<?= e($project['url']) ?>" target="_blank" rel="noopener" uk-tooltip="title: <?= $project['hasPage'] ? 'Abrir el proyecto' : 'Ver los archivos' ?> en una pestaña nueva; pos: bottom"><?= $project['hasPage'] ? 'Abrir' : 'Ver archivos' ?> <span uk-icon="icon: arrow-up-right; ratio: 0.8"></span></a>
                            </td>
                        </tr>
<?php endforeach; ?>
                    </tbody>
                </table>
                <p id="empty" class="uk-text-center uk-text-muted uk-margin" hidden>Ningún proyecto coincide con tu búsqueda o tus filtros.</p>
<?php else: ?>
                <p class="uk-text-center uk-text-muted uk-margin">Aún no hay proyectos. Crea una carpeta en <code>PROJECTS_PATH</code> y aparecerá aquí.</p>
<?php endif; ?>
            </div>
        </div>
