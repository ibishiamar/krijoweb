<?php
require_once 'config.php';

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('admin.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = sanitize($_POST['full_name']);
    
    // Validations
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Ju lutem plotësoni të gjitha fushat e detyrueshme.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email adresa nuk është valide.';
    } elseif (strlen($username) < 3) {
        $error = 'Username duhet të ketë së paku 3 karaktere.';
    } elseif (strlen($password) < 6) {
        $error = 'Password duhet të ketë së paku 6 karaktere.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwordat nuk përputhen.';
    } else {
        // Check if username or email already exists
        $checkSql = "SELECT * FROM users WHERE username = ? OR email = ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("ss", $username, $email);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            $error = 'Username ose email ekziston tashmë.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $sql = "INSERT INTO users (username, email, password, role) 
                    VALUES (?, ?, ?, 'staff')";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $username, $email, $hashed_password);
            
            if ($stmt->execute()) {
                $success = 'Regjistrimi u krye me sukses! Tani mund të hyni në sistem.';
                $_POST = array();
            } else {
                $error = 'Gabim gjatë regjistrimit: ' . $conn->error;
            }
            $stmt->close();
        }
        $checkStmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regjistrohu | Admin Panel - KrijoWeb.tech</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Animated Background */
        body::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(120,119,200,0.3) 0%, transparent 70%);
            top: -200px;
            right: -200px;
            border-radius: 50%;
            animation: float 20s ease-in-out infinite;
        }
        
        body::after {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(199,121,208,0.2) 0%, transparent 70%);
            bottom: -250px;
            left: -250px;
            border-radius: 50%;
            animation: float 15s ease-in-out infinite reverse;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(50px, 30px) scale(1.1); }
        }
        
        /* Particles */
        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }
        
        .particle {
            position: absolute;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: particleFloat linear infinite;
        }
        
        @keyframes particleFloat {
            from { transform: translateY(100vh) rotate(0deg); }
            to { transform: translateY(-100vh) rotate(360deg); }
        }
        
        /* Register Container */
        .register-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 520px;
        }
        
        .register-container {
            background: rgba(255,255,255,0.98);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            animation: slideUp 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        /* Header */
        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 35px 30px;
            text-align: center;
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
            animation: shine 8s ease-in-out infinite;
        }
        
        @keyframes shine {
            0%, 100% { transform: translateX(-30%) translateY(-30%) rotate(0deg); }
            50% { transform: translateX(30%) translateY(30%) rotate(180deg); }
        }
        
        .logo-icon {
            width: 70px;
            height: 70px;
            background: rgba(255,255,255,0.2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 35px;
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255,255,255,0.4); }
            50% { transform: scale(1.05); box-shadow: 0 0 0 15px rgba(255,255,255,0); }
        }
        
        .register-header h1 {
            font-size: 28px;
            color: white;
            margin-bottom: 8px;
            font-weight: 700;
        }
        
        .register-header p {
            color: rgba(255,255,255,0.85);
            font-size: 14px;
        }
        
        /* Body */
        .register-body {
            padding: 35px;
            background: white;
        }
        
        /* Form Groups */
        .form-group {
            margin-bottom: 22px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #1e293b;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .form-group label i {
            margin-right: 8px;
            color: #667eea;
        }
        
        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .input-wrapper i.input-icon {
            position: absolute;
            left: 15px;
            color: #94a3b8;
            font-size: 16px;
            transition: all 0.3s ease;
            z-index: 1;
        }
        
        .form-group input {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            background: #f8fafc;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102,126,234,0.1);
        }
        
        .form-group input:focus + .input-icon i {
            color: #667eea;
        }
        
        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 15px;
            background: none;
            border: none;
            cursor: pointer;
            color: #94a3b8;
            font-size: 16px;
            transition: all 0.3s ease;
            z-index: 2;
        }
        
        .password-toggle:hover {
            color: #667eea;
        }
        
        /* Password Requirements */
        .password-requirements {
            font-size: 11px;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .req-item {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #94a3b8;
            transition: all 0.3s ease;
        }
        
        .req-item.valid {
            color: #10b981;
        }
        
        .req-item i {
            font-size: 10px;
        }
        
        .optional {
            font-size: 11px;
            color: #94a3b8;
            margin-left: 5px;
            font-weight: normal;
        }
        
        /* Submit Button */
        .btn-register {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
            position: relative;
            overflow: hidden;
        }
        
        .btn-register::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-register:hover::before {
            left: 100%;
        }
        
        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(102,126,234,0.5);
        }
        
        .btn-register i {
            font-size: 18px;
        }
        
        /* Alerts */
        .alert {
            padding: 14px 16px;
            border-radius: 16px;
            margin-bottom: 25px;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: shake 0.5s ease;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border-left: 4px solid #dc2626;
        }
        
        .alert-success {
            background: #ecfdf5;
            color: #059669;
            border-left: 4px solid #059669;
        }
        
        .alert i {
            font-size: 18px;
        }
        
        .alert a {
            color: #059669;
            font-weight: bold;
            text-decoration: none;
        }
        
        .alert a:hover {
            text-decoration: underline;
        }
        
        /* Footer */
        .register-footer {
            text-align: center;
            padding-top: 20px;
            margin-top: 15px;
            border-top: 1px solid #e2e8f0;
        }
        
        .register-footer p {
            font-size: 13px;
            color: #64748b;
        }
        
        .register-footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .register-footer a:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        
        /* Security Badge */
        .security-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 20px;
            font-size: 11px;
            color: #94a3b8;
        }
        
        .security-badge i {
            font-size: 12px;
        }
        
        /* Responsive */
        @media (max-width: 520px) {
            .register-header {
                padding: 25px 20px;
            }
            
            .register-body {
                padding: 25px 20px;
            }
            
            .logo-icon {
                width: 55px;
                height: 55px;
                font-size: 28px;
            }
            
            .register-header h1 {
                font-size: 24px;
            }
            
            .password-requirements {
                flex-direction: column;
                gap: 5px;
                align-items: flex-start;
            }
        }
        
        /* Loading animation */
        .btn-register.loading {
            pointer-events: none;
            opacity: 0.7;
        }
        
        .btn-register.loading i {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        /* Strength meter */
        .strength-meter {
            height: 4px;
            background: #e2e8f0;
            border-radius: 2px;
            margin-top: 8px;
            overflow: hidden;
        }
        
        .strength-meter-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }
        
        .strength-meter-fill.weak { background: #ef4444; width: 25%; }
        .strength-meter-fill.medium { background: #f59e0b; width: 50%; }
        .strength-meter-fill.strong { background: #10b981; width: 75%; }
        .strength-meter-fill.very-strong { background: #059669; width: 100%; }
    </style>
</head>
<body>
    <!-- Particles -->
    <div class="particles" id="particles"></div>
    
    <div class="register-wrapper">
        <div class="register-container">
            <div class="register-header">
                <div class="logo-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h1>Krijo<span style="color: #ffd700;">Web</span>.tech</h1>
                <p>Krijo llogarinë tënde administruese</p>
            </div>
            
            <div class="register-body">
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span><?php echo $error; ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo $success; ?> <a href="login.php">Kliko këtu për të hyrë</a></span>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" id="registerForm">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Emri i plotë <span class="optional">(opsional)</span></label>
                        <div class="input-wrapper">
                            <i class="fas fa-user-circle input-icon"></i>
                            <input type="text" name="full_name" placeholder="Shkruani emrin dhe mbiemrin" value="<?php echo $_POST['full_name'] ?? ''; ?>" id="fullName">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-user-tag"></i> Username *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-at input-icon"></i>
                            <input type="text" name="username" required placeholder="Shkruani username" value="<?php echo $_POST['username'] ?? ''; ?>" id="username">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Email *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" name="email" required placeholder="email@example.com" value="<?php echo $_POST['email'] ?? ''; ?>" id="email">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Password *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-key input-icon"></i>
                            <input type="password" name="password" required placeholder="Minimumi 6 karaktere" id="password">
                            <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                <i class="fas fa-eye" id="toggleIconPassword"></i>
                            </button>
                        </div>
                        <div class="strength-meter">
                            <div class="strength-meter-fill" id="strengthFill"></div>
                        </div>
                        <div class="password-requirements" id="passwordReqs">
                            <span class="req-item" id="reqLength"><i class="fas fa-circle"></i> Min 6 karaktere</span>
                            <span class="req-item" id="reqUpper"><i class="fas fa-circle"></i> 1 shkronjë e madhe</span>
                            <span class="req-item" id="reqNumber"><i class="fas fa-circle"></i> 1 numër</span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Konfirmo Password *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-check-circle input-icon"></i>
                            <input type="password" name="confirm_password" required placeholder="Përsërit passwordin" id="confirmPassword">
                            <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword')">
                                <i class="fas fa-eye" id="toggleIconConfirm"></i>
                            </button>
                        </div>
                        <div id="matchStatus" style="font-size: 11px; margin-top: 5px;"></div>
                    </div>
                    
                    <button type="submit" class="btn-register" id="registerBtn">
                        <i class="fas fa-user-plus"></i>
                        <span>Regjistrohu</span>
                    </button>
                </form>
                
                <div class="register-footer">
                    <p>Ke llogari? <a href="login.php">Hyr tani</a></p>
                </div>
                
                <div class="security-badge">
                    <i class="fas fa-shield-alt"></i>
                    <span>Të gjitha të dhënat janë të sigurta</span>
                    <i class="fas fa-lock"></i>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Create particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 50;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                const size = Math.random() * 6 + 2;
                particle.style.width = size + 'px';
                particle.style.height = size + 'px';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDuration = Math.random() * 15 + 10 + 's';
                particle.style.animationDelay = Math.random() * 10 + 's';
                particlesContainer.appendChild(particle);
            }
        }
        
        // Toggle password visibility
        function togglePassword(fieldId) {
            const input = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId === 'password' ? 'toggleIconPassword' : 'toggleIconConfirm');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
        
        // Password strength checker
        const passwordInput = document.getElementById('password');
        const strengthFill = document.getElementById('strengthFill');
        const reqLength = document.getElementById('reqLength');
        const reqUpper = document.getElementById('reqUpper');
        const reqNumber = document.getElementById('reqNumber');
        
        function checkPasswordStrength() {
            const password = passwordInput.value;
            let strength = 0;
            
            // Length check
            if (password.length >= 6) {
                reqLength.classList.add('valid');
                reqLength.innerHTML = '<i class="fas fa-check-circle"></i> Min 6 karaktere';
                strength++;
            } else {
                reqLength.classList.remove('valid');
                reqLength.innerHTML = '<i class="fas fa-circle"></i> Min 6 karaktere';
            }
            
            // Uppercase check
            if (/[A-Z]/.test(password)) {
                reqUpper.classList.add('valid');
                reqUpper.innerHTML = '<i class="fas fa-check-circle"></i> 1 shkronjë e madhe';
                strength++;
            } else {
                reqUpper.classList.remove('valid');
                reqUpper.innerHTML = '<i class="fas fa-circle"></i> 1 shkronjë e madhe';
            }
            
            // Number check
            if (/[0-9]/.test(password)) {
                reqNumber.classList.add('valid');
                reqNumber.innerHTML = '<i class="fas fa-check-circle"></i> 1 numër';
                strength++;
            } else {
                reqNumber.classList.remove('valid');
                reqNumber.innerHTML = '<i class="fas fa-circle"></i> 1 numër';
            }
            
            // Update strength meter
            if (strength === 0) {
                strengthFill.className = 'strength-meter-fill';
            } else if (strength === 1) {
                strengthFill.className = 'strength-meter-fill weak';
            } else if (strength === 2) {
                strengthFill.className = 'strength-meter-fill medium';
            } else if (strength === 3) {
                strengthFill.className = 'strength-meter-fill strong';
            }
        }
        
        passwordInput.addEventListener('keyup', checkPasswordStrength);
        
        // Password match check
        const confirmInput = document.getElementById('confirmPassword');
        const matchStatus = document.getElementById('matchStatus');
        
        function checkPasswordMatch() {
            const password = passwordInput.value;
            const confirm = confirmInput.value;
            
            if (confirm.length === 0) {
                matchStatus.innerHTML = '';
                matchStatus.style.color = '';
            } else if (password === confirm) {
                matchStatus.innerHTML = '<i class="fas fa-check-circle"></i> Passwordat përputhen';
                matchStatus.style.color = '#10b981';
            } else {
                matchStatus.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Passwordat nuk përputhen';
                matchStatus.style.color = '#ef4444';
            }
        }
        
        passwordInput.addEventListener('keyup', checkPasswordMatch);
        confirmInput.addEventListener('keyup', checkPasswordMatch);
        
        // Form validation
        const registerForm = document.getElementById('registerForm');
        const registerBtn = document.getElementById('registerBtn');
        
        registerForm.addEventListener('submit', function(e) {
            const username = document.getElementById('username').value;
            const email = document.getElementById('email').value;
            const password = passwordInput.value;
            const confirm = confirmInput.value;
            
            if (!username || !email || !password) {
                e.preventDefault();
                showError('Ju lutem plotësoni të gjitha fushat e detyrueshme');
                return;
            }
            
            if (password !== confirm) {
                e.preventDefault();
                showError('Passwordat nuk përputhen');
                return;
            }
            
            if (password.length < 6) {
                e.preventDefault();
                showError('Password duhet të ketë së paku 6 karaktere');
                return;
            }
            
            registerBtn.classList.add('loading');
            registerBtn.innerHTML = '<i class="fas fa-spinner"></i><span>Duke regjistruar...</span>';
        });
        
        function showError(message) {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'alert alert-error';
            errorDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i><span>' + message + '</span>';
            
            const existingAlert = document.querySelector('.alert');
            if (existingAlert) {
                existingAlert.remove();
            }
            
            const form = document.getElementById('registerForm');
            form.insertAdjacentElement('beforebegin', errorDiv);
            
            setTimeout(() => {
                errorDiv.style.opacity = '0';
                setTimeout(() => errorDiv.remove(), 300);
            }, 4000);
        }
        
        // Add focus animations
        const inputs = document.querySelectorAll('.form-group input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.parentElement.style.transform = 'translateX(5px)';
            });
            input.addEventListener('blur', function() {
                this.parentElement.parentElement.style.transform = 'translateX(0)';
            });
        });
        
        // Initialize particles
        createParticles();
        
        // 3D hover effect
        const container = document.querySelector('.register-container');
        let mouseX = 0, mouseY = 0;
        
        document.addEventListener('mousemove', (e) => {
            mouseX = (e.clientX / window.innerWidth - 0.5) * 10;
            mouseY = (e.clientY / window.innerHeight - 0.5) * 10;
            
            container.style.transform = `perspective(1000px) rotateY(${mouseX}deg) rotateX(${-mouseY}deg)`;
        });
        
        document.addEventListener('mouseleave', () => {
            container.style.transform = 'perspective(1000px) rotateY(0deg) rotateX(0deg)';
        });
    </script>
</body>
</html>