<header class="admin-header">
    <div class="admin-header-content">
        <div class="admin-brand">
            <h2>OceanWear Admin</h2>
        </div>
        
        <div class="admin-actions">
            <div class="admin-user">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="/884/auth/logout.php" class="btn btn-outline btn-sm">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </div>
</header>

<style>
.admin-header {
    background: var(--white);
    border-bottom: 1px solid var(--gray-200);
    padding: 1rem 2rem;
    position: sticky;
    top: 0;
    z-index: 100;
}

.admin-header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.admin-brand h2 {
    color: var(--primary-color);
    margin: 0;
}

.admin-user {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.admin-user span {
    color: var(--gray-600);
    font-weight: 500;
}
</style>