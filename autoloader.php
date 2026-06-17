<?php
/**
 * PSR-4 Autoloader
 *
 * Provides a native fallback in case Composer is not used or vendor/autoload.php is missing.
 * This is crucial for premium themes so they work immediately upon ZIP upload.
 *
 * @package MotoGear
 */

declare(strict_types=1);

spl_autoload_register(function (string $class) {
    // Project-specific namespace prefix
    $prefix = 'MotoGear\\';

    // Base directory for the namespace prefix
    $base_dir = __DIR__ . '/src/';

    // Does the class use the namespace prefix?
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        // No, move to the next registered autoloader
        return;
    }

    // Get the relative class name
    $relative_class = substr($class, $len);

    // Replace the namespace prefix with the base directory, replace namespace
    // separators with directory separators in the relative class name, append
    // with .php
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    // If the file exists, require it
    if (file_exists($file)) {
        require $file;
    }
});
