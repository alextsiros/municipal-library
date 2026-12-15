<?php
// Municipal Library - User Logout

session_start();

// Logout must be requested using POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(403);
    exit('Forbidden Action');
}

// Verify CSRF token
$submittedToken = (string)($_POST['csrf_token'] ?? '');
$savedToken = (string)($_SESSION['csrf_token'] ?? '');

if (
    $savedToken === '' ||
    !hash_equals($savedToken, $submittedToken)
) {
    http_response_code(403);
    exit('Forbidden Action');
}

// Clear all session variables
$_SESSION = [];

// Remove the session cookie
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax'
        ]
    );
}

// Destroy session
session_destroy();

// Return to public homepage
header('Location: index.php');
exit;
