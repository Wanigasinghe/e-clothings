<?php
session_start();
include '../config/database.php';

// Redirect if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: /884/cart/index.php');
    exit;
}

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: /884/auth/login.php');
    exit;
}

// Calculate cart total
$cart_items = [];
$total = 0;

$product_ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($product_ids), '?'));

$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($product_ids);
$products = $stmt->fetchAll();

foreach ($products as $product) {
    $quantity = $_SESSION['cart'][$product['id']];
    $cart_items[] = [
        'product' => $product,
        'quantity' => $quantity,
        'subtotal' => $product['price'] * $quantity
    ];
    $total += $product['price'] * $quantity;
}

$shipping = $total >= 999 ? 0 : 50;
$tax = $total * 0.18;
$grand_total = $total + $shipping + $tax;

// Get user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - OceanWear</title>
    <link rel="stylesheet" href="/884/css/style.css">
    <link rel="stylesheet" href="/884/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="main-content">
        <div class="container">
            <div class="checkout-header">
                <h1 class="page-title animate-fade-in">Checkout</h1>
                <div class="checkout-steps animate-slide-up">
                    <div class="step active">
                        <span class="step-number">1</span>
                        <span class="step-title">Shipping</span>
                    </div>
                    <div class="step">
                        <span class="step-number">2</span>
                        <span class="step-title">Payment</span>
                    </div>
                    <div class="step">
                        <span class="step-number">3</span>
                        <span class="step-title">Review</span>
                    </div>
                </div>
            </div>

            <form action="process.php" method="POST" class="checkout-form">
                <div class="checkout-content">
                    <div class="checkout-main">
                        <!-- Shipping Information -->
                        <div class="checkout-section animate-slide-left">
                            <h2>Shipping Information</h2>
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="first_name">First Name</label>
                                    <input type="text" id="first_name" name="first_name" class="form-control" 
                                           value="<?php echo htmlspecialchars(explode(' ', $user['name'])[0] ?? ''); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="last_name">Last Name</label>
                                    <input type="text" id="last_name" name="last_name" class="form-control" 
                                           value="<?php echo htmlspecialchars(explode(' ', $user['name'], 2)[1] ?? ''); ?>" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="address">Street Address</label>
                                <input type="text" id="address" name="address" class="form-control" required>
                            </div>
                            
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="city">City</label>
                                    <input type="text" id="city" name="city" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="state">State</label>
                                    <input type="text" id="state" name="state" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="zipcode">ZIP Code</label>
                                    <input type="text" id="zipcode" name="zipcode" class="form-control" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="form-control" required>
                            </div>
                        </div>

                        <!-- Payment Information -->
                        <div class="checkout-section animate-slide-left">
                            <h2>Payment Information</h2>
                            <div class="payment-methods">
                                <label class="payment-method">
                                    <input type="radio" name="payment_method" value="credit_card" checked>
                                    <div class="method-card">
                                        <i class="fas fa-credit-card"></i>
                                        <span>Credit/Debit Card</span>
                                    </div>
                                </label>
                                <label class="payment-method">
                                    <input type="radio" name="payment_method" value="paypal">
                                    <div class="method-card">
                                        <i class="fab fa-paypal"></i>
                                        <span>PayPal</span>
                                    </div>
                                </label>
                                <label class="payment-method">
                                    <input type="radio" name="payment_method" value="cod">
                                    <div class="method-card">
                                        <i class="fas fa-money-bill-wave"></i>
                                        <span>Cash on Delivery</span>
                                    </div>
                                </label>
                            </div>
                            
                            <div class="card-details" id="card-details">
                                <div class="form-group">
                                    <label for="card_number">Card Number</label>
                                    <input type="text" id="card_number" name="card_number" class="form-control" 
                                           placeholder="1234 5678 9012 3456" maxlength="19">
                                </div>
                                
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label for="expiry">Expiry Date</label>
                                        <input type="text" id="expiry" name="expiry" class="form-control" 
                                               placeholder="MM/YY" maxlength="5">
                                    </div>
                                    <div class="form-group">
                                        <label for="cvv">CVV</label>
                                        <input type="text" id="cvv" name="cvv" class="form-control" 
                                               placeholder="123" maxlength="4">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="card_name">Name on Card</label>
                                    <input type="text" id="card_name" name="card_name" class="form-control" 
                                           value="<?php echo htmlspecialchars($user['name']); ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="checkout-sidebar animate-slide-right">
                        <div class="order-summary">
                            <h3>Order Summary</h3>
                            
                            <div class="order-items">
                                <?php foreach($cart_items as $item): ?>
                                <div class="order-item">
                                    <img src="<?php echo htmlspecialchars($item['product']['image_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['product']['name']); ?>">
                                    <div class="item-info">
                                        <h4><?php echo htmlspecialchars($item['product']['name']); ?></h4>
                                        <p>Qty: <?php echo $item['quantity']; ?></p>
                                    </div>
                                    <span class="item-price">Rs. <?php echo number_format($item['subtotal'], 2); ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="order-totals">
                                <div class="total-row">
                                    <span>Subtotal:</span>
                                    <span>Rs. <?php echo number_format($total, 2); ?></span>
                                </div>
                                <div class="total-row">
                                    <span>Shipping:</span>
                                    <span><?php echo $shipping > 0 ? 'Rs. ' . number_format($shipping, 2) : 'Free'; ?></span>
                                </div>
                                <div class="total-row">
                                    <span>Tax (18%):</span>
                                    <span>Rs. <?php echo number_format($tax, 2); ?></span>
                                </div>
                                <div class="total-final">
                                    <span>Total:</span>
                                    <span>Rs. <?php echo number_format($grand_total, 2); ?></span>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-full">Place Order</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

    <script src="/884/js/main.js"></script>
    <script>
        // Payment method toggle
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const cardDetails = document.getElementById('card-details');
                if (this.value === 'credit_card') {
                    cardDetails.style.display = 'block';
                    cardDetails.querySelectorAll('input').forEach(input => input.required = true);
                } else {
                    cardDetails.style.display = 'none';
                    cardDetails.querySelectorAll('input').forEach(input => input.required = false);
                }
            });
        });

        // Card number formatting
        document.getElementById('card_number').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '').replace(/[^0-9]/gi, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formattedValue;
        });

        // Expiry date formatting
        document.getElementById('expiry').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });
    </script>

    <style>
    .main-content {
        margin-top: 80px;
        padding-top: 2rem;
    }

    .checkout-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .checkout-steps {
        display: flex;
        justify-content: center;
        gap: 2rem;
        margin-top: 2rem;
    }

    .step {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--gray-600);
    }

    .step.active {
        color: var(--accent-color);
    }

    .step-number {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: var(--gray-300);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }

    .step.active .step-number {
        background: var(--accent-color);
        color: var(--white);
    }

    .checkout-content {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 3rem;
    }

    .checkout-section {
        background: var(--white);
        padding: 2rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        margin-bottom: 2rem;
    }

    .checkout-section h2 {
        margin-bottom: 2rem;
        color: var(--primary-color);
        border-bottom: 2px solid var(--gray-200);
        padding-bottom: 1rem;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .payment-methods {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .payment-method {
        flex: 1;
        cursor: pointer;
    }

    .payment-method input {
        display: none;
    }

    .method-card {
        padding: 1.5rem;
        border: 2px solid var(--gray-300);
        border-radius: var(--border-radius);
        text-align: center;
        transition: var(--transition);
    }

    .payment-method input:checked + .method-card {
        border-color: var(--accent-color);
        background: rgba(65, 90, 119, 0.1);
    }

    .method-card i {
        font-size: 2rem;
        margin-bottom: 0.5rem;
        color: var(--accent-color);
    }

    .card-details {
        border-top: 1px solid var(--gray-200);
        padding-top: 2rem;
        margin-top: 2rem;
    }

    .order-summary {
        background: var(--white);
        padding: 2rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        position: sticky;
        top: 100px;
    }

    .order-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 0;
        border-bottom: 1px solid var(--gray-200);
    }

    .order-item img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
    }

    .item-info {
        flex: 1;
    }

    .item-info h4 {
        margin-bottom: 0.25rem;
        font-size: 1rem;
    }

    .item-info p {
        color: var(--gray-600);
        font-size: 0.9rem;
    }

    .item-price {
        font-weight: 600;
        color: var(--primary-color);
    }

    .order-totals {
        padding-top: 1rem;
        margin-top: 1rem;
        border-top: 1px solid var(--gray-200);
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
        color: var(--gray-600);
    }

    .total-final {
        display: flex;
        justify-content: space-between;
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--primary-color);
        padding-top: 1rem;
        margin-top: 1rem;
        border-top: 2px solid var(--gray-200);
    }

    @media (max-width: 768px) {
        .checkout-content {
            grid-template-columns: 1fr;
        }

        .payment-methods {
            flex-direction: column;
        }

        .checkout-steps {
            flex-direction: column;
            gap: 1rem;
        }
    }
    </style>
</body>
</html>