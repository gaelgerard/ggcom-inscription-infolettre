<?php

/**
 * Template du formulaire d'inscription à l'infolettre Vannerie.
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="ggcom-infolettre-wrapper">
    <div class="ggcom-infolettre-form-container">
        <form class="ggcom-infolettre-form" data-ajax-url="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" novalidate>
            <input type="hidden" name="action" value="inscription_brevo_vannerie_sauvage">
            <?php wp_nonce_field('brevo_inscription_nonce', 'nonce'); ?>

            <!-- Champ Honeypot anti-bot (caché aux humains, rempli par les robots) -->
            <div style="position: absolute; left: -5000px;" aria-hidden="true">
                <label for="ggcom-website">Site web</label>
                <input type="text" id="ggcom-website" name="website" tabindex="-1" autocomplete="off">
            </div>

                       <div class="ggcom-form-group">
                <div class="ggcom-infolettre-form-block ggcom-infolettre-title">
                    <p>Cours en ligne</p>
                </div>
            </div>

            <div class="ggcom-form-group">
                <div class="ggcom-infolettre-form-block ggcom-infolettre-subtitle">
                    <div class="ggcom-infolettre-text-form-block">
                        <p>Reçois ton lien pour accéder au cours en ligne</p>
                        <p>🌿<strong>Apprendre la vannerie sauvage avec des feuilles : dessous de tasse et cordelettes</strong>🌿</p>
                    </div>
                </div>
            </div>

            <div class="ggcom-form-group">
                <div class="ggcom-infolettre-input ggcom-infolettre-form-block">
                    <div class="ggcom-infolettre-entry ggcom-infolettre-entry-block">
            <div class="ggcom-form-feedback" role="status" aria-live="polite" hidden></div>

                        <div class="ggcom-infolettre-label-row">
                            <label class="ggcom-infolettre-entry-label" for="email" data-required="*">Entre ton e-mail</label>
                            <div class="ggcom-infolettre-entry-field">
                                <input class="ggcom-infolettre-input" type="email" id="email" name="email" autocomplete="email" placeholder="email" data-required="true" required />
                            </div>
                        </div>
                        <label class="ggcom-infolettre-entry-error ggcom-infolettre-entry-error-primary"></label>
                        <label class="ggcom-infolettre-entry-specification">
                            Merci de renseigner ton adresse email indispensable pour t'inscrire. Ex. : abc@xyz.com
                        </label>
                    </div>
                </div>
            </div>

            <div class="ggcom-form-group">
                <div class="ggcom-infolettre-input ggcom-infolettre-form-block">
                    <div class="ggcom-infolettre-entry ggcom-infolettre-entry-block">
                        <div class="ggcom-infolettre-label-row">
                            <label class="ggcom-infolettre-entry-label" for="prenom" data-required="*">Entre ton Prénom</label>
                            <div class="ggcom-infolettre-entry-field">
                                <input class="ggcom-infolettre-input" maxlength="200" type="text" id="prenom" name="prenom" autocomplete="given-name" placeholder="prenom" data-required="true" required />
                            </div>
                        </div>
                        <label class="ggcom-infolettre-entry-error ggcom-infolettre-entry-error-primary"></label>
                        <label class="ggcom-infolettre-entry-specification">
                            Nous avons également besoin de ton prénom pour personnaliser l'expérience
                        </label>
                    </div>
                </div>
            </div>


            <div class="ggcom-form-group ggcom-consent">
                <label>
                    <input type="checkbox" name="consent" required>
                    <span>J'accepte de recevoir les emails de 123 Nous Irons aux Bois conformément à sa politique de confidentialité.</span>
                </label>
                <button type="submit" class="ggcom-submit-btn">
                    <span class="ggcom-btn-text">Recevoir le cours gratuit</span>
                    <span class="ggcom-btn-loader" hidden>Envoi en cours...</span>
                </button>
            </div>


        </form>
    </div>
</div>