<?php

declare(strict_types=1);

namespace MotoGear\Modules\Customizer;

use MotoGear\Traits\HookableTrait;
use WP_Customize_Manager;

/**
 * Class CustomizerManager
 *
 * Sets up WordPress Customizer Panels, Sections, and base logic.
 */
class CustomizerManager
{
    use HookableTrait;

    /**
     * Register Customizer settings, panels, and sections.
     * Hooks to `customize_register`.
     *
     * @param WP_Customize_Manager $wp_customize
     * @return void
     */
    public function action_customize_register(WP_Customize_Manager $wp_customize): void
    {
        // Register Main Theme Panel
        $wp_customize->add_panel('motogear_main_panel', [
            'title'       => __('MotoGear Theme Settings', 'motogear'),
            'description' => __('Configure premium options tailored for the MotoGear eCommerce experience.', 'motogear'),
            'priority'    => 30, // Appear near the top.
        ]);

        // Register Sections within the panel.
        $this->registerSections($wp_customize);
    }

    /**
     * Map out initial sections for the customizer.
     *
     * @param WP_Customize_Manager $wp_customize
     * @return void
     */
    private function registerSections(WP_Customize_Manager $wp_customize): void
    {
        $wp_customize->add_section('motogear_header_section', [
            'title' => __('Header & Navigation', 'motogear'),
            'panel' => 'motogear_main_panel',
        ]);

        $wp_customize->add_section('motogear_footer_section', [
            'title' => __('Footer Settings', 'motogear'),
            'panel' => 'motogear_main_panel',
        ]);

        $wp_customize->add_section('motogear_colors_typography', [
            'title' => __('Colors & Identity', 'motogear'),
            'panel' => 'motogear_main_panel',
        ]);

        $wp_customize->add_section('motogear_contact_social', [
            'title' => __('Contact & WhatsApp', 'motogear'),
            'panel' => 'motogear_main_panel',
        ]);

        // Add specific foundational settings (More will live in their respective Builders).
        $this->addContactSettings($wp_customize);
    }

    /**
     * Add basic contact information settings (e.g., WhatsApp number used globally).
     *
     * @param WP_Customize_Manager $wp_customize
     * @return void
     */
    private function addContactSettings(WP_Customize_Manager $wp_customize): void
    {
        // WhatsApp Number
        $wp_customize->add_setting('motogear_whatsapp_number', [
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control('motogear_whatsapp_number', [
            'label'       => __('WhatsApp Support Number', 'motogear'),
            'description' => __('Requires BD country code or direct mobile (e.g., 8801XXXXXXXXX).', 'motogear'),
            'section'     => 'motogear_contact_social',
            'type'        => 'text',
        ]);
    }
}
