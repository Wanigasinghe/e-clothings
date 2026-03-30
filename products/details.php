<?php
session_start();
include '../config/database.php';

$product_id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: /884/index.php');
    exit;
}

// Get related products
$stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4");
$stmt->execute([$product['category'], $product_id]);
$related_products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - OceanWear</title>
    <link rel="stylesheet" href="/884/css/style.css">
    <link rel="stylesheet" href="/884/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="main-content">
        <div class="container">
            <nav class="breadcrumb">
                <a href="/884/index.php">Home</a>
                <span>/</span>
                <a href="/884/products/index.php">Products</a>
                <span>/</span>
                <a href="/884/products/index.php?category=<?php echo urlencode($product['category']); ?>"><?php echo htmlspecialchars($product['category']); ?></a>
                <span>/</span>
                <span><?php echo htmlspecialchars($product['name']); ?></span>
            </nav>

            <div class="product-details">
                <div class="product-images">
                    <div class="main-image">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             id="main-product-image">
                    </div>
                </div>

                <div class="product-info-detailed">
                    <h1 class="product-title animate-fade-in"><?php echo htmlspecialchars($product['name']); ?></h1>
                    <div class="product-rating animate-slide-up">
                        <span class="stars">★★★★★</span>
                        <span class="rating-count">(<?php echo rand(20, 100); ?> reviews)</span>
                    </div>
                    
                    <div class="product-price-detailed animate-slide-up">
                        <span class="current-price">Rs. <?php echo number_format($product['price'], 2); ?></span>
                        <span class="original-price">Rs. <?php echo number_format($product['price'] * 1.3, 2); ?></span>
                        <span class="discount">23% OFF</span>
                    </div>

                    <div class="product-description animate-slide-up">
                        <h3>Description</h3>
                        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    </div>

                    <div class="product-options animate-slide-up">
                        <div class="size-selector">
                            <h4>Size</h4>
                            <div class="size-options">
                                <label class="size-option">
                                    <input type="radio" name="size" value="S" checked>
                                    <span>S</span>
                                </label>
                                <label class="size-option">
                                    <input type="radio" name="size" value="M">
                                    <span>M</span>
                                </label>
                                <label class="size-option">
                                    <input type="radio" name="size" value="L">
                                    <span>L</span>
                                </label>
                                <label class="size-option">
                                    <input type="radio" name="size" value="XL">
                                    <span>XL</span>
                                </label>
                            </div>
                        </div>

                        <div class="quantity-selector">
                            <h4>Quantity</h4>
                            <div class="quantity-controls">
                                <button type="button" class="qty-btn" onclick="changeQuantity(-1)">-</button>
                                <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                                <button type="button" class="qty-btn" onclick="changeQuantity(1)">+</button>
                            </div>
                        </div>
                    </div>

                    <div class="product-actions animate-slide-up">
                        <button class="btn btn-primary btn-large add-to-cart" data-product-id="<?php echo $product['id']; ?>">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                        <button class="btn btn-outline btn-large">
                            <i class="fas fa-heart"></i> Add to Wishlist
                        </button>
                    </div>

                    <div class="product-features animate-slide-up">
                        <div class="feature">
                            <i class="fas fa-shipping-fast"></i>
                            <span>Free Shipping on orders over Rs. 999</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-undo-alt"></i>
                            <span>30-day return policy</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-shield-alt"></i>
                            <span>Secure payment guaranteed</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <?php if($related_products): ?>
            <section class="related-products section-padding">
                <h2 class="section-title">You May Also Like</h2>
                <div class="products-grid">
                    <?php foreach($related_products as $related): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="<?php echo htmlspecialchars($related['image_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($related['name']); ?>">
                            <div class="product-overlay">
                                <a href="/884/products/details.php?id=<?php echo $related['id']; ?>" class="btn btn-outline">View Details</a>
                                <button class="btn btn-primary add-to-cart" data-product-id="<?php echo $related['id']; ?>">
                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($related['name']); ?></h3>
                            <p class="product-price">Rs. <?php echo number_format($related['price'], 2); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

    <script src="/884/js/main.js"></script>
    <script>
        function changeQuantity(change) {
            const quantityInput = document.getElementById('quantity');
            const currentValue = parseInt(quantityInput.value);
            const newValue = currentValue + change;
            const max = parseInt(quantityInput.max);
            
            if (newValue >= 1 && newValue <= max) {
                quantityInput.value = newValue;
            }
        }

        function applyFilters() {
            const category = document.getElementById('category-filter').value;
            const sort = document.getElementById('sort-filter').value;
            const order = document.getElementById('order-filter').value;
            
            const params = new URLSearchParams();
            if (category) params.set('category', category);
            if (sort) params.set('sort', sort);
            if (order) params.set('order', order);
            
            window.location.href = '/884/products/index.php?' + params.toString();
        }
    </script>

    <style>
    .main-content {
        margin-top: 80px;
    }

    .products-hero {
        background: linear-gradient(135deg, var(--accent-color), var(--light-blue));
        color: var(--white);
        padding: 3rem 0;
        text-align: center;
    }

    .breadcrumb {
        padding: 2rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--gray-600);
    }

    .breadcrumb a {
        color: var(--accent-color);
        text-decoration: none;
    }

    .breadcrumb a:hover {
        text-decoration: underline;
    }

    .product-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        margin-bottom: 4rem;
    }

    .main-image img {
        width: 100%;
        height: 500px;
        object-fit: cover;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }

    .product-title {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        color: var(--primary-color);
    }

    .product-price-detailed {
        margin: 2rem 0;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .current-price {
        font-size: 2rem;
        font-weight: 700;
        color: var(--accent-color);
    }

    .original-price {
        font-size: 1.2rem;
        color: var(--gray-600);
        text-decoration: line-through;
    }

    .discount {
        background: var(--success);
        color: var(--white);
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .product-description {
        margin: 2rem 0;
    }

    .product-description p {
        color: var(--gray-600);
        line-height: 1.8;
    }

    .product-options {
        margin: 2rem 0;
    }

    .size-options {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
    }

    .size-option {
        position: relative;
        cursor: pointer;
    }

    .size-option input {
        display: none;
    }

    .size-option span {
        display: block;
        padding: 12px 16px;
        border: 2px solid var(--gray-300);
        border-radius: 8px;
        text-align: center;
        font-weight: 500;
        transition: var(--transition);
    }

    .size-option input:checked + span {
        border-color: var(--accent-color);
        background: var(--accent-color);
        color: var(--white);
    }

    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .qty-btn {
        width: 40px;
        height: 40px;
        border: 1px solid var(--gray-300);
        background: var(--white);
        border-radius: 8px;
        cursor: pointer;
        font-size: 1.2rem;
        transition: var(--transition);
    }

    .qty-btn:hover {
        background: var(--gray-100);
    }

    #quantity {
        width: 80px;
        text-align: center;
        border: 1px solid var(--gray-300);
        padding: 10px;
        border-radius: 8px;
    }

    .product-actions {
        display: flex;
        gap: 1rem;
        margin: 2rem 0;
    }

    .btn-large {
        padding: 16px 32px;
        font-size: 1.1rem;
    }

    .product-features {
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid var(--gray-200);
    }

    .feature {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
        color: var(--gray-600);
    }

    .feature i {
        color: var(--accent-color);
        font-size: 1.2rem;
    }

    .filters-bar {
        background: var(--white);
        padding: 1.5rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        margin-bottom: 2rem;
    }

    @media (max-width: 768px) {
        .product-details {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .product-actions {
            flex-direction: column;
        }

        .size-options {
            flex-wrap: wrap;
        }
    }
    </style>
</body>
</html>