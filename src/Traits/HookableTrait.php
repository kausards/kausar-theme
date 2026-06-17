<?php

declare(strict_types=1);

namespace MotoGear\Traits;

use ReflectionClass;
use ReflectionMethod;

/**
 * Trait HookableTrait
 *
 * Helper to automatically bind methods to WP actions/filters using naming conventions.
 * Example methods: action_init(), filter_the_title()
 */
trait HookableTrait
{
    /**
     * Register hooks based on method naming convention.
     *
     * - action_{hook_name}_{priority}_{accepted_args}
     * - filter_{hook_name}_{priority}_{accepted_args}
     *
     * @return void
     */
    public function registerHooks(): void
    {
        $reflection = new ReflectionClass($this);
        $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);

        foreach ($methods as $method) {
            $name = $method->getName();

            if (strpos($name, 'action_') === 0) {
                $this->parseAndAddHook('action', $name);
            } elseif (strpos($name, 'filter_') === 0) {
                $this->parseAndAddHook('filter', $name);
            }
        }
    }

    /**
     * Parse the method name and add the appropriate hook.
     *
     * @param string $type The hook type ('action' or 'filter').
     * @param string $methodName The exact method name.
     * @return void
     */
    private function parseAndAddHook(string $type, string $methodName): void
    {
        // Format: action_hook_name or action_hook_name_10_2
        $parts = explode('_', $methodName);
        
        // Remove the type ('action' or 'filter')
        array_shift($parts);

        $priority = 10;
        $acceptedArgs = 1;

        // Check if last part is numeric (args count) and second to last is numeric (priority)
        $lastPart = end($parts);
        if (is_numeric($lastPart)) {
            $prevPart = prev($parts);
            if (is_numeric($prevPart)) {
                $acceptedArgs = (int) $lastPart;
                $priority = (int) $prevPart;
                // Remove trailing priority and args from hook name
                array_pop($parts);
                array_pop($parts);
            }
        }

        $hookName = implode('_', $parts);

        if ($type === 'action') {
            add_action($hookName, [$this, $methodName], $priority, $acceptedArgs);
        } else {
            add_filter($hookName, [$this, $methodName], $priority, $acceptedArgs);
        }
    }
}
