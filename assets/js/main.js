/**
 * AURA & CUIR - Interactive JavaScript Engine (With Light/Dark Theme Switcher)
 */

document.addEventListener('DOMContentLoaded', function () {
    initThemeToggle();
    initMobileNav();
    initMiniCart();
    initAJAXCart();
    initAJAXWishlist();
    initGallery();
    initTabs();
    initCountdown();
    initStarRating();
});

// Theme Switcher (Light / Dark)
function initThemeToggle() {
    const themeBtn = document.querySelector('.js-theme-toggle');
    const savedTheme = localStorage.getItem('aura_theme') || 'light';

    if (savedTheme === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
        updateThemeIcon(true);
    } else {
        document.documentElement.removeAttribute('data-theme');
        updateThemeIcon(false);
    }

    if (themeBtn) {
        themeBtn.addEventListener('click', function () {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            if (currentTheme === 'dark') {
                document.documentElement.removeAttribute('data-theme');
                localStorage.setItem('aura_theme', 'light');
                updateThemeIcon(false);
                showToast('Switched to Light Porcelain Theme');
            } else {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('aura_theme', 'dark');
                updateThemeIcon(true);
                showToast('Switched to Dark Espresso Theme');
            }
        });
    }
}

function updateThemeIcon(isDark) {
    const themeBtn = document.querySelector('.js-theme-toggle');
    if (!themeBtn) return;
    if (isDark) {
        themeBtn.innerHTML = `
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="5"></circle>
                <line x1="12" y1="1" x2="12" y2="3"></line>
                <line x1="12" y1="21" x2="12" y2="23"></line>
                <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                <line x1="1" y1="12" x2="3" y2="12"></line>
                <line x1="21" y1="12" x2="23" y2="12"></line>
                <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
            </svg>
        `;
        themeBtn.title = "Switch to Light Mode";
    } else {
        themeBtn.innerHTML = `
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
            </svg>
        `;
        themeBtn.title = "Switch to Dark Mode";
    }
}

// Mobile Navigation
function initMobileNav() {
    const toggleBtn = document.querySelector('.mobile-toggle');
    const navMenu = document.querySelector('.nav-menu');
    if (toggleBtn && navMenu) {
        toggleBtn.addEventListener('click', function () {
            navMenu.classList.toggle('open');
        });
    }
}

// Mini Cart Drawer
function initMiniCart() {
    const cartToggleBtns = document.querySelectorAll('.cart-toggle');
    const overlay = document.querySelector('.mini-cart-overlay');
    const closeBtn = document.querySelector('.mini-cart-close');

    cartToggleBtns.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            if (overlay) overlay.classList.add('open');
        });
    });

    if (closeBtn && overlay) {
        closeBtn.addEventListener('click', function () {
            overlay.classList.remove('open');
        });

        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) {
                overlay.classList.remove('open');
            }
        });
    }
}

// Toast Notifications
function showToast(message) {
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = 'toast-msg';
    toast.innerHTML = `
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="20 6 9 17 4 12"></polyline>
        </svg>
        <span>${message}</span>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100%)';
        toast.style.transition = 'all 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3200);
}

// AJAX Add to Cart
function initAJAXCart() {
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.js-add-to-cart');
        if (!btn) return;

        e.preventDefault();
        const productId = btn.getAttribute('data-product-id');
        const color = btn.getAttribute('data-color') || '';
        const qtyInput = document.querySelector('.qty-input');
        const qty = qtyInput ? qtyInput.value : 1;

        const formData = new FormData();
        formData.append('action', 'add_to_cart');
        formData.append('product_id', productId);
        formData.append('color', color);
        formData.append('qty', qty);

        fetch('includes/functions.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message);
                updateBadgeCounters(data.cart_count);
            }
        })
        .catch(err => console.error('Cart error:', err));
    });
}

function updateBadgeCounters(count) {
    const badges = document.querySelectorAll('.cart-badge-count');
    badges.forEach(b => b.textContent = count);
}

// Wishlist Toggle
function initAJAXWishlist() {
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.js-wishlist-toggle');
        if (!btn) return;

        e.preventDefault();
        const productId = btn.getAttribute('data-product-id');

        const formData = new FormData();
        formData.append('action', 'toggle_wishlist');
        formData.append('product_id', productId);

        fetch('includes/functions.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showToast(data.message);
                if (data.added) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
                const wishlistBadges = document.querySelectorAll('.wishlist-badge-count');
                wishlistBadges.forEach(b => b.textContent = data.wishlist_count);
            }
        });
    });
}

// Gallery Thumbnails Swapper
function initGallery() {
    const thumbs = document.querySelectorAll('.thumb-item');
    const mainImg = document.querySelector('#main-gallery-img');

    if (thumbs.length > 0 && mainImg) {
        thumbs.forEach(thumb => {
            thumb.addEventListener('click', function () {
                thumbs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                const newSrc = this.getAttribute('data-img-src');
                mainImg.src = newSrc;
            });
        });
    }
}

// Tab Switcher
function initTabs() {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    if (tabBtns.length > 0) {
        tabBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const targetTab = this.getAttribute('data-tab');

                tabBtns.forEach(b => b.classList.remove('active'));
                tabContents.forEach(c => c.classList.remove('active'));

                this.classList.add('active');
                const activeContent = document.getElementById(targetTab);
                if (activeContent) activeContent.classList.add('active');
            });
        });
    }
}

// Flash Sale Countdown
function initCountdown() {
    const timerElements = document.querySelectorAll('.js-countdown');
    if (timerElements.length === 0) return;

    function updateTimers() {
        timerElements.forEach(elem => {
            const endTs = parseInt(elem.getAttribute('data-endtime')) * 1000;
            const now = new Date().getTime();
            const distance = endTs - now;

            if (distance < 0) {
                elem.innerHTML = "<span>DEAL EXPIRED</span>";
                return;
            }

            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            const hElem = elem.querySelector('.hours');
            const mElem = elem.querySelector('.minutes');
            const sElem = elem.querySelector('.seconds');

            if (hElem) hElem.textContent = String(hours).padStart(2, '0');
            if (mElem) mElem.textContent = String(minutes).padStart(2, '0');
            if (sElem) sElem.textContent = String(seconds).padStart(2, '0');
        });
    }

    updateTimers();
    setInterval(updateTimers, 1000);
}

// Star Rating Picker
function initStarRating() {
    const starPicker = document.querySelectorAll('.star-picker svg');
    const ratingInput = document.querySelector('#review-rating-input');

    if (starPicker.length > 0 && ratingInput) {
        starPicker.forEach((star, idx) => {
            star.addEventListener('click', function () {
                const val = idx + 1;
                ratingInput.value = val;

                starPicker.forEach((s, i) => {
                    if (i < val) {
                        s.setAttribute('fill', 'currentColor');
                    } else {
                        s.setAttribute('fill', 'none');
                    }
                });
            });
        });
    }
}
