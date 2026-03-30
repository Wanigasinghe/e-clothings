<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: /884/auth/login.php');
    exit;
}

$success = '';
$error = '';

// Handle form submissions
if ($_POST) {
    $action = $_POST['action'];
    
    if ($action === 'add') {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $category = $_POST['category'];
        $stock = $_POST['stock'];
        $image_url = $_POST['image_url'];
        $featured = isset($_POST['featured']) ? 1 : 0;
        
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, category, stock, image_url, featured, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        if ($stmt->execute([$name, $description, $price, $category, $stock, $image_url, $featured])) {
            $success = 'Product added successfully';
        } else {
            $error = 'Failed to add product';
        }
    } elseif ($action === 'edit') {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $category = $_POST['category'];
        $stock = $_POST['stock'];
        $image_url = $_POST['image_url'];
        $featured = isset($_POST['featured']) ? 1 : 0;
        
        $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, category = ?, stock = ?, image_url = ?, featured = ? WHERE id = ?");
        if ($stmt->execute([$name, $description, $price, $category, $stock, $image_url, $featured, $id])) {
            $success = 'Product updated successfully';
        } else {
            $error = 'Failed to update product';
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        if ($stmt->execute([$id])) {
            $success = 'Product deleted successfully';
        } else {
            $error = 'Failed to delete product';
        }
    }
}

// Get products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();

// Get product for editing
$edit_product = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_product = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - OceanWear Admin</title>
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
                    <h1 class="page-title animate-fade-in">Manage Products</h1>
                    <button class="btn btn-primary" onclick="toggleAddForm()">
                        <i class="fas fa-plus"></i> Add Product
                    </button>
                </div>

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

                <!-- Add/Edit Product Form -->
                <div class="product-form-container <?php echo isset($_GET['action']) && $_GET['action'] === 'add' || $edit_product ? 'show' : ''; ?>" id="product-form">
                    <div class="card animate-slide-down">
                        <div class="card-header">
                            <h3><?php echo $edit_product ? 'Edit Product' : 'Add New Product'; ?></h3>
                            <button class="btn btn-outline btn-sm" onclick="toggleAddForm()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="action" value="<?php echo $edit_product ? 'edit' : 'add'; ?>">
                                <?php if ($edit_product): ?>
                                <input type="hidden" name="id" value="<?php echo $edit_product['id']; ?>">
                                <?php endif; ?>
                                
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label for="name">Product Name</label>
                                        <input type="text" id="name" name="name" class="form-control" 
                                               value="<?php echo $edit_product ? htmlspecialchars($edit_product['name']) : ''; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="category">Category</label>
                                        <select id="category" name="category" class="form-control" required>
                                            <option value="">Select Category</option>
                                            <option value="Men" <?php echo $edit_product && $edit_product['category'] === 'Men' ? 'selected' : ''; ?>>Men</option>
                                            <option value="Women" <?php echo $edit_product && $edit_product['category'] === 'Women' ? 'selected' : ''; ?>>Women</option>
                                            <option value="Accessories" <?php echo $edit_product && $edit_product['category'] === 'Accessories' ? 'selected' : ''; ?>>Accessories</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea id="description" name="description" class="form-control" rows="4" required><?php echo $edit_product ? htmlspecialchars($edit_product['description']) : ''; ?></textarea>
                                </div>
                                
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label for="price">Price (Rs.)</label>
                                        <input type="number" id="price" name="price" class="form-control" step="0.01" 
                                               value="<?php echo $edit_product ? $edit_product['price'] : ''; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="stock">Stock Quantity</label>
                                        <input type="number" id="stock" name="stock" class="form-control" 
                                               value="<?php echo $edit_product ? $edit_product['stock'] : ''; ?>" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="image_url">Image URL</label>
                                    <input type="text" id="image_url" name="image_url" class="form-control" 
                                           value="<?php echo $edit_product ? htmlspecialchars($edit_product['image_url']) : ''; ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label class="checkbox-label">
                                        <input type="checkbox" name="featured" <?php echo $edit_product && $edit_product['featured'] ? 'checked' : ''; ?>>
                                        <span class="checkmark"></span>
                                        Featured Product
                                    </label>
                                </div>
                                
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary">
                                        <?php echo $edit_product ? 'Update Product' : 'Add Product'; ?>
                                    </button>
                                    <button type="button" class="btn btn-outline" onclick="toggleAddForm()">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Products List -->
                <div class="products-table-container">
                    <div class="card">
                        <div class="card-header">
                            <h3>All Products (<?php echo count($products); ?>)</h3>
                        </div>
                        <div class="card-body">
                            <?php if ($products): ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Image</th>
                                            <th>Name</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Stock</th>
                                            <th>Featured</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($products as $product): ?>
                                        <tr>
                                            <td>
                                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                                     class="product-thumb">
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                                <br>
                                                <small class="text-muted"><?php echo substr(htmlspecialchars($product['description']), 0, 60); ?>...</small>
                                            </td>
                                            <td><?php echo htmlspecialchars($product['category']); ?></td>
                                            <td>Rs. <?php echo number_format($product['price'], 2); ?></td>
                                            <td>
                                                <span class="stock-badge <?php echo $product['stock'] <= 5 ? 'low' : 'normal'; ?>">
                                                    <?php echo $product['stock']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($product['featured']): ?>
                                                <span class="featured-badge">
                                                    <i class="fas fa-star"></i> Featured
                                                </span>
                                                <?php else: ?>
                                                <span class="text-muted">No</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="/884/admin/products.php?edit=<?php echo $product['id']; ?>" class="btn btn-outline btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button class="btn btn-danger btn-sm" onclick="deleteProduct(<?php echo $product['id']; ?>)">
                                                        <i class="fas fa-trash"></i>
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
                                <i class="fas fa-box-open"></i>
                                <h3>No products found</h3>
                                <p>Add your first product to get started</p>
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
        function toggleAddForm() {
            const form = document.getElementById('product-form');
            form.classList.toggle('show');
            // Remove ?edit=ID from URL when opening the add form
            if (window.location.search.includes('edit=')) {
                window.history.replaceState({}, document.title, window.location.pathname);
                // Optionally, reload the page to clear the edit state
                location.reload();
            }
        }

        function deleteProduct(id) {
            if (confirm('Are you sure you want to delete this product?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>

    <style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .product-form-container {
        display: none;
        margin-bottom: 3rem;
    }

    .product-form-container.show {
        display: block;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
    }

    .checkbox-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .product-thumb {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
    }

    .stock-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .stock-badge.normal {
        background: rgba(40, 167, 69, 0.2);
        color: var(--success);
    }

    .stock-badge.low {
        background: rgba(255, 193, 7, 0.2);
        color: var(--warning);
    }

    .featured-badge {
        background: rgba(255, 193, 7, 0.2);
        color: var(--warning);
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.8rem;
        font-weight: 500;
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

    .text-muted {
        color: var(--gray-600);
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            gap: 1rem;
        }

        .action-buttons {
            flex-direction: column;
        }
    }
    </style>
</body>
</html>