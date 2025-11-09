<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';

header('Content-Type: application/json');

// Log request for debugging
error_log("Cart AJAX Request - User: " . ($_SESSION['user_id'] ?? 'none') . ", Product: " . ($_POST['product_id'] ?? 'none'));

try {
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Please login first', 'redirect' => 'login.php']);
        exit;
    }

    // Handle add to cart
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'add') {
            $product_id = (int)($_POST['product_id'] ?? 0);
            $qty = (int)($_POST['qty'] ?? 1);
            
            if ($product_id > 0) {
                // Get product details
                $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                $stmt->execute([$product_id]);
                $product = $stmt->fetch();
                
                if ($product) {
                    // Check if product is in stock
                    if ($product['stock'] <= 0) {
                        echo json_encode([
                            'success' => false, 
                            'message' => 'Sorry! This product is currently out of stock.',
                            'out_of_stock' => true
                        ]);
                        exit;
                    }
                    
                    // Check if requested quantity is available
                    $current_cart_qty = $_SESSION['cart'][$product_id] ?? 0;
                    $requested_total = $current_cart_qty + $qty;
                    
                    if ($requested_total > $product['stock']) {
                        echo json_encode([
                            'success' => false, 
                            'message' => "Only {$product['stock']} units available in stock!",
                            'stock_limit' => true,
                            'available_stock' => $product['stock']
                        ]);
                        exit;
                    }
                    
                    // Add to cart
                    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
                    if (!isset($_SESSION['cart'][$product_id])) {
                        $_SESSION['cart'][$product_id] = 0;
                    }
                    $_SESSION['cart'][$product_id] += $qty;
                    
                    // Calculate cart totals
                    $cart_items = $_SESSION['cart'];
                    $total_items = array_sum($cart_items);
                    
                    $cart_total = 0;
                    foreach ($cart_items as $pid => $q) {
                        $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
                        $stmt->execute([$pid]);
                        $p = $stmt->fetch();
                        if ($p) {
                            $cart_total += $p['price'] * $q;
                        }
                    }
                    
                    echo json_encode([
                        'success' => true,
                        'message' => 'Product added to cart!',
                        'product_name' => $product['name'],
                        'product_price' => (float)$product['price'],
                        'cart_total_items' => $total_items,
                        'cart_total_price' => (float)$cart_total
                    ]);
                    error_log("Cart Success - Items: $total_items, Total: $cart_total");
                    exit;
                } else {
                    echo json_encode(['success' => false, 'message' => 'Product not found']);
                    exit;
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
                exit;
            }
        }
    }

    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
    
} catch (Exception $e) {
    error_log("Cart AJAX Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
    exit;
}
