<?php
session_start();
require_once 'database.php';

// Session configuration
define('SESSION_EXPIRY_HOURS', 8); // 8 hours session expiry
define('ALLOW_MULTIPLE_SESSIONS', true); // Set to false to allow only single session per user

function generateSessionToken() {
    return bin2hex(random_bytes(32));
}

function createUserSession($userId, $deviceInfo = null, $sessionType = 'web') {
    global $pdo;

    try {
        // Clean up expired sessions
        cleanupExpiredSessions();

        // If single session mode, deactivate other sessions for this user
        if (!ALLOW_MULTIPLE_SESSIONS) {
            $pdo->prepare("UPDATE user_sessions SET is_active = 0 WHERE user_id = ? AND is_active = 1")
                ->execute([$userId]);
        }

        $sessionToken = generateSessionToken();
        $expiresAt = date('Y-m-d H:i:s', strtotime('+' . SESSION_EXPIRY_HOURS . ' hours'));
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

        $stmt = $pdo->prepare("
            INSERT INTO user_sessions
            (user_id, session_token, expires_at, device_info, ip_address, user_agent, session_type, last_active)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        $stmt->execute([
            $userId,
            $sessionToken,
            $expiresAt,
            $deviceInfo,
            $ipAddress,
            $userAgent,
            $sessionType
        ]);

        return $sessionToken;
    } catch (PDOException $e) {
        error_log("Error creating user session: " . $e->getMessage());
        return false;
    }
}

function validateUserSession($sessionToken = null) {
    global $pdo;

    if ($sessionToken === null) {
        $sessionToken = $_COOKIE['session_token'] ?? null;
    }

    if (!$sessionToken) {
        return false;
    }

    try {
        $stmt = $pdo->prepare("
            SELECT us.*, u.username, u.role, u.skpd, u.status
            FROM user_sessions us
            JOIN users u ON us.user_id = u.id
            WHERE us.session_token = ?
            AND us.is_active = 1
            AND us.last_active > DATE_SUB(NOW(), INTERVAL " . SESSION_EXPIRY_HOURS . " HOUR)
            AND u.status = 'aktif'
        ");

        $stmt->execute([$sessionToken]);
        $session = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($session) {
            // Update last activity
            updateSessionActivity($sessionToken);

            // Set session variables
            $_SESSION['user_id'] = $session['user_id'];
            $_SESSION['user_role'] = $session['role'];
            $_SESSION['username'] = $session['username'];
            $_SESSION['user_skpd'] = $session['skpd'];
            $_SESSION['session_token'] = $sessionToken;

            return true;
        }

        return false;
    } catch (PDOException $e) {
        error_log("Error validating user session: " . $e->getMessage());
        return false;
    }
}

function updateSessionActivity($sessionToken) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            UPDATE user_sessions
            SET last_active = NOW(), expires_at = DATE_ADD(NOW(), INTERVAL " . SESSION_EXPIRY_HOURS . " HOUR)
            WHERE session_token = ? AND is_active = 1
        ");
        $stmt->execute([$sessionToken]);
    } catch (PDOException $e) {
        error_log("Error updating session activity: " . $e->getMessage());
    }
}

function destroyUserSession($sessionToken = null) {
    global $pdo;

    if ($sessionToken === null) {
        $sessionToken = $_SESSION['session_token'] ?? $_COOKIE['session_token'] ?? null;
    }

    // Always clear PHP session and cookie, even if no token found
    session_unset();
    session_destroy();

    // Clear session cookie
    if (isset($_COOKIE['session_token'])) {
        setcookie('session_token', '', time() - 3600, '/');
    }

    if (!$sessionToken) {
        error_log("No session token found to destroy in database");
        return true; // Return true since PHP session was cleared
    }

    try {
        $stmt = $pdo->prepare("
            UPDATE user_sessions
            SET is_active = 0
            WHERE session_token = ?
        ");
        $result = $stmt->execute([$sessionToken]);

        if ($result) {
            error_log("Database session destroyed successfully for token: " . substr($sessionToken, 0, 8) . "...");
        } else {
            error_log("Failed to update database session for token: " . substr($sessionToken, 0, 8) . "...");
        }

        return $result;
    } catch (PDOException $e) {
        error_log("Error destroying user session: " . $e->getMessage());
        return false;
    }
}

function cleanupExpiredSessions() {
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            UPDATE user_sessions
            SET is_active = 0
            WHERE last_active < DATE_SUB(NOW(), INTERVAL " . SESSION_EXPIRY_HOURS . " HOUR) AND is_active = 1
        ");
        $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error cleaning up expired sessions: " . $e->getMessage());
    }
}

function getActiveSessions($userId = null) {
    global $pdo;

    if ($userId === null) {
        $userId = $_SESSION['user_id'] ?? null;
    }

    if (!$userId) {
        return [];
    }

    try {
        $stmt = $pdo->prepare("
            SELECT us.*, u.username
            FROM user_sessions us
            JOIN users u ON us.user_id = u.id
            WHERE us.user_id = ? AND us.is_active = 1 AND us.last_active > DATE_SUB(NOW(), INTERVAL " . SESSION_EXPIRY_HOURS . " HOUR)
            ORDER BY us.last_active DESC
        ");

        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting active sessions: " . $e->getMessage());
        return [];
    }
}

function isLoggedIn() {
    // First check if we have session variables
    if (isset($_SESSION['user_id']) && isset($_SESSION['user_role'])) {
        return true;
    }

    // If not, try to validate from database session
    return validateUserSession();
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

function requireRole($allowedRoles) {
    requireLogin();
    if (!in_array($_SESSION['user_role'], $allowedRoles)) {
        header('Location: unauthorized.php');
        exit();
    }
}

function getUserRole() {
    return $_SESSION['user_role'] ?? null;
}

function getUserName() {
    return $_SESSION['user_skpd'] ?? null;
}

function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

function getCurrentSessionToken() {
    return $_SESSION['session_token'] ?? $_COOKIE['session_token'] ?? null;
}

function redirectBasedOnRole() {
    $role = getUserRole();
    switch($role) {
        case 'superadmin':
            header('Location: dashboard/superadmin.php');
            break;
        case 'admin':
            header('Location: dashboard/admin.php');
            break;
        case 'user':
            header('Location: index.php');
            break;
        default:
            header('Location: login.php');
    }
    exit();
}
?>
