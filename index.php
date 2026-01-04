<?php
session_start();
$page_title = "LaundryTech - Laundry Made Simple";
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

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--dark-color);
            background-color: #fff;
            overflow-x: hidden;
        }

        /* ===== CONTAINER ===== */
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ===== TYPOGRAPHY ===== */
        h1, h2, h3, h4 {
            font-weight: 600;
            line-height: 1.3;
            margin-bottom: 1rem;
        }

        h1 {
            font-size: clamp(2.5rem, 5vw, 3.5rem);
        }

        h2 {
            font-size: clamp(1.8rem, 4vw, 2.5rem);
        }

        h3 {
            font-size: clamp(1.3rem, 3vw, 1.5rem);
        }

        p {
            margin-bottom: 1rem;
            font-size: clamp(1rem, 2vw, 1.1rem);
        }

        .highlight {
            color: var(--primary-color);
            position: relative;
            display: inline-block;
        }

        .highlight::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 0;
            width: 100%;
            height: 8px;
            background: linear-gradient(90deg, transparent, rgba(42, 110, 187, 0.2), transparent);
            border-radius: 4px;
            z-index: -1;
        }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-block;
            padding: 14px 32px;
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

        .btn-secondary {
            background: linear-gradient(135deg, var(--secondary-color), #008a57);
            color: white;
            box-shadow: 0 4px 15px rgba(0, 168, 107, 0.3);
        }

        .btn-secondary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 168, 107, 0.4);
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

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 30px;
            align-items: center;
        }

        .nav-menu a {
            text-decoration: none;
            color: var(--dark-color);
            font-weight: 500;
            transition: var(--transition);
            position: relative;
            padding: 5px 0;
        }

        .nav-menu a:hover {
            color: var(--primary-color);
        }

        .nav-menu a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            transition: var(--transition);
        }

        .nav-menu a:hover::after {
            width: 100%;
        }

        .hamburger {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--dark-color);
            transition: var(--transition);
        }

        .hamburger:hover {
            color: var(--primary-color);
        }

        /* ===== HERO SECTION ===== */
        .hero {
            padding: 180px 0 100px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            overflow: hidden;
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .hero::before {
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

        .hero-content {
            max-width: 600px;
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            margin-bottom: 20px;
            animation-delay: 0.2s !important;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            color: var(--gray-color);
            animation-delay: 0.4s !important;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            margin-top: 30px;
            flex-wrap: wrap;
            animation-delay: 0.6s !important;
        }

        .hero-image {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 50%;
            height: 100%;
            pointer-events: none;
        }

        .app-mockup, .rider-illustration {
            position: absolute;
            filter: drop-shadow(0 10px 30px rgba(0, 0, 0, 0.2));
        }

        .app-mockup {
            top: 20%;
            right: 20%;
            width: 300px;
            z-index: 2;
        }

        .rider-illustration {
            top: 40%;
            right: 5%;
            width: 400px;
            z-index: 1;
        }

        /* ===== FEATURES SECTION ===== */
        .features {
            padding: 100px 0;
            background-color: white;
            position: relative;
            overflow: hidden;
        }

        .features::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary-color), transparent);
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .feature-card {
            background: white;
            padding: 40px 30px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.6s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            color: white;
            transition: var(--transition);
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .feature-card h3 {
            margin-bottom: 15px;
            color: var(--dark-color);
        }

        .feature-card p {
            color: var(--gray-color);
            font-size: 0.95rem;
        }

        /* ===== STATS SECTION ===== */
        .stats {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--primary-color), #1a5ca3);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .stats::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 30% 70%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 70% 30%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .stat {
            padding: 30px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: var(--radius);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: var(--transition);
        }

        .stat:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .stat h3 {
            font-size: 3rem;
            margin-bottom: 10px;
            font-weight: 700;
            background: linear-gradient(90deg, #fff, #e6f7ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .stat p {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.9);
        }

        /* ===== ANIMATIONS ===== */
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

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(2deg);
            }
        }

        @keyframes float-delayed {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(-2deg);
            }
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(42, 110, 187, 0.7);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(42, 110, 187, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(42, 110, 187, 0);
            }
        }

        .floating {
            animation: float 3s ease-in-out infinite;
        }

        .floating-delayed {
            animation: float-delayed 3s ease-in-out infinite 0.5s;
        }

        .pulse-animation {
            animation: pulse 2s infinite;
        }

        /* ===== FOOTER ===== */
        .site-footer {
            background-color: var(--dark-color);
            color: white;
            padding: 60px 0 20px;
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

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 12px;
        }

        .footer-column a {
            color: #adb5bd;
            text-decoration: none;
            transition: var(--transition);
            display: inline-block;
        }

        .footer-column a:hover {
            color: white;
            transform: translateX(5px);
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: var(--transition);
        }

        .social-links a:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #adb5bd;
            font-size: 0.9rem;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 1200px) {
            .hero-image {
                width: 45%;
            }
        }

        @media (max-width: 992px) {
            .hero {
                padding: 150px 0 80px;
            }
            
            .hero-image {
                position: relative;
                width: 100%;
                height: 400px;
                transform: none;
                margin-top: 50px;
                order: 2;
            }
            
            .hero-content {
                order: 1;
            }
            
            .hamburger {
                display: block;
            }
            
            .nav-menu {
                position: fixed;
                top: 70px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 70px);
                background-color: white;
                flex-direction: column;
                align-items: center;
                justify-content: flex-start;
                padding-top: 50px;
                transition: var(--transition);
                box-shadow: var(--shadow);
                z-index: 999;
            }
            
            .nav-menu.active {
                left: 0;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
                max-width: 500px;
                margin: 0 auto;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .hero-buttons {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .btn {
                width: 100%;
                margin-bottom: 10px;
            }
            
            .app-mockup, .rider-illustration {
                position: relative;
                margin: 0 auto;
                width: 80%;
                max-width: 300px;
            }
            
            .hero-image {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 30px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .stat h3 {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 576px) {
            .container {
                padding: 0 15px;
            }
            
            .hero {
                padding: 130px 0 60px;
            }
            
            .features, .stats {
                padding: 60px 0;
            }
            
            .feature-card {
                padding: 30px 20px;
            }
            
            .footer-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .footer-column h3::after {
                left: 50%;
                transform: translateX(-50%);
            }
        }

        /* ===== UTILITY CLASSES ===== */
        .text-center {
            text-align: center;
        }

        .mt-1 { margin-top: 1rem; }
        .mt-2 { margin-top: 2rem; }
        .mt-3 { margin-top: 3rem; }
        .mb-1 { margin-bottom: 1rem; }
        .mb-2 { margin-bottom: 2rem; }
        .mb-3 { margin-bottom: 3rem; }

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
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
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
            
            <button class="hamburger" id="hamburger" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            
            <nav class="nav" aria-label="Main navigation">
                <ul class="nav-menu" id="navMenu">
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="how-it-works.php">How It Works</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="pricing.php">Pricing</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="dashboard.php" class="btn btn-primary">Dashboard</a></li>
                        <li><a href="logout.php" class="btn btn-secondary">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="btn btn-primary">Login</a></li>
                        <li><a href="register.php" class="btn btn-secondary">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="hero animate-on-scroll" data-animation="fadeInUp">
            <div class="container">
                <div class="hero-content">
                    <h1>Laundry made <span class="highlight">simple.</span></h1>
                    <p>Professional laundry service with pickup and delivery. We handle the dirty work so you don't have to.</p>
                    <div class="hero-buttons">
                        <a href="register.php" class="btn btn-primary pulse-animation">
                            <i class="fas fa-calendar-alt"></i> Book a Pickup
                        </a>
                        <a href="how-it-works.php" class="btn btn-secondary">
                            <i class="fas fa-play-circle"></i> How It Works
                        </a>
                    </div>
                </div>
                <div class="hero-image">
                    <!-- App Mockup Placeholder -->
                    <div class="app-mockup floating">
                        <div style="width: 300px; height: 600px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 30px; position: relative; overflow: hidden; box-shadow: var(--shadow-lg);">
                            <div style="position: absolute; top: 30px; left: 20px; right: 20px; bottom: 30px; background: white; border-radius: 20px; padding: 20px;">
                                <div style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); height: 100px; border-radius: 15px; margin-bottom: 20px; display: flex; align-items: center; justify-content: center;">
                                    <span style="color: white; font-size: 1.5rem; font-weight: 600;">LaundryTech</span>
                                </div>
                                <div style="display: flex; flex-direction: column; gap: 15px;">
                                    <div style="background: #f8f9fa; height: 40px; border-radius: 8px;"></div>
                                    <div style="background: #f8f9fa; height: 40px; border-radius: 8px;"></div>
                                    <div style="background: #f8f9fa; height: 40px; border-radius: 8px;"></div>
                                    <div style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); height: 50px; border-radius: 8px; margin-top: 20px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Rider Illustration Placeholder -->
                    <div class="rider-illustration floating-delayed">
                        <div style="width: 400px; height: 400px; position: relative;">
                            <div style="position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 200px; height: 200px; background: linear-gradient(135deg, var(--secondary-color), #008a57); border-radius: 50%;"></div>
                            <div style="position: absolute; bottom: 100px; left: 50%; transform: translateX(-50%); width: 150px; height: 200px; background: white; border-radius: 75px 75px 0 0;"></div>
                            <div style="position: absolute; top: 100px; left: 50%; transform: translateX(-50%); width: 60px; height: 60px; background: var(--primary-color); border-radius: 50%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Key Features -->
        <section class="features animate-on-scroll" data-animation="fadeIn">
            <div class="container">
                <h2 class="section-title">Why Choose LaundryTech</h2>
                <div class="features-grid">
                    <div class="feature-card" data-animation="zoomIn">
                        <div class="feature-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h3>Fast Pickup & Delivery</h3>
                        <p>Schedule a pickup in under 2 minutes. We'll collect, clean, and deliver within 24 hours.</p>
                    </div>
                    
                    <div class="feature-card" data-animation="zoomIn" data-delay="200">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3>Trusted Laundromats</h3>
                        <p>All our partner laundromats are vetted and certified for quality and reliability.</p>
                    </div>
                    
                    <div class="feature-card" data-animation="zoomIn" data-delay="400">
                        <div class="feature-icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h3>Eco-Friendly Detergents</h3>
                        <p>We use biodegradable, hypoallergenic detergents that are gentle on clothes and the planet.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Quick Stats -->
        <section class="stats animate-on-scroll" data-animation="slideInRight">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat">
                        <h3 class="counter" data-target="5000">0</h3>
                        <p>Happy Customers</p>
                    </div>
                    <div class="stat">
                        <h3 class="counter" data-target="98">0</h3>
                        <p>Satisfaction Rate</p>
                    </div>
                    <div class="stat">
                        <h3 class="counter" data-target="24">0</h3>
                        <p>Hour Service</p>
                    </div>
                    <div class="stat">
                        <h3 class="counter" data-target="15">0</h3>
                        <p>Laundromat Partners</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-column">
                    <h3>LaundryTech</h3>
                    <p>Laundry made simple. Professional laundry service with pickup and delivery.</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="regist.php">Register</a></li>
                        <li><a href="how-it-works.php">How It Works</a></li>
                        <li><a href="services.php">Services</a></li>
                        <li><a href="pricing.php">Pricing</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="services.php">Standard Laundry</a></li>
                        <li><a href="services.php">Dry Cleaning</a></li>
                        <li><a href="services.php">Ironing Service</a></li>
                        <li><a href="services.php">Stain Removal</a></li>
                        <li><a href="services.php">Subscription Plans</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Clean Street, Accra</li>
                        <li><i class="fas fa-phone"></i> +233 24 123 4567</li>
                        <li><i class="fas fa-envelope"></i> info@laundrytech.com</li>
                        <li><i class="fab fa-whatsapp"></i> +233 24 123 4567</li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> LaundryTech. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" aria-label="Back to top" style="display: none; position: fixed; bottom: 30px; right: 30px; width: 50px; height: 50px; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; border: none; border-radius: 50%; cursor: pointer; z-index: 1000; box-shadow: var(--shadow); transition: var(--transition);">
        <i class="fas fa-chevron-up"></i>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile Navigation
            const hamburger = document.getElementById('hamburger');
            const navMenu = document.getElementById('navMenu');
            
            if (hamburger) {
                hamburger.addEventListener('click', function() {
                    navMenu.classList.toggle('active');
                    hamburger.innerHTML = navMenu.classList.contains('active') 
                        ? '<i class="fas fa-times"></i>' 
                        : '<i class="fas fa-bars"></i>';
                });
            }
            
            // Close mobile menu when clicking outside
            document.addEventListener('click', function(event) {
                if (navMenu && hamburger && !navMenu.contains(event.target) && !hamburger.contains(event.target)) {
                    navMenu.classList.remove('active');
                    hamburger.innerHTML = '<i class="fas fa-bars"></i>';
                }
            });
            
            // Header scroll effect
            window.addEventListener('scroll', function() {
                const header = document.getElementById('siteHeader');
                const backToTop = document.getElementById('backToTop');
                
                if (header && window.scrollY > 50) {
                    header.classList.add('scrolled');
                } else if (header) {
                    header.classList.remove('scrolled');
                }
                
                if (backToTop) {
                    if (window.scrollY > 500) {
                        backToTop.style.display = 'flex';
                        backToTop.style.alignItems = 'center';
                        backToTop.style.justifyContent = 'center';
                    } else {
                        backToTop.style.display = 'none';
                    }
                }
            });
            
            // Back to top button
            const backToTop = document.getElementById('backToTop');
            if (backToTop) {
                backToTop.addEventListener('click', () => {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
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
                            
                            // If element has counters, animate them
                            if (element.querySelector('.counter')) {
                                animateCounters();
                            }
                        }, delay);
                    }
                });
            }
            
            // Counter animation
            function animateCounters() {
                const counters = document.querySelectorAll('.counter');
                let animated = false;
                
                counters.forEach(counter => {
                    if (!counter.classList.contains('animated')) {
                        animated = true;
                        counter.classList.add('animated');
                        const target = +counter.getAttribute('data-target');
                        const increment = target / 100;
                        let current = 0;
                        
                        const updateCounter = () => {
                            if (current < target) {
                                current += increment;
                                counter.textContent = Math.ceil(current);
                                setTimeout(updateCounter, 30);
                            } else {
                                counter.textContent = target;
                            }
                        };
                        
                        updateCounter();
                    }
                });
                
                return animated;
            }
            
            // Intersection Observer for animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -100px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const element = entry.target;
                        const animation = element.getAttribute('data-animation');
                        const delay = element.getAttribute('data-delay') || 0;
                        
                        setTimeout(() => {
                            element.style.animation = `${animation} 0.8s ease forwards`;
                            element.classList.add('animated');
                            
                            // If element has counters, animate them
                            if (element.querySelector('.counter')) {
                                animateCounters();
                            }
                        }, delay);
                        
                        observer.unobserve(element);
                    }
                });
            }, observerOptions);
            
            // Observe all animate-on-scroll elements
            document.querySelectorAll('.animate-on-scroll').forEach(el => {
                observer.observe(el);
            });
            
            // Button ripple effect
            document.querySelectorAll('.btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    const x = e.clientX - e.target.getBoundingClientRect().left;
                    const y = e.clientY - e.target.getBoundingClientRect().top;
                    
                    const ripple = document.createElement('span');
                    ripple.style.position = 'absolute';
                    ripple.style.background = 'rgba(255, 255, 255, 0.4)';
                    ripple.style.borderRadius = '50%';
                    ripple.style.transform = 'scale(0)';
                    ripple.style.animation = 'ripple 0.6s linear';
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => ripple.remove(), 600);
                });
            });
            
            // Add ripple animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
            
            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    if (href !== '#') {
                        e.preventDefault();
                        const target = document.querySelector(href);
                        if (target) {
                            window.scrollTo({
                                top: target.offsetTop - 80,
                                behavior: 'smooth'
                            });
                        }
                    }
                });
            });
            
            // Initialize with scroll check
            window.dispatchEvent(new Event('scroll'));
            animateOnScroll();
            
            // Add loading state to buttons
            document.querySelectorAll('a.btn[href]').forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!this.href.includes('javascript')) {
                        const originalContent = this.innerHTML;
                        this.innerHTML = '<span class="loading"></span>';
                        this.style.pointerEvents = 'none';
                        
                        // Reset after 2 seconds if still on same page
                        setTimeout(() => {
                            if (this.innerHTML.includes('loading')) {
                                this.innerHTML = originalContent;
                                this.style.pointerEvents = 'auto';
                            }
                        }, 2000);
                    }
                });
            });
        });
    </script>
</body>
</html>