<?php

declare(strict_types=1);

namespace MotoGear\Core;

use MotoGear\Interfaces\ModuleInterface;
use MotoGear\Traits\HookableTrait;

/**
 * Class AbstractModule
 *
 * Base module class providing common hook registration functionality.
 */
abstract class AbstractModule implements ModuleInterface
{
    use HookableTrait;

    /**
     * Register hooks automatically based on method names.
     * Can be overridden by child classes if custom registration logic is needed.
     *
     * @return void
     */
    public function register(): void
    {
        $this->registerHooks();
    }

    /**
     * Default empty boot method.
     * Child classes can override this to perform late initializations.
     *
     * @return void
     */
    public function boot(): void
    {
        // Default empty implementation.
    }
}
