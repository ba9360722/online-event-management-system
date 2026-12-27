<?php
$conn = mysqli_connect("localhost", "root", "", "event_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Session start aagala na start pannum (register.php-kaaga)
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// ===== Auto logout (15 nimisham inactivity) =====
$timeout = 15 * 60;

if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout) {
        session_unset();
        session_destroy();
        header("Location: login.php?timeout=1");
        exit();
    }
    $_SESSION['last_activity'] = time();
}

// ===== CSRF protection =====
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals($_SESSION['csrf_token'], $sent)) {
        http_response_code(403);
        die("Security check failed (invalid or expired form). Please go back, refresh the page and try again.");
    }
}

// Ella POST forms-kulla secret token thaanaave serkkum
$csrf_token = $_SESSION['csrf_token'];
ob_start(function ($html) use ($csrf_token) {
    $field = '<input type="hidden" name="csrf_token" value="' . $csrf_token . '">';
    return preg_replace('/(<form\b[^>]*\bmethod\s*=\s*["\']?post["\']?[^>]*>)/i', '$1' . $field, $html);
});