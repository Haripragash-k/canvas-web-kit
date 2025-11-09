<?php
session_start();

// Set test user session
$_SESSION['user_id'] = 1;

// Simulate POST request
$_POST['action'] = 'add';
$_POST['product_id'] = 13; // Use actual product ID
$_POST['qty'] = 1;
$_SERVER['REQUEST_METHOD'] = 'POST';

echo "=== Testing Cart AJAX ===\n";
echo "Session user_id: " . ($_SESSION['user_id'] ?? 'NOT SET') . "\n";
echo "POST data: " . print_r($_POST, true) . "\n";

// Capture output
ob_start();
require 'add_to_cart_ajax.php';
$output = ob_get_clean();

echo "\n=== AJAX Response ===\n";
echo $output . "\n";

// Try to decode JSON
$json = json_decode($output, true);
if ($json) {
    echo "\n=== Decoded JSON ===\n";
    print_r($json);
} else {
    echo "\n=== JSON DECODE FAILED ===\n";
    echo "Error: " . json_last_error_msg() . "\n";
}
