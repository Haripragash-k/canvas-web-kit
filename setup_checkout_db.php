<?php
require_once __DIR__ . '/includes/db.php';

echo "=== Creating checkout system database tables ===\n\n";

try {
    // Create orders table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS orders (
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
            payment_method VARCHAR(20) NOT NULL DEFAULT 'cod',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_user_id (user_id),
            INDEX idx_status (status),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "✓ Orders table created successfully\n";
    
    // Create order_items table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS order_items (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "✓ Order_items table created successfully\n";
    
    // Verify tables
    echo "\n=== Verifying table structure ===\n\n";
    
    $stmt = $pdo->query("DESCRIBE orders");
    echo "ORDERS table columns:\n";
    while ($row = $stmt->fetch()) {
        echo "  - " . str_pad($row['Field'], 20) . " : " . $row['Type'] . "\n";
    }
    
    echo "\nORDER_ITEMS table columns:\n";
    $stmt = $pdo->query("DESCRIBE order_items");
    while ($row = $stmt->fetch()) {
        echo "  - " . str_pad($row['Field'], 20) . " : " . $row['Type'] . "\n";
    }
    
    echo "\n✓ All tables created successfully!\n";
    echo "Database is ready for checkout system.\n";
    
} catch (Exception $e) {
    echo "\n❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
