<?php
require_once 'includes/header.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Redirect to login if not logged in
if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Handle address deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_address'])) {
    $stmt = $pdo->prepare("DELETE FROM user_profiles WHERE user_id = ?");
    if ($stmt->execute([$user_id])) {
        $success_message = 'Address deleted successfully!';
        // Use JavaScript redirect to avoid header issues
        echo "<script>
            window.location.href = 'profile.php?deleted=1';
        </script>";
        exit;
    } else {
        $error_message = 'Failed to delete address. Please try again.';
    }
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $address_line1 = trim($_POST['address_line1']);
    $address_line2 = trim($_POST['address_line2']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $postal_code = trim($_POST['postal_code']);
    $country = trim($_POST['country']);
    $landmark = trim($_POST['landmark']);
    $address_type = $_POST['address_type'];
    
    // Validation
    if (empty($full_name) || empty($phone) || empty($address_line1) || empty($city) || empty($state) || empty($postal_code)) {
        $error_message = 'Please fill in all required fields (marked with *)';
    } else {
        // Check if profile exists
        $stmt = $pdo->prepare("SELECT id FROM user_profiles WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $profile_exists = $stmt->fetch();
        
        if ($profile_exists) {
            // Update existing profile
            $stmt = $pdo->prepare("UPDATE user_profiles SET 
                full_name = ?, phone = ?, address_line1 = ?, address_line2 = ?, 
                city = ?, state = ?, postal_code = ?, country = ?, 
                landmark = ?, address_type = ?, updated_at = NOW() 
                WHERE user_id = ?");
            
            if ($stmt->execute([$full_name, $phone, $address_line1, $address_line2, 
                               $city, $state, $postal_code, $country, 
                               $landmark, $address_type, $user_id])) {
                $success_message = 'Profile updated successfully!';
                
                // Check if there's a pending prescription upload
                echo "<script>
                    if (sessionStorage.getItem('pendingPrescription')) {
                        sessionStorage.setItem('addressSaved', 'true');
                        setTimeout(() => {
                            window.location.href = 'index.php?upload=pending';
                        }, 2000);
                    }
                </script>";
            } else {
                $error_message = 'Failed to update profile. Please try again.';
            }
        } else {
            // Insert new profile
            $stmt = $pdo->prepare("INSERT INTO user_profiles 
                (user_id, full_name, phone, address_line1, address_line2, 
                 city, state, postal_code, country, landmark, address_type) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$user_id, $full_name, $phone, $address_line1, $address_line2, 
                               $city, $state, $postal_code, $country, 
                               $landmark, $address_type])) {
                $success_message = 'Profile created successfully!';
                
                // Check if there's a pending prescription upload
                echo "<script>
                    if (sessionStorage.getItem('pendingPrescription')) {
                        sessionStorage.setItem('addressSaved', 'true');
                        setTimeout(() => {
                            window.location.href = 'index.php?upload=pending';
                        }, 2000);
                    }
                </script>";
            } else {
                $error_message = 'Failed to create profile. Please try again.';
            }
        }
    }
}

// Get current profile
$stmt = $pdo->prepare("SELECT * FROM user_profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

// Get user info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<style>
.profile-page {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
    padding: 40px 0;
}
.profile-header {
    text-align: center;
    margin-bottom: 40px;
}
.profile-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.profile-card {
    background: white;
    border-radius: 15px;
    padding: 35px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    margin-bottom: 30px;
}
.profile-card h3 {
    color: #667eea;
    font-weight: 600;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
}
.profile-card h3 i {
    margin-right: 12px;
    font-size: 1.5rem;
}
.form-label {
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
}
.form-label.required::after {
    content: ' *';
    color: #dc3545;
}
.form-control, .form-select {
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    padding: 12px;
    transition: all 0.3s ease;
}
.form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}
.btn-save {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    padding: 12px 40px;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    color: white;
}
.btn-edit {
    background: linear-gradient(135deg, #ffa726 0%, #fb8c00 100%);
    border: none;
    color: white;
    padding: 10px 30px;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-edit:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(255, 167, 38, 0.4);
    color: white;
}
.btn-danger {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    border: none;
    color: white;
    padding: 10px 30px;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(220, 53, 69, 0.4);
    color: white;
}
.d-flex.gap-2 {
    gap: 10px;
}
.address-display {
    background: #f8f9fa;
    border-left: 4px solid #667eea;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}
.address-display h5 {
    color: #667eea;
    font-weight: 600;
    margin-bottom: 15px;
}
.address-display p {
    margin: 5px 0;
    color: #666;
}
.address-display .badge {
    margin-top: 10px;
}
.info-item {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
    padding: 12px;
    background: #f8f9fa;
    border-radius: 8px;
}
.info-item i {
    color: #667eea;
    font-size: 1.2rem;
    margin-right: 12px;
    min-width: 25px;
}
.info-item strong {
    color: #333;
    min-width: 120px;
}
</style>

<div class="profile-page">
    <div class="container">
        <div class="profile-header">
            <h1><i class="bi bi-person-circle"></i> My Profile</h1>
            <p style="color: #666; font-size: 1.1rem;">Manage your profile and delivery address</p>
        </div>

        <?php if ($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill"></i> <?php echo $success_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $error_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Account Information -->
            <div class="col-lg-4">
                <div class="profile-card">
                    <h3><i class="bi bi-person-badge"></i> Account Info</h3>
                    <div class="info-item">
                        <i class="bi bi-envelope-fill"></i>
                        <div>
                            <strong>Email:</strong><br>
                            <span><?php echo htmlspecialchars($user['email']); ?></span>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-person-fill"></i>
                        <div>
                            <strong>Username:</strong><br>
                            <span><?php echo htmlspecialchars($user['name']); ?></span>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-calendar3"></i>
                        <div>
                            <strong>Member Since:</strong><br>
                            <span><?php echo date('M d, Y', strtotime($user['created_at'])); ?></span>
                        </div>
                    </div>
                </div>

                <?php if ($profile): ?>
                <div class="profile-card">
                    <h3><i class="bi bi-geo-alt-fill"></i> Current Address</h3>
                    <div class="address-display">
                        <h5><?php echo htmlspecialchars($profile['full_name']); ?></h5>
                        <p><i class="bi bi-telephone-fill"></i> <?php echo htmlspecialchars($profile['phone']); ?></p>
                        <p><?php echo htmlspecialchars($profile['address_line1']); ?></p>
                        <?php if ($profile['address_line2']): ?>
                            <p><?php echo htmlspecialchars($profile['address_line2']); ?></p>
                        <?php endif; ?>
                        <?php if ($profile['landmark']): ?>
                            <p><i class="bi bi-signpost-2"></i> Near: <?php echo htmlspecialchars($profile['landmark']); ?></p>
                        <?php endif; ?>
                        <p><?php echo htmlspecialchars($profile['city']); ?>, <?php echo htmlspecialchars($profile['state']); ?> - <?php echo htmlspecialchars($profile['postal_code']); ?></p>
                        <p><?php echo htmlspecialchars($profile['country']); ?></p>
                        <span class="badge bg-primary"><?php echo ucfirst($profile['address_type']); ?> Address</span>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-edit flex-fill" onclick="document.getElementById('editForm').scrollIntoView({behavior: 'smooth'})">
                            <i class="bi bi-pencil-square"></i> Edit Address
                        </button>
                        <button type="button" class="btn btn-danger flex-fill" onclick="confirmDeleteAddress()">
                            <i class="bi bi-trash-fill"></i> Delete Address
                        </button>
                    </div>
                </div>
                <?php else: ?>
                <div class="profile-card">
                    <div class="alert alert-warning mb-0">
                        <h5><i class="bi bi-exclamation-circle-fill"></i> No Address Saved</h5>
                        <p class="mb-0">You haven't saved any delivery address yet. Please add your address to place orders and upload prescriptions.</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Address Form -->
            <div class="col-lg-8">
                <div class="profile-card" id="editForm">
                    <h3>
                        <i class="bi bi-house-door-fill"></i> 
                        <?php echo $profile ? 'Edit Delivery Address' : 'Add Delivery Address'; ?>
                    </h3>
                    
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Full Name</label>
                                <input type="text" name="full_name" class="form-control" 
                                       placeholder="Enter full name" 
                                       value="<?php echo $profile ? htmlspecialchars($profile['full_name']) : ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Phone Number</label>
                                <input type="tel" name="phone" class="form-control" 
                                       placeholder="10-digit mobile number" 
                                       pattern="[0-9]{10}" 
                                       value="<?php echo $profile ? htmlspecialchars($profile['phone']) : ''; ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label required">Address Line 1</label>
                            <input type="text" name="address_line1" class="form-control" 
                                   placeholder="House/Flat No., Building Name, Street" 
                                   value="<?php echo $profile ? htmlspecialchars($profile['address_line1']) : ''; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address Line 2</label>
                            <input type="text" name="address_line2" class="form-control" 
                                   placeholder="Area, Colony, Sector (Optional)" 
                                   value="<?php echo $profile ? htmlspecialchars($profile['address_line2']) : ''; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Landmark</label>
                            <input type="text" name="landmark" class="form-control" 
                                   placeholder="Near... (Optional)" 
                                   value="<?php echo $profile ? htmlspecialchars($profile['landmark']) : ''; ?>">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">City</label>
                                <input type="text" name="city" class="form-control" 
                                       placeholder="Enter city" 
                                       value="<?php echo $profile ? htmlspecialchars($profile['city']) : ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">State</label>
                                <select name="state" class="form-select" required>
                                    <option value="">Select State</option>
                                    <?php 
                                    $states = ['Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 
                                               'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 
                                               'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 
                                               'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 
                                               'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand', 'West Bengal', 
                                               'Delhi', 'Jammu and Kashmir', 'Ladakh', 'Puducherry'];
                                    foreach ($states as $state_name): 
                                        $selected = ($profile && $profile['state'] === $state_name) ? 'selected' : '';
                                    ?>
                                        <option value="<?php echo $state_name; ?>" <?php echo $selected; ?>><?php echo $state_name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Postal Code</label>
                                <input type="text" name="postal_code" class="form-control" 
                                       placeholder="6-digit PIN code" 
                                       pattern="[0-9]{6}" 
                                       value="<?php echo $profile ? htmlspecialchars($profile['postal_code']) : ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Country</label>
                                <input type="text" name="country" class="form-control" 
                                       value="<?php echo $profile ? htmlspecialchars($profile['country']) : 'India'; ?>" 
                                       required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label required">Address Type</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="address_type" id="home" value="home" 
                                           <?php echo (!$profile || $profile['address_type'] === 'home') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="home">
                                        <i class="bi bi-house-door"></i> Home
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="address_type" id="office" value="office"
                                           <?php echo ($profile && $profile['address_type'] === 'office') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="office">
                                        <i class="bi bi-building"></i> Office
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="address_type" id="other" value="other"
                                           <?php echo ($profile && $profile['address_type'] === 'other') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="other">
                                        <i class="bi bi-geo-alt"></i> Other
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle-fill"></i> This address will be used as your default delivery address for all orders.
                        </div>

                        <button type="submit" name="update_profile" class="btn btn-save w-100">
                            <i class="bi bi-save"></i> <?php echo $profile ? 'Update Address' : 'Save Address'; ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Delete Form -->
<form id="deleteAddressForm" method="POST" action="" style="display: none;">
    <input type="hidden" name="delete_address" value="1">
</form>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle-fill"></i> Delete Address
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>Are you sure you want to delete your saved address?</strong></p>
                <p class="text-muted mb-0">This action cannot be undone. You will need to enter your address again for future orders and prescription uploads.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Cancel
                </button>
                <button type="button" class="btn btn-danger" onclick="deleteAddress()">
                    <i class="bi bi-trash-fill"></i> Yes, Delete Address
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDeleteAddress() {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

function deleteAddress() {
    document.getElementById('deleteAddressForm').submit();
}

// Show success message if redirected after deletion
window.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('deleted') === '1') {
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-success alert-dismissible fade show';
        alertDiv.innerHTML = `
            <i class="bi bi-check-circle-fill"></i> Address deleted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.querySelector('.profile-page .container').insertBefore(alertDiv, document.querySelector('.profile-header'));
        
        // Remove the parameter from URL
        window.history.replaceState({}, document.title, 'profile.php');
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
