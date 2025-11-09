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

// Get user's prescriptions
$stmt = $pdo->prepare("SELECT * FROM prescriptions WHERE user_id = ? ORDER BY uploaded_at DESC");
$stmt->execute([$user_id]);
$prescriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
.prescriptions-page {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
    padding: 40px 0;
}
.page-header {
    text-align: center;
    margin-bottom: 40px;
}
.page-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.prescription-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}
.prescription-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}
.prescription-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
}
.prescription-number {
    font-size: 1.3rem;
    font-weight: 700;
    color: #667eea;
}
.status-badge {
    padding: 6px 16px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9rem;
}
.status-pending {
    background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
    color: white;
}
.status-processing {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    color: white;
}
.status-verified {
    background: linear-gradient(135deg, #28a745 0%, #218838 100%);
    color: white;
}
.status-rejected {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    color: white;
}
.status-completed {
    background: linear-gradient(135deg, #6c757d 0%, #545b62 100%);
    color: white;
}
.prescription-details {
    margin-bottom: 15px;
}
.detail-item {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
    color: #666;
}
.detail-item i {
    margin-right: 10px;
    color: #667eea;
    font-size: 1.1rem;
}
.file-preview {
    display: inline-block;
    padding: 10px 20px;
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    text-decoration: none;
    color: #667eea;
    font-weight: 600;
    transition: all 0.3s ease;
}
.file-preview:hover {
    background: #667eea;
    color: white;
    border-color: #667eea;
}
.admin-notes {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    padding: 15px;
    border-radius: 8px;
    margin-top: 15px;
}
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}
.empty-state i {
    font-size: 4rem;
    color: #ccc;
    margin-bottom: 20px;
}
</style>

<div class="prescriptions-page">
    <div class="container">
        <div class="page-header">
            <h1>My Prescriptions</h1>
            <p style="color: #666; font-size: 1.1rem;">View and track your uploaded prescriptions</p>
        </div>

        <?php if (empty($prescriptions)): ?>
            <div class="empty-state">
                <i class="bi bi-file-earmark-medical"></i>
                <h3 style="color: #666; margin-bottom: 15px;">No Prescriptions Uploaded</h3>
                <p style="color: #999; margin-bottom: 25px;">Upload your first prescription to get started</p>
                <a href="index.php" class="btn btn-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 40px; border-radius: 25px;">
                    <i class="bi bi-upload"></i> Upload Prescription
                </a>
            </div>
        <?php else: ?>
            <?php foreach ($prescriptions as $rx): ?>
                <div class="prescription-card">
                    <div class="prescription-header">
                        <div>
                            <div class="prescription-number">
                                <i class="bi bi-file-earmark-medical-fill"></i> <?php echo htmlspecialchars($rx['prescription_number']); ?>
                            </div>
                            <small style="color: #999;">
                                <i class="bi bi-calendar3"></i> Uploaded: <?php echo date('M d, Y g:i A', strtotime($rx['uploaded_at'])); ?>
                            </small>
                        </div>
                        <span class="status-badge status-<?php echo $rx['status']; ?>">
                            <?php echo ucfirst($rx['status']); ?>
                        </span>
                    </div>

                    <div class="prescription-details">
                        <div class="detail-item">
                            <i class="bi bi-person-fill"></i>
                            <strong>Patient:</strong>&nbsp;<?php echo htmlspecialchars($rx['patient_name']); ?>
                        </div>
                        <div class="detail-item">
                            <i class="bi bi-telephone-fill"></i>
                            <strong>Phone:</strong>&nbsp;<?php echo htmlspecialchars($rx['phone_number']); ?>
                        </div>
                        <div class="detail-item">
                            <i class="bi bi-file-earmark"></i>
                            <strong>File:</strong>&nbsp;<?php echo htmlspecialchars($rx['file_name']); ?>
                            <span style="color: #999; margin-left: 10px;">(<?php echo number_format($rx['file_size'] / 1024, 1); ?> KB)</span>
                        </div>
                        <?php if ($rx['notes']): ?>
                            <div class="detail-item">
                                <i class="bi bi-chat-left-text"></i>
                                <strong>Notes:</strong>&nbsp;<?php echo htmlspecialchars($rx['notes']); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <a href="<?php echo htmlspecialchars($rx['file_path']); ?>" target="_blank" class="file-preview">
                        <i class="bi bi-eye-fill"></i> View Prescription
                    </a>

                    <?php if ($rx['admin_notes']): ?>
                        <div class="admin-notes">
                            <strong><i class="bi bi-shield-check"></i> Pharmacist Notes:</strong>
                            <p style="margin: 10px 0 0 0;"><?php echo nl2br(htmlspecialchars($rx['admin_notes'])); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="text-center mt-4">
                <a href="index.php" class="btn btn-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 40px; border-radius: 25px;">
                    <i class="bi bi-plus-circle"></i> Upload New Prescription
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
