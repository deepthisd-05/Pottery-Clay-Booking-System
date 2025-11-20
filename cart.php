<?php
require_once 'config/database.php';
require_once 'config/session.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_cart'])) {
        $quantities = $_POST['quantity'] ?? [];
        foreach ($_SESSION['cart'] as $key => &$item) {
            if (isset($quantities[$item['id']])) {
                $new_qty = (int)$quantities[$item['id']];
                if ($new_qty > 0) {
                    $item['quantity'] = $new_qty;
                } else {
                    unset($_SESSION['cart'][$key]);
                }
            }
        }
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    
    if (isset($_POST['remove_item'])) {
        $remove_id = (int)$_POST['remove_item'];
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $remove_id) {
                unset($_SESSION['cart'][$key]);
                break;
            }
        }
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    
    header('Location: /cart.php');
    exit();
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

include 'includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1>Shopping Cart</h1>
        <p>Review your selected pottery clay products</p>
    </div>
    
    <?php if (empty($cart)): ?>
        <div class="empty-cart">
            <div class="empty-cart-icon">🛒</div>
            <h2>Your cart is empty</h2>
            <p>Browse our products and add items to your cart</p>
            <a href="products.php" class="btn btn-primary">Start Shopping</a>
        </div>
    <?php else: ?>
        <form method="POST" class="cart-form">
            <div class="cart-items">
                <?php foreach ($cart as $item): ?>
                    <div class="cart-item">
                        <img src="/images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="cart-item-image">
                        <div class="cart-item-details">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="cart-item-price">$<?php echo number_format($item['price'], 2); ?> each</p>
                        </div>
                        <div class="cart-item-quantity">
                            <label>Quantity:</label>
                            <input type="number" name="quantity[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" class="quantity-input">
                        </div>
                        <div class="cart-item-total">
                            <strong>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></strong>
                        </div>
                        <div class="cart-item-remove">
                            <button type="submit" name="remove_item" value="<?php echo $item['id']; ?>" class="btn btn-danger btn-sm">Remove</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="cart-summary">
                <div class="cart-total">
                    <h3>Order Summary</h3>
                    <div class="total-row">
                        <span>Subtotal:</span>
                        <strong>$<?php echo number_format($total, 2); ?></strong>
                    </div>
                    <div class="total-row">
                        <span>Shipping:</span>
                        <strong>FREE</strong>
                    </div>
                    <div class="total-row total-final">
                        <span>Total:</span>
                        <strong>$<?php echo number_format($total, 2); ?></strong>
                    </div>
                </div>
                
                <div class="cart-actions">
                    <button type="submit" name="update_cart" class="btn btn-secondary">Update Cart</button>
                    <a href="checkout.php" class="btn btn-primary btn-large">Proceed to Checkout</a>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
