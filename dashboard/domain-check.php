<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/bootstrap.php';
require_login();
$error=''; $result=null;
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!verify_csrf_request()) $error='Form expired. Refresh and try again.';
    else {
        $domain=strtolower(trim((string)($_POST['domain']??'')));
        $domain=preg_replace('/\.$/','',$domain)??$domain;
        if(strlen($domain)>253 || !filter_var($domain,FILTER_VALIDATE_DOMAIN,FILTER_FLAG_HOSTNAME)) $error='Enter a valid domain name without a path, such as example.com.';
        else {
            $records=[];
            foreach(['A'=>DNS_A,'AAAA'=>DNS_AAAA,'MX'=>DNS_MX] as $type=>$flag){
                $rows=@dns_get_record($domain,$flag);
                $records[$type]=is_array($rows)?$rows:[];
            }
            $result=['domain'=>$domain,'records'=>$records];
            $summary=[];
            foreach($records as $type=>$rows) $summary[]=$type.': '.count($rows);
            record_submission((int)current_user()['user_id'],'domain_check',$domain,'DNS results: '.implode(', ',$summary).'. This is DNS information only; no port or vulnerability scan was run.');
            ActivityLog::record((int)current_user()['user_id'],'domain_checked','A read-only DNS information check was requested.');
        }
    }
}
$pageTitle='Domain security check'; $activeNav=''; require __DIR__.'/../includes/header.php'; ?>
<section class="page-heading"><p class="eyebrow">DOMAIN SECURITY SERVICE · DNS</p><h1>Check domain DNS information</h1><p>Look up public A, AAAA and MX records. This performs a DNS lookup only; সেবাসাথী does not scan ports, test vulnerabilities or change the domain.</p></section>
<?php if($error): ?><div class="alert alert-error"><?= SecurityUtils::escape($error) ?></div><?php endif; ?>
<form class="form-card narrow-form" method="post"><?= csrf_input() ?><label for="domain">Domain name</label><input id="domain" name="domain" maxlength="253" required placeholder="example.com"><button class="button button-primary">Check DNS records</button></form>
<?php if($result): ?><section class="panel result-panel"><p class="eyebrow">DNS INFORMATION · <?= SecurityUtils::escape($result['domain']) ?></p><?php foreach($result['records'] as $type=>$rows): ?><h2><?= SecurityUtils::escape($type) ?> records (<?= count($rows) ?>)</h2><?php if(!$rows): ?><p>No <?= SecurityUtils::escape($type) ?> records were returned.</p><?php else: ?><ul><?php foreach($rows as $row): ?><li><?= SecurityUtils::escape((string)($row['ip']??$row['ipv6']??$row['target']??'Record found')) ?><?= isset($row['pri'])?' · priority '.(int)$row['pri']:'' ?></li><?php endforeach; ?></ul><?php endif; ?><?php endforeach; ?><p class="field-help">These results are DNS data, not a security certification.</p></section><?php endif; ?>
<?php require __DIR__.'/../includes/footer.php'; ?>
