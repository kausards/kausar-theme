<?php

declare(strict_types=1);

namespace MotoGear\Modules\Builder;

use MotoGear\Traits\HookableTrait;
use WP_Customize_Manager;

/**
 * Class FooterBuilder
 *
 * Handles logic for outputting the active footer layout and its Customizer settings.
 */
class FooterBuilder
{
    use HookableTrait;

    /**
     * Register footer-specific settings in the Customizer.
     *
     * @param WP_Customize_Manager $wp_customize
     * @return void
     */
    public function action_customize_register(WP_Customize_Manager $wp_customize): void
    {
        $wp_customize->add_setting('motogear_footer_copyright', [
            'default'           => '&copy; {year} MotoGear. All rights reserved.',
            'sanitize_callback' => 'wp_kses_post',
        ]);

        $wp_customize->add_control('motogear_footer_copyright', [
            'label'   => __('Copyright Text', 'motogear'),
            'section' => 'motogear_footer_section',
            'type'    => 'textarea',
            'description' => __('Use {year} to dynamically display the current year.', 'motogear'),
        ]);
        
        $wp_customize->add_setting('motogear_footer_show_payments', [
            'default'           => true,
            'sanitize_callback' => 'rest_sanitize_boolean',
        ]);

        $wp_customize->add_control('motogear_footer_show_payments', [
            'label'   => __('Show Payment Logos', 'motogear'),
            'section' => 'motogear_footer_section',
            'type'    => 'checkbox',
        ]);
    }

    /**
     * Helper to retrieve processed copyright text.
     *
     * @return string
     */
    public static function getCopyrightText(): string
    {
        $raw = get_theme_mod('motogear_footer_copyright', '&copy; {year} MotoGear. All rights reserved.');
        return wp_kses_post(str_replace('{year}', date('Y'), $raw));
    }
    
    /**
     * Check if payment icons should be displayed.
     * 
     * @return bool
     */
    public static function showPaymentLogos(): bool
    {
        return (bool) get_theme_mod('motogear_footer_show_payments', true);
    }
}
