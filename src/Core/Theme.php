<?php

declare(strict_types=1);

namespace MotoGear\Core;

use MotoGear\Traits\SingletonTrait;
use MotoGear\Interfaces\ModuleInterface;

/**
 * Class Theme
 *
 * The micro-kernel that bootstraps and configures the theme.
 */
class Theme
{
    use SingletonTrait;

    /**
     * Array of registered modules.
     *
     * @var ModuleInterface[]
     */
    private array $modules = [];

    /**
     * Initialize the theme.
     *
     * @return void
     */
    public function init(): void
    {
        // Core Setup
        Setup::getInstance()->init();
        Assets::getInstance()->init();

        // Register Modules
        $this->registerModules();

        // Boot Modules
        foreach ($this->modules as $module) {
            $module->register();
        }

        foreach ($this->modules as $module) {
            $module->boot();
        }
    }

    /**
     * Load domain-specific modules.
     *
     * @return void
     */
    private function registerModules(): void
    {
        $moduleClasses = [
            \MotoGear\Modules\Blog\BlogModule::class,
            \MotoGear\Modules\Admin\AdminModule::class,
            \MotoGear\Modules\Navigation\NavigationModule::class,
            \MotoGear\Modules\Performance\PerformanceModule::class,
            \MotoGear\Modules\Security\SecurityModule::class,
            \MotoGear\Modules\Gutenberg\GutenbergModule::class,
            \MotoGear\Modules\SEO\SeoModule::class,
            \MotoGear\Modules\Customizer\CustomizerModule::class,
            \MotoGear\Modules\Builder\BuilderModule::class,
            \MotoGear\Modules\WooCommerce\WooCommerceModule::class,
            \MotoGear\Modules\Elementor\ElementorModule::class,
            \MotoGear\Modules\Shipping\SteadfastCourier::class,
            \MotoGear\Modules\SMS\SmsNotification::class,
        ];

        foreach ($moduleClasses as $class) {
            if (class_exists($class)) {
                $this->modules[$class] = new $class();
            }
        }
    }
}
