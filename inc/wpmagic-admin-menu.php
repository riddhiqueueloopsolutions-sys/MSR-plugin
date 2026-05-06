<?php

function msr_plugin_menus()
{
    add_menu_page(
        "MSR_PLUGIN",
        "MSR",
        "manage_options",
        "msrplugin",
        'msr_options_page',
        'dashicons-buddicons-community',
        10
    );

}
add_action('admin_menu', 'msr_plugin_menus');
