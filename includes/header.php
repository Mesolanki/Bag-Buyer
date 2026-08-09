<?php
require_once __DIR__ . '/functions.php';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURA & CUIR | Luxury Leather Women's Bags</title>
    <meta name="description" content="Discover handcrafted luxury women's leather handbags, totes, clutches, and crossbody bags. Italian full-grain leather elegance.">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Top Announcement Ribbon -->
    <div class="top-bar">
        <div class="container">
            Complimentary Worldwide Shipping on Orders Over $200 &nbsp;•&nbsp; Use Code <span class="text-pink font-semibold">AURA10</span> for 10% OFF
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="header-main">
        <div class="container">
            <div class="header-inner">
                <!-- Brand Logo -->
                <a href="index.php" class="brand-logo">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="text-pink">
                        <path d="M6 20h12a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2z"></path>
                        <path d="M16 6V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path>
                    </svg>
                    <span class="logo-text">Aura <span>&amp; Cuir</span></span>
                </a>

                <!-- Navigation Links -->
                <nav class="nav-menu">
                    <a href="index.php" class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>">Home</a>
                    <a href="shop.php" class="nav-link <?= ($current_page == 'shop.php') ? 'active' : '' ?>">Collection</a>
                    <a href="offers.php" class="nav-link <?= ($current_page == 'offers.php') ? 'active' : '' ?>">Flash Sales</a>
                    <a href="about.php" class="nav-link <?= ($current_page == 'about.php') ? 'active' : '' ?>">Our Story</a>
                    <a href="contact.php" class="nav-link <?= ($current_page == 'contact.php') ? 'active' : '' ?>">Contact</a>
                </nav>

                <!-- Actions (Theme Toggle & Search & Wishlist & Cart & Mobile Toggle) -->
                <div class="header-actions">
                    <button class="action-btn js-theme-toggle" title="Switch Light/Dark Theme">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                        </svg>
                    </button>

                    <a href="shop.php" class="action-btn" title="Search Collection">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </a>

                    <a href="shop.php?wishlist=1" class="action-btn" title="Wishlist">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                        <span class="badge-count wishlist-badge-count"><?= count($_SESSION['wishlist']) ?></span>
                    </a>

                    <button class="action-btn cart-toggle" title="Shopping Cart">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                        <span class="badge-count cart-badge-count"><?= getCartCount() ?></span>
                    </button>

                    <button class="mobile-toggle" aria-label="Toggle Menu">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Mini Cart Slide-Over Drawer -->
    <div class="mini-cart-overlay">
        <div class="mini-cart-drawer">
            <div class="mini-cart-header">
                <h3 class="font-serif" style="font-size: 1.25rem;">Your Luxury Cart</h3>
                <button class="mini-cart-close" style="color: var(--text-muted);">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div class="mini-cart-body">
                <?php if (empty($_SESSION['cart'])): ?>
                    <div style="text-align: center; padding: 3rem 1rem; color: var(--text-muted);">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--pink-primary)" stroke-width="1.5" style="margin-bottom: 1rem; opacity: 0.7;">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                        <p>Your bag is currently empty.</p>
                        <a href="shop.php" class="btn btn-outline" style="margin-top: 1.5rem; font-size: 0.85rem;">Explore Collection</a>
                    </div>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                        <?php foreach ($_SESSION['cart'] as $k => $item): ?>
                            <div style="display: flex; gap: 1rem; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                                <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" style="width: 65px; height: 65px; object-fit: cover; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                                <div style="flex-grow: 1;">
                                    <h4 style="font-size: 0.95rem; font-weight: 600;"><?= htmlspecialchars($item['name']) ?></h4>
                                    <div style="font-size: 0.8rem; color: var(--pink-primary); margin-top: 0.2rem;">
                                        Color: <?= htmlspecialchars($item['color']) ?>
                                    </div>
                                    <div style="font-size: 0.85rem; font-weight: 700; color: var(--text-main); margin-top: 0.2rem;">
                                        <?= $item['qty'] ?> × <?= formatPrice($item['price']) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php if (!empty($_SESSION['cart'])): ?>
                <div class="mini-cart-footer">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; font-weight: 700;">
                        <span>Subtotal:</span>
                        <span class="text-pink"><?= formatPrice(getCartSubtotal()) ?></span>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        <a href="cart.php" class="btn btn-primary" style="width: 100%;">View Shopping Bag</a>
                        <a href="checkout.php" class="btn btn-outline" style="width: 100%;">Proceed to Checkout</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
