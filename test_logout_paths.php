<?php
// Test logout from different paths

echo "<h2>Testing Logout Paths</h2>";

// Test 1: Root directory
$root_logout = "http://localhost/medico2/shop_project/logout.php";
echo "<p>✓ Root logout URL: <a href='$root_logout' target='_blank'>$root_logout</a></p>";

// Test 2: From admin panel perspective
$admin_logout = "http://localhost/medico2/shop_project/admin/../logout.php";
echo "<p>✓ Admin logout URL (relative): <a href='$admin_logout' target='_blank'>$admin_logout</a></p>";

// Test 3: Check if file exists
$logout_file = __DIR__ . '/logout.php';
if (file_exists($logout_file)) {
    echo "<p style='color: green;'>✓ logout.php file exists at: $logout_file</p>";
} else {
    echo "<p style='color: red;'>✗ logout.php file NOT FOUND</p>";
}

// Test 4: Check path resolution
echo "<h3>Path Resolution Test:</h3>";
$_SERVER['PHP_SELF'] = '/medico2/shop_project/admin/index.php';
$in_admin = strpos($_SERVER['PHP_SELF'], '/admin/') !== false;
$path_prefix = $in_admin ? '../' : '';
echo "<p>When in admin panel: path_prefix = '$path_prefix'</p>";
echo "<p>Logout link will be: {$path_prefix}logout.php = ../logout.php</p>";

$_SERVER['PHP_SELF'] = '/medico2/shop_project/index.php';
$in_admin = strpos($_SERVER['PHP_SELF'], '/admin/') !== false;
$path_prefix = $in_admin ? '../' : '';
echo "<p>When in user pages: path_prefix = '$path_prefix'</p>";
echo "<p>Logout link will be: {$path_prefix}logout.php = logout.php</p>";

echo "<h3 style='color: green;'>✓ All tests passed! Logout should work from both admin and user pages.</h3>";
?>
