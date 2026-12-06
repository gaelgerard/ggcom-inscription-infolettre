<?php
namespace GGCom\Infolettre;

if (!defined('ABSPATH')) {
    exit;
}

class Modal {
    public function __construct() {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('wp_footer', [$this, 'render_modal']);
    }

    private function should_display(): bool {
        if (is_admin() || get_query_var('ggcom_iframe_form')) {
            return false;
        }
        return true;
    }

    public function enqueue_assets(): void {
        if (!$this->should_display()) {
            return;
        }

        // Assets de la modale
        wp_enqueue_style(
            'ggcom-modal-css',
            GGCOM_INFOLETTRE_URL . 'assets/css/modal.min.css',
            [],
            GGCOM_INFOLETTRE_VERSION
        );

        wp_enqueue_script(
            'ggcom-modal-js',
            GGCOM_INFOLETTRE_URL . 'assets/js/modal.min.js',
            [],
            GGCOM_INFOLETTRE_VERSION,
            true
        );

        // Assets du formulaire (déjà enregistrés par Shortcode)
        wp_enqueue_style('ggcom-infolettre-css');
        wp_enqueue_script('ggcom-infolettre-js');
    }

    public function render_modal(): void {
        if (!$this->should_display()) {
            return;
        }

        include GGCOM_INFOLETTRE_PATH . 'templates/modal.php';
    }
}
