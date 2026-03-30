<?php
session_start();
include '../config/database.php';

$order_number = $_GET['order'] ?? '';

if ($order_number) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ? AND user_id = ?");
    $stmt->execute([$order_number, $_SESSION['user_id']]);
    $order = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - OceanWear</title>
    <link rel="stylesheet" href="/884/css/style.css">
    <link rel="stylesheet" href="/884//animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="main-content">
        <div class="container">
            <div class="success-page">
                <div class="success-icon animate-scale-in">
                    <i class="fas fa-check-circle"></i>
                </div>
                
                <h1 class="success-title animate-fade-in">Order Confirmed!</h1>
                <p class="success-subtitle animate-slide-up">Thank you for your purchase. Your order has been successfully placed.</p>
                
                <?php if ($order): ?>
                <div class="order-details animate-slide-up">
                    <div class="detail-card">
                        <h3>Order Details</h3>
                        <div class="detail-row">
                            <span>Order Number:</span>
                            <span class="order-number"><?php echo htmlspecialchars($order['order_number']); ?></span>
                        </div>
                        <div class="detail-row">
                            <span>Total Amount:</span>
                            <span class="total-amount">Rs. <?php echo number_format($order['total_amount'], 2); ?></span>
                        </div>
                        <div class="detail-row">
                            <span>Payment Method:</span>
                            <span><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></span>
                        </div>
                        <div class="detail-row">
                            <span>Order Status:</span>
                            <span class="status processing">Processing</span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="success-actions animate-slide-up">
                    <a href="/884/user/orders.php" class="btn btn-primary">View Order History</a>
                    <a href="/884/products/index.php" class="btn btn-outline">Continue Shopping</a>
                </div>
                
                <div class="delivery-info animate-slide-up">
                    <div class="info-item">
                        <i class="fas fa-truck"></i>
                        <div>
                            <h4>Free Delivery</h4>
                            <p>Expected delivery in 3-5 business days</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-shield-alt"></i>
                        <div>
                            <h4>Secure Payment</h4>
                            <p>Your payment information is protected</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-undo-alt"></i>
                        <div>
                            <h4>Easy Returns</h4>
                            <p>30-day hassle-free return policy</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

    <style>
    .main-content {
        margin-top: 80px;
        padding: 4rem 0;
    }

    .success-page {
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
    }

    .success-icon {
        font-size: 5rem;
        color: var(--success);
        margin-bottom: 2rem;
    }

    .success-title {
        font-size: 3rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }

    .success-subtitle {
        font-size: 1.2rem;
        color: var(--gray-600);
        margin-bottom: 3rem;
    }

    .order-details {
        margin: 3rem 0;
    }

    .detail-card {
        background: var(--white);
        padding: 2rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        text-align: left;
        max-width: 500px;
        margin: 0 auto;
    }

    .detail-card h3 {
        margin-bottom: 1.5rem;
        color: var(--primary-color);
        text-align: center;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--gray-200);
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .order-number {
        font-weight: 600;
        color: var(--accent-color);
    }

    .total-amount {
        font-weight: 700;
        color: var(--primary-color);
        font-size: 1.2rem;
    }

    .status {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .status.processing {
        background: rgba(255, 193, 7, 0.2);
        color: var(--warning);
    }

    .success-actions {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin: 3rem 0;
    }

    .delivery-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-top: 4rem;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.5rem;
        background: var(--white);
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }

    .info-item i {
        font-size: 2rem;
        color: var(--accent-color);
    }

    .info-item h4 {
        margin-bottom: 0.25rem;
        color: var(--primary-color);
    }

    .info-item p {
        color: var(--gray-600);
        font-size: 0.9rem;
    }

    @media (max-width: 768px) {
        .success-actions {
            flex-direction: column;
            align-items: center;
        }

        .success-title {
            font-size: 2rem;
        }

        .delivery-info {
            grid-template-columns: 1fr;
        }
    }
    </style>
</body>
</html>