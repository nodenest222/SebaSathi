<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Contact সেবাসাথী'; $activeNav = 'contact'; $errors = [];
$supportDepartments = require __DIR__ . '/../config/support-departments.php';
$values = ['name'=>'','email'=>'','department'=>'cybersecurity','subject'=>'','message'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $_) { $values[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : ''; }
    if (!verify_csrf_request()) $errors[] = 'The form expired. Refresh the page and try again.';
    if (mb_strlen($values['name']) < 2 || mb_strlen($values['name']) > 120) $errors[] = 'Enter a name between 2 and 120 characters.';
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!isset($supportDepartments[$values['department']])) $errors[] = 'Choose a valid support department.';
    if (mb_strlen($values['subject']) < 3 || mb_strlen($values['subject']) > 160) $errors[] = 'Enter a subject between 3 and 160 characters.';
    if (mb_strlen($values['message']) < 10 || mb_strlen($values['message']) > 3000) $errors[] = 'Enter a message between 10 and 3,000 characters.';
    if (!$errors) {
        try {
            ContactMessage::create(current_user()['user_id'] ?? null, $values['name'], $values['email'], $values['department'], $values['subject'], $values['message']);
            set_flash('success', current_user() ? 'Your complaint was saved. Track its review from your dashboard.' : 'Your message was saved for the সেবাসাথী support team.');
            header('Location: ' . app_url('public/contact.php')); exit;
        } catch (Throwable $e) {
            error_log('সেবাসাথী contact save failed: ' . $e->getMessage());
            $errors[] = 'The message could not be saved right now. Check that the সেবাসাথী database is installed.';
        }
    }
}
require __DIR__ . '/../includes/header.php';
?>
<section class="page-hero"><p class="eyebrow">CONTACT SUPPORT</p><h1>Submit a complaint<br><span>or request assistance.</span></h1><p>Choose the relevant support department. Sign in before submitting to track your complaint from the dashboard.</p></section>
<section class="form-layout"><div class="form-aside"><h2>How can we help?</h2><p>Send your complaint to the relevant support department. Guest messages can be reviewed, but only signed-in customers can track them on the dashboard.</p><div class="mini-fact"><span>HOTLINE</span><b><a href="tel:+96582522">+96582522</a></b></div><div class="mini-fact"><span>SUPPORT EMAIL · SAMPLE</span><b><a href="mailto:support@sebasathi.example">support@sebasathi.example</a></b></div><div class="mini-fact"><span>OFFICE ADDRESS · SAMPLE</span><b>Dhaka, Bangladesh</b><small>Sample location</small></div><div class="mini-fact"><span>RESPONSE CHANNEL</span><b>Support review queue</b></div></div><form id="complaint-form" class="form-card" method="post" action=""><?= csrf_input() ?>
<?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= SecurityUtils::escape($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<label for="name">Your name</label><input id="name" name="name" autocomplete="name" maxlength="120" required value="<?= SecurityUtils::escape($values['name']) ?>">
<label for="email">Email address</label><input id="email" type="email" name="email" autocomplete="email" maxlength="190" required value="<?= SecurityUtils::escape($values['email']) ?>">
<label for="department">Support department</label><select id="department" name="department" required><?php foreach ($supportDepartments as $departmentKey => $department): ?><option value="<?= SecurityUtils::escape($departmentKey) ?>" <?= $values['department'] === $departmentKey ? 'selected' : '' ?>><?= SecurityUtils::escape($department['name']) ?></option><?php endforeach; ?></select>
<label for="subject">Subject</label><input id="subject" name="subject" maxlength="160" required value="<?= SecurityUtils::escape($values['subject']) ?>">
<label for="message">Message</label><textarea id="message" name="message" rows="5" maxlength="3000" required><?= SecurityUtils::escape($values['message']) ?></textarea>
<button class="button button-primary" type="submit">Save message <span>→</span></button><p class="form-hint">Please do not include passwords or other sensitive information.</p></form></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
