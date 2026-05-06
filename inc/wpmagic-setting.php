<?php
// Register settings
  function msr_settings_init() {
      add_settings_section(
          'msr_options_section',
          __('MSR Plugin Setting', 'msr-plugin'),
          function() {

          },
          'msr-settings'
      );


      add_settings_field(
          'msr_default_shortcode_txt',
          __('Default shortcode text', 'msr-plugin'),
          function() {
              $value = get_option('msr_default_shortcode_txt');
              ?>
              <input
              type="text"
              name="msr_default_shortcode_txt"
              id="msr_default_shortcode_txt"
              value="<?php echo esc_attr($value); ?>"
              class="regular-text"
              placeholder="This is test default shortcode text"
          />

              <?php
          },
          'msr-settings',
          'msr_options_section'
      );

      register_setting('msr_options', 'msr_default_shortcode_txt');

      add_settings_field(
          'enable_shortcodes',
          __('Enable shortcodes', 'msr-plugin'),
          function() {
              $value = get_option('enable_shortcodes');
              ?>
              <input
              type=""
              name="enable_shortcodes"
              id="enable_shortcodes"
              value="<?php echo esc_attr($value); ?>"
              class="regular-text"

          />

              <?php
          },
          'msr-settings',
          'msr_options_section'
      );

      register_setting('msr_options', 'enable_shortcodes');
  }
  add_action('admin_init', 'msr_settings_init');