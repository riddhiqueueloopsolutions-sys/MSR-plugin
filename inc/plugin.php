<?php

class msr_plugin{
    public function __construct() {
        $this->load_dependencies();
        add_action('admin_menu', [$this,'msr_plugin_menus']);
        add_action('init',[$this,'register_Project_post_type'], 0);
        add_action('admin_enqueue_scripts', [$this,'msr_plugin_admin_scripts']);
        add_action('wp_enqueue_scripts', [$this,'msr_plugin_public_scripts']);
    }

    private function load_dependencies(){
        require_once MSR_PLUGIN_DIR_PATH . 'inc/db.php';
        require_once MSR_PLUGIN_DIR_PATH . 'inc/texonomy.php';
        require_once MSR_PLUGIN_DIR_PATH . 'inc/metaboxes.php';
        require_once MSR_PLUGIN_DIR_PATH . 'inc/admin_page.php';
        require_once MSR_PLUGIN_DIR_PATH . 'inc/admin_settings.php';
        require_once MSR_PLUGIN_DIR_PATH . 'inc/shortcodes.php';
        require_once MSR_PLUGIN_DIR_PATH . 'inc/voting.php';
    }

    //admin scripts
    public function msr_plugin_admin_scripts(){
        wp_enqueue_style('msr-plugin-admin-css', MSR_PLUGIN_DIR_URL.'assets/css/admin.css','',MSR_PLUGIN_VERSION);
        wp_enqueue_script('msr-plugin-admin-css', MSR_PLUGIN_DIR_URL . 'assets/js/admin.js', '', MSR_PLUGIN_VERSION,true);
    }

    //public scripts
    public function msr_plugin_public_scripts()
    {
        wp_enqueue_style('msr-plugin-public-css', MSR_PLUGIN_DIR_URL . 'assets/css/public.css', '', MSR_PLUGIN_VERSION);
        wp_enqueue_script('msr-plugin-public-js', MSR_PLUGIN_DIR_URL . 'assets/js/public.js', '', MSR_PLUGIN_VERSION, true);
        wp_enqueue_script('msr-plugin-ajax-js', MSR_PLUGIN_DIR_URL . 'assets/js/ajax.js', ['jquery'], MSR_PLUGIN_VERSION, true);
        wp_localize_script(
            'msr-plugin-ajax-js',
            'msr_ajax',
            [
                'ajax_url'=>admin_url('admin-ajax.php'),
                'nonce'=>wp_create_nonce('msr_vote_nonce')
            ]);
    }

    //register admin menu plugin
    public function msr_plugin_menus()
    {
        add_menu_page(
            "MSR_PLUGIN",
            "MSR",
            "manage_options",
            "msrplugin",
            'msr_plugin_page',
            'dashicons-buddicons-community',
            10
        );
        add_submenu_page(
            'msrplugin',
            'MSR Plugin Sub-Page',
            'Sub-Menu',
            'manage_options',
            'msrplugin',
            'msr_plugin_sub_page'
        );
    }

    // Register Custom Post Type
    public function register_Project_post_type()
    {
        $labels = array(
            'name' => _x('projects', 'Post Type General Name', 'msr-plugin'),
            'singular_name' => _x('project', 'Post Type Singular Name', 'msr-plugin'),
            'menu_name' => __('projects', 'msr-plugin'),
            'all_items' => __('All projects', 'msr-plugin'),
            'add_new_item' => __('Add New project', 'msr-plugin'),
            'add_new' => __('Add New', 'msr-plugin'),
            'edit_item' => __('Edit project', 'msr-plugin'),
            'update_item' => __('Update project', 'msr-plugin'),
            'search_items' => __('Search project', 'msr-plugin'),
        );

        $args = array(
            'label' => __('project', 'msr-plugin'),
            'labels' => $labels,
            'supports' => ["title", "editor", "thumbnail", "excerpt", "comments", "author"],
            'hierarchical' => true,
            'public' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'menu_icon' => 'dashicons-admin-post',
            'show_in_admin_bar' => true,
            'show_in_nav_menus' => true,
            'can_export' => true,
            'has_archive' => true,
            'exclude_from_search' => false,
            'publicly_queryable' => true,
            'capability_type' => 'post',
        );

        register_post_type('project', $args);
    }


}
new msr_plugin();