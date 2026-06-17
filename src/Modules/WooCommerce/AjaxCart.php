<?php

declare(strict_types=1);

namespace MotoGear\Modules\WooCommerce;

use MotoGear\Traits\HookableTrait;
use MotoGear\Modules\Security\AjaxSecurity;

/**
 * Class AjaxCart
 *
 * Handles Vanilla JS Add to Cart endpoint without page reloads.
 */
class AjaxCart
{
    use HookableTrait;

    public function action_wp_ajax_motogear_add_to_cart(): void
    {
        $this->handleAddToCart();
    }

    public function action_wp_ajax_nopriv_motogear_add_to_cart(): void
    {
        $this->handleAddToCart();
    }

    private function handleAddToCart(): void
    {
        // Validate nonce manually since it relies on JS localized vars.
        AjaxSecurity::verifyNonce();
        AjaxSecurity::checkRateLimit('add_to_cart', 60, 60);

        $product_id   = apply_filters('woocommerce_add_to_cart_product_id', absint($_POST['product_id'] ?? 0));
        $quantity     = empty($_POST['quantity']) ? 1 : wc_stock_amount(wp_unslash($_POST['quantity']));
        $variation_id = isset($_POST['variation_id']) ? absint($_POST['variation_id']) : 0;
        $variation    = isset($_POST['variation']) ? (array) wp_unslash($_POST['variation']) : [];
        
        $passed_validation = apply_filters('woocommerce_add_to_cart_validation', true, $product_id, $quantity, $variation_id, $variation);

        if ($passed_validation && WC()->cart->add_to_cart($product_id, $quantity, $variation_id, $variation)) {
            do_action('woocommerce_ajax_added_to_cart', $product_id);
            
            // Generate fragments
            $fragments = apply_filters('woocommerce_add_to_cart_fragments', []);
            $cart_hash = apply_filters('woocommerce_add_to_cart_hash', WC()->cart->get_cart_for_session() ? md5(wp_json_encode(WC()->cart->get_cart_for_session())) : '', WC()->cart->get_cart_for_session());

            wp_send_json_success([
                'fragments' => $fragments,
                'cart_hash' => $cart_hash,
            ]);
        }

        wp_send_json_error(['message' => __('Error adding item to cart.', 'motogear')]);
    }
}
