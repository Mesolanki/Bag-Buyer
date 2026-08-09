<?php
/**
 * AURA & CUIR - Core Utility Functions & Session Management
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/data.php';

// Initialize session store if empty
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}
if (!isset($_SESSION['promo_code'])) {
    $_SESSION['promo_code'] = null;
    $_SESSION['discount_rate'] = 0;
}

/**
 * Format price to USD string
 */
function formatPrice($amount) {
    return '$' . number_format((float)$amount, 2);
}

/**
 * Get product by ID
 */
function getProductById($id) {
    global $products;
    return isset($products[$id]) ? $products[$id] : null;
}

/**
 * Add product to cart
 */
function addToCart($productId, $qty = 1, $color = '') {
    global $products;
    if (!isset($products[$productId])) return false;

    $product = $products[$productId];
    if (empty($color)) {
        $color = $product['colors'][0]['name'];
    }

    $cartKey = $productId . '_' . md5($color);

    if (isset($_SESSION['cart'][$cartKey])) {
        $_SESSION['cart'][$cartKey]['qty'] += (int)$qty;
    } else {
        $_SESSION['cart'][$cartKey] = [
            'product_id' => $productId,
            'name' => $product['name'],
            'price' => $product['price'],
            'color' => $color,
            'image' => $product['images'][0],
            'qty' => (int)$qty
        ];
    }
    return true;
}

/**
 * Update item quantity in cart
 */
function updateCartQty($cartKey, $qty) {
    if (isset($_SESSION['cart'][$cartKey])) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$cartKey]);
        } else {
            $_SESSION['cart'][$cartKey]['qty'] = (int)$qty;
        }
    }
}

/**
 * Remove item from cart
 */
function removeFromCart($cartKey) {
    if (isset($_SESSION['cart'][$cartKey])) {
        unset($_SESSION['cart'][$cartKey]);
    }
}

/**
 * Get cart subtotal
 */
function getCartSubtotal() {
    $total = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['price'] * $item['qty'];
        }
    }
    return $total;
}

/**
 * Get cart total item count
 */
function getCartCount() {
    $count = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $count += $item['qty'];
        }
    }
    return $count;
}

/**
 * Apply promo discount
 */
function applyPromoCode($code) {
    $code = strtoupper(trim($code));
    if ($code === 'AURA10') {
        $_SESSION['promo_code'] = 'AURA10';
        $_SESSION['discount_rate'] = 0.10;
        return ['success' => true, 'message' => '10% Discount Applied!'];
    } else if ($code === 'SUMMER20') {
        $_SESSION['promo_code'] = 'SUMMER20';
        $_SESSION['discount_rate'] = 0.20;
        return ['success' => true, 'message' => '20% Summer Discount Applied!'];
    }
    return ['success' => false, 'message' => 'Invalid promo code. Try AURA10 for 10% off.'];
}

/**
 * Get discount amount
 */
function getDiscountAmount() {
    $subtotal = getCartSubtotal();
    $rate = isset($_SESSION['discount_rate']) ? $_SESSION['discount_rate'] : 0;
    return $subtotal * $rate;
}

/**
 * Get final total
 */
function getCartGrandTotal() {
    $subtotal = getCartSubtotal();
    $discount = getDiscountAmount();
    $shipping = ($subtotal > 200 || $subtotal == 0) ? 0 : 25.00;
    return max(0, $subtotal - $discount + $shipping);
}

/**
 * Toggle Wishlist
 */
function toggleWishlist($productId) {
    if (in_array($productId, $_SESSION['wishlist'])) {
        $_SESSION['wishlist'] = array_values(array_diff($_SESSION['wishlist'], [$productId]));
        return false; // Removed
    } else {
        $_SESSION['wishlist'][] = $productId;
        return true; // Added
    }
}

function isInWishlist($productId) {
    return in_array($productId, $_SESSION['wishlist']);
}

// Handle AJAX POST requests for cart & wishlist operations
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'add_to_cart') {
        $pId = (int)$_POST['product_id'];
        $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
        $color = isset($_POST['color']) ? $_POST['color'] : '';
        addToCart($pId, $qty, $color);
        echo json_encode([
            'success' => true,
            'cart_count' => getCartCount(),
            'cart_subtotal' => formatPrice(getCartSubtotal()),
            'message' => 'Added to luxury cart!'
        ]);
        exit;
    }
    
    if ($action === 'update_qty') {
        $cartKey = $_POST['cart_key'];
        $qty = (int)$_POST['qty'];
        updateCartQty($cartKey, $qty);
        echo json_encode([
            'success' => true,
            'cart_count' => getCartCount(),
            'cart_subtotal' => formatPrice(getCartSubtotal()),
            'discount' => formatPrice(getDiscountAmount()),
            'grand_total' => formatPrice(getCartGrandTotal())
        ]);
        exit;
    }
    
    if ($action === 'remove_item') {
        $cartKey = $_POST['cart_key'];
        removeFromCart($cartKey);
        echo json_encode([
            'success' => true,
            'cart_count' => getCartCount(),
            'cart_subtotal' => formatPrice(getCartSubtotal()),
            'discount' => formatPrice(getDiscountAmount()),
            'grand_total' => formatPrice(getCartGrandTotal())
        ]);
        exit;
    }

    if ($action === 'toggle_wishlist') {
        $pId = (int)$_POST['product_id'];
        $added = toggleWishlist($pId);
        echo json_encode([
            'success' => true,
            'added' => $added,
            'wishlist_count' => count($_SESSION['wishlist']),
            'message' => $added ? 'Added to your Wishlist!' : 'Removed from Wishlist'
        ]);
        exit;
    }

    if ($action === 'apply_promo') {
        $code = $_POST['code'];
        $result = applyPromoCode($code);
        $result['discount'] = formatPrice(getDiscountAmount());
        $result['grand_total'] = formatPrice(getCartGrandTotal());
        echo json_encode($result);
        exit;
    }
}
