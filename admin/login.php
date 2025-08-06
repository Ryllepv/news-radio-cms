<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - K5 News Radio</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Roboto+Slab:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-red: #dc3545;
            --primary-dark: #c82333;
            --dark-bg: #212529;
            --light-bg: #f8f9fa;
            --text-dark: #212529;
            --border-radius: 0.5rem;
            --border-radius-lg: 1rem;
            --shadow-lg: 0 1rem 3rem rgba(0,0,0,0.175);
            --transition: all 0.3s ease;
            --font-primary: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-heading: 'Roboto Slab', serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Hero Background similar to landing page */
        .login-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('../assets/Studio.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: blur(3px);
            transform: scale(1.1);
            z-index: -2;
        }

        .login-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.8), rgba(220, 53, 69, 0.6));
            z-index: -1;
        }

        .login-container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1200px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
            min-height: 600px;
        }

        .left-panel {
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.95), rgba(200, 35, 51, 0.9));
            color: white;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('../assets/Studio.jpg');
            background-size: cover;
            background-position: center;
            opacity: 0.1;
            z-index: -1;
        }

        .brand-logo {
            width: 120px;
            height: auto;
            margin-bottom: 2rem;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
        }

        .brand-title {
            font-family: var(--font-heading);
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .brand-description {
            font-size: 1rem;
            line-height: 1.6;
            opacity: 0.95;
            max-width: 400px;
            margin-bottom: 2rem;
        }

        .station-frequency {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            border-radius: 2rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            font-family: var(--font-heading);
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        .right-panel {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-left: 1px solid rgba(255, 255, 255, 0.18);
            position: relative;
        }

        .right-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
            border-radius: 0 var(--border-radius-lg) var(--border-radius-lg) 0;
            z-index: -1;
        }

        .login-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .login-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-red);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 1.5rem;
        }

        .login-title {
            font-family: var(--font-heading);
            font-size: 2rem;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .login-subtitle {
            color: #6c757d;
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .form-control {
            border: none;
            border-bottom: 1px solid rgba(108, 117, 125, 0.3);
            border-radius: 0;
            padding: 0.75rem 0;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: transparent;
            outline: none;
            box-shadow: none;
            width: 100%;
            position: relative;
        }

        .form-control:focus {
            border-bottom: 3px solid var(--primary-red);
            box-shadow: none;
            background: transparent;
            outline: none;
            transform: translateY(-1px);
        }

        .form-control::placeholder {
            color: rgba(108, 117, 125, 0.7);
            transition: all 0.3s ease;
        }

        .form-control:focus::placeholder {
            color: rgba(108, 117, 125, 0.5);
        }

        /* Floating underline effect */
        .form-group::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background: var(--primary-red);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .form-group:focus-within::after {
            width: 100%;
        }

        .form-group:focus-within .form-label {
            color: var(--primary-red);
        }

        .btn-login {
            background: var(--primary-red);
            color: white;
            font-weight: 600;
            border: none;
            border-radius: var(--border-radius);
            padding: 1rem 2rem;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: var(--transition);
            width: 100%;
            margin-top: 1rem;
        }

        .btn-login:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.3);
        }

        .login-error {
            background: rgba(220, 53, 69, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            color: var(--primary-red);
            padding: 1rem;
            border-radius: var(--border-radius);
            border: 1px solid rgba(220, 53, 69, 0.3);
            border-left: 4px solid var(--primary-red);
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .login-footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e9ecef;
            color: #6c757d;
            font-size: 0.875rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .login-container {
                margin: 1rem;
                min-height: auto;
            }

            .left-panel,
            .right-panel {
                padding: 2rem;
            }

            .brand-title {
                font-size: 2rem;
            }

            .brand-description {
                font-size: 0.9rem;
            }

            .station-frequency {
                font-size: 1.25rem;
                padding: 0.75rem 1.5rem;
            }

            .login-title {
                font-size: 1.75rem;
            }
        }

        @media (max-width: 576px) {
            .left-panel {
                padding: 1.5rem 1rem;
            }

            .right-panel {
                padding: 1.5rem 1rem;
            }

            .brand-logo {
                width: 80px;
            }

            .brand-title {
                font-size: 1.5rem;
            }

            .station-frequency {
                font-size: 1rem;
                padding: 0.5rem 1rem;
            }
        }

        /* Animation */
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

        .login-container {
            animation: fadeInUp 0.6s ease;
        }
    </style>
</head>
<body>
    <!-- Background -->
    <div class="login-background"></div>
    <div class="login-overlay"></div>

    <!-- Main Container -->
    <div class="login-container">
        <div class="row g-0 h-100">
            <!-- Left Panel - Branding -->
            <div class="col-lg-6 d-flex">
                <div class="left-panel w-100">
                    <img src="../assets/K5 LOGO OLONGAPO.png" alt="K5 News Radio Logo" class="brand-logo">
                    <h1 class="brand-title">ANG KAMPEON NA ISTASYON!</h1>
                    <p class="brand-description">
                        88.7 K5 NEWS FM OLONGAPO is one of the new and fastest growing broadcasting networks in the country today, with more than 56 radio stations nationwide located in different parts of the country. We have just conquered and hit the airwaves of Olongapo City at 88.7 MHZ on your FM radio dial with a wider and stronger signal that covers the whole of Subic Bay Freeport Zone.
                    </p>
                    <div class="station-frequency">88.7 K5 NEWS FM</div>
                </div>
            </div>

            <!-- Right Panel - Login Form -->
            <div class="col-lg-6 d-flex">
                <div class="right-panel w-100">
                    <div class="login-header">
                        <div class="login-icon">
                            <i class="bi bi-person-lock"></i>
                        </div>
                        <h2 class="login-title">Admin Login</h2>
                        <p class="login-subtitle">Access your admin dashboard</p>
                    </div>

                    <?php if (isset($error)): ?>
                        <div class="login-error">
                            <i class="bi bi-exclamation-triangle"></i>
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form action="login.php" method="POST">
                        <div class="form-group">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" id="username" required autofocus placeholder="Enter your username">
                        </div>
                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" id="password" required placeholder="Enter your password">
                        </div>
                        <button type="submit" class="btn btn-login">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Login to Dashboard
                        </button>
                    </form>

                    <div class="login-footer">
                        <p>&copy; <?php echo date('Y'); ?> K5 News FM 88.7 Olongapo. All Rights Reserved.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>