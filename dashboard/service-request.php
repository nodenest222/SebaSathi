<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/bootstrap.php';
require_login();

$departments = require __DIR__.'/../config/support-departments.php';
$error = '';
$submitted = false;
$departmentInput = $_POST['department'] ?? $_GET['department'] ?? 'account_login';
$selectedDepartment = is_string($departmentInput) && isset($departments[$departmentInput]) ? $departmentInput : 'account_login';
$supportAreaInput = $_POST['support_area'] ?? $_GET['support_area'] ?? array_key_first($departments[$selectedDepartment]['areas']);
$supportAreaBelongsToDepartment = is_string($supportAreaInput) && isset($departments[$selectedDepartment]['areas'][$supportAreaInput]);
$selectedSupportArea = $supportAreaBelongsToDepartment ? $supportAreaInput : array_key_first($departments[$selectedDepartment]['areas']);
$priorityInput = $_POST['priority'] ?? 'normal';
$selectedPriority = is_string($priorityInput) && in_array($priorityInput, ['low', 'normal', 'urgent'], true) ? $priorityInput : 'normal';
$detailsValue = is_string($_POST['details'] ?? null) ? trim($_POST['details']) : '';
$issueLocationValue = is_string($_POST['issue_location'] ?? null) ? trim($_POST['issue_location']) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_request()) {
        $error = 'Form expired. Refresh and try again.';
    } elseif (!$supportAreaBelongsToDepartment) {
        $error = 'Choose a support area offered by the selected department.';
    } else {
        $details = SecurityUtils::cleanText($detailsValue, 350);
        $issueLocation = SecurityUtils::cleanText($issueLocationValue, 160);
        if (mb_strlen($issueLocation, 'UTF-8') < 2) {
            $error = 'Tell us which device, account, website, or network is affected.';
        } elseif (mb_strlen($details, 'UTF-8') < 10) {
            $error = 'Please describe what you need in at least 10 characters.';
        } else {
            $departmentName = $departments[$selectedDepartment]['name'];
            $supportAreaName = $departments[$selectedDepartment]['areas'][$selectedSupportArea]['service'];
            $summary = 'Department: '.$departmentName.'; Support area: '.$supportAreaName.'; Priority: '.$selectedPriority.'; Issue location: '.$issueLocation.'; Details: '.$details;
            record_submission((int)current_user()['user_id'], 'incident_report', $summary, 'Request received. A team member reviews it when available.', $issueLocation);
            ActivityLog::record((int)current_user()['user_id'], 'service_requested', 'A SebaSathi support department request was submitted.');
            $submitted = true;
            $detailsValue = '';
            $issueLocationValue = '';
        }
    }
}

$pageTitle = 'Request support';
$activeNav = 'support';
require __DIR__.'/../includes/header.php';
?>
<section class="request-heading">
    <p class="eyebrow">সেবাসাথী · SERVICE CENTER</p>
    <h1>Choose the right support team.</h1>
    <p>Select one of the three departments, then choose the support area closest to your request. Submit each separate problem as its own request so you can track each solution independently from your dashboard.</p>
</section>

<?php if ($error): ?><div class="alert alert-error" role="alert"><?= SecurityUtils::escape($error) ?></div><?php endif; ?>
<?php if ($submitted): ?><div class="alert alert-success" role="status">Your request has been saved. You can check its status from your dashboard.</div><?php endif; ?>

<div class="request-layout">
    <form class="request-form-card" id="request-form" method="post">
        <?= csrf_input() ?>
        <div class="request-step-heading"><span>01</span><div><h2>Choose a department</h2><p>Each team handles a focused group of customer support requests.</p></div></div>
        <fieldset class="choice-fieldset">
            <legend class="visually-hidden">Support department</legend>
            <div class="service-choice-grid department-choice-grid">
                <?php $departmentNumber = 0; foreach ($departments as $departmentKey => $department): $departmentNumber++; ?>
                    <label class="service-choice department-choice">
                        <input type="radio" name="department" value="<?= SecurityUtils::escape($departmentKey) ?>" <?= $selectedDepartment === $departmentKey ? 'checked' : '' ?> required>
                        <span class="service-choice-copy"><b><?= SecurityUtils::escape($department['name']) ?></b><small><?= SecurityUtils::escape($department['summary']) ?></small></span>
                        <span class="service-choice-check" aria-hidden="true"><?= sprintf('%02d', $departmentNumber) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <div class="request-step-heading request-step-spaced"><span>02</span><div><h2>Choose a support area</h2><p>This helps route your request to the right specialist team.</p></div></div>
        <label class="request-details-label" for="support-area">Support area</label>
        <select id="support-area" name="support_area" required>
            <?php foreach ($departments as $departmentKey => $department): ?>
                <optgroup label="<?= SecurityUtils::escape($department['name']) ?>" data-department="<?= SecurityUtils::escape($departmentKey) ?>">
                    <?php foreach ($department['areas'] as $supportAreaKey => $supportArea): ?>
                        <option value="<?= SecurityUtils::escape($supportAreaKey) ?>" data-department="<?= SecurityUtils::escape($departmentKey) ?>" <?= $selectedSupportArea === $supportAreaKey ? 'selected' : '' ?>><?= SecurityUtils::escape($supportArea['service']) ?> — <?= SecurityUtils::escape($supportArea['description']) ?></option>
                    <?php endforeach; ?>
                </optgroup>
            <?php endforeach; ?>
        </select>

        <div class="request-step-heading request-step-spaced"><span>03</span><div><h2>Set a priority</h2><p>Choose how soon you need a response.</p></div></div>
        <fieldset class="choice-fieldset">
            <legend class="visually-hidden">Request priority</legend>
            <div class="priority-choice-row">
                <?php foreach (['normal' => 'Normal', 'urgent' => 'Urgent', 'low' => 'Low'] as $value => $label): ?>
                    <label class="priority-choice priority-<?= SecurityUtils::escape($value) ?>">
                        <input type="radio" name="priority" value="<?= SecurityUtils::escape($value) ?>" <?= $selectedPriority === $value ? 'checked' : '' ?>>
                        <span><?= SecurityUtils::escape($label) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <div class="request-step-heading request-step-spaced"><span>04</span><div><h2>Where did the problem happen?</h2><p>Name the affected device, account, website, app, or network.</p></div></div>
        <label class="request-details-label" for="issue-location">Affected area</label>
        <input id="issue-location" name="issue_location" maxlength="160" minlength="2" required placeholder="e.g., office Wi-Fi, work laptop, or customer portal" value="<?= SecurityUtils::escape($issueLocationValue) ?>">
        <p class="field-help">A service or device name is enough; do not enter a home address or passwords.</p>
        <div class="request-step-heading request-step-spaced"><span>05</span><div><h2>Describe the request</h2><p>A short explanation helps the team review it.</p></div></div>
        <label class="request-details-label" for="details">What do you need help with?</label>
        <textarea id="details" name="details" maxlength="350" minlength="10" required placeholder="Describe the issue or the support you need."><?= SecurityUtils::escape($detailsValue) ?></textarea>
        <p class="field-help">Please do not include passwords, private keys, or one-time login codes.</p>
        <button class="button button-primary request-submit" type="submit">Submit request <span aria-hidden="true">→</span></button>
    </form>

    <aside class="request-side-column">
        <section class="request-progress-card" aria-labelledby="request-progress-title">
            <p class="eyebrow">WHAT HAPPENS NEXT</p>
            <h2 id="request-progress-title">A clear path to support</h2>
            <ol class="request-progress-list">
                <li><span>1</span><div><b>You send a request</b><p>Choose a support department and the service you need.</p></div></li>
                <li><span>2</span><div><b>The team reviews it</b><p>Requests are reviewed when a team member is available.</p></div></li>
                <li><span>3</span><div><b>You follow its status</b><p>See updates in your account dashboard.</p></div></li>
            </ol>
            <p class="request-availability"><span aria-hidden="true"></span> Requests can be sent anytime; replies depend on team availability.</p>
        </section>

        <section class="quick-assistant" data-quick-assistant data-request-url="<?= SecurityUtils::escape(app_url('dashboard/service-request.php')) ?>" data-dashboard-url="<?= SecurityUtils::escape(app_url('auth/login.php')) ?>" data-course-url="<?= SecurityUtils::escape(app_url('public/digital-safety.php#free-course')) ?>" aria-labelledby="assistant-title">
            <div class="assistant-heading"><span class="assistant-mark" aria-hidden="true">স</span><div><h2 id="assistant-title">Quick help assistant</h2><p>Automated guide · no live agent</p></div></div>
            <p class="assistant-intro">Choose a question for a quick answer. The assistant guides you to the right service or self-service page.</p>
            <div class="assistant-prompts" role="group" aria-label="Common questions">
                <button type="button" data-intent="account">Login or account access</button>
                <button type="button" data-intent="password">Forgot password</button>
                <button type="button" data-intent="progress">Reset or missing course progress</button>
                <button type="button" data-intent="technical">Website or technical problem</button>
                <button type="button" data-intent="status">Track my requests</button>
            </div>
            <p class="assistant-answer" data-assistant-answer role="status" aria-live="polite">Choose a question for the right support path or a quick self-service link.</p>
            <a class="assistant-action" data-assistant-action href="#request-form" hidden>Choose this department <span aria-hidden="true">→</span></a>
        </section>
    </aside>
</div>
<script defer src="<?= SecurityUtils::escape(app_url('assets/js/request-departments.js')) ?>"></script>
<script defer src="<?= SecurityUtils::escape(app_url('assets/js/quick-assistant.js')) ?>"></script>
<?php require __DIR__.'/../includes/footer.php'; ?>
