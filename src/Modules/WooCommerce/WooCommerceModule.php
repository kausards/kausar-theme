<?php

declare(strict_types=1);

namespace MotoGear\Modules\WooCommerce;

use MotoGear\Core\AbstractModule;

/**
 * Class WooCommerceModule
 *
 * Bootstrapper for WooCommerce enhancements and overrides.
 */
class WooCommerceModule extends AbstractModule
{
    private Cart $cart;
    private Checkout $checkout;
    private Product $product;
    private FlashSale $flashSale;
    private AjaxSearch $ajaxSearch;
    private AjaxCart $ajaxCart;
    private Wishlist $wishlist;
    private OtpVerification $otpVerification;

    public function register(): void
    {
        // Only load if WooCommerce is active.
        if (!class_exists('WooCommerce')) {
            return;
        }

        parent::register();

        $this->cart = new Cart();
        $this->cart->registerHooks();

        $this->checkout = new Checkout();
        $this->checkout->registerHooks();

        $this->product = new Product();
        $this->product->registerHooks();

        $this->flashSale = new FlashSale();
        $this->flashSale->registerHooks();

        $this->ajaxSearch = new AjaxSearch();
        $this->ajaxSearch->registerHooks();

        $this->ajaxCart = new AjaxCart();
        $this->ajaxCart->registerHooks();

        $this->wishlist = new Wishlist();
        $this->wishlist->registerHooks();

        $this->otpVerification = new OtpVerification();
        $this->otpVerification->registerHooks();
    }

    public function boot(): void
    {
        if (!class_exists('WooCommerce')) {
            return;
        }
    }
}
