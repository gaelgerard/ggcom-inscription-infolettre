<?php

namespace GGCom\Infolettre;

if (!defined('ABSPATH')) {
    exit;
}

class Modal
{
    public function __construct()
    {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('wp_footer', [$this, 'render_modal']);
    }

    /**
     * Vérifie si la modale doit être affichée sur la page courante
     */
    private function should_display(): bool
    {
        // 1. Exclure l'admin, la variable de requête et la page spécifique (sans les slashs)
        if (
            is_admin() ||
            get_query_var('ggcom_iframe_form') ||
            is_page('cours-en-ligne-gratuit-apprendre-la-vannerie-sauvage-avec-des-feuilles-dessous-de-tasse-et-cordelettes') ||
            is_page('comment-acceder-au-cours-en-ligne-dessous-de-tasse-cordelettes')
        ) {
            return false;
        }

        // 2. Exclusions WooCommerce (Fiches produits + Tunnel de vente)
        if (function_exists('is_woocommerce')) {
            if (
                is_product() ||  // Toutes les fiches produits
                is_cart() ||     // Page panier
                is_checkout()    // Page de commande + page de confirmation (remerciement)
            ) {
                return false;
            }
        }

        return true;
    }


    /**
     * Charge le CSS et le JS de la modale uniquement sur le front-end
     */
    public function enqueue_assets(): void
    {
        if (!$this->should_display()) {
            return;
        }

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
    }

    /**
     * Injecte le HTML de la modale dans le footer
     */
    public function render_modal(): void
    {
        if (!$this->should_display()) {
            return;
        }

        $iframe_url = home_url('/formulaire-cours-gratuit/vannerie/');
        include GGCOM_INFOLETTRE_PATH . 'templates/modal.php';
    }
}
