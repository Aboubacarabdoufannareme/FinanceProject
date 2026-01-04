<?php
require_once 'db.php';
require_once 'auth.php';

$page_title = "Login - LaundryTech";

if ($auth->isLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    $result = $auth->login($email, $password);
    
    if ($result['success']) {
        header("Location: dashboard.php");
        exit();
    } else {
        $error_message = $result['message'];
    }
}

// Include header at the top
include('header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* CSS Variables */
        :root {
            --primary-color: #2A6EBB;
            --secondary-color: #00A86B;
            --accent-color: #FF6B35;
            --light-color: #F8F9FA;
            --dark-color: #212529;
            --gray-color: #6C757D;
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--dark-color);
            background-color: #fff;
            overflow-x: hidden;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Auth Section */
        .auth-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
        }

        /* Animation for auth section */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .animate-on-scroll.animated {
            opacity: 1;
            transform: translateY(0);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        /* Auth Container */
        .auth-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            animation: fadeIn 0.8s ease;
        }

        /* Auth Form */
        .auth-form {
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-form h2 {
            margin-bottom: 10px;
            color: var(--dark-color);
            font-size: 2.2rem;
            font-weight: 600;
        }

        .auth-form > p {
            color: var(--gray-color);
            margin-bottom: 30px;
            font-size: 1.1rem;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-color);
            font-size: 0.95rem;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
            font-family: 'Poppins', sans-serif;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(42, 110, 187, 0.1);
        }

        .password-toggle {
            position: relative;
        }

        .password-toggle i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--gray-color);
            transition: var(--transition);
        }

        .password-toggle i:hover {
            color: var(--primary-color);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .checkbox {
            display: flex;
            align-items: center;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .checkbox input {
            margin-right: 8px;
            width: auto;
            cursor: pointer;
        }

        .forgot-password {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .forgot-password:hover {
            text-decoration: underline;
            color: var(--secondary-color);
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            font-family: 'Poppins', sans-serif;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .btn-primary:hover {
            background-color: #1a5ca3;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(42, 110, 187, 0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-block {
            width: 100%;
            padding: 15px;
            font-size: 1.1rem;
        }

        /* Auth Links */
        .auth-links {
            margin-top: 30px;
            text-align: center;
            color: var(--gray-color);
            font-size: 0.95rem;
        }

        .auth-links a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .auth-links a:hover {
            text-decoration: underline;
            color: var(--secondary-color);
        }

        /* Auth Image Section */
        .auth-image {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .auth-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000" opacity="0.1"><circle cx="500" cy="500" r="400" fill="white"/></svg>') center/contain no-repeat;
        }

        .auth-image img {
            max-width: 80%;
            margin-bottom: 40px;
            position: relative;
            z-index: 1;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .auth-features {
            position: relative;
            z-index: 1;
            width: 100%;
        }

        .auth-features h3 {
            color: white;
            margin-bottom: 20px;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .auth-features ul {
            list-style: none;
        }

        .auth-features li {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            font-size: 1rem;
        }

        .auth-features i {
            margin-right: 15px;
            color: white;
            font-size: 1.1rem;
            background: rgba(255, 255, 255, 0.2);
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Alerts */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            animation: slideInRight 0.3s ease;
        }

        .alert-error {
            background-color: rgba(255, 235, 238, 0.9);
            color: #d32f2f;
            border-left: 4px solid #d32f2f;
        }

        .alert-success {
            background-color: rgba(237, 247, 237, 0.9);
            color: #155724;
            border-left: 4px solid #155724;
        }

        .alert i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .animate-shake {
            animation: shake 0.5s ease-in-out;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .auth-container {
                grid-template-columns: 1fr;
                max-width: 600px;
                margin: 0 auto;
            }
            
            .auth-image {
                display: none;
            }
            
            .auth-form {
                padding: 40px;
            }
            
            .auth-section {
                padding: 80px 0;
            }
        }

        @media (max-width: 576px) {
            .auth-container {
                border-radius: 10px;
            }
            
            .auth-form {
                padding: 30px 20px;
            }
            
            .auth-form h2 {
                font-size: 1.8rem;
            }
            
            .form-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .forgot-password {
                align-self: flex-end;
            }
        }

        /* Loading Animation for Button */
        .btn-loading {
            position: relative;
            color: transparent;
        }

        .btn-loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Additional Interactive Effects */
        .form-group input:valid {
            border-color: #4CAF50;
        }

        .form-group input:invalid:not(:placeholder-shown) {
            border-color: #f44336;
        }

        /* Focus effects for accessibility */
        .btn:focus, 
        input:focus, 
        .forgot-password:focus {
            outline: 2px solid var(--primary-color);
            outline-offset: 2px;
        }

        /* Selection color */
        ::selection {
            background-color: var(--primary-color);
            color: white;
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #1a5ca3;
        }
    </style>
</head>
<body>
    <!-- Header would be included here if you have one -->
    <div style="background: white; padding: 20px 0; box-shadow: var(--shadow);">
        <div class="container">
            <a href="index.php" style="font-size: 1.8rem; font-weight: 700; color: var(--primary-color); text-decoration: none;">
                Laundry<span style="color: var(--secondary-color);">Tech</span>
            </a>
        </div>
    </div>

    <section class="auth-section animate-on-scroll" data-animation="fadeIn">
        <div class="container">
            <div class="auth-container">
                <div class="auth-form">
                    <h2>Welcome Back</h2>
                    <p>Login to your LaundryTech account</p>
                    
                    <?php if ($error_message): ?>
                        <div class="alert alert-error animate-shake">
                            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success_message): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form action="login.php" method="POST" id="loginForm" class="animate-on-scroll" data-animation="fadeInUp">
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required 
                                   placeholder="Enter your email"
                                   pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                                   title="Please enter a valid email address">
                        </div>
                        
                        <div class="form-group">
                            <label for="password">Password</label>
                            <div class="password-toggle">
                                <input type="password" id="password" name="password" required 
                                       placeholder="Enter your password"
                                       minlength="6"
                                       title="Password must be at least 6 characters">
                                <i class="fas fa-eye" id="togglePassword"></i>
                            </div>
                        </div>
                        
                        <div class="form-group form-options">
                            <label class="checkbox">
                                <input type="checkbox" name="remember" id="remember">
                                <span>Remember me</span>
                            </label>
                            <a href="forgot-password.php" class="forgot-password">Forgot Password?</a>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block" id="loginBtn">
                            Login
                        </button>
                    </form>
                    
                    <div class="auth-links">
                        <p>Don't have an account? <a href="register.php">Sign up here</a></p>
                    </div>
                </div>
                
                <div class="auth-image animate-on-scroll" data-animation="slideInRight">
                    <!-- You can replace this with an actual image -->
                    <div style="width: 100%; height: 250px; background: rgba(255,255,255,0.1); border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 40px;">
                        <i class="fas fa-tshirt" style="font-size: 100px; color: white;"></i>
                    </div>
                    <div class="auth-features">
                        <h3>Why Login?</h3>
                        <ul>
                            <li><i class="fas fa-check"></i> Book laundry pickups</li>
                            <li><i class="fas fa-check"></i> Track your orders</li>
                            <li><i class="fas fa-check"></i> View payment history</li>
                            <li><i class="fas fa-check"></i> Manage subscription</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle password visibility
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            
            if (togglePassword) {
                togglePassword.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                });
            }

            // Form submission loading state
            const loginForm = document.getElementById('loginForm');
            const loginBtn = document.getElementById('loginBtn');
            
            if (loginForm) {
                loginForm.addEventListener('submit', function(e) {
                    // Simple validation
                    const email = document.getElementById('email').value;
                    const password = document.getElementById('password').value;
                    
                    if (!email || !password) {
                        e.preventDefault();
                        alert('Please fill in all required fields');
                        return;
                    }
                    
                    // Show loading state
                    loginBtn.classList.add('btn-loading');
                    loginBtn.disabled = true;
                    
                    // Animation for form submission
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 300);
                });
            }

            // Animate elements on scroll
            function animateOnScroll() {
                const elements = document.querySelectorAll('.animate-on-scroll');
                
                elements.forEach(element => {
                    const elementTop = element.getBoundingClientRect().top;
                    const elementBottom = element.getBoundingClientRect().bottom;
                    const viewportHeight = window.innerHeight;
                    
                    if (elementTop < viewportHeight - 100 && elementBottom > 0) {
                        const animation = element.getAttribute('data-animation');
                        const delay = element.getAttribute('data-delay') || 0;
                        
                        setTimeout(() => {
                            element.style.animation = `${animation} 0.8s ease forwards`;
                            element.classList.add('animated');
                        }, delay);
                    }
                });
            }

            // Initial animation check
            animateOnScroll();
            
            // Check on scroll
            window.addEventListener('scroll', animateOnScroll);

            // Remember me functionality
            const rememberCheckbox = document.getElementById('remember');
            const emailInput = document.getElementById('email');
            
            // Load saved credentials if "Remember me" was checked
            if (localStorage.getItem('rememberMe') === 'true') {
                const savedEmail = localStorage.getItem('email');
                if (savedEmail) {
                    emailInput.value = savedEmail;
                    rememberCheckbox.checked = true;
                }
            }

            // Save credentials when form is submitted with "Remember me" checked
            if (loginForm && rememberCheckbox) {
                loginForm.addEventListener('submit', function() {
                    if (rememberCheckbox.checked) {
                        localStorage.setItem('rememberMe', 'true');
                        localStorage.setItem('email', emailInput.value);
                    } else {
                        localStorage.removeItem('rememberMe');
                        localStorage.removeItem('email');
                    }
                });
            }

            // Add focus effect to form inputs
            const inputs = document.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateY(-2px)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateY(0)';
                });
            });

            // Add hover effect to form
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('mouseenter', function() {
                    this.style.boxShadow = '0 8px 30px rgba(0, 0, 0, 0.12)';
                });
                
                form.addEventListener('mouseleave', function() {
                    this.style.boxShadow = 'none';
                });
            }
        });
    </script>

    <!-- Simple Footer -->
    <footer style="background: var(--dark-color); color: white; padding: 40px 0; margin-top: 60px;">
        <div class="container" style="text-align: center;">
            <p>&copy; <?php echo date('Y'); ?> LaundryTech. All rights reserved.</p>
            <p style="color: #adb5bd; font-size: 0.9rem; margin-top: 10px;">
                Professional laundry service with pickup and delivery
            </p>
        </div>
    </footer>
</body>
</html>