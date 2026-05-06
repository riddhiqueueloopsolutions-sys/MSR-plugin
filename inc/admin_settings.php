<?php

function msr_settings_init()
{
    // register a new setting for "reading" page
    register_setting('msrplugin', 'msr_setting_field_txt');
    register_setting('msrplugin_sub', 'msr_setting_field_checkbox');

    // register a new section in the "reading" page
    add_settings_section(
        'msr_settings_section_general',
        'General Settings',
        'msr_settings_section_general_callback',
        'msrplugin'
    );
    add_settings_section(
        'msr_settings_section_misc',
        'Misc Settings',
        'msr_settings_section_misc_callback',
        'msrplugin_sub'
    );

    // register a new field in the "wporg_settings_section" section, inside the "reading" page
    add_settings_field(
        'msr_settings_misc',
        'Text Field',
        // 'msr_tax_settings_field_callback',
        'msrplugin',
        'msr_settings_section_general'
    );
    add_settings_field(
        'msr_settings_field_1',
        'checkbox_field',
        'msr_checkbox_settings_field_callback',
        'msrplugin',
        'msr_settings_section_general'
    );
}

/**
 * register wporg_settings_init to the admin_init action hook
 */
add_action('admin_init', 'msr_settings_init');

/**
 * callback functions
 */

// section content cb
function msr_settings_section_general_callback()
{
    echo '<p>Manage main plugin setting.</p>';
}
function msr_settings_section_misc_callback()
{
    echo '<p>Manage Misc plugin setting.</p>';
}
// field content cb
function msr_checkbox_settings_field_callback()
{
    // get the value of the setting we've registered with register_setting()
    $setting = get_option('msr_setting_field_checkbox');
    // output the field
?>
    <input type="checkbox" name="msr_setting_field_checkbox" <?php $setting == 'ON' ? 'checked' : 'unchecked' ?>>
<?php
}
function msr_tax_settings_field_callback()
{
    $value = get_option('msr_tax_field');
?>
    <input type="text" name="msr_tax_field" value="<?php echo esc_attr($value); ?>">
<?php
}

