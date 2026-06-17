# Premium Theme PSR-4 Folder Structure & Architecture

## Root Directory
* **Purpose:** Entry points, configuration, and environment setup.
* **Files:**
  * `style.css` - Theme header definition and vital CSS properties.
  * `functions.php` - Bootstrapper. Requires the Composer autoloader and initializes the main theme class.
  * `composer.json` - Defines PSR-4 namespace mapping (`"MotoGear\\" : "src/"`) and dependencies.
  * `package.json` - Build tools, Vite configuration, frontend dependencies.

## `/src/` (Namespace: `MotoGear\`)
* **Purpose:** The core PSR-4 autoloaded directory containing all OOP classes layout. No procedural code allowed here.

### `/src/Interfaces/`
* **Purpose:** Contracts ensuring consistency across modules and services.
* **Classes:**
  * `ModuleInterface.php` - Contract requiring `register()` and `boot()` methods.
  * `ServiceInterface.php` - Contract for third-party integrations (e.g., SMS Gateways).
  * `IntegrationInterface.php` - Contract for plugin compatibilities.

### `/src/Traits/`
* **Purpose:** Horizontal code reuse for common patterns.
* **Classes:**
  * `SingletonTrait.php` - Thread-safe instance management.
  * `HookableTrait.php` - Helper to automatically bind methods to WP actions/filters using Reflection.

### `/src/Core/`
* **Purpose:** Core engine bootstrapping and fundamental theme setup.
* **Classes:**
  * `Theme.php` - The central kernel. Iterates over modules and boots them.
  * `Setup.php` - Handles `add_theme_support`, image sizes, and nav menu registration.
  * `Assets.php` - Core hook bindings for localized variables and global CSS/JS enqueueing.

### `/src/Helpers/`
* **Purpose:** Static utility classes that do not require state.
* **Classes:**
  * `Formatting.php` - BDT currency formatting, Bangla number conversions.
  * `Template.php` - Custom `get_template_part` wrapper supporting data extraction.

### `/src/Modules/`
* **Purpose:** Completely isolated domains of functionality.

#### `/src/Modules/WooCommerce/`
* **Purpose:** E-commerce specific functionality overrides and enhancements.
* **Classes:**
  * `WooCommerceModule.php` - Bootstrapper for WooCommerce enhancements.
  * `Checkout.php` - BD phone validation, custom fields, guest checkout logic.
  * `Cart.php` - AJAX cart fragments, side-drawer state management.
  * `Product.php` - Image gallery overrides, variant behavior, quick view hooks.
  * `Wishlist.php` - LocalStorage to UserMeta merge mechanisms.
  * `FlashSale.php` - Price reversion logic and countdown metadata injection.

#### `/src/Modules/Customizer/`
* **Purpose:** UI controls for the WordPress Customizer.
* **Classes:**
  * `CustomizerModule.php` - Bootstrapper.
  * `Panels.php` - Registers high-level panels (e.g., "Shop Settings").
  * `Sections.php` - Registers sections within panels.
  * `Controls.php` - Custom UI controls (e.g., color pickers, sortable lists).

#### `/src/Modules/Elementor/`
* **Purpose:** Compatibility and custom widgets for Elementor.
* **Classes:**
  * `ElementorModule.php` - Ensures safe booting only if Elementor is active.
  * `Widgets\ProductGridWidget.php` - Elementor implementation for the theme's product grids.
  * `Widgets\CategorySliderWidget.php` - Elementor implementation for category showcases.

#### `/src/Modules/Performance/`
* **Purpose:** Optimization, caching, and conditional loading.
* **Classes:**
  * `PerformanceModule.php` - Bootstrapper.
  * `BloatRemover.php` - Dequeues emojis, WP embeds, block library CSS (when unused).
  * `AssetManager.php` - Applies `defer`/`async` to tags, conditionally loads WooCommerce scripts.

#### `/src/Modules/Security/`
* **Purpose:** Request validation and rate-limiting.
* **Classes:**
  * `SecurityModule.php` - Bootstrapper.
  * `AjaxSecurity.php` - Nonce validation and rate-limiting logic per IP.
  * `Hardening.php` - Disables XML-RPC, sets secure HTTP headers.

#### `/src/Modules/SEO/`
* **Purpose:** Dynamic metadata and Schema.org injection.
* **Classes:**
  * `SeoModule.php` - Hooks into Yoast filters.
  * `RichSnippets.php` - Outputs JSON-LD for Products, Breadcrumbs, Organization.
  * `OpenGraph.php` - Formats tags for WhatsApp/Facebook sharing.

### `/src/Services/`
* **Purpose:** Interfaces and implementations for external APIs.
* **Classes:**
  * `Sms\SteadfastSms.php` - OTP delivery via Steadfast API.
  * `Courier\SteadfastCourier.php` - Auto-creates consignments on order "Processing".

## `/templates/`
* **Purpose:** Clean, logic-less PHP view files. Decoupled from `src/` business logic.
* **Folders:**
  * `/homepage/` - `hero.php`, `trust-bar.php`, `flash-sale.php`
  * `/components/` - `product-card.php`, `cart-drawer.php`, `quick-view-modal.php`
  * `/pages/` - `track-order.php`, `print-invoice.php`
  * `/partials/` - `header.php`, `footer.php`

## `/woocommerce/`
* **Purpose:** Strictly overrides WooCommerce core templates.
* **Files:** E.g., `checkout/form-checkout.php`, `single-product/add-to-cart/variable.php`.

## `/assets/`
* **Purpose:** Compiled, production-ready static assets.
* **Folders:**
  * `/css/` - `critical.css`, `main.css`, `woocommerce.css`
  * `/js/` - `main.js`, `cart.js`, `checkout.js`
  * `/fonts/`, `/images/`

## `/languages/`
* **Purpose:** Internationalization (i18n).
* **Files:** `moto-gear.pot`, `moto-gear-bn_BD.po`, `moto-gear-bn_BD.mo`
