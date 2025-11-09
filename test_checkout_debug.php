<?php
require_once __DIR__ . '/includes/db.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h3>Testing Checkout Database Operations</h3>";

// Check if orders table has all required columns
echo "<h4>1. Checking orders table structure:</h4>";
try {
    $stmt = $pdo->query("DESCRIBE orders");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<pre>";
    print_r($columns);
    echo "</pre>";
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}

// Check if order_items table has all required columns
echo "<h4>2. Checking order_items table structure:</h4>";
try {
    $stmt = $pdo->query("DESCRIBE order_items");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<pre>";
    print_r($columns);
    echo "</pre>";
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}

// Test insert into orders table
echo "<h4>3. Testing INSERT into orders table:</h4>";
try {
    $pdo->beginTransaction();
    
    $stmt = $pdo->prepare("
        INSERT INTO orders (user_id, total_amount, status, shipping_name, shipping_email, 
        shipping_phone, shipping_address, shipping_city, shipping_state, shipping_pincode, 
        payment_method, created_at) 
        VALUES (?, ?, 'pending', ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    
    $result = $stmt->execute([
        1, // user_id
        999.99, // total_amount
        'Test Name', // shipping_name
        'test@example.com', // shipping_email
        '1234567890', // shipping_phone
        'Test Address', // shipping_address
        'Test City', // shipping_city
        'Test State', // shipping_state
        '123456', // shipping_pincode
        'cod' // payment_method
    ]);
    
    $order_id = $pdo->lastInsertId();
    
    echo "<p style='color:green'>✓ Order inserted successfully! Order ID: $order_id</p>";
    
    // Test insert into order_items
    echo "<h4>4. Testing INSERT into order_items table:</h4>";
    $stmt = $pdo->prepare("
        INSERT INTO order_items (order_id, product_id, product_name, price, quantity) 
        VALUES (?, ?, ?, ?, ?)
    ");
    
    $result = $stmt->execute([
        $order_id,
        1, // product_id
        'Test Product',
        100.00,
        2
    ]);
    
    echo "<p style='color:green'>✓ Order item inserted successfully!</p>";
    
    // Rollback test data
    $pdo->rollBack();
    echo "<p><em>(Test data rolled back)</em></p>";
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo "<p style='color:red'><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "<p style='color:red'><strong>Error Code:</strong> " . $e->getCode() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

echo "<h4>5. Checking if products table has stock column:</h4>";
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'stock'");
    $result = $stmt->fetch();
    if ($result) {
        echo "<p style='color:green'>✓ Stock column exists</p>";
        echo "<pre>";
        print_r($result);
        echo "</pre>";
    } else {
        echo "<p style='color:red'>✗ Stock column does NOT exist</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}
?>
