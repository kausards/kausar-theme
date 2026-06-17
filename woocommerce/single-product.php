<?php
/**
 * WooCommerce Single Product Override
 *
 * @package MotoGear
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

get_header(); ?>

<div class="container mx-auto px-4 py-8">
    <?php while (have_posts()) : ?>
        <?php the_post(); ?>
        <?php wc_get_template_part('content', 'single-product'); ?>
    <?php endwhile; // end of the loop. ?>
</div>

<!-- Sticky Mobile ATC Bar -->
<div id="sticky-atc-bar" class="fixed bottom-0 left-0 right-0 bg-white border-t p-3 shadow-lg transform translate-y-full transition-transform duration-300 md:hidden z-40 flex items-center justify-between">
    <div class="flex items-center gap-3">
        <?php
        global $product;
        echo $product->get_image('thumbnail', ['class' => 'w-10 h-10 object-cover rounded']);
        ?>
        <div>
            <div class="text-xs font-bold line-clamp-1"><?php echo esc_html($product->get_name()); ?></div>
            <div class="text-sm text-primary font-bold"><?php echo wp_kses_post($product->get_price_html()); ?></div>
        </div>
    </div>
    <button class="btn-primary text-sm px-4 py-2" onclick="document.querySelector('.single_add_to_cart_button').click();">
        <?php esc_html_e('Add to Cart', 'motogear'); ?>
    </button>
</div>

<script>
    // Reveal Sticky ATC on scroll
    document.addEventListener('DOMContentLoaded', () => {
        const atcForm = document.querySelector('form.cart');
        const stickyBar = document.getElementById('sticky-atc-bar');
        
        if(atcForm && stickyBar) {
            const observer = new IntersectionObserver((entries) => {
                const [entry] = entries;
                if(!entry.isIntersecting) {
                    stickyBar.classList.remove('translate-y-full');
                } else {
                    stickyBar.classList.add('translate-y-full');
                }
            });
            observer.observe(atcForm);
        }
    });
</script>

<?php get_footer(); ?>
