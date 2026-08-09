<?php
require_once __DIR__ . '/includes/header.php';

// Filter inputs
$selected_category = isset($_GET['category']) ? $_GET['category'] : 'All';
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : 'featured';
$show_wishlist_only = isset($_GET['wishlist']) ? true : false;

// Filter dataset
$filtered_products = [];
foreach ($products as $p) {
    // Wishlist filter
    if ($show_wishlist_only && !isInWishlist($p['id'])) {
        continue;
    }
    // Category filter
    if ($selected_category !== 'All' && strtolower($p['category']) !== strtolower($selected_category)) {
        continue;
    }
    // Search query
    if (!empty($search_query)) {
        $q = strtolower($search_query);
        $name_match = strpos(strtolower($p['name']), $q) !== false;
        $desc_match = strpos(strtolower($p['description']), $q) !== false;
        $cat_match = strpos(strtolower($p['category']), $q) !== false;
        if (!$name_match && !$desc_match && !$cat_match) {
            continue;
        }
    }
    $filtered_products[] = $p;
}

// Sorting logic
if ($sort_by === 'price_low') {
    usort($filtered_products, fn($a, $b) => $a['price'] <=> $b['price']);
} elseif ($sort_by === 'price_high') {
    usort($filtered_products, fn($a, $b) => $b['price'] <=> $a['price']);
} elseif ($sort_by === 'rating') {
    usort($filtered_products, fn($a, $b) => $b['rating'] <=> $a['rating']);
}
?>

<div class="container" style="padding-top: 3rem; padding-bottom: 5rem;">
    <!-- Page Header Banner -->
    <div style="text-align: center; margin-bottom: 3rem;">
        <span class="section-subtitle">Handcrafted Luxury</span>
        <h1 class="section-title">
            <?= $show_wishlist_only ? 'Your Saved Wishlist' : ($selected_category !== 'All' ? htmlspecialchars($selected_category) . ' Collection' : 'The Complete Collection') ?>
        </h1>
        <p style="color: var(--text-muted); max-width: 540px; margin: 0.5rem auto 0;">
            Explore our curated selection of luxury Italian leather handbags, totes, clutches, and crossbody statement pieces.
        </p>
    </div>

    <!-- Shop Main Layout -->
    <div class="shop-layout">
        <!-- Sidebar Filters -->
        <aside class="filter-sidebar">
            <form method="GET" action="shop.php">
                <?php if ($show_wishlist_only): ?>
                    <input type="hidden" name="wishlist" value="1">
                <?php endif; ?>

                <!-- Categories -->
                <div class="filter-group">
                    <h3 class="filter-title">Categories</h3>
                    <div class="filter-list">
                        <?php foreach ($categories as $cat): ?>
                            <a href="shop.php?category=<?= urlencode($cat) ?><?= $show_wishlist_only ? '&wishlist=1' : '' ?>" class="filter-item <?= ($selected_category === $cat) ? 'active' : '' ?>">
                                <span><?= htmlspecialchars($cat) ?></span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="9 18 15 12 9 6"></polyline>
                                </svg>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Price Sorting -->
                <div class="filter-group">
                    <h3 class="filter-title">Sort Collection</h3>
                    <select name="sort" onchange="this.form.submit()" class="form-control" style="font-size: 0.85rem; border-radius: var(--radius-full);">
                        <option value="featured" <?= ($sort_by === 'featured') ? 'selected' : '' ?>>Featured Masterpieces</option>
                        <option value="price_low" <?= ($sort_by === 'price_low') ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price_high" <?= ($sort_by === 'price_high') ? 'selected' : '' ?>>Price: High to Low</option>
                        <option value="rating" <?= ($sort_by === 'rating') ? 'selected' : '' ?>>Highest Customer Rating</option>
                    </select>
                </div>

                <!-- Color Swatch Filter Visual -->
                <div class="filter-group">
                    <h3 class="filter-title">Artisan Color Palette</h3>
                    <div class="color-swatches">
                        <span class="swatch" style="background: #2A1A18;" title="Espresso Brown"></span>
                        <span class="swatch" style="background: #E895A2;" title="Blush Rose"></span>
                        <span class="swatch" style="background: #8C5230;" title="Cognac Tan"></span>
                        <span class="swatch" style="background: #141414;" title="Onyx Black"></span>
                        <span class="swatch" style="background: #EFEBE4;" title="Pearl Cream"></span>
                    </div>
                </div>

                <!-- Clear Filters CTA -->
                <div style="margin-top: 1.5rem;">
                    <a href="shop.php" class="btn btn-outline" style="width: 100%; font-size: 0.85rem; padding: 0.7rem 1rem;">Reset All Filters</a>
                </div>
            </form>
        </aside>

        <!-- Product Grid Content -->
        <main>
            <!-- Toolbar -->
            <div class="shop-toolbar">
                <div style="color: var(--text-muted); font-size: 0.9rem;">
                    Showing <span class="text-pink font-semibold"><?= count($filtered_products) ?></span> handcrafted luxury items
                </div>

                <!-- Search Input Box -->
                <form method="GET" action="shop.php" class="search-input-box">
                    <?php if ($selected_category !== 'All'): ?>
                        <input type="hidden" name="category" value="<?= htmlspecialchars($selected_category) ?>">
                    <?php endif; ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" name="search" value="<?= htmlspecialchars($search_query) ?>" placeholder="Search bags, leather...">
                </form>
            </div>

            <!-- Product Grid -->
            <?php if (empty($filtered_products)): ?>
                <div style="text-align: center; padding: 4rem 2rem; background: var(--bg-card); border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--pink-primary)" stroke-width="1.5" style="margin-bottom: 1rem;">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <h3 class="font-serif" style="font-size: 1.4rem; margin-bottom: 0.5rem;">No Pieces Matched Your Search</h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Try searching for another style or resetting your filters.</p>
                    <a href="shop.php" class="btn btn-primary" style="margin-top: 1.5rem;">View Full Collection</a>
                </div>
            <?php else: ?>
                <div class="grid grid-3">
                    <?php foreach ($filtered_products as $item): 
                        $in_wish = isInWishlist($item['id']);
                    ?>
                        <div class="product-card">
                            <div class="product-thumb">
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
            <?php endif; ?>
        </main>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
