<?php
require 'sessions.php';
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_courses = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$total_purchases = $pdo->query("SELECT COUNT(*) FROM purchases")->fetchColumn();
$total_earnings = $pdo->query("SELECT SUM(amount) FROM transactions WHERE status='completed'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<h1>Dashboard</h1>
<ul>
<li>Total Users: <?= $total_users ?></li>
<li>Total Courses: <?= $total_courses ?></li>
<li>Total Purchases: <?= $total_purchases ?></li>
<li>Total Earnings: ₹<?= $total_earnings ?></li>
</ul>
<nav>
<a href="users.php">Manage Users</a>
<a href="courses.php">Manage Courses</a>
<a href="purchases.php">Manage Purchases</a>
<a href="transactions.php">Manage Transactions</a>
<a href="logout.php">Logout</a>
</nav>
</body>
</html>
