<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$messageId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = Database::getInstance()->connection()->prepare('SELECT message_id,department_key,sender_name,sender_email,subject,message_body,message_status,created_at FROM contact_messages WHERE message_id=? AND user_id=? LIMIT 1');
$stmt->execute([(int)($messageId ?: 0), (int)current_user()['user_id']]);
$complaint = $stmt->fetch();
$supportDepartments = require __DIR__ . '/../config/support-departments.php';
if (!$complaint) http_response_code(404);
$pageTitle = $complaint ? 'Complaint tracking' : 'Complaint not found';
$activeNav = 'dashboard';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading"><p class="eyebrow">সেবাসাথী · COMPLAINT TRACKING</p><h1><?= $complaint ? 'Complaint #'.(int)$complaint['message_id'] : 'Complaint not found' ?></h1></section>
<?php if ($complaint): ?>
<section class="panel">
    <p><strong>Department:</strong> <?= SecurityUtils::escape(support_department_name($supportDepartments,(string)$complaint['department_key'])) ?></p>
    <p><strong>Status:</strong> <?= SecurityUtils::escape(ucfirst((string)$complaint['message_status'])) ?></p>
    <p><strong>Submitted:</strong> <?= SecurityUtils::escape((string)$complaint['created_at']) ?></p>
    <p><strong>Subject:</strong> <?= SecurityUtils::escape((string)$complaint['subject']) ?></p>
    <p><strong>Complaint:</strong><br><?= nl2br(SecurityUtils::escape((string)$complaint['message_body'])) ?></p>
    <a class="button button-quiet" href="<?= SecurityUtils::escape(app_url('dashboard/index.php')) ?>">Back to dashboard</a>
</section>
<?php else: ?><p>This complaint is unavailable or does not belong to your account.</p><?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
