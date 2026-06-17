<?php

declare(strict_types=1);

namespace MotoGear\Modules\Security;

use MotoGear\Traits\HookableTrait;
use WP_Error;

/**
 * Class Hardening
 *
 * Applies security enforcement to the WordPress environment.
 */
class Hardening
{
    use HookableTrait;

    /**
     * Hook to init to prevent user enumeration.
     *
     * @return void
     */
    public function action_init(): void
    {
        // Block /?author=1 user enumeration.
        if (isset($_SERVER['QUERY_STRING']) && preg_match('/author=([0-9]*)/i', $_SERVER['QUERY_STRING'])) {
            wp_safe_redirect(home_url('/'), 301);
            exit;
        }

        // Remove WP Version from header and RSS.
        remove_action('wp_head', 'wp_generator');
        add_filter('the_generator', '__return_empty_string');

        // Remove XML-RPC and RSD links
        remove_action('wp_head', 'rsd_link');
        remove_action('wp_head', 'wlwmanifest_link');
    }

    /**
     * Disable XML-RPC logic entirely.
     *
     * @return bool
     */
    public function filter_xmlrpc_enabled(): bool
    {
        return false;
    }

    /**
     * Append strict security headers to all responses.
     *
     * @return void
     */
    public function action_send_headers(): void
    {
        if (!headers_sent()) {
            header('X-Frame-Options: SAMEORIGIN');
            header('X-Content-Type-Options: nosniff');
            header('X-XSS-Protection: 1; mode=block');
            header('Referrer-Policy: strict-origin-when-cross-origin');
            header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        }
    }

    /**
     * Disable the default WP REST API author endpoint to prevent enumeration.
     *
     * @param mixed $response
     * @return mixed
     */
    public function filter_rest_prepare_user($response)
    {
        if (isset($response->data)) {
            unset($response->data['slug'], $response->data['description'], $response->data['link']);
        }
        return $response;
    }

    /**
     * Enforce authentication for WooCommerce REST API endpoints.
     *
     * @param mixed $result
     * @return mixed
     */
    public function filter_rest_authentication_errors($result)
    {
        if (!empty($result)) {
            return $result;
        }

        $internalUri = $_SERVER['REQUEST_URI'] ?? '';
        if (!is_user_logged_in() && strpos($internalUri, '/wc/') !== false) {
            return new WP_Error('rest_not_logged_in', __('WC API requires authentication.', 'motogear'), ['status' => 401]);
        }

        return $result;
    }
}
