<?php
namespace GGCom\Infolettre;

if (!defined('ABSPATH')) {
    exit;
}

class Router {
    public function __construct() {
        add_action('init', [$this, 'add_rewrite_rules']);
        add_filter('query_vars', [$this, 'add_query_vars']);
        add_filter('template_include', [$this, 'load_iframe_template']);
    }

    public function add_rewrite_rules(): void {
        add_rewrite_rule('^formulaire-cours-gratuit/vannerie/?$', 'index.php?ggcom_iframe_form=1', 'top');
    }

    public function add_query_vars(array $vars): array {
        $vars[] = 'ggcom_iframe_form';
        return $vars;
    }

    public function load_iframe_template(string $template): string {
        if (get_query_var('ggcom_iframe_form')) {
            return GGCOM_INFOLETTRE_PATH . 'templates/iframe-wrapper.php';
        }
        return $template;
    }

    public static function activate(): void {
        (new self())->add_rewrite_rules();
        flush_rewrite_rules();
    }
}
