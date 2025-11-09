<?php
session_start();
require_once __DIR__ . '/includes/functions.php';

echo "<h2>Session Status Check</h2>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n";
echo "User ID in session: " . ($_SESSION['user_id'] ?? 'NOT SET') . "\n";
echo "is_logged_in(): " . (is_logged_in() ? 'YES' : 'NO') . "\n";
echo "\nAll session data:\n";
print_r($_SESSION);
echo "</pre>";

if (!is_logged_in()) {
    echo "<p style='color: red;'><strong>YOU ARE NOT LOGGED IN!</strong></p>";
    echo "<a href='login.php'>Click here to login</a>";
} else {
    echo "<p style='color: green;'><strong>YOU ARE LOGGED IN!</strong></p>";
    echo "<a href='index.php'>Go to homepage</a>";
}
?>
