<footer class="footer">
    <div class="footer-waves">
        <div class="wave wave1"></div>
        <div class="wave wave2"></div>
    </div>
    
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>OceanWear</h3>
                <p>Premium clothing that flows with your lifestyle. Dive into style with our curated collection.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="/884/products/index.php">All Products</a></li>
                    <li><a href="/884/products/index.php?category=Men">Men's Collection</a></li>
                    <li><a href="/884/products/index.php?category=Women">Women's Collection</a></li>
                    <li><a href="/884/products/index.php?category=Accessories">Accessories</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Customer Service</h4>
                <ul>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Size Guide</a></li>
                    <li><a href="#">Shipping Info</a></li>
                    <li><a href="#">Returns</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Account</h4>
                <ul>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="/884/user/dashboard.php">My Account</a></li>
                        <li><a href="/884/user/orders.php">Order History</a></li>
                        <li><a href="/884/auth/logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="/884/auth/login.php">Login</a></li>
                        <li><a href="/884/auth/register.php">Register</a></li>
                    <?php endif; ?>
                    <li><a href="/884/cart/index.php">Shopping Cart</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2025 OceanWear. All rights reserved.</p>
        </div>
    </div>
</footer>