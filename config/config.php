<?php
/**
 * Application Configuration
 * Lead Management CMS
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Application settings
define('APP_NAME', 'Lead Management CMS');
define('APP_VERSION', '1.0.0');

// Dynamically determine BASE_URL based on current directory
// This works with any project folder name at http://localhost/project_name/
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
// Remove port number if present (e.g., localhost:8080 -> localhost)
$host = preg_replace('/:\d+$/', '', $host);
// Get project folder name from script path
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$projectPath = trim($scriptDir, '/');
if (!empty($projectPath)) {
    $pathParts = explode('/', $projectPath);
    $projectName = $pathParts[0];
} else {
    // Fallback: get from directory name
    $projectName = basename(dirname(__DIR__));
}
$baseUrl = $protocol . '://' . $host . '/' . $projectName . '/';
define('BASE_URL', $baseUrl);

// Security settings
define('PASSWORD_MIN_LENGTH', 6);
define('SESSION_TIMEOUT', 3600); // 1 hour

// Date format
define('DATE_FORMAT', 'Y-m-d');
define('DATETIME_FORMAT', 'Y-m-d H:i:s');

// Include database configuration
require_once 'database.php';

/**
 * Sanitize input data
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Redirect to login if not authenticated
 */
function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Generate CSRF token
 */
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Format date for display
 */
function format_date($date) {
    if (empty($date)) return '';
    return date('M j, Y', strtotime($date));
}

/**
 * Format datetime for display
 */
function format_datetime($datetime) {
    if (empty($datetime)) return '';
    return date('M j, Y g:i A', strtotime($datetime));
}
?>

