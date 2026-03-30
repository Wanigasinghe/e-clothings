<header class="header">
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="/884/index.php">
                    <span class="logo">OceanWear</span>
                </a>
            </div>
            
            <div class="nav-menu" id="nav-menu">
                <ul class="nav-list">
                    <li><a href="/884/index.php" class="nav-link">Home</a></li>
                    <li><a href="/884/products/index.php" class="nav-link">Products</a></li>
                    <li><a href="/884/products/index.php?category=Men" class="nav-link">Men</a></li>
                    <li><a href="/884/products/index.php?category=Women" class="nav-link">Women</a></li>
                    <li><a href="/884/products/index.php?category=Accessories" class="nav-link">Accessories</a></li>
                </ul>
            </div>

            <div class="nav-actions">
                <div class="search-box">
                    <input type="text" placeholder="Search products..." id="search-input">
                    <i class="fas fa-search"></i>
                </div>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="user-menu">
                        <a href="/884/user/dashboard.php" class="nav-icon">
                            <i class="fas fa-user"></i>
                        </a>
                        <div class="dropdown">
                            <a href="/884/user/dashboard.php">Dashboard</a>
                            <a href="/884/user/orders.php">Orders</a>
                            <a href="/884/user/profile.php">Profile</a>
                            <a href="/884/auth/logout.php">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="/884/auth/login.php" class="nav-icon">
                        <i class="fas fa-user"></i>
                    </a>
                <?php endif; ?>

                <a href="/884/cart/index.php" class="nav-icon cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count" id="cart-count">
                        <?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>
                    </span>
                </a>
            </div>

            <div class="mobile-menu-toggle" id="mobile-menu-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>
</header>