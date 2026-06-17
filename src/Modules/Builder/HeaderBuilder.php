<?php

declare(strict_types=1);

namespace MotoGear\Modules\Builder;

use MotoGear\Traits\HookableTrait;
use WP_Customize_Manager;

/**
 * Class HeaderBuilder
 *
 * Handles logic for outputting the active header layout and its customizer settings.
 */
class HeaderBuilder
{
    use HookableTrait;

    /**
     * Register header-specific settings in the Customizer.
     *
     * @param WP_Customize_Manager $wp_customize
     * @return void
     */
    public function action_customize_register(WP_Customize_Manager $wp_customize): void
    {
        $wp_customize->add_setting('motogear_header_layout', [
            'default'           => 'default',
            'sanitize_callback' => 'sanitize_key',
        ]);

        $wp_customize->add_control('motogear_header_layout', [
            'label'   => __('Header Layout Style', 'motogear'),
            'section' => 'motogear_header_section',
            'type'    => 'select',
            'choices' => [
                'default' => __('Standard 3-Column', 'motogear'),
                'minimal' => __('Minimal Logo Center', 'motogear'),
            ],
        ]);
    }

    /**
     * Static helper to retrieve the selected layout name safely.
     *
     * @return string
     */
    public static function getActiveLayout(): string
    {
        return sanitize_key(get_theme_mod('motogear_header_layout', 'default'));
    }
}
