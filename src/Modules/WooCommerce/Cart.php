<?php

declare(strict_types=1);

namespace MotoGear\Modules\WooCommerce;

use MotoGear\Traits\HookableTrait;
use MotoGear\Helpers\Template;

/**
 * Class Cart
 *
 * Enhances WooCommerce cart functionality (AJAX side cart, free shipping progress).
 */
class Cart
{
    use HookableTrait;

    /**
     * Add fragments for AJAX cart update.
     *
     * @param array $fragments
     * @return array
     */
    public function filter_woocommerce_add_to_cart_fragments(array $fragments): array
    {
        ob_start();
        $count = WC()->cart->get_cart_contents_count();
        ?>
        <span class="cart-count absolute -top-2 -right-2 bg-primary text-white text-[10px] font-bold w-4 h-4 flex items-center justify-center rounded-full">
            <?php echo esc_html((string)$count); ?>
        </span>
        <?php
        $fragments['span.cart-count'] = ob_get_clean();

        ob_start();
        Template::render('components', 'cart-drawer');
        $fragments['div#cart-drawer'] = ob_get_clean();

        return $fragments;
    }

    /**
     * Helper to get free delivery progress percentage.
     *
     * @return int
     */
    public static function getFreeDeliveryProgress(): int
    {
        $threshold = (float) get_theme_mod('motogear_free_delivery_threshold', 999);
        if ($threshold <= 0) {
            return 100;
        }

        $total = WC()->cart->get_subtotal();
        if ($total >= $threshold) {
             return 100;
        }

        return (int) (($total / $threshold) * 100);
    }
}
