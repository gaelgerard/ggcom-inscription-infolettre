<?php
/**
 * Template HTML de la fenêtre modale différée (sans iframe).
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<div id="ggcom-modal-overlay" class="ggcom-modal-overlay" role="dialog" aria-modal="true" aria-label="Inscription à l'infolettre">
    <div id="ggcom-modal-content" class="ggcom-modal-content">
        <button type="button" id="ggcom-modal-close" class="ggcom-modal-close" aria-label="Fermer la fenêtre">&times;</button>
        <?php include GGCOM_INFOLETTRE_PATH . 'templates/form-content.php'; ?>
    </div>
</div>
