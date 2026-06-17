<?php
/**
 * The template for displaying all single posts
 *
 * @package MotoGear
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header(); ?>

<main id="primary" class="site-main container mx-auto px-4 py-8 flex flex-col lg:flex-row gap-8">
    <div class="w-full lg:w-2/3">
        <?php
        while (have_posts()) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header mb-6">
                    <h1 class="entry-title text-3xl font-display font-bold text-dark mb-4"><?php the_title(); ?></h1>
                    
                    <div class="entry-meta text-sm text-gray-500 mb-6 flex gap-4">
                        <span class="posted-on">📅 <?php echo get_the_date(); ?></span>
                        <span class="byline">👤 <?php the_author(); ?></span>
                    </div>

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumbnail mb-6 rounded-xl overflow-hidden aspect-video">
                            <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover']); ?>
                        </div>
                    <?php endif; ?>
                </header>

                <div class="entry-content prose max-w-none text-gray-700 bangla-text">
                    <?php
                    the_content();

                    wp_link_pages([
                        'before' => '<div class="page-links">' . esc_html__('Pages:', 'motogear'),
                        'after'  => '</div>',
                    ]);
                    ?>
                </div>

                <footer class="entry-footer mt-8 pt-4 border-t">
                    <?php 
                    $categories_list = get_the_category_list(esc_html__(', ', 'motogear'));
                    if ($categories_list) {
                        printf('<span class="cat-links block mb-2 text-sm">📁 ' . esc_html__('Categories: %1$s', 'motogear') . '</span>', wp_kses_post($categories_list)); // WPCS: XSS OK.
                    }
                    ?>
                </footer>
            </article>

            <?php
            // If comments are open or we have at least one comment, load up the comment template.
            if (comments_open() || get_comments_number()) :
                comments_template();
            endif;

        endwhile; // End of the loop.
        ?>
    </div>

    <!-- Sidebar -->
    <aside class="w-full lg:w-1/3">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 sticky top-24">
            <?php
            if (is_active_sidebar('sidebar-1')) {
                dynamic_sidebar('sidebar-1');
            } else {
                echo '<p class="text-sm text-gray-500">Please add widgets to the main sidebar.</p>';
            }
            ?>
        </div>
    </aside>
</main><!-- #primary -->

<?php get_footer(); ?>
