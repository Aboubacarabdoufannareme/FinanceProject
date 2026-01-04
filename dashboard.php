<?php
session_start();
require_once 'db.php';
require_once 'auth.php';

$page_title = "Dashboard - LaundryTech";

// Redirect to login if not logged in
if (!$auth->isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Get user information
$user = $auth->getUserInfo();
$user_type = $user['user_type'];

// Database connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Get user-specific data based on user type
if ($user_type === 'customer') {
    // Customer data
    $orders_query = "SELECT * FROM orders WHERE user_id = {$_SESSION['user_id']} ORDER BY created_at DESC LIMIT 5";
    $orders_result = mysqli_query($conn, $orders_query);
    $orders = mysqli_fetch_all($orders_result, MYSQLI_ASSOC);
    
    // Get order count and total spent
    $stats_query = "SELECT 
        COUNT(*) as total_orders,
        SUM(total_price) as total_spent,
        AVG(total_price) as avg_order_value
        FROM orders 
        WHERE user_id = {$_SESSION['user_id']}";
    $stats_result = mysqli_query($conn, $stats_query);
    $stats = mysqli_fetch_assoc($stats_result);
    
} elseif ($user_type === 'laundromat') {
    // Laundromat data
    $orders_query = "SELECT o.*, u.name as customer_name 
                     FROM orders o 
                     JOIN users u ON o.user_id = u.id 
                     WHERE o.status IN ('pending', 'accepted', 'in_progress') 
                     ORDER BY o.created_at DESC LIMIT 10";
    $orders_result = mysqli_query($conn, $orders_query);
    $orders = mysqli_fetch_all($orders_result, MYSQLI_ASSOC);
    
    // Get laundromat stats
    $stats_query = "SELECT 
        COUNT(*) as pending_orders,
        SUM(total_price) as today_earnings,
        AVG(total_price) as avg_order_value
        FROM orders 
        WHERE DATE(created_at) = CURDATE() 
        AND status IN ('pending', 'accepted', 'in_progress')";
    $stats_result = mysqli_query($conn, $stats_query);
    $stats = mysqli_fetch_assoc($stats_result);
    
} elseif ($user_type === 'admin') {
    // Admin data
    $users_query = "SELECT COUNT(*) as total_users FROM users";
    $orders_query = "SELECT COUNT(*) as total_orders FROM orders WHERE DATE(created_at) = CURDATE()";
    $revenue_query = "SELECT SUM(total_price) as daily_revenue FROM orders WHERE DATE(created_at) = CURDATE()";
    
    $users_result = mysqli_query($conn, $users_query);
    $orders_result = mysqli_query($conn, $orders_query);
    $revenue_result = mysqli_query($conn, $revenue_query);
    
    $stats = [
        'total_users' => mysqli_fetch_assoc($users_result)['total_users'],
        'total_orders' => mysqli_fetch_assoc($orders_result)['total_orders'],
        'daily_revenue' => mysqli_fetch_assoc($revenue_result)['daily_revenue'] ?? 0
    ];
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
            --warning-color: #FF9800;
            --danger-color: #F44336;
            --success-color: #4CAF50;
            --info-color: #2196F3;
            --light-color: #F8F9FA;
            --dark-color: #212529;
            --gray-color: #6C757D;
            --sidebar-width: 250px;
            --header-height: 70px;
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
            background-color: #f5f7fa;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* ===== DASHBOARD LAYOUT ===== */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .dashboard-sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary-color), #1a5ca3);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: var(--transition);
            z-index: 1000;
            box-shadow: var(--shadow);
        }

        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .sidebar-header h2 {
            font-size: 1.3rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .sidebar-header h2 i {
            font-size: 1.5rem;
        }

        .user-profile {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2rem;
            border: 3px solid rgba(255, 255, 255, 0.3);
        }

        .user-name {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .user-role {
            font-size: 0.85rem;
            opacity: 0.9;
            background: rgba(255, 255, 255, 0.1);
            padding: 4px 12px;
            border-radius: 20px;
            display: inline-block;
        }

        /* ===== SIDEBAR MENU ===== */
        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 25px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: var(--transition);
            border-left: 3px solid transparent;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            padding-left: 30px;
        }

        .menu-item.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border-left-color: var(--secondary-color);
        }

        .menu-item i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        .menu-text {
            font-weight: 500;
        }

        .menu-badge {
            margin-left: auto;
            background: var(--secondary-color);
            color: white;
            font-size: 0.75rem;
            padding: 3px 8px;
            border-radius: 10px;
            font-weight: 600;
        }

        /* ===== MAIN CONTENT ===== */
        .dashboard-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: var(--transition);
        }

        /* ===== HEADER ===== */
        .dashboard-header {
            background: white;
            border-radius: var(--radius);
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-title h1 {
            font-size: 1.8rem;
            color: var(--dark-color);
            margin-bottom: 5px;
        }

        .header-title p {
            color: var(--gray-color);
            font-size: 0.95rem;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification-btn {
            position: relative;
            background: none;
            border: none;
            font-size: 1.3rem;
            color: var(--gray-color);
            cursor: pointer;
            transition: var(--transition);
        }

        .notification-btn:hover {
            color: var(--primary-color);
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger-color);
            color: white;
            font-size: 0.7rem;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logout-btn {
            background: linear-gradient(135deg, var(--danger-color), #d32f2f);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(244, 67, 54, 0.3);
        }

        /* ===== STATS CARDS ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: var(--radius);
            padding: 30px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
        }

        .stat-card.primary::before { background: var(--primary-color); }
        .stat-card.success::before { background: var(--secondary-color); }
        .stat-card.warning::before { background: var(--warning-color); }
        .stat-card.info::before { background: var(--info-color); }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
            opacity: 0.9;
        }

        .stat-card.primary .stat-icon { background: rgba(42, 110, 187, 0.1); color: var(--primary-color); }
        .stat-card.success .stat-icon { background: rgba(0, 168, 107, 0.1); color: var(--secondary-color); }
        .stat-card.warning .stat-icon { background: rgba(255, 152, 0, 0.1); color: var(--warning-color); }
        .stat-card.info .stat-icon { background: rgba(33, 150, 243, 0.1); color: var(--info-color); }

        .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--dark-color);
        }

        .stat-label {
            color: var(--gray-color);
            font-size: 0.95rem;
            margin-bottom: 15px;
        }

        .stat-change {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .stat-change.positive { color: var(--secondary-color); }
        .stat-change.negative { color: var(--danger-color); }

        /* ===== DASHBOARD SECTIONS ===== */
        .dashboard-section {
            background: white;
            border-radius: var(--radius);
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: var(--shadow);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .section-header h2 {
            font-size: 1.4rem;
            color: var(--dark-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-header h2 i {
            color: var(--primary-color);
        }

        .section-actions {
            display: flex;
            gap: 10px;
        }

        /* ===== TABLES ===== */
        .table-responsive {
            overflow-x: auto;
        }

        .dashboard-table {
            width: 100%;
            border-collapse: collapse;
        }

        .dashboard-table th {
            background: var(--light-color);
            color: var(--dark-color);
            font-weight: 600;
            text-align: left;
            padding: 15px;
            border-bottom: 2px solid rgba(0, 0, 0, 0.1);
        }

        .dashboard-table td {
            padding: 15px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .dashboard-table tr:hover {
            background: rgba(42, 110, 187, 0.02);
        }

        /* ===== STATUS BADGES ===== */
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .status-pending { background: rgba(255, 152, 0, 0.1); color: var(--warning-color); }
        .status-accepted { background: rgba(33, 150, 243, 0.1); color: var(--info-color); }
        .status-in-progress { background: rgba(42, 110, 187, 0.1); color: var(--primary-color); }
        .status-ready { background: rgba(0, 168, 107, 0.1); color: var(--secondary-color); }
        .status-delivered { background: rgba(76, 175, 80, 0.1); color: var(--success-color); }
        .status-cancelled { background: rgba(244, 67, 54, 0.1); color: var(--danger-color); }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 500;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.95rem;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), #1a5ca3);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(42, 110, 187, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--secondary-color), #008a57);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 168, 107, 0.3);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid rgba(0, 0, 0, 0.1);
            color: var(--dark-color);
        }

        .btn-outline:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        /* ===== ORDER ACTION BUTTONS ===== */
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* ===== QUICK ACTIONS ===== */
        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .action-card {
            background: white;
            border: 2px dashed rgba(0, 0, 0, 0.1);
            border-radius: var(--radius);
            padding: 30px 20px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .action-card:hover {
            border-color: var(--primary-color);
            transform: translateY(-5px);
            background: rgba(42, 110, 187, 0.02);
        }

        .action-icon {
            width: 60px;
            height: 60px;
            background: rgba(42, 110, 187, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 1.5rem;
            color: var(--primary-color);
        }

        .action-card h3 {
            font-size: 1.1rem;
            margin-bottom: 10px;
            color: var(--dark-color);
        }

        .action-card p {
            color: var(--gray-color);
            font-size: 0.9rem;
        }

        /* ===== CHARTS CONTAINER ===== */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .chart-container {
            background: white;
            border-radius: var(--radius);
            padding: 25px;
            box-shadow: var(--shadow);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .chart-header h3 {
            font-size: 1.2rem;
            color: var(--dark-color);
        }

        /* ===== PROGRESS BARS ===== */
        .progress-container {
            margin: 20px 0;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .progress-bar {
            height: 10px;
            background: rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 5px;
            transition: width 1s ease;
        }

        .primary-fill { background: var(--primary-color); }
        .success-fill { background: var(--secondary-color); }
        .warning-fill { background: var(--warning-color); }
        .danger-fill { background: var(--danger-color); }

        /* ===== NOTIFICATIONS ===== */
        .notifications-dropdown {
            position: absolute;
            top: 50px;
            right: 0;
            width: 350px;
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            display: none;
            z-index: 1000;
        }

        .notifications-dropdown.show {
            display: block;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .notifications-header {
            padding: 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notifications-header h3 {
            font-size: 1.1rem;
            color: var(--dark-color);
        }

        .notifications-list {
            max-height: 400px;
            overflow-y: auto;
        }

        .notification-item {
            padding: 15px 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            transition: var(--transition);
        }

        .notification-item:hover {
            background: rgba(42, 110, 187, 0.02);
        }

        .notification-item.unread {
            background: rgba(42, 110, 187, 0.05);
        }

        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }

        .notification-success .notification-icon { background: rgba(0, 168, 107, 0.1); color: var(--secondary-color); }
        .notification-warning .notification-icon { background: rgba(255, 152, 0, 0.1); color: var(--warning-color); }
        .notification-info .notification-icon { background: rgba(33, 150, 243, 0.1); color: var(--info-color); }

        .notification-content h4 {
            font-size: 0.95rem;
            margin-bottom: 5px;
            color: var(--dark-color);
        }

        .notification-content p {
            font-size: 0.85rem;
            color: var(--gray-color);
            margin-bottom: 5px;
        }

        .notification-time {
            font-size: 0.75rem;
            color: var(--gray-color);
        }

        /* ===== EMPTY STATES ===== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--gray-color);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .empty-state h3 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: var(--dark-color);
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 992px) {
            .dashboard-sidebar {
                width: 70px;
                overflow: hidden;
            }

            .dashboard-sidebar.expanded {
                width: var(--sidebar-width);
            }

            .dashboard-main {
                margin-left: 70px;
            }

            .dashboard-sidebar.expanded + .dashboard-main {
                margin-left: var(--sidebar-width);
            }

            .menu-text, .user-name, .user-role, .sidebar-header h2 span {
                display: none;
            }

            .dashboard-sidebar.expanded .menu-text,
            .dashboard-sidebar.expanded .user-name,
            .dashboard-sidebar.expanded .user-role,
            .dashboard-sidebar.expanded .sidebar-header h2 span {
                display: block;
            }

            .user-profile {
                padding: 20px 10px;
            }

            .user-avatar {
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
            }

            .sidebar-toggle {
                position: fixed;
                bottom: 20px;
                left: 20px;
                z-index: 1001;
                background: var(--primary-color);
                color: white;
                width: 50px;
                height: 50px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: var(--shadow);
                border: none;
                cursor: pointer;
            }
        }

        @media (max-width: 768px) {
            .dashboard-main {
                padding: 15px;
            }

            .dashboard-header {
                flex-direction: column;
                gap: 20px;
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .charts-grid {
                grid-template-columns: 1fr;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .notifications-dropdown {
                width: 300px;
                right: -50px;
            }
        }

        @media (max-width: 576px) {
            .table-responsive {
                font-size: 0.85rem;
            }

            .dashboard-table th,
            .dashboard-table td {
                padding: 10px 5px;
            }

            .action-buttons {
                flex-direction: column;
                gap: 5px;
            }

            .btn {
                padding: 8px 15px;
                font-size: 0.85rem;
            }

            .notifications-dropdown {
                width: 280px;
                right: -80px;
            }
        }

        /* ===== LOADING ANIMATION ===== */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            border-top-color: var(--primary-color);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #1a5ca3;
        }

        /* ===== ANIMATIONS ===== */
        .fade-in {
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ===== PRINT STYLES ===== */
        @media print {
            .dashboard-sidebar,
            .header-actions,
            .section-actions,
            .action-buttons {
                display: none !important;
            }

            .dashboard-main {
                margin-left: 0;
                padding: 0;
            }

            .dashboard-header,
            .dashboard-section {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }

        /* ===== DARK MODE SUPPORT ===== */
        @media (prefers-color-scheme: dark) {
            :root {
                --light-color: #1a1d23;
                --dark-color: #f8f9fa;
                --gray-color: #adb5bd;
            }

            body {
                background: #121212;
            }

            .dashboard-section,
            .dashboard-header,
            .stat-card,
            .chart-container {
                background: #1e1e1e;
                border-color: #333;
            }

            .dashboard-table th {
                background: #252525;
            }

            .dashboard-table tr:hover {
                background: rgba(255, 255, 255, 0.05);
            }
        }
    </style>
</head>
<body>
    <!-- Dashboard Container -->
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="dashboard-sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-tshirt"></i> <span>LaundryTech</span></h2>
            </div>

            <div class="user-profile">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="user-name"><?php echo htmlspecialchars($user['name']); ?></div>
                <div class="user-role"><?php echo ucfirst($user_type); ?></div>
            </div>

            <nav class="sidebar-menu">
                <a href="#dashboard" class="menu-item active">
                    <i class="fas fa-home"></i>
                    <span class="menu-text">Dashboard</span>
                </a>
                
                <?php if($user_type === 'customer'): ?>
                    <a href="#orders" class="menu-item">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="menu-text">My Orders</span>
                        <span class="menu-badge"><?php echo $stats['total_orders'] ?? 0; ?></span>
                    </a>
                    <a href="#book" class="menu-item">
                        <i class="fas fa-calendar-plus"></i>
                        <span class="menu-text">Book Service</span>
                    </a>
                    <a href="#subscription" class="menu-item">
                        <i class="fas fa-crown"></i>
                        <span class="menu-text">Subscription</span>
                    </a>
                <?php elseif($user_type === 'laundromat'): ?>
                    <a href="#orders" class="menu-item">
                        <i class="fas fa-tasks"></i>
                        <span class="menu-text">Manage Orders</span>
                        <span class="menu-badge"><?php echo $stats['pending_orders'] ?? 0; ?></span>
                    </a>
                    <a href="#earnings" class="menu-item">
                        <i class="fas fa-chart-line"></i>
                        <span class="menu-text">Earnings</span>
                    </a>
                    <a href="#inventory" class="menu-item">
                        <i class="fas fa-boxes"></i>
                        <span class="menu-text">Inventory</span>
                    </a>
                <?php elseif($user_type === 'admin'): ?>
                    <a href="#users" class="menu-item">
                        <i class="fas fa-users"></i>
                        <span class="menu-text">Users</span>
                        <span class="menu-badge"><?php echo $stats['total_users'] ?? 0; ?></span>
                    </a>
                    <a href="#orders" class="menu-item">
                        <i class="fas fa-clipboard-list"></i>
                        <span class="menu-text">All Orders</span>
                        <span class="menu-badge"><?php echo $stats['total_orders'] ?? 0; ?></span>
                    </a>
                    <a href="#analytics" class="menu-item">
                        <i class="fas fa-chart-pie"></i>
                        <span class="menu-text">Analytics</span>
                    </a>
                    <a href="#settings" class="menu-item">
                        <i class="fas fa-cog"></i>
                        <span class="menu-text">Settings</span>
                    </a>
                <?php endif; ?>
                
                <a href="#profile" class="menu-item">
                    <i class="fas fa-user-cog"></i>
                    <span class="menu-text">Profile</span>
                </a>
                <a href="#help" class="menu-item">
                    <i class="fas fa-question-circle"></i>
                    <span class="menu-text">Help & Support</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="dashboard-main">
            <!-- Header -->
            <header class="dashboard-header">
                <div class="header-title">
                    <h1>Welcome back, <?php echo explode(' ', $user['name'])[0]; ?>!</h1>
                    <p>Here's what's happening with your laundry today</p>
                </div>
                
                <div class="header-actions">
                    <div class="notification-container">
                        <button class="notification-btn" id="notificationBtn">
                            <i class="fas fa-bell"></i>
                            <span class="notification-badge">3</span>
                        </button>
                        <div class="notifications-dropdown" id="notificationsDropdown">
                            <div class="notifications-header">
                                <h3>Notifications</h3>
                                <button class="btn btn-sm btn-outline">Mark all read</button>
                            </div>
                            <div class="notifications-list">
                                <div class="notification-item unread notification-success">
                                    <div class="d-flex align-items-center">
                                        <div class="notification-icon">
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                        <div class="notification-content">
                                            <h4>Order Delivered</h4>
                                            <p>Your laundry order #LT2024001 has been delivered successfully</p>
                                            <div class="notification-time">10 minutes ago</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="notification-item unread notification-info">
                                    <div class="d-flex align-items-center">
                                        <div class="notification-icon">
                                            <i class="fas fa-info-circle"></i>
                                        </div>
                                        <div class="notification-content">
                                            <h4>Pickup Scheduled</h4>
                                            <p>Your laundry pickup is scheduled for tomorrow at 10:00 AM</p>
                                            <div class="notification-time">2 hours ago</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="notification-item notification-warning">
                                    <div class="d-flex align-items-center">
                                        <div class="notification-icon">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </div>
                                        <div class="notification-content">
                                            <h4>Subscription Renewal</h4>
                                            <p>Your monthly subscription will renew in 3 days</p>
                                            <div class="notification-time">1 day ago</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button class="logout-btn" onclick="window.location.href='logout.php'">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </div>
            </header>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <?php if($user_type === 'customer'): ?>
                    <div class="stat-card primary">
                        <div class="stat-icon">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <div class="stat-value"><?php echo $stats['total_orders'] ?? 0; ?></div>
                        <div class="stat-label">Total Orders</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> 12% from last month
                        </div>
                    </div>
                    
                    <div class="stat-card success">
                        <div class="stat-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="stat-value">GHS <?php echo number_format($stats['total_spent'] ?? 0, 2); ?></div>
                        <div class="stat-label">Total Spent</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> 8% from last month
                        </div>
                    </div>
                    
                    <div class="stat-card warning">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-value"><?php echo $stats['avg_order_value'] ? number_format($stats['avg_order_value'], 2) : '0.00'; ?></div>
                        <div class="stat-label">Average Order Value</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> 5% from last month
                        </div>
                    </div>
                    
                    <div class="stat-card info">
                        <div class="stat-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stat-value">4.8</div>
                        <div class="stat-label">Customer Rating</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> 0.2 from last month
                        </div>
                    </div>
                    
                <?php elseif($user_type === 'laundromat'): ?>
                    <div class="stat-card primary">
                        <div class="stat-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="stat-value"><?php echo $stats['pending_orders'] ?? 0; ?></div>
                        <div class="stat-label">Pending Orders</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> 15% from yesterday
                        </div>
                    </div>
                    
                    <div class="stat-card success">
                        <div class="stat-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="stat-value">GHS <?php echo number_format($stats['today_earnings'] ?? 0, 2); ?></div>
                        <div class="stat-label">Today's Earnings</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> 22% from yesterday
                        </div>
                    </div>
                    
                    <div class="stat-card warning">
                        <div class="stat-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-value"><?php echo $stats['avg_order_value'] ? number_format($stats['avg_order_value'], 2) : '0.00'; ?></div>
                        <div class="stat-label">Avg Order Value</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> 8% from last week
                        </div>
                    </div>
                    
                    <div class="stat-card info">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-value">24</div>
                        <div class="stat-label">Active Customers</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> 3 new this week
                        </div>
                    </div>
                    
                <?php elseif($user_type === 'admin'): ?>
                    <div class="stat-card primary">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-value"><?php echo $stats['total_users'] ?? 0; ?></div>
                        <div class="stat-label">Total Users</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> 5 new today
                        </div>
                    </div>
                    
                    <div class="stat-card success">
                        <div class="stat-icon">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <div class="stat-value"><?php echo $stats['total_orders'] ?? 0; ?></div>
                        <div class="stat-label">Today's Orders</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> 18% from yesterday
                        </div>
                    </div>
                    
                    <div class="stat-card warning">
                        <div class="stat-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="stat-value">GHS <?php echo number_format($stats['daily_revenue'] ?? 0, 2); ?></div>
                        <div class="stat-label">Today's Revenue</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> 25% from yesterday
                        </div>
                    </div>
                    
                    <div class="stat-card info">
                        <div class="stat-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stat-value">4.7</div>
                        <div class="stat-label">System Rating</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> 0.1 from last week
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Quick Actions -->
            <div class="dashboard-section">
                <div class="section-header">
                    <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
                </div>
                <div class="quick-actions-grid">
                    <?php if($user_type === 'customer'): ?>
                        <div class="action-card" onclick="window.location.href='book.php'">
                            <div class="action-icon">
                                <i class="fas fa-plus-circle"></i>
                            </div>
                            <h3>Book New Service</h3>
                            <p>Schedule a laundry pickup</p>
                        </div>
                        
                        <div class="action-card" onclick="window.location.href='subscription.php'">
                            <div class="action-icon">
                                <i class="fas fa-crown"></i>
                            </div>
                            <h3>Upgrade Plan</h3>
                            <p>Get subscription benefits</p>
                        </div>
                        
                        <div class="action-card" onclick="window.location.href='track.php'">
                            <div class="action-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <h3>Track Order</h3>
                            <p>View order status</p>
                        </div>
                        
                        <div class="action-card" onclick="window.location.href='payment.php'">
                            <div class="action-icon">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <h3>Make Payment</h3>
                            <p>Pay for pending orders</p>
                        </div>
                        
                    <?php elseif($user_type === 'laundromat'): ?>
                        <div class="action-card" onclick="window.location.href='orders.php'">
                            <div class="action-icon">
                                <i class="fas fa-plus-circle"></i>
                            </div>
                            <h3>New Order</h3>
                            <p>Create manual order</p>
                        </div>
                        
                        <div class="action-card" onclick="window.location.href='inventory.php'">
                            <div class="action-icon">
                                <i class="fas fa-boxes"></i>
                            </div>
                            <h3>Check Inventory</h3>
                            <p>View supplies status</p>
                        </div>
                        
                        <div class="action-card" onclick="window.location.href='reports.php'">
                            <div class="action-icon">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <h3>View Reports</h3>
                            <p>Business analytics</p>
                        </div>
                        
                        <div class="action-card" onclick="window.location.href='staff.php'">
                            <div class="action-icon">
                                <i class="fas fa-user-friends"></i>
                            </div>
                            <h3>Manage Staff</h3>
                            <p>Staff assignments</p>
                        </div>
                        
                    <?php elseif($user_type === 'admin'): ?>
                        <div class="action-card" onclick="window.location.href='users.php'">
                            <div class="action-icon">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <h3>Add User</h3>
                            <p>Create new user account</p>
                        </div>
                        
                        <div class="action-card" onclick="window.location.href='settings.php'">
                            <div class="action-icon">
                                <i class="fas fa-cog"></i>
                            </div>
                            <h3>System Settings</h3>
                            <p>Configure application</p>
                        </div>
                        
                        <div class="action-card" onclick="window.location.href='reports.php'">
                            <div class="action-icon">
                                <i class="fas fa-chart-pie"></i>
                            </div>
                            <h3>View Analytics</h3>
                            <p>System performance</p>
                        </div>
                        
                        <div class="action-card" onclick="window.location.href='backup.php'">
                            <div class="action-icon">
                                <i class="fas fa-database"></i>
                            </div>
                            <h3>Backup System</h3>
                            <p>Create system backup</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Activity/Orders -->
            <div class="dashboard-section">
                <div class="section-header">
                    <h2>
                        <i class="fas fa-history"></i>
                        <?php echo $user_type === 'customer' ? 'Recent Orders' : ($user_type === 'laundromat' ? 'Pending Orders' : 'Recent Activity'); ?>
                    </h2>
                    <div class="section-actions">
                        <a href="<?php echo $user_type === 'customer' ? 'orders.php' : 'all-orders.php'; ?>" class="btn btn-outline">View All</a>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <?php if($user_type === 'customer'): ?>
                                    <th>Order ID</th>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                <?php elseif($user_type === 'laundromat'): ?>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Service</th>
                                    <th>Pickup Time</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                <?php elseif($user_type === 'admin'): ?>
                                    <th>User</th>
                                    <th>Activity</th>
                                    <th>Time</th>
                                    <th>IP Address</th>
                                    <th>Details</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($user_type === 'customer' && !empty($orders)): ?>
                                <?php foreach($orders as $order): ?>
                                    <tr>
                                        <td>#LT<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                        <td>
                                            <?php 
                                                $service_map = [
                                                    1 => 'Standard Laundry',
                                                    2 => 'Dry Cleaning',
                                                    3 => 'Ironing Service',
                                                    4 => 'Stain Removal'
                                                ];
                                                echo $service_map[$order['service_id']] ?? 'Standard Laundry';
                                            ?>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                        <td>GHS <?php echo number_format($order['total_price'], 2); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo str_replace('_', '-', $order['status']); ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn btn-sm btn-outline" onclick="viewOrder(<?php echo $order['id']; ?>)">
                                                    <i class="fas fa-eye"></i> View
                                                </button>
                                                <?php if($order['status'] === 'pending'): ?>
                                                    <button class="btn btn-sm btn-primary" onclick="trackOrder(<?php echo $order['id']; ?>)">
                                                        <i class="fas fa-map-marker-alt"></i> Track
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php elseif($user_type === 'laundromat' && !empty($orders)): ?>
                                <?php foreach($orders as $order): ?>
                                    <tr>
                                        <td>#LT<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                        <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                        <td>
                                            <?php 
                                                $service_map = [
                                                    1 => 'Standard Laundry',
                                                    2 => 'Dry Cleaning',
                                                    3 => 'Ironing Service',
                                                    4 => 'Stain Removal'
                                                ];
                                                echo $service_map[$order['service_id']] ?? 'Standard Laundry';
                                            ?>
                                        </td>
                                        <td><?php echo date('h:i A', strtotime($order['pickup_time'])); ?></td>
                                        <td>GHS <?php echo number_format($order['total_price'], 2); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo str_replace('_', '-', $order['status']); ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <?php if($order['status'] === 'pending'): ?>
                                                    <button class="btn btn-sm btn-success" onclick="acceptOrder(<?php echo $order['id']; ?>)">
                                                        <i class="fas fa-check"></i> Accept
                                                    </button>
                                                    <button class="btn btn-sm btn-outline" onclick="viewOrder(<?php echo $order['id']; ?>)">
                                                        <i class="fas fa-eye"></i> View
                                                    </button>
                                                <?php elseif($order['status'] === 'accepted'): ?>
                                                    <button class="btn btn-sm btn-primary" onclick="startOrder(<?php echo $order['id']; ?>)">
                                                        <i class="fas fa-play"></i> Start
                                                    </button>
                                                <?php elseif($order['status'] === 'in_progress'): ?>
                                                    <button class="btn btn-sm btn-success" onclick="completeOrder(<?php echo $order['id']; ?>)">
                                                        <i class="fas fa-check-circle"></i> Complete
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php elseif($user_type === 'admin'): ?>
                                <!-- Sample admin activity log -->
                                <tr>
                                    <td>John Doe</td>
                                    <td>Logged in to system</td>
                                    <td>10:30 AM</td>
                                    <td>192.168.1.1</td>
                                    <td>Successful login</td>
                                </tr>
                                <tr>
                                    <td>Jane Smith</td>
                                    <td>Created new order</td>
                                    <td>09:15 AM</td>
                                    <td>192.168.1.2</td>
                                    <td>Order #LT2024001</td>
                                </tr>
                                <tr>
                                    <td>Mike Johnson</td>
                                    <td>Updated profile</td>
                                    <td>08:45 AM</td>
                                    <td>192.168.1.3</td>
                                    <td>Changed phone number</td>
                                </tr>
                                <tr>
                                    <td>Sarah Wilson</td>
                                    <td>Made payment</td>
                                    <td>Yesterday</td>
                                    <td>192.168.1.4</td>
                                    <td>GHS 120.00</td>
                                </tr>
                                <tr>
                                    <td>Admin User</td>
                                    <td>System backup</td>
                                    <td>Yesterday</td>
                                    <td>192.168.1.100</td>
                                    <td>Full system backup</td>
                                </tr>
                            <?php else: ?>
                                <tr>
                                    <td colspan="<?php echo $user_type === 'admin' ? '5' : '6'; ?>" class="empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <h3>No records found</h3>
                                        <p>
                                            <?php 
                                                echo $user_type === 'customer' ? 'You have no orders yet.' : 
                                                    ($user_type === 'laundromat' ? 'No pending orders.' : 'No recent activity.');
                                            ?>
                                        </p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="charts-grid">
                <div class="chart-container">
                    <div class="chart-header">
                        <h3>Order Statistics</h3>
                        <select class="btn btn-sm btn-outline" id="timeFilter">
                            <option value="week">This Week</option>
                            <option value="month">This Month</option>
                            <option value="year">This Year</option>
                        </select>
                    </div>
                    <div class="progress-container">
                        <div class="progress-label">
                            <span>Completed</span>
                            <span>85%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill success-fill" style="width: 85%;"></div>
                        </div>
                    </div>
                    <div class="progress-container">
                        <div class="progress-label">
                            <span>In Progress</span>
                            <span>10%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill primary-fill" style="width: 10%;"></div>
                        </div>
                    </div>
                    <div class="progress-container">
                        <div class="progress-label">
                            <span>Pending</span>
                            <span>5%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill warning-fill" style="width: 5%;"></div>
                        </div>
                    </div>
                </div>

                <div class="chart-container">
                    <div class="chart-header">
                        <h3>Service Distribution</h3>
                    </div>
                    <div class="progress-container">
                        <div class="progress-label">
                            <span>Standard Laundry</span>
                            <span>60%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill primary-fill" style="width: 60%;"></div>
                        </div>
                    </div>
                    <div class="progress-container">
                        <div class="progress-label">
                            <span>Dry Cleaning</span>
                            <span>25%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill success-fill" style="width: 25%;"></div>
                        </div>
                    </div>
                    <div class="progress-container">
                        <div class="progress-label">
                            <span>Ironing Service</span>
                            <span>10%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill warning-fill" style="width: 10%;"></div>
                        </div>
                    </div>
                    <div class="progress-container">
                        <div class="progress-label">
                            <span>Stain Removal</span>
                            <span>5%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill info-fill" style="width: 5%;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upcoming Schedule (for customers) -->
            <?php if($user_type === 'customer'): ?>
            <div class="dashboard-section">
                <div class="section-header">
                    <h2><i class="fas fa-calendar-alt"></i> Upcoming Pickups</h2>
                    <div class="section-actions">
                        <a href="schedule.php" class="btn btn-outline">View Schedule</a>
                    </div>
                </div>
                <div class="empty-state">
                    <i class="fas fa-calendar-plus"></i>
                    <h3>No upcoming pickups</h3>
                    <p>Schedule your next laundry pickup to get started</p>
                    <button class="btn btn-primary" style="margin-top: 20px;" onclick="window.location.href='book.php'">
                        <i class="fas fa-plus"></i> Schedule Pickup
                    </button>
                </div>
            </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- Mobile Sidebar Toggle -->
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sidebar toggle for mobile
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const mainContent = document.querySelector('.dashboard-main');
            
            if (sidebarToggle && sidebar) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('expanded');
                    this.innerHTML = sidebar.classList.contains('expanded') 
                        ? '<i class="fas fa-times"></i>' 
                        : '<i class="fas fa-bars"></i>';
                });
            }
            
            // Notifications dropdown
            const notificationBtn = document.getElementById('notificationBtn');
            const notificationsDropdown = document.getElementById('notificationsDropdown');
            
            if (notificationBtn && notificationsDropdown) {
                notificationBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    notificationsDropdown.classList.toggle('show');
                });
                
                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!notificationBtn.contains(e.target) && !notificationsDropdown.contains(e.target)) {
                        notificationsDropdown.classList.remove('show');
                    }
                });
            }
            
            // Menu item active state
            const menuItems = document.querySelectorAll('.menu-item');
            menuItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    menuItems.forEach(i => i.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Get section ID from href
                    const sectionId = this.getAttribute('href').substring(1);
                    const section = document.getElementById(sectionId);
                    
                    if (section) {
                        section.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            });
            
            // Progress bar animations
            const progressBars = document.querySelectorAll('.progress-fill');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => {
                    bar.style.width = width;
                }, 300);
            });
            
            // Action card animations
            const actionCards = document.querySelectorAll('.action-card');
            actionCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 100}ms`;
                card.classList.add('fade-in');
            });
            
            // Stat card animations
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 150}ms`;
                card.classList.add('fade-in');
            });
            
            // Time filter change
            const timeFilter = document.getElementById('timeFilter');
            if (timeFilter) {
                timeFilter.addEventListener('change', function() {
                    // In a real application, this would fetch new data based on the filter
                    console.log('Time filter changed to:', this.value);
                    // You would typically make an AJAX call here to update the charts
                });
            }
            
            // Order action functions
            window.viewOrder = function(orderId) {
                alert(`Viewing order #LT${orderId.toString().padStart(6, '0')}`);
                // In real application: window.location.href = `order-details.php?id=${orderId}`;
            };
            
            window.trackOrder = function(orderId) {
                alert(`Tracking order #LT${orderId.toString().padStart(6, '0')}`);
                // In real application: window.location.href = `track-order.php?id=${orderId}`;
            };
            
            window.acceptOrder = function(orderId) {
                if (confirm(`Accept order #LT${orderId.toString().padStart(6, '0')}?`)) {
                    // AJAX call to accept order
                    fetch(`api/accept-order.php?id=${orderId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Order accepted successfully!');
                            location.reload();
                        } else {
                            alert('Error accepting order: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error accepting order');
                    });
                }
            };
            
            window.startOrder = function(orderId) {
                if (confirm(`Start processing order #LT${orderId.toString().padStart(6, '0')}?`)) {
                    // AJAX call to start order
                    alert(`Order #LT${orderId.toString().padStart(6, '0')} started`);
                    // In real application: make API call and reload
                }
            };
            
            window.completeOrder = function(orderId) {
                if (confirm(`Mark order #LT${orderId.toString().padStart(6, '0')} as complete?`)) {
                    // AJAX call to complete order
                    alert(`Order #LT${orderId.toString().padStart(6, '0')} completed`);
                    // In real application: make API call and reload
                }
            };
            
            // Real-time updates simulation
            function simulateRealTimeUpdates() {
                // Update notification badge randomly
                const notificationBadge = document.querySelector('.notification-badge');
                if (notificationBadge) {
                    const currentCount = parseInt(notificationBadge.textContent);
                    const newCount = Math.max(1, Math.floor(Math.random() * 5));
                    if (newCount !== currentCount) {
                        notificationBadge.textContent = newCount;
                        notificationBadge.style.animation = 'pulse 0.5s ease';
                        setTimeout(() => {
                            notificationBadge.style.animation = '';
                        }, 500);
                    }
                }
                
                // Update stat cards with random changes
                const statChanges = document.querySelectorAll('.stat-change');
                statChanges.forEach(change => {
                    const changeType = Math.random() > 0.5 ? 'positive' : 'negative';
                    const changePercent = Math.floor(Math.random() * 20) + 1;
                    
                    change.className = `stat-change ${changeType}`;
                    change.innerHTML = `
                        <i class="fas fa-arrow-${changeType === 'positive' ? 'up' : 'down'}"></i>
                        ${changePercent}% from last period
                    `;
                });
            }
            
            // Simulate real-time updates every 30 seconds
            setInterval(simulateRealTimeUpdates, 30000);
            
            // Print functionality
            document.addEventListener('keydown', function(e) {
                if (e.ctrlKey && e.key === 'p') {
                    e.preventDefault();
                    window.print();
                }
            });
            
            // Auto-refresh dashboard every 5 minutes
            setTimeout(() => {
                location.reload();
            }, 300000); // 5 minutes
            
            // Add loading state to buttons
            document.querySelectorAll('.btn').forEach(button => {
                button.addEventListener('click', function() {
                    if (this.getAttribute('href') === '#' || !this.getAttribute('href')) {
                        const originalContent = this.innerHTML;
                        this.innerHTML = '<span class="loading"></span>';
                        this.disabled = true;
                        
                        setTimeout(() => {
                            this.innerHTML = originalContent;
                            this.disabled = false;
                        }, 1500);
                    }
                });
            });
            
            // Initialize tooltips
            const tooltips = document.querySelectorAll('[title]');
            tooltips.forEach(element => {
                element.addEventListener('mouseenter', function(e) {
                    const tooltip = document.createElement('div');
                    tooltip.className = 'tooltip';
                    tooltip.textContent = this.getAttribute('title');
                    tooltip.style.position = 'absolute';
                    tooltip.style.background = 'rgba(0,0,0,0.8)';
                    tooltip.style.color = 'white';
                    tooltip.style.padding = '5px 10px';
                    tooltip.style.borderRadius = '4px';
                    tooltip.style.fontSize = '0.85rem';
                    tooltip.style.zIndex = '9999';
                    tooltip.style.pointerEvents = 'none';
                    
                    document.body.appendChild(tooltip);
                    
                    const rect = this.getBoundingClientRect();
                    tooltip.style.top = (rect.top - tooltip.offsetHeight - 10) + 'px';
                    tooltip.style.left = (rect.left + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';
                    
                    this.tooltipElement = tooltip;
                });
                
                element.addEventListener('mouseleave', function() {
                    if (this.tooltipElement) {
                        this.tooltipElement.remove();
                    }
                });
            });
            
            // Add keyboard shortcuts help
            document.addEventListener('keydown', function(e) {
                if (e.key === '?' && e.shiftKey) {
                    alert('Keyboard Shortcuts:\n\n' +
                          'Ctrl + P - Print dashboard\n' +
                          'Ctrl + S - Save changes\n' +
                          'Esc - Close modals/dropdowns\n' +
                          'F5 - Refresh dashboard\n' +
                          '? - Show this help');
                }
            });
        });
    </script>
</body>
</html>