<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf_request()) {
    set_flash('error', 'Please use the logout button from the dashboard.');
    header('Location: ' . app_url('dashboard/index.php')); exit;
}
$user = current_user();
if ($user) ActivityLog::record((int)$user['user_id'], 'logout', 'A user signed out.');
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();
header('Location: ' . app_url('public/index.php'));
exit;
