<?php
require_once __DIR__ . '/includes/header.php';
?>

<!-- Offers Hero Banner -->
<div class="hero" style="padding: 4rem 0 5rem;">
    <div class="container" style="text-align: center;">
        <span class="hero-tag">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
            </svg>
            Private Flash Event
        </span>
        <h1 class="hero-title" style="font-size: 3rem;">
            Exclusive <span>Flash Deals</span> &amp; Bundles
        </h1>
        <p class="hero-desc" style="margin: 0 auto 2rem;">
            Limited-quantity promotional pricing on selected handcrafted Italian leather bags. Event closes when timer reaches zero.
        </p>

        <!-- Live Ticking Timer -->
        <div class="countdown-box js-countdown" data-endtime="<?= time() + (48 * 3600) ?>" style="justify-content: center; margin-top: 1rem;">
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
    </div>
</div>

<div class="container" style="padding-bottom: 6rem;">
    <!-- Sale Items Grid -->
    <div style="margin-bottom: 4rem;">
        <div style="text-align: center; margin-bottom: 3rem;">
            <span class="section-subtitle">Promotional Highlights</span>
            <h2 class="section-title">Discounted Flagship Bags</h2>
        </div>

        <div class="grid grid-3">
            <?php 
            $sale_ids = [4, 1, 2, 7];
            foreach ($sale_ids as $sid):
                $item = getProductById($sid);
                if (!$item) continue;
                $in_wish = isInWishlist($item['id']);
                $discount_amt = $item['original_price'] - $item['price'];
                $discount_pct = round(($discount_amt / $item['original_price']) * 100);
            ?>
                <div class="product-card">
                    <div class="product-thumb">
                        <span class="product-badge" style="background: var(--gold-accent); color: var(--text-dark);">SAVE <?= $discount_pct ?>%</span>
                        <button class="wishlist-btn js-wishlist-toggle <?= $in_wish ? 'active' : '' ?>" data-product-id="<?= $item['id'] ?>" title="Wishlist">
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
                        <h3 class="product-title"><a href="product.php?id=<?= $item['id'] ?>"><?= htmlspecialchars($item['name']) ?></a></h3>
                        <div class="product-bottom">
                            <div class="product-price">
                                <span class="current-price text-pink"><?= formatPrice($item['price']) ?></span>
                                <span class="old-price"><?= formatPrice($item['original_price']) ?></span>
                            </div>
                            <button class="btn btn-primary js-add-to-cart" data-product-id="<?= $item['id'] ?>" style="padding: 0.6rem 1.2rem; font-size: 0.85rem;">
                                Claim Deal
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Exclusive Curated Bundles Section -->
    <div style="background: var(--bg-card); border: 1px solid var(--border-bright); border-radius: var(--radius-lg); padding: 3.5rem; margin-top: 3rem;">
        <div style="text-align: center; margin-bottom: 3rem;">
            <span class="section-subtitle">Curated Pairings</span>
            <h2 class="section-title">Luxury Collector Bundles</h2>
            <p style="color: var(--text-muted); max-width: 500px; margin: 0.5rem auto 0;">
                Purchase iconic leather pairs together and unlock extraordinary bundle savings.
            </p>
        </div>

        <div class="grid grid-2" style="gap: 2.5rem;">
            <!-- Bundle 1 -->
            <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span class="product-badge" style="position: static; display: inline-block; margin-bottom: 1rem;">BUNDLE DEAL</span>
                    <h3 class="font-serif" style="font-size: 1.6rem; color: var(--text-main); margin-bottom: 0.5rem;">The Executive &amp; Travel Set</h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem;">Includes Marquise Tote + Sienna Soft Hobo Bag in matching espresso calfskin.</p>

                    <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
                        <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=300&q=80" style="width: 100px; height: 100px; object-fit: cover; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                        <img src="https://images.unsplash.com/photo-1591561954557-26941169b49e?auto=format&fit=crop&w=300&q=80" style="width: 100px; height: 100px; object-fit: cover; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 1rem; border-top: 1px solid var(--border-color);">
                    <div>
                        <div style="font-size: 1.5rem; font-weight: 700; color: var(--pink-primary);">$720.00</div>
                        <div style="font-size: 0.85rem; color: var(--text-muted); text-decoration: line-through;">$870.00 (Save $150)</div>
                    </div>
                    <button class="btn btn-primary js-add-to-cart" data-product-id="1">Add Bundle to Bag</button>
                </div>
            </div>

            <!-- Bundle 2 -->
            <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2rem; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span class="product-badge" style="position: static; display: inline-block; margin-bottom: 1rem;">BUNDLE DEAL</span>
                    <h3 class="font-serif" style="font-size: 1.6rem; color: var(--text-main); margin-bottom: 0.5rem;">Evening Glamour Duo</h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem;">Includes Seraphina Quilted Crossbody + Lumière Metallic Clutch.</p>

                    <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
                        <img src="https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=300&q=80" style="width: 100px; height: 100px; object-fit: cover; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                        <img src="https://images.unsplash.com/photo-1566150905458-1bf1fc113f0d?auto=format&fit=crop&w=300&q=80" style="width: 100px; height: 100px; object-fit: cover; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 1rem; border-top: 1px solid var(--border-color);">
                    <div>
                        <div style="font-size: 1.5rem; font-weight: 700; color: var(--pink-primary);">$470.00</div>
                        <div style="font-size: 0.85rem; color: var(--text-muted); text-decoration: line-through;">$560.00 (Save $90)</div>
                    </div>
                    <button class="btn btn-primary js-add-to-cart" data-product-id="2">Add Bundle to Bag</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
