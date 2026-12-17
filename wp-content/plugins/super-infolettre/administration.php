<?php
defined('ABSPATH') || exit;

function si_menu()
{
    add_management_page(
        'Super Infolettre',
        'Super Infolettre',
        'manage_options',
        'super-infolettre',
        'si_panneau'
    );
}
add_action('admin_menu', 'si_menu');

function si_panneau()
{
    global $wpdb;

    if (!current_user_can('manage_options')) {
        wp_die('Accès refusé.');
    }

    $inscriptions = $wpdb->get_results($wpdb->prepare(
        'SELECT name, email, created_at FROM %i ORDER BY created_at DESC, id DESC',
        si_table()
    ));
?>
    <div class="wrap">
        <h1>Super Infolettre</h1>

        <h2>Formulaire</h2>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="si_enregistrer_options">
            <?php wp_nonce_field('si_enregistrer_options'); ?>
            <p>
                <label for="si-titre">Titre du formulaire</label>
                <input id="si-titre" type="text" name="titre" class="regular-text"
                    value="<?php echo esc_attr(get_option('si_form_title', SI_TITRE)); ?>" required>
            </p>
            <p>
                <label for="si-fond">Couleur de fond</label>
                <input id="si-fond" type="color" name="fond"
                    value="<?php echo esc_attr(get_option('si_background_color', SI_FOND)); ?>">
            </p>
            <p>
                <label for="si-texte">Couleur du texte</label>
                <input id="si-texte" type="color" name="texte"
                    value="<?php echo esc_attr(get_option('si_text_color', SI_TEXTE)); ?>">
            </p>
            <?php submit_button('Enregistrer'); ?>
        </form>

        <h2>Inscriptions</h2>
        <table class="widefat striped">
            <thead>
                <tr>
                    <th scope="col">Nom</th>
                    <th scope="col">Courriel</th>
                    <th scope="col">Date d'inscription</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$inscriptions) : ?>
                    <tr>
                        <td colspan="3">Aucune inscription.</td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($inscriptions as $inscription) : ?>
                    <tr>
                        <td><?php echo esc_html($inscription->name); ?></td>
                        <td><?php echo esc_html($inscription->email); ?></td>
                        <td><?php echo esc_html($inscription->created_at); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php
}

function si_enregistrer_options()
{
    if (!current_user_can('manage_options')) {
        wp_die('Accès refusé.');
    }
    check_admin_referer('si_enregistrer_options');

    $titre = sanitize_text_field(wp_unslash($_POST['titre'] ?? ''));
    $fond = sanitize_hex_color(sanitize_text_field(wp_unslash($_POST['fond'] ?? '')));
    $texte = sanitize_hex_color(sanitize_text_field(wp_unslash($_POST['texte'] ?? '')));

    if ($titre === '' || !$fond || !$texte || strlen($fond) !== 7 || strlen($texte) !== 7) {
        wp_die('Indiquez un titre et deux couleurs valides.');
    }

    update_option('si_form_title', $titre);
    update_option('si_background_color', $fond);
    update_option('si_text_color', $texte);

    wp_safe_redirect(admin_url('tools.php?page=super-infolettre'));
    exit;
}
add_action('admin_post_si_enregistrer_options', 'si_enregistrer_options');
