<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
$db = Database::getInstance()->connection();
$userId = (int) current_user()['user_id'];
$supportDepartments = require __DIR__ . '/../config/support-departments.php';
$stats = [
    'open' => (int) $db->query("SELECT COUNT(*) FROM demo_submissions WHERE user_id={$userId} AND review_status IN ('new','reviewed')")->fetchColumn(),
    'closed' => (int) $db->query("SELECT COUNT(*) FROM demo_submissions WHERE user_id={$userId} AND review_status='closed'")->fetchColumn(),
];
$stmt = $db->prepare('SELECT submission_id,module_key,input_summary,issue_location,result_summary,review_status,created_at FROM demo_submissions WHERE user_id=? ORDER BY created_at DESC');
$stmt->execute([$userId]);
$tickets = $stmt->fetchAll();
$complaintStmt = $db->prepare('SELECT message_id,department_key,subject,message_status,created_at FROM contact_messages WHERE user_id=? ORDER BY created_at DESC');
$complaintStmt->execute([$userId]);
$complaints = $complaintStmt->fetchAll();
$openComplaints = count(array_filter($complaints, static fn(array $complaint): bool => in_array($complaint['message_status'], ['new', 'reviewed'], true)));
$pageTitle = 'My support'; $activeNav = 'dashboard'; require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading"><p class="eyebrow">সেবাসাথী · CUSTOMER SUPPORT</p><h1>My support dashboard</h1><p>Submit each problem as a separate request, then follow every team’s status and latest update here.</p></section>
<section class="stat-grid"><article class="stat-card"><span>Open requests</span><b><?= $stats['open'] ?></b></article><article class="stat-card"><span>Resolved requests</span><b><?= $stats['closed'] ?></b></article><article class="stat-card"><span>Total requests</span><b><?= count($tickets) ?></b></article><article class="stat-card"><span>Open complaints</span><b><?= $openComplaints ?></b></article></section>
<section class="section-block"><div class="section-title"><div><p class="eyebrow">YOUR REQUESTS</p><h2>All support requests</h2></div><a class="button button-primary" href="<?= SecurityUtils::escape(app_url('dashboard/service-request.php')) ?>">Request a service</a></div>
<div class="support-ticket-list">
<?php foreach ($tickets as $ticket): $progress = support_ticket_progress((string)$ticket['review_status']); ?>
    <article class="support-ticket-card">
        <div class="support-ticket-head"><div><p class="ticket-kicker">TICKET #<?= (int)$ticket['submission_id'] ?> · <?= SecurityUtils::escape((string)$ticket['created_at']) ?></p><h3><?= SecurityUtils::escape(support_department_label($ticket)) ?></h3></div><span class="ticket-status-pill status-<?= SecurityUtils::escape((string)$ticket['review_status']) ?>"><?= SecurityUtils::escape($progress['label']) ?></span></div>
        <div class="ticket-issue-grid"><div><span>Problem reported</span><p><?= SecurityUtils::escape(support_ticket_details($ticket)) ?></p></div><div><span>Where it happened</span><p><?= SecurityUtils::escape((string)($ticket['issue_location'] ?: 'Not provided')) ?></p></div></div>
        <div class="ticket-tracker" aria-label="Support progress: stage <?= (int)$progress['stage'] ?> of 3, <?= SecurityUtils::escape($progress['label']) ?>">
            <div class="ticket-tracker-heading"><b>Support progress</b><span>Stage <?= (int)$progress['stage'] ?> of 3 · <?= SecurityUtils::escape($progress['label']) ?></span></div>
            <ol class="ticket-progress-steps">
                <?php foreach (['Request received', 'Team reviewing', 'Resolved'] as $stepIndex => $stepLabel): $stepNumber = $stepIndex + 1; $stepClass = $progress['stage'] === 3 || $stepNumber < $progress['stage'] ? 'is-complete' : ($stepNumber === $progress['stage'] ? 'is-current' : 'is-upcoming'); ?>
                    <li class="<?= $stepClass ?>" <?= $stepClass === 'is-current' ? 'aria-current="step"' : '' ?>><span><?= $stepNumber ?></span><b><?= $stepLabel ?></b></li>
                <?php endforeach; ?>
            </ol>
            <p class="ticket-latest-update"><b>Latest update:</b> <?= SecurityUtils::escape((string)$ticket['result_summary']) ?></p>
        </div>
        <a class="text-link ticket-detail-link" href="<?= SecurityUtils::escape(app_url('dashboard/ticket.php?id='.(int)$ticket['submission_id'])) ?>">Open ticket details <span aria-hidden="true">→</span></a>
    </article>
<?php endforeach; ?>
<?php if (!$tickets): ?><p class="empty-ticket-state">No requests yet. Choose a service to get started.</p><?php endif; ?>
</div></section>
<section class="section-block"><div class="section-title"><div><p class="eyebrow">COMPLAINT TRACKING</p><h2>Your complaints</h2></div><a class="button button-quiet" href="<?= SecurityUtils::escape(app_url('public/contact.php')) ?>">Submit a complaint</a></div>
<div class="table-wrap"><table><thead><tr><th>Complaint</th><th>Department</th><th>Status</th><th>Submitted</th><th></th></tr></thead><tbody>
<?php foreach ($complaints as $complaint): ?><tr><td><?= SecurityUtils::escape($complaint['subject']) ?></td><td><?= SecurityUtils::escape(support_department_name($supportDepartments,(string)$complaint['department_key'])) ?></td><td><?= SecurityUtils::escape(ucfirst((string)$complaint['message_status'])) ?></td><td><?= SecurityUtils::escape((string)$complaint['created_at']) ?></td><td><a class="text-link" href="<?= SecurityUtils::escape(app_url('dashboard/complaint.php?id='.(int)$complaint['message_id'])) ?>">Track complaint</a></td></tr><?php endforeach; ?>
<?php if (!$complaints): ?><tr><td colspan="5">No complaints submitted from this account yet.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
