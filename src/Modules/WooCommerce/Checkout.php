<?php

declare(strict_types=1);

namespace MotoGear\Modules\WooCommerce;

use MotoGear\Traits\HookableTrait;

/**
 * Class Checkout
 *
 * Enhances WooCommerce checkout (BD phone validation, custom fields, guest defaults).
 */
class Checkout
{
    use HookableTrait;

    /**
     * Make email optional and enforce Guest Checkout strategy.
     *
     * @param array $fields
     * @return array
     */
    public function filter_woocommerce_billing_fields(array $fields): array
    {
        if (isset($fields['billing_email'])) {
            $fields['billing_email']['required'] = false;
        }
        return $fields;
    }

    /**
     * Allow Guest Checkout strictly.
     *
     * @return bool
     */
    public function filter_woocommerce_checkout_registration_required(): bool
    {
        return false;
    }

    /**
     * Validate BD Phone Format.
     *
     * @return void
     */
    public function action_woocommerce_checkout_process(): void
    {
        $phone = $_POST['billing_phone'] ?? '';
        $clean = preg_replace('/[^0-9]/', '', (string)$phone);

        if (!preg_match('/^01[3-9]\d{8}$/', $clean)) {
            wc_add_notice(__('Please enter a valid Bangladesh mobile number (e.g. 01XXXXXXXXX).', 'motogear'), 'error');
        }
    }

    /**
     * Add manual Transaction ID fields for bKash/Nagad.
     *
     * @param \WC_Checkout $checkout
     * @return void
     */
    public function action_woocommerce_after_order_notes(\WC_Checkout $checkout): void
    {
        echo '<div id="custom-gateway-fields" style="display:none;">';
        woocommerce_form_field('transaction_id', [
            'type'        => 'text',
            'class'       => ['form-row-wide'],
            'label'       => __('bKash/Nagad Transaction ID', 'motogear'),
            'placeholder' => 'e.g. 8N7A6B5C4D',
            'required'    => false,
        ], $checkout->get_value('transaction_id'));
        echo '</div>';
    }

    /**
     * Save Transaction ID to Order Meta.
     *
     * @param \WC_Order $order
     * @return void
     */
    public function action_woocommerce_checkout_order_created_10_1(\WC_Order $order): void
    {
        $tid = sanitize_text_field($_POST['transaction_id'] ?? '');
        if (!empty($tid)) {
            $order->update_meta_data('_transaction_id_manual', $tid);
        }
    }
}
