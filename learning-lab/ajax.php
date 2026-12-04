<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/bootstrap.php';
require_login();
$pageTitle = 'AJAX demo';
require __DIR__.'/../includes/header.php';
?>
<div id="ajax-lesson" data-advanced-content>
    <div class="advanced-toolbar"><span data-en="ADVANCED WEB FOUNDATIONS" data-bn="উন্নত ওয়েব ভিত্তি">ADVANCED WEB FOUNDATIONS</span><button class="button button-quiet language-toggle" type="button" data-language-toggle data-language-scope="#ajax-lesson" aria-pressed="false">বাংলায় দেখুন</button></div>
    <section class="page-heading"><p class="eyebrow" data-en="JQUERY AJAX · ASYNCHRONOUS REQUESTS" data-bn="jQuery AJAX · অ্যাসিঙ্ক্রোনাস অনুরোধ">JQUERY AJAX · ASYNCHRONOUS REQUESTS</p><h1 data-en="Load information without a page refresh" data-bn="পেজ refresh না করে তথ্য আনুন">Load information without a page refresh</h1><p data-en="jQuery AJAX requests a same-origin learning note and updates this part of the page." data-bn="jQuery AJAX একই site থেকে একটি learning note আনে এবং পেজের এই অংশটি update করে।">jQuery AJAX requests a same-origin learning note and updates this part of the page.</p></section>
    <section class="panel narrow-form"><button class="button button-primary" id="load-demo" data-endpoint="<?= SecurityUtils::escape(app_url('api/learning-note.php')) ?>" type="button" data-en="Load local learning note" data-bn="স্থানীয় learning note আনুন">Load local learning note</button><p id="ajax-output" role="status" aria-live="polite" data-en="Nothing loaded yet." data-bn="এখনও কিছু আনা হয়নি।">Nothing loaded yet.</p></section>
</div>
<script defer src="<?= SecurityUtils::escape(app_url('assets/js/vendor/jquery.min.js')) ?>"></script>
<script defer src="<?= SecurityUtils::escape(app_url('assets/js/ajax-demo.js')) ?>"></script>
<script defer src="<?= SecurityUtils::escape(app_url('assets/js/advanced-translation.js')) ?>"></script>
<?php require __DIR__.'/../includes/footer.php'; ?>
