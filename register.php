<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $confirm_pass = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (!$name) {
        $errors[] = "Name is required";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    if (strlen($pass) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    if ($pass !== $confirm_pass) {
        $errors[] = "Passwords do not match";
    }
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Email already registered. Please login instead.";
        } else {
            try {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, is_admin, created_at) VALUES (?, ?, ?, 0, NOW())");
                $stmt->execute([$name, $email, $hash]);
                $user_id = $pdo->lastInsertId();

                // create verification token
                $token = bin2hex(random_bytes(20));
                $stmt = $pdo->prepare("INSERT INTO email_verifications (user_id, token, created_at) VALUES (?, ?, NOW())");
                $stmt->execute([$user_id, $token]);

                $verify_link = (defined('BASE_URL') ? BASE_URL : 'http://localhost/medico2/shop_project') . "/verify.php?token=$token";
                $html = "<p>Hi " . e($name) . ",</p><p>Please verify your email by clicking <a href='$verify_link'>this link</a>.</p>";
                send_email($email, 'Verify your email', $html);

                // Auto-login for development
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $name;
                $_SESSION['is_admin'] = 0;
                
                // Redirect to original page if set
                $redirect = $_SESSION['redirect_after_login'] ?? 'index.php';
                unset($_SESSION['redirect_after_login']);
                
                $_SESSION['success_message'] = 'Registration successful! Welcome to MedicoShop!';
                header('Location: ' . $redirect);
                exit;
            } catch (Exception $e) {
                $errors[] = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - MedicoShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow: hidden;
        }
        .register-wrapper {
            max-width: 500px;
            width: 100%;
            max-height: 95vh;
            overflow-y: auto;
        }
        .register-wrapper::-webkit-scrollbar {
            width: 8px;
        }
        .register-wrapper::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
        .register-wrapper::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
        }
        .register-wrapper::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }
        .register-card {
            background: #ffffff;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
        }
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px 30px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .register-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 3s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }
        .register-header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }
        .register-header p {
            font-size: 1rem;
            opacity: 0.95;
            position: relative;
            z-index: 1;
            margin: 0;
        }
        .register-body {
            padding: 30px 30px;
        }
        .form-group {
            margin-bottom: 18px;
            position: relative;
        .form-group label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .form-group label i {
            color: #667eea;
            font-size: 16px;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }   background: #f8f9fa;
        }
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }
        .password-wrapper {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #999;
            font-size: 16px;
            transition: color 0.3s;
        }
        .password-toggle:hover {
            color: #667eea;
        }
        .password-strength {
            height: 4px;
            background: #e0e0e0;
            border-radius: 10px;
            margin-top: 6px;
            overflow: hidden;
        }
        .password-strength-bar {
            height: 100%;
            width: 0;
            transition: width 0.3s, background 0.3s;
            border-radius: 10px;
        }
        .strength-weak { width: 33%; background: linear-gradient(90deg, #ff4757, #ff6b81); }
        .strength-medium { width: 66%; background: linear-gradient(90deg, #ffa502, #ffc048); }
        .strength-strong { width: 100%; background: linear-gradient(90deg, #26de81, #20bf6b); }
        .password-hint {
            font-size: 11px;
            color: #666;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .password-match {
            font-size: 12px;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .password-match.valid {
            color: #20bf6b;
        }
        .password-match.invalid {
            color: #ff4757;
        }
        .btn-register {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }
        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        .btn-register:active {
            transform: translateY(-1px);
        }
        .divider {
            text-align: center;
            margin: 20px 0;
            position: relative;
        }
        .divider::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            width: 43%;
            height: 1px;
            background: linear-gradient(to right, transparent, #ddd);
        }
        .divider::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            width: 43%;
            height: 1px;
            background: linear-gradient(to left, transparent, #ddd);
        }
        .divider span {
            background: white;
            padding: 0 20px;
            color: #999;
            font-size: 14px;
            font-weight: 500;
        }
        .login-link {
            text-align: center;
        }
        .login-link p {
            color: #666;
            font-size: 15px;
        }
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        .login-link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        .alert {
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 18px;
            border: none;
            animation: slideDown 0.4s ease-out;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 14px;
        }
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .alert-danger {
            background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
            color: #c62828;
        }
        .alert-info {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            color: #1565c0;
        }
        .alert i {
            font-size: 16px;
            margin-top: 1px;
        }
        .back-home {
            text-align: center;
            margin-top: 15px;
            margin-bottom: 10px;
        }
        .back-home a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            padding: 12px 30px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            font-size: 14px;
        }
        .back-home a:hover {
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }
        @media (max-width: 768px) {
            .register-header {
                padding: 25px 20px;
            }
            .register-header h1 {
                font-size: 1.75rem;
            }
            .register-body {
                padding: 25px 20px;
            }
            body {
                padding: 15px 10px;
            }
            .form-group {
                margin-bottom: 15px;
            }
        }   body {
                padding: 20px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="register-wrapper">
        <div class="register-card">
            <div class="register-header">
                <h1><i class="bi bi-heart-pulse-fill"></i> MedicoShop</h1>
                <p>Create your account & start shopping</p>
            </div>
            <div class="register-body">
                <?php if (isset($_SESSION['redirect_after_login'])): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle-fill"></i>
                        <span><strong>Create an account</strong> to add products to cart and start shopping!</span>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>
                            <?php foreach($errors as $e): ?>
                                <div><?php echo e($e); ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="post" id="registerForm">
                    <div class="form-group">
                        <label for="name">
                            <i class="bi bi-person-fill"></i>
                            Full Name
                        </label>
                        <input type="text" class="form-control" id="name" name="name" 
                               placeholder="Enter your full name" required 
                               value="<?php echo e($_POST['name'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="email">
                            <i class="bi bi-envelope-fill"></i>
                            Email Address
                        </label>
                        <input type="email" class="form-control" id="email" name="email" 
                               placeholder="Enter your email address" required 
                               value="<?php echo e($_POST['email'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="password">
                            <i class="bi bi-lock-fill"></i>
                            Password
                        </label>
                        <div class="password-wrapper">
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="Create a strong password" required>
                            <i class="bi bi-eye password-toggle" id="togglePassword"></i>
                        </div>
                        <div class="password-strength">
                            <div class="password-strength-bar" id="strengthBar"></div>
                        </div>
                        <div class="password-hint">
                            <i class="bi bi-info-circle"></i>
                            Minimum 6 characters required
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">
                            <i class="bi bi-shield-lock-fill"></i>
                            Confirm Password
                        </label>
                        <div class="password-wrapper">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                   placeholder="Re-enter your password" required>
                            <i class="bi bi-eye password-toggle" id="toggleConfirmPassword"></i>
                        </div>
                        <div class="password-match" id="passwordMatch"></div>
                    </div>

                    <button type="submit" class="btn-register">
                        <i class="bi bi-person-plus-fill"></i>
                        Create Account
                    </button>
                </form>

                <div class="divider">
                    <span>Already registered?</span>
                </div>

                <div class="login-link">
                    <p>Have an account? <a href="login.php">Login here <i class="bi bi-arrow-right"></i></a></p>
                </div>
            </div>
        </div>

        <div class="back-home">
            <a href="index.php">
                <i class="bi bi-house-fill"></i>
                Back to Home
            </a>
        </div>
    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const confirmPassword = document.getElementById('confirm_password');
        
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });

        toggleConfirmPassword.addEventListener('click', function() {
            const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPassword.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });

        // Password strength checker
        password.addEventListener('input', function() {
            const value = this.value;
            const strengthBar = document.getElementById('strengthBar');
            
            let strength = 0;
            if (value.length >= 6) strength++;
            if (value.match(/[a-z]/) && value.match(/[A-Z]/)) strength++;
            if (value.match(/[0-9]/)) strength++;
            if (value.match(/[^a-zA-Z0-9]/)) strength++;

            strengthBar.className = 'password-strength-bar';
            if (strength === 1 || strength === 2) {
                strengthBar.classList.add('strength-weak');
            } else if (strength === 3) {
                strengthBar.classList.add('strength-medium');
            } else if (strength >= 4) {
                strengthBar.classList.add('strength-strong');
            }
        });

        // Password match checker
        function checkPasswordMatch() {
            const matchDiv = document.getElementById('passwordMatch');
            const pass = password.value;
            const confirmPass = confirmPassword.value;
            
            if (confirmPass === '') {
                matchDiv.innerHTML = '';
                matchDiv.className = 'password-match';
            } else if (pass === confirmPass) {
                matchDiv.innerHTML = '<i class="bi bi-check-circle-fill"></i> Passwords match';
                matchDiv.className = 'password-match valid';
            } else {
                matchDiv.innerHTML = '<i class="bi bi-x-circle-fill"></i> Passwords do not match';
                matchDiv.className = 'password-match invalid';
            }
        }

        confirmPassword.addEventListener('input', checkPasswordMatch);
        password.addEventListener('input', function() {
            if (confirmPassword.value !== '') {
                checkPasswordMatch();
            }
        });

        // Auto-focus on name field
        document.getElementById('name').focus();
    </script>
</body>
</html>
