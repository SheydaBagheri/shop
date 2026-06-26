<?php
/**
 * Admin Sidebar Component
 * Reusable navigation sidebar
 */
?>
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-content">
                <!-- Menu -->
                <nav class="sidebar-nav">
                    <div class="nav-section">
                        <h4 class="nav-title">Main</h4>
                        <ul class="nav-menu">
                            <li>
                                <a href="<?php echo ADMIN_URL; ?>" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], 'index.php') !== false || basename($_SERVER['REQUEST_URI']) === '') ? 'active' : ''; ?>">
                                    <i class="fas fa-chart-line"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="nav-section">
                        <h4 class="nav-title">Catalog</h4>
                        <ul class="nav-menu">
                            <li>
                                <a href="<?php echo ADMIN_URL; ?>pages/categories/list.php" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'categories') !== false ? 'active' : ''; ?>">
                                    <i class="fas fa-list"></i>
                                    <span>Categories</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo ADMIN_URL; ?>pages/products/list.php" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'products') !== false ? 'active' : ''; ?>">
                                    <i class="fas fa-box"></i>
                                    <span>Products</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="nav-section">
                        <h4 class="nav-title">Settings</h4>
                        <ul class="nav-menu">
                            <li>
                                <a href="<?php echo ADMIN_URL; ?>pages/settings/" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'settings') !== false ? 'active' : ''; ?>">
                                    <i class="fas fa-cog"></i>
                                    <span>System Settings</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
