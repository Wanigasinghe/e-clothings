<?php
session_start();
include '../config/database.php';

// Get filter parameters
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'name';
$order = $_GET['order'] ?? 'ASC';

// Build query
$where_conditions = [];
$params = [];

if ($category) {
    $where_conditions[] = "category = ?";
    $params[] = $category;
}

if ($search) {
    $where_conditions[] = "(name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = $where_conditions ? "WHERE " . implode(" AND ", $where_conditions) : "";

$valid_sorts = ['name', 'price', 'created_at'];
$valid_orders = ['ASC', 'DESC'];
$sort = in_array($sort, $valid_sorts) ? $sort : 'name';
$order = in_array($order, $valid_orders) ? $order : 'ASC';

$sql = "SELECT * FROM products $where_clause ORDER BY $sort $order";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get all categories for filter
$stmt = $pdo->prepare("SELECT DISTINCT category FROM products");
$stmt->execute();
$categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - OceanWear</title>
    <link rel="stylesheet" href="/884/css/style.css">
    <link rel="stylesheet" href="/884/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="main-content">
        <div class="products-hero">
            <div class="container">
                <h1 class="page-title animate-fade-in">Our Collection</h1>
                <p class="page-subtitle animate-slide-up">Discover premium clothing crafted for the modern lifestyle</p>
            </div>
        </div>

        <div class="products-section section-padding">
            <div class="container">
                <!-- Filters -->
                <div class="filters-bar">
                    <div class="filters-left">
                        <div class="filter-group">
                            <label for="category-filter">Category:</label>
                            <select id="category-filter" onchange="applyFilters()">
                                <option value="">All Categories</option>
                                <?php foreach($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat['category']); ?>" 
                                        <?php echo $category === $cat['category'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['category']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label for="sort-filter">Sort by:</label>
                            <select id="sort-filter" onchange="applyFilters()">
                                <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name</option>
                                <option value="price" <?php echo $sort === 'price' ? 'selected' : ''; ?>>Price</option>
                                <option value="created_at" <?php echo $sort === 'created_at' ? 'selected' : ''; ?>>Newest</option>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label for="order-filter">Order:</label>
                            <select id="order-filter" onchange="applyFilters()">
                                <option value="ASC" <?php echo $order === 'ASC' ? 'selected' : ''; ?>>Ascending</option>
                                <option value="DESC" <?php echo $order === 'DESC' ? 'selected' : ''; ?>>Descending</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="filters-right">
                        <span class="results-count"><?php echo count($products); ?> products found</span>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="products-grid">
                    <?php foreach($products as $index => $product): ?>
                    <div class="product-card stagger-item" data-index="<?php echo $index; ?>">
                        <div class="product-image">
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <div class="product-overlay">
                                <a href="/884/products/details.php?id=<?php echo $product['id']; ?>" class="btn btn-outline">View Details</a>
                                <button class="btn btn-primary add-to-cart" data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-category"><?php echo htmlspecialchars($product['category']); ?></p>
                            <p class="product-price">Rs. <?php echo number_format($product['price'], 2); ?></p>
                            <div class="product-rating">
                                <span class="stars">★★★★★</span>
                                <span class="rating-count">(<?php echo rand(10, 50); ?>)</span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if(empty($products)): ?>
                <div class="no-products">
                    <i class="fas fa-search"></i>
                    <h3>No products found</h3>
                    <p>Try adjusting your filters or search terms</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

    <script src="/884/js/main.js"></script>
    <script>
        function applyFilters() {
            const category = document.getElementById('category-filter').value;
            const sort = document.getElementById('sort-filter').value;
            const order = document.getElementById('order-filter').value;
            
            const params = new URLSearchParams();
            if (category) params.set('category', category);
            if (sort) params.set('sort', sort);
            if (order) params.set('order', order);
            
            window.location.href = '/884/products/index.php?' + params.toString();
        }

        // Animate products on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    }
                });
            });

            document.querySelectorAll('.stagger-item').forEach(item => {
                observer.observe(item);
            });
        });
    </script>

    <style>
    .main-content {
        margin-top: 80px;
    }

    .products-hero {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: var(--white);
        padding: 4rem 0;
        text-align: center;
    }

    .page-title {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .page-subtitle {
        font-size: 1.2rem;
        opacity: 0.9;
    }

    .filters-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 3rem;
        padding: 1.5rem;
        background: var(--white);
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }

    .filters-left {
        display: flex;
        gap: 2rem;
        align-items: center;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .filter-group label {
        font-weight: 500;
        color: var(--primary-color);
    }

    .filter-group select {
        padding: 8px 12px;
        border: 1px solid var(--gray-300);
        border-radius: 8px;
        background: var(--white);
    }

    .results-count {
        color: var(--gray-600);
        font-weight: 500;
    }

    .product-category {
        color: var(--gray-600);
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .no-products {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--gray-600);
    }

    .no-products i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.3;
    }

    @media (max-width: 768px) {
        .filters-bar {
            flex-direction: column;
            gap: 1rem;
        }

        .filters-left {
            flex-direction: column;
            gap: 1rem;
            width: 100%;
        }

        .filter-group {
            width: 100%;
        }

        .page-title {
            font-size: 2rem;
        }
    }
    </style>
</body>
</html>