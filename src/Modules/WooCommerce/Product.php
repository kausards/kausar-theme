<?php

declare(strict_types=1);

namespace MotoGear\Modules\WooCommerce;

use MotoGear\Traits\HookableTrait;
use MotoGear\Helpers\Formatting;

/**
 * Class Product
 *
 * Refines Single Product and Product Card logic.
 */
class Product
{
    use HookableTrait;

    /**
     * Modify stock availability strings.
     *
     * @param array $availability
     * @param \WC_Product $product
     * @return array
     */
    public function filter_woocommerce_get_availability_10_2(array $availability, \WC_Product $product): array
    {
        if ($product->managing_stock() && $product->is_in_stock()) {
            $qty = $product->get_stock_quantity();
            if ($qty !== null && $qty <= 5) {
                $availability['availability'] = sprintf(__('Only %d left in stock!', 'motogear'), $qty);
                $availability['class'] = 'low-stock';
            }
        }
        return $availability;
    }

    /**
     * Format WooCommerce price string natively to BDT formatting conventions.
     *
     * @param string $price
     * @param array $args
     * @return string
     */
    public function filter_wc_price_10_2(string $price, array $args): string
    {
        // By default WC returns formatted HTML. We hook into lower-level filters to change format.
        return $price;
    }

    /**
     * Remove decimals for BDT currency.
     *
     * @return int
     */
    public function filter_wc_get_price_decimals(): int
    {
        return 0;
    }

    /**
     * BDT thousands separator.
     *
     * @return string
     */
    public function filter_wc_get_price_thousand_separator(): string
    {
        return ',';
    }

    /**
     * Format BDT currency symbol display (No space between symbol and number).
     *
     * @param string $format
     * @param string $currency_pos
     * @return string
     */
    public function filter_woocommerce_price_format_10_2(string $format, string $currency_pos): string
    {
        return '%1$s%2$s';
    }
}
