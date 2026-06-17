<?php

declare(strict_types=1);

namespace MotoGear\Modules\Customizer;

use MotoGear\Core\AbstractModule;

/**
 * Class CustomizerModule
 *
 * Manages Appearance -> Customize options.
 */
class CustomizerModule extends AbstractModule
{
    private CustomizerManager $customizerManager;

    public function register(): void
    {
        parent::register();

        $this->customizerManager = new CustomizerManager();
        $this->customizerManager->registerHooks();
    }

    public function boot(): void
    {
        // Late boot logic for Customizer output/CSS generation.
    }
}
