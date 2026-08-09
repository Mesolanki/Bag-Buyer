<?php
require_once __DIR__ . '/includes/header.php';

$order_placed = false;
$order_id = 'AC-' . rand(10000, 99999);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $cust_name = htmlspecialchars($_POST['first_name'] . ' ' . $_POST['last_name']);
    $cust_email = htmlspecialchars($_POST['email']);
    $shipping_addr = htmlspecialchars($_POST['address'] . ', ' . $_POST['city'] . ', ' . $_POST['country']);
    $final_total = formatPrice(getCartGrandTotal());

    // Clear cart after successful order placement
    $_SESSION['cart'] = [];
    $_SESSION['promo_code'] = null;
    $_SESSION['discount_rate'] = 0;
    $order_placed = true;
}
?>

<div class="container" style="padding-top: 3rem; padding-bottom: 5rem;">

    <?php if ($order_placed): ?>
        <!-- Order Confirmation View -->
        <div style="max-width: 650px; margin: 2rem auto; background: var(--bg-card); border: 1px solid var(--border-bright); border-radius: var(--radius-lg); padding: 3.5rem 2.5rem; text-align: center; box-shadow: var(--shadow-subtle);">
            <div style="width: 70px; height: 70px; border-radius: var(--radius-full); background: var(--pink-subtle); border: 2px solid var(--pink-primary); color: var(--pink-primary); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>

            <span class="section-subtitle">Order Confirmed</span>
            <h1 class="font-serif" style="font-size: 2.2rem; margin-bottom: 0.5rem; color: var(--text-main);">Thank You For Your Order</h1>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem;">
                Order Reference: <strong class="text-pink"><?= $order_id ?></strong>. A receipt and shipping notice have been dispatched to <strong><?= $cust_email ?></strong>.
            </p>

            <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1.5rem; text-align: left; margin-bottom: 2rem;">
                <h4 style="font-size: 1rem; color: var(--pink-primary); margin-bottom: 0.75rem;">Delivery Summary</h4>
                <div style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6;">
                    <div><strong>Recipient:</strong> <?= $cust_name ?></div>
                    <div><strong>Shipping Address:</strong> <?= $shipping_addr ?></div>
                    <div><strong>Estimated Delivery:</strong> 3-5 Business Days (Express Air)</div>
                </div>
            </div>

            <a href="shop.php" class="btn btn-primary">Return to Boutique</a>
        </div>

    <?php elseif (empty($_SESSION['cart'])): ?>
        <div style="text-align: center; padding: 5rem 2rem;">
            <h2>Your Cart is Empty</h2>
            <p style="color: var(--text-muted); margin: 1rem 0;">Add some items to your bag before proceeding to checkout.</p>
            <a href="shop.php" class="btn btn-primary">Browse Collection</a>
        </div>

    <?php else: ?>
        <!-- Checkout Form Layout -->
        <div style="text-align: center; margin-bottom: 3rem;">
            <span class="section-subtitle">Express Payment Concierge</span>
            <h1 class="section-title">Checkout Details</h1>
        </div>

        <form method="POST" action="checkout.php">
            <div class="grid" style="grid-template-columns: 1fr 400px; gap: 3rem; align-items: flex-start;">
                <!-- Billing & Shipping Left -->
                <div>
                    <h3 class="font-serif" style="font-size: 1.4rem; color: var(--pink-primary); margin-bottom: 1.25rem;">1. Customer &amp; Shipping Details</h3>

                    <div class="grid grid-2" style="gap: 1rem;">
                        <div class="form-group">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name" required placeholder="Sophia" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" required placeholder="Vanderbilt" class="form-control">
                        </div>
                    </div>

                    <div class="grid grid-2" style="gap: 1rem;">
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" required placeholder="sophia@example.com" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone" required placeholder="+1 (555) 019-2834" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Street Address</label>
                        <input type="text" name="address" required placeholder="740 Park Avenue, Apt 14B" class="form-control">
                    </div>

                    <div class="grid grid-3" style="gap: 1rem;">
                        <div class="form-group">
                            <label class="form-label">City</label>
                            <input type="text" name="city" required placeholder="New York" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Postal / Zip Code</label>
                            <input type="text" name="zip" required placeholder="10021" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Country</label>
                            <select name="country" class="form-control">
                                <option value="United States">United States</option>
                                <option value="United Kingdom">United Kingdom</option>
                                <option value="France">France</option>
                                <option value="Italy">Italy</option>
                                <option value="Canada">Canada</option>
                                <option value="Australia">Australia</option>
                            </select>
                        </div>
                    </div>

                    <h3 class="font-serif" style="font-size: 1.4rem; color: var(--pink-primary); margin: 2rem 0 1.25rem;">2. Select Payment Method</h3>

                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <label style="background: var(--bg-card); border: 1px solid var(--pink-primary); padding: 1.25rem; border-radius: var(--radius-md); display: flex; align-items: center; gap: 1rem; cursor: pointer;">
                            <input type="radio" name="payment_method" value="card" checked style="accent-color: var(--pink-primary);">
                            <div>
                                <div style="font-weight: 700; color: var(--text-main);">Credit / Debit Card</div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">Encrypted Visa, MasterCard, Amex</div>
                            </div>
                        </label>

                        <div style="background: var(--bg-surface); border: 1px solid var(--border-color); padding: 1.25rem; border-radius: var(--radius-md);">
                            <div class="form-group">
                                <label class="form-label">Card Number</label>
                                <input type="text" placeholder="4532 •••• •••• 8924" class="form-control">
                            </div>
                            <div class="grid grid-2" style="gap: 1rem;">
                                <div class="form-group">
                                    <label class="form-label">Expiration (MM/YY)</label>
                                    <input type="text" placeholder="11/28" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">CVC / CVV</label>
                                    <input type="text" placeholder="382" class="form-control">
                                </div>
                            </div>
                        </div>

                        <label style="background: var(--bg-card); border: 1px solid var(--border-color); padding: 1.25rem; border-radius: var(--radius-md); display: flex; align-items: center; gap: 1rem; cursor: pointer;">
                            <input type="radio" name="payment_method" value="paypal" style="accent-color: var(--pink-primary);">
                            <div>
                                <div style="font-weight: 700; color: var(--text-main);">PayPal Express</div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">Redirects to PayPal secure gateway</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Summary Right -->
                <div class="summary-card">
                    <h3 class="font-serif" style="font-size: 1.3rem; color: var(--text-main); margin-bottom: 1.25rem;">Order Review</h3>

                    <div style="display: flex; flex-direction: column; gap: 1rem; max-height: 300px; overflow-y: auto; padding-right: 0.5rem; margin-bottom: 1.5rem;">
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                            <div style="display: flex; gap: 1rem; align-items: center;">
                                <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: var(--radius-md);">
                                <div style="flex-grow: 1;">
                                    <div style="font-size: 0.9rem; font-weight: 600;"><?= htmlspecialchars($item['name']) ?></div>
                                    <div style="font-size: 0.78rem; color: var(--pink-primary);"><?= $item['qty'] ?> × <?= formatPrice($item['price']) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span><?= formatPrice(getCartSubtotal()) ?></span>
                    </div>

                    <?php if (getDiscountAmount() > 0): ?>
                        <div class="summary-row" style="color: var(--pink-primary);">
                            <span>Discount</span>
                            <span>-<?= formatPrice(getDiscountAmount()) ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="summary-row">
                        <span>Express Courier Shipping</span>
                        <span><?= getCartSubtotal() >= 200 ? 'Free' : '$25.00' ?></span>
                    </div>

                    <div class="summary-row total">
                        <span>Total Payable</span>
                        <span class="text-pink"><?= formatPrice(getCartGrandTotal()) ?></span>
                    </div>

                    <button type="submit" name="place_order" value="1" class="btn btn-primary" style="width: 100%; margin-top: 1.75rem; padding: 1rem;">
                        Complete Purchase
                    </button>
                </div>
            </div>
        </form>
    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
