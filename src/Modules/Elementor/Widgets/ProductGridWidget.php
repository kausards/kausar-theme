<?php

declare(strict_types=1);

namespace MotoGear\Modules\Elementor\Widgets;

use Elementor\Widget_Base;

/**
 * Class ProductGridWidget
 *
 * Elementor widget to display dynamic product grids using theme templates.
 */
class ProductGridWidget extends Widget_Base
{
    public function get_name(): string
    {
        return 'motogear_product_grid';
    }

    public function get_title(): string
    {
        return __('MotoGear Product Grid', 'motogear');
    }

    public function get_icon(): string
    {
        return 'eicon-products';
    }

    public function get_categories(): array
    {
        return ['general'];
    }

    protected function register_controls(): void
    {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'motogear'),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'limit',
            [
                'label'   => __('Products Limit', 'motogear'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => 8,
            ]
        );

        $this->end_controls_section();
    }

    protected function render(): void
    {
        $settings = $this->get_settings_for_display();
        
        // Output skeleton or preloader mapping here if needed.
        echo '<div class="motogear-elementor-product-grid" data-limit="' . esc_attr((string)$settings['limit']) . '">';
        \MotoGear\Helpers\Template::render('components', 'product-row', ['limit' => $settings['limit']]);
        echo '</div>';
    }
}
