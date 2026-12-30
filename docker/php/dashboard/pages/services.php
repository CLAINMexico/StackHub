<?php
/**
 * Servicios de StackHub. Se muestra en / y en /servicios. assets/dashboard.js actualiza su estado.
 */

$services = activeServices();
?>
        <div class="sh-hero">
            <div class="uk-container">
                <div class="uk-flex-middle" uk-grid>
                    <div class="uk-width-expand@m">
                        <h1 id="summary" class="uk-margin-small-bottom" aria-live="polite">Revisando tu ambiente</h1>
                        <p class="uk-margin-remove">All your stacks. One hub.</p>
                    </div>
                    <div class="uk-width-auto@m">
                        <div class="sh-number"><span id="running">–</span> de <?= count($services) ?></div>
                        servicios encendidos
                    </div>
                </div>
            </div>
        </div>
        <div class="uk-container sh-pull uk-margin-large-bottom">
            <div class="uk-grid-small uk-child-width-1-2@s uk-child-width-1-3@m uk-grid-match" uk-grid>
<?php foreach ($services as $id => $service): ?>
                <div>
                    <div class="uk-card uk-card-default uk-card-hover uk-card-small uk-card-body uk-border-rounded" data-service="<?= e($id) ?>">
                        <div class="uk-flex uk-flex-between uk-flex-middle">
                            <span class="sh-icon uk-border-rounded" uk-icon="icon: <?= e($service['icon']) ?>; ratio: 1.1"></span>
                            <span class="sh-status uk-text-small uk-text-bold" uk-tooltip="title: Revisando el servicio; pos: bottom">Revisando</span>
                        </div>
                        <h2 class="uk-h4 uk-margin-small-top uk-margin-remove-bottom"><?= e($service['name']) ?></h2>
                        <p class="uk-text-small uk-text-muted uk-margin-remove"><?= e($service['version']) ?></p>
                        <div class="sh-actions uk-flex uk-flex-between uk-flex-middle uk-flex-wrap">
<?php if (isset($service['copy'])): ?>
                            <button type="button" class="sh-host" data-copy="<?= e($service['copy']) ?>" uk-tooltip="title: Copiar dirección; pos: bottom"><?= e($service['copy']) ?> <span uk-icon="icon: copy; ratio: 0.75"></span></button>
<?php else: ?>
                            <a class="sh-host" href="<?= e($service['page']) ?>" target="_blank" rel="noopener" uk-tooltip="title: Abrir en una pestaña nueva; pos: bottom"><?= e(preg_replace('/^https?:\/\//', '', $service['page'])) ?></a>
<?php endif; ?>
<?php if (isset($service['button'])): ?>
                            <a class="uk-button uk-button-primary uk-button-small" href="<?= e($service['url'] ?? $service['page']) ?>" target="_blank" rel="noopener" uk-tooltip="title: <?= e($service['tooltip']) ?>; pos: bottom"><?= e($service['button']) ?> <span uk-icon="icon: arrow-up-right; ratio: 0.8"></span></a>
<?php endif; ?>
                        </div>
                    </div>
                </div>
<?php endforeach; ?>
            </div>
        </div>
