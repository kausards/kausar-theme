/**
 * Main Theme JavaScript
 * Vanilla JS logic for Theme toggles, mobile menu, and cart triggers 
 */

document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initMobileMenu();
    initCartDrawer();
});

/**
 * Handle Light/Dark Mode
 */
function initThemeToggle() {
    const toggleBtn = document.getElementById('theme-toggle');
    if (!toggleBtn) return;

    // Check saved preference
    const savedTheme = localStorage.getItem('motogear_theme');
    if (savedTheme) {
        document.documentElement.setAttribute('data-theme', savedTheme);
        updateToggleIcon(toggleBtn, savedTheme);
    } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        document.documentElement.setAttribute('data-theme', 'dark');
        updateToggleIcon(toggleBtn, 'dark');
    }

    toggleBtn.addEventListener('click', () => {
        let currentTheme = document.documentElement.getAttribute('data-theme');
        let targetTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        document.documentElement.setAttribute('data-theme', targetTheme);
        localStorage.setItem('motogear_theme', targetTheme);
        updateToggleIcon(toggleBtn, targetTheme);
    });
}

function updateToggleIcon(btn, theme) {
    btn.innerHTML = theme === 'dark' ? '☀️' : '🌙';
}

/**
 * Handle Mobile Drawer Menu
 */
function initMobileMenu() {
    const trigger = document.getElementById('mobile-menu-trigger'); // Ensure this ID exists in header
    const drawer = document.getElementById('mobile-drawer');
    const overlay = document.getElementById('mobile-overlay');
    
    if (!drawer || !overlay) return;

    const closeBtn = drawer.querySelector('.close-drawer');

    const openMenu = () => {
        drawer.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden', 'opacity-0');
        document.body.style.overflow = 'hidden';
    };

    const closeMenu = () => {
        drawer.classList.add('-translate-x-full');
        overlay.classList.add('opacity-0');
        setTimeout(() => overlay.classList.add('hidden'), 300);
        document.body.style.overflow = '';
    };

    if (trigger) trigger.addEventListener('click', openMenu);
    if (closeBtn) closeBtn.addEventListener('click', closeMenu);
    overlay.addEventListener('click', closeMenu);
}

/**
 * Handle AJAX Cart Drawer
 */
function initCartDrawer() {
    const triggers = document.querySelectorAll('.cart-trigger');
    const drawer = document.getElementById('cart-drawer');
    const overlay = document.getElementById('cart-overlay');
    
    if (!drawer || !overlay) return;

    const closeBtn = drawer.querySelector('.close-cart');

    const openCart = () => {
        drawer.classList.remove('translate-x-full');
        overlay.classList.remove('hidden', 'opacity-0');
        document.body.style.overflow = 'hidden';
    };

    const closeCart = () => {
        drawer.classList.add('translate-x-full');
        overlay.classList.add('opacity-0');
        setTimeout(() => overlay.classList.add('hidden'), 300);
        document.body.style.overflow = '';
    };

    triggers.forEach(t => t.addEventListener('click', (e) => {
        e.preventDefault();
        openCart();
    }));
    if (closeBtn) closeBtn.addEventListener('click', closeCart);
    overlay.addEventListener('click', closeCart);

    // Listen to custom event when item added via AJAX
    document.body.addEventListener('added_to_cart', () => {
        openCart();
    });
}
