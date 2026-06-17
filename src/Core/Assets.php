<?php

declare(strict_types=1);

namespace MotoGear\Core;

use MotoGear\Traits\SingletonTrait;
use MotoGear\Traits\HookableTrait;

/**
 * Class Assets
 *
 * Manages front-end styles and scripts.
 */
class Assets
{
    use SingletonTrait;
    use HookableTrait;

    /**
     * Initialize hooks.
     *
     * @return void
     */
    public function init(): void
    {
        $this->registerHooks();
    }

    /**
     * Enqueue scripts and styles.
     *
     * @return void
     */
    public function action_wp_enqueue_scripts(): void
    {
        // Preload fonts
        $this->preloadFonts();

        // Enqueue critical and main CSS
        wp_enqueue_style(
            'motogear-main',
            MOTOGEAR_URI . 'assets/css/main.css',
            [],
            MOTOGEAR_VERSION
        );

        // Enqueue main JS
        wp_enqueue_script(
            'motogear-main',
            MOTOGEAR_URI . 'assets/js/main.js',
            [],
            MOTOGEAR_VERSION,
            true
        );

        // Enqueue checkout JS conditionally
        if (function_exists('is_checkout') && is_checkout()) {
            wp_enqueue_script(
                'motogear-checkout',
                MOTOGEAR_URI . 'assets/js/checkout.js',
                ['jquery'], // WooCommerce checkouts heavily rely on jQuery triggers
                MOTOGEAR_VERSION,
                true
            );
        }

        // Localize variables
        wp_localize_script('motogear-main', 'themeVars', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('theme_ajax_nonce'),
            'i18n'    => [
                'added'  => esc_html__('Added!', 'motogear'),
                'adding' => esc_html__('Adding...', 'motogear'),
            ]
        ]);
    }

    /**
     * Preload necessary fonts to avoid FOIT.
     *
     * @return void
     */
    private function preloadFonts(): void
    {
        add_action('wp_head', function () {
            echo '<link rel="preload" href="' . esc_url(MOTOGEAR_URI) . 'assets/fonts/barlow-condensed-700.woff2" as="font" type="font/woff2" crossorigin>';
            echo '<link rel="preload" href="' . esc_url(MOTOGEAR_URI) . 'assets/fonts/dm-sans-400.woff2" as="font" type="font/woff2" crossorigin>';
            echo '<link rel="preload" href="' . esc_url(MOTOGEAR_URI) . 'assets/fonts/dm-sans-600.woff2" as="font" type="font/woff2" crossorigin>';
        }, 1);
    }
}
