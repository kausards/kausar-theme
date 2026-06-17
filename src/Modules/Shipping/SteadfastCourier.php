<?php

declare(strict_types=1);

namespace MotoGear\Modules\Shipping;

use MotoGear\Core\AbstractModule;

/**
 * Class SteadfastCourier
 *
 * Integrates WooCommerce with Steadfast Courier API for automatic order forwarding.
 */
class SteadfastCourier extends AbstractModule
{
    /**
     * @var string
     */
    private $api_url = 'https://portal.packzy.com/api/v1/create_order';

    /**
     * Initialize Module hooks.
     *
     * @return void
     */
    public function init(): void
    {
        // Register customizer settings for API keys
        add_action('customize_register', [$this, 'registerCustomizer']);
        
        // Add meta box to orders to show Steadfast status / push manually
        add_action('add_meta_boxes', [$this, 'addOrderMetaBox']);
        
        // Hook into WooCommerce order status changes to automate
        add_action('woocommerce_order_status_processing', [$this, 'pushOrderToSteadfast'], 10, 2);
    }

    /**
     * Add settings to WP Customizer.
     *
     * @param \WP_Customize_Manager $wp_customize
     */
    public function registerCustomizer($wp_customize): void
    {
        $wp_customize->add_section('motogear_steadfast', [
            'title'    => __('Steadfast Courier Integration', 'motogear'),
            'panel'    => 'woocommerce',
            'priority' => 100,
        ]);

        $wp_customize->add_setting('steadfast_api_key', ['default' => '']);
        $wp_customize->add_control('steadfast_api_key', [
            'label'   => __('API Key', 'motogear'),
            'section' => 'motogear_steadfast',
            'type'    => 'text',
        ]);

        $wp_customize->add_setting('steadfast_secret_key', ['default' => '']);
        $wp_customize->add_control('steadfast_secret_key', [
            'label'   => __('Secret Key', 'motogear'),
            'section' => 'motogear_steadfast',
            'type'    => 'text',
        ]);
        
        $wp_customize->add_setting('steadfast_auto_push', ['default' => false]);
        $wp_customize->add_control('steadfast_auto_push', [
            'label'   => __('Auto push on Processing?', 'motogear'),
            'section' => 'motogear_steadfast',
            'type'    => 'checkbox',
        ]);
    }

    /**
     * Push order to Steadfast.
     *
     * @param int $order_id
     * @param \WC_Order $order
     */
    public function pushOrderToSteadfast($order_id, $order = null): void
    {
        if (!get_theme_mod('steadfast_auto_push', false)) {
            return; // Not set to auto push
        }
        
        if (get_post_meta($order_id, '_steadfast_consignment_id', true)) {
            return; // Already pushed
        }

        if (!$order) {
            $order = wc_get_order($order_id);
        }
        
        $this->sendRequest($order);
    }

    /**
     * Build and send request to Steadfast.
     *
     * @param \WC_Order $order
     */
    private function sendRequest(\WC_Order $order): void
    {
        $api_key = get_theme_mod('steadfast_api_key', '');
        $secret_key = get_theme_mod('steadfast_secret_key', '');

        if (empty($api_key) || empty($secret_key)) {
            return; // Missing config
        }

        $items = '';
        foreach ($order->get_items() as $item) {
            $items .= $item->get_name() . ' x ' . $item->get_quantity() . ', ';
        }

        $data = [
            'invoice' => $order->get_order_number(),
            'recipient_name' => $order->get_shipping_first_name() . ' ' . $order->get_shipping_last_name(),
            'recipient_phone' => $order->get_billing_phone(),
            'recipient_address' => $order->get_shipping_address_1() . ', ' . $order->get_shipping_city(),
            'cod_amount' => $order->get_total(),
            'note' => rtrim($items, ', '),
        ];

        $response = wp_remote_post($this->api_url, [
            'headers' => [
                'Api-Key' => $api_key,
                'Secret-Key' => $secret_key,
                'Content-Type' => 'application/json',
            ],
            'body' => wp_json_encode($data),
            'timeout' => 15,
        ]);

        if (is_wp_error($response)) {
            $order->add_order_note('Steadfast API Error: ' . $response->get_error_message());
            return;
        }

        $body = wp_remote_retrieve_body($response);
        $result = json_decode($body, true);

        if (isset($result['status']) && $result['status'] == 200 && isset($result['consignment_id'])) {
            update_post_meta($order->get_id(), '_steadfast_consignment_id', sanitize_text_field($result['consignment_id']));
            update_post_meta($order->get_id(), '_steadfast_tracking_code', sanitize_text_field($result['tracking_code']));
            $order->add_order_note('Order successfully pushed to SteadfastCourier. Consignment ID: ' . $result['consignment_id']);
        } else {
            $order->add_order_note('Steadfast push failed. Response: ' . wp_kses_post($body));
        }
    }

    /**
     * Meta box.
     */
    public function addOrderMetaBox(): void
    {
        add_meta_box(
            'motogear_steadfast_meta',
            __('Steadfast Courier', 'motogear'),
            [$this, 'renderMetaBox'],
            'shop_order',
            'side',
            'core'
        );
    }

    /**
     * Render Meta Box.
     */
    public function renderMetaBox($post): void
    {
        $consignment = get_post_meta($post->ID, '_steadfast_consignment_id', true);
        $tracking = get_post_meta($post->ID, '_steadfast_tracking_code', true);
        
        if ($consignment) {
            echo '<p><strong>Consignment ID:</strong> ' . esc_html($consignment) . '</p>';
            echo '<p><strong>Tracking Code:</strong> ' . esc_html($tracking) . '</p>';
        } else {
            echo '<p>Order not pushed to Steadfast yet.</p>';
            // Form to manually push could be added here
        }
    }
}
