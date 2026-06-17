<?php
/**
 * Partial: Cart Drawer
 *
 * @package MotoGear
 */

// Required for WC function availability.
if (!class_exists('WooCommerce')) {
    return;
}
?>
<div id="cart-drawer" class="cart-drawer fixed inset-y-0 right-0 z-50 w-[100vw] sm:w-[420px] bg-white transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col shadow-2xl">
    <!-- Header -->
    <div class="cart-header flex justify-between items-center p-4 border-b">
        <h2 class="font-bold text-lg text-dark"><?php echo sprintf(esc_html__('Cart (%d)', 'motogear'), WC()->cart->get_cart_contents_count()); ?></h2>
        <button class="close-cart text-2xl leading-none text-gray-500 hover:text-dark transition-colors" aria-label="<?php esc_attr_e('Close Cart', 'motogear'); ?>">&times;</button>
    </div>

    <!-- Free Delivery Progress -->
    <?php
    $progress = \MotoGear\Modules\WooCommerce\Cart::getFreeDeliveryProgress();
    $threshold = (float) get_theme_mod('motogear_free_delivery_threshold', 999);
    $total = WC()->cart->get_subtotal();
    $remaining = $threshold - $total;
    ?>
    <div class="cart-progress p-4 bg-gray-50 border-b">
        <?php if ($progress >= 100) : ?>
            <p class="text-sm text-green-600 font-medium text-center flex items-center justify-center gap-2">
                <span>🎉</span> <?php esc_html_e('You got free delivery!', 'motogear'); ?>
            </p>
        <?php else : ?>
            <p class="text-xs text-center text-gray-600 mb-2">
                <?php echo sprintf(esc_html__('Add %s more for free delivery!', 'motogear'), \MotoGear\Helpers\Formatting::formatBdt($remaining)); ?>
            </p>
        <?php endif; ?>
        <div class="h-2 w-full bg-gray-200 rounded-full overflow-hidden">
            <div class="h-full bg-primary transition-all duration-700 ease-out delivery-progress-fill" style="width: <?php echo esc_attr((string)$progress); ?>%;"></div>
        </div>
    </div>

    <!-- Cart Items -->
    <div class="cart-items flex-1 overflow-y-auto p-4 space-y-4">
        <?php if (WC()->cart->is_empty()) : ?>
            <div class="text-center py-10 opacity-60">
                <div class="text-4xl mb-4">🛒</div>
                <p><?php esc_html_e('Your cart is empty', 'motogear'); ?></p>
                <a href="<?php echo esc_url(wc_get_shop_url()); ?>" class="text-primary mt-2 inline-block font-medium"><?php esc_html_e('Start Shopping →', 'motogear'); ?></a>
            </div>
        <?php else : ?>
            <?php foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) :
                $_product   = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);

                if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_widget_cart_item_visible', true, $cart_item, $cart_item_key)) :
                    $product_name      = apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key);
                    $thumbnail         = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image('thumbnail'), $cart_item, $cart_item_key);
                    $product_price     = apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key);
                    $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);
                    ?>
                    <div class="cart-item flex gap-4 bg-white items-center relative pr-6">
                        <div class="w-16 h-16 shrink-0 bg-gray-100 rounded overflow-hidden">
                            <?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </div>
                        <div class="flex flex-col flex-1">
                            <a href="<?php echo esc_url($product_permalink); ?>" class="text-sm font-medium text-dark leading-tight mb-1"><?php echo esc_html($product_name); ?></a>
                            <?php echo wc_get_formatted_cart_item_data($cart_item); // phpcs:ignore ?>
                            <div class="flex justify-between items-center mt-2">
                                <span class="text-sm font-semibold text-primary"><?php echo $product_price; // phpcs:ignore ?></span>
                                <div class="text-xs text-gray-500">Qty: <?php echo esc_html((string)$cart_item['quantity']); ?></div>
                            </div>
                        </div>
                        <?php
                        echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            'woocommerce_cart_item_remove_link',
                            sprintf(
                                '<a href="%s" class="remove remove_from_cart_button absolute right-0 top-0 text-gray-400 hover:text-red-500 transition-colors" aria-label="%s" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s">&times;</a>',
                                esc_url(wc_get_cart_remove_url($cart_item_key)),
                                esc_attr__('Remove this item', 'motogear'),
                                esc_attr($product_id),
                                esc_attr($cart_item_key),
                                esc_attr($_product->get_sku())
                            ),
                            $cart_item_key
                        );
                        ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <?php if (!WC()->cart->is_empty()) : ?>
        <div class="cart-footer p-4 border-t bg-gray-50">
            <div class="flex justify-between items-center mb-4">
                <span class="font-bold text-gray-800"><?php esc_html_e('Subtotal:', 'motogear'); ?></span>
                <span class="font-bold text-lg text-dark"><?php echo WC()->cart->get_cart_subtotal(); // phpcs:ignore ?></span>
            </div>
            
            <a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="btn-primary block text-center w-full py-3 rounded-md mb-2">
                <?php esc_html_e('Proceed to Checkout', 'motogear'); ?>
            </a>
            <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="block text-center text-sm font-medium text-gray-600 hover:text-dark">
                <?php esc_html_e('View Full Cart', 'motogear'); ?>
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Backdrop -->
<div id="cart-overlay" class="cart-overlay fixed inset-0 bg-black bg-opacity-40 z-40 hidden opacity-0 transition-opacity duration-300 cursor-pointer"></div>
