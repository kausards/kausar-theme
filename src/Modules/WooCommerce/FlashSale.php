<?php

declare(strict_types=1);

namespace MotoGear\Modules\WooCommerce;

use MotoGear\Traits\HookableTrait;

/**
 * Class FlashSale
 *
 * Implements schedule-based sale countdown integration.
 */
class FlashSale
{
    use HookableTrait;

    /**
     * Inject countdown data attribute on single product page.
     *
     * @return void
     */
    public function action_woocommerce_before_single_product(): void
    {
        global $product;
        
        if (!$product) {
            return;
        }

        $sale_end = $product->get_date_on_sale_to();
        
        if ($sale_end) {
            echo '<div id="sale-countdown" data-end="' . esc_attr((string)$sale_end->getTimestamp()) . '"></div>';
        }
    }
}
