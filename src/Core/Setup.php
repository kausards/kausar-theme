<?php

declare(strict_types=1);

namespace MotoGear\Core;

use MotoGear\Traits\SingletonTrait;
use MotoGear\Traits\HookableTrait;

/**
 * Class Setup
 *
 * Handles theme support, nav menus, text domain, and image sizes.
 */
class Setup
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
     * Register theme functionalities.
     * Hooked to `after_setup_theme` at default priority (10).
     *
     * @return void
     */
    public function action_after_setup_theme(): void
    {
        // Translation support
        load_theme_textdomain('motogear', MOTOGEAR_DIR . 'languages');

        // Theme Support
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('automatic-feed-links');
        add_theme_support('html5', [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ]);
        add_theme_support('woocommerce');
        add_theme_support('wc-product-gallery-zoom');
        add_theme_support('wc-product-gallery-slider');

        // Image Sizes
        add_image_size('shop-thumb', 300, 300, true);
        add_image_size('shop-medium', 600, 600, false);
        add_image_size('shop-hero', 1200, 600, true);
        add_image_size('shop-category', 400, 300, true);

        // Menus
        register_nav_menus([
            'primary'  => esc_html__('Primary Menu', 'motogear'),
            'mobile'   => esc_html__('Mobile Menu', 'motogear'),
            'footer-1' => esc_html__('Footer Menu 1 (Shop)', 'motogear'),
            'footer-2' => esc_html__('Footer Menu 2 (Support)', 'motogear'),
        ]);
    }

    /**
     * Register widget areas.
     * Hooked to `widgets_init`.
     *
     * @return void
     */
    public function action_widgets_init(): void
    {
        register_sidebar([
            'name'          => esc_html__('Sidebar', 'motogear'),
            'id'            => 'sidebar-1',
            'description'   => esc_html__('Add widgets here.', 'motogear'),
            'before_widget' => '<section id="%1$s" class="widget %2$s mb-8">',
            'after_widget'  => '</section>',
            'before_title'  => '<h4 class="widget-title font-bold text-lg mb-4">',
            'after_title'   => '</h4>',
        ]);

        register_sidebar([
            'name'          => esc_html__('Shop Sidebar', 'motogear'),
            'id'            => 'shop-sidebar',
            'description'   => esc_html__('Add WooCommerce filter widgets here.', 'motogear'),
            'before_widget' => '<section id="%1$s" class="widget %2$s mb-8 border-b pb-6">',
            'after_widget'  => '</section>',
            'before_title'  => '<h4 class="widget-title font-bold text-lg mb-4">',
            'after_title'   => '</h4>',
        ]);
    }
}
