<?php

declare(strict_types=1);

namespace MotoGear\Modules\Navigation;

use MotoGear\Traits\HookableTrait;
use WP_Post;

/**
 * Class MegaMenu
 *
 * Adds mega menu UI options to the WordPress menu screen and saves meta data.
 */
class MegaMenu
{
    use HookableTrait;

    /**
     * Add custom fields to menu items.
     * Hooks into wp_nav_menu_item_custom_fields.
     *
     * @param int $item_id
     * @param WP_Post $item
     * @param int $depth
     * @param \stdClass $args
     * @return void
     */
    public function action_wp_nav_menu_item_custom_fields_10_4(int $item_id, WP_Post $item, int $depth, $args): void
    {
        // Only show mega menu toggle on top level items.
        if ($depth === 0) {
            $is_mega = get_post_meta($item_id, '_motogear_mega_menu', true);
            ?>
            <p class="field-motogear-mega-menu description description-wide">
                <label for="edit-menu-item-motogear-mega-menu-<?php echo esc_attr((string)$item_id); ?>">
                    <input type="checkbox" id="edit-menu-item-motogear-mega-menu-<?php echo esc_attr((string)$item_id); ?>" value="1" name="menu-item-motogear-mega-menu[<?php echo esc_attr((string)$item_id); ?>]" <?php checked($is_mega, '1'); ?> />
                    <?php esc_html_e('Enable Mega Menu UI for this item', 'motogear'); ?>
                </label>
            </p>
            <?php
        }
    }

    /**
     * Save the custom menu item fields.
     *
     * @param int $menu_id
     * @param int $menu_item_db_id
     * @return void
     */
    public function action_wp_update_nav_menu_item_10_2(int $menu_id, int $menu_item_db_id): void
    {
        if (isset($_POST['menu-item-motogear-mega-menu'][$menu_item_db_id])) {
            update_post_meta($menu_item_db_id, '_motogear_mega_menu', '1');
        } else {
            delete_post_meta($menu_item_db_id, '_motogear_mega_menu');
        }
    }

    /**
     * Hook the custom walker.
     *
     * @param array $args
     * @return array
     */
    public function filter_wp_nav_menu_args(array $args): array
    {
        if (isset($args['theme_location']) && $args['theme_location'] === 'primary') {
            $args['walker'] = new MegaMenuWalker();
        }
        return $args;
    }
}
