<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php'); exit;
}

require 'db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['first_name']);
    $last  = trim($_POST['last_name']);
    $phone = trim($_POST['phone']);
    $pass  = $_POST['password'];
    $conf  = $_POST['confirm'];

    if (!$first || !$last || !$phone || !$pass) {
        $error = 'همه فیلدها الزامی هستند.';
    } elseif ($pass !== $conf) {
        $error = 'رمز عبور و تکرار آن یکسان نیستند.';
    } elseif (strlen($pass) < 6) {
        $error = 'رمز عبور باید حداقل ۶ کاراکتر باشد.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE phone = ?");
        $stmt->execute([$phone]);
        if ($stmt->fetch()) {
            $error = 'این شماره قبلاً ثبت شده است.';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                "INSERT INTO users (first_name, last_name, phone, password) VALUES (?,?,?,?)"
            );
            $stmt->execute([$first, $last, $phone, $hash]);
            $_SESSION['user_id']   = $pdo->lastInsertId();
            $_SESSION['user_name'] = $first . ' ' . $last;
            header('Location: dashboard.php'); exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ثبت‌نام — All Beauty</title>
<link rel="stylesheet" href="style.css">
<style>
  /* ===== صفحه auth — همان تم لندینگ ===== */
  .auth-page {
    min-height: 100vh;
    background: linear-gradient(135deg,#f5d9d0 0%,#e8c5d0 50%,#d4b8c8 100%);
    display: flex; align-items: center; justify-content: center;
    padding: 2rem;
  }
  .auth-card {
    background: #fff;
    border-radius: 28px;
    padding: 3rem 2.5rem;
    width: 100%; max-width: 460px;
    box-shadow: 0 12px 50px rgba(80,30,70,.13);
  }
  .auth-logo {
    text-align: center; margin-bottom: 2rem;
    font-size: 1.6rem; font-weight: 900; color: #2a1a2e;
  }
  .auth-logo span { color: #8b3a7e; }
  .auth-card h2 {
    text-align: center; font-size: 1.4rem;
    color: #2a1a2e; margin: 0 0 1.8rem;
  }
  .auth-form { display: flex; flex-direction: column; gap: 1rem; }
  .auth-form input {
    border: 1.5px solid #ddd; border-radius: 50px;
    padding: .9rem 1.4rem; font-family: inherit;
    font-size: .95rem; outline: none; text-align: right;
    transition: border-color .25s; box-sizing: border-box; width: 100%;
  }
  .auth-form input:focus { border-color: #8b3a7e; }
  .auth-form input.error { border-color: #e05555; }
  .auth-form button {
    padding: 1rem; background: #8b3a7e; color: #fff;
    border: none; border-radius: 50px; font-size: 1rem;
    font-weight: 700; cursor: pointer; transition: background .25s;
    margin-top: .5rem;
  }
  .auth-form button:hover { background: #6d2c62; }
  .auth-error {
    background: #fde8e8; color: #b00; border-radius: 12px;
    padding: .8rem 1rem; font-size: .9rem; text-align: center;
    margin-bottom: 1rem;
  }
  .auth-switch {
    text-align: center; margin-top: 1.5rem;
    font-size: .9rem; color: #555;
  }
  .auth-switch a { color: #8b3a7e; font-weight: 700; text-decoration: none; }
</style>
</head>
<body>
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">All <span>Beauty</span></div>
    <h2>ثبت‌نام</h2>

    <?php if ($error): ?>
      <div class="auth-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form class="auth-form" method="POST">
      <input type="text"     name="first_name" placeholder="نام"          required>
      <input type="text"     name="last_name"  placeholder="نام خانوادگی" required>
      <input type="tel"      name="phone"      placeholder="شماره موبایل" required>
      <input type="password" name="password"   placeholder="رمز عبور"     required>
      <input type="password" name="confirm"    placeholder="تکرار رمز عبور" required>
      <button type="submit">ثبت‌نام</button>
    </form>

    <p class="auth-switch">
      قبلاً ثبت‌نام کردی؟ <a href="login.php">وارد شو</a>
    </p>
  </div>
</div>
</body>
</html>
