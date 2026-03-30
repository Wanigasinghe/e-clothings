<?php
session_start();
include 'config/database.php';

// Get featured products
$stmt = $pdo->prepare("SELECT * FROM products WHERE featured = 1 LIMIT 6");
$stmt->execute();
$featured_products = $stmt->fetchAll();

// Get categories
$stmt = $pdo->prepare("SELECT DISTINCT category FROM products");
$stmt->execute();
$categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OceanWear - Premium Clothing Store</title>
    <link rel="stylesheet" href="/884/css/style.css">
    <link rel="stylesheet" href="/884/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-background">
            <div class="wave-animation"></div>
    </div>
        </div>
        <div class="hero-content">
            <div class="container">
                <h1 class="hero-title animate-fade-in">Dive into Style</h1>
                <p class="hero-subtitle animate-slide-up">Discover premium clothing that flows with your lifestyle</p>
                <a href="/884/products/index.php" class="btn btn-primary animate-bounce">Shop Collection</a>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories section-padding">
        <div class="container">
            <h2 class="section-title">Shop by Category</h2>
            <div class="categories-grid">
                <?php foreach($categories as $category): ?>
                <div class="category-card">
                    <div class="category-image">
                        <img src="https://images.pexels.com/photos/996329/pexels-photo-996329.jpeg" alt="<?php echo htmlspecialchars($category['category']); ?>">
                    </div>
                    <h3><?php echo htmlspecialchars($category['category']); ?></h3>
                    <a href="/884/products/index.php?category=<?php echo urlencode($category['category']); ?>" class="btn btn-outline">Shop Now</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-products section-padding bg-light">
        <div class="container">
            <h2 class="section-title">Featured Products</h2>
            <div class="products-grid">
                <?php foreach($featured_products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="product-overlay">
                            <button class="btn btn-primary add-to-cart" data-product-id="<?php echo $product['id']; ?>">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-price">Rs. <?php echo number_format($product['price'], 2); ?></p>
                        <div class="product-rating">
                            <span class="stars">★★★★★</span>
                            <span class="rating-count">(42)</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter section-padding">
        <div class="container">
            <div class="newsletter-content">
                <h2>Stay Updated</h2>
                <p>Get the latest fashion trends and exclusive offers</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Enter your email" required>
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </form>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="/884/js/main.js"></script>
</body>
</html>