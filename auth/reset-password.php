<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
if (current_user()) { header('Location: ' . app_url('dashboard/index.php')); exit; }

$pageTitle = 'Reset password';
$token = is_string($_POST['token'] ?? $_GET['token'] ?? null) ? (string)($_POST['token'] ?? $_GET['token']) : '';
$error = '';
$validToken = preg_match('/^[A-Za-z0-9_-]{43}$/', $token) === 1;
$db = Database::getInstance()->connection();
$tokenRow = null;
if ($validToken) {
    $lookup = $db->prepare("SELECT reset_id, user_id FROM password_reset_tokens WHERE token_hash=? AND used_at IS NULL AND expires_at > NOW() LIMIT 1");
    $lookup->execute([hash('sha256', $token)]);
    $tokenRow = $lookup->fetch() ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirmation = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';
    if (!verify_csrf_request()) {
        $error = 'The form expired. Refresh the page and try again.';
    } elseif (!$tokenRow) {
        $error = 'This reset link is invalid, expired, or already used. Request a new link.';
    } elseif (strlen($password) < 10 || strlen($password) > 200) {
        $error = 'Choose a password with at least 10 characters.';
    } elseif ($password !== $confirmation) {
        $error = 'The passwords do not match.';
    } else {
        try {
            $db->beginTransaction();
            $lock = $db->prepare('SELECT user_id FROM password_reset_tokens WHERE reset_id=? AND token_hash=? AND used_at IS NULL AND expires_at > NOW() FOR UPDATE');
            $lock->execute([(int)$tokenRow['reset_id'], hash('sha256', $token)]);
            $lockedToken = $lock->fetchColumn();
            if (!$lockedToken) {
                $db->rollBack();
                $error = 'This reset link is invalid, expired, or already used. Request a new link.';
            } else {
                $updatePassword = $db->prepare("UPDATE users SET password_hash=? WHERE user_id=? AND account_status='active'");
                $updatePassword->execute([password_hash($password, PASSWORD_DEFAULT), (int)$tokenRow['user_id']]);
                if ($updatePassword->rowCount() !== 1) throw new RuntimeException('Account unavailable for password reset.');
                $useToken = $db->prepare('UPDATE password_reset_tokens SET used_at=NOW() WHERE reset_id=?');
                $useToken->execute([(int)$tokenRow['reset_id']]);
                $removeOtherTokens = $db->prepare('DELETE FROM password_reset_tokens WHERE user_id=? AND reset_id<>?');
                $removeOtherTokens->execute([(int)$tokenRow['user_id'], (int)$tokenRow['reset_id']]);
                $db->commit();
                ActivityLog::record((int)$tokenRow['user_id'], 'password_reset', 'Account password changed using a one-time reset link.');
                set_flash('success', 'Password changed. Log in with your new password.');
                header('Location: ' . app_url('auth/login.php'));
                exit;
            }
        } catch (Throwable $exception) {
            if ($db->inTransaction()) $db->rollBack();
            error_log('সেবাসাথী password reset failed: ' . $exception->getMessage());
            $error = 'We could not change the password. Request a new reset link and try again.';
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>
<section class="auth-layout">
    <div class="auth-story"><p class="eyebrow">ACCOUNT RECOVERY</p><h1>Choose a new<br><span>strong password.</span></h1><p>Use at least 10 characters and avoid reusing a password from another account.</p></div>
    <form class="form-card auth-card" method="post" action="">
        <?= csrf_input() ?><input type="hidden" name="token" value="<?= SecurityUtils::escape($token) ?>"><h2>Reset password</h2>
        <?php if ($error): ?><div class="alert alert-error" role="alert"><?= SecurityUtils::escape($error) ?></div><?php endif; ?>
        <?php if (!$tokenRow): ?><div class="alert alert-error" role="alert">This reset link is invalid, expired, or already used.</div><p class="auth-switch"><a href="<?= SecurityUtils::escape(app_url('auth/forgot-password.php')) ?>">Request a new link</a></p>
        <?php else: ?>
            <label for="password">New password</label><input id="password" type="password" name="password" autocomplete="new-password" minlength="10" maxlength="200" required>
            <label for="confirm_password">Confirm new password</label><input id="confirm_password" type="password" name="confirm_password" autocomplete="new-password" minlength="10" maxlength="200" required>
            <button class="button button-primary button-full" type="submit">Save new password <span aria-hidden="true">→</span></button>
        <?php endif; ?>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
