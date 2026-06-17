# Project Rules & Guidelines

1. **No Hardcoded HTML/CSS**: Any feature requiring dynamic option control must never have hardcoded values. Everything should be dynamic and translation-ready.
2. **Hook/Filter Extendibility**: All features, template parts, and core logic must be extensible via WordPress actions and filters (`do_action` and `apply_filters`).
3. **Customizer/Theme Options**: All configurable options must be controlled via the WordPress Customizer or a dedicated Theme Options Panel.
4. **Compatibility**: The theme must strictly be compatible with WooCommerce, Elementor, and Gutenberg without causing conflicts.
5. **Asset Optimization**: Absolutely no unnecessary CSS/JS loading. Strictly use conditional asset loading (e.g., loading product gallery scripts only on `is_product()`).
6. **Coding Standards**: Strict adherence to WordPress Coding Standards (WPCS) and PHP PSR-12 for class and file structures. PSR-4 must be used for autoloading.
7. **Modularity & Reusability**: Every module must be strictly separated, highly reusable, and testable. No spaghetti code; strictly adhere to the Single Responsibility Principle (SRP).
