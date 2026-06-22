<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}
$name = htmlspecialchars($_SESSION['user_name']);
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<title>پنل کاربری — All Beauty</title>
<link rel="stylesheet" href="style.css">
<style>
  body{background:linear-gradient(135deg,#f5d9d0,#e8c5d0 50%,#d4b8c8);min-height:100vh;display:flex;align-items:center;justify-content:center;font-family:inherit}
  .dash-card{background:#fff;border-radius:28px;padding:3rem;max-width:480px;width:100%;text-align:center;box-shadow:0 12px 50px rgba(80,30,70,.13)}
  .dash-card h1{color:#2a1a2e;font-size:1.6rem;margin:0 0 1rem}
  .dash-card p{color:#555;margin:0 0 2rem}
  .dash-card a{display:inline-block;padding:.85rem 2.5rem;background:#8b3a7e;color:#fff;border-radius:50px;text-decoration:none;font-weight:700;transition:background .25s}
  .dash-card a:hover{background:#6d2c62}
</style>
</head>
<body>
<div class="dash-card">
  <h1>خوش اومدی، <?= $name ?> 👋</h1>
  <p>وارد پنل کاربری All Beauty شدی.</p>
  <a href="shop.php" class="btn-start">🛍️ شروع خرید</a>
<a href="logout.php" class="btn-logout">خروج</a>
</div>
</body>
</html>
