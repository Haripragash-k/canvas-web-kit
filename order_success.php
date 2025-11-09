<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if (!is_logged_in()) { header('Location: login.php'); exit; }

$order_id = (int)($_GET['order_id'] ?? 0);
if ($order_id <= 0) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT o.* FROM orders o WHERE o.id = ? AND o.user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<div class="text-center my-5">
  <h2 class="text-success mb-3"> Order Placed Successfully!</h2>
  <p class="text-muted mb-4">Thank you for your order. Order ID: <strong>#<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?></strong></p>
</div>

<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card mb-4">
      <div class="card-header bg-primary text-white"><h5 class="mb-0">Order Details</h5></div>
      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-6">
            <p><strong>Order Date:</strong> <?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></p>
            <p><strong>Payment:</strong> <?php echo strtoupper($order['payment_method']); ?></p>
          </div>
          <div class="col-md-6">
            <p><strong>Status:</strong> <span class="badge bg-warning">PENDING</span></p>
          </div>
        </div>
        <hr>
        <h6 class="mb-3">Shipping Address:</h6>
        <address>
          <strong><?php echo e($order['shipping_name']); ?></strong><br>
          <?php echo e($order['shipping_address']); ?><br>
          <?php echo e($order['shipping_city']); ?>, <?php echo e($order['shipping_state']); ?> - <?php echo e($order['shipping_pincode']); ?><br>
          <strong>Phone:</strong> <?php echo e($order['shipping_phone']); ?><br>
          <strong>Email:</strong> <?php echo e($order['shipping_email']); ?>
        </address>
      </div>
    </div>
    
    <div class="card mb-4">
      <div class="card-header bg-success text-white"><h5 class="mb-0">Order Items</h5></div>
      <div class="card-body">
        <table class="table">
          <thead>
            <tr>
              <th>Product</th>
              <th>Price</th>
              <th>Quantity</th>
              <th class="text-end">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($order_items as $item): ?>
              <tr>
                <td><?php echo e($item['product_name']); ?></td>
                <td>₹<?php echo number_format($item['price'], 2); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td class="text-end">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="3" class="text-end">Total:</th>
              <th class="text-end text-success fs-5">₹<?php echo number_format($order['total_amount'], 2); ?></th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
    
    <div class="text-center mb-5">
      <a href="index.php" class="btn btn-primary me-2">Continue Shopping</a>
      <a href="my_orders.php" class="btn btn-outline-primary">View All Orders</a>
    </div>
  </div>
</div>

</div>
<footer class="footer">MedicoShop &copy; <?php echo date('Y'); ?></footer>
</body>
</html>
