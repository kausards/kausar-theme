<?php

declare(strict_types=1);

namespace MotoGear\Modules\Navigation;

use Walker_Nav_Menu;

/**
 * Class MegaMenuWalker
 *
 * Custom walker to output mega menu HTML structures.
 */
class MegaMenuWalker extends Walker_Nav_Menu
{
    private bool $is_mega = false;

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0): void
    {
        // Parse mega menu flag for top depth.
        if ($depth === 0) {
            $this->is_mega = get_post_meta($item->ID, '_motogear_mega_menu', true) === '1';
        }

        if ($this->is_mega && $depth === 0) {
            $item->classes[] = 'has-mega-menu';
        }

        parent::start_el($output, $item, $depth, $args, $id);
    }

    public function start_lvl(&$output, $depth = 0, $args = null): void
    {
        if ($this->is_mega && $depth === 0) {
            $output .= '<div class="mega-menu-wrapper"><ul class="mega-menu-sub-menu">';
        } else {
            parent::start_lvl($output, $depth, $args);
        }
    }

    public function end_lvl(&$output, $depth = 0, $args = null): void
    {
        if ($this->is_mega && $depth === 0) {
            $output .= '</ul></div>';
        } else {
            parent::end_lvl($output, $depth, $args);
        }
    }
}
