<?php
// End the current login and remove the matching remember-me token.
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/Controller/Authentication/logoutController.php'));
$appBase = dirname($scriptDir, 2);
$appBase = $appBase === '/' || $appBase === '.' ? '' : rtrim($appBase, '/');
$cookiePath = $appBase ?: '/';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $cookiePath,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../../Model/User/UserModel.php';

// Remove the database token so this browser cannot restore the old login.
if (!empty($_COOKIE['jobportal_remember'])) {
    $parts = explode(':', $_COOKIE['jobportal_remember'], 2);
    if (!empty($parts[0]) && preg_match('/^[a-f0-9]{24}$/', $parts[0])) {
        try {
            (new UserModel())->deleteRememberToken($parts[0]);
        } catch (Throwable $e) {
            error_log($e->getMessage());
        }
    }
}

// Delete the remember-me cookie using exactly the same path used at login.
setcookie('jobportal_remember', '', [
    'expires' => time() - 3600,
    'path' => $cookiePath,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);

// Expire the PHP session cookie, clear session data and destroy the session.
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 42000,
        'path' => $params['path'] ?: $cookiePath,
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => 'Lax'
    ]);
}
session_destroy();
header('Location: ' . $appBase . '/index.php?page=login&logged_out=1');
exit;
