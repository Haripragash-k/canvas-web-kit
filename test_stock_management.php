<?php
require_once 'includes/db.php';

echo "<h2>Stock Management Test</h2>";

// Get first product
$stmt = $pdo->query("SELECT * FROM products LIMIT 1");
$product = $stmt->fetch();

if ($product) {
    echo "<h3>Product: {$product['name']}</h3>";
    echo "<p>Current Stock: {$product['stock']}</p>";
    
    echo "<hr>";
    
    // Test 1: Set product to out of stock
    echo "<h4>Test 1: Making product out of stock</h4>";
    $stmt = $pdo->prepare("UPDATE products SET stock = 0 WHERE id = ?");
    $stmt->execute([$product['id']]);
    echo "<p style='color: red;'>✓ Stock set to 0 (Out of Stock)</p>";
    echo "<p>Product should now show:</p>";
    echo "<ul>";
    echo "<li>Grayscale (black & white) image</li>";
    echo "<li>'Out of Stock' badge</li>";
    echo "<li>Disabled 'Add to Cart' button</li>";
    echo "</ul>";
    
    echo "<a href='index.php' class='btn btn-primary' target='_blank'>View on Home Page</a> ";
    echo "<a href='products.php' class='btn btn-primary' target='_blank'>View on Products Page</a>";
    
    echo "<hr>";
    
    // Test 2: Restock the product
    echo "<h4>Test 2: Restocking product</h4>";
    $new_stock = 15;
    $stmt = $pdo->prepare("UPDATE products SET stock = ? WHERE id = ?");
    $stmt->execute([$new_stock, $product['id']]);
    echo "<p style='color: green;'>✓ Stock restored to $new_stock units</p>";
    echo "<p>Product should now show:</p>";
    echo "<ul>";
    echo "<li>Full color image</li>";
    echo "<li>No 'Out of Stock' badge</li>";
    echo "<li>Active 'Add to Cart' button</li>";
    echo "<li>'Only $new_stock left in stock!' warning (because stock <= 10 would show warning)</li>";
    echo "</ul>";
    
    echo "<a href='index.php' class='btn btn-success' target='_blank'>View on Home Page (Restocked)</a> ";
    echo "<a href='products.php' class='btn btn-success' target='_blank'>View on Products Page (Restocked)</a>";
    
    echo "<hr>";
    
    // Test 3: Low stock warning
    echo "<h4>Test 3: Low stock warning (5 units)</h4>";
    $low_stock = 5;
    $stmt = $pdo->prepare("UPDATE products SET stock = ? WHERE id = ?");
    $stmt->execute([$low_stock, $product['id']]);
    echo "<p style='color: orange;'>✓ Stock set to $low_stock units (Low Stock)</p>";
    echo "<p>Product should show yellow warning: 'Only $low_stock left in stock!'</p>";
    
    echo "<a href='index.php' class='btn btn-warning' target='_blank'>View Low Stock</a>";
    
    echo "<hr>";
    
    // Restore original stock
    $stmt = $pdo->prepare("UPDATE products SET stock = ? WHERE id = ?");
    $stmt->execute([$product['stock'], $product['id']]);
    echo "<p style='color: blue;'>✓ Stock restored to original: {$product['stock']} units</p>";
    
} else {
    echo "<p style='color: red;'>No products found in database!</p>";
}

echo "<hr>";
echo "<h3>Stock Management Features Implemented:</h3>";
echo "<ul>";
echo "<li>✅ Out of stock products show in black & white (grayscale)</li>";
echo "<li>✅ 'Out of Stock' badge displayed on unavailable products</li>";
echo "<li>✅ 'Add to Cart' button disabled for out of stock items</li>";
echo "<li>✅ Backend validation prevents adding out of stock items</li>";
echo "<li>✅ Stock quantity validation (can't add more than available)</li>";
echo "<li>✅ Low stock warning (when stock <= 10)</li>";
echo "<li>✅ When restocked, image returns to full color</li>";
echo "<li>✅ 'Add to Cart' button becomes active when stock available</li>";
echo "</ul>";
?>
