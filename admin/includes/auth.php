<?php
/**
 * Admin Authentication Handler
 * Session management and authentication checks
 */

require_once(__DIR__ . '/config.php');
require_once(__DIR__ . '/db-admin.php');
require_once(__DIR__ . '/helpers.php');

class AdminAuth {
    
    /**
     * Check if admin is logged in
     */
    public static function isLoggedIn() {
        return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
    }
    
    /**
     * Check session timeout
     */
    public static function checkSessionTimeout() {
        if (self::isLoggedIn()) {
            $current_time = time();
            $last_activity = $_SESSION['last_activity'] ?? 0;
            
            if ($current_time - $last_activity > ADMIN_SESSION_TIMEOUT) {
                self::logout();
                return false;
            }
            
            $_SESSION['last_activity'] = $current_time;
            return true;
        }
        return false;
    }
    
    /**
     * Login admin user
     */
    public static function login($username, $password) {
        if (empty($username) || empty($password)) {
            return ['success' => false, 'error' => 'Username and password are required'];
        }
        
        $admin = AdminDB::getAdminByUsername($username);
        
        if (!$admin) {
            return ['success' => false, 'error' => 'Invalid credentials'];
        }
        
        if (!$admin['is_active']) {
            return ['success' => false, 'error' => 'Account is inactive'];
        }
        
        if (!password_verify($password, $admin['password_hash'])) {
            return ['success' => false, 'error' => 'Invalid credentials'];
        }
        
        // Create session
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_email'] = $admin['email'];
        $_SESSION['admin_role'] = $admin['role'];
        $_SESSION['last_activity'] = time();
        
        // Update last login
        $pdo = AdminDB::getPDO();
        $stmt = $pdo->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$admin['id']]);
        
        // Log login action
        AdminDB::logAction($admin['id'], ACTION_LOGIN, 'admin_users', $admin['id']);
        
        return ['success' => true, 'message' => 'Login successful'];
    }
    
    /**
     * Logout admin user
     */
    public static function logout() {
        if (self::isLoggedIn()) {
            $admin_id = $_SESSION['admin_id'];
            AdminDB::logAction($admin_id, ACTION_LOGOUT, 'admin_users', $admin_id);
        }
        
        session_destroy();
        return true;
    }
    
    /**
     * Require login (redirect if not logged in)
     */
    public static function requireLogin() {
        if (!self::isLoggedIn() || !self::checkSessionTimeout()) {
            redirectAdmin('login.php');
        }
    }
    
    /**
     * Require role
     */
    public static function requireRole($role) {
        if (!self::isLoggedIn()) {
            redirectAdmin('login.php');
        }
        
        if (!hasPermission($role)) {
            http_response_code(403);
            die('Access Denied: Insufficient permissions');
        }
    }
    
    /**
     * Get current admin user
     */
    public static function getCurrentUser() {
        if (!self::isLoggedIn()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['admin_id'],
            'username' => $_SESSION['admin_username'],
            'email' => $_SESSION['admin_email'],
            'role' => $_SESSION['admin_role']
        ];
    }
}
