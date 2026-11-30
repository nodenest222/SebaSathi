<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/bootstrap.php';
require_login();

$error = '';
$errorBn = '';
$escaped = '';
$saved = false;
$sampleValue = is_string($_POST['sample'] ?? null) ? trim($_POST['sample']) : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_request()) {
        $error = 'Form expired. Refresh and retry.';
        $errorBn = 'ফর্মের মেয়াদ শেষ হয়েছে। পেজটি refresh করে আবার চেষ্টা করুন।';
    } else {
        $sample = SecurityUtils::cleanText($sampleValue, 200);
        if ($sample === '') {
            $error = 'Enter a harmless text sample.';
            $errorBn = 'নিরাপদ একটি নমুনা লেখা দিন।';
        } else {
            $escaped = SecurityUtils::escape($sample);
            record_submission((int)current_user()['user_id'], 'sql_xss_lab', $sample, 'Stored using a prepared statement and displayed with HTML escaping.');
            ActivityLog::record((int)current_user()['user_id'], 'safe_input_lab', 'A safe input-handling example was submitted.');
            $saved = true;
        }
    }
}

$pageTitle = 'Safe SQLi and XSS lab';
require __DIR__.'/../includes/header.php';
?>
<div id="safe-input-lesson" data-advanced-content>
    <div class="advanced-toolbar"><span data-en="ADVANCED WEB FOUNDATIONS" data-bn="উন্নত ওয়েব ভিত্তি">ADVANCED WEB FOUNDATIONS</span><button class="button button-quiet language-toggle" type="button" data-language-toggle data-language-scope="#safe-input-lesson" aria-pressed="false">বাংলায় দেখুন</button></div>
    <section class="page-heading"><p class="eyebrow" data-en="SAFE PRACTICE · INPUT HANDLING" data-bn="নিরাপদ অনুশীলন · input handling">SAFE PRACTICE · INPUT HANDLING</p><h1 data-en="SQL injection and XSS prevention" data-bn="SQL injection ও XSS প্রতিরোধ">SQL injection and XSS prevention</h1><p data-en="This lab never executes SQL from your text. It stores a short sample with a prepared statement and displays it with HTML escaping." data-bn="এই lab আপনার লেখা দিয়ে SQL চালায় না। Prepared statement দিয়ে নমুনাটি সংরক্ষণ করে এবং HTML escaping করে দেখায়।">This lab never executes SQL from your text. It stores a short sample with a prepared statement and displays it with HTML escaping.</p></section>
    <div class="alert alert-info"><b data-en="What to notice:" data-bn="যা লক্ষ্য করবেন:">What to notice:</b> <span data-en="Prepared statements keep data separate from SQL commands; output escaping prevents text from being treated as HTML." data-bn="Prepared statement data-কে SQL command থেকে আলাদা রাখে; output escaping লেখাকে HTML হিসেবে চালানো ঠেকায়।">Prepared statements keep data separate from SQL commands; output escaping prevents text from being treated as HTML.</span></div>
    <?php if ($error): ?><div class="alert alert-error" role="alert" data-en="<?= SecurityUtils::escape($error) ?>" data-bn="<?= SecurityUtils::escape($errorBn) ?>"><?= SecurityUtils::escape($error) ?></div><?php endif; ?>
    <form class="form-card narrow-form" method="post">
        <?= csrf_input() ?>
        <label for="sample" data-en="Harmless text sample" data-bn="নিরাপদ লেখার নমুনা">Harmless text sample</label>
        <textarea id="sample" name="sample" maxlength="200" required placeholder="Type text to see safe output handling"><?= SecurityUtils::escape($sampleValue) ?></textarea>
        <button class="button button-primary" type="submit" data-en="Store safe sample" data-bn="নিরাপদ নমুনা সংরক্ষণ করুন">Store safe sample</button>
    </form>
    <?php if ($saved): ?><section class="panel result-panel"><h2 data-en="Escaped output preview" data-bn="Escaped output-এর preview">Escaped output preview</h2><p><?= $escaped ?></p><p class="field-help" data-en="Saved only to this local project database as a demo record." data-bn="Demo record হিসেবে শুধু এই local project database-এ রাখা হয়েছে।">Saved only to this local project database as a demo record.</p></section><?php endif; ?>
</div>
<script defer src="<?= SecurityUtils::escape(app_url('assets/js/advanced-translation.js')) ?>"></script>
<?php require __DIR__.'/../includes/footer.php'; ?>
