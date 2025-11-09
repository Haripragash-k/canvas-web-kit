<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 12;
$offset = ($page - 1) * $per_page;

// Filter by category
$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Search functionality
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build WHERE clause
$where_conditions = [];
$params = [];

if ($category_filter > 0) {
    $where_conditions[] = "p.category_id = ?";
    $params[] = $category_filter;
}

if (!empty($search_query)) {
    $where_conditions[] = "(p.name LIKE ? OR p.short_desc LIKE ? OR p.description LIKE ?)";
    $search_param = "%$search_query%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

$where_clause = count($where_conditions) > 0 ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Count total products
$count_sql = "SELECT COUNT(*) FROM products p $where_clause";
if (count($params) > 0) {
    $count_stmt = $pdo->prepare($count_sql);
    $count_stmt->execute($params);
} else {
    $count_stmt = $pdo->query($count_sql);
}
$total_products = $count_stmt->fetchColumn();
$total_pages = ceil($total_products / $per_page);

// Get products
$products_sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id $where_clause ORDER BY p.id DESC LIMIT $per_page OFFSET $offset";
if (count($params) > 0) {
    $stmt = $pdo->prepare($products_sql);
    $stmt->execute($params);
} else {
    $stmt = $pdo->query($products_sql);
}
$products = $stmt->fetchAll();

// Get all categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
?>

<style>
/* Out of Stock Styles */
.out-of-stock-card {
    position: relative;
    opacity: 0.85;
}
.out-of-stock-img {
    filter: grayscale(100%);
    -webkit-filter: grayscale(100%);
    transition: filter 0.3s ease;
}
.out-of-stock-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(220, 53, 69, 0.95);
    color: white;
    padding: 5px 12px;
    border-radius: 15px;
    font-weight: 700;
    font-size: 0.75rem;
    z-index: 10;
    box-shadow: 0 3px 10px rgba(220, 53, 69, 0.4);
}
.product-img {
    transition: all 0.3s ease;
    height: 200px;
    object-fit: cover;
}
/* When stock is restored, image becomes colorful */
.product-img.restocked {
    filter: grayscale(0%) !important;
    -webkit-filter: grayscale(0%) !important;
}
</style>

<h2>All Medical Products</h2>

<!-- Search Bar -->
<div class="row mb-4">
  <div class="col-md-8 mx-auto">
    <form method="get" action="products.php" class="d-flex">
      <input type="text" name="search" class="form-control me-2" 
             placeholder="Search products (e.g., Paracetamol, Thermometer, Vitamin...)" 
             value="<?php echo e($search_query); ?>">
      <?php if ($category_filter > 0): ?>
        <input type="hidden" name="category" value="<?php echo $category_filter; ?>">
      <?php endif; ?>
      <button type="submit" class="btn btn-primary">🔍 Search</button>
      <?php if (!empty($search_query) || $category_filter > 0): ?>
        <a href="products.php" class="btn btn-secondary ms-2">Clear</a>
      <?php endif; ?>
    </form>
  </div>
</div>

<?php if (!empty($search_query)): ?>
  <div class="alert alert-info">
    Showing results for: <strong>"<?php echo e($search_query); ?>"</strong> (<?php echo $total_products; ?> products found)
  </div>
<?php endif; ?>

<!-- Category Filter -->
<div class="mb-4">
  <a href="products.php<?php echo !empty($search_query) ? '?search='.urlencode($search_query) : ''; ?>" 
     class="btn btn-sm <?php echo $category_filter == 0 ? 'btn-primary' : 'btn-outline-primary'; ?>">All Products</a>
  <?php foreach($categories as $cat): ?>
    <a href="products.php?category=<?php echo $cat['id']; ?><?php echo !empty($search_query) ? '&search='.urlencode($search_query) : ''; ?>" 
       class="btn btn-sm <?php echo $category_filter == $cat['id'] ? 'btn-primary' : 'btn-outline-primary'; ?>">
      <?php echo e($cat['name']); ?>
    </a>
  <?php endforeach; ?>
</div>

<!-- Products Display -->
<div class="row">
<?php if (count($products) > 0): ?>
  <?php foreach($products as $p): ?>
    <?php 
    $is_out_of_stock = ($p['stock'] <= 0);
    $card_class = $is_out_of_stock ? 'card mb-4 out-of-stock-card' : 'card mb-4';
    $img_class = $is_out_of_stock ? 'card-img-top product-img out-of-stock-img' : 'card-img-top product-img';
    ?>
    <div class="col-md-3 col-sm-6">
      <div class="<?php echo $card_class; ?>">
        <?php if ($is_out_of_stock): ?>
          <div class="out-of-stock-badge">Out of Stock</div>
        <?php endif; ?>
        <img src="<?php echo e($p['image_url']); ?>" class="<?php echo $img_class; ?>" alt="<?php echo e($p['name']); ?>">
        <div class="card-body">
          <h6 class="card-title"><?php echo e($p['name']); ?></h6>
          <p class="card-text"><small class="text-muted">📦 <?php echo e($p['category_name']); ?></small></p>
          <p class="card-text"><small><?php echo e($p['short_desc']); ?></small></p>
          <p class="card-text"><strong>₹ <?php echo e(number_format($p['price'],2)); ?></strong></p>
          <?php if ($p['stock'] > 0 && $p['stock'] <= 10): ?>
            <p class="text-warning mb-2" style="font-size: 0.75rem;"><i class="bi bi-exclamation-triangle-fill"></i> Only <?php echo $p['stock']; ?> left!</p>
          <?php endif; ?>
          
          <?php if ($is_out_of_stock): ?>
            <button class="btn btn-secondary btn-sm w-100 mt-2" disabled>
              <i class="bi bi-x-circle"></i> Out of Stock
            </button>
          <?php else: ?>
            <button onclick="addToCart(<?php echo $p['id']; ?>, '<?php echo e(addslashes($p['name'])); ?>')" class="btn btn-success btn-sm w-100 mt-2">🛒 Add to Cart</button>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
<?php else: ?>
  <div class="col-12">
    <div class="alert alert-warning">No products found in this category.</div>
  </div>
<?php endif; ?>
</div>

<!-- Pagination -->
<?php 
// Build query string for pagination
$query_params = [];
if ($category_filter > 0) $query_params[] = 'category='.$category_filter;
if (!empty($search_query)) $query_params[] = 'search='.urlencode($search_query);
$query_string = count($query_params) > 0 ? '&' . implode('&', $query_params) : '';
?>

<?php if ($total_pages > 1): ?>
<nav aria-label="Product pagination">
  <ul class="pagination justify-content-center">
    <?php if ($page > 1): ?>
      <li class="page-item">
        <a class="page-link" href="?page=<?php echo $page-1; ?><?php echo $query_string; ?>">Previous</a>
      </li>
    <?php endif; ?>
    
    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
      <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
        <a class="page-link" href="?page=<?php echo $i; ?><?php echo $query_string; ?>"><?php echo $i; ?></a>
      </li>
    <?php endfor; ?>
    
    <?php if ($page < $total_pages): ?>
      <li class="page-item">
        <a class="page-link" href="?page=<?php echo $page+1; ?><?php echo $query_string; ?>">Next</a>
      </li>
    <?php endif; ?>
  </ul>
</nav>
<?php endif; ?>

<!-- Toast Notification Container (Right Side) -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 11; margin-top: 60px;">
  <div id="cartToast" class="toast hide" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="3000">
    <div class="toast-header bg-success text-white">
      <strong class="me-auto">✓ Added to Cart</strong>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body">
      <div class="d-flex align-items-center mb-2">
        <span class="fs-3 me-2">🛒</span>
        <div>
          <strong id="toastProductName"></strong>
          <div class="text-muted small">Added to your cart</div>
        </div>
      </div>
      <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
        <span>Cart Total: <strong>₹<span id="toastCartTotal">0</span></strong></span>
        <span class="badge bg-primary"><span id="toastCartItems">0</span> items</span>
      </div>
    </div>
  </div>
</div>

<script>
function addToCart(productId, productName) {
  <?php if (!is_logged_in()): ?>
    window.location.href = 'login.php';
    return;
  <?php endif; ?>
  
  const formData = new FormData();
  formData.append('action', 'add');
  formData.append('product_id', productId);
  formData.append('qty', 1);
  
  fetch('add_to_cart_ajax.php', {
    method: 'POST',
    body: formData
  })
  .then(response => {
    console.log('Response status:', response.status);
    if (!response.ok) {
      throw new Error('HTTP error! status: ' + response.status);
    }
    return response.text(); // Get as text first
  })
  .then(text => {
    console.log('Raw response:', text);
    let data;
    try {
      data = JSON.parse(text);
      console.log('Parsed data:', data);
    } catch (e) {
      console.error('JSON Parse Error:', e);
      alert('Server error: Invalid JSON response');
      return;
    }
    
    if (data.success) {
      // Update toast content
      document.getElementById('toastProductName').textContent = data.product_name;
      document.getElementById('toastCartTotal').textContent = data.cart_total_price.toFixed(2);
      document.getElementById('toastCartItems').textContent = data.cart_total_items;
      
      // Update navbar cart count
      updateNavbarCart(data.cart_total_items);
      
      // Show toast notification (right side)
      const toastElement = document.getElementById('cartToast');
      const toast = new bootstrap.Toast(toastElement);
      toast.show();
    } else if (data.redirect) {
      window.location.href = data.redirect;
    } else {
      alert('Error: ' + (data.message || 'Unknown error'));
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('Error adding to cart. Please try again.');
  });
}

function updateNavbarCart(count) {
  // Update cart count in navbar
  const cartLinks = document.querySelectorAll('a[href="cart.php"]');
  cartLinks.forEach(link => {
    link.textContent = 'Cart (' + count + ')';
  });
}
</script>

</div>
<footer class="footer">MedicoShop - Medical Products Delivery &copy; <?php echo date('Y'); ?></footer>
</body></html>
