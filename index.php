<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC LIMIT 6");
$products = $stmt->fetchAll();
?>

<style>
/* Home Page Header */
.home-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px;
    padding: 40px;
    margin-bottom: 30px;
    color: white;
    box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
    position: relative;
    overflow: hidden;
}
.home-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}
.home-hero::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -5%;
    width: 200px;
    height: 200px;
    background: rgba(255, 255, 255, 0.08);
    border-radius: 50%;
}
.hero-content {
    position: relative;
    z-index: 2;
}
.hero-content h1 {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 15px;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}
.hero-content p {
    font-size: 1.1rem;
    margin-bottom: 0;
    opacity: 0.95;
}
.hero-features {
    display: flex;
    gap: 30px;
    margin-top: 20px;
    flex-wrap: wrap;
}
.hero-feature {
    display: flex;
    align-items: center;
    gap: 10px;
}
.hero-feature i {
    font-size: 1.5rem;
    opacity: 0.9;
}

/* Compact Prescription Section */
.prescription-section {
    margin-bottom: 30px;
}
.prescription-compact {
    background: white;
    border: 2px solid #667eea;
    border-radius: 12px;
    padding: 15px;
    box-shadow: 0 3px 15px rgba(102, 126, 234, 0.15);
    transition: all 0.3s ease;
}
.prescription-compact:hover {
    box-shadow: 0 5px 25px rgba(102, 126, 234, 0.25);
    transform: translateY(-2px);
}
.prescription-mini-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
    padding-bottom: 12px;
    border-bottom: 2px solid #f0f0f0;
}
.prescription-mini-header h5 {
    margin: 0;
    color: #667eea;
    font-weight: 700;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    gap: 8px;
}
.prescription-mini-header i {
    font-size: 1.3rem;
}
.upload-mini-zone {
    border: 2px dashed #667eea;
    border-radius: 8px;
    padding: 15px;
    text-align: center;
    background: #f8f9fa;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: 10px;
}
.upload-mini-zone:hover {
    background: #e9ecef;
    border-color: #764ba2;
}
.upload-mini-zone i {
    font-size: 2rem;
    color: #667eea;
    margin-bottom: 5px;
}
.upload-mini-zone p {
    margin: 0;
    font-size: 0.85rem;
    color: #666;
}
.mini-file-info {
    display: none;
    padding: 8px;
    background: #d4edda;
    border: 1px solid #c3e6cb;
    border-radius: 6px;
    margin-bottom: 8px;
    font-size: 0.85rem;
}
.mini-file-info.show {
    display: block;
}
.btn-mini-upload {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    padding: 8px 20px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}
.btn-mini-upload:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    color: white;
}
.mini-form-group {
    margin-bottom: 8px;
}
.mini-form-group label {
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 3px;
    color: #333;
}
.mini-form-group input,
.mini-form-group textarea {
    border-radius: 6px;
    border: 1px solid #ddd;
    padding: 6px 10px;
    font-size: 0.85rem;
}
.mini-form-group input:focus,
.mini-form-group textarea:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.15rem rgba(102, 126, 234, 0.15);
}
.prescription-note {
    font-size: 0.75rem;
    color: #666;
    margin-top: 8px;
    padding: 8px;
    background: #f8f9fa;
    border-radius: 6px;
    border-left: 3px solid #667eea;
}

/* Toast Notification Styles */
.toast-container {
    position: fixed;
    top: 80px;
    right: 20px;
    z-index: 9999;
}

.custom-toast {
    min-width: 300px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    padding: 15px 20px;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 12px;
    animation: slideInRight 0.4s ease, fadeOut 0.4s ease 4.6s;
    border-left: 4px solid #28a745;
}

.custom-toast.success {
    border-left-color: #28a745;
}

.custom-toast.warning {
    border-left-color: #ffc107;
}

.custom-toast.error {
    border-left-color: #dc3545;
}

.custom-toast .toast-icon {
    font-size: 24px;
    flex-shrink: 0;
}

.custom-toast.success .toast-icon {
    color: #28a745;
}

.custom-toast.warning .toast-icon {
    color: #ffc107;
}

.custom-toast.error .toast-icon {
    color: #dc3545;
}

.custom-toast .toast-content {
    flex: 1;
}

.custom-toast .toast-title {
    font-weight: 600;
    font-size: 0.95rem;
    margin-bottom: 3px;
    color: #333;
}

.custom-toast .toast-message {
    font-size: 0.85rem;
    color: #666;
    margin: 0;
}

.custom-toast .toast-close {
    background: none;
    border: none;
    font-size: 20px;
    color: #999;
    cursor: pointer;
    padding: 0;
    margin-left: 10px;
    transition: color 0.2s;
}

.custom-toast .toast-close:hover {
    color: #333;
}

@keyframes slideInRight {
    from {
        transform: translateX(400px);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes fadeOut {
    to {
        opacity: 0;
        transform: translateX(400px);
    }
}

.prescription-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    color: white;
}
.prescription-header {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
}
.prescription-header i {
    font-size: 2rem;
    margin-right: 12px;
}
.prescription-header h3 {
    margin: 0;
    font-weight: 700;
    font-size: 1.4rem;
}
.prescription-content {
    background: white;
    border-radius: 12px;
    padding: 20px;
}
.upload-zone {
    border: 2px dashed #667eea;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    background: #f8f9fa;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: 15px;
}
.upload-zone:hover {
    background: #e9ecef;
    border-color: #764ba2;
    transform: translateY(-2px);
}
.upload-zone i {
    font-size: 2.5rem;
    color: #667eea;
    display: block;
    margin-bottom: 8px;
}
.upload-zone h6 {
    margin: 0 0 5px 0;
    color: #333;
    font-weight: 600;
}
.upload-zone p {
    margin: 0;
    color: #666;
    font-size: 0.85rem;
}
.file-info {
    display: none;
    padding: 12px;
    background: #d4edda;
    border: 1px solid #c3e6cb;
    border-radius: 8px;
    margin-bottom: 12px;
    font-size: 0.9rem;
}
.file-info.show {
    display: block;
}
.btn-upload {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    padding: 10px 30px;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-upload:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    color: white;
}
.prescription-tips {
    background: rgba(255, 255, 255, 0.15);
    border-radius: 8px;
    padding: 12px;
    margin-top: 15px;
    font-size: 0.85rem;
}
.prescription-tips ul {
    margin: 5px 0 0 0;
    padding-left: 20px;
}
.prescription-tips li {
    margin-bottom: 3px;
}
.form-control {
    border-radius: 8px;
    border: 2px solid #e0e0e0;
    padding: 8px 12px;
}
.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}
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
    top: 15px;
    right: 15px;
    background: rgba(220, 53, 69, 0.95);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 700;
    font-size: 0.85rem;
    z-index: 10;
    box-shadow: 0 3px 10px rgba(220, 53, 69, 0.4);
}
.product-img {
    transition: all 0.3s ease;
}
/* When stock is restored, image becomes colorful */
.product-img.restocked {
    filter: grayscale(0%) !important;
    -webkit-filter: grayscale(0%) !important;
}
</style>

<!-- Modern Hero Header -->
<div class="home-hero">
    <div class="hero-content">
        <h1>🏥 Welcome to Medico</h1>
        <p>Your Trusted Medical Products Delivery Partner - Order medicines, medical equipment, and healthcare products with fast home delivery!</p>
        <div class="hero-features">
            <div class="hero-feature">
                <i class="bi bi-truck"></i>
                <span><strong>Fast Delivery</strong></span>
            </div>
            <div class="hero-feature">
                <i class="bi bi-shield-check"></i>
                <span><strong>100% Genuine</strong></span>
            </div>
            <div class="hero-feature">
                <i class="bi bi-cash-coin"></i>
                <span><strong>Best Prices</strong></span>
            </div>
            <div class="hero-feature">
                <i class="bi bi-headset"></i>
                <span><strong>24/7 Support</strong></span>
            </div>
        </div>
    </div>
</div>

<?php if (is_logged_in()): ?>
<!-- Compact Prescription Upload -->
<div class="prescription-section">
    <div class="prescription-compact">
        <div class="prescription-mini-header">
            <h5><i class="bi bi-file-earmark-medical-fill"></i> Upload Prescription</h5>
        </div>
        
        <form id="prescriptionForm" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-4">
                    <div class="upload-mini-zone" onclick="document.getElementById('prescriptionFile').click()">
                        <i class="bi bi-cloud-upload"></i>
                        <p><strong>Click to Upload</strong><br>JPG, PNG, PDF (Max 5MB)</p>
                    </div>
                    <input type="file" id="prescriptionFile" name="prescription_file" accept=".jpg,.jpeg,.png,.gif,.pdf" style="display: none;" required>
                    
                    <div class="mini-file-info" id="fileInfo">
                        <i class="bi bi-check-circle-fill" style="color: #28a745;"></i>
                        <span id="fileName"></span> (<span id="fileSize"></span>)
                    </div>
                </div>
                
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-6 mini-form-group">
                            <label>Patient Name *</label>
                            <input type="text" name="patient_name" class="form-control form-control-sm" placeholder="Enter name" required>
                        </div>
                        <div class="col-md-6 mini-form-group">
                            <label>Phone Number *</label>
                            <input type="tel" name="phone_number" class="form-control form-control-sm" placeholder="10-digit number" pattern="[0-9]{10}" required>
                        </div>
                        <div class="col-12 mini-form-group">
                            <label>Notes (Optional)</label>
                            <textarea name="notes" class="form-control form-control-sm" rows="1" placeholder="Special instructions..."></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-mini-upload w-100">
                                <i class="bi bi-upload"></i> Upload Prescription
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="prescription-note">
                <i class="bi bi-info-circle"></i> Our pharmacist will verify your prescription within 24 hours. Ensure it's clear and includes doctor's signature.
            </div>
            
            <div id="uploadStatus" style="margin-top: 10px;"></div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Toast Notification Container -->
<div class="toast-container" id="toastContainer"></div>

<div class="row">
<?php foreach($products as $p): ?>
  <?php 
  $is_out_of_stock = ($p['stock'] <= 0);
  $card_class = $is_out_of_stock ? 'card mb-4 out-of-stock-card' : 'card mb-4';
  $img_class = $is_out_of_stock ? 'card-img-top product-img out-of-stock-img' : 'card-img-top product-img';
  ?>
  <div class="col-md-4">
    <div class="<?php echo $card_class; ?>">
      <?php if ($is_out_of_stock): ?>
        <div class="out-of-stock-badge">Out of Stock</div>
      <?php endif; ?>
      <img src="<?php echo e($p['image_url']); ?>" class="<?php echo $img_class; ?>" alt="<?php echo e($p['name']); ?>">
      <div class="card-body">
        <h5 class="card-title"><?php echo e($p['name']); ?></h5>
        <p class="card-text"><small class="text-muted">Category: <?php echo e($p['category_name']); ?></small></p>
        <p class="card-text"><?php echo e($p['short_desc']); ?></p>
        <p class="card-text"><strong>₹ <?php echo e(number_format($p['price'],2)); ?></strong></p>
        <?php if ($p['stock'] > 0 && $p['stock'] <= 10): ?>
          <p class="text-warning mb-2"><small><i class="bi bi-exclamation-triangle-fill"></i> Only <?php echo $p['stock']; ?> left in stock!</small></p>
        <?php endif; ?>
        
        <?php if ($is_out_of_stock): ?>
          <button class="btn btn-secondary w-100" disabled>
            <i class="bi bi-x-circle"></i> Out of Stock
          </button>
        <?php else: ?>
          <button onclick="addToCart(<?php echo $p['id']; ?>, '<?php echo e(addslashes($p['name'])); ?>')" class="btn btn-success w-100">
            🛒 Add to Cart
          </button>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>

<div class="text-center my-4">
  <a href="products.php" class="btn btn-success btn-lg">View More Products →</a>
</div>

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
      // Handle out of stock or other errors
      let errorMessage = data.message || 'Unable to add to cart';
      if (data.out_of_stock) {
        errorMessage = '❌ ' + errorMessage + ' Product is currently unavailable.';
      } else if (data.stock_limit) {
        errorMessage = '⚠️ ' + errorMessage;
      }
      alert(errorMessage);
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

// Toast Notification Function
function showToast(type, title, message) {
    const toastContainer = document.getElementById('toastContainer');
    
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `custom-toast ${type}`;
    
    // Icon based on type
    let icon = '';
    if (type === 'success') icon = 'bi-check-circle-fill';
    else if (type === 'warning') icon = 'bi-exclamation-triangle-fill';
    else if (type === 'error') icon = 'bi-x-circle-fill';
    
    toast.innerHTML = `
        <i class="bi ${icon} toast-icon"></i>
        <div class="toast-content">
            <div class="toast-title">${title}</div>
            <p class="toast-message">${message}</p>
        </div>
        <button class="toast-close" onclick="this.parentElement.remove()">×</button>
    `;
    
    toastContainer.appendChild(toast);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        toast.remove();
    }, 5000);
}
</script>

<script>
// Check if user returned from profile page after saving address
window.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const addressSaved = sessionStorage.getItem('addressSaved');
    const pendingData = sessionStorage.getItem('pendingPrescription');
    
    if (urlParams.get('upload') === 'pending' && addressSaved === 'true' && pendingData) {
        // Clear the flags
        sessionStorage.removeItem('addressSaved');
        sessionStorage.removeItem('pendingPrescription');
        
        // Parse the stored data
        const data = JSON.parse(pendingData);
        
        // Show success message
        const uploadStatus = document.getElementById('uploadStatus');
        if (uploadStatus) {
            uploadStatus.innerHTML = `
                <div class="alert alert-success">
                    <h5><i class="bi bi-check-circle-fill"></i> Address Saved Successfully!</h5>
                    <p>Your address has been saved. Please upload your prescription again.</p>
                    <p><strong>Note:</strong> You'll need to select the prescription file again for security reasons.</p>
                </div>
            `;
            
            // Pre-fill the form fields
            document.querySelector('input[name="patient_name"]').value = data.patient_name || '';
            document.querySelector('input[name="phone_number"]').value = data.phone_number || '';
            document.querySelector('textarea[name="notes"]').value = data.notes || '';
            
            // Scroll to prescription section
            document.querySelector('.prescription-section')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
});

// Prescription Upload Handler
document.getElementById('prescriptionFile')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        document.getElementById('fileName').textContent = file.name;
        document.getElementById('fileSize').textContent = formatFileSize(file.size);
        document.getElementById('fileInfo').classList.add('show');
    }
});

// Drag and drop functionality
const uploadZone = document.querySelector('.upload-zone');
if (uploadZone) {
    uploadZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadZone.style.background = '#e9ecef';
    });

    uploadZone.addEventListener('dragleave', () => {
        uploadZone.style.background = '#f8f9fa';
    });

    uploadZone.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadZone.style.background = '#f8f9fa';
        
        const file = e.dataTransfer.files[0];
        if (file) {
            const fileInput = document.getElementById('prescriptionFile');
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            fileInput.files = dataTransfer.files;
            
            // Trigger change event
            fileInput.dispatchEvent(new Event('change'));
        }
    });
}

// Form submission
document.getElementById('prescriptionForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const uploadStatus = document.getElementById('uploadStatus');
    const submitBtn = this.querySelector('button[type="submit"]');
    
    // Disable submit button
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Uploading...';
    
    // Show uploading status
    uploadStatus.innerHTML = '<div class="alert alert-info"><i class="bi bi-hourglass-split"></i> Uploading prescription...</div>';
    
    fetch('upload_prescription.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show toast notification
            showToast('success', 'Upload Successful!', `Prescription #${data.prescription_number} uploaded. We'll review it within 24 hours.`);
            
            uploadStatus.innerHTML = `
                <div class="alert alert-success">
                    <h5><i class="bi bi-check-circle-fill"></i> Upload Successful!</h5>
                    <p><strong>Prescription Number:</strong> ${data.prescription_number}</p>
                    <p>Your prescription has been uploaded successfully. Our pharmacist will review it and contact you within 24 hours.</p>
                </div>
            `;
            // Reset form
            document.getElementById('prescriptionForm').reset();
            document.getElementById('fileInfo').classList.remove('show');
        } else {
            // Check if redirect is needed (no address saved)
            if (data.redirect) {
                // Store form data in sessionStorage
                sessionStorage.setItem('pendingPrescription', JSON.stringify({
                    patient_name: formData.get('patient_name'),
                    phone_number: formData.get('phone_number'),
                    notes: formData.get('notes'),
                    file: document.getElementById('prescriptionFile').files[0].name
                }));
                
                uploadStatus.innerHTML = `
                    <div class="alert alert-warning">
                        <h5><i class="bi bi-exclamation-triangle-fill"></i> Address Required</h5>
                        <p>${data.message}</p>
                        <p>Redirecting to profile page in 3 seconds...</p>
                    </div>
                `;
                
                // Redirect after 3 seconds
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 3000);
            } else {
                uploadStatus.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i> ${data.message}
                    </div>
                `;
            }
        }
    })
    .catch(error => {
        uploadStatus.innerHTML = `
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i> Upload failed. Please try again.
            </div>
        `;
    })
    .finally(() => {
        // Re-enable submit button
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bi bi-upload"></i> Upload Prescription';
    });
});

function formatFileSize(bytes) {
    if (bytes < 1024) return bytes + ' B';
    else if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    else return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
}
</script>

</div>
<footer class="footer">MedicoShop - Medical Products Delivery &copy; <?php echo date('Y'); ?></footer>
</body></html>
