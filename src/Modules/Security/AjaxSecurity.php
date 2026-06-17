<?php

declare(strict_types=1);

namespace MotoGear\Modules\Security;

use MotoGear\Traits\HookableTrait;
use MotoGear\Helpers\Logger;

/**
 * Class AjaxSecurity
 *
 * Provides central mechanisms for securing AJAX requests (Rate Limiting, Nonces).
 */
class AjaxSecurity
{
    use HookableTrait;

    /**
     * Helper to verify AJAX nonces uniformly.
     *
     * @param string $action Nonce action to verify against.
     * @param string $key Request key (default 'nonce').
     * @return bool
     */
    public static function verifyNonce(string $action = 'theme_ajax_nonce', string $key = 'nonce'): bool
    {
        $nonce = $_POST[$key] ?? $_GET[$key] ?? '';

        if (!wp_verify_nonce((string) $nonce, $action)) {
            Logger::error('Invalid AJAX nonce verification attempt.', [
                'action' => $action,
                'ip'     => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            ]);
            wp_send_json_error(['message' => __('Invalid security token. Please refresh and try again.', 'motogear')], 403);
            return false;
        }

        return true;
    }

    /**
     * Limit rate of AJAX requests per IP address to prevent abuse.
     *
     * @param string $action Identifier for the action to limit.
     * @param int $limit Maximum requests allowed.
     * @param int $window Time window in seconds.
     * @return void
     */
    public static function checkRateLimit(string $action, int $limit = 10, int $window = 60): void
    {
        $ip  = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $key = 'rate_' . $action . '_' . md5($ip);
        
        $count = (int) get_transient($key);

        if ($count >= $limit) {
            Logger::error('Rate limit exceeded for AJAX action.', [
                'action' => $action,
                'ip'     => $ip,
            ]);
            wp_send_json_error(['message' => __('Too many requests. Please wait.', 'motogear')], 429);
            wp_die();
        }

        // Increase count and set the transient expiration window.
        set_transient($key, $count + 1, $window);
    }
}
