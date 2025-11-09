<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$info = '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Provide valid email';
    } else {
        $stmt = $pdo->prepare("SELECT id,name FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $u = $stmt->fetch();
        if (!$u) {
            $errors[] = 'If the email exists, a reset link/OTP will be sent.'; // don't reveal
        } else {
            // create reset token and OTP
            $token = bin2hex(random_bytes(20));
            $otp = rand(100000,999999);
            $stmt = $pdo->prepare("INSERT INTO password_resets (user_id,token,otp,created_at,used) VALUES (?, ?, ?, NOW(), 0)");
            $stmt->execute([$u['id'], $token, $otp]);

            $link = BASE_URL . '/reset.php?token=' . $token;
            $html = "<p>Hi " . e($u['name']) . ",</p>";
            $html .= "<p>Use this OTP to reset your password: <strong>$otp</strong></p>";
            $html .= "<p>Or click this link to reset: <a href='$link'>Reset password</a></p>";
            send_email($email, 'Password reset for Simple Shop', $html);

            $info = 'If the email exists, a reset link and OTP have been sent.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<h2>Forgot password</h2>
<?php foreach($errors as $e) echo '<div class="alert alert-danger">'.e($e).'</div>'; ?>
<?php if($info) echo '<div class="alert alert-info">'.e($info).'</div>'; ?>
<form method="post">
  <div class="mb-3"><label>Email<input class="form-control" type="email" name="email" required></label></div>
  <button class="btn btn-primary" type="submit">Send reset link & OTP</button>
</form>
</div>
<footer class="footer">MedicoShop - Medical Products Delivery &copy; <?php echo date('Y'); ?></footer>
</body></html>
