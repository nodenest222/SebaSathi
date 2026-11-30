<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/bootstrap.php';
require_login();

$error = '';
$errorBn = '';
$notice = '';
$noticeBn = '';
$json = '';
$xml = '';
$serviceNameValue = '';
$reviewStatusValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $serviceNameValue = is_string($_POST['service_name'] ?? null) ? trim($_POST['service_name']) : '';
    $reviewStatusValue = is_string($_POST['review_status'] ?? null) ? trim($_POST['review_status']) : '';
    if (!verify_csrf_request()) {
        $error = 'Form expired. Refresh and retry.';
        $errorBn = 'ফর্মের মেয়াদ শেষ হয়েছে। পেজটি refresh করে আবার চেষ্টা করুন।';
    } else {
        $serviceName = SecurityUtils::cleanText($serviceNameValue, 80);
        $reviewStatus = SecurityUtils::cleanText($reviewStatusValue, 40);
        if ($serviceName === '' || $reviewStatus === '') {
            $error = 'Complete both fields.';
            $errorBn = 'দুটি ঘরই পূরণ করুন।';
        } else {
            $json = (string)json_encode(['service' => $serviceName, 'status' => $reviewStatus], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<serviceRequest><service>' . htmlspecialchars($serviceName, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</service><status>' . htmlspecialchars($reviewStatus, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</status></serviceRequest>';
            $notice = 'The sample service record is shown as JSON and XML.';
            $noticeBn = 'একই নিরাপদ নমুনাটি JSON ও XML—দুই format-এ দেখানো হয়েছে।';
            record_submission((int)current_user()['user_id'], 'json_xml', $serviceName, 'Displayed as JSON and XML.');
        }
    }
}

$pageTitle = 'JSON and XML';
require __DIR__.'/../includes/header.php';
?>
<div id="formats-lesson" data-advanced-content>
    <div class="advanced-toolbar"><span data-en="SUPPORT DESK DATA TOOLS" data-bn="সাপোর্ট ডেস্কের ডেটা টুল">SUPPORT DESK DATA TOOLS</span><button class="button button-quiet language-toggle" type="button" data-language-toggle data-language-scope="#formats-lesson" aria-pressed="false">বাংলায় দেখুন</button></div>
    <section class="page-heading"><p class="eyebrow" data-en="SERVICE DATA · JSON AND XML" data-bn="সার্ভিস ডেটা · JSON এবং XML">SERVICE DATA · JSON AND XML</p><h1 data-en="View a service record in two formats" data-bn="একটি সার্ভিস রেকর্ড দুই format-এ দেখুন">View a service record in two formats</h1><p data-en="Enter a safe sample service record and view its JSON and XML versions." data-bn="নিরাপদ নমুনা সার্ভিস রেকর্ড লিখে তার JSON ও XML সংস্করণ দেখুন।">Enter a safe sample service record and view its JSON and XML versions.</p></section>
    <?php if ($error): ?><div class="alert alert-error" role="alert" data-en="<?= SecurityUtils::escape($error) ?>" data-bn="<?= SecurityUtils::escape($errorBn) ?>"><?= SecurityUtils::escape($error) ?></div><?php elseif ($notice): ?><div class="alert alert-success" role="status" data-en="<?= SecurityUtils::escape($notice) ?>" data-bn="<?= SecurityUtils::escape($noticeBn) ?>"><?= SecurityUtils::escape($notice) ?></div><?php endif; ?>
    <form class="form-card narrow-form" method="post">
        <?= csrf_input() ?>
        <label for="service-name" data-en="Service name" data-bn="সার্ভিসের নাম">Service name</label>
        <input id="service-name" name="service_name" maxlength="80" required value="<?= SecurityUtils::escape($serviceNameValue) ?>">
        <label for="review-status" data-en="Request status" data-bn="অনুরোধের অবস্থা">Request status</label>
        <input id="review-status" name="review_status" maxlength="40" required value="<?= SecurityUtils::escape($reviewStatusValue) ?>">
        <button class="button button-primary" type="submit" data-en="View sample record" data-bn="নমুনা রেকর্ড দেখুন">View sample record</button>
    </form>
    <?php if ($json !== ''): ?><div class="two-columns"><section class="panel"><h2 data-en="JSON" data-bn="JSON">JSON</h2><pre><?= SecurityUtils::escape($json) ?></pre></section><section class="panel"><h2 data-en="XML" data-bn="XML">XML</h2><pre><?= SecurityUtils::escape($xml) ?></pre></section></div><?php endif; ?>
</div>
<script defer src="<?= SecurityUtils::escape(app_url('assets/js/advanced-translation.js')) ?>"></script>
<?php require __DIR__.'/../includes/footer.php'; ?>
