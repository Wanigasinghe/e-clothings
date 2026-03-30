<?php
session_start();
include '../config/database.php';

$cart_items = [];
$total = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($product_ids);
    $products = [];
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $product) {
        $products[$product['id']] = $product;
    }
    
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        if (isset($products[$product_id])) {
            $product = $products[$product_id];
            $cart_items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $product['price'] * $quantity
            ];
            $total += $product['price'] * $quantity;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - OceanWear</title>
    <link rel="stylesheet" href="/884/css/style.css">
    <link rel="stylesheet" href="/884/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="main-content">
        <div class="container">
            <div class="cart-header">
                <h1 class="page-title animate-fade-in">Shopping Cart</h1>
                <p class="page-subtitle animate-slide-up">Review your items before checkout</p>
            </div>

            <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h3>Your cart is empty</h3>
                <p>Add some products to get started</p>
                <a href="/884/products/index.php" class="btn btn-primary">Continue Shopping</a>
            </div>
            <?php else: ?>
            <div class="cart-content">
                <div class="cart-items">
                    <?php foreach($cart_items as $index => $item): ?>
                    <div class="cart-item animate-slide-up" data-product-id="<?php echo $item['product']['id']; ?>">
                        <div class="item-image">
                            <img src="<?php echo htmlspecialchars($item['product']['image_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['product']['name']); ?>">
                        </div>
                        
                        <div class="item-details">
                            <h3><?php echo htmlspecialchars($item['product']['name']); ?></h3>
                            <p class="item-category"><?php echo htmlspecialchars($item['product']['category']); ?></p>
                            <p class="item-price">Rs. <?php echo number_format($item['product']['price'], 2); ?></p>
                        </div>
                        
                        <div class="item-quantity">
                            <div class="quantity-controls">
                                <button type="button" class="qty-btn" onclick="updateCartQuantity(<?php echo $item['product']['id']; ?>, -1)">-</button>
                                <span class="quantity"><?php echo $item['quantity']; ?></span>
                                <button type="button" class="qty-btn" onclick="updateCartQuantity(<?php echo $item['product']['id']; ?>, 1)">+</button>
                            </div>
                        </div>
                        
                        <div class="item-subtotal">
                            <span class="subtotal">Rs. <?php echo number_format($item['subtotal'], 2); ?></span>
                        </div>
                        
                        <div class="item-actions">
                            <button class="remove-item" onclick="removeFromCart(<?php echo $item['product']['id']; ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <div class="summary-card">
                        <h3>Order Summary</h3>
                        
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span>Rs. <?php echo number_format($total, 2); ?></span>
                        </div>
                        
                        <div class="summary-row">
                            <span>Shipping:</span>
                            <span><?php echo $total >= 999 ? 'Free' : 'Rs. 50.00'; ?></span>
                        </div>
                        
                        <div class="summary-row">
                            <span>Tax:</span>
                            <span>Rs. <?php echo number_format($total * 0.18, 2); ?></span>
                        </div>
                        
                        <div class="summary-total">
                            <span>Total:</span>
                            <span>Rs. <?php echo number_format($total + ($total >= 999 ? 0 : 50) + ($total * 0.18), 2); ?></span>
                        </div>
                        
                        <div class="summary-actions">
                            <a href="/884/checkout/index.php" class="btn btn-primary btn-full">Proceed to Checkout</a>
                            <a href="/884/products/index.php" class="btn btn-outline btn-full">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

    <script src="../js/main.js"></script>
    <script src="../js/cart.js"></script>

    <style>
    .main-content {
        margin-top: 80px;
        padding-top: 4rem;
    }

    .cart-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .empty-cart {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--gray-600);
    }

    .empty-cart i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.3;
    }

    .cart-content {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 3rem;
    }

    .cart-item {
        display: grid;
        grid-template-columns: 120px 1fr auto auto auto;
        gap: 1.5rem;
        align-items: center;
        padding: 1.5rem;
        background: var(--white);
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        margin-bottom: 1rem;
        transition: var(--transition);
    }

    .cart-item:hover {
        box-shadow: 0 8px 25px rgba(13, 27, 42, 0.1);
    }

    .item-image img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 8px;
    }

    .item-details h3 {
        margin-bottom: 0.5rem;
        color: var(--primary-color);
    }

    .item-category {
        color: var(--gray-600);
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .item-price {
        font-weight: 600;
        color: var(--accent-color);
    }

    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .qty-btn {
        width: 32px;
        height: 32px;
        border: 1px solid var(--gray-300);
        background: var(--white);
        border-radius: 6px;
        cursor: pointer;
        transition: var(--transition);
    }

    .qty-btn:hover {
        background: var(--gray-100);
    }

    .quantity {
        font-weight: 600;
        min-width: 40px;
        text-align: center;
    }

    .item-subtotal {
        text-align: right;
    }

    .subtotal {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--primary-color);
    }

    .remove-item {
        background: none;
        border: none;
        color: var(--danger);
        cursor: pointer;
        padding: 8px;
        border-radius: 6px;
        transition: var(--transition);
    }

    .remove-item:hover {
        background: rgba(220, 53, 69, 0.1);
    }

    .summary-card {
        background: var(--white);
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 2rem;
        position: sticky;
        top: 100px;
    }

    .summary-card h3 {
        margin-bottom: 1.5rem;
        color: var(--primary-color);
        border-bottom: 2px solid var(--gray-200);
        padding-bottom: 1rem;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
        color: var(--gray-600);
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--primary-color);
        padding-top: 1rem;
        margin-top: 1rem;
        border-top: 2px solid var(--gray-200);
    }

    .summary-actions {
        margin-top: 2rem;
    }

    .btn-full {
        width: 100%;
        margin-bottom: 1rem;
    }

    @media (max-width: 768px) {
        .cart-content {
            grid-template-columns: 1fr;
        }

        .cart-item {
            grid-template-columns: 80px 1fr auto;
            gap: 1rem;
        }

        .item-quantity,
        .item-subtotal {
            grid-column: 2 / -1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
        }

        .item-actions {
            grid-column: -1;
            grid-row: 1;
        }
    }
    </style>
</body>
</html>