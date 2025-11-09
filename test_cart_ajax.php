<?php
// Test AJAX cart
session_start();
$_SESSION['user_id'] = 1;
$_POST['action'] = 'add';
$_POST['product_id'] = '1';
$_POST['qty'] = '1';
$_SERVER['REQUEST_METHOD'] = 'POST';

require 'add_to_cart_ajax.php';
