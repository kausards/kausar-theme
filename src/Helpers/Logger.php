<?php

declare(strict_types=1);

namespace MotoGear\Helpers;

/**
 * Class Logger
 *
 * Provides safe, robust logging mechanisms wrapper around WordPress error_log.
 */
final class Logger
{
    /**
     * Log an error message.
     *
     * @param string $message
     * @param array<string, mixed> $context
     * @return void
     */
    public static function error(string $message, array $context = []): void
    {
        self::writeLog('ERROR', $message, $context);
    }

    /**
     * Log an informational message.
     *
     * @param string $message
     * @param array<string, mixed> $context
     * @return void
     */
    public static function info(string $message, array $context = []): void
    {
        self::writeLog('INFO', $message, $context);
    }

    /**
     * Log a debug message. Only written if WP_DEBUG is true.
     *
     * @param string $message
     * @param array<string, mixed> $context
     * @return void
     */
    public static function debug(string $message, array $context = []): void
    {
        if (defined('WP_DEBUG') && WP_DEBUG) {
            self::writeLog('DEBUG', $message, $context);
        }
    }

    /**
     * Internal method to write the formatted log to error_log.
     *
     * @param string $level
     * @param string $message
     * @param array<string, mixed> $context
     * @return void
     */
    private static function writeLog(string $level, string $message, array $context = []): void
    {
        $logMessage = sprintf('[MotoGear][%s] %s', $level, $message);

        if (!empty($context)) {
            $logMessage .= ' | Context: ' . wp_json_encode($context);
        }

        error_log($logMessage);
    }
}
