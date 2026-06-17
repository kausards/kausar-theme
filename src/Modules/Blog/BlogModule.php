<?php

declare(strict_types=1);

namespace MotoGear\Modules\Blog;

use MotoGear\Core\AbstractModule;

/**
 * Class BlogModule
 *
 * Bootstrapper for blog, single post, and archive specific functionalities.
 */
class BlogModule extends AbstractModule
{
    private BlogHooks $blogHooks;

    public function register(): void
    {
        parent::register();

        $this->blogHooks = new BlogHooks();
        $this->blogHooks->registerHooks();
    }
}
