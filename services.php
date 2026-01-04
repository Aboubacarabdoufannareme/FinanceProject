<?php
session_start();
$page_title = "Our Services - LaundryTech";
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

        /* ===== SERVICES SECTION ===== */
        .services-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            position: relative;
            overflow: hidden;
        }

        .services-section::before {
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
            margin-bottom: 20px;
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

        .section-subtitle {
            text-align: center;
            color: var(--gray-color);
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 60px;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 40px;
        }

        .service-card {
            background: white;
            padding: 50px 30px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
            opacity: 0;
            transform: translateY(30px);
            animation-fill-mode: forwards;
        }

        .service-card::before {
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

        .service-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: var(--shadow-lg);
        }

        .service-card:hover::before {
            transform: scaleX(1);
        }

        .service-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            font-size: 2.5rem;
            color: white;
            box-shadow: 0 4px 20px rgba(42, 110, 187, 0.3);
            transition: var(--transition);
            position: relative;
            z-index: 1;
        }

        .service-card:hover .service-icon {
            transform: rotateY(180deg) scale(1.1);
        }

        .service-icon::after {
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

        .service-card h3 {
            margin-bottom: 20px;
            color: var(--dark-color);
            font-size: 1.6rem;
        }

        .service-card p {
            font-size: 1.05rem;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .service-features {
            list-style: none;
            margin-bottom: 30px;
            text-align: left;
        }

        .service-features li {
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
            color: var(--gray-color);
        }

        .service-features i {
            margin-right: 10px;
            color: var(--secondary-color);
            font-size: 1rem;
            width: 24px;
            height: 24px;
            background: rgba(0, 168, 107, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .service-card .btn {
            padding: 12px 30px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 50px;
            text-decoration: none;
            transition: var(--transition);
            display: inline-block;
        }

        /* ===== SUBSCRIPTION SECTION ===== */
        .subscription-section {
            padding: 100px 0;
            background: white;
            position: relative;
            overflow: hidden;
        }

        .subscription-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--secondary-color), transparent);
        }

        .subscription-plans {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
            margin-top: 60px;
            max-width: 1000px;
            margin-left: auto;
            margin-right: auto;
        }

        .plan-card {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 0;
            overflow: hidden;
            transition: var(--transition);
            position: relative;
            border: 2px solid rgba(0, 0, 0, 0.05);
            opacity: 0;
            transform: translateY(30px);
            animation-fill-mode: forwards;
        }

        .plan-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .plan-card.featured {
            border-color: var(--secondary-color);
            transform: scale(1.05);
        }

        .plan-card.featured:hover {
            transform: scale(1.05) translateY(-10px);
        }

        .plan-badge {
            position: absolute;
            top: 20px;
            right: -30px;
            background: var(--secondary-color);
            color: white;
            padding: 8px 40px;
            font-size: 0.9rem;
            font-weight: 600;
            transform: rotate(45deg);
            box-shadow: 0 2px 10px rgba(0, 168, 107, 0.3);
        }

        .plan-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 40px 30px;
            text-align: center;
        }

        .plan-header h3 {
            color: white;
            margin-bottom: 10px;
            font-size: 1.8rem;
        }

        .plan-price {
            display: flex;
            align-items: baseline;
            justify-content: center;
            gap: 5px;
        }

        .plan-price .amount {
            font-size: 3rem;
            font-weight: 700;
            line-height: 1;
        }

        .plan-price .period {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .plan-features {
            list-style: none;
            padding: 40px 30px;
        }

        .plan-features li {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            font-size: 1.05rem;
            color: var(--dark-color);
        }

        .plan-features i {
            margin-right: 15px;
            color: var(--secondary-color);
            font-size: 1.2rem;
            width: 28px;
            height: 28px;
            background: rgba(0, 168, 107, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .plan-card .btn {
            display: block;
            margin: 0 30px 40px;
            padding: 16px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            text-align: center;
            text-decoration: none;
            transition: var(--transition);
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

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(5deg); }
        }

        @keyframes glow {
            0%, 100% { box-shadow: 0 0 10px rgba(0, 168, 107, 0.3); }
            50% { box-shadow: 0 0 20px rgba(0, 168, 107, 0.6); }
        }

        /* ===== SERVICE TABS ===== */
        .service-tabs {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 50px;
            flex-wrap: wrap;
        }

        .service-tab {
            padding: 12px 30px;
            background: white;
            border: 2px solid rgba(0, 0, 0, 0.1);
            border-radius: 50px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .service-tab:hover {
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }

        .service-tab.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-color: transparent;
            box-shadow: 0 4px 15px rgba(42, 110, 187, 0.3);
        }

        .service-tab i {
            font-size: 1.2rem;
        }

        /* ===== SERVICE DETAIL MODAL ===== */
        .service-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .service-modal.active {
            display: flex;
            opacity: 1;
        }

        .modal-content {
            background: white;
            border-radius: var(--radius);
            padding: 40px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            position: relative;
            transform: translateY(50px);
            transition: transform 0.3s ease;
        }

        .service-modal.active .modal-content {
            transform: translateY(0);
        }

        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--gray-color);
            cursor: pointer;
            transition: var(--transition);
        }

        .modal-close:hover {
            color: var(--primary-color);
        }

        .modal-icon {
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
            
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 30px;
            }
            
            .subscription-plans {
                grid-template-columns: 1fr;
                max-width: 500px;
            }
            
            .plan-card.featured {
                transform: scale(1);
            }
            
            .plan-card.featured:hover {
                transform: translateY(-10px);
            }
        }

        @media (max-width: 768px) {
            .page-header {
                padding: 120px 0 60px;
            }
            
            .services-section, .subscription-section {
                padding: 60px 0;
            }
            
            .services-grid {
                grid-template-columns: 1fr;
                max-width: 400px;
                margin: 40px auto 0;
            }
            
            .service-card {
                padding: 40px 20px;
            }
            
            .service-icon {
                width: 80px;
                height: 80px;
                font-size: 2rem;
            }
            
            .service-tabs {
                flex-direction: column;
                align-items: center;
            }
            
            .service-tab {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
            
            .section-title {
                font-size: 2rem;
            }
        }

        @media (max-width: 576px) {
            .container {
                padding: 0 15px;
            }
            
            .page-header p {
                font-size: 1.1rem;
            }
            
            .service-card h3 {
                font-size: 1.4rem;
            }
            
            .plan-header {
                padding: 30px 20px;
            }
            
            .plan-price .amount {
                font-size: 2.5rem;
            }
            
            .plan-features {
                padding: 30px 20px;
            }
            
            .plan-card .btn {
                margin: 0 20px 30px;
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

        /* ===== COMPARISON TABLE ===== */
        .comparison-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .comparison-table {
            background: white;
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            margin-top: 40px;
        }

        .table-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 30px;
            text-align: center;
        }

        .table-body {
            padding: 30px;
        }

        .table-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            padding: 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            align-items: center;
        }

        .table-row:last-child {
            border-bottom: none;
        }

        .table-row.header {
            font-weight: 600;
            background: rgba(0, 0, 0, 0.02);
        }

        .table-cell {
            padding: 10px;
        }

        .yes {
            color: var(--secondary-color);
            font-weight: 600;
        }

        .no {
            color: var(--gray-color);
            opacity: 0.7;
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
                    <li><a href="how-it-works.php">How It Works</a></li>
                    <li><a href="services.php" class="active">Services</a></li>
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
            <h1>Our Services</h1>
            <p>Professional laundry solutions tailored to your needs</p>
        </div>
    </section>

    <!-- Service Tabs (Optional - for filtering) -->
    <section class="services-section">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <p class="section-subtitle">Choose from our range of professional laundry services</p>
            
            <div class="service-tabs" id="serviceTabs">
                <div class="service-tab active" data-service="all">
                    <i class="fas fa-th"></i> All Services
                </div>
                <div class="service-tab" data-service="laundry">
                    <i class="fas fa-tshirt"></i> Laundry
                </div>
                <div class="service-tab" data-service="cleaning">
                    <i class="fas fa-dryer"></i> Dry Cleaning
                </div>
                <div class="service-tab" data-service="ironing">
                    <i class="fas fa-iron"></i> Ironing
                </div>
                <div class="service-tab" data-service="stain">
                    <i class="fas fa-spray-can"></i> Stain Removal
                </div>
            </div>

            <!-- Services Grid -->
            <div class="services-grid" id="servicesGrid">
                <div class="service-card animate-on-scroll" data-animation="zoomIn" data-service="laundry">
                    <div class="service-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <h3>Standard Laundry</h3>
                    <p>Wash, dry, and fold service for your everyday laundry needs. We use eco-friendly detergents that are gentle on clothes and the environment.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> 24-hour turnaround time</li>
                        <li><i class="fas fa-check"></i> Eco-friendly biodegradable detergents</li>
                        <li><i class="fas fa-check"></i> Professional folding and packaging</li>
                        <li><i class="fas fa-check"></i> Sorted by fabric type and color</li>
                        <li><i class="fas fa-check"></i> Gentle cold water wash option</li>
                    </ul>
                    <a href="pricing.php" class="btn btn-primary">View Pricing & Book</a>
                </div>

                <div class="service-card animate-on-scroll" data-animation="zoomIn" data-delay="200" data-service="cleaning">
                    <div class="service-icon">
                        <i class="fas fa-dryer"></i>
                    </div>
                    <h3>Dry Cleaning</h3>
                    <p>Professional dry cleaning for delicate fabrics and special garments that require extra care and attention.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Delicate fabric care and handling</li>
                        <li><i class="fas fa-check"></i> Specialized stain treatment</li>
                        <li><i class="fas fa-check"></i> Professional pressing and finishing</li>
                        <li><i class="fas fa-check"></i> Wedding and formal wear expertise</li>
                        <li><i class="fas fa-check"></i> Leather and suede cleaning available</li>
                    </ul>
                    <a href="pricing.php" class="btn btn-primary">View Pricing & Book</a>
                </div>

                <div class="service-card animate-on-scroll" data-animation="zoomIn" data-delay="400" data-service="ironing">
                    <div class="service-icon">
                        <i class="fas fa-iron"></i>
                    </div>
                    <h3>Ironing Service</h3>
                    <p>Professional ironing and pressing service to keep your clothes looking crisp, fresh, and perfectly presented.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Professional steam ironing</li>
                        <li><i class="fas fa-check"></i> Garment-specific pressing techniques</li>
                        <li><i class="fas fa-check"></i> Deep wrinkle removal</li>
                        <li><i class="fas fa-check"></i> Shirt folding and hanging options</li>
                        <li><i class="fas fa-check"></i> Same-day service available</li>
                    </ul>
                    <a href="pricing.php" class="btn btn-primary">View Pricing & Book</a>
                </div>

                <div class="service-card animate-on-scroll" data-animation="zoomIn" data-delay="600" data-service="stain">
                    <div class="service-icon">
                        <i class="fas fa-spray-can"></i>
                    </div>
                    <h3>Stain Removal</h3>
                    <p>Specialized stain removal treatment for tough stains like wine, grease, ink, blood, and other stubborn marks.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Specialized stain treatment</li>
                        <li><i class="fas fa-check"></i> Multiple stain type expertise</li>
                        <li><i class="fas fa-check"></i> Fabric-safe solutions and techniques</li>
                        <li><i class="fas fa-check"></i> Old stain removal capability</li>
                        <li><i class="fas fa-check"></i> Color-safe processing</li>
                    </ul>
                    <a href="pricing.php" class="btn btn-primary">View Pricing & Book</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Comparison Table -->
    <section class="comparison-section animate-on-scroll" data-animation="fadeIn">
        <div class="container">
            <h2 class="section-title">Service Comparison</h2>
            <p class="section-subtitle">Compare our services to choose what's best for you</p>
            
            <div class="comparison-table">
                <div class="table-header">
                    <h3>What's Included in Each Service</h3>
                </div>
                <div class="table-body">
                    <div class="table-row header">
                        <div class="table-cell">Feature</div>
                        <div class="table-cell">Standard Laundry</div>
                        <div class="table-cell">Dry Cleaning</div>
                    </div>
                    <div class="table-row">
                        <div class="table-cell">Eco-friendly Detergents</div>
                        <div class="table-cell yes">✓ Included</div>
                        <div class="table-cell yes">✓ Included</div>
                    </div>
                    <div class="table-row">
                        <div class="table-cell">24-hour Service</div>
                        <div class="table-cell yes">✓ Included</div>
                        <div class="table-cell">48-hour</div>
                    </div>
                    <div class="table-row">
                        <div class="table-cell">Professional Folding</div>
                        <div class="table-cell yes">✓ Included</div>
                        <div class="table-cell">Hanging</div>
                    </div>
                    <div class="table-row">
                        <div class="table-cell">Stain Treatment</div>
                        <div class="table-cell">Basic</div>
                        <div class="table-cell yes">✓ Professional</div>
                    </div>
                    <div class="table-row">
                        <div class="table-cell">Delicate Fabric Care</div>
                        <div class="table-cell">Limited</div>
                        <div class="table-cell yes">✓ Specialized</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Subscription Plans -->
    <section class="subscription-section animate-on-scroll" data-animation="slideInLeft">
        <div class="container">
            <h2 class="section-title">Subscription Plans</h2>
            <p class="section-subtitle">Save more with our weekly or monthly subscription plans</p>
            
            <div class="subscription-plans">
                <div class="plan-card" data-animation="fadeInUp" data-delay="200">
                    <div class="plan-header">
                        <h3>Weekly Plan</h3>
                        <div class="plan-price">
                            <span class="amount">GHS 120</span>
                            <span class="period">/week</span>
                        </div>
                    </div>
                    <ul class="plan-features">
                        <li><i class="fas fa-check"></i> 3 pickups per week</li>
                        <li><i class="fas fa-check"></i> Up to 10kg per pickup</li>
                        <li><i class="fas fa-check"></i> Free pickup & delivery</li>
                        <li><i class="fas fa-check"></i> Priority service handling</li>
                        <li><i class="fas fa-check"></i> 20% discount on dry cleaning</li>
                        <li><i class="fas fa-check"></i> Dedicated customer support</li>
                    </ul>
                    <a href="register.php" class="btn btn-primary">Subscribe Now</a>
                </div>

                <div class="plan-card featured" data-animation="fadeInUp" data-delay="400">
                    <div class="plan-badge">Most Popular</div>
                    <div class="plan-header">
                        <h3>Monthly Plan</h3>
                        <div class="plan-price">
                            <span class="amount">GHS 400</span>
                            <span class="period">/month</span>
                        </div>
                    </div>
                    <ul class="plan-features">
                        <li><i class="fas fa-check"></i> 12 pickups per month</li>
                        <li><i class="fas fa-check"></i> Up to 15kg per pickup</li>
                        <li><i class="fas fa-check"></i> Free pickup & delivery</li>
                        <li><i class="fas fa-check"></i> Priority service handling</li>
                        <li><i class="fas fa-check"></i> 30% discount on dry cleaning</li>
                        <li><i class="fas fa-check"></i> Free stain removal service</li>
                        <li><i class="fas fa-check"></i> Monthly deep cleaning bonus</li>
                        <li><i class="fas fa-check"></i> Premium customer support</li>
                    </ul>
                    <a href="register.php" class="btn btn-secondary">Get Premium Plan</a>
                </div>
            </div>
            
            <p style="text-align: center; margin-top: 40px; color: var(--gray-color); font-size: 0.95rem;">
                <i class="fas fa-info-circle"></i> All subscription plans include our standard laundry service. Dry cleaning and other services available at discounted rates.
            </p>
        </div>
    </section>

    <!-- Service Modal (Hidden by default) -->
    <div class="service-modal" id="serviceModal">
        <div class="modal-content">
            <button class="modal-close" id="modalClose">&times;</button>
            <div class="modal-icon" id="modalIcon"></div>
            <h3 id="modalTitle"></h3>
            <div id="modalContent"></div>
        </div>
    </div>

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
                    <h3>Our Services</h3>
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
            
            // Service Tabs Filtering
            const serviceTabs = document.querySelectorAll('.service-tab');
            const serviceCards = document.querySelectorAll('.service-card');
            
            serviceTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Update active tab
                    serviceTabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    
                    const serviceType = this.getAttribute('data-service');
                    
                    // Filter service cards
                    serviceCards.forEach(card => {
                        if (serviceType === 'all' || card.getAttribute('data-service') === serviceType) {
                            card.style.display = 'block';
                            // Add animation
                            card.style.animation = 'zoomIn 0.5s ease forwards';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
            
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
                        }, delay);
                        
                        observer.unobserve(element);
                    }
                });
            }, observerOptions);
            
            // Observe all animate-on-scroll elements
            document.querySelectorAll('.animate-on-scroll').forEach(el => {
                observer.observe(el);
            });
            
            // Service card hover effects
            serviceCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-15px) scale(1.02)';
                    const icon = this.querySelector('.service-icon');
                    if (icon) {
                        icon.style.animation = 'float 2s ease-in-out infinite';
                    }
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                    const icon = this.querySelector('.service-icon');
                    if (icon) {
                        icon.style.animation = '';
                    }
                });
            });
            
            // Plan card hover effects
            const planCards = document.querySelectorAll('.plan-card');
            planCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    if (this.classList.contains('featured')) {
                        this.style.transform = 'scale(1.05) translateY(-10px)';
                    } else {
                        this.style.transform = 'translateY(-10px)';
                    }
                });
                
                card.addEventListener('mouseleave', function() {
                    if (this.classList.contains('featured')) {
                        this.style.transform = 'scale(1.05)';
                    } else {
                        this.style.transform = 'translateY(0)';
                    }
                });
            });
            
            // Featured plan glow effect
            const featuredPlan = document.querySelector('.plan-card.featured');
            if (featuredPlan) {
                setInterval(() => {
                    featuredPlan.style.animation = 'glow 2s ease-in-out';
                    setTimeout(() => {
                        featuredPlan.style.animation = '';
                    }, 2000);
                }, 5000);
            }
            
            // Service modal functionality
            const serviceModal = document.getElementById('serviceModal');
            const modalClose = document.getElementById('modalClose');
            const modalIcon = document.getElementById('modalIcon');
            const modalTitle = document.getElementById('modalTitle');
            const modalContent = document.getElementById('modalContent');
            
            // Close modal when clicking X
            if (modalClose) {
                modalClose.addEventListener('click', () => {
                    serviceModal.classList.remove('active');
                });
            }
            
            // Close modal when clicking outside
            serviceModal.addEventListener('click', (e) => {
                if (e.target === serviceModal) {
                    serviceModal.classList.remove('active');
                }
            });
            
            // Add click handlers to service cards for modal
            serviceCards.forEach(card => {
                const learnMoreBtn = document.createElement('button');
                learnMoreBtn.className = 'btn btn-secondary';
                learnMoreBtn.style.marginTop = '15px';
                learnMoreBtn.style.marginLeft = '10px';
                learnMoreBtn.innerHTML = '<i class="fas fa-info-circle"></i> Learn More';
                
                learnMoreBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const title = card.querySelector('h3').textContent;
                    const description = card.querySelector('p').textContent;
                    const iconClass = card.querySelector('.service-icon i').className;
                    const features = Array.from(card.querySelectorAll('.service-features li')).map(li => li.textContent.trim());
                    
                    // Update modal content
                    modalIcon.innerHTML = `<i class="${iconClass}"></i>`;
                    modalTitle.textContent = title;
                    
                    let contentHTML = `
                        <p style="margin-bottom: 20px; font-size: 1.1rem;">${description}</p>
                        <h4 style="margin-bottom: 15px;">Features:</h4>
                        <ul style="list-style: none; margin-bottom: 30px;">
                    `;
                    
                    features.forEach(feature => {
                        contentHTML += `<li style="margin-bottom: 10px; display: flex; align-items: center;">
                            <i class="fas fa-check" style="color: var(--secondary-color); margin-right: 10px;"></i>
                            ${feature}
                        </li>`;
                    });
                    
                    contentHTML += `</ul>
                        <div style="display: flex; gap: 15px;">
                            <a href="pricing.php" class="btn btn-primary">View Pricing</a>
                            <a href="register.php" class="btn btn-secondary">Book Now</a>
                        </div>`;
                    
                    modalContent.innerHTML = contentHTML;
                    serviceModal.classList.add('active');
                });
                
                // Add button after the existing button
                const existingBtn = card.querySelector('.btn');
                if (existingBtn) {
                    existingBtn.parentNode.insertBefore(learnMoreBtn, existingBtn.nextSibling);
                }
            });
            
            // Add floating animation to service icons
            const serviceIcons = document.querySelectorAll('.service-icon');
            serviceIcons.forEach((icon, index) => {
                icon.style.animationDelay = `${index * 0.3}s`;
            });
            
            // Initialize with scroll check
            window.dispatchEvent(new Event('scroll'));
            animateOnScroll();
            
            // Add loading animation to buttons when clicked
            document.querySelectorAll('a.btn').forEach(button => {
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
            
            // Keyboard navigation for service tabs
            document.addEventListener('keydown', (e) => {
                const activeTab = document.querySelector('.service-tab.active');
                if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
                    e.preventDefault();
                    const tabs = Array.from(serviceTabs);
                    const currentIndex = tabs.indexOf(activeTab);
                    let nextIndex;
                    
                    if (e.key === 'ArrowRight') {
                        nextIndex = (currentIndex + 1) % tabs.length;
                    } else {
                        nextIndex = (currentIndex - 1 + tabs.length) % tabs.length;
                    }
                    
                    tabs[nextIndex].click();
                    tabs[nextIndex].focus();
                }
            });
        });
    </script>
</body>
</html>