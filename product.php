<?php
require_once __DIR__ . '/includes/header.php';

$pId = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$product = getProductById($pId);

if (!$product) {
    echo "<div class='container' style='padding: 6rem 0; text-align: center;'><h2>Product Not Found</h2><a href='shop.php' class='btn btn-primary' style='margin-top: 1rem;'>Back to Shop</a></div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Handle Customer Review Submission
$review_success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $r_name = htmlspecialchars(trim($_POST['reviewer_name']));
    $r_title = htmlspecialchars(trim($_POST['review_title']));
    $r_comment = htmlspecialchars(trim($_POST['review_comment']));
    $r_rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 5;

    if (!empty($r_name) && !empty($r_comment)) {
        $new_review = [
            'name' => $r_name,
            'date' => date('F d, Y'),
            'rating' => $r_rating,
            'title' => $r_title ?: 'Exceptional Craftsmanship',
            'comment' => $r_comment
        ];
        // Prepend to product reviews array in memory
        array_unshift($product['reviews'], $new_review);
        $product['reviews_count']++;
        $review_success = true;
    }
}

$in_wish = isInWishlist($product['id']);
?>

<div class="container" style="padding-top: 2rem; padding-bottom: 5rem;">
    <!-- Breadcrumbs -->
    <nav style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 2rem; display: flex; align-items: center; gap: 0.5rem;">
        <a href="index.php" style="color: var(--text-muted);">Home</a>
        <span>/</span>
        <a href="shop.php" style="color: var(--text-muted);">Collection</a>
        <span>/</span>
        <a href="shop.php?category=<?= urlencode($product['category']) ?>" style="color: var(--text-muted);"><?= htmlspecialchars($product['category']) ?></a>
        <span>/</span>
        <span class="text-pink font-semibold"><?= htmlspecialchars($product['name']) ?></span>
    </nav>

    <!-- Product Main Detail Layout -->
    <div class="product-detail-grid">
        <!-- Gallery Left -->
        <div>
            <div class="gallery-main">
                <img id="main-gallery-img" src="<?= htmlspecialchars($product['images'][0]) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
            </div>

            <?php if (count($product['images']) > 1): ?>
                <div class="gallery-thumbs">
                    <?php foreach ($product['images'] as $idx => $imgSrc): ?>
                        <div class="thumb-item <?= $idx === 0 ? 'active' : '' ?>" data-img-src="<?= htmlspecialchars($imgSrc) ?>">
                            <img src="<?= htmlspecialchars($imgSrc) ?>" alt="Thumbnail <?= $idx + 1 ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Product Overview Right -->
        <div>
            <span class="product-category" style="font-size: 0.9rem; letter-spacing: 0.12em; font-weight: 700;"><?= htmlspecialchars($product['category']) ?></span>
            <h1 class="font-serif" style="font-size: 2.5rem; margin: 0.2rem 0 0.5rem; color: var(--text-main); line-height: 1.2;">
                <?= htmlspecialchars($product['name']) ?>
            </h1>
            <p style="color: var(--pink-primary); font-size: 1rem; font-style: italic; margin-bottom: 1rem;">
                <?= htmlspecialchars($product['tagline']) ?>
            </p>

            <!-- Rating & Badge -->
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                <div class="rating-stars" style="font-size: 1rem;">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="<?= $i <= round($product['rating']) ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                        </svg>
                    <?php endfor; ?>
                    <span class="rating-count" style="font-size: 0.9rem; color: var(--text-main); font-weight: 600; margin-left: 0.4rem;"><?= $product['rating'] ?></span>
                    <span class="rating-count">(<?= $product['reviews_count'] ?> Verified Reviews)</span>
                </div>

                <?php if (!empty($product['badge'])): ?>
                    <span class="product-badge" style="position: static; padding: 0.3rem 0.9rem;"><?= htmlspecialchars($product['badge']) ?></span>
                <?php endif; ?>
            </div>

            <!-- Price Tag -->
            <div style="display: flex; align-items: baseline; gap: 1rem; margin-bottom: 1.75rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--border-color);">
                <span style="font-size: 2.2rem; font-weight: 700; font-family: var(--font-serif); color: var(--text-main);">
                    <?= formatPrice($product['price']) ?>
                </span>
                <?php if ($product['original_price'] > $product['price']): ?>
                    <span class="old-price" style="font-size: 1.1rem;"><?= formatPrice($product['original_price']) ?></span>
                    <span class="text-pink" style="font-size: 0.85rem; font-weight: 700;">Save <?= formatPrice($product['original_price'] - $product['price']) ?></span>
                <?php endif; ?>
            </div>

            <!-- Description summary -->
            <p style="color: var(--text-muted); font-size: 0.98rem; line-height: 1.7; margin-bottom: 2rem;">
                <?= htmlspecialchars($product['description']) ?>
            </p>

            <!-- Color Swatch Selector -->
            <div style="margin-bottom: 2rem;">
                <label class="form-label">Selected Leather Shade: <span id="color-label-name" class="text-main" style="color: var(--text-main); font-weight: 600;"><?= htmlspecialchars($product['colors'][0]['name']) ?></span></label>
                <div class="color-swatches" style="margin-top: 0.5rem;">
                    <?php foreach ($product['colors'] as $cIdx => $col): ?>
                        <span class="swatch <?= $cIdx === 0 ? 'active' : '' ?>" style="background: <?= htmlspecialchars($col['code']) ?>;" title="<?= htmlspecialchars($col['name']) ?>" onclick="document.querySelectorAll('.swatch').forEach(s => s.classList.remove('active')); this.classList.add('active'); document.getElementById('color-label-name').textContent = '<?= htmlspecialchars($col['name']) ?>';"></span>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Quantity & Add to Cart -->
            <div style="display: flex; gap: 1.25rem; align-items: center; margin-bottom: 2.5rem; flex-wrap: wrap;">
                <div class="qty-picker">
                    <button class="qty-btn" onclick="let input = this.nextElementSibling; if(parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;">-</button>
                    <input type="text" class="qty-input" value="1" readonly>
                    <button class="qty-btn" onclick="let input = this.previousElementSibling; input.value = parseInt(input.value) + 1;">+</button>
                </div>

                <button class="btn btn-primary js-add-to-cart" data-product-id="<?= $product['id'] ?>" data-color="<?= htmlspecialchars($product['colors'][0]['name']) ?>" style="flex-grow: 1; padding: 1rem 2rem;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    Add to Luxury Bag
                </button>

                <button class="action-btn js-wishlist-toggle <?= $in_wish ? 'active' : '' ?>" data-product-id="<?= $product['id'] ?>" style="width: 52px; height: 52px;" title="Wishlist">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="<?= $in_wish ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                </button>
            </div>

            <!-- Guarantee Badges -->
            <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1.25rem 1.5rem; display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; text-align: center;">
                <div>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--pink-primary)" stroke-width="2" style="margin-bottom: 0.3rem;">
                        <rect x="1" y="3" width="15" height="13"></rect>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                    </svg>
                    <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-main);">Free Express Shipping</div>
                </div>
                <div>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--pink-primary)" stroke-width="2" style="margin-bottom: 0.3rem;">
                        <path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"></path>
                    </svg>
                    <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-main);">30-Day Free Returns</div>
                </div>
                <div>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--pink-primary)" stroke-width="2" style="margin-bottom: 0.3rem;">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                    <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-main);">Certified Italian Leather</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Detailed Tabs -->
    <div class="tabs-container">
        <div class="tabs-nav">
            <button class="tab-btn active" data-tab="tab-desc">Craftsmanship Details</button>
            <button class="tab-btn" data-tab="tab-specs">Technical Specifications</button>
            <button class="tab-btn" data-tab="tab-reviews">Customer Reviews (<?= $product['reviews_count'] ?>)</button>
        </div>

        <!-- Description Tab -->
        <div id="tab-desc" class="tab-content active">
            <h3 class="font-serif" style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--pink-primary);">Artisanal Tailoring &amp; Materials</h3>
            <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 1.5rem;">
                <?= htmlspecialchars($product['description']) ?>
            </p>
            <div class="grid grid-2" style="margin-top: 2rem; gap: 2rem;">
                <div style="background: var(--bg-surface); padding: 1.5rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                    <h4 style="font-size: 1.1rem; color: var(--text-main); margin-bottom: 0.5rem;">Materials &amp; Sourcing</h4>
                    <p style="color: var(--text-muted); font-size: 0.9rem;"><?= htmlspecialchars($product['materials']) ?></p>
                </div>
                <div style="background: var(--bg-surface); padding: 1.5rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                    <h4 style="font-size: 1.1rem; color: var(--text-main); margin-bottom: 0.5rem;">Dimensions &amp; Drop Length</h4>
                    <p style="color: var(--text-muted); font-size: 0.9rem;"><?= htmlspecialchars($product['dimensions']) ?></p>
                </div>
            </div>
        </div>

        <!-- Specifications Tab -->
        <div id="tab-specs" class="tab-content">
            <h3 class="font-serif" style="font-size: 1.5rem; margin-bottom: 1.5rem; color: var(--pink-primary);">Specification Summary</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <?php foreach ($product['specs'] as $specKey => $specVal): ?>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 1rem 0; font-weight: 600; color: var(--text-main); width: 35%;"><?= htmlspecialchars($specKey) ?></td>
                        <td style="padding: 1rem 0; color: var(--text-muted);"><?= htmlspecialchars($specVal) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <!-- Reviews Tab -->
        <div id="tab-reviews" class="tab-content">
            <div class="grid grid-2" style="gap: 3rem; align-items: flex-start;">
                <!-- Review List Left -->
                <div>
                    <h3 class="font-serif" style="font-size: 1.5rem; margin-bottom: 1.5rem; color: var(--text-main);">Client Reviews</h3>

                    <?php if ($review_success): ?>
                        <div style="background: var(--pink-subtle); border: 1px solid var(--pink-primary); color: var(--pink-primary); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                            Thank you! Your review has been successfully submitted and added.
                        </div>
                    <?php endif; ?>

                    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                        <?php foreach ($product['reviews'] as $rev): ?>
                            <div style="background: var(--bg-surface); padding: 1.5rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                                    <div style="font-weight: 700; color: var(--text-main);"><?= htmlspecialchars($rev['name']) ?></div>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);"><?= htmlspecialchars($rev['date']) ?></div>
                                </div>

                                <div class="rating-stars" style="margin-bottom: 0.6rem;">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="<?= $i <= $rev['rating'] ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2">
                                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                        </svg>
                                    <?php endfor; ?>
                                </div>

                                <h4 style="font-size: 0.95rem; font-weight: 600; color: var(--pink-primary); margin-bottom: 0.4rem;"><?= htmlspecialchars($rev['title']) ?></h4>
                                <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;"><?= htmlspecialchars($rev['comment']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Write Review Form Right -->
                <div style="background: var(--bg-surface); padding: 2rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                    <h3 class="font-serif" style="font-size: 1.3rem; margin-bottom: 1rem; color: var(--pink-primary);">Write a Review</h3>
                    <form method="POST" action="product.php?id=<?= $product['id'] ?>#tab-reviews">
                        <input type="hidden" name="submit_review" value="1">
                        <input type="hidden" id="review-rating-input" name="rating" value="5">

                        <div class="form-group">
                            <label class="form-label">Your Overall Rating</label>
                            <div class="star-picker" style="display: flex; gap: 0.4rem; color: var(--gold-accent); cursor: pointer;">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                    </svg>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="reviewer_name" required placeholder="e.g. Victoria M." class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Review Headline</label>
                            <input type="text" name="review_title" placeholder="e.g. Exceptional leather scent and finish" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Detailed Experience</label>
                            <textarea name="review_comment" rows="4" required placeholder="Describe the quality, feel, leather scent, and craftsmanship..." class="form-control"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%;">Post Client Review</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
