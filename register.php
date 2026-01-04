<?php
require_once 'db.php';
require_once 'auth.php';

$page_title = "Register - LaundryTech";

if ($auth->isLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    
    // Validation
    if ($password !== $confirm_password) {
        $error_message = "Passwords do not match";
    } elseif (strlen($password) < 6) {
        $error_message = "Password must be at least 6 characters long";
    } else {
        $result = $auth->register($name, $email, $password, $phone, $address);
        
        if ($result['success']) {
            $success_message = $result['message'] . ' Redirecting to dashboard...';
            echo '<meta http-equiv="refresh" content="2;url=dashboard.php">';
        } else {
            $error_message = $result['message'];
        }
    }
}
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
        /* ===== CSS VARIABLES ===== */
        :root {
            --primary-color: #2A6EBB;
            --secondary-color: #00A86B;
            --accent-color: #FF6B35;
            --success-color: #4CAF50;
            --warning-color: #FF9800;
            --error-color: #F44336;
            --light-color: #F8F9FA;
            --dark-color: #212529;
            --gray-color: #6C757D;
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 40px rgba(0, 0, 0, 0.15);
            --transition: all 0.3s ease;
            --radius: 10px;
        }

        /* ===== RESET & BASE STYLES ===== */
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
            min-height: 100vh;
        }

        /* ===== CONTAINER ===== */
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ===== HEADER ===== */
        .site-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow);
            z-index: 1000;
            padding: 15px 0;
            transition: var(--transition);
        }

        .site-header.scrolled {
            padding: 10px 0;
            background-color: rgba(255, 255, 255, 0.98);
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo span {
            color: var(--secondary-color);
        }

        /* ===== AUTH SECTION ===== */
        .auth-section {
            padding: 140px 0 60px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
        }

        .auth-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(42, 110, 187, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(0, 168, 107, 0.1) 0%, transparent 50%);
        }

        /* ===== AUTH CONTAINER ===== */
        .auth-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            position: relative;
            z-index: 2;
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ===== AUTH FORM ===== */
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

        /* ===== FORM ELEMENTS ===== */
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-color);
            font-size: 0.95rem;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 14px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
            font-family: 'Poppins', sans-serif;
            background: white;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(42, 110, 187, 0.1);
        }

        .form-group input:valid:not(:placeholder-shown) {
            border-color: var(--success-color);
        }

        .form-group input:invalid:not(:placeholder-shown) {
            border-color: var(--error-color);
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        /* ===== PASSWORD TOGGLE ===== */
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
            z-index: 2;
        }

        .password-toggle i:hover {
            color: var(--primary-color);
        }

        /* ===== CHECKBOX ===== */
        .checkbox {
            display: flex;
            align-items: flex-start;
            cursor: pointer;
            font-size: 0.9rem;
            line-height: 1.4;
        }

        .checkbox input {
            margin-right: 10px;
            margin-top: 3px;
            width: auto;
            cursor: pointer;
        }

        .checkbox a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .checkbox a:hover {
            text-decoration: underline;
            color: var(--secondary-color);
        }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-block;
            padding: 16px 32px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            font-family: 'Poppins', sans-serif;
            text-align: center;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), #1a5ca3);
            color: white;
            box-shadow: 0 4px 15px rgba(42, 110, 187, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(42, 110, 187, 0.4);
        }

        .btn-block {
            width: 100%;
            padding: 16px;
            font-size: 1.1rem;
        }

        /* ===== AUTH IMAGE SECTION ===== */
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

        /* Illustration Placeholder */
        .auth-image .illustration {
            width: 80%;
            max-width: 400px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            margin-bottom: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 1;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }

        .auth-image .illustration i {
            font-size: 100px;
            color: white;
            margin-bottom: 20px;
        }

        .auth-image .illustration span {
            font-size: 1.2rem;
            font-weight: 500;
            color: white;
        }

        /* ===== AUTH FEATURES ===== */
        .auth-features {
            position: relative;
            z-index: 1;
            width: 100%;
        }

        .auth-features h3 {
            color: white;
            margin-bottom: 25px;
            font-size: 1.8rem;
            font-weight: 600;
        }

        .auth-features ul {
            list-style: none;
        }

        .auth-features li {
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            font-size: 1rem;
            line-height: 1.4;
        }

        .auth-features i {
            margin-right: 15px;
            color: white;
            font-size: 1.2rem;
            background: rgba(255, 255, 255, 0.2);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* ===== ALERTS ===== */
        .alert {
            padding: 18px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            animation: slideIn 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        @keyframes slideIn {
            from { transform: translateX(-20px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        .alert::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
        }

        .alert-error {
            background-color: rgba(255, 235, 238, 0.9);
            color: var(--error-color);
            border: 1px solid rgba(244, 67, 54, 0.2);
        }

        .alert-error::before {
            background-color: var(--error-color);
        }

        .alert-success {
            background-color: rgba(237, 247, 237, 0.9);
            color: var(--success-color);
            border: 1px solid rgba(76, 175, 80, 0.2);
        }

        .alert-success::before {
            background-color: var(--success-color);
        }

        .alert i {
            margin-right: 12px;
            font-size: 1.3rem;
        }

        .animate-shake {
            animation: shake 0.5s ease-in-out;
        }

        /* ===== AUTH LINKS ===== */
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

        /* ===== PASSWORD STRENGTH INDICATOR ===== */
        .password-strength {
            height: 6px;
            border-radius: 3px;
            background: #e0e0e0;
            margin-top: 8px;
            position: relative;
            overflow: hidden;
        }

        .strength-fill {
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0%;
            border-radius: 3px;
            transition: width 0.3s ease, background-color 0.3s ease;
        }

        .strength-text {
            font-size: 0.8rem;
            margin-top: 5px;
            text-align: right;
            font-weight: 500;
        }

        .strength-weak { color: var(--error-color); }
        .strength-medium { color: var(--warning-color); }
        .strength-strong { color: var(--success-color); }

        /* ===== FORM VALIDATION ===== */
        .form-group .error-message {
            color: var(--error-color);
            font-size: 0.8rem;
            margin-top: 5px;
            display: block;
            animation: fadeIn 0.3s ease;
        }

        .form-group input.error,
        .form-group textarea.error {
            border-color: var(--error-color);
        }

        .form-group input.success,
        .form-group textarea.success {
            border-color: var(--success-color);
        }

        /* ===== ANIMATION CLASSES ===== */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .animate-on-scroll.animated {
            opacity: 1;
            transform: translateY(0);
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

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 1100px) {
            .auth-container {
                gap: 40px;
            }
            
            .auth-form, .auth-image {
                padding: 50px;
            }
        }

        @media (max-width: 992px) {
            .auth-container {
                grid-template-columns: 1fr;
                max-width: 600px;
                margin: 0 auto;
            }
            
            .auth-image {
                padding: 40px;
                order: 2;
            }
            
            .auth-form {
                order: 1;
                padding: 40px;
            }
            
            .auth-section {
                padding: 120px 0 40px;
            }
        }

        @media (max-width: 768px) {
            .auth-container {
                border-radius: 15px;
            }
            
            .auth-form, .auth-image {
                padding: 30px;
            }
            
            .auth-form h2 {
                font-size: 1.8rem;
            }
            
            .auth-image .illustration {
                width: 90%;
                height: 250px;
            }
            
            .auth-image .illustration i {
                font-size: 80px;
            }
        }

        @media (max-width: 576px) {
            .container {
                padding: 0 15px;
            }
            
            .auth-container {
                border-radius: 10px;
            }
            
            .auth-form, .auth-image {
                padding: 25px 20px;
            }
            
            .btn {
                padding: 14px 24px;
            }
            
            .form-group input,
            .form-group textarea {
                padding: 12px 15px;
            }
            
            .auth-features li {
                font-size: 0.9rem;
            }
            
            .auth-features i {
                width: 28px;
                height: 28px;
                font-size: 1rem;
            }
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(var(--primary-color), var(--secondary-color));
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(#1a5ca3, #008a57);
        }

        /* ===== SELECTION ===== */
        ::selection {
            background-color: var(--primary-color);
            color: white;
        }

        /* ===== FOCUS STYLES ===== */
        :focus {
            outline: 2px solid var(--primary-color);
            outline-offset: 2px;
        }

        /* ===== LOADING ANIMATION ===== */
        .btn-loading {
            position: relative;
            color: transparent !important;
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
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* ===== FOOTER ===== */
        .site-footer {
            background-color: var(--dark-color);
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
            position: relative;
        }

        .site-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary-color), transparent);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            color: white;
            margin-bottom: 20px;
            font-size: 1.2rem;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }

        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #adb5bd;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="site-header" id="siteHeader">
        <div class="container header-container">
            <a href="index.php" class="logo">
                <i class="fas fa-tshirt"></i>
                Laundry<span>Tech</span>
            </a>
            
            <nav style="display: flex; gap: 20px;">
                <a href="login.php" style="text-decoration: none; color: var(--dark-color); font-weight: 500; padding: 8px 16px; border-radius: 5px; transition: var(--transition);">Login</a>
                <a href="register.php" style="text-decoration: none; background: var(--primary-color); color: white; font-weight: 500; padding: 8px 16px; border-radius: 5px; transition: var(--transition);">Sign Up</a>
            </nav>
        </div>
    </header>

    <section class="auth-section animate-on-scroll" data-animation="fadeIn">
        <div class="container">
            <div class="auth-container">
                <div class="auth-image animate-on-scroll" data-animation="slideInLeft">
                    <!-- Illustration Placeholder -->
                    <div class="illustration">
                        <i class="fas fa-user-plus"></i>
                        <span>Join LaundryTech</span>
                    </div>
                    
                    <div class="auth-features">
                        <h3>Join LaundryTech Today</h3>
                        <ul>
                            <li><i class="fas fa-check"></i> Easy laundry booking</li>
                            <li><i class="fas fa-check"></i> Real-time order tracking</li>
                            <li><i class="fas fa-check"></i> Secure payments</li>
                            <li><i class="fas fa-check"></i> Priority customer support</li>
                            <li><i class="fas fa-check"></i> Subscription discounts</li>
                        </ul>
                    </div>
                </div>
                
                <div class="auth-form">
                    <h2>Create Account</h2>
                    <p>Sign up to start using LaundryTech services</p>
                    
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
                    
                    <form action="register.php" method="POST" id="registerForm" class="animate-on-scroll" data-animation="fadeInUp">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required 
                                   placeholder="Enter your full name"
                                   minlength="2"
                                   maxlength="100">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required 
                                   placeholder="Enter your email"
                                   pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$">
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" 
                                   placeholder="Enter your phone number"
                                   pattern="[0-9+\-\s()]{10,}">
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Address for Pickup</label>
                            <textarea id="address" name="address" rows="3" 
                                      placeholder="Enter your address for pickup"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="password">Password *</label>
                            <div class="password-toggle">
                                <input type="password" id="password" name="password" required 
                                       placeholder="Enter your password (min. 6 characters)"
                                       minlength="6">
                                <i class="fas fa-eye" id="togglePassword"></i>
                            </div>
                            <div class="password-strength">
                                <div class="strength-fill" id="strengthFill"></div>
                            </div>
                            <div class="strength-text" id="strengthText"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Confirm Password *</label>
                            <div class="password-toggle">
                                <input type="password" id="confirm_password" name="confirm_password" required 
                                       placeholder="Confirm your password"
                                       minlength="6">
                                <i class="fas fa-eye" id="toggleConfirmPassword"></i>
                            </div>
                            <div id="passwordMatch" class="error-message"></div>
                        </div>
                        
                        <div class="form-group">
                            <label class="checkbox">
                                <input type="checkbox" name="terms" id="terms" required>
                                <span>I agree to the <a href="terms.php" target="_blank">Terms of Service</a> and <a href="privacy.php" target="_blank">Privacy Policy</a></span>
                            </label>
                            <div id="termsError" class="error-message"></div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block" id="submitBtn">
                            Create Account
                        </button>
                    </form>
                    
                    <div class="auth-links">
                        <p>Already have an account? <a href="login.php">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-column">
                    <h3>LaundryTech</h3>
                    <p>Laundry made simple. Professional laundry service with pickup and delivery.</p>
                </div>
                
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php" style="color: #adb5bd; text-decoration: none;">Home</a></li>
                        <li><a href="how-it-works.php" style="color: #adb5bd; text-decoration: none;">How It Works</a></li>
                        <li><a href="services.php" style="color: #adb5bd; text-decoration: none;">Services</a></li>
                        <li><a href="login.php" style="color: #adb5bd; text-decoration: none;">Login</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Clean Street, Accra</li>
                        <li><i class="fas fa-phone"></i> +233 24 123 4567</li>
                        <li><i class="fas fa-envelope"></i> info@laundrytech.com</li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> LaundryTech. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Password toggle functionality
            const togglePassword = document.getElementById('togglePassword');
            const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('confirm_password');
            
            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                });
            }
            
            if (toggleConfirmPassword && confirmPasswordInput) {
                toggleConfirmPassword.addEventListener('click', function() {
                    const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    confirmPasswordInput.setAttribute('type', type);
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                });
            }
            
            // Password strength indicator
            const password = document.getElementById('password');
            const strengthFill = document.getElementById('strengthFill');
            const strengthText = document.getElementById('strengthText');
            
            function calculatePasswordStrength(password) {
                let strength = 0;
                
                // Length check
                if (password.length >= 8) strength++;
                if (password.length >= 12) strength++;
                
                // Character variety checks
                if (/[a-z]/.test(password)) strength++;
                if (/[A-Z]/.test(password)) strength++;
                if (/[0-9]/.test(password)) strength++;
                if (/[^a-zA-Z0-9]/.test(password)) strength++;
                
                return strength;
            }
            
            function updatePasswordStrength() {
                const password = passwordInput.value;
                const strength = calculatePasswordStrength(password);
                
                // Update visual indicator
                let width = 0;
                let color = '';
                let text = '';
                
                if (password.length === 0) {
                    width = 0;
                    text = '';
                } else if (strength <= 2) {
                    width = 33;
                    color = '#ff6b6b';
                    text = 'Weak';
                } else if (strength <= 4) {
                    width = 66;
                    color = '#ffd93d';
                    text = 'Medium';
                } else {
                    width = 100;
                    color = '#6bcf7f';
                    text = 'Strong';
                }
                
                if (strengthFill) {
                    strengthFill.style.width = width + '%';
                    strengthFill.style.backgroundColor = color;
                }
                
                if (strengthText) {
                    strengthText.textContent = text;
                    strengthText.className = 'strength-text';
                    if (text) strengthText.classList.add('strength-' + text.toLowerCase());
                }
            }
            
            if (password) {
                password.addEventListener('input', updatePasswordStrength);
                updatePasswordStrength(); // Initial check
            }
            
            // Password match validation
            function validatePasswordMatch() {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;
                const matchElement = document.getElementById('passwordMatch');
                
                if (!matchElement) return;
                
                if (confirmPassword && password !== confirmPassword) {
                    matchElement.textContent = 'Passwords do not match';
                    matchElement.style.color = 'var(--error-color)';
                    confirmPasswordInput.classList.add('error');
                    confirmPasswordInput.classList.remove('success');
                } else if (confirmPassword) {
                    matchElement.textContent = 'Passwords match';
                    matchElement.style.color = 'var(--success-color)';
                    confirmPasswordInput.classList.remove('error');
                    confirmPasswordInput.classList.add('success');
                } else {
                    matchElement.textContent = '';
                    confirmPasswordInput.classList.remove('error', 'success');
                }
            }
            
            if (passwordInput && confirmPasswordInput) {
                passwordInput.addEventListener('input', validatePasswordMatch);
                confirmPasswordInput.addEventListener('input', validatePasswordMatch);
                validatePasswordMatch(); // Initial check
            }
            
            // Form validation
            const registerForm = document.getElementById('registerForm');
            const submitBtn = document.getElementById('submitBtn');
            const termsCheckbox = document.getElementById('terms');
            const termsError = document.getElementById('termsError');
            
            function validateForm() {
                let isValid = true;
                
                // Validate terms agreement
                if (!termsCheckbox.checked) {
                    termsError.textContent = 'You must agree to the terms and conditions';
                    isValid = false;
                } else {
                    termsError.textContent = '';
                }
                
                // Validate password match
                if (passwordInput.value !== confirmPasswordInput.value) {
                    isValid = false;
                }
                
                // Validate password strength
                if (passwordInput.value.length < 6) {
                    isValid = false;
                }
                
                return isValid;
            }
            
            if (registerForm && submitBtn) {
                registerForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    if (!validateForm()) {
                        // Add shake animation to form
                        this.style.animation = 'shake 0.5s ease-in-out';
                        setTimeout(() => {
                            this.style.animation = '';
                        }, 500);
                        return;
                    }
                    
                    // Show loading state
                    const originalText = submitBtn.innerHTML;
                    submitBtn.classList.add('btn-loading');
                    submitBtn.disabled = true;
                    
                    // Add ripple effect
                    const ripple = document.createElement('span');
                    ripple.style.position = 'absolute';
                    ripple.style.background = 'rgba(255, 255, 255, 0.4)';
                    ripple.style.borderRadius = '50%';
                    ripple.style.transform = 'scale(0)';
                    ripple.style.animation = 'ripple 0.6s linear';
                    ripple.style.left = '50%';
                    ripple.style.top = '50%';
                    submitBtn.appendChild(ripple);
                    
                    setTimeout(() => ripple.remove(), 600);
                    
                    // Add ripple animation if not already added
                    if (!document.querySelector('style#ripple-animation')) {
                        const style = document.createElement('style');
                        style.id = 'ripple-animation';
                        style.textContent = `
                            @keyframes ripple {
                                to {
                                    transform: scale(4);
                                    opacity: 0;
                                }
                            }
                        `;
                        document.head.appendChild(style);
                    }
                    
                    // Submit form after animation
                    setTimeout(() => {
                        registerForm.submit();
                    }, 1000);
                });
                
                // Real-time validation
                registerForm.addEventListener('input', function(e) {
                    const target = e.target;
                    
                    // Clear any existing error messages
                    const errorElement = target.nextElementSibling;
                    if (errorElement && errorElement.classList.contains('error-message')) {
                        errorElement.textContent = '';
                    }
                    
                    // Add success/error classes based on validation
                    if (target.checkValidity()) {
                        target.classList.remove('error');
                        target.classList.add('success');
                    } else {
                        target.classList.remove('success');
                        target.classList.add('error');
                    }
                });
            }
            
            // Terms checkbox validation
            if (termsCheckbox && termsError) {
                termsCheckbox.addEventListener('change', function() {
                    if (this.checked) {
                        termsError.textContent = '';
                    }
                });
            }
            
            // Animate on scroll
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
            
            // Header scroll effect
            window.addEventListener('scroll', function() {
                const header = document.getElementById('siteHeader');
                if (header && window.scrollY > 50) {
                    header.classList.add('scrolled');
                } else if (header) {
                    header.classList.remove('scrolled');
                }
            });
            
            // Focus effects for form inputs
            const inputs = document.querySelectorAll('input, textarea');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateY(-2px)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateY(0)';
                });
            });
            
            // Auto-format phone number
            const phoneInput = document.getElementById('phone');
            if (phoneInput) {
                phoneInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 3 && value.length <= 6) {
                        value = value.slice(0, 3) + '-' + value.slice(3);
                    } else if (value.length > 6) {
                        value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6, 10);
                    }
                    e.target.value = value;
                });
            }
            
            // Initialize with scroll check
            window.dispatchEvent(new Event('scroll'));
        });
    </script>
</body>
</html>