<?php
require_once __DIR__ . '/includes/header.php';

// Handle POST actions on cart page (Quantity update, promo application, item removal)
$promo_message = '';
$promo_success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['apply_promo_btn'])) {
        $res = applyPromoCode($_POST['promo_code']);
        $promo_message = $res['message'];
        $promo_success = $res['success'];
    }
    if (isset($_POST['update_cart_btn'])) {
        foreach ($_POST['cart_qty'] as $k => $q) {
            updateCartQty($k, (int)$q);
        }
    }
    if (isset($_POST['remove_cart_item'])) {
        removeFromCart($_POST['remove_cart_item']);
    }
    if (isset($_POST['clear_all_cart'])) {
        $_SESSION['cart'] = [];
    }
}
?>

<div class="container" style="padding-top: 3rem; padding-bottom: 5rem;">
    <!-- Title -->
    <div style="text-align: center; margin-bottom: 3rem;">
        <span class="section-subtitle">Your Selection</span>
        <h1 class="section-title">Shopping Bag Overview</h1>
    </div>

    <?php if (empty($_SESSION['cart'])): ?>
        <div style="text-align: center; padding: 5rem 2rem; background: var(--bg-card); border-radius: var(--radius-md); border: 1px solid var(--border-color); max-width: 600px; margin: 0 auto;">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="var(--pink-primary)" stroke-width="1.5" style="margin-bottom: 1.5rem;">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <path d="M16 10a4 4 0 0 1-8 0"></path>
            </svg>
            <h2 class="font-serif" style="font-size: 1.8rem; margin-bottom: 0.5rem;">Your Shopping Bag is Empty</h2>
            <p style="color: var(--text-muted); margin-bottom: 2rem;">Discover our handcrafted collection of Italian leather handbags and totes.</p>
            <a href="shop.php" class="btn btn-primary">Explore Collection</a>
        </div>
    <?php else: ?>
        <form method="POST" action="cart.php">
            <div class="grid" style="grid-template-columns: 1fr 360px; gap: 2.5rem; align-items: flex-start;">
                <!-- Cart Items Table Left -->
                <div>
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product Details</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['cart'] as $k => $item): 
                                $lineTotal = $item['price'] * $item['qty'];
                            ?>
                                <tr>
                                    <td>
                                        <div class="cart-item-info">
                                            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="cart-item-img">
                                            <div>
                                                <h4 style="font-size: 1.05rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.2rem;">
                                                    <a href="product.php?id=<?= $item['product_id'] ?>"><?= htmlspecialchars($item['name']) ?></a>
                                                </h4>
                                                <div style="font-size: 0.8rem; color: var(--pink-primary);">Color: <?= htmlspecialchars($item['color']) ?></div>
                                            </div>
                                        </div>
                                    </td>

                                    <td style="font-weight: 600; color: var(--text-main);"><?= formatPrice($item['price']) ?></td>

                                    <td>
                                        <div class="qty-picker">
                                            <button type="button" class="qty-btn" onclick="let input = this.nextElementSibling; if(parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;">-</button>
                                            <input type="text" name="cart_qty[<?= htmlspecialchars($k) ?>]" class="qty-input" value="<?= $item['qty'] ?>" readonly>
                                            <button type="button" class="qty-btn" onclick="let input = this.previousElementSibling; input.value = parseInt(input.value) + 1;">+</button>
                                        </div>
                                    </td>

                                    <td style="font-weight: 700; color: var(--text-main); font-family: var(--font-serif);"><?= formatPrice($lineTotal) ?></td>

                                    <td>
                                        <button type="submit" name="remove_cart_item" value="<?= htmlspecialchars($k) ?>" style="color: var(--text-muted); padding: 0.5rem;" title="Remove Item">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <a href="shop.php" class="btn btn-outline" style="font-size: 0.85rem;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="19" y1="12" x2="5" y2="12"></line>
                                <polyline points="12 19 5 12 12 5"></polyline>
                            </svg>
                            Continue Shopping
                        </a>
                        <div style="display: flex; gap: 1rem;">
                            <button type="submit" name="clear_all_cart" value="1" class="btn btn-secondary" style="font-size: 0.85rem;" onclick="return confirm('Clear your entire shopping bag?');">Clear Bag</button>
                            <button type="submit" name="update_cart_btn" value="1" class="btn btn-secondary" style="font-size: 0.85rem;">Update Quantities</button>
                        </div>
                    </div>
                </div>

                <!-- Summary Panel Right -->
                <div class="summary-card">
                    <h3 class="font-serif" style="font-size: 1.4rem; margin-bottom: 1.5rem; color: var(--pink-primary);">Order Summary</h3>

                    <div class="summary-row">
                        <span>Items Subtotal</span>
                        <span style="color: var(--text-main); font-weight: 600;"><?= formatPrice(getCartSubtotal()) ?></span>
                    </div>

                    <!-- Promo Code Box -->
                    <div style="margin: 1.25rem 0; padding: 1.25rem 0; border-y: 1px solid var(--border-color);">
                        <label class="form-label">Promotional Code</label>
                        <div style="display: flex; gap: 0.5rem; margin-top: 0.4rem;">
                            <input type="text" name="promo_code" placeholder="e.g. AURA10" value="<?= htmlspecialchars($_SESSION['promo_code'] ?? '') ?>" class="form-control" style="font-size: 0.85rem; text-transform: uppercase;">
                            <button type="submit" name="apply_promo_btn" value="1" class="btn btn-primary" style="padding: 0.6rem 1rem; font-size: 0.85rem;">Apply</button>
                        </div>
                        <?php if (!empty($promo_message)): ?>
                            <div style="font-size: 0.8rem; margin-top: 0.5rem; color: <?= $promo_success ? 'var(--pink-primary)' : '#ff6b6b' ?>;">
                                <?= htmlspecialchars($promo_message) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (getDiscountAmount() > 0): ?>
                        <div class="summary-row" style="color: var(--pink-primary);">
                            <span>Promo Discount (<?= ($_SESSION['discount_rate'] * 100) ?>%)</span>
                            <span style="font-weight: 700;">-<?= formatPrice(getDiscountAmount()) ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="summary-row">
                        <span>Worldwide Express Shipping</span>
                        <span style="color: var(--text-main); font-weight: 600;">
                            <?= getCartSubtotal() >= 200 ? '<span class="text-pink">COMPLIMENTARY</span>' : '$25.00' ?>
                        </span>
                    </div>

                    <div class="summary-row total">
                        <span>Estimated Total</span>
                        <span class="text-pink"><?= formatPrice(getCartGrandTotal()) ?></span>
                    </div>

                    <div style="margin-top: 1.75rem;">
                        <a href="checkout.php" class="btn btn-primary" style="width: 100%; padding: 1rem;">
                            Proceed to Checkout
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
