<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'IT and Customer Support Services';
$activeNav = 'home';
$departments = require __DIR__ . '/../config/support-departments.php';
require __DIR__ . '/../includes/header.php';
?>
<section class="hero">
    <div class="hero-copy">
        <p class="eyebrow"><span class="status-dot"></span> Customer support · সেবাসাথী</p>
        <h1>Your IT support<br><span>one trusted partner.</span></h1>
        <p class="hero-lede">Get help with IT issues and cybersecurity concerns. Request support and track updates from your dashboard.</p>
        <div class="hero-actions"><a class="button button-primary" href="<?= SecurityUtils::escape(app_url('public/solutions.php')) ?>">View our services <span aria-hidden="true">→</span></a><a class="button button-quiet" href="<?= SecurityUtils::escape(app_url('public/digital-safety.php#free-course')) ?>">Start the free course</a><a class="button button-quiet" href="<?= SecurityUtils::escape(app_url('dashboard/service-request.php')) ?>">Report an issue</a></div>
        <div class="hero-meta"><span>Incident reporting</span><span>Support dashboard</span><span>Security service requests</span></div>
    </div>
    <div class="hero-visual" role="img" aria-label="Original digital safety shield and network emblem in Bangladesh-inspired green and red">
        <span class="hero-visual-kicker">সেবাসাথী · DIGITAL SAFETY</span>
        <span class="hero-orbit hero-orbit-one" aria-hidden="true"></span><span class="hero-orbit hero-orbit-two" aria-hidden="true"></span>
        <svg class="home-security-emblem" viewBox="0 0 320 320" aria-hidden="true" focusable="false">
            <defs><linearGradient id="homeShieldGreen" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#007b5b"/><stop offset="1" stop-color="#004b37"/></linearGradient></defs>
            <circle cx="160" cy="154" r="143" fill="#ffffff10" stroke="#78ad91" stroke-width="1.5"/>
            <path d="M160 26 265 66v76c0 65-37 116-105 151-68-35-105-86-105-151V66z" fill="#f6fbf7" stroke="#f42a41" stroke-width="6"/>
            <path d="M160 48 243 80v62c0 53-29 95-83 126-54-31-83-73-83-126V80z" fill="url(#homeShieldGreen)"/>
            <path d="M110 132h34m32 0h34M125 191h25m20 0h25M160 82v22m0 130v23" fill="none" stroke="#d7efe1" stroke-width="3" stroke-linecap="round"/>
            <circle cx="110" cy="132" r="6" fill="#f42a41"/><circle cx="210" cy="132" r="6" fill="#f42a41"/>
            <circle cx="125" cy="191" r="5" fill="#f6fbf7"/><circle cx="195" cy="191" r="5" fill="#f6fbf7"/>
            <path d="M142 147v-9a18 18 0 0 1 36 0v9" fill="none" stroke="#fff" stroke-width="8" stroke-linecap="round"/>
            <rect x="130" y="145" width="60" height="51" rx="11" fill="#fff"/>
            <circle cx="160" cy="166" r="6" fill="#f42a41"/><path d="M160 171v9" stroke="#f42a41" stroke-width="4" stroke-linecap="round"/>
            <circle cx="160" cy="218" r="5" fill="#f42a41"/>
        </svg>
        <div class="home-emblem-caption"><b>CYBER &amp; CUSTOMER SUPPORT</b><span>GUIDANCE · REPORTING · FOLLOW-UP</span></div>
        <div class="visual-chip chip-a"><span class="chip-dot teal"></span> Network guidance <b>SAFETY TIPS</b></div>
        <div class="visual-chip chip-b"><span class="chip-dot violet"></span> Account safety <b>QUICK GUIDE</b></div>
        <div class="visual-chip chip-c"><span class="chip-dot amber"></span> Support desk <b>REPORT AN ISSUE</b></div>
    </div>
</section>
<section class="section-block">
    <div class="section-heading"><div><p class="eyebrow">সেবাসাথী services</p><h2>Support, organized in one place.</h2></div><p>Choose a service and follow your request through the customer dashboard.</p></div>
    <div class="feature-grid">
        <?php $departmentNumber = 0; foreach ($departments as $department): $departmentNumber++; ?>
            <article class="feature-card"><span class="icon-box icon-<?= ['teal', 'violet', 'amber'][($departmentNumber - 1) % 3] ?>"><?= sprintf('%02d', $departmentNumber) ?></span><h3><?= SecurityUtils::escape($department['name']) ?></h3><p><?= SecurityUtils::escape($department['summary']) ?></p><a href="<?= SecurityUtils::escape(app_url('public/solutions.php')) ?>">View support services <span>→</span></a></article>
        <?php endforeach; ?>
    </div>
</section>
<section class="callout-band"><div><p class="eyebrow">সেবাসাথী Support Desk</p><h2>Report an issue. Track its progress.</h2><p>Sign in to submit a support request and follow its status from your dashboard.</p></div><a class="button button-outline" href="<?= SecurityUtils::escape(app_url('dashboard/service-request.php')) ?>">Start a support request</a></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
