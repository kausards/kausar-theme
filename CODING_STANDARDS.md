# Coding Standards & Best Practices

This document outlines the strict coding standards and architectural principles to be followed throughout the development of the Motorcycle Accessories Shop Premium Theme. Every line of code must adhere to these guidelines to ensure world-class performance, readability, and scalability.

---

## 1. Core Architectural Principles

### SOLID Principles
Every class and module must adhere strictly to SOLID principles:
*   **Single Responsibility Principle (SRP):** A class should have one, and only one, reason to change. Example: The `Cart` class manages cart state; it does *not* handle shipping calculations or OTP validation.
*   **Open/Closed Principle (OCP):** Software entities should be open for extension, but closed for modification. Extend features via WordPress hooks (`apply_filters`, `do_action`) rather than editing core module files.
*   **Liskov Substitution Principle (LSP):** Subtypes must be substitutable for their base types. If an interface expects a specific return type, the implementing class must guarantee it without breaking functionality.
*   **Interface Segregation Principle (ISP):** No client should be forced to depend on methods it does not use. Keep interfaces targeted and small (e.g., `SmsServiceInterface` vs a generic `ThirdPartyApiInterface`).
*   **Dependency Inversion Principle (DIP):** High-level modules should not depend on low-level modules. Both should depend on abstractions (interfaces).

### DRY (Don't Repeat Yourself)
Abstract recurring logic into reusable methods, Traits, or Helper classes. If you write the same configuration or DOM manipulation more than twice, extract it.

### KISS (Keep It Simple, Stupid)
Avoid over-engineering. Write code that is easy to read and understand. Prefer simple, readable logic over clever, complex one-liners.

### YAGNI (You Aren't Gonna Need It)
Do not add functionality, methods, or abstractions until they are actually required. Build for the current requirement specified in the SRS, not for hypothetical future use cases.

---

## 2. Syntax & Formatting

### PSR-12 & WordPress Coding Standards (WPCS)
We use a hybrid approach tailored for modern WordPress theme development:
*   **PSR-12:** Follow PSR-12 for class structures, braces, visibility declarations, and file organization. Classes, properties, and methods must use CamelCase or lowerCamelCase as standard in modern PHP.
*   **WPCS:** Follow WPCS for WordPress-specific functions, hook names, and variable naming outside of classes (e.g., template variables should be `snake_case`).

### Namespaces
*   All classes must be namespaced under `MotoGear\`.
*   Directory structures dictate the namespace (PSR-4). For example, `src/Modules/WooCommerce/Cart.php` must declare `namespace MotoGear\Modules\WooCommerce;`.

### Strict Typing
*   Every PHP file must declare strict types at the very top: `declare(strict_types=1);`.
*   All class properties, method arguments, and return types must have explicit type declarations.
*   Use nullable types (`?string`) when a value can explicitly be `null`.

---

## 3. Object-Oriented Design

### Interfaces
*   Use Interfaces to define contracts for modules and external services.
*   Any class interacting with an external API (like Steadfast Courier or an SMS gateway) must implement an interface so that the service can be easily mocked or swapped.

### Traits
*   Use Traits for horizontal code reuse only when it makes semantic sense (e.g., `SingletonTrait` for managing single instances, `HookableTrait` for automatically registering WordPress hooks based on method attributes or naming conventions).
*   Do not use Traits to hide spaghetti code.

### Dependency Injection (DI)
*   Where appropriate, pass dependencies into a class constructor rather than instantiating them inside the class.
*   This makes classes easier to test in isolation and reduces tight coupling between modules.

---

## 4. Stability & Reliability

### Error Handling
*   Avoid suppressing warnings with `@`.
*   Use `try...catch` blocks around high-risk operations (e.g., interacting with WooCommerce REST API, parsing external JSON, handling file uploads).
*   Provide graceful fallbacks. If an SMS gateway fails, the checkout process should log the error but not crash the page.

### Logging
*   All exceptions, API failures, and critical security events must be logged using the standard WordPress `error_log()`, or a custom logger if required by the client.
*   Never output raw PHP errors to the frontend. Ensure `WP_DEBUG_DISPLAY` is strictly controlled per environment.

---

## 5. Documentation & Comments

### Inline Syntax & PHPDoc
*   All classes, interfaces, traits, methods, and complex functions must have PHPDoc blocks (`/** ... */`).
*   Include `@param`, `@return`, and `@throws` tags on methods to provide IDE autocomplete support and developer clarity.
*   Use inline comments `//` to explain *why* a particular piece of logic exists, not *what* it is doing (the code should explain what it does).

### Code Intent
*   If you implement a localized fix for a WooCommerce bug or a specific BD market requirement (like phone validation), document the exact business rule driving the logic.
