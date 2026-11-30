<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
if (current_user()) { header('Location: ' . app_url('dashboard/index.php')); exit; }
$pageTitle = 'Create account'; $errors = []; $name = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = is_string($_POST['full_name'] ?? null) ? trim($_POST['full_name']) : '';
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirm = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';
    if (!verify_csrf_request()) $errors[] = 'The form expired. Refresh the page and try again.';
    if (mb_strlen($name) < 2 || mb_strlen($name) > 120) $errors[] = 'Enter your name (2–120 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 10 || strlen($password) > 200) $errors[] = 'Choose a password with at least 10 characters.';
    if ($password !== $confirm) $errors[] = 'The passwords do not match.';
    if (!$errors && User::findByEmail($email)) $errors[] = 'An account with that email already exists.';
    if (!$errors) {
        try {
            $id = User::register($name, $email, $password);
            ActivityLog::record($id, 'account_registered', 'A সেবাসাথী user account was created.');
            set_flash('success', 'Your account is ready. Log in to open your সেবাসাথী dashboard.');
            header('Location: ' . app_url('auth/login.php')); exit;
        } catch (Throwable $e) {
            error_log('সেবাসাথী registration failed: ' . $e->getMessage());
            $errors[] = 'We could not create the account. Check that the database has been installed.';
        }
    }
}
require __DIR__ . '/../includes/header.php';
?>
<section class="auth-layout"><div class="auth-story"><p class="eyebrow">সেবাসাথী ACCOUNT</p><h1>Manage your<br><span>security requests.</span></h1><p>Create an account to request services, track status and save reports.</p><ul class="check-list"><li>Protected dashboard</li><li>Service request tracking</li><li>Domain and configuration tools</li></ul></div><form class="form-card auth-card" method="post" action=""><?= csrf_input() ?><h2>Create your account</h2><p class="muted">All fields are required.</p>
<?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= SecurityUtils::escape($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<label for="full_name">Full name</label><input id="full_name" name="full_name" autocomplete="name" maxlength="120" required value="<?= SecurityUtils::escape($name) ?>">
<label for="email">Email address</label><input id="email" type="email" name="email" autocomplete="email" maxlength="190" required value="<?= SecurityUtils::escape($email) ?>">
<label for="password">Password</label><input id="password" type="password" name="password" autocomplete="new-password" minlength="10" maxlength="200" required><span class="field-help">Use at least 10 characters.</span>
<label for="confirm_password">Confirm password</label><input id="confirm_password" type="password" name="confirm_password" autocomplete="new-password" minlength="10" maxlength="200" required>
<button class="button button-primary button-full" type="submit">Create account <span>→</span></button><p class="form-hint">New accounts have standard user access. An administrator role is assigned separately during local setup.</p><p class="auth-switch">Already registered? <a href="<?= SecurityUtils::escape(app_url('auth/login.php')) ?>">Log in</a></p></form></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
