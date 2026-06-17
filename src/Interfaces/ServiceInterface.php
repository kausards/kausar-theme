<?php

declare(strict_types=1);

namespace MotoGear\Interfaces;

/**
 * Interface ServiceInterface
 *
 * Standardizes interactions with external APIs or global services.
 */
interface ServiceInterface
{
    /**
     * Initialize the service.
     *
     * @return void
     */
    public function init(): void;
}
