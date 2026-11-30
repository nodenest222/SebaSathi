<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
if (current_user()) { header('Location: ' . app_url('dashboard/index.php')); exit; }

$pageTitle = 'Forgot password';
$message = '';
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = is_string($_POST['email'] ?? null) ? mb_strtolower(trim($_POST['email']), 'UTF-8') : '';
    if (!verify_csrf_request()) {
        $error = 'The form expired. Refresh the page and try again.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email, 'UTF-8') > 190) {
        $error = 'Enter a valid email address.';
    } else {
        $genericMessage = 'If an active account matches that address, a password reset link will be sent. Check your inbox and spam folder.';
        try {
            $db = Database::getInstance()->connection();
            $lookup = $db->prepare("SELECT user_id, email FROM users WHERE email=? AND account_status='active' LIMIT 1");
            $lookup->execute([$email]);
            $account = $lookup->fetch();

            if ($account) {
                $recent = $db->prepare('SELECT COUNT(*) FROM password_reset_tokens WHERE user_id=? AND created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)');
                $recent->execute([(int)$account['user_id']]);
                if ((int)$recent->fetchColumn() < 3) {
                    $token = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
                    $tokenHash = hash('sha256', $token);
                    $insert = $db->prepare('INSERT INTO password_reset_tokens (user_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 60 MINUTE))');
                    $insert->execute([(int)$account['user_id'], $tokenHash]);
                    $resetUrl = app_url('auth/reset-password.php?token=' . rawurlencode($token));
                    $subject = 'Reset your SebaSathi password';
                    $body = "A password reset was requested for your SebaSathi account.\n\nOpen this one-time link within 60 minutes:\n{$resetUrl}\n\nIf you did not request this, you can ignore this email.\n";
                    $from = getenv('SEBASATHI_RESET_FROM') ?: 'no-reply@localhost';
                    if (!filter_var($from, FILTER_VALIDATE_EMAIL)) $from = 'no-reply@localhost';
                    $headers = "From: SebaSathi Support <{$from}>\r\nContent-Type: text/plain; charset=UTF-8";
                    if (!@mail((string)$account['email'], $subject, $body, $headers)) {
                        // Keep the hashed request record so the per-account hourly limit still applies.
                        error_log('সেবাসাথী password reset email could not be delivered; check local mail configuration.');
                    }
                }
            }
            $message = $genericMessage;
        } catch (Throwable $exception) {
            error_log('সেবাসাথী password reset request failed: ' . $exception->getMessage());
            $message = $genericMessage;
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>
<section class="auth-layout">
    <div class="auth-story"><p class="eyebrow">ACCOUNT RECOVERY</p><h1>Get back to your<br><span>সেবাসাথী account.</span></h1><p>Request a one-time reset link sent to the email address on your account.</p><div class="mini-fact"><span>LINK VALIDITY</span><b>One use · expires in 60 minutes</b></div></div>
    <form class="form-card auth-card" method="post" action="">
        <?= csrf_input() ?><h2>Forgot password?</h2><p class="muted">Enter your account email. We’ll show the same confirmation either way to protect account privacy.</p>
        <?php if ($error): ?><div class="alert alert-error" role="alert"><?= SecurityUtils::escape($error) ?></div><?php endif; ?>
        <?php if ($message): ?><div class="alert alert-success" role="status"><?= SecurityUtils::escape($message) ?></div><?php endif; ?>
        <label for="email">Email address</label><input id="email" type="email" name="email" autocomplete="email" maxlength="190" required value="<?= SecurityUtils::escape($email) ?>">
        <button class="button button-primary button-full" type="submit">Send reset link <span aria-hidden="true">→</span></button>
        <p class="field-help">The local XAMPP server needs outgoing email configured for reset links to arrive.</p>
        <p class="auth-switch"><a href="<?= SecurityUtils::escape(app_url('auth/login.php')) ?>">Back to log in</a></p>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
