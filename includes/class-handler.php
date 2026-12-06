<?php
namespace GGCom\Infolettre;

if (!defined('ABSPATH')) {
    exit;
}

class Handler {
    private const BREVO_API_URL = 'https://api.brevo.com/v3/contacts';
    private const BREVO_LIST_IDS = [ 9, 12 ];

    public function __construct() {
        add_action('wp_ajax_inscription_brevo_vannerie_sauvage', [$this, 'handle_submission']);
        add_action('wp_ajax_nopriv_inscription_brevo_vannerie_sauvage', [$this, 'handle_submission']);
    }

    /**
     * Traite la soumission AJAX du formulaire d'inscription
     */
    public function handle_submission(): void {
        // 1. Vérification du Nonce
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (empty($nonce) || !wp_verify_nonce($nonce, 'brevo_inscription_nonce')) {
            wp_send_json_error('Requête non autorisée.', 403);
        }

        // 2. Honeypot anti-bot
        if (!empty($_POST['website'])) {
            wp_send_json_error('Requête rejetée.', 400);
        }

        // 3. Nettoyage et validation des données
        $email  = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
        $prenom = isset($_POST['prenom']) ? sanitize_text_field(wp_unslash($_POST['prenom'])) : '';

        if (empty($email) || !is_email($email)) {
            wp_send_json_error('Adresse e-mail invalide.', 400);
        }

        // 4. Appel à l'API Brevo
        $brevo_success = $this->subscribe_to_brevo($email, $prenom);
        if (!$brevo_success) {
            wp_send_json_error('Impossible d’enregistrer l’adresse pour le moment.', 500);
        }

        // 5. Envoi de l'e-mail d'accès au cours
        $this->send_course_email($email, $prenom);

        wp_send_json_success('Inscription réussie.');
    }

    /**
     * Enregistre ou met à jour le contact dans Brevo
     */
    private function subscribe_to_brevo(string $email, string $prenom): bool {
        if (!defined('BREVO_API_KEY') || empty(BREVO_API_KEY)) {
            error_log('[GGCom Infolettre] BREVO_API_KEY manquante dans wp-config.php');
            return false;
        }

        $response = wp_remote_post(self::BREVO_API_URL, [
            'timeout' => 10,
            'headers' => [
                'api-key'      => BREVO_API_KEY,
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ],
            'body'    => wp_json_encode([
                'email'         => $email,
                'attributes'    => [
                    'PRENOM' => $prenom,
                ],
                'listIds'       => self::BREVO_LIST_IDS,
                'updateEnabled' => true,
            ]),
        ]);

        if (is_wp_error($response)) {
            error_log('[GGCom Infolettre] Erreur Brevo wp_remote_post : ' . $response->get_error_message());
            return false;
        }

        $code = wp_remote_retrieve_response_code($response);
        if ($code < 200 || $code >= 300) {
            error_log('[GGCom Infolettre] Réponse Brevo (' . $code . ') : ' . wp_remote_retrieve_body($response));
            return false;
        }

        return true;
    }

    /**
     * Envoie l'e-mail d'accès au cours de vannerie sauvage
     */
    private function send_course_email(string $email, string $prenom): bool {
        $subject    = '🌿 Accédez au cours : Vannerie sauvage';
        $course_url = home_url('/comment-acceder-au-cours-en-ligne-dessous-de-tasse-cordelettes/');
        $site_url   = home_url('/');

        // Chargement propre du template HTML de l'e-mail
        ob_start();
        include GGCOM_INFOLETTRE_PATH . 'templates/email-cours-vannerie.php';
        $message = ob_get_clean();

        $headers = [
            'Content-Type: text/html; charset=UTF-8',
            'From: Isabelle <hello@123niab.fr>',
            'Reply-To: Isabelle <hello@123niab.fr>',
        ];

        return wp_mail($email, $subject, $message, $headers);
    }
}
