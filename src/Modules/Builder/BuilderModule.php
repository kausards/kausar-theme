<?php

declare(strict_types=1);

namespace MotoGear\Modules\Builder;

use MotoGear\Core\AbstractModule;

/**
 * Class BuilderModule
 *
 * Manages custom logic for the Header and Footer builders (via Customizer bridging).
 */
class BuilderModule extends AbstractModule
{
    private HeaderBuilder $headerBuilder;
    private FooterBuilder $footerBuilder;

    public function register(): void
    {
        parent::register();

        $this->headerBuilder = new HeaderBuilder();
        $this->headerBuilder->registerHooks();

        $this->footerBuilder = new FooterBuilder();
        $this->footerBuilder->registerHooks();
    }
}
