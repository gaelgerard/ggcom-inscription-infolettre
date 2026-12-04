<?php
/**
 * Template HTML de la fenêtre modale différée.
 *
 * @var string $iframe_url
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<div id="ggcom-modal-overlay" class="ggcom-modal-overlay" role="dialog" aria-modal="true" aria-label="Inscription à l'infolettre">
    <div id="ggcom-modal-content" class="ggcom-modal-content">
        <button type="button" id="ggcom-modal-close" class="ggcom-modal-close" aria-label="Fermer la fenêtre">&times;</button>
        <iframe id="ggcom-modal-iframe" class="ggcom-modal-iframe" data-src="<?php echo esc_url($iframe_url); ?>" title="Formulaire d'inscription à l'infolettre"></iframe>
    </div>
</div>
