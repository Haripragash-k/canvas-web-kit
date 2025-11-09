<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit;
}

// Check if cart is empty
$cart_items = $_SESSION['cart'] ?? [];
if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}

// Get cart products
$ids = array_keys($cart_items);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($ids);
$cart_products = $stmt->fetchAll();

// Calculate totals
$subtotal = 0;
foreach($cart_products as $p) {
    $qty = $cart_items[$p['id']];
    $subtotal += $p['price'] * $qty;
}
$shipping = 50;
$gst = $subtotal * 0.025;  // GST 2.5%
$sgst = $subtotal * 0.025; // SGST 2.5%

// Calculate Discount based on subtotal
$discount = 0;
$discount_percentage = 0;
$discount_message = '';

if ($subtotal >= 1000) {
    $discount_percentage = 10;
    $discount = $subtotal * 0.10;
    $discount_message = '10% off on orders above ₹1000';
} elseif ($subtotal >= 750) {
    $discount_percentage = 7.5;
    $discount = $subtotal * 0.075;
    $discount_message = '7.5% off on orders above ₹750';
} elseif ($subtotal >= 500) {
    $discount_percentage = 5;
    $discount = $subtotal * 0.05;
    $discount_message = '5% off on orders above ₹500';
}

$total = $subtotal + $shipping + $gst + $sgst - $discount;

// Get user details
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get user profile (saved address)
$stmt = $pdo->prepare("SELECT * FROM user_profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipping_name = trim($_POST['shipping_name'] ?? '');
    $shipping_email = trim($_POST['shipping_email'] ?? '');
    $shipping_phone = trim($_POST['shipping_phone'] ?? '');
    $shipping_address = trim($_POST['shipping_address'] ?? '');
    $shipping_city = trim($_POST['shipping_city'] ?? '');
    $shipping_state = trim($_POST['shipping_state'] ?? '');
    $shipping_pincode = trim($_POST['shipping_pincode'] ?? '');
    $payment_method = $_POST['payment_method'] ?? 'cod';
    $save_address = isset($_POST['save_address']) ? true : false;
    
    $errors = [];
    
    if (empty($shipping_name)) $errors[] = "Name is required";
    if (empty($shipping_email)) $errors[] = "Email is required";
    if (empty($shipping_phone)) $errors[] = "Phone is required";
    if (empty($shipping_address)) $errors[] = "Address is required";
    if (empty($shipping_city)) $errors[] = "City is required";
    if (empty($shipping_state)) $errors[] = "State is required";
    if (empty($shipping_pincode)) $errors[] = "Pincode is required";
    
    if (!empty($shipping_pincode) && !preg_match('/^[0-9]{6}$/', $shipping_pincode)) {
        $errors[] = "Pincode must be 6 digits";
    }
    
    if (!empty($shipping_email) && !filter_var($shipping_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address";
    }
    
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            // Save/Update address in user profile if checkbox is checked
            if ($save_address) {
                $checkProfile = $pdo->prepare("SELECT id FROM user_profiles WHERE user_id = ?");
                $checkProfile->execute([$user_id]);
                $profileExists = $checkProfile->fetch();
                
                if ($profileExists) {
                    // Update existing profile
                    $updateProfile = $pdo->prepare("UPDATE user_profiles SET 
                        full_name = ?, phone = ?, address_line1 = ?, city = ?, 
                        state = ?, postal_code = ?, updated_at = NOW() 
                        WHERE user_id = ?");
                    $updateProfile->execute([
                        $shipping_name, $shipping_phone, $shipping_address, 
                        $shipping_city, $shipping_state, $shipping_pincode, $user_id
                    ]);
                } else {
                    // Insert new profile
                    $insertProfile = $pdo->prepare("INSERT INTO user_profiles 
                        (user_id, full_name, phone, address_line1, city, state, postal_code) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $insertProfile->execute([
                        $user_id, $shipping_name, $shipping_phone, $shipping_address, 
                        $shipping_city, $shipping_state, $shipping_pincode
                    ]);
                }
            }
            
            $stmt = $pdo->prepare("
                INSERT INTO orders (user_id, total_amount, status, shipping_name, shipping_email, 
                shipping_phone, shipping_address, shipping_city, shipping_state, shipping_pincode, 
                payment_method) 
                VALUES (?, ?, 'pending', ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $user_id, $total, $shipping_name, $shipping_email, $shipping_phone, 
                $shipping_address, $shipping_city, $shipping_state, $shipping_pincode, $payment_method
            ]);
            
            $order_id = $pdo->lastInsertId();
            
            $stmt = $pdo->prepare("
                INSERT INTO order_items (order_id, product_id, product_name, price, quantity) 
                VALUES (?, ?, ?, ?, ?)
            ");
            
            foreach($cart_products as $p) {
                $qty = $cart_items[$p['id']];
                
                if (isset($p['stock']) && is_numeric($p['stock']) && $p['stock'] < $qty) {
                    throw new Exception('Insufficient stock for product: ' . $p['name']);
                }
                
                $stmt->execute([$order_id, $p['id'], $p['name'], $p['price'], $qty]);
                
                $updateStock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $updateStock->execute([$qty, $p['id']]);
            }
            
            $pdo->commit();
            
            unset($_SESSION['cart']);
            
            header("Location: order_success.php?order_id=$order_id");
            exit;
            
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                try { $pdo->rollBack(); } catch (Exception $__) {}
            }
            
            error_log("Order processing error: " . $e->getMessage());
            
            $errors[] = "Order processing failed. Please try again.";
            
            if (in_array($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1', ['127.0.0.1', '::1', 'localhost'])) {
                $errors[] = 'Debug Info: ' . $e->getMessage();
            }
        }
    }
    
    if (!empty($errors)) {
        $_SESSION['checkout_errors'] = $errors;
        $_SESSION['checkout_form_data'] = [
            'shipping_name' => $shipping_name,
            'shipping_email' => $shipping_email,
            'shipping_phone' => $shipping_phone,
            'shipping_address' => $shipping_address,
            'shipping_city' => $shipping_city,
            'shipping_state' => $shipping_state,
            'shipping_pincode' => $shipping_pincode,
            'payment_method' => $payment_method
        ];
        header("Location: checkout.php");
        exit;
    }
}

$errors = $_SESSION['checkout_errors'] ?? [];
$form_data = $_SESSION['checkout_form_data'] ?? [];
unset($_SESSION['checkout_errors'], $_SESSION['checkout_form_data']);

require_once __DIR__ . '/includes/header.php';
?>

<style>
.saved-address-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
}
.saved-address-card h5 {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
}
.saved-address-card h5 i {
    margin-right: 10px;
    font-size: 1.3rem;
}
.saved-address-card p {
    margin: 5px 0;
    font-size: 14px;
}
.saved-address-card .badge {
    background: rgba(255, 255, 255, 0.3);
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    margin-top: 10px;
}
.btn-edit-address {
    background: white;
    color: #667eea;
    border: none;
    padding: 8px 20px;
    border-radius: 20px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-edit-address:hover {
    background: #f0f0f0;
    color: #764ba2;
    transform: translateY(-2px);
}
.use-saved-btn {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border: none;
    color: white;
    padding: 10px 25px;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.use-saved-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
    color: white;
}
.shipping-form-container {
    display: none;
}
.shipping-form-container.show {
    display: block;
}
.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}
#onlinePaymentOptions {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 4px solid #667eea;
    animation: slideDown 0.3s ease;
}
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
#upiMethod {
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    padding: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
}
#upiMethod:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}
.row {
    align-items: flex-start;
}
.order-summary-card {
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    border-radius: 15px;
    border: none;
}
.order-summary-card .card-header {
    border-radius: 15px 15px 0 0 !important;
}

/* Offers Dropdown in Order Summary */
.offers-dropdown .btn-offers-toggle {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 10px 15px;
    font-size: 0.9rem;
    border-radius: 8px;
    transition: all 0.3s ease;
    text-align: left;
}

.offers-dropdown .btn-offers-toggle:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.offers-dropdown .btn-offers-toggle i.bi-chevron-down {
    transition: transform 0.3s ease;
}

.offers-dropdown .btn-offers-toggle[aria-expanded="true"] i.bi-chevron-down {
    transform: rotate(180deg);
}

.offers-list-compact {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 10px;
}

.offer-item-mini {
    background: white;
    border-radius: 6px;
    padding: 8px 10px;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-left: 3px solid #e0e0e0;
    transition: all 0.3s ease;
}

.offer-item-mini:last-of-type {
    margin-bottom: 0;
}

.offer-item-mini.active {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    border-left-color: #28a745;
}

.offer-badge-mini {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 0.8rem;
    flex-shrink: 0;
}

.offer-item-mini.active .offer-badge-mini {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.offer-text-mini {
    flex: 1;
}

.offer-text-mini strong {
    display: block;
    font-size: 0.85rem;
    color: #333;
    margin-bottom: 2px;
}

.offer-text-mini small {
    font-size: 0.75rem;
    color: #666;
}

.offer-item-mini .badge {
    font-size: 0.7rem;
    padding: 3px 8px;
}

</style>

<div class="row">
    <!-- Order Summary - Right Column (Top) -->
    <div class="col-md-5 order-md-2 mb-4">
        <div class="card order-summary-card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">📋 Order Summary</h5>
            </div>
            <div class="card-body">
                <!-- Offers Dropdown Inside Order Summary -->
                <div class="offers-dropdown mb-3">
                    <button class="btn btn-offers-toggle w-100" type="button" data-bs-toggle="collapse" data-bs-target="#offersDropdownCheckout" aria-expanded="false">
                        <i class="bi bi-gift-fill"></i> View Available Offers (3)
                        <i class="bi bi-chevron-down float-end"></i>
                    </button>
                    
                    <div class="collapse mt-2" id="offersDropdownCheckout">
                        <div class="offers-list-compact">
                            <div class="offer-item-mini <?php echo $subtotal >= 500 ? 'active' : ''; ?>">
                                <span class="offer-badge-mini">5%</span>
                                <div class="offer-text-mini">
                                    <strong>5% OFF</strong>
                                    <small>Orders ≥ ₹500</small>
                                </div>
                                <?php if ($subtotal >= 500 && $subtotal < 750): ?>
                                    <span class="badge bg-success">Applied</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="offer-item-mini <?php echo $subtotal >= 750 ? 'active' : ''; ?>">
                                <span class="offer-badge-mini">7.5%</span>
                                <div class="offer-text-mini">
                                    <strong>7.5% OFF</strong>
                                    <small>Orders ≥ ₹750</small>
                                </div>
                                <?php if ($subtotal >= 750 && $subtotal < 1000): ?>
                                    <span class="badge bg-success">Applied</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="offer-item-mini <?php echo $subtotal >= 1000 ? 'active' : ''; ?>">
                                <span class="offer-badge-mini">10%</span>
                                <div class="offer-text-mini">
                                    <strong>10% OFF</strong>
                                    <small>Orders ≥ ₹1000</small>
                                </div>
                                <?php if ($subtotal >= 1000): ?>
                                    <span class="badge bg-success">Applied</span>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($subtotal < 500): ?>
                            <div class="alert alert-warning mt-2 mb-0 py-2" style="font-size: 0.75rem;">
                                <i class="bi bi-info-circle-fill"></i> Add ₹<?php echo number_format(500 - $subtotal, 2); ?> more for 5% off!
                            </div>
                            <?php elseif ($subtotal >= 500 && $subtotal < 750): ?>
                            <div class="alert alert-info mt-2 mb-0 py-2" style="font-size: 0.75rem;">
                                <i class="bi bi-info-circle-fill"></i> Add ₹<?php echo number_format(750 - $subtotal, 2); ?> more for 7.5% off!
                            </div>
                            <?php elseif ($subtotal >= 750 && $subtotal < 1000): ?>
                            <div class="alert alert-info mt-2 mb-0 py-2" style="font-size: 0.75rem;">
                                <i class="bi bi-info-circle-fill"></i> Add ₹<?php echo number_format(1000 - $subtotal, 2); ?> more for 10% off!
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <h6 class="mb-3">Items (<?php echo count($cart_products); ?>)</h6>
                <div style="max-height: 300px; overflow-y: auto;">
                    <?php foreach($cart_products as $p): ?>
                        <?php $qty = $cart_items[$p['id']]; ?>
                        <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                            <div>
                                <small><?php echo e($p['name']); ?></small><br>
                                <small class="text-muted">Qty: <?php echo $qty; ?> × ₹<?php echo number_format($p['price'], 2); ?></small>
                            </div>
                            <strong>₹<?php echo number_format($p['price'] * $qty, 2); ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <hr>
                
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span>₹<?php echo number_format($subtotal, 2); ?></span>
                </div>
                
                <div class="d-flex justify-content-between mb-2">
                    <span>Shipping:</span>
                    <span>₹<?php echo number_format($shipping, 2); ?></span>
                </div>
                
                <div class="d-flex justify-content-between mb-2">
                    <span>GST (2.5%):</span>
                    <span>₹<?php echo number_format($gst, 2); ?></span>
                </div>
                
                <div class="d-flex justify-content-between mb-2">
                    <span>SGST (2.5%):</span>
                    <span>₹<?php echo number_format($sgst, 2); ?></span>
                </div>
                
                <?php if ($discount > 0): ?>
                <div class="d-flex justify-content-between mb-2 text-success">
                    <span><i class="bi bi-tag-fill"></i> Discount (<?php echo $discount_percentage; ?>%):</span>
                    <span>-₹<?php echo number_format($discount, 2); ?></span>
                </div>
                <?php endif; ?>
                
                <hr>
                
                <div class="d-flex justify-content-between">
                    <strong class="fs-5">Total:</strong>
                    <strong class="fs-4 text-success">₹<?php echo number_format($total, 2); ?></strong>
                </div>
                
                <?php if ($discount > 0): ?>
                <div class="alert alert-success mt-2 mb-0 py-2">
                    <small><i class="bi bi-gift-fill"></i> <?php echo $discount_message; ?> applied!</small>
                </div>
                <?php endif; ?>
                
                <hr>
                
                <!-- Action Buttons in Order Summary -->
                <div class="d-grid gap-3">
                    <a href="cart.php" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-arrow-left"></i> Back to Cart
                    </a>
                    
                    <?php if ($profile): ?>
                        <!-- For saved address: button switches based on editing state -->
                        <button type="submit" form="savedAddressForm" class="btn btn-success btn-lg" id="savedAddressSubmitBtn">
                            <i class="bi bi-check-circle-fill"></i> Place Order
                        </button>
                        <button type="submit" form="shippingForm" class="btn btn-success btn-lg" id="manualFormSubmitBtn" style="display: none;">
                            <i class="bi bi-check-circle-fill"></i> Place Order
                        </button>
                    <?php else: ?>
                        <!-- For new users: simple submit button -->
                        <button type="submit" form="shippingForm" class="btn btn-success btn-lg">
                            <i class="bi bi-check-circle-fill"></i> Place Order
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Checkout Form - Left Column -->
    <div class="col-md-7 order-md-1">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <strong>Please correct the following errors:</strong>
                <ul class="mb-0 mt-2">
                    <?php foreach($errors as $error): ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($profile): ?>
            <!-- Saved Address Display -->
            <div class="saved-address-card" id="savedAddressCard">
                <h5><i class="bi bi-house-check-fill"></i> Your Saved Address</h5>
                <p><strong><?php echo htmlspecialchars($profile['full_name']); ?></strong></p>
                <p><i class="bi bi-telephone-fill"></i> <?php echo htmlspecialchars($profile['phone']); ?></p>
                <p><?php echo htmlspecialchars($profile['address_line1']); ?></p>
                <?php if ($profile['address_line2']): ?>
                    <p><?php echo htmlspecialchars($profile['address_line2']); ?></p>
                <?php endif; ?>
                <p><?php echo htmlspecialchars($profile['city']); ?>, <?php echo htmlspecialchars($profile['state']); ?> - <?php echo htmlspecialchars($profile['postal_code']); ?></p>
                <?php if ($profile['landmark']): ?>
                    <p><i class="bi bi-signpost-2"></i> Near: <?php echo htmlspecialchars($profile['landmark']); ?></p>
                <?php endif; ?>
                <span class="badge"><?php echo ucfirst($profile['address_type']); ?> Address</span>
                <div class="mt-3">
                    <button type="button" class="btn btn-edit-address" onclick="editAddress()">
                        <i class="bi bi-pencil-square"></i> Change Address
                    </button>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Hidden form fields for saved address -->
        <?php if ($profile): ?>
        <form method="POST" id="savedAddressForm">
            <input type="hidden" name="shipping_name" value="<?php echo htmlspecialchars($profile['full_name']); ?>">
            <input type="hidden" name="shipping_email" value="<?php echo htmlspecialchars($user['email']); ?>">
            <input type="hidden" name="shipping_phone" value="<?php echo htmlspecialchars($profile['phone']); ?>">
            <input type="hidden" name="shipping_address" value="<?php echo htmlspecialchars($profile['address_line1']); ?>">
            <input type="hidden" name="shipping_city" value="<?php echo htmlspecialchars($profile['city']); ?>">
            <input type="hidden" name="shipping_state" value="<?php echo htmlspecialchars($profile['state']); ?>">
            <input type="hidden" name="shipping_pincode" value="<?php echo htmlspecialchars($profile['postal_code']); ?>">
            <input type="hidden" name="payment_method" id="savedAddressPayment" value="cod">
        </form>
        <?php endif; ?>
        
        <!-- Shipping Information Form (shown only when no saved address OR when editing) -->
        <div class="shipping-form-container <?php echo !$profile ? 'show' : ''; ?>" id="shippingFormContainer">
            <form method="POST" id="shippingForm">
                <input type="hidden" name="payment_method" id="shippingFormPayment" value="cod">
            
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📦 Shipping Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="shipping_name" id="shipping_name" class="form-control" 
                                   value="<?php echo e($form_data['shipping_name'] ?? ($profile['full_name'] ?? $user['name'] ?? '')); ?>" 
                                   placeholder="Enter your full name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="shipping_email" id="shipping_email" class="form-control" 
                                   value="<?php echo e($form_data['shipping_email'] ?? $user['email'] ?? ''); ?>" 
                                   placeholder="your@email.com" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                        <input type="tel" name="shipping_phone" id="shipping_phone" class="form-control" 
                               value="<?php echo e($form_data['shipping_phone'] ?? ($profile['phone'] ?? '')); ?>"
                               placeholder="+91 1234567890" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Complete Address <span class="text-danger">*</span></label>
                        <textarea name="shipping_address" id="shipping_address" class="form-control" rows="3" 
                                  placeholder="House/Flat No, Building Name, Street, Locality" 
                                  required><?php echo e($form_data['shipping_address'] ?? ($profile['address_line1'] ?? '')); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">City <span class="text-danger">*</span></label>
                            <input type="text" name="shipping_city" id="shipping_city" class="form-control" 
                                   value="<?php echo e($form_data['shipping_city'] ?? ($profile['city'] ?? '')); ?>" 
                                   placeholder="City" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">State <span class="text-danger">*</span></label>
                            <input type="text" name="shipping_state" id="shipping_state" class="form-control" 
                                   value="<?php echo e($form_data['shipping_state'] ?? ($profile['state'] ?? '')); ?>" 
                                   placeholder="State" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Pincode <span class="text-danger">*</span></label>
                            <input type="text" name="shipping_pincode" id="shipping_pincode" class="form-control" 
                                   value="<?php echo e($form_data['shipping_pincode'] ?? ($profile['postal_code'] ?? '')); ?>"
                                   pattern="[0-9]{6}" maxlength="6" placeholder="000000" required>
                        </div>
                    </div>
                    
                    <?php if (!$profile): ?>
                    <div class="alert alert-info">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="save_address" id="save_address" checked>
                            <label class="form-check-label" for="save_address">
                                <i class="bi bi-bookmark-fill"></i> Save this address for future orders
                            </label>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="save_address" id="save_address">
                            <label class="form-check-label" for="save_address">
                                <i class="bi bi-arrow-repeat"></i> Update my saved address with these details
                            </label>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if ($profile): ?>
            <div class="d-flex justify-content-end mb-4">
                <button type="button" class="btn btn-outline-secondary" onclick="cancelEdit()">
                    <i class="bi bi-x-circle"></i> Cancel
                </button>
            </div>
            <?php endif; ?>
        </form>
        </div>
        
        <!-- Payment Method Section (Always visible) -->
        <div class="card mb-4" id="paymentSection">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">💳 Payment Method</h5>
            </div>
            <div class="card-body">
                <div class="form-check mb-3 p-3 border rounded">
                    <input class="form-check-input payment-radio" type="radio" name="payment_method_display" 
                           id="cod_display" value="cod" checked onchange="updatePaymentMethod('cod'); hideOnlineOptions()">
                    <label class="form-check-label w-100" for="cod_display">
                        <strong>💵 Cash on Delivery (COD)</strong>
                        <div class="text-muted small">Pay with cash when your order is delivered</div>
                    </label>
                </div>
                
                <div class="form-check mb-3 p-3 border rounded">
                    <input class="form-check-input payment-radio" type="radio" name="payment_method_display" 
                           id="online_display" value="online" onchange="updatePaymentMethod('online'); showOnlineOptions()">
                    <label class="form-check-label w-100" for="online_display">
                        <strong>💳 Online Payment (UPI)</strong>
                        <div class="text-muted small">Pay securely using UPI apps</div>
                    </label>
                    
                    <!-- UPI Options Dropdown -->
                    <div id="onlinePaymentOptions" class="mt-3" style="display: none;">
                        <label class="form-label"><strong>Select UPI App:</strong></label>
                        <select class="form-select" id="upiMethod" onchange="updateUPIMethod()">
                            <option value="gpay">📱 Google Pay (GPay)</option>
                            <option value="paytm">💰 Paytm</option>
                            <option value="phonepe">📞 PhonePe</option>
                        </select>
                    </div>
                </div>
                </div>
            </div>
        </div>
        
        <?php if ($profile): ?>
            <!-- Add payment method to saved address form -->
            <input type="hidden" name="payment_method" id="savedAddressPayment" value="cod">
        </form>
        <?php endif; ?>
        
    </div>
</div>

<script>
function updatePaymentMethod(method) {
    // Update payment method in both forms
    const savedAddressPayment = document.getElementById('savedAddressPayment');
    const shippingFormPayment = document.getElementById('shippingFormPayment');
    
    if (savedAddressPayment) {
        savedAddressPayment.value = method;
    }
    
    if (shippingFormPayment) {
        shippingFormPayment.value = method;
    }
}

function showOnlineOptions() {
    document.getElementById('onlinePaymentOptions').style.display = 'block';
}

function hideOnlineOptions() {
    document.getElementById('onlinePaymentOptions').style.display = 'none';
}

function updateUPIMethod() {
    const upiMethod = document.getElementById('upiMethod').value;
    console.log('Selected UPI method:', upiMethod);
    // You can store this value or use it for further processing
}

function editAddress() {
    // Hide the saved address card
    document.getElementById('savedAddressCard').style.display = 'none';
    
    // Show the shipping form container
    document.getElementById('shippingFormContainer').classList.add('show');
    
    // Switch submit buttons
    document.getElementById('savedAddressSubmitBtn').style.display = 'none';
    document.getElementById('manualFormSubmitBtn').style.display = 'inline-block';
    
    // Scroll to form
    document.getElementById('shippingFormContainer').scrollIntoView({ behavior: 'smooth', block: 'start' });
    
    // Focus on first field
    setTimeout(() => {
        document.getElementById('shipping_name').focus();
    }, 500);
}

function cancelEdit() {
    // Show the saved address card again
    document.getElementById('savedAddressCard').style.display = 'block';
    
    // Hide the shipping form container
    document.getElementById('shippingFormContainer').classList.remove('show');
    
    // Switch submit buttons back
    document.getElementById('savedAddressSubmitBtn').style.display = 'inline-block';
    document.getElementById('manualFormSubmitBtn').style.display = 'none';
    
    // Scroll to top
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

</div>
<footer class="footer">MedicoShop - Medical Products Delivery &copy; <?php echo date('Y'); ?></footer>
</body>
</html>
