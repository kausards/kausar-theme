<?php
/**
 * The front page template file
 *
 * @package MotoGear
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header(); ?>

<main id="primary" class="site-main">
    <?php
    if (class_exists('\\Elementor\\Plugin') && \Elementor\Plugin::$instance->documents->get(get_the_ID()) && \Elementor\Plugin::$instance->documents->get(get_the_ID())->is_built_with_elementor()) {
        // If built with Elementor, let Elementor take full width control.
        while (have_posts()) :
            the_post();
            the_content();
        endwhile;
    } else {
        // Fallback Native Layout for Front Page
        ?>
        <div class="container mx-auto px-4 py-12">
            <!-- Hero Fallback -->
            <div class="motogear-hero text-center mb-12 py-16 bg-gradient-to-r from-gray-50 to-gray-100 rounded-2xl border border-gray-100 px-4 shadow-[inset_0_0_40px_rgba(0,0,0,0.02)]">
                <h1 class="text-4xl md:text-5xl font-heading font-bold text-dark mb-4 bangla-text"><?php esc_html_e('জনপ্রিয় হেলমেট কালেকশন', 'motogear'); ?></h1>
                <p class="text-gray-500 max-w-2xl mx-auto mb-8 text-sm md:text-base leading-relaxed bangla-text">
                    <?php esc_html_e('নিরাপত্তা এবং স্টাইল, দুটোই একসাথে। আমাদের লেটেস্ট বাইক গিয়ার এক্সপ্লোর করুন।', 'motogear'); ?>
                </p>
                <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn-primary inline-block min-w-[200px] text-lg py-3">
                    <?php esc_html_e('Shop Now', 'motogear'); ?>
                </a>
            </div>

            <!-- Recent Products -->
            <?php if (class_exists('WooCommerce')) : ?>
                <div class="recent-products">
                    <h2 class="text-2xl font-bold font-heading mb-6 flex items-center justify-between">
                        <span><?php esc_html_e('New Arrivals', 'motogear'); ?></span>
                        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="text-sm text-primary font-medium hover:underline"><?php esc_html_e('View All →', 'motogear'); ?></a>
                    </h2>
                    
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                        <?php
                        $args = [
                            'post_type'      => 'product',
                            'posts_per_page' => 8,
                            'post_status'    => 'publish',
                        ];
                        $loop = new WP_Query($args);

                        if ($loop->have_posts()) {
                            while ($loop->have_posts()) : $loop->the_post();
                                wc_get_template_part('content', 'product');
                            endwhile;
                        } else {
                            echo esc_html__('No products found', 'motogear');
                        }
                        wp_reset_postdata();
                        ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
    ?>
</main>

<?php get_footer(); ?>
