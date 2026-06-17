<?php

declare(strict_types=1);

namespace MotoGear\Modules\Navigation;

use MotoGear\Core\AbstractModule;

/**
 * Class NavigationModule
 *
 * Bootstrapper for navigation structures, Mega Menu, and walkers.
 */
class NavigationModule extends AbstractModule
{
    private MegaMenu $megaMenu;

    public function register(): void
    {
        parent::register();

        $this->megaMenu = new MegaMenu();
        $this->megaMenu->registerHooks();
    }
}
