<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

// Get all orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - OceanWear</title>
    <link rel="stylesheet" href="/884/css/style.css">
    <link rel="stylesheet" href="/884/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="main-content">
        <div class="container">
            <div class="orders-header">
                <h1 class="page-title animate-fade-in">My Orders</h1>
                <nav class="breadcrumb animate-slide-up">
                    <a href="/884/index.php">Home</a>
                    <span>/</span>
                    <a href="/884/user/dashboard.php">Dashboard</a>
                    <span>/</span>
                    <span>Orders</span>
                </nav>
            </div>

            <?php if ($orders): ?>
            <div class="orders-list">
                <?php foreach($orders as $index => $order): ?>
                <div class="order-card animate-slide-up" style="animation-delay: <?php echo $index * 0.1; ?>s;">
                    <div class="order-header">
                        <div class="order-info">
                            <h3>Order #<?php echo htmlspecialchars($order['order_number']); ?></h3>
                            <p class="order-date">
                                <i class="fas fa-calendar"></i>
                                Placed on <?php echo date('M j, Y', strtotime($order['created_at'])); ?>
                            </p>
                        </div>
                        <div class="order-status-badge">
                            <span class="status <?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="order-details">
                        <div class="order-amount">
                            <span class="amount">Rs. <?php echo number_format($order['total_amount'], 2); ?></span>
                            <span class="payment-method"><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></span>
                        </div>
                        
                        <div class="order-actions">
                            <button class="btn btn-outline btn-sm" onclick="viewOrderDetails(<?php echo $order['id']; ?>)">
                                View Details
                            </button>
                            <?php if ($order['status'] === 'delivered'): ?>
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-redo"></i> Reorder
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Order Progress -->
                    <div class="order-progress">
                        <div class="progress-steps">
                            <div class="progress-step <?php echo in_array($order['status'], ['processing', 'shipped', 'delivered']) ? 'completed' : ''; ?>">
                                <i class="fas fa-clock"></i>
                                <span>Processing</span>
                            </div>
                            <div class="progress-step <?php echo in_array($order['status'], ['shipped', 'delivered']) ? 'completed' : ''; ?>">
                                <i class="fas fa-truck"></i>
                                <span>Shipped</span>
                            </div>
                            <div class="progress-step <?php echo $order['status'] === 'delivered' ? 'completed' : ''; ?>">
                                <i class="fas fa-check-circle"></i>
                                <span>Delivered</span>
                            </div>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php 
                                echo $order['status'] === 'processing' ? '33%' : 
                                     ($order['status'] === 'shipped' ? '66%' : 
                                     ($order['status'] === 'delivered' ? '100%' : '0%')); 
                            %>;">
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="no-orders">
                <i class="fas fa-shopping-bag"></i>
                <h3>No orders found</h3>
                <p>You haven't placed any orders yet</p>
                <a href="/884/products/index.php" class="btn btn-primary">Start Shopping</a>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

    <script src="/884/js/main.js"></script>

    <style>
    .main-content {
        margin-top: 80px;
        padding: 2rem 0;
    }

    .orders-header {
        margin-bottom: 3rem;
    }

    .breadcrumb {
        margin-top: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--gray-600);
    }

    .breadcrumb a {
        color: var(--accent-color);
        text-decoration: none;
    }

    .order-card {
        background: var(--white);
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 2rem;
        margin-bottom: 2rem;
        transition: var(--transition);
    }

    .order-card:hover {
        box-shadow: 0 8px 25px rgba(13, 27, 42, 0.1);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1.5rem;
    }

    .order-info h3 {
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }

    .order-date {
        color: var(--gray-600);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .order-details {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .amount {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--accent-color);
        display: block;
    }

    .payment-method {
        color: var(--gray-600);
        font-size: 0.9rem;
    }

    .order-actions {
        display: flex;
        gap: 1rem;
    }

    .btn-sm {
        padding: 8px 16px;
        font-size: 0.9rem;
    }

    .order-progress {
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid var(--gray-200);
    }

    .progress-steps {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
        position: relative;
    }

    .progress-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        color: var(--gray-400);
        transition: var(--transition);
    }

    .progress-step.completed {
        color: var(--accent-color);
    }

    .progress-step i {
        font-size: 1.5rem;
    }

    .progress-step span {
        font-size: 0.9rem;
        font-weight: 500;
    }

    .progress-bar {
        height: 4px;
        background: var(--gray-200);
        border-radius: 2px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(135deg, var(--accent-color), var(--light-blue));
        border-radius: 2px;
        transition: width 0.8s ease-out;
    }

    .no-orders {
        text-align: center;
        padding: 4rem;
        color: var(--gray-600);
    }

    .no-orders i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.3;
    }

    @media (max-width: 768px) {
        .order-header,
        .order-details {
            flex-direction: column;
            gap: 1rem;
            align-items: flex-start;
        }

        .order-actions {
            width: 100%;
        }

        .progress-steps {
            flex-direction: column;
            gap: 1rem;
        }

        .progress-bar {
            display: none;
        }
    }
    </style>
</body>
</html>