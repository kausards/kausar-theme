<?php

declare(strict_types=1);

namespace MotoGear\Modules\Elementor;

use MotoGear\Core\AbstractModule;

/**
 * Class ElementorModule
 *
 * Isolates all Elementor compatibility logic.
 */
class ElementorModule extends AbstractModule
{
    public function register(): void
    {
        // Only register hooks if Elementor is active.
        if (did_action('elementor/loaded')) {
            parent::register();
            add_action('elementor/widgets/register', [$this, 'registerWidgets']);
        }
    }

    /**
     * Register Elementor Widgets.
     *
     * @param \Elementor\Widgets_Manager $widgets_manager
     * @return void
     */
    public function registerWidgets($widgets_manager): void
    {
        $widgets_manager->register(new Widgets\ProductGridWidget());
        $widgets_manager->register(new Widgets\HeroBannerWidget());
    }

    public function boot(): void
    {
        if (!did_action('elementor/loaded')) {
            return;
        }
    }
}
