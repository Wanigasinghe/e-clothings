<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

// Get all users
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

// Get user statistics
$stmt = $pdo->query("SELECT COUNT(*) as total_users, COUNT(CASE WHEN role = 'admin' THEN 1 END) as admin_users FROM users");
$user_stats = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - OceanWear Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/animations.css">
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
                    <h1 class="page-title animate-fade-in">Manage Users</h1>
                    <div class="page-stats">
                        <span class="stat-badge">Total: <?php echo $user_stats['total_users']; ?></span>
                        <span class="stat-badge admin">Admins: <?php echo $user_stats['admin_users']; ?></span>
                    </div>
                </div>

                <div class="users-table-container">
                    <div class="card">
                        <div class="card-header">
                            <h3>All Users</h3>
                        </div>
                        <div class="card-body">
                            <?php if ($users): ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>User</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Joined</th>
                                            <th>Orders</th>
                                            <th>Total Spent</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($users as $user): ?>
                                        <?php
                                        // Get user order stats
                                        $stmt = $pdo->prepare("SELECT COUNT(*) as order_count, SUM(total_amount) as total_spent FROM orders WHERE user_id = ?");
                                        $stmt->execute([$user['id']]);
                                        $user_orders = $stmt->fetch();
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="user-info">
                                                    <div class="user-avatar">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                    <div>
                                                        <strong><?php echo htmlspecialchars($user['name']); ?></strong>
                                                        <br>
                                                        <small>ID: <?php echo $user['id']; ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                                            <td>
                                                <span class="role-badge <?php echo $user['role']; ?>">
                                                    <?php echo ucfirst($user['role']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                                <br>
                                                <small><?php echo date('g:i A', strtotime($user['created_at'])); ?></small>
                                            </td>
                                            <td>
                                                <strong><?php echo $user_orders['order_count'] ?? 0; ?></strong>
                                            </td>
                                            <td>
                                                <strong>Rs. <?php echo number_format($user_orders['total_spent'] ?? 0, 2); ?></strong>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <?php if ($user['role'] !== 'admin'): ?>
                                                    <button class="btn btn-outline btn-sm" onclick="viewUserOrders(<?php echo $user['id']; ?>)">
                                                        <i class="fas fa-shopping-bag"></i>
                                                    </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-users"></i>
                                <h3>No users found</h3>
                                <p>Users will appear here once they register</p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../js/main.js"></script>
    <script>
        function viewUserOrders(userId) {
            // This would open a modal or redirect to user orders page
            alert('User orders functionality would be implemented here');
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

    .stat-badge.admin {
        background: var(--warning);
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--accent-color), var(--light-blue));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 1rem;
    }

    .role-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .role-badge.admin {
        background: rgba(255, 193, 7, 0.2);
        color: var(--warning);
    }

    .role-badge.user {
        background: rgba(65, 90, 119, 0.2);
        color: var(--accent-color);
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

        .page-stats {
            flex-wrap: wrap;
        }

        .user-info {
            flex-direction: column;
            text-align: center;
            gap: 0.5rem;
        }
    }
    </style>
</body>
</html>