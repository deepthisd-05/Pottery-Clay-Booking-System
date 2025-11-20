<?php
require_once 'config/database.php';
require_once 'config/session.php';

$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 6");
$featured_products = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Premium Pottery Clay</h1>
            <p class="hero-subtitle">Discover the finest clay for your artistic creations</p>
            <a href="products.php" class="btn btn-primary btn-large">Shop Now</a>
        </div>
    </div>
</div>

<div class="container">
    <section class="featured-section">
        <h2 class="section-title">Featured Products</h2>
        <p class="section-subtitle">Handpicked clay selections for passionate potters</p>
        
        <div class="product-grid">
            <?php foreach ($featured_products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="/images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php if ($product['stock'] < 20): ?>
                            <span class="badge badge-low-stock">Low Stock</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 80)) . '...'; ?></p>
                        <div class="product-footer">
                            <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                            <a href="products.php?id=<?php echo $product['id']; ?>" class="btn btn-secondary">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    
    <section class="features">
        <div class="feature-grid">
            <div class="feature-item">
                <div class="feature-icon">🎨</div>
                <h3>Premium Quality</h3>
                <p>Carefully sourced clay for professional results</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🚚</div>
                <h3>Fast Delivery</h3>
                <p>Quick shipping to get you creating sooner</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">💡</div>
                <h3>Expert Support</h3>
                <p>Guidance from experienced pottery professionals</p>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
