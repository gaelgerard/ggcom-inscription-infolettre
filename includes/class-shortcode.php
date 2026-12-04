<?php
namespace GGCom\Infolettre;

if (!defined('ABSPATH')) {
    exit;
}

class Shortcode {
    public function __construct() {
        add_action('wp_enqueue_scripts', [$this, 'register_assets']);
        add_shortcode('ggcom_infolettre', [$this, 'render']);
    }

    /**
     * Enregistre les assets sans les charger sur tout le site
     */
    public function register_assets(): void {
        wp_register_style(
            'ggcom-infolettre-css',
            GGCOM_INFOLETTRE_URL . 'assets/css/form.min.css',
            [],
            GGCOM_INFOLETTRE_VERSION
        );

        wp_register_script(
            'ggcom-infolettre-js',
            GGCOM_INFOLETTRE_URL . 'assets/js/form.min.js',
            [],
            GGCOM_INFOLETTRE_VERSION,
            true // Charge le script dans le pied de page (footer)
        );
    }

    /**
     * Affiche le formulaire via le shortcode [ggcom_infolettre]
     */
    public function render(array $atts = []): string {
        // Charge les fichiers CSS et JS uniquement quand le shortcode est appelé
        wp_enqueue_style('ggcom-infolettre-css');
        wp_enqueue_script('ggcom-infolettre-js');

        ob_start();
        include GGCOM_INFOLETTRE_PATH . 'templates/form-content.php';
        return ob_get_clean();
    }
}
