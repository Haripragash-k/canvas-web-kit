<?php
require_once 'includes/db.php';

echo "<h2>Setting up Prescriptions Table...</h2>";

try {
    // Create uploads directory if it doesn't exist
    $upload_dir = __DIR__ . '/uploads/prescriptions';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
        echo "<p style='color: green;'>✓ Created prescriptions upload directory!</p>";
    }
    
    // Create prescriptions table
    $sql = "CREATE TABLE IF NOT EXISTS prescriptions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        prescription_number VARCHAR(50) UNIQUE NOT NULL,
        file_name VARCHAR(255) NOT NULL,
        file_path VARCHAR(500) NOT NULL,
        file_type VARCHAR(50) NOT NULL,
        file_size INT NOT NULL,
        patient_name VARCHAR(255),
        phone_number VARCHAR(20),
        notes TEXT,
        status ENUM('pending', 'processing', 'verified', 'rejected', 'completed') DEFAULT 'pending',
        admin_notes TEXT,
        uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_user_id (user_id),
        INDEX idx_status (status),
        INDEX idx_prescription_number (prescription_number),
        INDEX idx_uploaded_at (uploaded_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    echo "<p style='color: green;'>✓ Prescriptions table created successfully!</p>";
    
    // Check if table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'prescriptions'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Prescriptions table verified!</p>";
        
        // Show table structure
        $stmt = $pdo->query("DESCRIBE prescriptions");
        echo "<h3>Table Structure:</h3>";
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>{$row['Field']}</td>";
            echo "<td>{$row['Type']}</td>";
            echo "<td>{$row['Null']}</td>";
            echo "<td>{$row['Key']}</td>";
            echo "<td>{$row['Default']}</td>";
            echo "<td>{$row['Extra']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<br><h3 style='color: green;'>✓ Setup Complete!</h3>";
    echo "<p>You can now use the prescription upload system.</p>";
    echo "<p><a href='index.php'>Go to Home Page</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}
?>
