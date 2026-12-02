<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$ticketId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = Database::getInstance()->connection()->prepare('SELECT submission_id,module_key,input_summary,issue_location,result_summary,review_status,created_at FROM demo_submissions WHERE submission_id=? AND user_id=? LIMIT 1');
$stmt->execute([(int)($ticketId ?: 0), (int)current_user()['user_id']]);
$ticket = $stmt->fetch();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'reopen') {
    if (!verify_csrf_request()) {
        set_flash('error', 'The form expired. Refresh and try again.');
    } elseif (!$ticket || $ticket['review_status'] !== 'closed') {
        set_flash('error', 'Only a resolved request can be reopened.');
    } else {
        $reopen = Database::getInstance()->connection()->prepare("UPDATE demo_submissions SET review_status='new',reviewed_by=NULL,reviewed_at=NULL,result_summary='The customer reopened this request. The team will review it again.' WHERE submission_id=? AND user_id=? AND review_status='closed'");
        $reopen->execute([(int)$ticket['submission_id'], (int)current_user()['user_id']]);
        if ($reopen->rowCount() === 1) {
            ActivityLog::record((int)current_user()['user_id'], 'ticket_reopened', 'A customer reopened a resolved support request.');
            set_flash('success', 'Your request has been reopened for the support team.');
        } else {
            set_flash('error', 'This request could not be reopened. Refresh the page and try again.');
        }
    }
    header('Location: ' . app_url('dashboard/ticket.php?id=' . (int)($ticketId ?: 0)));
    exit;
}
$progress = $ticket ? support_ticket_progress((string)$ticket['review_status']) : null;
if (!$ticket) { http_response_code(404); }
$pageTitle = $ticket ? 'Support request details' : 'Request not found';
$activeNav = 'dashboard';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading"><p class="eyebrow">সেবাসাথী · MY REQUESTS</p><h1><?= $ticket ? 'Request #'.(int)$ticket['submission_id'] : 'Request not found' ?></h1></section>
<?php if ($ticket): ?>
<section class="panel ticket-detail-panel">
    <div class="ticket-detail-heading"><div><p class="eyebrow">CURRENT STATUS</p><h2><?= SecurityUtils::escape($progress['label']) ?></h2></div><span class="ticket-status-pill status-<?= SecurityUtils::escape((string)$ticket['review_status']) ?>">Stage <?= (int)$progress['stage'] ?> of 3</span></div>
    <div class="ticket-tracker ticket-detail-tracker" aria-label="Support progress: stage <?= (int)$progress['stage'] ?> of 3, <?= SecurityUtils::escape($progress['label']) ?>">
        <ol class="ticket-progress-steps">
            <?php foreach (['Request received', 'Team reviewing', 'Resolved'] as $stepIndex => $stepLabel): $stepNumber = $stepIndex + 1; $stepClass = $progress['stage'] === 3 || $stepNumber < $progress['stage'] ? 'is-complete' : ($stepNumber === $progress['stage'] ? 'is-current' : 'is-upcoming'); ?>
                <li class="<?= $stepClass ?>" <?= $stepClass === 'is-current' ? 'aria-current="step"' : '' ?>><span><?= $stepNumber ?></span><b><?= $stepLabel ?></b></li>
            <?php endforeach; ?>
        </ol>
        <p class="ticket-latest-update"><b>Latest update from the support team:</b> <?= SecurityUtils::escape((string)$ticket['result_summary']) ?></p>
        <?php if ($ticket['review_status'] === 'closed'): ?><form method="post" class="ticket-reopen-form"><?= csrf_input() ?><input type="hidden" name="action" value="reopen"><button class="button button-quiet" type="submit">Reopen this request</button><p class="field-help">Use this if the problem is still happening or was not fully resolved.</p></form><?php endif; ?>
    </div>
    <div class="ticket-detail-grid">
        <p><strong>Department / support area</strong><span><?= SecurityUtils::escape(support_department_label($ticket)) ?></span></p>
        <p><strong>Where it happened</strong><span><?= SecurityUtils::escape((string)($ticket['issue_location'] ?: 'Not provided')) ?></span></p>
        <p><strong>Priority</strong><span><?= SecurityUtils::escape(support_ticket_priority($ticket)) ?></span></p>
        <p><strong>Problem reported</strong><span><?= SecurityUtils::escape(support_ticket_details($ticket)) ?></span></p>
        <p><strong>Submitted</strong><span><?= SecurityUtils::escape((string)$ticket['created_at']) ?></span></p>
    </div>
    <a class="button button-quiet" href="<?= SecurityUtils::escape(app_url('dashboard/index.php')) ?>">Back to my requests</a>
</section>
<?php else: ?><p>This request is unavailable or does not belong to your account.</p><?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
