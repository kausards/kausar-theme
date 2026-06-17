<?php

declare(strict_types=1);

namespace MotoGear\Interfaces;

/**
 * Interface ModuleInterface
 *
 * Contract for all modules within the MotoGear theme.
 */
interface ModuleInterface
{
    /**
     * Register early hooks, post types, etc.
     * Called during the initialization phase.
     *
     * @return void
     */
    public function register(): void;

    /**
     * Boot the module to perform active logic or late registrations.
     * Called after registration of all modules.
     *
     * @return void
     */
    public function boot(): void;
}
