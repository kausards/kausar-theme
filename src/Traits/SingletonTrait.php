<?php

declare(strict_types=1);

namespace MotoGear\Traits;

/**
 * Trait SingletonTrait
 *
 * Implements the Singleton pattern.
 */
trait SingletonTrait
{
    /**
     * The single instance of the class.
     *
     * @var static|null
     */
    private static ?self $instance = null;

    /**
     * Prevent instantiation from outside.
     */
    protected function __construct()
    {
        // Protected constructor.
    }

    /**
     * Prevent cloning.
     */
    protected function __clone()
    {
        // Protected clone.
    }

    /**
     * Prevent wakeup/unserialization.
     */
    public function __wakeup()
    {
        // Protected wakeup.
    }

    /**
     * Get the single instance of the class.
     *
     * @return static
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new static();
        }

        return self::$instance;
    }
}
