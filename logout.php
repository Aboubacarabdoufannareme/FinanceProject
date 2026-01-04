<?php
// Only start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Destroy all session data
$_SESSION = array();

// If it's desired to kill the session, also delete the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finally, destroy the session
session_destroy();

// Redirect to login page
header("Location: login.php");
exit();
?>

<!-- Optional: You can also add a nice logout page with a redirect timer -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging out - LaundryTech</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logout-container {
            text-align: center;
            background: white;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logout-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #2A6EBB, #00A86B);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            font-size: 3rem;
            color: white;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .logout-container h1 {
            font-size: 2.5rem;
            color: #212529;
            margin-bottom: 15px;
        }

        .logout-container p {
            font-size: 1.1rem;
            color: #6C757D;
            margin-bottom: 30px;
            max-width: 400px;
        }

        .spinner {
            display: inline-block;
            width: 40px;
            height: 40px;
            border: 4px solid rgba(42, 110, 187, 0.1);
            border-radius: 50%;
            border-top-color: #2A6EBB;
            animation: spin 1s ease-in-out infinite;
            margin-bottom: 20px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .redirect-message {
            font-size: 0.9rem;
            color: #6C757D;
            margin-top: 20px;
        }

        .login-link {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 30px;
            background: linear-gradient(135deg, #2A6EBB, #1a5ca3);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .login-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(42, 110, 187, 0.3);
        }

        .login-link i {
            margin-right: 8px;
        }

        @media (max-width: 576px) {
            .logout-container {
                padding: 30px 20px;
                margin: 20px;
            }

            .logout-container h1 {
                font-size: 2rem;
            }

            .logout-icon {
                width: 80px;
                height: 80px;
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <div class="logout-icon">
            <i class="fas fa-sign-out-alt"></i>
        </div>
        
        <h1>Logged Out Successfully</h1>
        
        <p>You have been logged out of your LaundryTech account. Thank you for using our service!</p>
        
        <div class="spinner"></div>
        
        <p class="redirect-message">Redirecting to login page...</p>
        
        <a href="login.php" class="login-link">
            <i class="fas fa-sign-in-alt"></i> Back to Login
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-redirect after 3 seconds
            setTimeout(function() {
                window.location.href = 'login.php';
            }, 3000);
            
            // Optional: Countdown timer
            let seconds = 3;
            const redirectMessage = document.querySelector('.redirect-message');
            const interval = setInterval(function() {
                seconds--;
                if (redirectMessage) {
                    redirectMessage.textContent = `Redirecting to login page in ${seconds} second${seconds !== 1 ? 's' : ''}...`;
                }
                if (seconds <= 0) {
                    clearInterval(interval);
                }
            }, 1000);
            
            // Add click effect to login link
            const loginLink = document.querySelector('.login-link');
            if (loginLink) {
                loginLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Add ripple effect
                    const ripple = document.createElement('span');
                    ripple.style.position = 'absolute';
                    ripple.style.background = 'rgba(255, 255, 255, 0.4)';
                    ripple.style.borderRadius = '50%';
                    ripple.style.transform = 'scale(0)';
                    ripple.style.animation = 'ripple 0.6s linear';
                    ripple.style.left = '50%';
                    ripple.style.top = '50%';
                    loginLink.appendChild(ripple);
                    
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
                    
                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 600);
                });
            }
            
            // Add keyboard shortcut for login
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    window.location.href = 'login.php';
                }
            });
            
            // Add focus effect for accessibility
            const focusableElements = document.querySelectorAll('a, button');
            focusableElements.forEach(el => {
                el.addEventListener('focus', function() {
                    this.style.outline = '2px solid #2A6EBB';
                    this.style.outlineOffset = '2px';
                });
                
                el.addEventListener('blur', function() {
                    this.style.outline = 'none';
                });
            });
        });
    </script>
</body>
</html>