<?php
/**
 * The template for displaying all single pages
 *
 * @package MotoGear
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header(); ?>

<main id="primary" class="site-main">
    <?php
    while (have_posts()) :
        the_post();
        
        // Let Elementor take over if it's an Elementor page. Otherwise wrap with container.
        if (class_exists('\\Elementor\\Plugin') && \Elementor\Plugin::$instance->documents->get(get_the_ID())->is_built_with_elementor()) {
            the_content();
        } else {
            ?>
            <div class="container mx-auto px-4 py-8">
                <header class="page-header mb-8">
                    <h1 class="page-title text-3xl font-display font-bold text-dark"><?php the_title(); ?></h1>
                </header>
                
                <div class="page-content prose max-w-none text-gray-700 bangla-text">
                    <?php
                    the_content();
                    wp_link_pages([
                        'before' => '<div class="page-links">' . esc_html__('Pages:', 'motogear'),
                        'after'  => '</div>',
                    ]);
                    ?>
                </div>
            </div>
            <?php
        }

    endwhile; // End of the loop.
    ?>
</main><!-- #primary -->

<?php get_footer(); ?>
