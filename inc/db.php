<?php


function msr_database_table(){
    global $wpdb;
    $db_version=MSR_PLUGIN_DB_VERSION;
    $table_reactions=$wpdb->prefix.'post_reactions';
    $table_votes = $wpdb->prefix . 'post_votes';
    $charset_collate =$wpdb->get_charset_collate();

    $sql_reactions="CREATE TABLE IF NOT EXISTS $table_reactions (
    	id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        post_id BIGINT(20) UNSIGNED NOT NULL,
        user_id BIGINT(20) UNSIGNED DEFAULT NULL,
        reaction_type VARCHAR(50) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        KEY post_id (post_id),
        KEY user_id (user_id),
        KEY creacted_at(creached_at)
    ) $charset_collate;";

    $sql_votes = "CREATE TABLE IF NOT EXISTS $table_votes (
    	id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        post_id BIGINT(20) UNSIGNED NOT NULL,
        user_id BIGINT(20) UNSIGNED DEFAULT NULL,
        vote_type VARCHAR(50) NOT NULL,
        voted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        KEY post_id (post_id),
        KEY user_id (user_id),
        KEY voted_at(voted_at)
    ) $charset_collate;";

    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    dbDelta($sql_reactions);
    dbDelta($sql_votes);
    add_option('msr_db_version',$db_version);
}
function msr_reactions_table()
{
    global $wpdb;

    $table_name = $wpdb->prefix . 'msr_reactions';

    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        post_id BIGINT UNSIGNED NOT NULL,
        user_id BIGINT UNSIGNED NOT NULL,
        reaction_type VARCHAR(20) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}