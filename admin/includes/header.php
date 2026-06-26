<?php
/**
 * Admin Header Component
 * Reusable navigation header
 */

$current_user = AdminAuth::getCurrentUser();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Beauty Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo ADMIN_URL; ?>assets/css/admin-style.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <div class="navbar-container">
                <!-- Logo -->
                <div class="navbar-logo">
                    <a href="<?php echo ADMIN_URL; ?>">
                        <i class="fas fa-crown"></i>
                        <span>All Beauty Admin</span>
                    </a>
                </div>
                
                <!-- Right Menu -->
                <div class="navbar-menu-right">
                    <!-- User Profile -->
                    <div class="user-profile">
                        <span class="user-name"><?php echo escape($current_user['username']); ?></span>
                        <span class="user-role"><?php echo escape($current_user['role']); ?></span>
                    </div>
                    
                    <!-- Logout Button -->
                    <a href="<?php echo ADMIN_URL; ?>logout.php" class="logout-btn" title="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </nav>
