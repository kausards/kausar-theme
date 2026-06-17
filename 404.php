<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package MotoGear
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main container mx-auto px-4 py-16 text-center">
    <section class="error-404 not-found max-w-2xl mx-auto">
        <header class="page-header mb-8">
            <h1 class="page-title text-6xl font-display font-bold text-primary mb-4"><?php esc_html_e('404', 'motogear'); ?></h1>
            <h2 class="text-3xl font-heading font-bold text-dark"><?php esc_html_e('Oops! That page can&rsquo;t be found.', 'motogear'); ?></h2>
        </header>

        <div class="page-content">
            <p class="text-gray-500 mb-8"><?php esc_html_e('It looks like nothing was found at this location. Maybe try a search?', 'motogear'); ?></p>

            <form role="search" method="get" class="search-form flex relative max-w-md mx-auto" action="<?php echo esc_url(home_url('/')); ?>">
                <input type="search" class="w-full bg-gray-50 border border-gray-200 rounded px-4 py-3 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary shadow-sm" placeholder="<?php esc_attr_e('Search products or posts...', 'motogear'); ?>" value="<?php echo get_search_query(); ?>" name="s" autocomplete="off" />
                <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary transition-colors">🔍</button>
            </form>
            
            <a href="<?php echo esc_url(home_url()); ?>" class="inline-block mt-8 btn-primary px-8 py-3"><?php esc_html_e('Return to Home', 'motogear'); ?></a>
        </div>
    </section>
</main>

<?php get_footer(); ?>
