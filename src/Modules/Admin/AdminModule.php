<?php

declare(strict_types=1);

namespace MotoGear\Modules\Admin;

use MotoGear\Core\AbstractModule;

/**
 * Class AdminModule
 *
 * Bootstrapper for the WP Admin Theme Options panel and custom admin logic.
 */
class AdminModule extends AbstractModule
{
    private ThemeOptions $themeOptions;

    public function register(): void
    {
        parent::register();

        $this->themeOptions = new ThemeOptions();
        $this->themeOptions->registerHooks();
    }
}
