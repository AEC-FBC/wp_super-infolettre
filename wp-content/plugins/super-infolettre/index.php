<?php

/**
 * Plugin Name: Super Infolettre
 * Description: Gère les inscriptions à une infolettre depuis le pied de page.
 */

defined('ABSPATH') || exit;

const SI_TITRE = 'Restons en contact';
const SI_FOND = '#505457';
const SI_TEXTE = '#FFFFFF';

function si_table()
{
    global $wpdb;
    return $wpdb->prefix . 'super_infolettre_subscriptions';
}

function si_activer()
{
    global $wpdb;

    $table = si_table();
    $encodage = $wpdb->get_charset_collate();

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta("CREATE TABLE $table (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        name varchar(100) NOT NULL,
        email varchar(254) NOT NULL,
        created_at datetime NOT NULL,
        PRIMARY KEY  (id),
        UNIQUE KEY email (email)
    ) $encodage;");

    add_option('si_form_title', SI_TITRE);
    add_option('si_background_color', SI_FOND);
    add_option('si_text_color', SI_TEXTE);
}

function si_desinstaller()
{
    global $wpdb;

    $wpdb->query($wpdb->prepare('DROP TABLE IF EXISTS %i', si_table()));
    delete_option('si_form_title');
    delete_option('si_background_color');
    delete_option('si_text_color');
}

register_activation_hook(__FILE__, 'si_activer');
register_uninstall_hook(__FILE__, 'si_desinstaller');

require_once __DIR__ . '/formulaire.php';
require_once __DIR__ . '/administration.php';
