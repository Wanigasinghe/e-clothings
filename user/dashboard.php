<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

// Get user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Get recent orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$_SESSION['user_id']]);
$recent_orders = $stmt->fetchAll();

// Get order stats
$stmt = $pdo->prepare("SELECT COUNT(*) as total_orders, SUM(total_amount) as total_spent FROM orders WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$stats = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - OceanWear</title>
    <link rel="stylesheet" href="/884/css/style.css">
    <link rel="stylesheet" href="/884/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="main-content">
        <div class="container">
            <div class="dashboard-header">
                <h1 class="page-title animate-fade-in">Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</h1>
                <p class="page-subtitle animate-slide-up">Manage your account and view your orders</p>
            </div>

            <div class="dashboard-content">
                <div class="dashboard-sidebar animate-slide-left">
                    <div class="user-profile">
                        <div class="profile-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                        <p><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    
                    <nav class="dashboard-nav">
                        <a href="/884/user/dashboard.php" class="nav-item active">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                        <a href="/884/user/orders.php" class="nav-item">
                            <i class="fas fa-shopping-bag"></i>
                            <span>My Orders</span>
                        </a>
                        <a href="/884/user/profile.php" class="nav-item">
                            <i class="fas fa-user-edit"></i>
                            <span>Edit Profile</span>
                        </a>
                        <a href="/884/auth/logout.php" class="nav-item">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </nav>
                </div>

                <div class="dashboard-main animate-slide-right">
                    <!-- Stats Cards -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-shopping-bag"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $stats['total_orders'] ?? 0; ?></h3>
                                <p>Total Orders</p>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-rupee-sign"></i>
                            </div>
                            <div class="stat-info">
                                <h3>Rs. <?php echo number_format($stats['total_spent'] ?? 0, 0); ?></h3>
                                <p>Total Spent</p>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-heart"></i>
                            </div>
                            <div class="stat-info">
                                <h3>0</h3>
                                <p>Wishlist Items</p>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Orders -->
                    <div class="recent-orders">
                        <div class="section-header">
                            <h2>Recent Orders</h2>
                            <a href="/884/user/orders.php" class="btn btn-outline">View All</a>
                        </div>
                        
                        <?php if ($recent_orders): ?>
                        <div class="orders-list">
                            <?php foreach($recent_orders as $order): ?>
                            <div class="order-card">
                                <div class="order-info">
                                    <h4>Order #<?php echo htmlspecialchars($order['order_number']); ?></h4>
                                    <p class="order-date"><?php echo date('M j, Y', strtotime($order['created_at'])); ?></p>
                                    <p class="order-amount">Rs. <?php echo number_format($order['total_amount'], 2); ?></p>
                                </div>
                                <div class="order-status">
                                    <span class="status <?php echo $order['status']; ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                        <div class="no-orders">
                            <i class="fas fa-shopping-bag"></i>
                            <h3>No orders yet</h3>
                            <p>Start shopping to see your orders here</p>
                            <a href="/884/products/index.php" class="btn btn-primary">Shop Now</a>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Quick Actions -->
                    <div class="quick-actions">
                        <h2>Quick Actions</h2>
                        <div class="actions-grid">
                            <a href="/884/products/index.php" class="action-card">
                                <i class="fas fa-shopping-cart"></i>
                                <h4>Continue Shopping</h4>
                                <p>Browse our latest collection</p>
                            </a>
                            <a href="/884/user/profile.php" class="action-card">
                                <i class="fas fa-user-edit"></i>
                                <h4>Update Profile</h4>
                                <p>Edit your personal information</p>
                            </a>
                            <a href="/884/user/orders.php" class="action-card">
                                <i class="fas fa-history"></i>
                                <h4>Order History</h4>
                                <p>View all your past orders</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

    <script src="/884/js/main.js"></script>

    <style>
    .main-content {
        margin-top: 80px;
        padding: 2rem 0;
    }

    .dashboard-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .dashboard-content {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 3rem;
    }

    .dashboard-sidebar {
        background: var(--white);
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 2rem;
        height: fit-content;
        position: sticky;
        top: 100px;
    }

    .user-profile {
        text-align: center;
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid var(--gray-200);
    }

    .profile-avatar {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--accent-color), var(--light-blue));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        color: var(--white);
        font-size: 2rem;
    }

    .dashboard-nav {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 12px 16px;
        color: var(--gray-600);
        text-decoration: none;
        border-radius: 8px;
        transition: var(--transition);
    }

    .nav-item:hover,
    .nav-item.active {
        background: var(--gray-100);
        color: var(--accent-color);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }

    .stat-card {
        background: var(--white);
        padding: 2rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: var(--transition);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(13, 27, 42, 0.1);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--accent-color), var(--light-blue));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 1.5rem;
    }

    .stat-info h3 {
        font-size: 2rem;
        margin-bottom: 0.25rem;
        color: var(--primary-color);
    }

    .stat-info p {
        color: var(--gray-600);
        font-size: 0.9rem;
    }

    .recent-orders,
    .quick-actions {
        background: var(--white);
        padding: 2rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        margin-bottom: 2rem;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .order-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
        border: 1px solid var(--gray-200);
        border-radius: 8px;
        margin-bottom: 1rem;
        transition: var(--transition);
    }

    .order-card:hover {
        border-color: var(--accent-color);
        box-shadow: 0 4px 15px rgba(65, 90, 119, 0.1);
    }

    .order-info h4 {
        margin-bottom: 0.25rem;
        color: var(--primary-color);
    }

    .order-date,
    .order-amount {
        color: var(--gray-600);
        font-size: 0.9rem;
    }

    .order-amount {
        font-weight: 600;
        color: var(--accent-color);
    }

    .status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        text-transform: capitalize;
    }

    .status.processing {
        background: rgba(255, 193, 7, 0.2);
        color: var(--warning);
    }

    .status.shipped {
        background: rgba(65, 90, 119, 0.2);
        color: var(--accent-color);
    }

    .status.delivered {
        background: rgba(40, 167, 69, 0.2);
        color: var(--success);
    }

    .no-orders {
        text-align: center;
        padding: 3rem;
        color: var(--gray-600);
    }

    .no-orders i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.3;
    }

    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-top: 1.5rem;
    }

    .action-card {
        background: var(--gray-100);
        padding: 2rem;
        border-radius: var(--border-radius);
        text-decoration: none;
        color: var(--primary-color);
        text-align: center;
        transition: var(--transition);
    }

    .action-card:hover {
        background: var(--accent-color);
        color: var(--white);
        transform: translateY(-4px);
    }

    .action-card i {
        font-size: 2rem;
        margin-bottom: 1rem;
        color: var(--accent-color);
    }

    .action-card:hover i {
        color: var(--white);
    }

    .action-card h4 {
        margin-bottom: 0.5rem;
    }

    .action-card p {
        font-size: 0.9rem;
        opacity: 0.8;
    }

    @media (max-width: 768px) {
        .dashboard-content {
            grid-template-columns: 1fr;
        }

        .dashboard-sidebar {
            position: static;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .order-card {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
    }
    </style>
</body>
</html>