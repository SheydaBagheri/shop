# Admin Panel Architecture Documentation

## Project Overview
PHP/MySQL Admin Panel for Cosmetics & Beauty eCommerce Platform

## Directory Structure

```
admin/
├── index.php                 # Main admin dashboard entry point
├── login.php                 # Admin login page
├── logout.php                # Admin logout handler
├── database-schema.sql       # Database initialization script
│
├── includes/
│   ├── config.php           # Admin configuration & constants
│   ├── db-admin.php         # Admin-specific database functions
│   ├── auth.php             # Authentication handler
│   ├── header.php           # Reusable header component
│   ├── sidebar.php          # Reusable sidebar component
│   ├── footer.php           # Reusable footer component
│   └── helpers.php          # Utility functions
│
├── pages/
│   ├── dashboard.php        # Dashboard statistics & overview
│   ├── categories/
│   │   ├── list.php         # Categories listing
│   │   ├── create.php       # Add new category
│   │   ├── edit.php         # Edit category
│   │   └── delete.php       # Delete category
│   ├── products/
│   │   ├── list.php         # Products listing
│   │   ├── create.php       # Add new product
│   │   ├── edit.php         # Edit product
│   │   └── delete.php       # Delete product
│   └── settings/
│       └── index.php        # System settings
│
└── assets/
    ├── css/
    │   └── admin-style.css  # Admin panel styles
    ├── js/
    │   └── admin.js         # Admin panel scripts
    └── uploads/             # Product image uploads directory
        └── products/
```

## Database Schema

### Tables
1. **admin_users** - Admin authentication & user management
2. **categories** - Product categories
3. **products** - Product details & metadata
4. **product_images** - Product image storage
5. **admin_logs** - Activity audit trail
6. **settings** - System configuration

## Security Features

- ✅ Session-based authentication with timeout
- ✅ Prepared statements (PDO) for SQL injection prevention
- ✅ Password hashing with bcrypt
- ✅ CSRF token protection
- ✅ Input validation & sanitization
- ✅ Role-based access control (RBAC)
- ✅ Audit logging for all admin actions
- ✅ Secure file uploads with validation
- ✅ XSS protection with HTML escaping

## Technology Stack

- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Security:** PDO, bcrypt, prepared statements
- **Architecture:** MVC-inspired with reusable components

## Constants & Configuration

```php
// Admin configuration
define('ADMIN_SESSION_TIMEOUT', 3600);        // 1 hour
define('MAX_UPLOAD_SIZE', 5242880);           // 5MB
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);
define('UPLOAD_DIR', '/admin/assets/uploads/products/');
```

## Development Phases

1. ✅ Architecture & Database (Current)
2. Foundation (Config, helpers, database functions)
3. Authentication (Login/logout, session management)
4. Dashboard (Statistics, overview)
5. Categories (CRUD operations)
6. Products (CRUD operations)
7. Image Uploads (File handling, validation)
8. UI Polish (Responsive design, UX)
9. Security Hardening (Final security review, optimization)

## Key Principles

- **Security First:** All inputs validated, prepared statements everywhere
- **Code Reusability:** DRY principle with shared components
- **Maintainability:** Clear naming, proper documentation
- **Performance:** Indexed database queries, optimized assets
- **Scalability:** Modular design for easy feature additions
