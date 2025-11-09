<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// Login as test user
$_SESSION['user_id'] = 1;
?>
<!DOCTYPE html>
<html>
<head>
    <title>AJAX Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <h2>Direct AJAX Test</h2>
        <button onclick="testAddToCart()" class="btn btn-primary">Test Add to Cart (Product 13)</button>
        
        <div class="mt-4">
            <h4>Response Log:</h4>
            <pre id="log" style="background: #f5f5f5; padding: 15px; border-radius: 5px;"></pre>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="cartModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">✓ Added to Cart</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <h6 id="modalProductName"></h6>
                    <p>Cart Total: ₹<span id="modalCartTotal">0</span></p>
                    <p>Items: <span id="modalCartItems">0</span></p>
                </div>
            </div>
        </div>
    </div>

    <script>
    function log(msg) {
        const logEl = document.getElementById('log');
        logEl.textContent += msg + '\n';
        console.log(msg);
    }

    function testAddToCart() {
        log('=== Starting AJAX Request ===');
        
        const formData = new FormData();
        formData.append('action', 'add');
        formData.append('product_id', 13);
        formData.append('qty', 1);
        
        log('Sending POST to add_to_cart_ajax.php');
        
        fetch('add_to_cart_ajax.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            log('Response Status: ' + response.status);
            log('Response OK: ' + response.ok);
            log('Response Headers: ' + response.headers.get('content-type'));
            return response.text();
        })
        .then(text => {
            log('Raw Response Text:');
            log(text);
            log('---');
            
            let data;
            try {
                data = JSON.parse(text);
                log('JSON Parsed Successfully!');
                log('Data: ' + JSON.stringify(data, null, 2));
            } catch(e) {
                log('JSON PARSE ERROR: ' + e.message);
                alert('Error: Server returned invalid JSON');
                return;
            }
            
            if (data.success) {
                log('SUCCESS! Showing modal...');
                document.getElementById('modalProductName').textContent = data.product_name;
                document.getElementById('modalCartTotal').textContent = data.cart_total_price;
                document.getElementById('modalCartItems').textContent = data.cart_total_items;
                
                const modal = new bootstrap.Modal(document.getElementById('cartModal'));
                modal.show();
                log('Modal displayed');
            } else {
                log('FAILED: ' + data.message);
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            log('CATCH ERROR: ' + error.message);
            alert('Network Error: ' + error.message);
        });
    }
    </script>
</body>
</html>
