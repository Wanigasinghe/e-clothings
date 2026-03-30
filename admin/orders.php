<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: /884/auth/login.php');
    exit;
}

$success = '';

// Handle status updates
if ($_POST && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    if ($stmt->execute([$new_status, $order_id])) {
        $success = 'Order status updated successfully';
    }
}

// Get orders with user information
$stmt = $pdo->query("
    SELECT o.*, u.name as user_name, u.email as user_email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
");
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - OceanWear Admin</title>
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
                <div class="page-header">
                    <h1 class="page-title animate-fade-in">Manage Orders</h1>
                    <div class="page-stats">
                        <span class="stat-badge">Total: <?php echo count($orders); ?></span>
                    </div>
                </div>

                <?php if($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
                <?php endif; ?>

                <div class="orders-table-container">
                    <div class="card">
                        <div class="card-header">
                            <h3>All Orders</h3>
                        </div>
                        <div class="card-body">
                            <?php if ($orders): ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Order #</th>
                                            <th>Customer</th>
                                            <th>Amount</th>
                                            <th>Payment</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($orders as $order): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($order['order_number']); ?></strong>
                                            </td>
                                            <td>
                                                <div class="customer-info">
                                                    <strong><?php echo htmlspecialchars($order['user_name']); ?></strong>
                                                    <br>
                                                    <small><?php echo htmlspecialchars($order['user_email']); ?></small>
                                                </div>
                                            </td>
                                            <td>
                                                <strong>Rs. <?php echo number_format($order['total_amount'], 2); ?></strong>
                                            </td>
                                            <td>
                                                <span class="payment-method">
                                                    <?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <form method="POST" class="status-form">
                                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                    <select name="status" class="status-select" onchange="this.form.submit()">
                                                        <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                                        <option value="shipped" <?php echo $order['status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                                        <option value="delivered" <?php echo $order['status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                                        <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                    </select>
                                                    <input type="hidden" name="update_status" value="1">
                                                </form>
                                            </td>
                                            <td>
                                                <?php echo date('M j, Y', strtotime($order['created_at'])); ?>
                                                <br>
                                                <small><?php echo date('g:i A', strtotime($order['created_at'])); ?></small>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn btn-outline btn-sm" onclick="viewOrderDetails(<?php echo $order['id']; ?>)">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-shopping-cart"></i>
                                <h3>No orders found</h3>
                                <p>Orders will appear here once customers start purchasing</p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="/884/js/main.js"></script>
    <script>
        function viewOrderDetails(orderId) {
            // This would open a modal or redirect to order details page
            alert('Order details functionality would be implemented here');
        }
    </script>

    <style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .page-stats {
        display: flex;
        gap: 1rem;
    }

    .stat-badge {
        background: var(--accent-color);
        color: var(--white);
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .customer-info strong {
        color: var(--primary-color);
    }

    .customer-info small {
        color: var(--gray-600);
    }

    .payment-method {
        background: var(--gray-100);
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.8rem;
        color: var(--gray-600);
    }

    .status-form {
        margin: 0;
    }

    .status-select {
        padding: 6px 10px;
        border: 1px solid var(--gray-300);
        border-radius: 6px;
        background: var(--white);
        font-size: 0.9rem;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        color: var(--gray-600);
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.3;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            gap: 1rem;
        }

        .table-responsive {
            font-size: 0.9rem;
        }

        .action-buttons {
            flex-direction: column;
        }
    }
    </style>
</body>
</html>