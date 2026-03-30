<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: /884/auth/login.php');
    exit;
}

// Get dashboard statistics
$stats = [];

// Total products
$stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
$stats['products'] = $stmt->fetch()['count'];

// Total users
$stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'");
$stats['users'] = $stmt->fetch()['count'];

// Total orders
$stmt = $pdo->query("SELECT COUNT(*) as count FROM orders");
$stats['orders'] = $stmt->fetch()['count'];

// Total revenue
$stmt = $pdo->query("SELECT SUM(total_amount) as revenue FROM orders WHERE status != 'cancelled'");
$stats['revenue'] = $stmt->fetch()['revenue'] ?? 0;

// Recent orders
$stmt = $pdo->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");
$recent_orders = $stmt->fetchAll();

// Low stock products
$stmt = $pdo->query("SELECT * FROM products WHERE stock <= 5 ORDER BY stock ASC");
$low_stock = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - OceanWear</title>
    <link rel="stylesheet" href="/884/css/style.css">
    <link rel="stylesheet" href="/884/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/admin-header.php'; ?>

    <div class="admin-layout">
        <?php include 'includes/admin-sidebar.php'; ?>

        <main class="admin-main">
            <div class="admin-content">
                <div class="dashboard-header">
                    <h1 class="page-title animate-fade-in">Dashboard</h1>
                    <p class="page-subtitle animate-slide-up">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
                </div>

                <!-- Statistics Cards -->
                <div class="stats-grid animate-slide-up">
                    <div class="stat-card">
                        <div class="stat-icon products">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $stats['products']; ?></h3>
                            <p>Total Products</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon users">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $stats['users']; ?></h3>
                            <p>Total Users</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon orders">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $stats['orders']; ?></h3>
                            <p>Total Orders</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon revenue">
                            <i class="fas fa-rupee-sign"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Rs. <?php echo number_format($stats['revenue'], 0); ?></h3>
                            <p>Total Revenue</p>
                        </div>
                    </div>
                </div>

                <!-- Dashboard Widgets -->
                <div class="dashboard-widgets">
                    <!-- Recent Orders -->
                    <div class="widget animate-slide-left">
                        <div class="widget-header">
                            <h2>Recent Orders</h2>
                            <a href="/884/admin/orders.php" class="btn btn-outline btn-sm">View All</a>
                        </div>
                        
                        <?php if ($recent_orders): ?>
                        <div class="widget-content">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($recent_orders as $order): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                        <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                                        <td>Rs. <?php echo number_format($order['total_amount'], 2); ?></td>
                                        <td><span class="status <?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                                        <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="widget-empty">
                            <p>No orders found</p>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Low Stock Alert -->
                    <div class="widget animate-slide-right">
                        <div class="widget-header">
                            <h2>Low Stock Alert</h2>
                            <a href="/884/admin/products.php" class="btn btn-outline btn-sm">Manage Products</a>
                        </div>
                        
                        <?php if ($low_stock): ?>
                        <div class="widget-content">
                            <div class="low-stock-list">
                                <?php foreach($low_stock as $product): ?>
                                <div class="low-stock-item">
                                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <div class="item-info">
                                        <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                                        <p class="stock-count">Only <?php echo $product['stock']; ?> left</p>
                                    </div>
                                    <div class="stock-indicator">
                                        <span class="stock-level <?php echo $product['stock'] <= 2 ? 'critical' : 'low'; ?>">
                                            <?php echo $product['stock']; ?>
                                        </span>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="widget-empty">
                            <p>All products are well stocked</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="quick-actions animate-slide-up">
                    <h2>Quick Actions</h2>
                    <div class="actions-grid">
                        <a href="/884/admin/products.php?action=add" class="action-card">
                            <i class="fas fa-plus-circle"></i>
                            <h4>Add Product</h4>
                            <p>Add new products to inventory</p>
                        </a>
                        <a href="/884/admin/orders.php" class="action-card">
                            <i class="fas fa-clipboard-list"></i>
                            <h4>Manage Orders</h4>
                            <p>Process and update orders</p>
                        </a>
                        <a href="/884/admin/users.php" class="action-card">
                            <i class="fas fa-users-cog"></i>
                            <h4>Manage Users</h4>
                            <p>View and manage user accounts</p>
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="/884/js/main.js"></script>

    <style>
    .admin-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        min-height: 100vh;
    }

    .admin-main {
        background: var(--gray-100);
        padding: 2rem;
    }

    .dashboard-header {
        margin-bottom: 3rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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
        gap: 1.5rem;
        transition: var(--transition);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(13, 27, 42, 0.1);
    }

    .stat-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 1.8rem;
    }

    .stat-icon.products { background: linear-gradient(135deg, #FF6B6B, #FF8E8E); }
    .stat-icon.users { background: linear-gradient(135deg, #4ECDC4, #44A08D); }
    .stat-icon.orders { background: linear-gradient(135deg, #45B7D1, #96C93D); }
    .stat-icon.revenue { background: linear-gradient(135deg, #FFA726, #FF7043); }

    .stat-info h3 {
        font-size: 2.5rem;
        margin-bottom: 0.25rem;
        color: var(--primary-color);
    }

    .stat-info p {
        color: var(--gray-600);
        font-size: 0.9rem;
    }

    .dashboard-widgets {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .widget {
        background: var(--white);
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        overflow: hidden;
    }

    .widget-header {
        padding: 1.5rem;
        background: var(--gray-100);
        border-bottom: 1px solid var(--gray-200);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .widget-content {
        padding: 1.5rem;
    }

    .widget-empty {
        padding: 2rem;
        text-align: center;
        color: var(--gray-600);
    }

    .low-stock-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .low-stock-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: var(--gray-100);
        border-radius: 8px;
    }

    .low-stock-item img {
        width: 50px;
        height: 50px;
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

    .stock-count {
        color: var(--gray-600);
        font-size: 0.9rem;
    }

    .stock-level {
        padding: 4px 8px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .stock-level.critical {
        background: rgba(220, 53, 69, 0.2);
        color: var(--danger);
    }

    .stock-level.low {
        background: rgba(255, 193, 7, 0.2);
        color: var(--warning);
    }

    .quick-actions {
        background: var(--white);
        padding: 2rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }

    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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
        font-size: 2.5rem;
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
        .admin-layout {
            grid-template-columns: 1fr;
        }

        .dashboard-widgets {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    </style>
</body>
</html>