<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
if (current_user()) { header('Location: ' . app_url('dashboard/index.php')); exit; }
$pageTitle = 'Log in'; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if (!verify_csrf_request()) {
        $error = 'The form expired. Refresh the page and try again.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) > 200) {
        $error = 'Email or password is incorrect.';
    } else {
        try {
            $db = Database::getInstance()->connection();
            $attemptKey = hash('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "\0" . mb_strtolower($email, 'UTF-8'));
            $rate = $db->prepare('SELECT blocked_until, (blocked_until IS NOT NULL AND blocked_until > NOW()) AS is_blocked FROM login_attempts WHERE attempt_key=?');
            $rate->execute([$attemptKey]);
            $attemptState = $rate->fetch();
            if ($attemptState && (int)$attemptState['is_blocked'] === 1) {
                $error = 'Too many attempts. Wait 3 minutes before trying again.';
            } else {
                $account = User::findByEmail($email);
                if (!$account || !password_verify($password, $account['password_hash']) || $account['account_status'] !== 'active') {
                    $saveAttempt = $db->prepare("INSERT INTO login_attempts(attempt_key,attempt_count,window_started_at) VALUES(?,1,NOW()) ON DUPLICATE KEY UPDATE attempt_count=CASE WHEN blocked_until IS NOT NULL AND blocked_until<=NOW() THEN 1 WHEN window_started_at < DATE_SUB(NOW(),INTERVAL 3 MINUTE) THEN 1 ELSE attempt_count+1 END, blocked_until=CASE WHEN blocked_until IS NOT NULL AND blocked_until>NOW() THEN blocked_until WHEN blocked_until IS NOT NULL AND blocked_until<=NOW() THEN NULL WHEN window_started_at < DATE_SUB(NOW(),INTERVAL 3 MINUTE) THEN NULL WHEN attempt_count>=2 THEN DATE_ADD(NOW(),INTERVAL 3 MINUTE) ELSE NULL END, window_started_at=CASE WHEN (blocked_until IS NOT NULL AND blocked_until<=NOW()) OR window_started_at < DATE_SUB(NOW(),INTERVAL 3 MINUTE) THEN NOW() ELSE window_started_at END");
                    $saveAttempt->execute([$attemptKey]);
                    $rate->execute([$attemptKey]);
                    $attemptState = $rate->fetch();
                    $error = $attemptState && (int)$attemptState['is_blocked'] === 1
                        ? 'Too many attempts. Your account is temporarily blocked for 3 minutes.'
                        : 'Email or password is incorrect.';
                } else {
                    $clearAttempt = $db->prepare('DELETE FROM login_attempts WHERE attempt_key=?');
                    $clearAttempt->execute([$attemptKey]);
                    session_regenerate_id(true);
                    $_SESSION['user'] = [
                        'user_id' => (int)$account['user_id'],
                        'full_name' => $account['full_name'],
                        'email' => $account['email'],
                        'role' => $account['role'],
                    ];
                    $_SESSION['last_activity'] = time();
                    ActivityLog::record((int)$account['user_id'], 'login', 'A user signed in.');
                    set_flash('success', 'Welcome back, ' . $account['full_name'] . '.');
                    $next = $_SESSION['return_after_login'] ?? app_url('dashboard/index.php');
                    unset($_SESSION['return_after_login']);
                    header('Location: ' . $next); exit;
                }
            }
        } catch (Throwable $e) {
            error_log('সেবাসাথী login failed: ' . $e->getMessage());
            $error = 'Login is temporarily unavailable. Check the local database setup.';
        }
    }
}
require __DIR__ . '/../includes/header.php';
?>
<section class="auth-layout"><div class="auth-story"><p class="eyebrow">WELCOME BACK</p><h1>Manage your<br><span>সেবাসাথী account.</span></h1><p>Sign in to review service requests, DNS results and reports.</p><div class="mini-fact"><span>AUTHENTICATION</span><b>PHP sessions · password hashing</b></div><div class="mini-fact"><span>PROJECT SCOPE</span><b>Customer support platform</b></div></div><form class="form-card auth-card" method="post" action=""><?= csrf_input() ?><h2>Log in</h2><p class="muted">Use your SebaSathi account.</p>
<?php if ($error): ?><div class="alert alert-error" role="alert"><?= SecurityUtils::escape($error) ?></div><?php endif; ?>
<label for="email">Email address</label><input id="email" type="email" name="email" autocomplete="username" maxlength="190" required value="<?= SecurityUtils::escape($_POST['email'] ?? '') ?>">
<label for="password">Password</label><input id="password" type="password" name="password" autocomplete="current-password" maxlength="200" required>
<p class="auth-switch auth-forgot"><a href="<?= SecurityUtils::escape(app_url('auth/forgot-password.php')) ?>">Forgot password?</a></p><button class="button button-primary button-full" type="submit">Log in <span>→</span></button><p class="auth-switch">New to সেবাসাথী? <a href="<?= SecurityUtils::escape(app_url('auth/register.php')) ?>">Create an account</a></p></form></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
