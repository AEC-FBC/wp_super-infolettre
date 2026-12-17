<?php
defined('ABSPATH') || exit;

function si_afficher_formulaire()
{
    $titre = get_option('si_form_title', SI_TITRE);
    $fond = sanitize_hex_color(get_option('si_background_color')) ?: SI_FOND;
    $texte = sanitize_hex_color(get_option('si_text_color')) ?: SI_TEXTE;
    $style = "background-color: $fond; color: $texte; padding: 1rem;";
    ?>
    <section id="super-infolettre" style="<?php echo esc_attr($style); ?>">
        <h2 style="color: inherit"><?php echo esc_html($titre); ?></h2>

        <?php if (isset($_GET['si_inscription'])) : ?>
            <p role="status">
                <?php echo $_GET['si_inscription'] === 'ok'
                    ? 'Merci, votre inscription est enregistrée.'
                    : 'Inscription impossible. Vérifiez vos renseignements ou réessayez plus tard.'; ?>
            </p>
        <?php endif; ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="si_inscrire">
            <?php wp_nonce_field('si_inscrire'); ?>

            <label for="si-nom">Nom</label>
            <input id="si-nom" name="nom" type="text" autocomplete="name" maxlength="100" required>

            <label for="si-courriel">Courriel</label>
            <input id="si-courriel" name="courriel" type="email" autocomplete="email" maxlength="254" required>

            <button type="submit">Je m’inscris</button>
        </form>
    </section>
    <?php
}
add_action('wp_footer', 'si_afficher_formulaire');

function si_inscrire()
{
    global $wpdb;
    check_admin_referer('si_inscrire');

    $nom = sanitize_text_field(wp_unslash($_POST['nom'] ?? ''));
    $courriel = wp_unslash($_POST['courriel'] ?? '');
    $courriel = is_string($courriel) ? trim($courriel) : '';
    $statut = 'erreur';

    if (preg_match('/^.{1,100}$/u', $nom) && strlen($courriel) <= 254 && is_email($courriel)) {
        $donnees = [
            'name'       => $nom,
            'email'      => $courriel,
            'created_at' => current_time('mysql'),
        ];

        // Une adresse déjà inscrite ne doit pas créer une seconde ligne.
        $table = si_table();
        $existe = $wpdb->get_var($wpdb->prepare(
            'SELECT id FROM %i WHERE email = %s', $table, $courriel
        ));

        if (!$existe && $wpdb->insert($table, $donnees, ['%s', '%s', '%s'])) {
            $statut = 'ok';
        }
    }

    $retour = wp_get_referer() ?: home_url('/');
    $retour = explode('#', $retour)[0];
    wp_safe_redirect(add_query_arg('si_inscription', $statut, $retour) . '#super-infolettre');
    exit;
}

add_action('admin_post_si_inscrire', 'si_inscrire');
add_action('admin_post_nopriv_si_inscrire', 'si_inscrire');
