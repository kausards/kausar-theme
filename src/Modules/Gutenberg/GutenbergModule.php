<?php

declare(strict_types=1);

namespace MotoGear\Modules\Gutenberg;

use MotoGear\Core\AbstractModule;

/**
 * Class GutenbergModule
 *
 * Bootstrapper for Gutenberg compatibility.
 */
class GutenbergModule extends AbstractModule
{
    private EditorSetup $editorSetup;

    public function register(): void
    {
        parent::register();

        $this->editorSetup = new EditorSetup();
        $this->editorSetup->registerHooks();
    }
}
