<?php

declare(strict_types=1);

namespace MotoGear\Modules\WooCommerce;

use MotoGear\Traits\HookableTrait;
use MotoGear\Modules\Security\AjaxSecurity;
use WP_Query;

/**
 * Class AjaxSearch
 *
 * Handles live AJAX product search with autocomplete functionality.
 */
class AjaxSearch
{
    use HookableTrait;

    /**
     * Authenticated endpoint.
     */
    public function action_wp_ajax_motogear_search_products(): void
    {
        $this->handleSearch();
    }

    /**
     * Guest endpoint.
     */
    public function action_wp_ajax_nopriv_motogear_search_products(): void
    {
        $this->handleSearch();
    }

    /**
     * Process the search query.
     */
    private function handleSearch(): void
    {
        // Require rate limiting, but skip nonce for public search flexibility (or add nonce check).
        AjaxSecurity::checkRateLimit('search_products', 30, 60);

        $query = sanitize_text_field($_GET['q'] ?? '');
        if (strlen($query) < 3) {
            wp_send_json_success([]);
        }

        $args = [
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => 6,
            's'              => $query,
        ];

        $search_query = new WP_Query($args);
        $results      = [];

        if ($search_query->have_posts()) {
            while ($search_query->have_posts()) {
                $search_query->the_post();
                global $product;
                
                if (!$product) {
                    continue;
                }

                $results[] = [
                    'id'    => $product->get_id(),
                    'title' => html_entity_decode($product->get_name()),
                    'url'   => $product->get_permalink(),
                    'image' => wp_get_attachment_image_url($product->get_image_id(), 'thumbnail') ?: wc_placeholder_img_src('thumbnail'),
                    'price' => wp_strip_all_tags($product->get_price_html()),
                ];
            }
        }
        wp_reset_postdata();

        wp_send_json_success($results);
    }
}
