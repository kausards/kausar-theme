<?php
/**
 * WooCommerce Product Archive Override
 *
 * @package MotoGear
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

get_header(); ?>

<div class="container mx-auto px-4 py-8 flex flex-col md:flex-row gap-8">
    
    <!-- Sidebar Filters -->
    <aside class="w-full md:w-1/4 filter-sidebar">
        <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100">
            <h3 class="font-bold text-lg mb-4"><?php esc_html_e('Filter Products', 'motogear'); ?></h3>
            <?php
            if (is_active_sidebar('shop-sidebar')) {
                dynamic_sidebar('shop-sidebar');
            } else {
                echo '<p class="text-sm text-gray-500">' . esc_html__('Add WooCommerce Filter Widgets to "Shop Sidebar".', 'motogear') . '</p>';
            }
            ?>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="w-full md:w-3/4">
        
        <header class="woocommerce-products-header mb-6">
            <?php if (apply_filters('woocommerce_show_page_title', true)) : ?>
                <h1 class="woocommerce-products-header__title page-title text-3xl font-display font-bold text-dark">
                    <?php woocommerce_page_title(); ?>
                </h1>
            <?php endif; ?>

            <?php
            do_action('woocommerce_archive_description');
            ?>
        </header>

        <div class="flex justify-between items-center mb-6 bg-gray-50 p-3 rounded-md">
            <?php
            woocommerce_result_count();
            woocommerce_catalog_ordering();
            ?>
        </div>

        <?php if (woocommerce_product_loop()) : ?>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6" id="product-grid">
                <?php
                if (wc_get_loop_prop('total')) {
                    while (have_posts()) {
                        the_post();
                        do_action('woocommerce_shop_loop');
                        wc_get_template_part('content', 'product');
                    }
                }
                ?>
            </div>

            <div class="mt-8 flex justify-center">
                <?php woocommerce_pagination(); ?>
            </div>

        <?php else : ?>
            <?php do_action('woocommerce_no_products_found'); ?>
        <?php endif; ?>

    </main>

</div>

<?php get_footer(); ?>
