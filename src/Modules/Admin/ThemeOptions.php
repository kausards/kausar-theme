<?php

declare(strict_types=1);

namespace MotoGear\Modules\Admin;

use MotoGear\Traits\HookableTrait;

/**
 * Class ThemeOptions
 *
 * Registers the global Theme Options page in WP Admin.
 */
class ThemeOptions
{
    use HookableTrait;

    /**
     * Register the Theme Options menu page.
     *
     * @return void
     */
    public function action_admin_menu(): void
    {
        add_menu_page(
            __('MotoGear Options', 'motogear'),
            __('Theme Options', 'motogear'),
            'manage_options',
            'motogear-options',
            [$this, 'renderOptionsPage'],
            'dashicons-cart',
            59
        );
    }

    /**
     * Render the options page HTML.
     *
     * @return void
     */
    public function renderOptionsPage(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        // Ideally this would include a separated view file.
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <p><?php esc_html_e('Manage premium theme settings here. Most styling options are found in the Customizer.', 'motogear'); ?></p>
            <form action="options.php" method="post">
                <?php
                settings_fields('motogear_settings_group');
                do_settings_sections('motogear-options');
                submit_button(__('Save Changes', 'motogear'));
                ?>
            </form>
        </div>
        <?php
    }

    /**
     * Register settings fields.
     *
     * @return void
     */
    public function action_admin_init(): void
    {
        register_setting('motogear_settings_group', 'motogear_api_keys');

        add_settings_section(
            'motogear_api_section',
            __('API & Third-Party Integrations', 'motogear'),
            [$this, 'renderApiSectionDesc'],
            'motogear-options'
        );

        add_settings_field(
            'steadfast_api_key',
            __('Steadfast API Key', 'motogear'),
            [$this, 'renderSteadfastApiKeyField'],
            'motogear-options',
            'motogear_api_section'
        );
    }

    public function renderApiSectionDesc(): void
    {
        echo '<p>' . esc_html__('Enter keys for Steadfast Courier, SMS Gateways, etc.', 'motogear') . '</p>';
    }

    public function renderSteadfastApiKeyField(): void
    {
        $options = get_option('motogear_api_keys');
        $key = $options['steadfast_api_key'] ?? '';
        echo "<input type='text' name='motogear_api_keys[steadfast_api_key]' value='" . esc_attr($key) . "' class='regular-text' />";
    }
}
