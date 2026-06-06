<?php
require 'db.php';
require 'includes/email.php';
startSession();

$loginError = '';

requireDatabaseOrMaintenance();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $loginError = 'Please fill in all fields.';
    } else {
        // Check if the user exists in the database
        if (!$db || !isDatabaseAvailable()) {
            header('Location: maintenance.php');
            exit();
        }
        
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {

            // Prevent admin from logging in here
            if (isset($user['role']) && $user['role'] === 'admin') {
                $loginError = 'Admins must log in via the admin login page.';
            } else {
                // Normal user login
                loginUser($user['id'], $user);

                // Send login notification email
                $loginBody = '
                <html>
                <body>
                    <h2>Login Notification</h2>
                    <p>Dear ' . htmlspecialchars($user['name']) . ',</p>
                    <p>You have successfully logged in to your Culture of Internet account.</p>
                    <p><strong>User ID:</strong> ' . htmlspecialchars($user['email']) . '</p>
                    <p>If this was not you, please contact us immediately.</p>
                    <img src="cid:logo_cid" alt="Company Logo" style="max-width: 150px;" />
                    <p>Best regards,<br>Culture of Internet Team</p>
                </body>
                </html>';

                $embeddedImages = [
                    'logo_cid' => 'https://cultureofinternet.com/images/coi-ligth.png'
                ];

                sendEmail($user['email'], 'Login Notification - Culture of Internet', $loginBody, '', [], $embeddedImages);

                // Check if user has any completed purchases
                if (!$db || !isDatabaseAvailable()) {
                    header('Location: maintenance.php');
                    exit();
                }
                
                $stmt = $db->prepare("SELECT COUNT(*) FROM purchases WHERE user_id = ? AND status = 'completed'");
                $stmt->execute([$user['id']]);
                $hasPurchases = $stmt->fetchColumn() > 0;

                if ($hasPurchases) {
                    header('Location: user-dashboard/my-courses.php');
                } else {
                    header('Location: pricing.php');
                }
                exit;
            }

        } else {
            $loginError = 'Invalid email or password.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f9f9f9;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .login-container {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .login-box {
            background: #fff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            width: 350px;
            animation: fadeIn 1s ease;
        }

        .login-box h2 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .login-box .welcome {
            font-size: 0.9rem;
            color: #555;
            margin-bottom: 20px;
        }

        .google-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fff;
            cursor: pointer;
            transition: 0.3s;
        }

        .google-btn img {
            width: 18px;
            height: 18px;
        }

        .google-btn:hover {
            background: #f1f1f1;
        }

        .divider {
            margin: 20px 0;
            text-align: center;
            font-size: 0.8rem;
            color: #777;
            position: relative;
        }

        .divider::before,
        .divider::after {
            content: "";
            position: absolute;
            top: 50%;
            width: 30%;
            height: 1px;
            background: #ddd;
        }

        .divider::before {
            left: 0;
        }

        .divider::after {
            right: 0;
        }

        .input-group {
            margin-bottom: 15px;
            position: relative;
        }

        .input-group label {
            display: block;
            font-size: 0.85rem;
            margin-bottom: 5px;
            color: #444;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: #4a67f5;
            box-shadow: 0 0 6px rgba(74, 103, 245, 0.3);
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 65%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 1rem;
            color: #666;
        }

        .options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.8rem;
            margin-bottom: 20px;
        }

        .options a {
            text-decoration: none;
            color: #4a67f5;
        }

        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #4a67f5;
            color: #fff;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: #354bd8;
            transform: scale(1.02);
        }

        .register {
            margin-top: 15px;
            font-size: 0.85rem;
            text-align: center;
            color: #555;
        }

        .register a {
            color: #4a67f5;
            text-decoration: none;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-box">
            <h2>Login</h2>
            <p class="welcome">Hi, Welcome back <i class="fa-regular fa-face-smile"></i></p>

            <?php if (isset($_GET['signup']) && $_GET['signup'] == 1): ?>
                <div style="background: #DCFCE7; color: #166534; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid #BBF7D0;">
                    Account created successfully! Please log in and purchase a bundle to access your dashboard.
                </div>
            <?php endif; ?>

            <?php if ($loginError): ?>
                <div style="background: #FEE2E2; color: #DC2626; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid #FECACA;">
                    <?php echo htmlspecialchars($loginError); ?>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form id="loginForm" method="POST" action="">
                <div class="input-group">
                    <label for="email" name="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="E.g. johndoe@email.com" required>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Enter your password" required>
                    <i class="fa-solid fa-eye toggle-password"></i>
                </div>

                <div class="options">

                    <a href="forgot-password.php">Forgot Password?</a>
                </div>

                <button type="submit" class="btn">Login</button>
            </form>

            <p class="register">
                Not registered yet? <a href="signup.php">Create an account <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
            </p>
        </div>
    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.querySelector('.toggle-password');
        const passwordInput = document.querySelector('input[type="password"]');

        togglePassword.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            togglePassword.classList.toggle('fa-eye');
            togglePassword.classList.toggle('fa-eye-slash');
        });

        // Stagger animation for form elements
        window.addEventListener('DOMContentLoaded', () => {
            const elements = document.querySelectorAll('.google-btn, .divider, .input-group, .options, .btn, .register');
            elements.forEach((el, index) => {
                el.style.opacity = 0;
                el.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    el.style.transition = 'all 0.6s ease';
                    el.style.opacity = 1;
                    el.style.transform = 'translateY(0)';
                }, index * 150 + 300);
            });
        });
    </script>
</body>

</html>