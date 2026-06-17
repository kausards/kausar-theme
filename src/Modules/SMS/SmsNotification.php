<?php

declare(strict_types=1);

namespace MotoGear\Modules\SMS;

use MotoGear\Core\AbstractModule;

/**
 * Class SmsNotification
 *
 * Handles sending SMS to customers via external API (e.g., BulkSMSBD or Greenweb).
 */
class SmsNotification extends AbstractModule
{
    /**
     * Initialize Module hooks.
     *
     * @return void
     */
    public function init(): void
    {
        // Customizer Settings
        add_action('customize_register', [$this, 'registerCustomizer']);
        
        // WooCommerce Order placed hook
        add_action('woocommerce_thankyou', [$this, 'sendOrderPlacedSms'], 10, 1);
        
        // WooCommerce Order status change hooks
        add_action('woocommerce_order_status_completed', [$this, 'sendOrderShippedSms'], 10, 1);
    }

    /**
     * Register SMS settings in Customizer.
     *
     * @param \WP_Customize_Manager $wp_customize
     */
    public function registerCustomizer($wp_customize): void
    {
        $wp_customize->add_section('motogear_sms', [
            'title'    => __('SMS Integration', 'motogear'),
            'panel'    => 'woocommerce',
            'priority' => 110,
        ]);

        $wp_customize->add_setting('sms_gateway_url', ['default' => '']);
        $wp_customize->add_control('sms_gateway_url', [
            'label'   => __('API URL', 'motogear'),
            'section' => 'motogear_sms',
            'type'    => 'text',
        ]);
        
        $wp_customize->add_setting('sms_api_key', ['default' => '']);
        $wp_customize->add_control('sms_api_key', [
            'label'   => __('API Key', 'motogear'),
            'section' => 'motogear_sms',
            'type'    => 'text',
        ]);

        $wp_customize->add_setting('sms_sender_id', ['default' => '']);
        $wp_customize->add_control('sms_sender_id', [
            'label'   => __('Sender ID', 'motogear'),
            'section' => 'motogear_sms',
            'type'    => 'text',
        ]);
        
        $wp_customize->add_setting('sms_enable_order_placed', ['default' => false]);
        $wp_customize->add_control('sms_enable_order_placed', [
            'label'   => __('Enable Order Placed SMS?', 'motogear'),
            'section' => 'motogear_sms',
            'type'    => 'checkbox',
        ]);
    }

    /**
     * Send order placed SMS.
     *
     * @param int $order_id
     */
    public function sendOrderPlacedSms($order_id): void
    {
        if (!get_theme_mod('sms_enable_order_placed', false)) {
            return;
        }

        $order = wc_get_order($order_id);
        if (!$order || $order->get_meta('_sms_placed_sent')) {
            return;
        }

        $name = $order->get_billing_first_name();
        $number = $order->get_billing_phone();
        $order_num = $order->get_order_number();
        
        $message = sprintf(
            __('Dear %s, your order #%s has been successfully placed at MotoGear. Thank you!', 'motogear'),
            $name,
            $order_num
        );

        $result = $this->sendSms($number, $message);
        if ($result) {
            $order->update_meta_data('_sms_placed_sent', 'yes');
            $order->save();
        }
    }

    /**
     * Send order shipped SMS.
     *
     * @param int $order_id
     */
    public function sendOrderShippedSms($order_id): void
    {
        $order = wc_get_order($order_id);
        if (!$order || $order->get_meta('_sms_shipped_sent')) {
            return;
        }

        $name = $order->get_billing_first_name();
        $number = $order->get_billing_phone();
        $order_num = $order->get_order_number();
        
        $message = sprintf(
            __('Great news %s! Your order #%s has been handed over to the courier.', 'motogear'),
            $name,
            $order_num
        );

        $result = $this->sendSms($number, $message);
        if ($result) {
            $order->update_meta_data('_sms_shipped_sent', 'yes');
            $order->save();
        }
    }

    /**
     * Helper to send SMS via remote post.
     *
     * @param string $number
     * @param string $message
     * @return bool
     */
    private function sendSms(string $number, string $message): bool
    {
        $url = get_theme_mod('sms_gateway_url', '');
        $api_key = get_theme_mod('sms_api_key', '');
        $sender_id = get_theme_mod('sms_sender_id', '');

        if (!$url || !$api_key) return false;

        $response = wp_remote_post($url, [
            'body' => [
                'api_key' => $api_key,
                'senderid' => $sender_id,
                'number' => $number,
                'message' => $message
            ]
        ]);

        return !is_wp_error($response);
    }
}
