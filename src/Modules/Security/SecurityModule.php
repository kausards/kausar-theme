<?php

declare(strict_types=1);

namespace MotoGear\Modules\Security;

use MotoGear\Core\AbstractModule;

/**
 * Class SecurityModule
 *
 * Hardens the application and manages request validation.
 */
class SecurityModule extends AbstractModule
{
    private Hardening $hardening;
    private AjaxSecurity $ajaxSecurity;

    public function register(): void
    {
        parent::register();

        $this->hardening = new Hardening();
        $this->hardening->registerHooks();

        $this->ajaxSecurity = new AjaxSecurity();
        $this->ajaxSecurity->registerHooks();
    }

    public function boot(): void
    {
        // Late initialization logic if necessary.
    }
}
