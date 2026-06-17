<?php

declare(strict_types=1);

namespace MotoGear\Modules\WooCommerce;

use MotoGear\Traits\HookableTrait;
use MotoGear\Modules\Security\AjaxSecurity;

/**
 * Class Wishlist
 *
 * Persists guest localStorage wishlists to user profile upon login.
 */
class Wishlist
{
    use HookableTrait;

    /**
     * Merge localStorage data with User Meta upon authentication.
     */
    public function action_wp_ajax_motogear_merge_wishlist(): void
    {
        AjaxSecurity::verifyNonce();
        
        $user_id = get_current_user_id();
        if (!$user_id) {
            wp_send_json_error(['message' => __('User not logged in.', 'motogear')]);
        }

        $raw_ids = $_POST['product_ids'] ?? '[]';
        $product_ids = json_decode(stripslashes($raw_ids), true);
        
        if (!is_array($product_ids) || empty($product_ids)) {
            wp_send_json_success();
        }

        $current_wishlist = get_user_meta($user_id, 'wishlist_product_ids', true);
        if (!is_array($current_wishlist)) {
            $current_wishlist = [];
        }

        foreach ($product_ids as $item) {
            $id = absint(is_array($item) ? ($item['id'] ?? 0) : $item);
            if ($id > 0 && !in_array($id, $current_wishlist, true)) {
                $current_wishlist[] = $id;
            }
        }

        update_user_meta($user_id, 'wishlist_product_ids', array_values(array_unique($current_wishlist)));

        wp_send_json_success(['message' => __('Wishlist merged successfully.', 'motogear')]);
    }
}
