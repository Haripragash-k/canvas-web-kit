<?php
require_once __DIR__ . '/includes/db.php';

try {
    // Check orders table
    $stmt = $pdo->query("SHOW TABLES LIKE 'orders'");
    $ordersExists = $stmt->rowCount() > 0;
    
    // Check order_items table
    $stmt = $pdo->query("SHOW TABLES LIKE 'order_items'");
    $orderItemsExists = $stmt->rowCount() > 0;
    
    echo "Orders table: " . ($ordersExists ? "EXISTS\n" : "MISSING\n");
    echo "Order_items table: " . ($orderItemsExists ? "EXISTS\n" : "MISSING\n");
    
    if (!$ordersExists || !$orderItemsExists) {
        echo "\nCreating missing tables...\n";
        
        if (!$ordersExists) {
            $pdo->exec("
                CREATE TABLE orders (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    user_id INT NOT NULL,
                    total_amount DECIMAL(10, 2) NOT NULL,
                    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
                    shipping_name VARCHAR(100) NOT NULL,
                    shipping_email VARCHAR(100) NOT NULL,
                    shipping_phone VARCHAR(20) NOT NULL,
                    shipping_address TEXT NOT NULL,
                    shipping_city VARCHAR(50) NOT NULL,
                    shipping_state VARCHAR(50) NOT NULL,
                    shipping_pincode VARCHAR(10) NOT NULL,
                    payment_method VARCHAR(20) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_user_id (user_id),
                    INDEX idx_status (status),
                    INDEX idx_created_at (created_at)
                )
            ");
            echo "✓ Orders table created successfully\n";
        }
        
        if (!$orderItemsExists) {
            $pdo->exec("
                CREATE TABLE order_items (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    order_id INT NOT NULL,
                    product_id INT NOT NULL,
                    product_name VARCHAR(255) NOT NULL,
                    price DECIMAL(10, 2) NOT NULL,
                    quantity INT NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    INDEX idx_order_id (order_id),
                    INDEX idx_product_id (product_id),
                    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
                )
            ");
            echo "✓ Order_items table created successfully\n";
        }
        
        echo "\nAll tables are now ready!\n";
    } else {
        echo "\n✓ All required tables exist!\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
