<?php

declare(strict_types=1);

namespace MotoGear\Modules\Performance;

use MotoGear\Traits\HookableTrait;

/**
 * Class AssetManager
 *
 * Manages optimization of enqueued scripts and stylesheets (defer, async, conditional loading).
 */
class AssetManager
{
    use HookableTrait;

    /**
     * Defer scripts to prevent render-blocking.
     * Runs with priority 10, 3 arguments.
     *
     * @param string $tag    The `<script>` tag.
     * @param string $handle The script handle.
     * @param string $src    The script src URL.
     * @return string
     */
    public function filter_script_loader_tag_10_3(string $tag, string $handle, string $src): string
    {
        // Prevent breaking admin panel.
        if (is_admin()) {
            return $tag;
        }

        // Scripts to skip deferring (e.g., jQuery if strictly required early).
        $exclude_defer = ['jquery-core', 'jquery-migrate'];

        if (in_array($handle, $exclude_defer, true)) {
            return $tag;
        }

        // Defer theme and WC scripts.
        if (strpos($tag, 'defer') === false) {
            $tag = str_replace('<script ', '<script defer ', $tag);
        }

        return $tag;
    }
}
