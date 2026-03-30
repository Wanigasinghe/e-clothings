<?php
session_start();
include '../config/database.php';

// Check if user is logged in and cart is not empty
if (!isset($_SESSION['user_id']) || !isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: /884/cart/index.php');
    exit;
}

if ($_POST) {
    try {
        $pdo->beginTransaction();
        
        // Calculate totals
        $cart_items = [];
        $total = 0;
        
        $product_ids = array_keys($_SESSION['cart']);
        $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
        
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($product_ids);
        $products = $stmt->fetchAll();
        
        foreach ($products as $product) {
            $quantity = $_SESSION['cart'][$product['id']];
            $cart_items[] = [
                'product_id' => $product['id'],
                'quantity' => $quantity,
                'price' => $product['price'],
                'subtotal' => $product['price'] * $quantity
            ];
            $total += $product['price'] * $quantity;
        }
        
        $shipping = $total >= 999 ? 0 : 50;
        $tax = $total * 0.18;
        $grand_total = $total + $shipping + $tax;
        
        // Create order
        $order_number = 'ORD' . date('Ymd') . rand(1000, 9999);
        
        $stmt = $pdo->prepare("
            INSERT INTO orders (user_id, order_number, total_amount, shipping_address, payment_method, status, created_at) 
            VALUES (?, ?, ?, ?, ?, 'processing', NOW())
        ");
        
        $shipping_address = json_encode([
            'first_name' => $_POST['first_name'],
            'last_name' => $_POST['last_name'],
            'address' => $_POST['address'],
            'city' => $_POST['city'],
            'state' => $_POST['state'],
            'zipcode' => $_POST['zipcode'],
            'phone' => $_POST['phone']
        ]);
        
        $stmt->execute([
            $_SESSION['user_id'],
            $order_number,
            $grand_total,
            $shipping_address,
            $_POST['payment_method']
        ]);
        
        $order_id = $pdo->lastInsertId();
        
        // Create order items
        foreach ($cart_items as $item) {
            $stmt = $pdo->prepare("
                INSERT INTO order_items (order_id, product_id, quantity, price) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([
                $order_id,
                $item['product_id'],
                $item['quantity'],
                $item['price']
            ]);
            
            // Update product stock
            $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$item['quantity'], $item['product_id']]);
        }
        
        $pdo->commit();
        
        // Clear cart
        unset($_SESSION['cart']);
        
        // Redirect to success page
        header('Location: success.php?order=' . $order_number);
        exit;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = 'Order processing failed. Please try again.';
        header('Location: /884/index.php');
        exit;
    }
}
?>