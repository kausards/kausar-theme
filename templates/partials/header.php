<?php
/**
 * Partial: Main Header Layout
 *
 * @package MotoGear
 */
?>
<div class="header-inner container mx-auto px-4 py-4 flex items-center justify-between">
    <!-- Mobile Menu Trigger -->
    <div class="mobile-toggle md:hidden">
        <button id="mobile-menu-trigger" aria-label="<?php esc_attr_e('Open Menu', 'motogear'); ?>">
            <span class="block w-6 h-0.5 bg-dark mb-1"></span>
            <span class="block w-6 h-0.5 bg-dark mb-1"></span>
            <span class="block w-6 h-0.5 bg-dark"></span>
        </button>
    </div>

    <!-- Logo -->
    <div class="site-logo site-branding">
        <?php if (has_custom_logo()) : ?>
            <?php the_custom_logo(); ?>
        <?php else : ?>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="text-2xl font-display font-bold whitespace-nowrap text-dark hover:text-primary transition-colors">
                <?php bloginfo('name'); ?>
            </a>
            <?php
            $description = get_bloginfo('description', 'display');
            if ($description || is_customize_preview()) : ?>
                <p class="site-description text-sm text-gray-500 hidden md:block"><?php echo esc_html($description); ?></p>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- Desktop Navigation -->
    <nav id="site-navigation" class="main-navigation hidden lg:block" aria-label="<?php esc_attr_e('Primary menu', 'motogear'); ?>">
        <?php
        if (has_nav_menu('primary')) {
            wp_nav_menu([
                'theme_location' => 'primary',
                'menu_id'        => 'primary-menu',
                'container'      => false,
                'menu_class'     => 'flex gap-6 items-center font-heading font-medium',
            ]);
        }
        ?>
    </nav>

    <!-- Header Actions (Search, Theme Toggle, Cart) -->
    <div class="header-actions flex items-center gap-4">
        
        <!-- Search Trigger (Desktop) -->
        <div class="hidden md:flex relative group items-center">
            <button class="text-xl text-dark hover:text-primary transition-colors focus:outline-none">🔍</button>
            <div class="absolute right-0 top-full mt-2 w-72 bg-white shadow-xl rounded-md p-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-right z-50 border border-gray-100">
                <form role="search" method="get" class="search-form flex relative" action="<?php echo esc_url(home_url('/')); ?>">
                    <input type="search" class="w-full bg-gray-50 border border-gray-200 rounded px-3 py-2 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary" placeholder="<?php esc_attr_e('Search...', 'motogear'); ?>" value="<?php echo get_search_query(); ?>" name="s" autocomplete="off" />
                    <input type="hidden" name="post_type" value="product" />
                </form>
            </div>
        </div>

        <!-- Light/Dark Toggle -->
        <button id="theme-toggle" class="btn-theme-toggle text-xl leading-none focus:outline-none select-none transition-transform hover:scale-110" aria-label="<?php esc_attr_e('Toggle Theme', 'motogear'); ?>">
            🌙
        </button>

        <!-- Cart Trigger -->
        <?php if (class_exists('WooCommerce')) : ?>
            <button class="cart-trigger relative text-xl text-dark hover:text-primary transition-colors focus:outline-none" aria-label="<?php esc_attr_e('View Cart', 'motogear'); ?>">
                🛒
                <span class="cart-count absolute -top-2 -right-2 bg-primary text-white text-[10px] font-bold w-4 h-4 flex items-center justify-center rounded-full">
                    <?php echo esc_html((string)WC()->cart->get_cart_contents_count()); ?>
                </span>
            </button>
        <?php endif; ?>
    </div>
</div>

<!-- Load off-canvas components here so they are ready -->
<?php \MotoGear\Helpers\Template::render('components', 'mobile-menu'); ?>
<?php if (class_exists('WooCommerce')) \MotoGear\Helpers\Template::render('components', 'cart-drawer'); ?>