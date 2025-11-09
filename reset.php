<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$info = '';
$errors = [];
$token = $_GET['token'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token_post = $_POST['token'] ?? '';
    $otp_post = $_POST['otp'] ?? '';
    $newpass = $_POST['password'] ?? '';
    if (strlen($newpass) < 6) $errors[] = 'Password min 6 chars';
    else {
        // Try verify by token
        if ($token_post) {
            $stmt = $pdo->prepare("SELECT * FROM password_resets WHERE token = ? AND used = 0");
            $stmt->execute([$token_post]);
            $row = $stmt->fetch();
            if ($row && strtotime($row['created_at']) > time() - 3600*24) {
                $pdo->beginTransaction();
                $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([password_hash($newpass,PASSWORD_DEFAULT), $row['user_id']]);
                $pdo->prepare("UPDATE password_resets SET used = 1 WHERE id = ?")->execute([$row['id']]);
                $pdo->commit();
                $info = 'Password reset successful. You may login.';
            } else {
                $errors[] = 'Invalid or expired token';
            }
        } elseif ($otp_post) {
            $stmt = $pdo->prepare("SELECT * FROM password_resets WHERE otp = ? AND used = 0 ORDER BY created_at DESC LIMIT 1");
            $stmt->execute([$otp_post]);
            $row = $stmt->fetch();
            if ($row && strtotime($row['created_at']) > time() - 3600*24) {
                $pdo->beginTransaction();
                $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([password_hash($newpass,PASSWORD_DEFAULT), $row['user_id']]);
                $pdo->prepare("UPDATE password_resets SET used = 1 WHERE id = ?")->execute([$row['id']]);
                $pdo->commit();
                $info = 'Password reset successful via OTP. You may login.';
            } else {
                $errors[] = 'Invalid or expired OTP';
            }
        } else {
            $errors[] = 'Provide token or OTP';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<h2>Reset password</h2>
<?php foreach($errors as $e) echo '<div class="alert alert-danger">'.e($e).'</div>'; ?>
<?php if($info) echo '<div class="alert alert-success">'.e($info).'</div>'; ?>
<form method="post">
  <input type="hidden" name="token" value="<?php echo e($token); ?>">
  <div class="mb-3"><label>OTP (if you received one)<input class="form-control" name="otp"></label></div>
  <div class="mb-3"><label>New password<input class="form-control" type="password" name="password" required></label></div>
  <button class="btn btn-primary" type="submit">Reset password</button>
</form>
</div>
<footer class="footer">MedicoShop - Medical Products Delivery &copy; <?php echo date('Y'); ?></footer>
</body></html>
