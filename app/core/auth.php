<?php
/**
 * Authentication Functions
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

/**
 * Start session if not already started
 */
function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Login user
 */
function login($email, $password) {
    $user = fetchOne(
        "SELECT user_id, email, password_hash, first_name, last_name, role, is_active 
         FROM users 
         WHERE email = ? AND is_active = 1",
        [$email]
    );

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['logged_in'] = true;
        
        // Log login
        logAudit($user['user_id'], 'login', 'user', $user['user_id'], null, ['email' => $email]);
        
        return true;
    }
    
    return false;
}

/**
 * Register new user
 */
function register($email, $password, $firstName, $lastName, $phone = null) {
    // Check if email already exists
    $existing = fetchOne("SELECT user_id FROM users WHERE email = ?", [$email]);
    if ($existing) {
        return ['success' => false, 'error' => 'Email already registered'];
    }

    // Validate password
    if (strlen($password) < PASSWORD_MIN_LENGTH) {
        return ['success' => false, 'error' => 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters'];
    }

    // Hash password
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    try {
        $userId = insert(
            "INSERT INTO users (email, password_hash, first_name, last_name, phone, role) 
             VALUES (?, ?, ?, ?, ?, 'client')",
            [$email, $passwordHash, $firstName, $lastName, $phone]
        );

        // Log registration
        logAudit($userId, 'register', 'user', $userId, null, ['email' => $email]);

        return ['success' => true, 'user_id' => $userId];
    } catch (Exception $e) {
        error_log("Registration failed: " . $e->getMessage());
        return ['success' => false, 'error' => 'Registration failed. Please try again.'];
    }
}

/**
 * Logout user
 */
function logout() {
    if (isLoggedIn()) {
        logAudit($_SESSION['user_id'], 'logout', 'user', $_SESSION['user_id'], null, null);
    }
    
    $_SESSION = [];
    
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    session_destroy();
}

/**
 * Get current user
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return fetchOne(
        "SELECT user_id, email, first_name, last_name, phone, role, is_active, created_at 
         FROM users 
         WHERE user_id = ?",
        [$_SESSION['user_id']]
    );
}

/**
 * Log audit action
 */
function logAudit($userId, $action, $entityType, $entityId, $oldValues = null, $newValues = null) {
    try {
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;
        
        insert(
            "INSERT INTO audit_logs (user_id, action, entity_type, entity_id, old_values, new_values, ip_address, user_agent) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $userId,
                $action,
                $entityType,
                $entityId,
                $oldValues ? json_encode($oldValues) : null,
                $newValues ? json_encode($newValues) : null,
                $ipAddress,
                $userAgent
            ]
        );
    } catch (Exception $e) {
        error_log("Audit log failed: " . $e->getMessage());
    }
}

/**
 * Create notification for user
 */
function createNotification($userId, $title, $message, $type = 'info', $link = null) {
    try {
        insert(
            "INSERT INTO notifications (user_id, title, message, type, link) 
             VALUES (?, ?, ?, ?, ?)",
            [$userId, $title, $message, $type, $link]
        );
        return true;
    } catch (Exception $e) {
        error_log("Notification creation failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Get user notifications
 */
function getUserNotifications($userId, $limit = 10, $unreadOnly = false) {
    $sql = "SELECT * FROM notifications WHERE user_id = ?";
    $params = [$userId];
    
    if ($unreadOnly) {
        $sql .= " AND is_read = 0";
    }
    
    $sql .= " ORDER BY created_at DESC LIMIT ?";
    $params[] = $limit;
    
    return fetchAll($sql, $params);
}

/**
 * Mark notification as read
 */
function markNotificationAsRead($notificationId, $userId) {
    return execute(
        "UPDATE notifications SET is_read = 1 WHERE notification_id = ? AND user_id = ?",
        [$notificationId, $userId]
    ) > 0;
}

/**
 * Mark all notifications as read
 */
function markAllNotificationsAsRead($userId) {
    return execute(
        "UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0",
        [$userId]
    );
}

