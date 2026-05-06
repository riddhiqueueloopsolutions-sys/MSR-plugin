<?php
/*
 * Plugin Name:       MSR Plugin
 * Plugin URI:        https://example.com/plugins/the-basics/
 * Description:       Handle the basics with this plugin.
 * Version:           1.0.0
 * Requires at least: 5.2
 * Requires PHP:      7.4
 * Author:            Riddhi Vekariya
 * Author URI:        https://author.example.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       msr-plugin
 */


if (!defined('ABSPATH')) {
    exit;
}
if (!defined('MSR_PLUGIN_VERSION')) {
    define('MSR_PLUGIN_VERSION', '1.0.0');
}
if(!defined('MSR_PLUGIN_DIR_PATH')){
    define('MSR_PLUGIN_DIR_PATH', plugin_dir_path(__FILE__));
}
if (!defined('MSR_PLUGIN_DIR_URL')) {
    define('MSR_PLUGIN_DIR_URL', plugin_dir_url(__FILE__));
}
if (!defined('MSR_PLUGIN_DB_VERSION')) {
    define('MSR_PLUGIN_DB_VERSION', '1.0.1');
}

require_once MSR_PLUGIN_DIR_PATH . 'inc/db.php';
//actions and filters
// require_once MSR_PLUGIN_DIR_PATH . 'inc/hooks.php';

//Admin menu
// require_once MSR_PLUGIN_DIR_PATH . 'inc/admin_menu.php';

//admin setting
// require_once MSR_PLUGIN_DIR_PATH . 'inc/wpmagic-admin-page.php';
// require_once MSR_PLUGIN_DIR_PATH . 'inc/wpmagic-admin-menu.php';
// require_once MSR_PLUGIN_DIR_PATH . 'inc/wpmagic-setting.php';

//database table
// register_activation_hook(__FILE__, 'msr_reactions_table');
register_activation_hook(__FILE__, 'msr_database_table');


//main plugin class
require_once MSR_PLUGIN_DIR_PATH . 'inc/plugin.php';

?>
