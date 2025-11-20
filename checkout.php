<?php
require_once 'config/database.php';
require_once 'config/session.php';

requireLogin();

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header('Location: /cart.php');
    exit();
}

$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    if (empty($name) || empty($email) || empty($phone) || empty($address)) {
        $error = 'All fields are required.';
    } else {
        try {
            $pdo->beginTransaction();
            
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, customer_name, customer_email, customer_phone, customer_address, status) VALUES (?, ?, ?, ?, ?, ?, 'confirmed')");
            $stmt->execute([$_SESSION['user_id'], $total, $name, $email, $phone, $address]);
            $order_id = $pdo->lastInsertId();
            
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($cart as $item) {
                $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
            }
            
            $pdo->commit();
            
            $_SESSION['cart'] = [];
            $success = true;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Order processing failed. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<div class="container">
    <?php if ($success): ?>
        <div class="success-page">
            <div class="success-icon">✓</div>
            <h1>Order Confirmed!</h1>
            <p>Thank you for your order. We'll process it shortly and send you a confirmation email.</p>
            <div class="success-actions">
                <a href="index.php" class="btn btn-primary">Continue Shopping</a>
                <a href="products.php" class="btn btn-secondary">Browse Products</a>
            </div>
        </div>
    <?php else: ?>
        <div class="page-header">
            <h1>Checkout</h1>
            <p>Complete your order</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <div class="checkout-container">
            <div class="checkout-form-section">
                <h2>Shipping Information</h2>
                <form method="POST" class="checkout-form">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" required value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Shipping Address</label>
                        <textarea id="address" name="address" rows="4" required><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-large">Place Order</button>
                </form>
            </div>
            
            <div class="checkout-summary">
                <h2>Order Summary</h2>
                <div class="summary-items">
                    <?php foreach ($cart as $item): ?>
                        <div class="summary-item">
                            <span><?php echo htmlspecialchars($item['name']); ?> x<?php echo $item['quantity']; ?></span>
                            <span>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="summary-total">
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
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
