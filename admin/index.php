<?php
/**
 * Admin Dashboard
 * Main entry point for admin panel
 */

require_once(__DIR__ . '/includes/config.php');
require_once(__DIR__ . '/includes/auth.php');
require_once(__DIR__ . '/includes/db-admin.php');
require_once(__DIR__ . '/includes/helpers.php');

// Require login
AdminAuth::requireLogin();

// Get current user info
$current_user = AdminAuth::getCurrentUser();

// Get dashboard statistics
try {
    $pdo = AdminDB::getPDO();
    
    // Total products count
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM products WHERE is_active = 1");
    $stmt->execute();
    $active_products = $stmt->fetch()['count'];
    
    // Total categories count
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM categories WHERE is_active = 1");
    $stmt->execute();
    $active_categories = $stmt->fetch()['count'];
    
    // Total admin users
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM admin_users WHERE is_active = 1");
    $stmt->execute();
    $total_admins = $stmt->fetch()['count'];
    
    // Recent admin logs
    $stmt = $pdo->prepare(
        "SELECT al.*, au.username 
         FROM admin_logs al 
         LEFT JOIN admin_users au ON al.admin_id = au.id 
         ORDER BY al.created_at DESC 
         LIMIT 10"
    );
    $stmt->execute();
    $recent_logs = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
    $active_products = 0;
    $active_categories = 0;
    $total_admins = 0;
    $recent_logs = [];
}

// Get flash message if any
$flash = getFlash();

?>
<?php include(__DIR__ . '/includes/header.php'); ?>

<!-- Main Content Area -->
<main class="admin-main">
    <!-- Sidebar -->
    <?php include(__DIR__ . '/includes/sidebar.php'); ?>
    
    <!-- Content Area -->
    <div class="content-area">
        <div class="content-header">
            <h1 class="page-title">
                <i class="fas fa-chart-line"></i>
                داشبورد
            </h1>
            <div class="content-meta">
                <span class="current-date">
                    <i class="fas fa-calendar"></i>
                    <?php echo date('d F Y', time()); ?>
                </span>
            </div>
        </div>

        <!-- Flash Messages -->
        <?php if ($flash): ?>
            <div class="alert alert-<?php echo escape($flash['type']); ?> alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <?php echo escape($flash['message']); ?>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <!-- Products Card -->
            <div class="stat-card">
                <div class="stat-icon products">
                    <i class="fas fa-cube"></i>
                </div>
                <div class="stat-content">
                    <h3>محصولات فعال</h3>
                    <p class="stat-number"><?php echo number_format($active_products); ?></p>
                    <a href="<?php echo ADMIN_URL; ?>pages/products/list.php" class="stat-link">
                        مشاهده همه <i class="fas fa-arrow-left"></i>
                    </a>
                </div>
            </div>

            <!-- Categories Card -->
            <div class="stat-card">
                <div class="stat-icon categories">
                    <i class="fas fa-tag"></i>
                </div>
                <div class="stat-content">
                    <h3>دسته‌بندی‌ها</h3>
                    <p class="stat-number"><?php echo number_format($active_categories); ?></p>
                    <a href="<?php echo ADMIN_URL; ?>pages/categories/list.php" class="stat-link">
                        مشاهده همه <i class="fas fa-arrow-left"></i>
                    </a>
                </div>
            </div>

            <!-- Admin Users Card -->
            <div class="stat-card">
                <div class="stat-icon admins">
                    <i class="fas fa-users-cog"></i>
                </div>
                <div class="stat-content">
                    <h3>ادمین‌های فعال</h3>
                    <p class="stat-number"><?php echo number_format($total_admins); ?></p>
                    <a href="<?php echo ADMIN_URL; ?>pages/settings/index.php" class="stat-link">
                        مدیریت <i class="fas fa-arrow-left"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Actions Card -->
            <div class="stat-card">
                <div class="stat-icon actions">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="stat-content">
                    <h3>اقدامات سریع</h3>
                    <p class="stat-number">...</p>
                    <div class="quick-actions">
                        <a href="<?php echo ADMIN_URL; ?>pages/products/create.php" class="quick-action">افزودن محصول</a>
                        <a href="<?php echo ADMIN_URL; ?>pages/categories/create.php" class="quick-action">افزودن دسته‌بندی</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>
                    <i class="fas fa-history"></i>
                    فعالیت‌های اخیر
                </h2>
            </div>

            <?php if (!empty($recent_logs)): ?>
                <div class="activity-list">
                    <table class="activity-table">
                        <thead>
                            <tr>
                                <th>کاربر</th>
                                <th>عملیات</th>
                                <th>نوع</th>
                                <th>آی‌دی</th>
                                <th>آدرس IP</th>
                                <th>زمان</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_logs as $log): ?>
                                <tr>
                                    <td>
                        <span class="user-badge">
                            <?php echo escape($log['username'] ?? 'سیستم'); ?>
                        </span>
                                    </td>
                                    <td>
                        <span class="action-badge action-<?php echo strtolower($log['action']); ?>">
                            <?php echo escape($log['action']); ?>
                        </span>
                                    </td>
                                    <td><?php echo escape($log['entity_type']); ?></td>
                                    <td><?php echo $log['entity_id']; ?></td>
                                    <td class="ip-address"><?php echo escape($log['ip_address']); ?></td>
                                    <td class="time-ago">
                        <span title="<?php echo $log['created_at']; ?>">
                            <?php 
                            $time = strtotime($log['created_at']);
                            $now = time();
                            $diff = $now - $time;
                            
                            if ($diff < 60) {
                                echo 'لحظه‌ای پیش';
                            } elseif ($diff < 3600) {
                                echo floor($diff / 60) . ' دقیقه پیش';
                            } elseif ($diff < 86400) {
                                echo floor($diff / 3600) . ' ساعت پیش';
                            } else {
                                echo floor($diff / 86400) . ' روز پیش';
                            }
                            ?>
                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>هیچ فعالیتی ثبت نشده است</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- System Information Section -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>
                    <i class="fas fa-info-circle"></i>
                    اطلاعات سیستم
                </h2>
            </div>

            <div class="system-info-grid">
                <div class="info-item">
                    <span class="info-label">نسخه PHP:</span>
                    <span class="info-value"><?php echo phpversion(); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">سرور:</span>
                    <span class="info-value"><?php echo escape($_SERVER['SERVER_SOFTWARE'] ?? 'نامشخص'); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">حافظه موجود:</span>
                    <span class="info-value"><?php echo formatBytes(disk_free_space('/')); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">میزان بهره‌برداری:</span>
                    <span class="info-value"><?php echo round((disk_total_space('/') - disk_free_space('/')) / disk_total_space('/') * 100, 2); ?>%</span>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Additional Styles for Dashboard -->
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: white;
        border-radius: 8px;
        padding: 20px;
        display: flex;
        align-items: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: box-shadow 0.3s, transform 0.3s;
    }

    .stat-card:hover {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
        transform: translateY(-2px);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
        margin-left: 20px;
    }

    .stat-icon.products { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .stat-icon.categories { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .stat-icon.admins { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .stat-icon.actions { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }

    .stat-content h3 {
        margin: 0 0 10px 0;
        color: #333;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .stat-number {
        font-size: 28px;
        font-weight: 700;
        color: #667eea;
        margin: 0 0 10px 0;
    }

    .stat-link {
        color: #667eea;
        text-decoration: none;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: gap 0.3s;
    }

    .stat-link:hover {
        gap: 10px;
    }

    .quick-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 10px;
    }

    .quick-action {
        display: inline-block;
        padding: 8px 12px;
        background: #f0f0f0;
        color: #667eea;
        text-decoration: none;
        border-radius: 4px;
        font-size: 12px;
        transition: background 0.3s;
    }

    .quick-action:hover {
        background: #667eea;
        color: white;
    }

    .dashboard-section {
        background: white;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .section-header {
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }

    .section-header h2 {
        margin: 0;
        color: #333;
        font-size: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .activity-table {
        width: 100%;
        border-collapse: collapse;
    }

    .activity-table th {
        background: #f5f5f5;
        padding: 12px;
        text-align: right;
        font-weight: 600;
        color: #333;
        border-bottom: 2px solid #ddd;
        font-size: 13px;
    }

    .activity-table td {
        padding: 12px;
        border-bottom: 1px solid #eee;
    }

    .activity-table tbody tr:hover {
        background: #f9f9f9;
    }

    .user-badge {
        display: inline-block;
        padding: 4px 8px;
        background: #e3f2fd;
        color: #1976d2;
        border-radius: 3px;
        font-size: 12px;
        font-weight: 500;
    }

    .action-badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 3px;
        font-size: 12px;
        font-weight: 500;
    }

    .action-create { background: #c8e6c9; color: #2e7d32; }
    .action-update { background: #bbdefb; color: #1565c0; }
    .action-delete { background: #ffccbc; color: #d84315; }
    .action-login { background: #f8bbd0; color: #c2185b; }
    .action-logout { background: #f8bbd0; color: #c2185b; }
    .action-view { background: #ffe0b2; color: #e65100; }

    .ip-address {
        font-family: monospace;
        font-size: 12px;
        color: #666;
    }

    .time-ago {
        color: #999;
        font-size: 12px;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #999;
    }

    .empty-state i {
        font-size: 48px;
        color: #ddd;
        display: block;
        margin-bottom: 15px;
    }

    .system-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .info-item {
        padding: 15px;
        background: #f5f5f5;
        border-radius: 5px;
    }

    .info-label {
        display: block;
        color: #666;
        font-size: 12px;
        margin-bottom: 5px;
        font-weight: 500;
    }

    .info-value {
        display: block;
        color: #333;
        font-size: 16px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .activity-table {
            font-size: 12px;
        }

        .activity-table th,
        .activity-table td {
            padding: 8px;
        }
    }
</style>

<?php include(__DIR__ . '/includes/footer.php'); ?>
