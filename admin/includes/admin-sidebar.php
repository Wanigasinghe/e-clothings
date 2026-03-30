<aside class="admin-sidebar">
    <nav class="admin-nav">
        <a href="/884/admin/dashboard.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        <a href="/884/admin/products.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'products.php' ? 'active' : ''; ?>">
            <i class="fas fa-box"></i>
            <span>Products</span>
        </a>
        <a href="/884/admin/orders.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'orders.php' ? 'active' : ''; ?>">
            <i class="fas fa-shopping-cart"></i>
            <span>Orders</span>
        </a>
        <a href="/884/admin/users.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'users.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>Users</span>
        </a>
        <a href="/884/index.php" class="nav-item">
            <i class="fas fa-globe"></i>
            <span>View Store</span>
        </a>
    </nav>
</aside>

<style>
.admin-sidebar {
    background: var(--primary-color);
    color: var(--white);
    padding: 2rem 0;
}

.admin-nav {
    display: flex;
    flex-direction: column;
}

.admin-nav .nav-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 2rem;
    color: var(--white);
    text-decoration: none;
    transition: var(--transition);
    border-left: 3px solid transparent;
}

.admin-nav .nav-item:hover,
.admin-nav .nav-item.active {
    background: rgba(255, 255, 255, 0.1);
    border-left-color: var(--light-blue);
}

.admin-nav .nav-item i {
    font-size: 1.2rem;
}
</style>