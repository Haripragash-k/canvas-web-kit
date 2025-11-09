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

// Handle feedback submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_feedback'])) {
    $subject = trim($_POST['subject']);
    $category = trim($_POST['category']);
    $message = trim($_POST['message']);
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    
    // Validation
    if (empty($subject) || empty($category) || empty($message)) {
        $error_message = 'Please fill in all required fields.';
    } elseif ($rating < 1 || $rating > 5) {
        $error_message = 'Please select a rating between 1 and 5 stars.';
    } else {
        // Insert feedback into database
        $stmt = $pdo->prepare("INSERT INTO feedback (user_id, subject, category, message, rating, status, created_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
        
        if ($stmt->execute([$user_id, $subject, $category, $message, $rating])) {
            $success_message = 'Thank you for your feedback! We will review it shortly.';
            // Clear form
            $_POST = array();
        } else {
            $error_message = 'Failed to submit feedback. Please try again.';
        }
    }
}

// Get user's previous feedback
$stmt = $pdo->prepare("SELECT * FROM feedback WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$previous_feedback = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
.feedback-page {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
    padding: 40px 0;
}
.feedback-header {
    text-align: center;
    margin-bottom: 40px;
}
.feedback-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 10px;
}
.feedback-header p {
    color: #666;
    font-size: 1.1rem;
}
.feedback-form-card {
    background: white;
    border-radius: 15px;
    padding: 35px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    margin-bottom: 30px;
}
.form-label {
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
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
.rating-section {
    margin-bottom: 20px;
}
.star-rating {
    display: flex;
    gap: 10px;
    margin-top: 10px;
}
.star-rating input[type="radio"] {
    display: none;
}
.star-rating label {
    font-size: 2rem;
    color: #ddd;
    cursor: pointer;
    transition: all 0.2s ease;
}
.star-rating label:hover,
.star-rating label:hover ~ label,
.star-rating input[type="radio"]:checked ~ label {
    color: #ffc107;
}
.star-rating {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
}
.btn-submit {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    padding: 12px 40px;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
    width: 100%;
}
.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    color: white;
}
.alert {
    border-radius: 10px;
    padding: 15px 20px;
    margin-bottom: 20px;
}
.previous-feedback {
    background: white;
    border-radius: 15px;
    padding: 35px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}
.previous-feedback h3 {
    color: #667eea;
    font-weight: 600;
    margin-bottom: 25px;
}
.feedback-item {
    padding: 20px;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
}
.feedback-item:hover {
    box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}
.feedback-item-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}
.feedback-subject {
    font-weight: 600;
    color: #333;
    font-size: 1.1rem;
}
.feedback-rating {
    color: #ffc107;
}
.feedback-category {
    display: inline-block;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 0.85rem;
    margin-bottom: 8px;
}
.feedback-message {
    color: #666;
    line-height: 1.6;
    margin-bottom: 10px;
}
.feedback-meta {
    display: flex;
    justify-content: space-between;
    font-size: 0.9rem;
    color: #999;
    padding-top: 10px;
    border-top: 1px solid #f0f0f0;
}
.feedback-status {
    padding: 3px 10px;
    border-radius: 12px;
    font-size: 0.85rem;
    font-weight: 500;
}
.status-pending {
    background: #fff3cd;
    color: #856404;
}
.status-reviewed {
    background: #d1ecf1;
    color: #0c5460;
}
.status-resolved {
    background: #d4edda;
    color: #155724;
}
</style>

<div class="feedback-page">
    <div class="container">
        <div class="feedback-header">
            <h1>Feedback & Support</h1>
            <p>We value your feedback and are here to help</p>
        </div>

        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="feedback-form-card">
                    <h3 style="color: #667eea; margin-bottom: 25px; font-weight: 600;">
                        <i class="bi bi-chat-left-text"></i> Submit Feedback
                    </h3>

                    <?php if ($success_message): ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle-fill"></i> <?php echo $success_message; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($error_message): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Subject *</label>
                            <input type="text" name="subject" class="form-control" placeholder="Brief description of your feedback" required value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category *</label>
                            <select name="category" class="form-select" required>
                                <option value="">Select a category</option>
                                <option value="general" <?php echo (isset($_POST['category']) && $_POST['category'] === 'general') ? 'selected' : ''; ?>>General Feedback</option>
                                <option value="complaint" <?php echo (isset($_POST['category']) && $_POST['category'] === 'complaint') ? 'selected' : ''; ?>>Complaint</option>
                                <option value="suggestion" <?php echo (isset($_POST['category']) && $_POST['category'] === 'suggestion') ? 'selected' : ''; ?>>Suggestion</option>
                                <option value="product" <?php echo (isset($_POST['category']) && $_POST['category'] === 'product') ? 'selected' : ''; ?>>Product Issue</option>
                                <option value="delivery" <?php echo (isset($_POST['category']) && $_POST['category'] === 'delivery') ? 'selected' : ''; ?>>Delivery Issue</option>
                                <option value="support" <?php echo (isset($_POST['category']) && $_POST['category'] === 'support') ? 'selected' : ''; ?>>Support Request</option>
                            </select>
                        </div>

                        <div class="rating-section">
                            <label class="form-label">Rate Your Experience *</label>
                            <div class="star-rating">
                                <input type="radio" name="rating" id="star5" value="5" required>
                                <label for="star5" title="5 stars">★</label>
                                <input type="radio" name="rating" id="star4" value="4">
                                <label for="star4" title="4 stars">★</label>
                                <input type="radio" name="rating" id="star3" value="3">
                                <label for="star3" title="3 stars">★</label>
                                <input type="radio" name="rating" id="star2" value="2">
                                <label for="star2" title="2 stars">★</label>
                                <input type="radio" name="rating" id="star1" value="1">
                                <label for="star1" title="1 star">★</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Message *</label>
                            <textarea name="message" class="form-control" rows="5" placeholder="Please provide detailed feedback..." required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>

                        <button type="submit" name="submit_feedback" class="btn btn-submit">
                            <i class="bi bi-send-fill"></i> Submit Feedback
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="previous-feedback">
                    <h3><i class="bi bi-clock-history"></i> Your Recent Feedback</h3>
                    
                    <?php if (empty($previous_feedback)): ?>
                        <div style="text-align: center; padding: 40px 20px; color: #999;">
                            <i class="bi bi-inbox" style="font-size: 3rem; display: block; margin-bottom: 15px;"></i>
                            <p>You haven't submitted any feedback yet.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($previous_feedback as $fb): ?>
                            <div class="feedback-item">
                                <div class="feedback-item-header">
                                    <div class="feedback-subject"><?php echo htmlspecialchars($fb['subject']); ?></div>
                                    <div class="feedback-rating">
                                        <?php for ($i = 0; $i < $fb['rating']; $i++): ?>
                                            <i class="bi bi-star-fill"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <span class="feedback-category"><?php echo ucfirst(htmlspecialchars($fb['category'])); ?></span>
                                <div class="feedback-message"><?php echo nl2br(htmlspecialchars($fb['message'])); ?></div>
                                <div class="feedback-meta">
                                    <span><i class="bi bi-calendar3"></i> <?php echo date('M d, Y', strtotime($fb['created_at'])); ?></span>
                                    <span class="feedback-status status-<?php echo $fb['status']; ?>">
                                        <?php echo ucfirst($fb['status']); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
