<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Please login to upload prescription']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Check if user has saved address in profile
$check_profile = $pdo->prepare("SELECT * FROM user_profiles WHERE user_id = ?");
$check_profile->execute([$user_id]);
$user_profile = $check_profile->fetch();

if (!$user_profile) {
    echo json_encode([
        'success' => false, 
        'message' => 'Please save your address in profile first',
        'redirect' => 'profile.php'
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['prescription_file'])) {
    $patient_name = trim($_POST['patient_name'] ?? '');
    $phone_number = trim($_POST['phone_number'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    
    // Validate required fields
    if (empty($patient_name) || empty($phone_number)) {
        echo json_encode(['success' => false, 'message' => 'Patient name and phone number are required']);
        exit;
    }
    
    $file = $_FILES['prescription_file'];
    
    // Validate file upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'File upload error. Please try again.']);
        exit;
    }
    
    // Validate file type (images and PDFs only)
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'application/pdf'];
    $file_type = $file['type'];
    
    if (!in_array($file_type, $allowed_types)) {
        echo json_encode(['success' => false, 'message' => 'Only JPG, PNG, GIF, and PDF files are allowed']);
        exit;
    }
    
    // Validate file size (max 5MB)
    $max_size = 5 * 1024 * 1024; // 5MB in bytes
    if ($file['size'] > $max_size) {
        echo json_encode(['success' => false, 'message' => 'File size must be less than 5MB']);
        exit;
    }
    
    // Generate unique prescription number
    $prescription_number = 'RX' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    
    // Create upload directory if it doesn't exist
    $upload_dir = __DIR__ . '/uploads/prescriptions';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    // Generate unique filename
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $new_filename = $prescription_number . '_' . time() . '.' . $file_extension;
    $file_path = $upload_dir . '/' . $new_filename;
    $relative_path = 'uploads/prescriptions/' . $new_filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        // Insert into database
        try {
            $stmt = $pdo->prepare("
                INSERT INTO prescriptions 
                (user_id, prescription_number, file_name, file_path, file_type, file_size, patient_name, phone_number, notes, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
            ");
            
            $result = $stmt->execute([
                $user_id,
                $prescription_number,
                $file['name'],
                $relative_path,
                $file_type,
                $file['size'],
                $patient_name,
                $phone_number,
                $notes
            ]);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Prescription uploaded successfully!',
                    'prescription_number' => $prescription_number
                ]);
            } else {
                // Delete uploaded file if database insert fails
                unlink($file_path);
                echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
            }
        } catch (PDOException $e) {
            // Delete uploaded file if database insert fails
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to save file. Please try again.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
