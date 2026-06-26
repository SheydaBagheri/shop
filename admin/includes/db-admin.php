<?php
/**
 * Admin Database Functions
 * Wrapper for admin-specific database operations
 */

require_once(__DIR__ . '/db.php');

class AdminDB {
    private static $pdo = null;

    /**
     * Initialize PDO connection
     */
    public static function init($connection) {
        self::$pdo = $connection;
    }

    /**
     * Get admin user by ID
     */
    public static function getAdminUser($id) {
        $stmt = self::$pdo->prepare("SELECT id, username, email, full_name, role, is_active FROM admin_users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Get admin user by username
     */
    public static function getAdminByUsername($username) {
        $stmt = self::$pdo->prepare("SELECT id, username, email, password_hash, role, is_active FROM admin_users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    /**
     * Get all categories
     */
    public static function getAllCategories($active_only = false) {
        $query = "SELECT id, name, slug, description, image_url, is_active, sort_order FROM categories";
        if ($active_only) {
            $query .= " WHERE is_active = 1";
        }
        $query .= " ORDER BY sort_order ASC, name ASC";
        
        $stmt = self::$pdo->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get category by ID
     */
    public static function getCategory($id) {
        $stmt = self::$pdo->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Check if slug exists (for validation)
     */
    public static function slugExists($slug, $exclude_id = null) {
        $query = "SELECT COUNT(*) as count FROM categories WHERE slug = ?";
        $params = [$slug];
        
        if ($exclude_id) {
            $query .= " AND id != ?";
            $params[] = $exclude_id;
        }
        
        $stmt = self::$pdo->prepare($query);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    /**
     * Get all products with pagination
     */
    public static function getAllProducts($page = 1, $per_page = 20, $filters = []) {
        $offset = ($page - 1) * $per_page;
        $query = "SELECT p.id, p.name, p.category_id, p.price, p.stock_quantity, p.is_active, c.name as category_name FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";
        $params = [];

        // Apply filters
        if (!empty($filters['category_id'])) {
            $query .= " AND p.category_id = ?";
            $params[] = $filters['category_id'];
        }
        if (!empty($filters['is_active'])) {
            $query .= " AND p.is_active = ?";
            $params[] = $filters['is_active'];
        }
        if (!empty($filters['search'])) {
            $query .= " AND p.name LIKE ?";
            $params[] = '%' . $filters['search'] . '%';
        }

        $query .= " ORDER BY p.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $per_page;
        $params[] = $offset;

        $stmt = self::$pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Get total products count
     */
    public static function getTotalProductsCount($filters = []) {
        $query = "SELECT COUNT(*) as count FROM products WHERE 1=1";
        $params = [];

        if (!empty($filters['category_id'])) {
            $query .= " AND category_id = ?";
            $params[] = $filters['category_id'];
        }
        if (!empty($filters['is_active'])) {
            $query .= " AND is_active = ?";
            $params[] = $filters['is_active'];
        }
        if (!empty($filters['search'])) {
            $query .= " AND name LIKE ?";
            $params[] = '%' . $filters['search'] . '%';
        }

        $stmt = self::$pdo->prepare($query);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result['count'];
    }

    /**
     * Get product by ID with images
     */
    public static function getProduct($id) {
        $stmt = self::$pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Get product images
     */
    public static function getProductImages($product_id) {
        $stmt = self::$pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC");
        $stmt->execute([$product_id]);
        return $stmt->fetchAll();
    }

    /**
     * Log admin action
     */
    public static function logAction($admin_id, $action, $entity_type, $entity_id, $old_data = null, $new_data = null) {
        $ip_address = self::getClientIP();
        
        $stmt = self::$pdo->prepare(
            "INSERT INTO admin_logs (admin_id, action, entity_type, entity_id, old_data, new_data, ip_address) 
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        
        return $stmt->execute([
            $admin_id,
            $action,
            $entity_type,
            $entity_id,
            $old_data ? json_encode($old_data) : null,
            $new_data ? json_encode($new_data) : null,
            $ip_address
        ]);
    }

    /**
     * Get client IP address
     */
    private static function getClientIP() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        }
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
    }

    /**
     * Get PDO instance
     */
    public static function getPDO() {
        return self::$pdo;
    }
}

// Initialize with main PDO connection
AdminDB::init($pdo);
