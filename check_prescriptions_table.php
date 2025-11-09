<?php
require_once 'includes/db.php';

try {
    $stmt = $pdo->query('SHOW TABLES LIKE "prescriptions"');
    if ($stmt->rowCount() > 0) {
        echo "✓ Prescriptions table EXISTS\n";
        
        // Check table structure
        $stmt = $pdo->query("DESCRIBE prescriptions");
        echo "\nTable Structure:\n";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "  - {$row['Field']}: {$row['Type']}\n";
        }
        
        // Check record count
        $count = $pdo->query("SELECT COUNT(*) FROM prescriptions")->fetchColumn();
        echo "\nTotal prescriptions: $count\n";
    } else {
        echo "✗ Prescriptions table NOT FOUND\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
