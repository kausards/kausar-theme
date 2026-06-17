# Motorcycle Accessories Premium Theme — Development Roadmap

This document breaks down the entire project into granular, session-sized development milestones. You can treat each milestone as a single work session (approx. 2-4 hours). No code is included; this is strictly an execution plan based on the defined SRS and Architecture.

---

## Phase 1: Core Foundation & Tooling

### Milestone 1: Environment & Repository Initialization
*   **Description:** Set up the blank WordPress environment, initialize Git, configure `composer.json` for PSR-4 autoloading, and define the `package.json` for asset bundling (Vite). Set up `.eslintrc` and `phpcs.xml`.
*   **Complexity:** Low
*   **Dependencies:** None
*   **Testing Strategy:** Run `composer dump-autoload` and `npm run dev`. Verify no errors occur. Ensure WP loads the blank theme directory.

### Milestone 2: Kernel & Module Bootstrapper
*   **Description:** Implement `Theme.php`, `SingletonTrait`, and `ModuleInterface`. Create the skeleton directories for modules (WooCommerce, Security, Performance).
*   **Complexity:** Medium
*   **Dependencies:** M1
*   **Testing Strategy:** Instantiate the `Theme` class in `functions.php`. Register a dummy module and verify the `register()` and `boot()` methods run exactly once.

### Milestone 3: Native WP Setup & Assets Pipeline
*   **Description:** Build the `Setup.php` (theme supports, image sizes, nav menus) and `Assets.php` (enqueueing `main.css`, `main.js`, and localizing AJAX variables).
*   **Complexity:** Low
*   **Dependencies:** M2
*   **Testing Strategy:** Check WP Admin to ensure "Menus" and "Featured Image" options appear. Check page source to confirm `main.css` and `main.js` are enqueued with localized `themeVars.nonce`.

---

## Phase 2: Global UI/UX Framework

### Milestone 4: CSS Architecture & Theme Variables
*   **Description:** Implement `style.css` with all defined CSS Custom Properties (Colors, Typography, Spacing, Animation timings). Implement light/dark mode CSS structures and system preference detection.
*   **Complexity:** Low
*   **Dependencies:** M3
*   **Testing Strategy:** Create a static test page mapping out all typography scales and colored boxes. Toggle OS dark mode to verify CSS variable shifts.

### Milestone 5: Header & Responsive Navigation
*   **Description:** Build `header.php`. Implement the desktop 3-column layout, mega-menu skeletal structure, and mobile slide-in drawer. Implement dark mode toggle button.
*   **Complexity:** High
*   **Dependencies:** M4
*   **Testing Strategy:** Test on desktop (hover functionality), test on mobile width (hamburger click, slide-in animation, overlay dismissal).

### Milestone 6: Footer & Announcement Bar
*   **Description:** Build the `footer.php` 4-column layout, copyright bar, and payment icons. Build the top Announcement bar with dismissal logic saving to `localStorage`.
*   **Complexity:** Low
*   **Dependencies:** M4
*   **Testing Strategy:** Close the announcement bar, refresh the page, ensure it remains hidden. Verify flexbox wrapping for mobile footer.

---

## Phase 3: WooCommerce Catalog & Archives

### Milestone 7: WooCommerce Module Integration Setup
*   **Description:** Implement `WooCommerceModule.php`. Hook into `add_theme_support('woocommerce')`. Build the template override structure mapping to `woocommerce/` folder.
*   **Complexity:** Medium
*   **Dependencies:** M2, WooCommerce Plugin Active
*   **Testing Strategy:** Apply a dummy filter replacing the WooCommerce breadcrumb and verify the change displays on the frontend.

### Milestone 8: Product Card Component
*   **Description:** Build `templates/components/product-card.php`. Implement badge logic (Sale, New, OOS), HTML structures, hover Quick View button, hover Add-to-Cart trigger, and WebP lazy loading.
*   **Complexity:** High
*   **Dependencies:** M7
*   **Testing Strategy:** Create dummy products with varying states (Sale, Out of Stock, Best Seller). Render a grid of 4 and test hover animations and image zoom.

### Milestone 9: Shop Archive & AJAX Filtering
*   **Description:** Override `archive-product.php`. Build the two-column (sidebar + grid) layout. Implement active filter chips and the `Skeleton` loading component for grid updates during AJAX filtration.
*   **Complexity:** High
*   **Dependencies:** M8
*   **Testing Strategy:** Select filters in the sidebar. Verify the URL updates (History API), the grid shows skeletons, and products reload without page refresh.

### Milestone 10: Category Banners & Taxonomy Logic
*   **Description:** Implement category archive hero banners with fallback logic (ACF -> WC default -> Placeholder). Build sub-category chips filtering layout.
*   **Complexity:** Medium
*   **Dependencies:** M9
*   **Testing Strategy:** Navigate to the "Helmets" category. Verify sub-category chips (Full Face, Half Face) render and the correct hero image displays.

---

## Phase 4: Single Product Experience

### Milestone 11: Product Image & Video Gallery
*   **Description:** Override WC default gallery. Implement swipeable mobile view, desktop hover-zoom, and MP4/YouTube lightbox integration using Vanilla JS.
*   **Complexity:** High
*   **Dependencies:** M7
*   **Testing Strategy:** Test touch swipes on mobile dev tools. Test main image hover scale on desktop. Click a video thumbnail and ensure the lightbox opens.

### Milestone 12: Meta, Currency Formatting & Badges
*   **Description:** Hook into single product headers. Format BDT currency strictly without decimals. Render trust badges, low stock warnings, and backorder notifications.
*   **Complexity:** Medium
*   **Dependencies:** M7
*   **Testing Strategy:** Create a product with stock quantity `4`. Ensure "Only 4 left in stock" displays. Verify price shows as `৳2,500` instead of `2,500 ৳` or `৳2,500.00`.

### Milestone 13: Variable Products & Size Guide Modal
*   **Description:** Override `variable.php`. Implement custom pill swatches for colors and sizes. Grey out OOS items. Implement the "Size Guide" modal link and overlay.
*   **Complexity:** High
*   **Dependencies:** M12
*   **Testing Strategy:** Set up a variable product with "Size L" out of stock. Verify L is unclickable. Click "Add to Cart" without selection and verify the red border flash error.

### Milestone 14: Sticky ATC & Product Tabs
*   **Description:** Implement `woocommerce_after_single_product` hook for the sticky mobile ATC bar (IntersectionObserver). Redesign the default WC tabs (Description, Specifics, Reviews) to match UI tokens.
*   **Complexity:** Medium
*   **Dependencies:** M12
*   **Testing Strategy:** Scroll past the main ATC button on a mobile viewport and verify the sticky bar slides up from the bottom.

---

## Phase 5: Cart, Checkout & User Workflows

### Milestone 15: AJAX Side-Cart Drawer & Progress
*   **Description:** Build the slide-in cart drawer. Implement AJAX add-to-cart handlers, quantity update mechanisms, item removal, and the Free Delivery progress bar calculating remaining thresholds.
*   **Complexity:** High
*   **Dependencies:** M7
*   **Testing Strategy:** Click "Add to Cart" on a product. Verify button spinner, drawer slide-in, item count update, and correct calculation of the free delivery progress bar.

### Milestone 16: Custom Checkout Modifications (BD Flow)
*   **Description:** Override `form-checkout.php`. Enforce phone validation (`01XXXXXXXXX`), make email optional, default to Guest checkout. Arrange form into the clean 2-step SRS design.
*   **Complexity:** High
*   **Dependencies:** M7
*   **Testing Strategy:** Attempt to submit order with an invalid phone length. Verify WC error notices trigger. Verify email is not demanded.

### Milestone 17: Local Gateways Custom Fields
*   **Description:** Inject the "Transaction ID" field dynamically when bKash or Nagad is selected. Hook it to save to WC order meta upon checkout processing.
*   **Complexity:** Medium
*   **Dependencies:** M16
*   **Testing Strategy:** Toggle payment options. Ensure the input field conditionally reveals. Place a dummy order and verify Transaction ID is stored in wp-admin order screen.

### Milestone 18: Order Tracking & Print Invoice
*   **Description:** Build the custom page template `/track-order/` requiring only Order ID + Phone. Implement the `print-invoice.php` template with `@media print` CSS overrides.
*   **Complexity:** Medium
*   **Dependencies:** None
*   **Testing Strategy:** Lookup a valid test order using Guest Phone. Ensure visual status step updates. Click print and verify sidebars/menus hide on the print preview window.

### Milestone 19: LocalStorage + UserMeta Wishlist
*   **Description:** Implement wishlist JS logic (saving array to `localStorage`). Implement the WP AJAX endpoint to merge `localStorage` contents into UserMeta directly upon user login.
*   **Complexity:** High
*   **Dependencies:** M8
*   **Testing Strategy:** Add 3 items while logged out. Log in. Check database `wp_usermeta` to ensure the IDs saved properly. Log out, `localStorage` should be clear.

---

## Phase 6: Features, Integrations & Customizer

### Milestone 20: Homepage Layout Components
*   **Description:** Develop custom static blocks for the homepage: Split Hero, 4-col Trust Bar, Category Grids, Best Sellers, and Editorial Banner. Connect them via custom WP page templates.
*   **Complexity:** High
*   **Dependencies:** M8
*   **Testing Strategy:** Set page to "Homepage Template". Render all components. Cross-reference spacing and alignments with SRS design tokens.

### Milestone 21: Flash Sale Module
*   **Description:** Implement `FlashSale.php`. Read WC scheduled sale data, inject timestamps into the DOM, and write `countdown.js` (`requestAnimationFrame` logic) to tick the digits.
*   **Complexity:** Medium
*   **Dependencies:** M20
*   **Testing Strategy:** Schedule a product sale expiring in 10 minutes. Watch timer drop down. Wait for expiration and verify price display reverts automatically without reload.

### Milestone 22: WhatsApp Button Integration
*   **Description:** Build the `buildWhatsAppMessage()` JS logic. Attach dynamic product parameters or cart array parameters to format a rich URL-encoded string for the `wa.me` links.
*   **Complexity:** Low
*   **Dependencies:** M12, M15
*   **Testing Strategy:** Click "Order on WhatsApp". Verify the opened URL contains correct product name, selected variant, price, and URL template.

### Milestone 23: Customizer Options Mapping
*   **Description:** Build the Customizer Module. Map logo upload, primary color pickers, typography toggles, and WhatsApp/Phone number inputs to `theme_mods`. Include `wp_head` CSS custom property overrides.
*   **Complexity:** Medium
*   **Dependencies:** M2, M4
*   **Testing Strategy:** Open WP Customizer. Change primary color from orange to red. Verify live preview updates instantly.

### Milestone 24: (Optional/API) SMS & Steadfast Courier Prep
*   **Description:** Scaffold `SteadfastCourier.php` Service. Hook into `woocommerce_order_status_processing`. (Implementation uses mock wrappers until real API keys are given by client).
*   **Complexity:** Medium
*   **Dependencies:** M2
*   **Testing Strategy:** Change an order status to "Processing". Verify logs show a mock JSON payload successfully created for Steadfast package push.

---

## Phase 7: Optimization, Security & Polish

### Milestone 25: Performance Module (Bloat Removal)
*   **Description:** Implement `BloatRemover.php` to dequeue `wp-emoji`, `wp-embed`, and block library CSS. Implement conditional loading for WC scripts (unload cart scripts on contact page).
*   **Complexity:** Low
*   **Dependencies:** M2
*   **Testing Strategy:** Check DOM `<head>` on homepage. Ensure Gutenberg CSS and Emojis inline JS are gone. Check PageSpeed Insights for reduced payload.

### Milestone 26: Security Module Setup
*   **Description:** Implement `AjaxSecurity.php`. Add nonce validation to *all* custom AJAX endpoints. Prevent author enumeration requests. Add security HTTP headers to response config.
*   **Complexity:** High
*   **Dependencies:** All AJAX tasks (M9, M15, M19)
*   **Testing Strategy:** Post to `admin-ajax.php` manually via Postman without a nonce. Ensure server returns `403 Forbidden`. Test author pagination redirect.

### Milestone 27: SEO, Schema & OpenGraph
*   **Description:** Hook into Yoast filters. Output custom title tags and meta descriptions for Products and Categories. Output Product `JSON-LD` array into `wp_head`. Write `og:tags` for social sharing.
*   **Complexity:** Medium
*   **Dependencies:** M2
*   **Testing Strategy:** View product page source. Copy `ld+json` script and paste into Google Rich Results Test tool. Verify 0 errors, 0 warnings. Share URL in WhatsApp to test preview.

### Milestone 28: Global Animation Intersections
*   **Description:** Implement global `IntersectionObserver` in JS to fade-in and stagger cards, headers, and UI elements. Ensure `prefers-reduced-motion` is strictly respected in CSS.
*   **Complexity:** Medium
*   **Dependencies:** M20, M8
*   **Testing Strategy:** Scroll rapidly down the homepage. Verify cards fan in staggered left to right. Set OS to "Reduced Motion", repeat scroll, verify immediate rendering with zero animation.

---

## Phase 8: Final Review & Delivery

### Milestone 29: Theme i18n (.pot file)
*   **Description:** Run `wp i18n make-pot` to scan the whole theme directory. Confirm all user-facing strings are wrapped in `__()` or `esc_html__()`.
*   **Complexity:** Low
*   **Dependencies:** All template files.
*   **Testing Strategy:** Create a `bn_BD.po` file temporarily. Translate "Add to Cart" to "কার্টে যোগ করুন". Switch WP language to Bengali, verify translation appears.

### Milestone 30: End-to-End Build & QA Test
*   **Description:** Compile final minified CSS and JS using build tools. Perform a cross-browser checkout flow test mimicking a guest user purchasing a variable helmet on mobile.
*   **Complexity:** High
*   **Dependencies:** All Milestones completed.
*   **Testing Strategy:** Complete an order. Ensure no console errors exist, performance budget is met (<300kb initial payload), and UI is pixel-perfect to SRS. Create final `.zip` file.
