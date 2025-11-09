<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// Check if user is logged in for cart access
if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit;
}

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $product_id = (int)($_POST['product_id'] ?? 0);
        $qty = (int)($_POST['qty'] ?? 1);
        if ($product_id > 0) {
            add_to_cart($product_id, $qty);
            $_SESSION['success_message'] = 'Product added to cart!';
        }
        header('Location: cart.php');
        exit;
    }
    
    if ($action === 'update') {
        $cart_items = $_POST['qty'] ?? [];
        $updated_cart = [];
        foreach ($cart_items as $pid => $q) {
            $q = (int)$q;
            if ($q > 0) {
                $updated_cart[(int)$pid] = $q;
            }
        }
        update_cart($updated_cart);
        $_SESSION['success_message'] = 'Cart updated!';
        header('Location: cart.php');
        exit;
    }
    
    if ($action === 'remove') {
        $product_id = (int)($_POST['product_id'] ?? 0);
        if (isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
            $_SESSION['success_message'] = 'Product removed from cart!';
        }
        header('Location: cart.php');
        exit;
    }
}

require_once __DIR__ . '/includes/header.php';

$cart_items = $_SESSION['cart'] ?? [];
$cart_products = [];
$total = 0;

if (!empty($cart_items)) {
    $ids = array_keys($cart_items);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $cart_products = $stmt->fetchAll();
}
?>

<style>
.cart-page {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
    padding: 40px 0;
}

.cart-header {
    text-align: center;
    margin-bottom: 40px;
}

.cart-header h2 {
    font-size: 2.5rem;
    font-weight: 700;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 10px;
}

.cart-header p {
    color: #666;
    font-size: 1.1rem;
}

.cart-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    margin-bottom: 30px;
}

.table-responsive {
    border-radius: 10px;
    overflow: hidden;
}

.cart-table {
    margin-bottom: 0;
}

.cart-table thead {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.cart-table thead th {
    color: white;
    font-weight: 600;
    border: none;
    padding: 15px;
    vertical-align: middle;
}

.cart-table tbody tr {
    transition: all 0.3s ease;
    border-bottom: 1px solid #e0e0e0;
}

.cart-table tbody tr:hover {
    background-color: #f8f9fa;
    transform: scale(1.01);
}

.cart-table tbody td {
    padding: 20px 15px;
    vertical-align: middle;
}

.cart-product-img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    margin-right: 15px;
}

.product-name {
    font-weight: 600;
    color: #333;
}

.product-price {
    font-size: 1.1rem;
    font-weight: 600;
    color: #667eea;
}

.qty-input {
    width: 70px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    padding: 8px;
    text-align: center;
    font-weight: 600;
    transition: all 0.3s ease;
    border-left: none;
    border-right: none;
    border-radius: 0;
}

.qty-input:focus {
    border-color: #667eea;
    box-shadow: none;
    outline: none;
}

.quantity-control {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0;
}

.qty-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    width: 35px;
    height: 35px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
}

.qty-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.qty-btn:active {
    transform: scale(0.95);
}

.qty-minus {
    border-radius: 8px 0 0 8px;
}

.qty-plus {
    border-radius: 0 8px 8px 0;
}

.btn-update-cart {
    background: linear-gradient(135deg, #ffa726 0%, #fb8c00 100%);
    border: none;
    color: white;
    padding: 12px 40px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 1.05rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(255, 167, 38, 0.3);
}

.btn-update-cart:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 167, 38, 0.5);
    color: white;
}

.subtotal-price {
    font-size: 1.1rem;
    font-weight: 700;
    color: #333;
}

.btn-remove {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    border: none;
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-remove:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
    color: white;
}

.cart-table tfoot {
    background: #f8f9fa;
}

.cart-table tfoot th {
    padding: 20px 15px;
    font-size: 1.3rem;
    color: #333;
    border-top: 3px solid #667eea;
}

.total-amount {
    font-size: 1.5rem;
    font-weight: 700;
    color: #28a745;
}

.empty-cart {
    text-align: center;
    padding: 60px 20px;
}

.empty-cart i {
    font-size: 5rem;
    color: #ccc;
    margin-bottom: 20px;
}

.empty-cart h3 {
    color: #666;
    margin-bottom: 15px;
}

.btn-continue-shopping {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    padding: 12px 30px;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-continue-shopping:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    color: white;
}

.btn-checkout {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border: none;
    color: white;
    padding: 15px 40px;
    border-radius: 25px;
    font-size: 1.2rem;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-checkout:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(40, 167, 69, 0.4);
    color: white;
}

.cart-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 30px;
}

.alert {
    border-radius: 10px;
    padding: 15px 20px;
    margin-bottom: 25px;
}

.alert-success {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    border: none;
    color: #155724;
}

.alert-info {
    background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
    border: none;
    color: #0c5460;
}

@media (max-width: 768px) {
    .cart-product-img {
        width: 60px;
        height: 60px;
    }
    
    .cart-actions {
        flex-direction: column;
        gap: 15px;
    }
    
    .btn-checkout {
        width: 100%;
        text-align: center;
    }
    
    .cart-table tbody td {
        padding: 15px 10px;
        font-size: 0.9rem;
    }
    
    .quantity-control {
        flex-direction: row;
        justify-content: center;
    }
    
    .qty-btn {
        width: 30px;
        height: 30px;
        font-size: 0.9rem;
    }
    
    .qty-input {
        width: 50px;
        padding: 5px;
    }
}

/* Offers Dropdown Styles */
.offers-section {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    border: 1px solid #e0e0e0;
}

.offers-section h6 {
    color: #333;
    font-weight: 600;
}

.btn-offers-toggle {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 20px;
    padding: 6px 15px;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.btn-offers-toggle:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    color: white;
}

.btn-offers-toggle .offer-count {
    margin-right: 5px;
}

.btn-offers-toggle i {
    transition: transform 0.3s ease;
}

.btn-offers-toggle[aria-expanded="true"] i {
    transform: rotate(180deg);
}

.offers-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.offer-item-compact {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 15px;
    display: flex;
    align-items: center;
    gap: 15px;
    border-left: 4px solid #e0e0e0;
    transition: all 0.3s ease;
}

.offer-item-compact.active {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    border-left-color: #28a745;
}

.offer-badge-icon {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 0.95rem;
    flex-shrink: 0;
}

.offer-item-compact.active .offer-badge-icon {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.offer-info {
    flex: 1;
}

.offer-info strong {
    display: block;
    color: #333;
    font-size: 0.95rem;
    margin-bottom: 2px;
}

.offer-info small {
    color: #666;
    font-size: 0.85rem;
}

.offer-item-compact .badge {
    font-size: 0.75rem;
    padding: 5px 10px;
}

</style>

<div class="cart-page">
    <div class="container">
        <div class="cart-header">
            <h2><i class="bi bi-cart-fill"></i> Shopping Cart</h2>
            <p>Review your items before checkout</p>
        </div>

<?php if (isset($_SESSION['success_message'])): ?>
  <div class="alert alert-success alert-dismissible fade show">
      <i class="bi bi-check-circle-fill"></i> <?php echo e($_SESSION['success_message']); unset($_SESSION['success_message']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<?php if (empty($cart_products)): ?>
  <div class="cart-card">
    <div class="empty-cart">
        <i class="bi bi-cart-x"></i>
        <h3>Your cart is empty</h3>
        <p class="text-muted mb-4">Looks like you haven't added any items to your cart yet.</p>
        <a href="products.php" class="btn-continue-shopping">
            <i class="bi bi-arrow-left"></i> Start Shopping
        </a>
    </div>
  </div>
<?php else: ?>
  <form method="post">
    <input type="hidden" name="action" value="update">
    <div class="cart-card">
      <div class="table-responsive">
        <table class="table cart-table">
          <thead>
            <tr>
              <th>Product</th>
              <th>Price</th>
              <th>Quantity</th>
              <th>Subtotal</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($cart_products as $p): ?>
              <?php
                $qty = $cart_items[$p['id']];
                $subtotal = $p['price'] * $qty;
                $total += $subtotal;
              ?>
              <tr>
                <td>
                  <div class="d-flex align-items-center">
                    <img src="<?php echo e($p['image_url']); ?>" alt="<?php echo e($p['name']); ?>" class="cart-product-img">
                    <span class="product-name"><?php echo e($p['name']); ?></span>
                  </div>
                </td>
                <td class="product-price">₹<?php echo e(number_format($p['price'],2)); ?></td>
                <td>
                  <div class="quantity-control">
                    <button type="button" class="qty-btn qty-minus" onclick="updateQuantity(<?php echo $p['id']; ?>, -1)">
                      <i class="bi bi-dash"></i>
                    </button>
                    <input type="number" id="qty-<?php echo $p['id']; ?>" name="qty[<?php echo $p['id']; ?>]" value="<?php echo $qty; ?>" min="1" max="99" class="form-control qty-input" onchange="calculateSubtotal(<?php echo $p['id']; ?>, <?php echo $p['price']; ?>)">
                    <button type="button" class="qty-btn qty-plus" onclick="updateQuantity(<?php echo $p['id']; ?>, 1)">
                      <i class="bi bi-plus"></i>
                    </button>
                  </div>
                </td>
                <td class="subtotal-price" id="subtotal-<?php echo $p['id']; ?>">₹<?php echo e(number_format($subtotal,2)); ?></td>
                <td>
                  <form method="post" style="display:inline;">
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                    <button type="submit" class="btn btn-remove" onclick="return confirm('Remove this item from cart?')">
                        <i class="bi bi-trash"></i> Remove
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="3" class="text-end">Total Amount:</th>
              <th class="total-amount">₹<?php echo e(number_format($total,2)); ?></th>
              <th></th>
            </tr>
          </tfoot>
        </table>
      </div>
      
      <!-- Offers Dropdown -->
      <div class="offers-section mt-4">
          <div class="d-flex align-items-center justify-content-between">
              <h6 class="mb-0"><i class="bi bi-gift-fill text-primary"></i> Available Offers</h6>
              <button class="btn btn-sm btn-offers-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#offersDropdown" aria-expanded="false">
                  <span class="offer-count">3 Offers</span>
                  <i class="bi bi-chevron-down"></i>
              </button>
          </div>
          
          <div class="collapse mt-3" id="offersDropdown">
              <div class="offers-list">
                  <div class="offer-item-compact <?php echo $total >= 500 ? 'active' : ''; ?>">
                      <div class="offer-badge-icon">5%</div>
                      <div class="offer-info">
                          <strong>Get 5% OFF</strong>
                          <small>On orders above ₹500</small>
                      </div>
                      <?php if ($total >= 500 && $total < 750): ?>
                          <span class="badge bg-success">Applied</span>
                      <?php endif; ?>
                  </div>
                  
                  <div class="offer-item-compact <?php echo $total >= 750 ? 'active' : ''; ?>">
                      <div class="offer-badge-icon">7.5%</div>
                      <div class="offer-info">
                          <strong>Get 7.5% OFF</strong>
                          <small>On orders above ₹750</small>
                      </div>
                      <?php if ($total >= 750 && $total < 1000): ?>
                          <span class="badge bg-success">Applied</span>
                      <?php endif; ?>
                  </div>
                  
                  <div class="offer-item-compact <?php echo $total >= 1000 ? 'active' : ''; ?>">
                      <div class="offer-badge-icon">10%</div>
                      <div class="offer-info">
                          <strong>Get 10% OFF</strong>
                          <small>On orders above ₹1000</small>
                      </div>
                      <?php if ($total >= 1000): ?>
                          <span class="badge bg-success">Applied</span>
                      <?php endif; ?>
                  </div>
              </div>
              
              <?php if ($total < 500): ?>
              <div class="alert alert-info mt-3 mb-0 py-2">
                  <small><i class="bi bi-info-circle-fill"></i> Add ₹<?php echo number_format(500 - $total, 2); ?> more to unlock 5% discount!</small>
              </div>
              <?php elseif ($total >= 500 && $total < 750): ?>
              <div class="alert alert-success mt-3 mb-0 py-2">
                  <small><i class="bi bi-check-circle-fill"></i> 5% discount unlocked! Add ₹<?php echo number_format(750 - $total, 2); ?> for 7.5% off!</small>
              </div>
              <?php elseif ($total >= 750 && $total < 1000): ?>
              <div class="alert alert-success mt-3 mb-0 py-2">
                  <small><i class="bi bi-check-circle-fill"></i> 7.5% discount unlocked! Add ₹<?php echo number_format(1000 - $total, 2); ?> for 10% off!</small>
              </div>
              <?php elseif ($total >= 1000): ?>
              <div class="alert alert-success mt-3 mb-0 py-2">
                  <small><i class="bi bi-trophy-fill"></i> Maximum 10% discount unlocked!</small>
              </div>
              <?php endif; ?>
          </div>
      </div>
    </div>
    
    <div class="cart-actions">
      <a href="products.php" class="btn-continue-shopping">
        <i class="bi bi-arrow-left"></i> Continue Shopping
      </a>
      <a href="checkout.php" class="btn-checkout">
        Proceed to Checkout <i class="bi bi-arrow-right"></i>
      </a>
    </div>
  </form>
<?php endif; ?>

    </div>
</div>

</div>
<footer class="footer">MedicoShop - Medical Products Delivery &copy; <?php echo date('Y'); ?></footer>

<script>
// Update quantity with +/- buttons
function updateQuantity(productId, change) {
    const input = document.getElementById('qty-' + productId);
    let currentQty = parseInt(input.value);
    let newQty = currentQty + change;
    
    // Ensure quantity stays within bounds
    if (newQty < 1) newQty = 1;
    if (newQty > 99) newQty = 99;
    
    input.value = newQty;
    
    // Get price from the product row
    const row = input.closest('tr');
    const priceText = row.querySelector('.product-price').textContent;
    const price = parseFloat(priceText.replace('₹', '').replace(',', ''));
    
    // Update subtotal
    calculateSubtotal(productId, price);
    
    // Auto-submit form to update cart on server
    setTimeout(() => {
        document.querySelector('form[method="post"]').submit();
    }, 500);
}

// Calculate and update subtotal for a product
function calculateSubtotal(productId, price) {
    const input = document.getElementById('qty-' + productId);
    const qty = parseInt(input.value);
    const subtotal = price * qty;
    
    // Update the subtotal display
    const subtotalElement = document.getElementById('subtotal-' + productId);
    subtotalElement.textContent = '₹' + subtotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    
    // Recalculate total
    updateCartTotal();
}

// Update cart total
function updateCartTotal() {
    let total = 0;
    const subtotalElements = document.querySelectorAll('.subtotal-price');
    
    subtotalElements.forEach(element => {
        const subtotalText = element.textContent.replace('₹', '').replace(',', '');
        total += parseFloat(subtotalText);
    });
    
    // Update total display
    const totalElement = document.querySelector('.total-amount');
    if (totalElement) {
        totalElement.textContent = '₹' + total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }
}
</script>

</body></html>
