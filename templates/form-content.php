<?php

/**
 * Template du formulaire d'inscription à l'infolettre Vannerie.
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="ggcom-infolettre-wrapper">
    <div class="ggcom-infolettre-form-container hidden-if-modal">
        <div id="form-image-container" class="sib-image-container" style="">
            <img src="<?php echo GGCOM_INFOLETTRE_URL; ?>/assets/images/vannerie-feuilles-tressees.jpg" style="display: block; object-fit: cover; width: 100%; height: 184px;" alt="" title="">
        </div>
        <form class="ggcom-infolettre-form" data-ajax-url="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" novalidate>
            <input type="hidden" name="action" value="inscription_brevo_vannerie_sauvage">
            <?php wp_nonce_field('brevo_inscription_nonce', 'nonce'); ?>

            <!-- Champ Honeypot anti-bot (caché aux humains, rempli par les robots) -->
            <div style="position: absolute; left: -5000px;" aria-hidden="true">
                <label for="ggcom-website">Site web</label>
                <input type="text" id="ggcom-website" name="website" tabindex="-1" autocomplete="off">
            </div>
            <div class="ggcom-form-headings hidden-if-modal">
                <div class="ggcom-infolettre-form-block ggcom-infolettre-title">
                    <p>Apprends à tresser avec des feuilles</p>
                </div>
            </div>

            <div class="ggcom-form-headings hidden-if-modal">
                <div class="ggcom-infolettre-form-block ggcom-infolettre-subtitle">
                    <div class="ggcom-infolettre-text-form-block">
                        <p>Un cours gratuit en 9 leçons pour faire tes premiers pas en vannerie sauvage et fabriquer des dessous de tasse et des cordelettes.</p>
                        <p>Reçois ton lien pour accéder au cours en ligne</p>
                        <p>🌿<strong>Apprendre la vannerie sauvage avec des feuilles : dessous de tasse et cordelettes</strong>🌿</p>
                    </div>
                </div>
            </div>

            <div class="ggcom-form-headings shown-if-modal">
                <div class="ggcom-infolettre-form-block ggcom-infolettre-title">
                    <p>🌿 Bienvenue !</p>
                </div>
            </div>

            <div class="ggcom-form-headings shown-if-modal">
                <div class="ggcom-infolettre-form-block ggcom-infolettre-subtitle">
                    <div class="ggcom-infolettre-text-form-block">
                        <p>Ici, on apprend la vannerie sauvage, en vrai ou en ligne, à ton rythme.</p>
                        <p>🌿<strong>Commence par le cours gratuit : Apprends à tresser avec des feuilles.</strong>🌿</p>
                        <p>9 leçons pour fabriquer tes premiers dessous de tasse et cordelettes.</p>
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

            <div class="ggcom-form-group  hidden-if-modal">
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
                <p class="hidden-if-modal">
                    <em style="box-sizing: border-box;">Gratuit. Tu recevras le lien du cours et mes prochains partages sur la vannerie sauvage, désinscription en un clic à tout moment.</em>
                </p>
                <p class="shown-if-modal">
                    <em style="box-sizing: border-box;">Tu y trouveras aussi les prochains stages en présentiel et les formations en ligne. Désinscription possible à tout moment.</em>
                </p>
            </div>


        </form>
        <!-- Écran 2 : Confirmation après validation du formulaire -->
        <div class="ggcom-infolettre-success" role="status" aria-live="polite" hidden>
            
            <div class="ggcom-form-group">
                <div class="ggcom-infolettre-form-block ggcom-infolettre-title" style="margin-bottom: 32px;">
                    <p>C'est tout bon, ton inscription est validée ! 🌿</p>
                </div>
            </div>

            <div class="ggcom-form-group">
                <div class="ggcom-infolettre-form-block ggcom-infolettre-subtitle">
                    <div class="ggcom-infolettre-text-form-block">
                        <p>Un e-mail contenant ton lien d'accès au cours « Apprends à tresser avec des feuilles » est en route vers ta boîte mail.</p>
                        <p>(Pense à vérifier ton dossier spams ou l'onglet « Promotions » si tu ne le vois pas arriver d'ici 2-3 minutes).</p>
                        <p>On se retrouve très vite pour tes premiers pas en vannerie sauvage !</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    if (window.self !== window.top) {
        document.documentElement.classList.add('is-inside-iframe');
    } else {
        document.documentElement.classList.add('is-standalone-page');
    }
</script>