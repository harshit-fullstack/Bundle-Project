<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$dbname = "course_platform";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e){
    die("DB Connection failed: ".$e->getMessage());
}

/*
|--------------------------------------------------------------------------
| Admin Session Validation
|--------------------------------------------------------------------------
| Checks if admin_token exists, verifies token in DB, checks expiry,
| and returns user_id if valid. If anything is invalid → returns false.
*/
function validateAdminSession($pdo) {
    if (!isset($_SESSION['admin_token'])) {
        return false;
    }

    $token = $_SESSION['admin_token'];

    $stmt = $pdo->prepare("
        SELECT user_id, expires_at 
        FROM sessions 
        WHERE session_token = ? 
        LIMIT 1
    ");
    $stmt->execute([$token]);
    $session = $stmt->fetch();

    if (!$session) {
        return false; // no session found
    }

    // Check expiration
    if ($session['expires_at'] && strtotime($session['expires_at']) < time()) {

        // Remove expired session
        $stmt = $pdo->prepare("DELETE FROM sessions WHERE session_token = ?");
        $stmt->execute([$token]);

        return false;
    }

    return $session['user_id']; // SUCCESS
}


/*
|--------------------------------------------------------------------------
| Admin Session Creation
|--------------------------------------------------------------------------
| Creates a fresh login session with:
| - Device info
| - IP address
| - Expiry (24hr)
| - Deletes older sessions for same user
*/
function createAdminSession($pdo, $userId) {
    // Remove all old sessions for this admin
    $pdo->prepare("DELETE FROM sessions WHERE user_id = ?")->execute([$userId]);

    // Generate new token
    $token = bin2hex(random_bytes(32));
    $expiresAt = date('Y-m-d H:i:s', time() + 86400); // 24 hours

    // Device & IP tracking
    $device = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown Device';
    $ip     = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

    $stmt = $pdo->prepare("
        INSERT INTO sessions (user_id, session_token, device_info, ip_address, expires_at)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([$userId, $token, $device, $ip, $expiresAt]);

    // Save token in PHP session
    $_SESSION['admin_token'] = $token;

    return $token;
}


/*
|--------------------------------------------------------------------------
| Cleanup Expired Sessions
|--------------------------------------------------------------------------
*/
function cleanupExpiredSessions($pdo) {
    $pdo->query("DELETE FROM sessions WHERE expires_at < NOW()");
}
?>
