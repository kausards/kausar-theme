# Premium WordPress Theme Architecture Specification

This document details the complete Software Architecture for the Motorcycle Accessories Shop Premium Theme. It maps out the system's structural components, initialization flows, and module responsibilities. This architecture relies strictly on OOP, PSR-4 autoloading, and modular decoupling.

---

## 1. Project Architecture Overview
The theme's core acts as a micro-kernel (the `Theme` class) which registers, configures, and boots isolated `Modules`. Each module encapsulates a distinct domain of the theme (e.g., WooCommerce, Security, Performance).
* **Decoupled Architecture:** Modules do not communicate directly. They interact via WordPress Hooks (Event-Driven Architecture) or injected Services.
* **Service Layer:** External integrations (SMS, Courier APIs) are abstracted into Services using Interfaces.
* **View Layer:** Templates completely separate presentation logic (`/templates/` and `/woocommerce/`) from business logic (`/src/`).

---

## 2. Namespaces & Autoloading

### Autoloading
We utilize **Composer PSR-4 Autoloading**. No `require_once` statements are allowed for class loading.
* **Root Namespace:** `MotoGear\`
* **Mapping:** `"MotoGear\\" : "src/"`

### Namespaces Hierarchy
* `MotoGear\Core` - Bootstrap and kernel logic.
* `MotoGear\Interfaces` - Contracts and abstract definitions.
* `MotoGear\Traits` - Shared horizontal logic.
* `MotoGear\Modules` - Domain-specific functionality (Security, Performance, etc.).
* `MotoGear\Modules\WooCommerce` - specialized WooCommerce logic.
* `MotoGear\Modules\Elementor` - specialized Elementor logic.
* `MotoGear\Services` - Service layer for external APIs.
* `MotoGear\Helpers` - Static utility methods.

---

## 3. Interfaces & Traits

### Interfaces
* `ModuleInterface`: Requires `register()` and `boot()` methods. Ensures every module can be uniformly initialized by the core Theme engine.
* `ServiceInterface`: Standardizes interaction with external APIs.
* `SmsGatewayInterface`: Defines methods `sendOtp()`, `verifyOtp()`.
* `CourierInterface`: Defines methods `createConsignment()`, `trackConsignment()`.

### Traits
* `SingletonTrait`: Implements the Singleton pattern safely for classes requiring exactly one instance during the WP lifecycle.
* `HookableTrait`: Uses PHP Reflection to parse method attributes or naming conventions (e.g., `hook_init_my_function()`) to automatically register `add_action` or `add_filter`.

---

## 4. Initialization Flow

1.  **WordPress loads `functions.php`.**
2.  **Autoloader Init:** `functions.php` requires `vendor/autoload.php`.
3.  **Kernel Boot:** `functions.php` invokes `MotoGear\Core\Theme::getInstance()->init()`.
4.  **Register Core:** The `Theme` kernel instantiates the core `Setup` and `Assets` classes.
5.  **Module Iteration:** The `Theme` kernel iterates through registered Modules.
    * Calls `register()` on all modules (binding early hooks, registering custom post types/options).
    * Calls `boot()` on all modules (executing active logic, finalizing integrations).
6.  **WP Lifecycle:** Standard WordPress hooks (`after_setup_theme`, `init`, `wp_enqueue_scripts`) take over, firing logic bound by the Bootstrapper.

---

## 5. Dependency Graph
* **Theme Kernel** depends on -> **Modules** (via `ModuleInterface`) and **Core Setup/Assets**.
* **WooCommerce Module** depends on -> Core WooCommerce plugin activation.
* **Elementor Module** depends on -> Core Elementor plugin activation.
* **Checkout/Payment Logic** depends on -> **Services** (via `SmsGatewayInterface`, `CourierInterface`) injecting concrete implementations (e.g., `SteadfastSms`, `SSLCommerzApi`).
* **All Views** depend on -> Abstracted Controller/Helper variables provided by WP hooks (Data injection via `apply_filters`).

---

## 6. Core Classes & Responsibilites

*   `MotoGear\Core\Theme`: Singleton kernel. Holds the module registry.
*   `MotoGear\Core\Setup`: Registers theme supports (`title-tag`, `post-thumbnails`, image sizes), navigation menus, and localizations.
*   `MotoGear\Core\Assets`: Registers and conditionally enqueues static assets based on the current template (`is_product()`, `is_checkout()`).
*   `MotoGear\Helpers\Formatting`: Handles BDT currency logic, Bengali number conversions.
*   `MotoGear\Helpers\Template`: Advanced `get_template_part()` wrapper strictly enforcing context variable injections.

---

## 7. Modules

### 7.1 WooCommerce Module (`MotoGear\Modules\WooCommerce`)
Extends and modifies WooCommerce behavior.
*   **Module Bootstrapper:** `WooCommerceModule.php`
*   **Product:** Image gallery overrides, quick view AJAX endpoints, variable swatch interactions, stock display formatting.
*   **Cart:** AJAX add-to-cart handlers, side-cart drawer logic, free delivery progress calculator.
*   **Checkout:** BD phone validation, custom fields (bKash/Nagad inputs), guest checkout modifications, OTP verification logic hooking into Services.
*   **Wishlist:** LocalStorage parsing, UserMeta syncing on login.
*   **FlashSale:** Validates scheduling, provides JSON-ready endpoints for the countdown JS.

### 7.2 Customizer Module (`MotoGear\Modules\Customizer`)
Manages Appearance -> Customize options.
*   **Module Bootstrapper:** `CustomizerModule.php`
*   **Panels:** Registration of distinct panels (e.g., Typography, Shop, Integrations).
*   **Sections:** Grouping of options within panels.
*   **Controls:** Specialized UI elements (Color Pickers, Toggles) output cleanly into WP Customizer. Hooks variables mapped directly to CSS custom properties in `</head>`.

### 7.3 Elementor Module (`MotoGear\Modules\Elementor`)
Isolates all Elementor compatibility logic.
*   **Module Bootstrapper:** `ElementorModule.php` (Only boots if Elementor is active).
*   **Widgets Registry:** Autoloads custom theme widgets.
*   **Widgets:** e.g., `ProductGridWidget`, `CategorySliderWidget`. Translates Elementor settings arrays into theme-native template component calls.

### 7.4 Performance Module (`MotoGear\Modules\Performance`)
Optimizes asset delivery and disables WP overhead.
*   **Module Bootstrapper:** `PerformanceModule.php`
*   **BloatRemover:** Unhooks WP Generator, RSD links, Emojis, and Block Library CSS (since we don't rely on Gutenberg blocks).
*   **AssetManager:** Defers/asyncs specific scripts. Applies selective loading logic (e.g. disabling WC fragments unless appropriate).

### 7.5 Security Module (`MotoGear\Modules\Security`)
Hardens the application and manages request validation.
*   **Module Bootstrapper:** `SecurityModule.php`
*   **AjaxSecurity:** Automatic nonce verification interceptor. Implements per-IP rate limiting on `wp_ajax_*` actions using transients.
*   **Hardening:** Disables XML-RPC, filters REST API access, mitigates author enumeration.

### 7.6 SEO Module (`MotoGear\Modules\SEO`)
Integrates deeply with Yoast/RankMath for dynamic schema.
*   **Module Bootstrapper:** `SeoModule.php`
*   **RichSnippets:** Dynamically builds JSON-LD for Products, Organization, and FAQs.
*   **OpenGraph:** Configures Facebook and WhatsApp rich metadata based on the current product or category context.

---

## 8. WordPress Hooks & Filters Architecture

### Event-Driven Principles
* Do not call module methods directly from templates.
* **Actions (`do_action`):** Used to print visual components.
    * Example: `do_action('motogear_before_main_content');`
    * Example: `do_action('motogear_product_card', $product_id);`
* **Filters (`apply_filters`):** Used to alter data or configurations.
    * Example: `apply_filters('motogear_currency_symbol', '৳');`
    * Example: `apply_filters('motogear_enable_preloader', true);`

### WooCommerce Hooks Isolation
All WooCommerce default hooks removed or altered are strictly sandboxed within the `WooCommerceModule`. The theme will:
* Remove standard wrappers and apply `motogear` specific wrapper actions.
* Modify product loop elements through WC standard hooks (`woocommerce_before_shop_loop_item_title`, etc).

---

## 9. Template Hierarchy

*   **Global Layout:**
    *   `index.php`, `header.php`, `footer.php`, `404.php`
*   **Template Parts (`/templates/`):**
    *   `/homepage/`
    *   `/components/` - highly reusable UI pieces (e.g. `product-card.php`, `trust-badges.php`)
    *   `/pages/` - Special page layouts.
*   **WooCommerce Overrides (`/woocommerce/`):**
    *   We override WooCommerce core templates ONLY when WordPress hooks are inadequate to achieve the desired HTML structure.
    *   Primary targets: `archive-product.php`, `single-product.php`, `checkout/form-checkout.php`, `cart/mini-cart.php`.
