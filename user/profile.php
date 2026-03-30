<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /884/auth/login.php');
    exit;
}

$success = '';
$error = '';

// Get user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if ($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validate email uniqueness
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->execute([$email, $_SESSION['user_id']]);
    
    if ($stmt->fetch()) {
        $error = 'Email already in use by another account';
    } else {
        // Update profile
        if ($new_password) {
            if (!password_verify($current_password, $user['password'])) {
                $error = 'Current password is incorrect';
            } elseif ($new_password !== $confirm_password) {
                $error = 'New passwords do not match';
            } else {
                // Update with new password
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?");
                $stmt->execute([$name, $email, $hashed_password, $_SESSION['user_id']]);
                $success = 'Profile and password updated successfully';
            }
        } else {
            // Update without password change
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $stmt->execute([$name, $email, $_SESSION['user_id']]);
            $success = 'Profile updated successfully';
        }
        
        if ($success) {
            $_SESSION['user_name'] = $name;
            // Refresh user data
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - OceanWear</title>
    <link rel="stylesheet" href="/884/css/style.css">
    <link rel="stylesheet" href="/884/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="main-content">
        <div class="container">
            <div class="profile-header">
                <h1 class="page-title animate-fade-in">Edit Profile</h1>
                <nav class="breadcrumb animate-slide-up">
                    <a href="/884/index.php">Home</a>
                    <span>/</span>
                    <a href="/884/user/dashboard.php">Dashboard</a>
                    <span>/</span>
                    <span>Edit Profile</span>
                </nav>
            </div>

            <div class="profile-content">
                <div class="profile-sidebar animate-slide-left">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                    <p><?php echo htmlspecialchars($user['email']); ?></p>
                    <p class="member-since">Member since <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
                    
                    <nav class="profile-nav">
                        <a href="/884/user/dashboard.php" class="nav-item">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                        <a href="/884/user/orders.php" class="nav-item">
                            <i class="fas fa-shopping-bag"></i>
                            <span>My Orders</span>
                        </a>
                        <a href="/884/user/profile.php" class="nav-item active">
                            <i class="fas fa-user-edit"></i>
                            <span>Edit Profile</span>
                        </a>
                    </nav>
                </div>

                <div class="profile-main animate-slide-right">
                    <?php if($success): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($error): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                    <?php endif; ?>

                    <div class="profile-sections">
                        <!-- Personal Information -->
                        <div class="profile-section">
                            <h2>Personal Information</h2>
                            <form method="POST">
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label for="name">Full Name</label>
                                        <input type="text" id="name" name="name" class="form-control" 
                                               value="<?php echo htmlspecialchars($user['name']); ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="email">Email Address</label>
                                        <input type="email" id="email" name="email" class="form-control" 
                                               value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                    </div>
                                </div>
                                
                                <h3>Change Password (Optional)</h3>
                                <div class="form-group">
                                    <label for="current_password">Current Password</label>
                                    <input type="password" id="current_password" name="current_password" class="form-control">
                                </div>
                                
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label for="new_password">New Password</label>
                                        <input type="password" id="new_password" name="new_password" class="form-control" minlength="6">
                                    </div>
                                    <div class="form-group">
                                        <label for="confirm_password">Confirm New Password</label>
                                        <input type="password" id="confirm_password" name="confirm_password" class="form-control">
                                    </div>
                                </div>
                                
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary">Update Profile</button>
                                    <a href="/884/user/dashboard.php" class="btn btn-outline">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

    <script src="/884/js/main.js"></script>
    <script>
        // Password validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = this.value;
            
            if (newPassword && confirmPassword && newPassword !== confirmPassword) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>

    <style>
    .main-content {
        margin-top: 80px;
        padding: 2rem 0;
    }

    .profile-content {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 3rem;
    }

    .profile-sidebar {
        background: var(--white);
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 2rem;
        height: fit-content;
        position: sticky;
        top: 100px;
        text-align: center;
    }

    .user-avatar {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, var(--accent-color), var(--light-blue));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        color: var(--white);
        font-size: 2.5rem;
    }

    .member-since {
        color: var(--gray-600);
        font-size: 0.9rem;
        margin-top: 1rem;
    }

    .profile-nav {
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid var(--gray-200);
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

    .profile-section {
        background: var(--white);
        padding: 2rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }

    .profile-section h2 {
        color: var(--primary-color);
        margin-bottom: 2rem;
        border-bottom: 2px solid var(--gray-200);
        padding-bottom: 1rem;
    }

    .profile-section h3 {
        color: var(--accent-color);
        margin: 2rem 0 1rem;
        font-size: 1.2rem;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid var(--gray-200);
    }

    @media (max-width: 768px) {
        .profile-content {
            grid-template-columns: 1fr;
        }

        .profile-sidebar {
            position: static;
        }

        .form-actions {
            flex-direction: column;
        }
    }
    </style>
</body>
</html>