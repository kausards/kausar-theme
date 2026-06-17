<?php
/**
 * MotoGear Theme Bootstrapper
 *
 * @package MotoGear
 */

declare(strict_types=1);

// Exit if accessed directly.
if (!defined('ABSPATH')) {
    exit;
}

// Define Theme Constants.
define('MOTOGEAR_VERSION', '1.0.0');
define('MOTOGEAR_DIR', trailingslashit(get_template_directory()));
define('MOTOGEAR_URI', trailingslashit(get_template_directory_uri()));

// Require Composer Autoloader or fallback to custom PSR-4 autoloader.
if (file_exists(MOTOGEAR_DIR . 'vendor/autoload.php')) {
    require_once MOTOGEAR_DIR . 'vendor/autoload.php';
} else {
    require_once MOTOGEAR_DIR . 'autoloader.php';
}

// Boot the Theme Kernel.
if (class_exists('MotoGear\\Core\\Theme')) {
    MotoGear\Core\Theme::getInstance()->init();
}
