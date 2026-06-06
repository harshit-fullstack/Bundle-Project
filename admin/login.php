<?php
session_start();
require 'db.php';

// Clean up expired sessions
cleanupExpiredSessions($pdo);

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if(empty($email) || empty($password)){
        $error = "Please fill in all fields!";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? AND role='admin'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if($user && password_verify($password, $user['password'])){
            // Create new session using the improved function
            $token = createAdminSession($pdo, $user['id']);
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid credentials!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="login-form">
<h2>Admin Login</h2>
<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
</form>
</div>
</body>
</html>
