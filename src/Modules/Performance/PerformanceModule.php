<?php

declare(strict_types=1);

namespace MotoGear\Modules\Performance;

use MotoGear\Core\AbstractModule;

/**
 * Class PerformanceModule
 *
 * Optimizes asset delivery and disables WP overhead.
 */
class PerformanceModule extends AbstractModule
{
    private BloatRemover $bloatRemover;
    private AssetManager $assetManager;

    public function register(): void
    {
        parent::register();

        $this->bloatRemover = new BloatRemover();
        $this->bloatRemover->registerHooks();

        $this->assetManager = new AssetManager();
        $this->assetManager->registerHooks();
    }

    public function boot(): void
    {
        // Late initialization logic.
    }
}
