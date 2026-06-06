<?php
require_once "db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION["admin_token"])) {
    $token = $_SESSION["admin_token"];

    // Delete session from database
    $stmt = $pdo->prepare("DELETE FROM sessions WHERE session_token = ?");
    $stmt->execute([$token]);
}

// Destroy PHP session
session_unset();
session_destroy();

// Redirect to login
header("Location: admin-login.php");
exit;
