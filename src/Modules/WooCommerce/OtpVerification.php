<?php

declare(strict_types=1);

namespace MotoGear\Modules\WooCommerce;

use MotoGear\Traits\HookableTrait;
use MotoGear\Modules\Security\AjaxSecurity;
use MotoGear\Helpers\Logger;

/**
 * Class OtpVerification
 *
 * Prepares the OTP flow for Cash on Delivery via SMS/WhatsApp logic.
 */
class OtpVerification
{
    use HookableTrait;

    /**
     * Generate and send OTP.
     */
    public function action_wp_ajax_motogear_send_otp(): void
    {
        AjaxSecurity::verifyNonce();
        AjaxSecurity::checkRateLimit('send_otp', 5, 300); // Max 5 requests per 5 min

        $phone = preg_replace('/[^0-9]/', '', $_POST['phone'] ?? '');
        
        // strictly check BD 11-digit phone starting with 013-019
        if (empty($phone) || !preg_match('/^01[3-9]\d{8}$/', $phone)) {
            wp_send_json_error(['message' => __('Invalid phone number.', 'motogear')]);
        }

        $otp = wp_rand(1000, 9999);
        set_transient('cod_otp_' . md5($phone), $otp, 600); // 10 min expiry

        // @todo: Hook SMS API interface here.
        Logger::info("Mock: Generated OTP {$otp} for phone {$phone}");

        wp_send_json_success(['message' => __('OTP sent successfully.', 'motogear')]);
    }

    /**
     * Verify submitted OTP.
     */
    public function action_wp_ajax_motogear_verify_otp(): void
    {
        AjaxSecurity::verifyNonce();
        
        $phone = preg_replace('/[^0-9]/', '', $_POST['phone'] ?? '');
        $otp   = sanitize_text_field($_POST['otp'] ?? '');

        $stored_otp = get_transient('cod_otp_' . md5($phone));

        if ($stored_otp && (string)$stored_otp === (string)$otp) {
            delete_transient('cod_otp_' . md5($phone));
            wp_send_json_success(['message' => __('OTP verified.', 'motogear')]);
        }

        wp_send_json_error(['message' => __('Invalid or expired OTP.', 'motogear')]);
    }
}
