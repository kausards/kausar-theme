<?php
/**
 * WooCommerce Product Card Content Override
 *
 * @package MotoGear
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

global $product;
if (empty($product) || !$product->is_visible()) {
    return;
}
?>

<div <?php wc_product_class('product-card group relative bg-white border border-gray-100 rounded-lg overflow-hidden transition-all duration-300 hover:shadow-xl hover:border-primary', $product); ?>>
    
    <!-- Image Area -->
    <div class="card-img relative overflow-hidden aspect-square">
        <a href="<?php echo esc_url($product->get_permalink()); ?>">
            <?php
            echo $product->get_image('shop-thumb', [
                'class' => 'w-full h-full object-cover transition-transform duration-500 group-hover:scale-105',
                'loading' => 'lazy'
            ]);
            ?>
        </a>

        <!-- Badges -->
        <div class="absolute top-2 left-2 flex flex-col gap-1">
            <?php if (!$product->is_in_stock()) : ?>
                <span class="badge bg-gray-800 text-white text-[11px] font-bold px-2 py-1 rounded"><?php esc_html_e('স্টক আউট', 'motogear'); ?></span>
            <?php elseif ($product->is_on_sale()) : ?>
                <span class="badge bg-save text-white text-[11px] font-bold px-2 py-1 rounded"><?php echo esc_html(sprintf(__('-%s%% ছাড়', 'motogear'), round((($product->get_regular_price() - $product->get_sale_price()) / $product->get_regular_price()) * 100))); ?></span>
            <?php endif; ?>
        </div>
        
        <!-- Hover Quick Actions -->
        <div class="card-hover-actions absolute bottom-0 left-0 right-0 p-3 flex gap-2 justify-center bg-gradient-to-t from-black/50 to-transparent opacity-0 translate-y-4 transition-all duration-300 group-hover:opacity-100 group-hover:translate-y-0">
             <button class="bg-white text-dark w-10 h-10 rounded-full flex items-center justify-center hover:bg-primary hover:text-white transition-colors" title="<?php esc_attr_e('Quick View', 'motogear'); ?>">👁️</button>
             <button class="bg-white text-dark w-10 h-10 rounded-full flex items-center justify-center hover:text-red-500 transition-colors" title="<?php esc_attr_e('Add to Wishlist', 'motogear'); ?>">❤️</button>
        </div>
    </div>

    <!-- Product Info -->
    <div class="p-4">
        <!-- Category -->
        <div class="text-[11px] text-gray-500 mb-1 uppercase tracking-wide">
            <?php echo wc_get_product_category_list($product->get_id(), ', ', '', ''); ?>
        </div>

        <!-- Title -->
        <h3 class="text-sm font-heading font-medium text-dark leading-tight mb-2 line-clamp-2 min-h-[40px]">
            <a href="<?php echo esc_url($product->get_permalink()); ?>" class="hover:text-primary transition-colors">
                <?php echo esc_html($product->get_name()); ?>
            </a>
        </h3>

        <!-- Rating -->
        <?php if (get_option('woocommerce_enable_review_rating') === 'yes') : ?>
            <div class="text-xs text-yellow-400 mb-2">
                <?php
                $rating_count = $product->get_rating_count();
                $review_count = $product->get_review_count();
                $average      = $product->get_average_rating();
                
                if ($rating_count > 0) {
                    echo wc_get_rating_html($average, $rating_count);
                    echo '<span class="text-gray-400 ml-1">(' . esc_html((string)$review_count) . ')</span>';
                } else {
                    echo '<span class="text-gray-300">★★★★★</span>';
                }
                ?>
            </div>
        <?php endif; ?>

        <!-- Price -->
        <div class="font-bold text-primary mb-3">
            <?php echo wp_kses_post($product->get_price_html()); ?>
        </div>

        <!-- Add to Cart (AJAX) -->
        <div class="mt-auto">
            <?php
            woocommerce_template_loop_add_to_cart([
                'class' => 'btn-primary w-full text-xs py-2 button add_to_cart_button ajax_add_to_cart text-white',
            ]);
            ?>
        </div>
    </div>
</div>
