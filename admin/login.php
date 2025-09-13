<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';
$loginAttempts = $_SESSION['login_attempts'] ?? 0;
$lastAttempt = $_SESSION['last_attempt'] ?? 0;
$lockoutTime = 28800; // 8 hours in seconds
$maxAttempts = 6;

// Check if user is locked out
if ($loginAttempts >= $maxAttempts && (time() - $lastAttempt) < $lockoutTime) {
    $remainingTime = $lockoutTime - (time() - $lastAttempt);
    $hours = floor($remainingTime / 3600);
    $minutes = floor(($remainingTime % 3600) / 60);
    $error = "Account locked for $hours hours $minutes minutes. Enter secret key to unlock.";
    $showSecretKey = true;
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $secretKey = $_POST['secret_key'] ?? '';
    
    // Reset attempts if lockout time has passed
    if ((time() - $lastAttempt) >= $lockoutTime) {
        $loginAttempts = 0;
        $_SESSION['login_attempts'] = 0;
    }
    
    // Check if secret key is provided for direct login
    if (!empty($secretKey)) {
        if (validateSecretKey($secretKey)) {
            // Direct login with secret key - no password required
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = 1; // Default admin ID
            $_SESSION['admin_email'] = 'admin@portfolio.com';
            $_SESSION['login_time'] = time();
            $_SESSION['login_attempts'] = 0;
            $_SESSION['last_attempt'] = 0;
            
            // Redirect to dashboard
            header('Location: index.php');
            exit();
        } else {
            $error = 'Invalid secret key.';
        }
    } elseif (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            // Check if account is locked and secret key is provided
            if ($loginAttempts >= $maxAttempts && !empty($secretKey)) {
                if (validateSecretKey($secretKey)) {
                    // Unlock account
                    $_SESSION['login_attempts'] = 0;
                    $_SESSION['last_attempt'] = 0;
                    $loginAttempts = 0;
                    $success = 'Account unlocked. Please login.';
                } else {
                    $error = 'Invalid secret key.';
                }
            }
            
            // Attempt login if not locked or if unlocked
            if ($loginAttempts < $maxAttempts) {
                $user = authenticateAdmin($email, $password);
                
                if ($user) {
                    // Successful login
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['admin_email'] = $user['email'];
                    $_SESSION['login_time'] = time();
                    $_SESSION['login_attempts'] = 0;
                    $_SESSION['last_attempt'] = 0;
                    
                    // Redirect to dashboard
                    header('Location: index.php');
                    exit();
                } else {
                    // Failed login
                    $loginAttempts++;
                    $_SESSION['login_attempts'] = $loginAttempts;
                    $_SESSION['last_attempt'] = time();
                    
                    if ($loginAttempts >= $maxAttempts) {
                        $error = "Too many failed attempts. Account locked for 8 hours.";
                        $showSecretKey = true;
                        $showLockoutPopup = true;
                    } else {
                        $remainingAttempts = $maxAttempts - $loginAttempts;
                        $error = "Invalid credentials. $remainingAttempts attempts remaining.";
                    }
                }
            }
        } catch (Exception $e) {
            $error = "Login failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Access - Hacker Terminal</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'JetBrains Mono', monospace;
            background: #000;
            color: #00ff00;
            overflow: hidden;
            height: 100vh;
        }

        .matrix-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            opacity: 0.1;
        }

        .scanlines {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: repeating-linear-gradient(
                0deg,
                transparent,
                transparent 2px,
                rgba(0, 255, 0, 0.03) 2px,
                rgba(0, 255, 0, 0.03) 4px
            );
            animation: scanlines 0.1s linear infinite;
            z-index: 2;
        }

        .login-container {
            position: relative;
            z-index: 10;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-card {
            background: rgba(0, 0, 0, 0.9);
            border: 2px solid #00ff00;
            border-radius: 10px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 0 30px rgba(0, 255, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #00ff00, #00ffff, #ff00ff, #00ff00);
            border-radius: 10px;
            z-index: -1;
            animation: borderGlow 3s linear infinite;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #00ff00;
            text-shadow: 0 0 10px #00ff00;
            margin-bottom: 10px;
            animation: textGlow 2s ease-in-out infinite alternate;
        }

        .login-header p {
            color: #00ffff;
            font-size: 1.1rem;
            opacity: 0.8;
        }

        .terminal-prompt {
            color: #00ff00;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group input {
            width: 100%;
            padding: 15px;
            background: rgba(0, 0, 0, 0.8);
            border: 2px solid #00ff00;
            border-radius: 5px;
            color: #00ff00;
            font-family: 'JetBrains Mono', monospace;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #00ffff;
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.3);
        }

        .form-group input::placeholder {
            color: rgba(0, 255, 0, 0.5);
        }

        .secret-key-group {
            display: none;
            margin-bottom: 25px;
        }

        .secret-key-group.show {
            display: block;
            animation: slideDown 0.5s ease;
        }

        /* Popup Modal Styles */
        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            backdrop-filter: blur(10px);
        }

        .popup-content {
            background: linear-gradient(135deg, #0a0a0a, #1a1a1a);
            border: 2px solid #ff0000;
            border-radius: 15px;
            padding: 40px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            position: relative;
            box-shadow: 0 0 30px rgba(255, 0, 0, 0.5);
            animation: popupSlideIn 0.5s ease;
        }

        .popup-content::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #ff0000, #ff6600, #ff0000);
            border-radius: 15px;
            z-index: -1;
            animation: borderPulse 2s linear infinite;
        }

        .popup-header {
            margin-bottom: 30px;
        }

        .popup-header h2 {
            color: #ff0000;
            font-size: 2rem;
            margin-bottom: 10px;
            text-shadow: 0 0 10px #ff0000;
        }

        .popup-header p {
            color: #ff6600;
            font-size: 1.1rem;
        }

        .popup-form {
            margin-bottom: 20px;
        }

        .popup-input {
            width: 100%;
            padding: 15px;
            background: rgba(0, 0, 0, 0.8);
            border: 2px solid #ff0000;
            border-radius: 8px;
            color: #00ff00;
            font-family: 'JetBrains Mono', monospace;
            font-size: 1rem;
            margin-bottom: 20px;
            text-align: center;
        }

        .popup-input:focus {
            outline: none;
            border-color: #ff6600;
            box-shadow: 0 0 15px rgba(255, 102, 0, 0.3);
        }

        .popup-input::placeholder {
            color: rgba(255, 0, 0, 0.5);
        }

        .popup-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .popup-btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .popup-btn-primary {
            background: linear-gradient(45deg, #ff0000, #ff6600);
            color: #000;
        }

        .popup-btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border: 1px solid #666;
        }

        .popup-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 0, 0, 0.4);
        }

        .lockout-timer {
            color: #ff6600;
            font-size: 0.9rem;
            margin-top: 15px;
        }

        @keyframes popupSlideIn {
            from { 
                opacity: 0; 
                transform: scale(0.8) translateY(-50px); 
            }
            to { 
                opacity: 1; 
                transform: scale(1) translateY(0); 
            }
        }

        @keyframes borderPulse {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(45deg, #00ff00, #00ffff);
            border: none;
            border-radius: 5px;
            color: #000;
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 255, 0, 0.4);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.9rem;
        }

        .alert-error {
            background: rgba(255, 0, 0, 0.1);
            border: 1px solid #ff0000;
            color: #ff0000;
        }

        .alert-success {
            background: rgba(0, 255, 0, 0.1);
            border: 1px solid #00ff00;
            color: #00ff00;
        }

        .login-footer {
            text-align: center;
            margin-top: 30px;
        }

        .login-footer a {
            color: #00ffff;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .login-footer a:hover {
            color: #00ff00;
            text-shadow: 0 0 5px #00ff00;
        }

        .attempts-warning {
            color: #ff0000;
            font-size: 0.8rem;
            margin-top: 10px;
            text-align: center;
        }

        .lockout-info {
            background: rgba(255, 0, 0, 0.1);
            border: 1px solid #ff0000;
            color: #ff0000;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

        @keyframes scanlines {
            0% { transform: translateY(0); }
            100% { transform: translateY(4px); }
        }

        @keyframes borderGlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes textGlow {
            0% { text-shadow: 0 0 10px #00ff00; }
            100% { text-shadow: 0 0 20px #00ff00, 0 0 30px #00ff00; }
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .typing-cursor::after {
            content: '|';
            animation: blink 1s infinite;
        }

        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0; }
        }

        .login-options {
            display: flex;
            margin-bottom: 20px;
            border: 1px solid #00ff00;
            border-radius: 5px;
            overflow: hidden;
        }

        .login-toggle {
            flex: 1;
            padding: 10px;
            background: rgba(0, 255, 0, 0.1);
            border: none;
            color: #00ff00;
            cursor: pointer;
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        .login-toggle.active {
            background: #00ff00;
            color: #000;
        }

        .login-toggle:hover {
            background: rgba(0, 255, 0, 0.2);
        }

        .login-toggle.active:hover {
            background: #00ff00;
        }

        .password-group {
            display: none;
        }

        .password-group.show {
            display: block;
        }

        .secret-key-group {
            display: none;
        }

        .secret-key-group.show {
            display: block;
        }

        .help-text {
            font-size: 11px;
            color: #00ff00;
            margin-top: 5px;
            opacity: 0.7;
        }
    </style>
</head>
<body>
    <div class="matrix-bg" id="matrixBg"></div>
    <div class="scanlines"></div>
    
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1><i class="fas fa-terminal"></i> ADMIN ACCESS</h1>
                <p>Secure authentication required</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($showSecretKey) && $showSecretKey): ?>
                <div class="lockout-info">
                    <i class="fas fa-lock"></i> Account locked. Enter secret key to unlock.
                </div>
            <?php endif; ?>

            <form method="POST" id="loginForm">
                <div class="login-options">
                    <button type="button" class="login-toggle active" data-type="secret">Secret Key Login</button>
                    <button type="button" class="login-toggle" data-type="password">Password Login</button>
                </div>

                <div class="secret-key-group show" id="secretKeyGroup">
                    <div class="terminal-prompt">user@admin:~$ access --secret-key</div>
                    <input type="text" name="secret_key" placeholder="Enter secret key for direct access" 
                           value="<?php echo htmlspecialchars($_POST['secret_key'] ?? ''); ?>">
                    <div class="help-text">Use secret key for direct admin access (no password required)</div>
                </div>

                <div class="password-group" id="passwordGroup">
                    <div class="form-group">
                        <div class="terminal-prompt">user@admin:~$ login --email</div>
                        <input type="email" name="email" placeholder="admin@portfolio.com" 
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <div class="terminal-prompt">user@admin:~$ login --password</div>
                        <input type="password" name="password" placeholder="Enter password">
                    </div>
                </div>

                <button type="submit" class="btn">
                    <i class="fas fa-sign-in-alt"></i> ACCESS SYSTEM
                </button>
            </form>

            <?php if ($loginAttempts > 0 && $loginAttempts < $maxAttempts): ?>
                <div class="attempts-warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <?php echo $maxAttempts - $loginAttempts; ?> attempts remaining
                </div>
            <?php endif; ?>

            <div class="login-footer">
                <a href="../index.php">
                    <i class="fas fa-arrow-left"></i> Return to Portfolio
                </a>
            </div>
        </div>
    </div>

    <!-- Lockout Popup Modal -->
    <div class="popup-overlay" id="lockoutPopup">
        <div class="popup-content">
            <div class="popup-header">
                <h2><i class="fas fa-lock"></i> ACCOUNT LOCKED</h2>
                <p>Too many failed login attempts detected</p>
            </div>
            
            <div class="popup-form">
                <p style="color: #ff6600; margin-bottom: 20px;">
                    <i class="fas fa-exclamation-triangle"></i> 
                    Your account has been locked for 8 hours due to multiple failed login attempts.
                </p>
                
                <p style="color: #00ffff; margin-bottom: 20px;">
                    Enter a valid secret key to unlock your account immediately:
                </p>
                
                <input type="text" id="popupSecretKey" class="popup-input" 
                       placeholder="Enter secret key (e.g., ADMIN-2025-KEY-001)" 
                       autocomplete="off">
                
                <div class="lockout-timer" id="lockoutTimer">
                    <i class="fas fa-clock"></i> 
                    Account will unlock in: <span id="timeRemaining">8:00:00</span>
                </div>
            </div>
            
            <div class="popup-buttons">
                <button class="popup-btn popup-btn-primary" onclick="unlockAccount()">
                    <i class="fas fa-key"></i> UNLOCK ACCOUNT
                </button>
                <button class="popup-btn popup-btn-secondary" onclick="closeLockoutPopup()">
                    <i class="fas fa-times"></i> CANCEL
                </button>
            </div>
        </div>
    </div>

    <script>
        // Matrix rain effect
        function createMatrixRain() {
            const matrix = document.getElementById('matrixBg');
            const chars = '01アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン';
            const columns = Math.floor(window.innerWidth / 20);
            
            for (let i = 0; i < columns; i++) {
                const column = document.createElement('div');
                column.style.position = 'absolute';
                column.style.top = '-100px';
                column.style.left = i * 20 + 'px';
                column.style.fontSize = '14px';
                column.style.fontFamily = 'JetBrains Mono, monospace';
                column.style.color = '#00ff00';
                column.style.opacity = '0.7';
                column.style.animation = `matrixFall ${Math.random() * 3 + 2}s linear infinite`;
                column.style.animationDelay = Math.random() * 2 + 's';
                
                let text = '';
                for (let j = 0; j < 20; j++) {
                    text += chars[Math.floor(Math.random() * chars.length)] + '<br>';
                }
                column.innerHTML = text;
                matrix.appendChild(column);
            }
        }

        // Add CSS for matrix animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes matrixFall {
                0% { transform: translateY(-100px); opacity: 0; }
                10% { opacity: 0.7; }
                90% { opacity: 0.7; }
                100% { transform: translateY(100vh); opacity: 0; }
            }
        `;
        document.head.appendChild(style);

        // Initialize matrix rain
        createMatrixRain();

        // Form submission with loading effect
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = this.querySelector('.btn');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> AUTHENTICATING...';
            btn.disabled = true;
            
            // Re-enable after 3 seconds if no redirect
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }, 3000);
        });

        // Auto-focus on email field
        document.querySelector('input[name="email"]').focus();

        // Show secret key field if needed
        const secretKeyGroup = document.getElementById('secretKeyGroup');
        if (secretKeyGroup.classList.contains('show')) {
            secretKeyGroup.querySelector('input').focus();
        }

        // Lockout popup functionality
        function showLockoutPopup() {
            const popup = document.getElementById('lockoutPopup');
            popup.style.display = 'flex';
            document.getElementById('popupSecretKey').focus();
            startLockoutTimer();
        }

        function closeLockoutPopup() {
            const popup = document.getElementById('lockoutPopup');
            popup.style.display = 'none';
        }

        function unlockAccount() {
            const secretKey = document.getElementById('popupSecretKey').value.trim();
            
            if (!secretKey) {
                alert('Please enter a secret key');
                return;
            }

            // Show loading state
            const unlockBtn = document.querySelector('.popup-btn-primary');
            const originalText = unlockBtn.innerHTML;
            unlockBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> UNLOCKING...';
            unlockBtn.disabled = true;

            // Send unlock request
            fetch('unlock_account.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `secret_key=${encodeURIComponent(secretKey)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Success - close popup and refresh page
                    closeLockoutPopup();
                    alert('Account unlocked successfully! You can now login.');
                    location.reload();
                } else {
                    // Error - show message and re-enable button
                    alert('Invalid secret key: ' + data.message);
                    unlockBtn.innerHTML = originalText;
                    unlockBtn.disabled = false;
                }
            })
            .catch(error => {
                alert('Error: ' + error);
                unlockBtn.innerHTML = originalText;
                unlockBtn.disabled = false;
            });
        }

        function startLockoutTimer() {
            const timeElement = document.getElementById('timeRemaining');
            let totalSeconds = 8 * 60 * 60; // 8 hours in seconds
            
            const timer = setInterval(() => {
                const hours = Math.floor(totalSeconds / 3600);
                const minutes = Math.floor((totalSeconds % 3600) / 60);
                const seconds = totalSeconds % 60;
                
                timeElement.textContent = 
                    `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                
                totalSeconds--;
                
                if (totalSeconds < 0) {
                    clearInterval(timer);
                    timeElement.textContent = 'Account unlocked!';
                    timeElement.style.color = '#00ff00';
                }
            }, 1000);
        }

        // Check if account is locked and show popup
        <?php if (isset($showLockoutPopup) && $showLockoutPopup): ?>
            // Account is locked - show popup after page load
            setTimeout(() => {
                showLockoutPopup();
            }, 1000);
        <?php elseif ($loginAttempts >= $maxAttempts && (time() - $lastAttempt) < $lockoutTime): ?>
            // Account is locked - show popup after page load
            setTimeout(() => {
                showLockoutPopup();
            }, 1000);
        <?php endif; ?>

        // Handle Enter key in popup
        document.getElementById('popupSecretKey').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                unlockAccount();
            }
        });

        // Close popup when clicking outside
        document.getElementById('lockoutPopup').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLockoutPopup();
            }
        });

        // Login toggle functionality
        document.querySelectorAll('.login-toggle').forEach(button => {
            button.addEventListener('click', function() {
                const type = this.dataset.type;
                
                // Update active button
                document.querySelectorAll('.login-toggle').forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                
                // Show/hide appropriate form groups
                if (type === 'secret') {
                    document.getElementById('secretKeyGroup').classList.add('show');
                    document.getElementById('passwordGroup').classList.remove('show');
                } else {
                    document.getElementById('secretKeyGroup').classList.remove('show');
                    document.getElementById('passwordGroup').classList.add('show');
                }
            });
        });
    </script>
</body>
</html>
