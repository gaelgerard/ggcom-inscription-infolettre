<?php
/**
 * Plugin Name:       GGCom - Inscription Infolettre
 * Plugin URI:        https://github.com
 * Description:       Gestion des formulaires d'inscription à l'infolettre (shortcode et route iframe).
 * Version:           1.0.0
 * Author:            Gaël GERARD
 * Text Domain:       ggcom-infolettre
 * Requires PHP:      8.0
 */

namespace GGCom\Infolettre;

if (!defined('ABSPATH')) {
    exit; // Sécurité : empêche l'accès direct au fichier
}

// Constantes du plugin
define('GGCOM_INFOLETTRE_VERSION', '1.0.72');
define('GGCOM_INFOLETTRE_PATH', plugin_dir_path(__FILE__));
define('GGCOM_INFOLETTRE_URL', plugin_dir_url(__FILE__));

// Chargement des classes
require_once GGCOM_INFOLETTRE_PATH . 'includes/class-router.php';
require_once GGCOM_INFOLETTRE_PATH . 'includes/class-shortcode.php';
require_once GGCOM_INFOLETTRE_PATH . 'includes/class-handler.php';
require_once GGCOM_INFOLETTRE_PATH . 'includes/class-modal.php';

// Initialisation du plugin
add_action('plugins_loaded', function () {
    new Router();
    new Shortcode();
    new Handler();
    new Modal();
    });

// Hooks d'activation / désactivation pour les permaliens
register_activation_hook(__FILE__, [Router::class, 'activate']);
register_deactivation_hook(__FILE__, 'flush_rewrite_rules');
