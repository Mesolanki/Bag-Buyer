<?php
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-grid">
            <div class="hero-content">
                <span class="hero-tag">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                    </svg>
                    Autumn / Winter '26 Couture
                </span>
                <h1 class="hero-title">
                    Curated <span>Leather</span> Elegance.
                </h1>
                <p class="hero-desc">
                    Immerse yourself in artisanal perfection. Hand-stitched from full-grain Italian leather, crafted for women who define their own timeless legacy.
                </p>
                <div class="hero-buttons">
                    <a href="shop.php" class="btn btn-primary">
                        Explore Collection
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                    <a href="about.php" class="btn btn-outline">Our Atelier Story</a>
                </div>
            </div>

            <div class="hero-image-wrapper">
                <div class="img-container img-mask-arch aspect-4-5">
                    <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=1000&q=80" alt="Luxury Marquise Leather Tote">
                    <div class="img-overlay-vignette"></div>
                </div>
                <div class="hero-floating-badge">
                    <div class="badge-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size: 0.95rem; font-weight: 700; color: var(--text-main);">100% Italian Full-Grain</div>
                        <div style="font-size: 0.78rem; color: var(--pink-primary);">Certified Authentic Artisan Leather</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Category Highlights -->
<section class="categories-section">
    <div class="container">
        <div style="text-align: center; margin-bottom: 3.5rem;">
            <span class="section-subtitle">Exquisite Silhouettes</span>
            <h2 class="section-title">Explore By Category</h2>
        </div>

        <div class="grid grid-4">
            <a href="shop.php?category=Totes" class="category-card">
                <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=800&q=80" alt="Leather Totes">
                <div class="category-overlay">
                    <h3 class="category-name">Leather Totes</h3>
                    <span class="category-count">12 Items • Spacious Luxury</span>
                </div>
            </a>

            <a href="shop.php?category=Crossbody" class="category-card">
                <img src="https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=800&q=80" alt="Crossbody Bags">
                <div class="category-overlay">
                    <h3 class="category-name">Crossbody Bags</h3>
                    <span class="category-count">8 Items • Hands-Free Chic</span>
                </div>
            </a>

            <a href="shop.php?category=Clutches" class="category-card">
                <img src="https://images.unsplash.com/photo-1566150905458-1bf1fc113f0d?auto=format&fit=crop&w=800&q=80" alt="Evening Clutches">
                <div class="category-overlay">
                    <h3 class="category-name">Evening Clutches</h3>
                    <span class="category-count">6 Items • Gala Couture</span>
                </div>
            </a>

            <a href="shop.php?category=Satchels" class="category-card">
                <img src="https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=800&q=80" alt="Structured Satchels">
                <div class="category-overlay">
                    <h3 class="category-name">Structured Satchels</h3>
                    <span class="category-count">9 Items • Architectural Style</span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Featured Collection -->
<section class="products-section">
    <div class="container">
        <div style="display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 3rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span class="section-subtitle">Curated Flagships</span>
                <h2 class="section-title">Trending Masterpieces</h2>
            </div>
            <a href="shop.php" class="btn btn-outline">View All Pieces</a>
        </div>

        <div class="grid grid-4">
            <?php 
            $featured_ids = [1, 2, 3, 4];
            foreach ($featured_ids as $fid):
                $item = getProductById($fid);
                if (!$item) continue;
                $in_wish = isInWishlist($item['id']);
            ?>
                <div class="product-card">
                    <div class="product-thumb img-container aspect-1-1">
                        <?php if (!empty($item['badge'])): ?>
                            <span class="product-badge"><?= htmlspecialchars($item['badge']) ?></span>
                        <?php endif; ?>
                        
                        <button class="wishlist-btn js-wishlist-toggle <?= $in_wish ? 'active' : '' ?>" data-product-id="<?= $item['id'] ?>" title="Add to Wishlist">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="<?= $in_wish ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                        </button>

                        <a href="product.php?id=<?= $item['id'] ?>">
                            <img src="<?= htmlspecialchars($item['images'][0]) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                        </a>
                    </div>

                    <div class="product-details">
                        <span class="product-category"><?= htmlspecialchars($item['category']) ?></span>
                        <h3 class="product-title">
                            <a href="product.php?id=<?= $item['id'] ?>"><?= htmlspecialchars($item['name']) ?></a>
                        </h3>
                        
                        <div class="rating-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="<?= $i <= round($item['rating']) ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                </svg>
                            <?php endfor; ?>
                            <span class="rating-count">(<?= $item['reviews_count'] ?>)</span>
                        </div>

                        <div class="product-bottom">
                            <div class="product-price">
                                <span class="current-price"><?= formatPrice($item['price']) ?></span>
                                <?php if ($item['original_price'] > $item['price']): ?>
                                    <span class="old-price"><?= formatPrice($item['original_price']) ?></span>
                                <?php endif; ?>
                            </div>

                            <button class="add-cart-btn js-add-to-cart" data-product-id="<?= $item['id'] ?>" title="Add to Bag">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Craftsmanship Feature -->
<section class="craft-section">
    <div class="container">
        <div class="craft-card">
            <div>
                <span class="section-subtitle">Heritage &amp; Mastery</span>
                <h2 class="section-title">Handmade Leather Craftsmanship</h2>
                <p style="color: var(--text-muted); margin-top: 1rem; line-height: 1.7;">
                    Each Aura &amp; Cuir creation undergoes over 40 hours of meticulous hand-assembly by third-generation Tuscan artisans using vegetable-tanned full-grain calfskin and custom rose gold metalwork.
                </p>

                <div class="craft-features">
                    <div class="craft-item">
                        <div class="craft-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 style="font-size: 1.05rem; font-weight: 600; margin-bottom: 0.2rem;">Vegetable-Tanned Calfskin</h4>
                            <p style="color: var(--text-muted); font-size: 0.85rem;">Sustainably sourced, developing a gorgeous patina with age.</p>
                        </div>
                    </div>

                    <div class="craft-item">
                        <div class="craft-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div>
                            <h4 style="font-size: 1.05rem; font-weight: 600; margin-bottom: 0.2rem;">Lifetime Guarantee</h4>
                            <p style="color: var(--text-muted); font-size: 0.85rem;">Backed by our signature warranty on stitching &amp; rose gold hardware.</p>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 2.5rem;">
                    <a href="about.php" class="btn btn-primary">Discover Our Atelier</a>
                </div>
            </div>

            <div class="img-container img-mask-rounded aspect-4-5">
                <img src="https://images.unsplash.com/photo-1591561954557-26941169b49e?auto=format&fit=crop&w=800&q=80" alt="Leather Artisan Workshop">
                <div class="img-overlay-vignette"></div>
            </div>
        </div>
    </div>
</section>

<!-- Lookbook Gallery Section -->
<section style="padding: 5rem 0; background: #0E0706; border-y: 1px solid var(--border-color);">
    <div class="container">
        <div style="text-align: center; margin-bottom: 3rem;">
            <span class="section-subtitle">Editorial Lookbook</span>
            <h2 class="section-title">Women of Aura &amp; Cuir</h2>
            <p style="color: var(--text-muted); max-width: 520px; margin: 0.5rem auto 0;">
                See how fashion icons and global collectors style our full-grain leather pieces in Milan, Paris, and New York.
            </p>
        </div>

        <div class="lookbook-grid">
            <div class="lookbook-item">
                <img src="https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=800&q=80" alt="Styled in Paris">
                <div class="lookbook-caption">
                    <span class="text-pink font-semibold" style="font-size: 0.8rem; text-transform: uppercase;">Paris Fashion Week</span>
                    <h4 style="font-size: 1.1rem; color: var(--text-main);">The Marquise Tote</h4>
                    <a href="product.php?id=1" class="btn btn-outline" style="padding: 0.4rem 1rem; font-size: 0.78rem; margin-top: 0.5rem; width: fit-content;">Shop Look</a>
                </div>
            </div>

            <div class="lookbook-item">
                <img src="https://images.unsplash.com/photo-1598532163257-ae3c6b2524b6?auto=format&fit=crop&w=800&q=80" alt="Styled in Milan">
                <div class="lookbook-caption">
                    <span class="text-pink font-semibold" style="font-size: 0.8rem; text-transform: uppercase;">Milan Street Style</span>
                    <h4 style="font-size: 1.1rem; color: var(--text-main);">Seraphina Crossbody</h4>
                    <a href="product.php?id=2" class="btn btn-outline" style="padding: 0.4rem 1rem; font-size: 0.78rem; margin-top: 0.5rem; width: fit-content;">Shop Look</a>
                </div>
            </div>

            <div class="lookbook-item">
                <img src="https://images.unsplash.com/photo-1566150905458-1bf1fc113f0d?auto=format&fit=crop&w=800&q=80" alt="Styled in New York">
                <div class="lookbook-caption">
                    <span class="text-pink font-semibold" style="font-size: 0.8rem; text-transform: uppercase;">Evening Gala NYC</span>
                    <h4 style="font-size: 1.1rem; color: var(--text-main);">Lumière Metallic Clutch</h4>
                    <a href="product.php?id=3" class="btn btn-outline" style="padding: 0.4rem 1rem; font-size: 0.78rem; margin-top: 0.5rem; width: fit-content;">Shop Look</a>
                </div>
            </div>

            <div class="lookbook-item">
                <img src="https://images.unsplash.com/photo-1564422170194-896b89110ef8?auto=format&fit=crop&w=800&q=80" alt="Styled in Tokyo">
                <div class="lookbook-caption">
                    <span class="text-pink font-semibold" style="font-size: 0.8rem; text-transform: uppercase;">Tokyo Ginza Edition</span>
                    <h4 style="font-size: 1.1rem; color: var(--text-main);">Palais Satchel</h4>
                    <a href="product.php?id=4" class="btn btn-outline" style="padding: 0.4rem 1rem; font-size: 0.78rem; margin-top: 0.5rem; width: fit-content;">Shop Look</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Flash Deals Countdown Section -->
<section class="deals-section">
    <div class="container">
        <div class="grid grid-2" style="align-items: center;">
            <div>
                <span class="section-subtitle">Private Event</span>
                <h2 class="section-title">Weekend Luxury Flash Sales</h2>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">
                    Exclusive limited-time price drop on select flagship satchels and totes.
                </p>

                <div class="countdown-box js-countdown" data-endtime="<?= time() + (48 * 3600) ?>">
                    <div class="timer-item">
                        <span class="timer-num hours">47</span>
                        <span class="timer-label">Hours</span>
                    </div>
                    <div class="timer-item">
                        <span class="timer-num minutes">59</span>
                        <span class="timer-label">Mins</span>
                    </div>
                    <div class="timer-item">
                        <span class="timer-num seconds">42</span>
                        <span class="timer-label">Secs</span>
                    </div>
                </div>

                <div style="margin-top: 2rem;">
                    <a href="offers.php" class="btn btn-primary">Shop All Flash Deals</a>
                </div>
            </div>

            <div style="position: relative;">
                <?php $deal_item = getProductById(4); ?>
                <div class="product-card" style="max-width: 400px; margin: 0 auto;">
                    <div class="product-thumb img-container aspect-4-5">
                        <span class="product-badge" style="background: var(--gold-accent);">SAVE 20%</span>
                        <img src="<?= htmlspecialchars($deal_item['images'][0]) ?>" alt="<?= htmlspecialchars($deal_item['name']) ?>">
                    </div>
                    <div class="product-details">
                        <span class="product-category"><?= htmlspecialchars($deal_item['category']) ?></span>
                        <h3 class="product-title"><?= htmlspecialchars($deal_item['name']) ?></h3>
                        <div class="product-bottom">
                            <div class="product-price">
                                <span class="current-price text-pink"><?= formatPrice($deal_item['price']) ?></span>
                                <span class="old-price"><?= formatPrice($deal_item['original_price']) ?></span>
                            </div>
                            <button class="btn btn-primary js-add-to-cart" data-product-id="<?= $deal_item['id'] ?>" style="padding: 0.6rem 1.2rem; font-size: 0.85rem;">
                                Claim Deal
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Verified Buyer Reviews -->
<section class="testimonials-section">
    <div class="container">
        <div style="text-align: center; margin-bottom: 3.5rem;">
            <span class="section-subtitle">Real Client Experiences</span>
            <h2 class="section-title">Words From Our Collectors</h2>
        </div>

        <div class="grid grid-3">
            <div class="testimonial-card">
                <div class="rating-stars">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                        </svg>
                    <?php endfor; ?>
                </div>
                <p style="color: var(--text-main); font-style: italic; font-size: 0.95rem; line-height: 1.6;">
                    "The Marquise Tote exceeded every expectation. The dark espresso leather is remarkably rich, and the blush suede lining feels like pure silk."
                </p>
                <div class="reviewer-profile">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80" alt="Sophia V." class="reviewer-avatar">
                    <div>
                        <div style="font-weight: 700; font-size: 0.95rem;">Sophia V.</div>
                        <div style="font-size: 0.8rem; color: var(--pink-primary);">Verified Purchaser • Paris</div>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <div class="rating-stars">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                        </svg>
                    <?php endfor; ?>
                </div>
                <p style="color: var(--text-main); font-style: italic; font-size: 0.95rem; line-height: 1.6;">
                    "I took my Seraphina Crossbody on a 2-week European trip. The chain hardware is sturdy yet elegant, and it pairs with literally every outfit."
                </p>
                <div class="reviewer-profile">
                    <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=200&q=80" alt="Camille L." class="reviewer-avatar">
                    <div>
                        <div style="font-weight: 700; font-size: 0.95rem;">Camille L.</div>
                        <div style="font-size: 0.8rem; color: var(--pink-primary);">Verified Purchaser • London</div>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <div class="rating-stars">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                        </svg>
                    <?php endfor; ?>
                </div>
                <p style="color: var(--text-main); font-style: italic; font-size: 0.95rem; line-height: 1.6;">
                    "Packaging felt like receiving a high-end designer gift box. Fast delivery, pristine condition, and craftsmanship that rivals Milan luxury houses."
                </p>
                <div class="reviewer-profile">
                    <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=200&q=80" alt="Elena R." class="reviewer-avatar">
                    <div>
                        <div style="font-weight: 700; font-size: 0.95rem;">Elena R.</div>
                        <div style="font-size: 0.8rem; color: var(--pink-primary);">Verified Purchaser • New York</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
