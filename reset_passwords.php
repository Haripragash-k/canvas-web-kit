<?php
require_once __DIR__ . '/includes/db.php';

// Update admin password
$admin_password = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@example.com'");
$stmt->execute([$admin_password]);
echo "Admin password updated!<br>";

// Update user password  
$user_password = password_hash('user123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'user@example.com'");
$stmt->execute([$user_password]);
echo "User password updated!<br>";

echo "<hr>";
echo "<h3>You can now login with:</h3>";
echo "<ul>";
echo "<li><strong>Admin:</strong> admin@example.com / admin123</li>";
echo "<li><strong>User:</strong> user@example.com / user123</li>";
echo "</ul>";
echo "<a href='login.php' class='btn btn-primary'>Go to Login</a>";
?>
