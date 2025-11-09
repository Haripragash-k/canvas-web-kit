<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if (!is_logged_in()) { header('Location: login.php'); exit; }

$stmt = $pdo->prepare("
  SELECT o.*, COUNT(oi.id) as item_count 
  FROM orders o 
  LEFT JOIN order_items oi ON o.id = oi.order_id 
  WHERE o.user_id = ? 
  GROUP BY o.id 
  ORDER BY o.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<style>
    .orders-page {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        padding: 40px 0;
        margin: -30px -15px 0 -15px;
        min-height: calc(100vh - 200px);
    }
    .orders-header {
        text-align: center;
        margin-bottom: 40px;
        padding: 30px 0;
    }
    .orders-header h2 {
        font-size: 2.5rem;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 10px;
    }
    .orders-header p {
        font-size: 1.1rem;
        color: #666;
    }
    .no-orders {
        background: white;
        border-radius: 20px;
        padding: 60px 40px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    .no-orders i {
        font-size: 5rem;
        color: #667eea;
        margin-bottom: 20px;
    }
    .no-orders h3 {
        color: #333;
        margin-bottom: 15px;
    }
    .no-orders p {
        color: #666;
        font-size: 1.1rem;
        margin-bottom: 25px;
    }
    .no-orders .btn {
        padding: 12px 40px;
        font-size: 1.1rem;
        border-radius: 50px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        transition: all 0.3s ease;
    }
    .no-orders .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
    }
    .orders-table-wrapper {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    .orders-table {
        margin-bottom: 0;
    }
    .orders-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    .orders-table thead th {
        border: none;
        padding: 18px 15px;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.9rem;
        letter-spacing: 0.5px;
    }
    .orders-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #f0f0f0;
    }
    .orders-table tbody tr:hover {
        background: linear-gradient(135deg, #f8f9ff 0%, #f5f7ff 100%);
        transform: scale(1.01);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.1);
    }
    .orders-table tbody td {
        padding: 20px 15px;
        vertical-align: middle;
        font-size: 0.95rem;
    }
    .order-id {
        font-weight: 700;
        color: #667eea;
        font-size: 1.1rem;
    }
    .order-date {
        color: #666;
        font-size: 0.9rem;
    }
    .order-items {
        color: #333;
    }
    .order-total {
        font-weight: 700;
        color: #333;
        font-size: 1.05rem;
    }
    .payment-method {
        display: inline-block;
        padding: 5px 12px;
        background: #f0f0f0;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #555;
    }
    .status-badge {
        padding: 8px 18px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
    }
    .status-pending {
        background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%);
        color: #856404;
    }
    .status-processing {
        background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
        color: #fff;
    }
    .status-shipped {
        background: linear-gradient(135deg, #a29bfe 0%, #6c5ce7 100%);
        color: #fff;
    }
    .status-delivered {
        background: linear-gradient(135deg, #55efc4 0%, #00b894 100%);
        color: #fff;
    }
    .status-cancelled {
        background: linear-gradient(135deg, #ff7675 0%, #d63031 100%);
        color: #fff;
    }
    @media (max-width: 768px) {
        .orders-table {
            font-size: 0.85rem;
        }
        .orders-table thead th,
        .orders-table tbody td {
            padding: 12px 8px;
        }
        .orders-header h2 {
            font-size: 2rem;
        }
    }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="orders-page">
    <div class="container">
        <div class="orders-header">
            <h2><i class="bi bi-box-seam"></i> My Orders</h2>
            <p>Track and manage all your orders</p>
        </div>

        <?php if (empty($orders)): ?>
            <div class="no-orders">
                <i class="bi bi-bag-x"></i>
                <h3>No Orders Yet</h3>
                <p>You haven't placed any orders. Start shopping now!</p>
                <a href="products.php" class="btn btn-primary">
                    <i class="bi bi-cart-fill"></i> Browse Products
                </a>
            </div>
        <?php else: ?>
            <div class="orders-table-wrapper">
                <div class="table-responsive">
                    <table class="table orders-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($orders as $order): ?>
                                <?php
                                    $statusClasses = [
                                        'pending' => 'status-pending',
                                        'processing' => 'status-processing',
                                        'shipped' => 'status-shipped',
                                        'delivered' => 'status-delivered',
                                        'cancelled' => 'status-cancelled'
                                    ];
                                    $statusClass = $statusClasses[$order['status']] ?? 'status-pending';
                                ?>
                                <tr>
                                    <td class="order-id">#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                    <td class="order-date">
                                        <i class="bi bi-calendar3"></i>
                                        <?php echo date('d M Y', strtotime($order['created_at'])); ?>
                                    </td>
                                    <td class="order-items">
                                        <i class="bi bi-box"></i>
                                        <?php echo $order['item_count']; ?> item(s)
                                    </td>
                                    <td class="order-total">
                                        <i class="bi bi-currency-rupee"></i><?php echo number_format($order['total_amount'], 2); ?>
                                    </td>
                                    <td>
                                        <span class="payment-method">
                                            <i class="bi bi-wallet2"></i>
                                            <?php echo strtoupper($order['payment_method']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-badge <?php echo $statusClass; ?>">
                                            <?php echo strtoupper($order['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

</div>
<footer class="footer mt-0 bg-dark text-white">
    <div class="text-center p-4">
        <p class="mb-0">MedicoShop - Medical Products Delivery &copy; <?php echo date('Y'); ?></p>
        <p class="mb-0"><small>Your Health, Our Priority</small></p>
    </div>
</footer>
</body>
</html>
