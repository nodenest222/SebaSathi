<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/bootstrap.php';
$pageTitle = 'DNS and HTTP/HTTPS';
require __DIR__.'/../includes/header.php';
?>
<div id="dns-lesson" data-advanced-content>
    <div class="advanced-toolbar"><span data-en="ADVANCED WEB FOUNDATIONS" data-bn="উন্নত ওয়েব ভিত্তি">ADVANCED WEB FOUNDATIONS</span><button class="button button-quiet language-toggle" type="button" data-language-toggle data-language-scope="#dns-lesson" aria-pressed="false">বাংলায় দেখুন</button></div>
    <section class="page-heading"><p class="eyebrow" data-en="WEB FOUNDATIONS · DNS AND HTTP/HTTPS" data-bn="ওয়েব ভিত্তি · DNS এবং HTTP/HTTPS">WEB FOUNDATIONS · DNS AND HTTP/HTTPS</p><h1 data-en="DNS and HTTP/HTTPS" data-bn="DNS এবং HTTP/HTTPS">DNS and HTTP/HTTPS</h1><p data-en="Follow a safe path from a domain name to a web page." data-bn="একটি ডোমেইন নাম থেকে ওয়েব পেজে যাওয়ার নিরাপদ ধাপগুলো দেখুন।">Follow a safe path from a domain name to a web page.</p></section>
    <div class="flow-grid">
        <article class="panel"><span class="step-number">01</span><h2 data-en="DNS lookup" data-bn="DNS অনুসন্ধান">DNS lookup</h2><p data-en="DNS helps a browser find the IP address associated with a domain name." data-bn="DNS ব্রাউজারকে ডোমেইন নামের সঙ্গে যুক্ত IP address খুঁজে পেতে সাহায্য করে।">DNS helps a browser find the IP address associated with a domain name.</p></article>
        <article class="panel"><span class="step-number">02</span><h2 data-en="HTTP request" data-bn="HTTP অনুরোধ">HTTP request</h2><p data-en="The browser asks a web server for a resource using methods such as GET or POST." data-bn="ব্রাউজার GET বা POST-এর মতো method ব্যবহার করে web server-এর কাছে resource চায়।">The browser asks a web server for a resource using methods such as GET or POST.</p></article>
        <article class="panel"><span class="step-number">03</span><h2 data-en="HTTPS response" data-bn="HTTPS উত্তর">HTTPS response</h2><p data-en="HTTPS protects data in transit with TLS. The server returns a status and content." data-bn="HTTPS, TLS দিয়ে চলাচলের সময় data সুরক্ষিত রাখে। Server status ও content ফেরত দেয়।">HTTPS protects data in transit with TLS. The server returns a status and content.</p></article>
    </div>
    <section class="panel section-block"><h2 data-en="SebaSathi local setup" data-bn="সেবাসাথীর স্থানীয় সেটআপ">SebaSathi local setup</h2><p data-en="This page explains the concepts only. The local Apache and PHP demo does not contact an external target." data-bn="এই পেজে শুধু ধারণাগুলো ব্যাখ্যা করা হয়েছে। Local Apache ও PHP demo কোনো বাইরের target-এ যোগাযোগ করে না।">This page explains the concepts only. The local Apache and PHP demo does not contact an external target.</p></section>
</div>
<script defer src="<?= SecurityUtils::escape(app_url('assets/js/advanced-translation.js')) ?>"></script>
<?php require __DIR__.'/../includes/footer.php'; ?>
