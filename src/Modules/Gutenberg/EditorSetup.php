<?php

declare(strict_types=1);

namespace MotoGear\Modules\Gutenberg;

use MotoGear\Traits\HookableTrait;

/**
 * Class EditorSetup
 *
 * Manages Gutenberg editor styles and support flags.
 */
class EditorSetup
{
    use HookableTrait;

    /**
     * Hook to after_setup_theme to add Gutenberg features.
     *
     * @return void
     */
    public function action_after_setup_theme(): void
    {
        // Add support for block styles.
        add_theme_support('wp-block-styles');

        // Add support for full and wide align images.
        add_theme_support('align-wide');

        // Add support for editor styles.
        add_theme_support('editor-styles');

        // Enqueue editor styles.
        add_editor_style('assets/css/editor-style.css');

        // Standard responsive embeds.
        add_theme_support('responsive-embeds');

        // Remove core block patterns if creating a strict premium theme.
        remove_theme_support('core-block-patterns');
    }
}
