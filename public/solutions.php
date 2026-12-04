<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Our Company';
$activeNav = 'solutions';
$securityAlerts = [
    [
        'date' => '18 NOV 2026',
        'tag' => 'WEB SERVER · PATCH',
        'title' => 'NGINX releases fixes for multiple vulnerabilities',
        'summary' => 'NGINX released mainline 1.31.9 and stable 1.30.7 on 18 November 2026. The upstream advisory lists multiple issues, including use-after-free, memory corruption, denial of service, buffer overflow, and validation flaws. Affected modules and versions vary by issue.',
        'action' => 'Check the official advisory for affected modules and update to a fixed release.',
        'source' => 'Official NGINX security advisories',
        'url' => 'https://nginx.org/en/security_advisories.html',
    ],
    [
        'date' => '19 NOV 2026',
        'tag' => 'PHP RUNTIME · SECURITY RELEASE',
        'title' => 'PHP publishes a security update for PHP 8.4',
        'summary' => 'The PHP development team released PHP 8.4.28 as a security update and recommended that PHP 8.4 users upgrade. Teams should check the release for the PHP branch they actually run.',
        'action' => 'Inventory PHP versions and apply the supported security release for each branch.',
        'source' => 'Official PHP 8.4.28 release notice',
        'url' => 'https://www.php.net/releases/8_4_28.php',
    ],
    [
        'date' => '18 NOV 2026',
        'tag' => 'ENDPOINT SECURITY · HIGH',
        'title' => 'Cisco warns of ClamAV scan interruption risks',
        'summary' => 'Multiple ClamAV vulnerabilities could let a remote attacker interrupt scanning on affected Cisco Secure Endpoint connectors. Cisco rates the Windows connector impact High and Linux/Mac Medium; fixed connector releases are listed in its advisory.',
        'action' => 'Check whether your Secure Endpoint connector is affected and install its listed fixed release.',
        'source' => 'Official Cisco security advisory',
        'url' => 'https://sec.cloudapps.cisco.com/security/center/content/CiscoSecurityAdvisory/cisco-sa-clamav-multi-e93M3vdA',
    ],
];
require __DIR__ . '/../includes/header.php';
?>
<section class="company-hero" aria-labelledby="company-hero-title">
    <div class="company-hero-copy">
        <p class="eyebrow">সেবাসাথী · BANGLADESH-FOCUSED CYBERSECURITY SUPPORT</p>
        <h1 id="company-hero-title">Safer digital services<br><span>start with dependable support.</span></h1>
        <p>সেবাসাথী brings practical IT assistance and cybersecurity guidance together for people and organizations in Bangladesh.</p>
        <a class="button button-primary" href="<?= SecurityUtils::escape(app_url('public/contact.php#complaint-form')) ?>">Contact the support team <span aria-hidden="true">→</span></a>
    </div>
    <div class="company-visual" role="img" aria-label="Original SebaSathi cyber shield and connected support network emblem in Bangladesh-inspired green and red">
        <div class="company-visual-orbit"></div>
        <svg viewBox="0 0 320 320" aria-hidden="true" focusable="false">
            <circle cx="160" cy="154" r="143" fill="#ffffff0b" stroke="#ffffff60" stroke-width="1.5" />
            <circle cx="160" cy="154" r="119" fill="none" stroke="#ffffff45" stroke-width="1" stroke-dasharray="3 7" />
            <path d="M160 31 259 68l-8 87c-6 61-40 106-91 132-51-26-85-71-91-132l-8-87z" fill="#f4fbf7" stroke="#f42a41" stroke-width="5" />
            <path d="M160 52 239 82l-7 71c-5 49-30 84-72 108-42-24-67-59-72-108l-7-71z" fill="#006a4e" />
            <path d="M91 126h26m86 0h26M105 183h22m66 0h22M160 78v22m0 139v22" fill="none" stroke="#c7ead8" stroke-width="3" stroke-linecap="round" />
            <circle cx="91" cy="126" r="5" fill="#f42a41" /><circle cx="229" cy="126" r="5" fill="#f42a41" />
            <circle cx="105" cy="183" r="5" fill="#f4fbf7" /><circle cx="215" cy="183" r="5" fill="#f4fbf7" />
            <path d="M138 142v-9a22 22 0 0 1 44 0v9" fill="none" stroke="#f4fbf7" stroke-width="8" stroke-linecap="round" />
            <rect x="126" y="140" width="68" height="54" rx="12" fill="#f4fbf7" />
            <circle cx="160" cy="163" r="7" fill="#f42a41" /><path d="M160 168v10" stroke="#f42a41" stroke-width="5" stroke-linecap="round" />
            <circle cx="160" cy="213" r="4" fill="#f42a41" />
        </svg>
        <div class="company-visual-caption"><b>SEBASATHI</b><span>CYBER &amp; CUSTOMER SUPPORT</span></div>
    </div>
</section>

<section class="section-block device-protection" aria-labelledby="device-product-title">
    <div class="section-heading"><div><p class="eyebrow">PERSONAL DEVICE PROTECTION · PRODUCT CONCEPT</p><h2 id="device-product-title">Keep your phone and accounts safer.</h2></div><p>A practical protection package for people worried about someone accessing their device or online accounts.</p></div>
    <article class="device-product-card">
        <div class="device-product-intro"><span class="device-product-mark" aria-hidden="true">স</span><div><p class="eyebrow">সেবাসাথী · DEVICE SAFETY</p><h3>SebaSathi Device Shield</h3><p>Guided security setup and clear next steps if a device or account seems exposed.</p></div><div class="device-price"><span>ILLUSTRATIVE PROJECT PRICE</span><strong>৳299</strong><b>per device · one-time setup guide</b></div></div>
        <div class="device-feature-grid">
            <div><span>01 · BLOCK UNWANTED ACCESS</span><h4>Lock screen &amp; account setup</h4><p>Guidance for a strong device lock, unique account passwords, multi-factor authentication, and secure recovery options.</p></div>
            <div><span>02 · REVIEW DEVICE SAFETY</span><h4>Updates &amp; app permissions</h4><p>A simple checklist to update your phone or computer, use trusted app sources, and review which apps can access sensitive features.</p></div>
            <div><span>03 · IF A DEVICE GOES MISSING</span><h4>Recovery &amp; response steps</h4><p>Help finding the manufacturer’s official lost-device settings, securing accounts from a trusted device, and contacting the right provider.</p></div>
        </div>
        <a class="button button-primary" href="<?= SecurityUtils::escape(app_url('public/digital-safety.php#free-course')) ?>">Try the free protection course <span aria-hidden="true">→</span></a>
        <p class="device-product-note">Coursework concept and sample BDT price only. This website is not a downloadable security app and does not scan, monitor, lock, or remotely control devices. It provides guidance and support request tracking.</p>
    </article>
</section>

<section class="section-block" aria-labelledby="work-title">
    <div class="section-heading"><div><p class="eyebrow">SELECTED CAPABILITIES</p><h2 id="work-title">Practical security work.</h2></div><p>These examples show the support workflows and safety reviews currently available through our service desk.</p></div>
    <div class="work-grid">
        <article class="work-card"><span class="work-tag">SAMPLE REVIEW</span><h3>Firewall access decisions</h3><p>Walk through example allow and block rules without changing a real network firewall.</p></article>
        <article class="work-card"><span class="work-tag">SUPPORT WORKFLOW</span><h3>Complaint and incident tracking</h3><p>Route a request to a support department and follow its review status from a customer dashboard.</p></article>
        <article class="work-card"><span class="work-tag">WEB APPLICATION SAFETY</span><h3>Safer forms and data handling</h3><p>Show how validated requests, account sessions, and structured service data fit into a support workflow.</p></article>
    </div>
</section>

<section class="bangladesh-focus" aria-labelledby="bd-focus-title">
    <div class="bd-flag-mark" aria-hidden="true"><span></span></div>
    <div><p class="eyebrow">BUILT AROUND LOCAL NEEDS</p><h2 id="bd-focus-title">Cybersecurity support for Bangladesh.</h2><p>Clear reporting, account-safety guidance, secure website practices, and dependable follow-up help local teams respond to everyday digital risks.</p></div>
</section>

<section class="security-watch" aria-labelledby="security-watch-title">
    <div class="security-watch-heading"><div><p class="eyebrow">সতর্কীকরণ · SECURITY BULLETIN · REVIEWED 04 DEC 2026</p><h2 id="security-watch-title">Three recent international security alerts.</h2></div><p>Selected updates checked against official security notices on 4 December 2026. Check each advisory for affected products and exact fixes.</p></div>
    <div class="security-alert-grid">
        <?php foreach ($securityAlerts as $index => $alert): ?>
            <article class="security-alert-card">
                <div class="security-alert-top"><span class="security-alert-number"><?= sprintf('%02d', $index + 1) ?></span><span class="security-alert-date"><?= SecurityUtils::escape($alert['date']) ?></span></div>
                <p class="security-alert-tag"><?= SecurityUtils::escape($alert['tag']) ?></p>
                <h3><?= SecurityUtils::escape($alert['title']) ?></h3>
                <p class="security-alert-summary"><?= SecurityUtils::escape($alert['summary']) ?></p>
                <div class="security-alert-action"><b>Recommended check</b><span><?= SecurityUtils::escape($alert['action']) ?></span></div>
                <a class="text-link" href="<?= SecurityUtils::escape($alert['url']) ?>" target="_blank" rel="noopener noreferrer"><?= SecurityUtils::escape($alert['source']) ?> <span aria-hidden="true">↗</span></a>
            </article>
        <?php endforeach; ?>
    </div>
    <p class="security-watch-note">This is a manually reviewed snapshot, not a live threat feed. Advisory details can change; use each official source for current product-specific guidance.</p>
</section>

<section class="social-placeholder" aria-labelledby="social-title"><div><p class="eyebrow">FOLLOW সেবাসাথী</p><h2 id="social-title">Social profiles</h2></div><ul><li>Facebook <span>Official link pending</span></li><li>LinkedIn <span>Official link pending</span></li><li>Instagram <span>Official link pending</span></li></ul></section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
