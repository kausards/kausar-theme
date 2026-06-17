<?php

declare(strict_types=1);

namespace MotoGear\Modules\Performance;

use MotoGear\Traits\HookableTrait;

/**
 * Class BloatRemover
 *
 * Strips unnecessary WordPress core scripts and styles to improve front-end performance.
 */
class BloatRemover
{
    use HookableTrait;

    /**
     * Disable general WP bloat during init.
     *
     * @return void
     */
    public function action_init(): void
    {
        // Disable emojis
        remove_action('wp_head', 'print_emoji_detection_script', 7);
        remove_action('admin_print_scripts', 'print_emoji_detection_script');
        remove_action('wp_print_styles', 'print_emoji_styles');
        remove_action('admin_print_styles', 'print_emoji_styles');
        remove_filter('the_content_feed', 'wp_staticize_emoji');
        remove_filter('comment_text_rss', 'wp_staticize_emoji');
        remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
    }

    /**
     * Hook into wp_enqueue_scripts late (priority 100) to dequeue unnecessary styles.
     * We pass priority 100, 1 argument.
     *
     * @return void
     */
    public function action_wp_enqueue_scripts_100_1(): void
    {
        // Disable WordPress Blocks Core CSS (if Gutenberg blocks are unused in frontend templates).
        add_filter('should_load_separate_core_block_assets', '__return_false');
        wp_dequeue_style('wp-block-library');
        wp_dequeue_style('wp-block-library-theme');
        wp_dequeue_style('wc-blocks-style'); // WooCommerce block styles if not built via blocks.
    }
}
