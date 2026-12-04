<?php
/**
 * Template de l'e-mail d'accès au cours de vannerie sauvage.
 *
 * @var string $prenom
 * @var string $course_url
 * @var string $site_url
 */

if (!defined('ABSPATH')) {
    exit;
}

$salutation = !empty($prenom)
    ? sprintf('Bonjour %s,', esc_html($prenom))
    : 'Bonjour,';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accédez au cours : Vannerie sauvage</title>
</head>
<body style="font-family: Tahoma, Geneva, sans-serif; font-size: 16px; color: #6f501f; line-height: 1.5; margin: 0; padding: 20px;">
    
    <p style="margin-bottom: 16px;"><?php echo $salutation; ?></p>

    <p style="margin-bottom: 16px;">voici ton lien pour accéder au cours en ligne :</p>

    <p style="margin-bottom: 16px;">
        🌿 <strong>Apprendre la vannerie sauvage avec des feuilles : dessous de tasse et cordelettes</strong> 🌿
    </p>

    <p style="margin-bottom: 24px;">
        Tu vas rejoindre ce cours en ligne sur une plateforme dédiée, et tu y auras accès sans limite de temps !
    </p>

    <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse: separate; margin-bottom: 24px;">
        <tbody>
            <tr>
                <td align="center" style="border-radius: 6px; background-color: #a6b293;">
                    <a href="<?php echo esc_url($course_url); ?>" target="_blank" rel="noopener noreferrer" style="display: inline-block; background-color: #a6b293; color: #ffffff; font-family: Tahoma, Geneva, sans-serif; font-size: 16px; font-weight: bold; line-height: 1.5; text-decoration: none; padding: 14px 28px; border-radius: 6px;">
                        &nbsp;&nbsp;&nbsp;&nbsp;Accéder au cours en ligne&nbsp;&nbsp;&nbsp;&nbsp;
                    </a>
                </td>
            </tr>
        </tbody>
    </table>

    <p style="margin-bottom: 16px;">On se retrouve là bas dans l'espace d'échanges,</p>

    <p style="margin-bottom: 24px;"><em>Isabelle</em></p>

    <p style="margin-bottom: 16px;">
        <em>Note : </em>Tu fais désormais partie des abonné(e)s à la lettre "Vannerie". De temps en temps, je te partagerai des actualités sur les cours en ligne, les stages en pleine nature, ainsi que des conseils et de l'inspiration autour de la vannerie.
    </p>

    <p style="margin-bottom: 30px;">
        Tu pourras te désinscrire à tout moment via le lien en bas de chaque email.
    </p>

    <div style="text-align: center; color: #3b3f44; font-family: 'Trebuchet MS', sans-serif; font-size: 16px; padding-top: 15px; border-top: 1px solid #eeeeee;">
        <p style="margin: 0 0 5px 0;">Forest school 123 Nous irons aux bois, Cordemais</p>
        <p style="margin: 0;">
            Site internet <a href="<?php echo esc_url($site_url); ?>" target="_blank" style="color: #696969; text-decoration: underline;"><?php echo esc_html($site_url); ?></a>
        </p>
    </div>

</body>
</html>
