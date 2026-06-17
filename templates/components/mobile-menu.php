<?php
/**
 * Partial: Mobile Menu Drawer
 *
 * @package MotoGear
 */
?>
<div id="mobile-drawer" class="mobile-drawer fixed inset-y-0 left-0 z-50 w-[85vw] min-w-[320px] max-w-[400px] bg-dark text-white transform -translate-x-full transition-transform duration-300 ease-in-out md:hidden flex flex-col">
    <!-- Header -->
    <div class="mobile-drawer-header flex justify-between items-center p-4 border-b border-gray-700">
        <span class="font-bold text-lg uppercase tracking-wider"><?php esc_html_e('Menu', 'motogear'); ?></span>
        <button class="close-drawer text-2xl leading-none" aria-label="<?php esc_attr_e('Close Menu', 'motogear'); ?>">&times;</button>
    </div>
    
    <!-- Search -->
    <div class="mobile-search p-4 border-b border-gray-700">
        <form role="search" method="get" class="search-form relative" action="<?php echo esc_url(home_url('/')); ?>">
            <input type="search" class="w-full bg-dark-soft border border-gray-600 rounded-md px-4 py-3 text-sm focus:outline-none focus:border-primary text-white" placeholder="<?php esc_attr_e('Search products...', 'motogear'); ?>" value="<?php echo get_search_query(); ?>" name="s" autocomplete="off" />
            <input type="hidden" name="post_type" value="product" />
            <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">🔍</button>
        </form>
    </div>

    <!-- Navigation -->
    <nav class="mobile-navigation overflow-y-auto flex-1">
        <?php
        if (has_nav_menu('mobile')) {
            wp_nav_menu([
                'theme_location' => 'mobile',
                'container'      => false,
                'menu_class'     => 'flex flex-col',
                'link_before'    => '<span class="block px-4 py-3 border-b border-gray-800 text-sm font-medium">',
                'link_after'     => '</span>',
            ]);
        }
        ?>
    </nav>
    
    <!-- Contact & Footer elements -->
    <div class="mobile-footer p-4 border-t border-gray-700 mt-auto bg-dark-soft">
        <?php $whatsapp = get_theme_mod('motogear_whatsapp_number', ''); ?>
        <?php if ($whatsapp) : ?>
            <a href="https://wa.me/<?php echo esc_attr($whatsapp); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-sm text-green-400 font-medium mb-3">
                <span class="text-xl">💬</span>
                <?php esc_html_e('Order via WhatsApp', 'motogear'); ?>
            </a>
            <a href="tel:<?php echo esc_attr($whatsapp); ?>" class="flex items-center gap-2 text-sm text-gray-300 font-medium mb-1">
                <span class="text-xl">📞</span>
                <?php echo esc_html($whatsapp); ?>
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Backdrop -->
<div id="mobile-overlay" class="mobile-overlay fixed inset-0 bg-black bg-opacity-60 z-40 hidden md:hidden opacity-0 transition-opacity duration-300 cursor-pointer"></div>
