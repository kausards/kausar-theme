<?php

declare(strict_types=1);

namespace MotoGear\Modules\Blog;

use MotoGear\Traits\HookableTrait;

/**
 * Class BlogHooks
 *
 * Handles native WordPress blog hooks like excerpts, pagination, and meta data.
 */
class BlogHooks
{
    use HookableTrait;

    /**
     * Modify the default excerpt length.
     *
     * @param int $length
     * @return int
     */
    public function filter_excerpt_length(int $length): int
    {
        return 20;
    }

    /**
     * Modify the default excerpt more string.
     *
     * @param string $more
     * @return string
     */
    public function filter_excerpt_more(string $more): string
    {
        return '...';
    }

    /**
     * Add custom classes to post pagination.
     *
     * @param string $html
     * @return string
     */
    public function filter_navigation_markup_template(string $html): string
    {
        return '<nav class="navigation %1$s" aria-label="%4$s"><div class="nav-links flex justify-center gap-2 mt-8">%3$s</div></nav>';
    }
}
