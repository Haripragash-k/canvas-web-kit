<?php
require_once __DIR__ . '/includes/functions.php';

echo "<h2>Session Debug Info</h2>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n\n";
echo "Session Data:\n";
print_r($_SESSION);
echo "\n\n";

echo "=== Function Tests ===\n";
echo "is_logged_in(): " . (is_logged_in() ? 'TRUE' : 'FALSE') . "\n";
echo "is_admin(): " . (is_admin() ? 'TRUE' : 'FALSE') . "\n";
echo "\n";

if (!is_logged_in()) {
    echo "❌ YOU ARE NOT LOGGED IN\n";
    echo "<a href='login.php'>Go to Login</a>\n";
} else {
    echo "✅ YOU ARE LOGGED IN\n";
    echo "User ID: " . $_SESSION['user_id'] . "\n";
    echo "User Name: " . ($_SESSION['user_name'] ?? 'N/A') . "\n";
    echo "Is Admin: " . ($_SESSION['is_admin'] ?? 'N/A') . "\n\n";
    
    if (is_admin()) {
        echo "🔐 <strong>YOU ARE AN ADMIN!</strong>\n";
        echo "<a href='admin/index.php' style='display: inline-block; padding: 10px 20px; background: #dc3545; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px;'>GO TO ADMIN PANEL</a>\n";
    } else {
        echo "⚠️ You are logged in but NOT an admin\n";
    }
}

echo "</pre>";

echo "<hr>";
echo "<h3>Database Check</h3>";
require_once __DIR__ . '/includes/db.php';

if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    echo "<pre>";
    echo "Database User Info:\n";
    print_r($user);
    echo "</pre>";
}
?>
