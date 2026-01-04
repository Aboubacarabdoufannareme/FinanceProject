<?php
session_start();
$page_title = "How It Works - LaundryTech";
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
            --radius: 15px;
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
            color: var(--gray-color);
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

        .btn {
            display: inline-block;
            padding: 10px 24px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            border: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), #1a5ca3);
            color: white;
        }

        .btn-secondary {
            background: linear-gradient(135deg, var(--secondary-color), #008a57);
            color: white;
        }

        .hamburger {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--dark-color);
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            padding: 140px 0 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
        }

        .page-header .container {
            position: relative;
            z-index: 2;
        }

        .page-header h1 {
            color: white;
            margin-bottom: 20px;
            animation-delay: 0.2s !important;
        }

        .page-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.3rem;
            max-width: 600px;
            margin: 0 auto;
            animation-delay: 0.4s !important;
        }

        /* ===== STEPS SECTION ===== */
        .steps-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            position: relative;
            overflow: hidden;
        }

        .steps-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary-color), transparent);
        }

        .steps-container {
            max-width: 900px;
            margin: 0 auto 60px;
            position: relative;
        }

        .step-card {
            display: flex;
            align-items: center;
            background: white;
            padding: 40px;
            border-radius: var(--radius);
            margin-bottom: 40px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            z-index: 2;
            border: 1px solid rgba(0, 0, 0, 0.05);
            opacity: 0;
            transform: translateX(-50px);
            animation-fill-mode: forwards;
        }

        .step-card:nth-child(even) {
            margin-left: auto;
            transform: translateX(50px);
        }

        .step-card:hover {
            transform: translateX(0) translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .step-number {
            font-size: 4rem;
            font-weight: 800;
            color: rgba(42, 110, 187, 0.1);
            margin-right: 40px;
            min-width: 80px;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .step-number::before {
            content: '';
            position: absolute;
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: -1;
            opacity: 0.1;
        }

        .step-content {
            flex: 1;
        }

        .step-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 1.8rem;
            color: white;
            box-shadow: 0 4px 15px rgba(42, 110, 187, 0.3);
            transition: var(--transition);
        }

        .step-card:hover .step-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .step-content h3 {
            margin-bottom: 15px;
            color: var(--dark-color);
            font-size: 1.6rem;
        }

        .step-content p {
            font-size: 1.05rem;
            line-height: 1.7;
        }

        /* ===== STEPS TIMELINE ===== */
        .steps-visual {
            margin-top: 80px;
            position: relative;
        }

        .steps-timeline {
            position: relative;
            height: 8px;
            background: rgba(0, 0, 0, 0.05);
            border-radius: 4px;
            max-width: 900px;
            margin: 0 auto;
            overflow: hidden;
        }

        .timeline-line {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 4px;
            transition: width 2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .timeline-points {
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            transform: translateY(-50%);
            display: flex;
            justify-content: space-between;
            z-index: 2;
        }

        .point {
            width: 30px;
            height: 30px;
            background: white;
            border: 4px solid rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .point::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 0;
            height: 0;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            transition: var(--transition);
        }

        .point.active {
            border-color: var(--primary-color);
            transform: scale(1.2);
            box-shadow: 0 0 0 8px rgba(42, 110, 187, 0.2);
        }

        .point.active::before {
            width: 16px;
            height: 16px;
        }

        .point:hover {
            transform: scale(1.3);
            box-shadow: 0 0 0 10px rgba(42, 110, 187, 0.15);
        }

        /* ===== BENEFITS SECTION ===== */
        .benefits-section {
            padding: 100px 0;
            background: white;
            position: relative;
            overflow: hidden;
        }

        .benefits-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--secondary-color), transparent);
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
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
            margin-top: 40px;
        }

        .benefit-card {
            text-align: center;
            padding: 50px 30px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: var(--radius);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
            opacity: 0;
            transform: translateY(30px);
            animation-fill-mode: forwards;
        }

        .benefit-card::before {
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

        .benefit-card:hover {
            transform: translateY(-15px);
            box-shadow: var(--shadow-lg);
            background: white;
        }

        .benefit-card:hover::before {
            transform: scaleX(1);
        }

        .benefit-icon {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2.2rem;
            color: white;
            box-shadow: 0 4px 20px rgba(42, 110, 187, 0.3);
            transition: var(--transition);
            position: relative;
            z-index: 1;
        }

        .benefit-card:hover .benefit-icon {
            transform: rotateY(180deg) scale(1.1);
        }

        .benefit-icon::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: inherit;
            opacity: 0.3;
            transform: scale(1.5);
            z-index: -1;
        }

        .benefit-card h3 {
            margin-bottom: 15px;
            color: var(--dark-color);
            font-size: 1.5rem;
        }

        .benefit-card p {
            font-size: 1.05rem;
            line-height: 1.7;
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

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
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

        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #adb5bd;
            font-size: 0.9rem;
        }

        /* ===== CTA BUTTON ===== */
        .cta-section {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--primary-color), #1a5ca3);
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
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

        .cta-content {
            position: relative;
            z-index: 2;
            max-width: 700px;
            margin: 0 auto;
        }

        .cta-content h2 {
            color: white;
            margin-bottom: 20px;
            font-size: 2.5rem;
        }

        .cta-content p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .cta-btn {
            padding: 16px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            text-decoration: none;
            transition: var(--transition);
            display: inline-block;
        }

        .cta-btn-primary {
            background: white;
            color: var(--primary-color);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .cta-btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
        }

        .cta-btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .cta-btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: white;
            transform: translateY(-3px);
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 992px) {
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
            
            .step-card {
                flex-direction: column;
                text-align: center;
                padding: 30px 20px;
            }
            
            .step-number {
                margin-right: 0;
                margin-bottom: 20px;
                font-size: 3rem;
            }
            
            .step-icon {
                margin: 0 auto 20px;
            }
            
            .benefits-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 30px;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .cta-btn {
                width: 100%;
                max-width: 300px;
                text-align: center;
            }
        }

        @media (max-width: 768px) {
            .page-header {
                padding: 120px 0 60px;
            }
            
            .steps-section, .benefits-section {
                padding: 60px 0;
            }
            
            .benefits-grid {
                grid-template-columns: 1fr;
                max-width: 400px;
                margin: 40px auto 0;
            }
            
            .benefit-card {
                padding: 40px 20px;
            }
            
            .cta-content h2 {
                font-size: 2rem;
            }
            
            .timeline-points {
                padding: 0 15px;
            }
            
            .point {
                width: 25px;
                height: 25px;
            }
        }

        @media (max-width: 576px) {
            .container {
                padding: 0 15px;
            }
            
            .page-header p {
                font-size: 1.1rem;
            }
            
            .step-content h3 {
                font-size: 1.4rem;
            }
            
            .benefit-icon {
                width: 70px;
                height: 70px;
                font-size: 1.8rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .cta-section {
                padding: 60px 0;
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

        /* ===== BACK TO TOP ===== */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            box-shadow: var(--shadow);
            transition: var(--transition);
            opacity: 0;
            transform: translateY(20px);
        }

        .back-to-top.visible {
            opacity: 1;
            transform: translateY(0);
            display: flex;
        }

        .back-to-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(42, 110, 187, 0.4);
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
                    <li><a href="index.php">Home</a></li>
                    <li><a href="how-it-works.php" class="active">How It Works</a></li>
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

    <!-- Page Header -->
    <section class="page-header animate-on-scroll" data-animation="fadeIn">
        <div class="container">
            <h1>How LaundryTech Works</h1>
            <p>Simple steps to get your laundry done professionally</p>
        </div>
    </section>

    <!-- Steps Section -->
    <section class="steps-section animate-on-scroll" data-animation="fadeInUp">
        <div class="container">
            <div class="steps-container">
                <div class="step-card animate-on-scroll" data-animation="slideInLeft" data-delay="200">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <div class="step-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h3>Schedule Pickup</h3>
                        <p>Book a pickup through our website or app. Choose your preferred date and time for collection. We offer flexible scheduling to fit your busy lifestyle.</p>
                    </div>
                </div>
                
                <div class="step-card animate-on-scroll" data-animation="slideInRight" data-delay="400">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <div class="step-icon">
                            <i class="fas fa-motorcycle"></i>
                        </div>
                        <h3>Rider Collection</h3>
                        <p>Our professional rider arrives at your doorstep to collect your laundry. We provide free laundry bags and handle everything with care and professionalism.</p>
                    </div>
                </div>
                
                <div class="step-card animate-on-scroll" data-animation="slideInLeft" data-delay="600">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <div class="step-icon">
                            <i class="fas fa-tshirt"></i>
                        </div>
                        <h3>Professional Cleaning</h3>
                        <p>Your clothes are professionally cleaned, dried, and folded at our trusted partner laundromats. We use eco-friendly detergents and follow strict quality standards.</p>
                    </div>
                </div>
                
                <div class="step-card animate-on-scroll" data-animation="slideInRight" data-delay="800">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <div class="step-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <h3>Delivery Back</h3>
                        <p>Your clean, fresh laundry is delivered back to you at your chosen time, neatly packaged and ready to wear. We ensure everything arrives in perfect condition.</p>
                    </div>
                </div>
            </div>
            
            <div class="steps-visual">
                <div class="steps-timeline">
                    <div class="timeline-line" id="timelineLine"></div>
                    <div class="timeline-points">
                        <div class="point" data-step="1" title="Schedule Pickup"></div>
                        <div class="point" data-step="2" title="Rider Collection"></div>
                        <div class="point" data-step="3" title="Professional Cleaning"></div>
                        <div class="point" data-step="4" title="Delivery Back"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="benefits-section animate-on-scroll" data-animation="fadeIn">
        <div class="container">
            <h2 class="section-title">Benefits of Using LaundryTech</h2>
            
            <div class="benefits-grid">
                <div class="benefit-card" data-animation="zoomIn" data-delay="200">
                    <div class="benefit-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Save Time</h3>
                    <p>No more waiting at the laundromat. We handle everything while you focus on what matters most in your life.</p>
                </div>
                
                <div class="benefit-card" data-animation="zoomIn" data-delay="400">
                    <div class="benefit-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Quality Guaranteed</h3>
                    <p>Professional cleaning with premium detergents and careful handling of your garments. Your clothes deserve the best.</p>
                </div>
                
                <div class="benefit-card" data-animation="zoomIn" data-delay="600">
                    <div class="benefit-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Eco-Friendly</h3>
                    <p>We use biodegradable detergents and energy-efficient machines to reduce environmental impact and protect our planet.</p>
                </div>
                
                <div class="benefit-card" data-animation="zoomIn" data-delay="800">
                    <div class="benefit-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3>Free Pickup & Delivery</h3>
                    <p>We come to you! Free pickup and delivery within our service areas. Convenience delivered to your doorstep.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section animate-on-scroll" data-animation="fadeInUp">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Simplify Your Laundry?</h2>
                <p>Join thousands of satisfied customers who trust LaundryTech with their laundry needs.</p>
                <div class="cta-buttons">
                    <a href="register.php" class="cta-btn cta-btn-primary">
                        <i class="fas fa-rocket"></i> Get Started Now
                    </a>
                    <a href="services.php" class="cta-btn cta-btn-secondary">
                        <i class="fas fa-info-circle"></i> Learn More
                    </a>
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
                        <li><a href="index.php">Home</a></li>
                        <li><a href="how-it-works.php">How It Works</a></li>
                        <li><a href="services.php">Services</a></li>
                        <li><a href="pricing.php">Pricing</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact</a></li>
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
    <button id="backToTop" class="back-to-top" aria-label="Back to top">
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
                    if (window.scrollY > 300) {
                        backToTop.classList.add('visible');
                    } else {
                        backToTop.classList.remove('visible');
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
                        }, delay);
                    }
                });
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
                            
                            // Special handling for timeline
                            if (element.classList.contains('steps-visual')) {
                                animateTimeline();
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
            
            // Timeline animation
            function animateTimeline() {
                const timelineLine = document.getElementById('timelineLine');
                const points = document.querySelectorAll('.point');
                
                if (timelineLine) {
                    timelineLine.style.width = '100%';
                    
                    // Animate points with delay
                    points.forEach((point, index) => {
                        setTimeout(() => {
                            point.classList.add('active');
                            point.style.animation = `bounce 0.5s ease ${index * 0.2}s`;
                        }, index * 400);
                    });
                }
            }
            
            // Point click animation
            const points = document.querySelectorAll('.point');
            points.forEach(point => {
                point.addEventListener('click', function() {
                    const step = this.getAttribute('data-step');
                    const stepCards = document.querySelectorAll('.step-card');
                    const stepCard = stepCards[step - 1];
                    
                    if (stepCard) {
                        // Add pulse animation to step card
                        stepCard.style.animation = 'pulse 0.5s ease';
                        setTimeout(() => {
                            stepCard.style.animation = '';
                        }, 500);
                        
                        // Scroll to step card
                        stepCard.scrollIntoView({ 
                            behavior: 'smooth', 
                            block: 'center' 
                        });
                    }
                });
            });
            
            // Benefit cards hover effect
            const benefitCards = document.querySelectorAll('.benefit-card');
            benefitCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-15px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
            
            // Step cards hover effect
            const stepCards = document.querySelectorAll('.step-card');
            stepCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(0) translateY(-10px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0) translateY(0)';
                });
            });
            
            // CTA button hover effects
            const ctaButtons = document.querySelectorAll('.cta-btn');
            ctaButtons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                });
                
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // Add parallax effect to page header
            window.addEventListener('scroll', function() {
                const pageHeader = document.querySelector('.page-header');
                if (pageHeader) {
                    const scrolled = window.pageYOffset;
                    const rate = scrolled * -0.5;
                    pageHeader.style.backgroundPosition = `center ${rate}px`;
                }
            });
            
            // Initialize with scroll check
            window.dispatchEvent(new Event('scroll'));
            animateOnScroll();
            
            // Add loading animation to buttons when clicked
            document.querySelectorAll('a.cta-btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!this.href.includes('javascript')) {
                        const originalContent = this.innerHTML;
                        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                        this.style.pointerEvents = 'none';
                        
                        // Reset after 2 seconds if still on same page
                        setTimeout(() => {
                            if (this.innerHTML.includes('fa-spinner')) {
                                this.innerHTML = originalContent;
                                this.style.pointerEvents = 'auto';
                            }
                        }, 2000);
                    }
                });
            });
            
            // Add floating animation to step icons
            const stepIcons = document.querySelectorAll('.step-icon');
            stepIcons.forEach((icon, index) => {
                icon.style.animation = `float 3s ease-in-out infinite ${index * 0.5}s`;
            });
            
            // Add benefit icons animation
            const benefitIcons = document.querySelectorAll('.benefit-icon');
            benefitIcons.forEach((icon, index) => {
                icon.style.animationDelay = `${index * 0.3}s`;
            });
        });
    </script>
</body>
</html>