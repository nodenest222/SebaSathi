<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Digital Safety & Support';
$activeNav = 'support';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-hero"><p class="eyebrow">সেবাসাথী · PUBLIC DIGITAL SAFETY GUIDE</p><h1>Small habits.<br><span>Safer digital days.</span></h1><p>Simple steps can reduce common account, messaging, device, and network risks. If something still feels wrong, the support team can help you report it.</p></section>

<section class="section-block" aria-labelledby="safety-tips-title">
    <div class="section-heading"><div><p class="eyebrow">EVERYDAY CYBER &amp; NETWORK SAFETY</p><h2 id="safety-tips-title">Six habits that help protect you.</h2></div><p>These practical reminders are for everyday users. No single step can prevent every attack.</p></div>
    <div class="digital-safety-grid">
        <article class="safety-tip-card"><span class="safety-tip-index">01 · MESSAGES</span><h3>Pause before you click.</h3><p>Check the sender and full web address. Treat unexpected urgency, payment requests, attachments, and login links with care. Open the company’s app or type its known address yourself.</p></article>
        <article class="safety-tip-card"><span class="safety-tip-index">02 · ACCOUNTS</span><h3>Use unique passwords and MFA.</h3><p>Use a different strong password for each important account and turn on multi-factor authentication where available. Never share a password or one-time code with anyone.</p></article>
        <article class="safety-tip-card"><span class="safety-tip-index">03 · DEVICES</span><h3>Install trusted updates.</h3><p>Keep your phone, computer, browser, router, and apps updated. Download apps only from official stores or the software maker’s own website.</p></article>
        <article class="safety-tip-card"><span class="safety-tip-index">04 · WI-FI</span><h3>Make your home network yours.</h3><p>Change the router’s default administrator password, use WPA2 or WPA3 Wi-Fi security, and install router updates. Avoid sensitive sign-ins on unknown public Wi-Fi; mobile data is a safer option.</p></article>
        <article class="safety-tip-card"><span class="safety-tip-index">05 · WEBSITES</span><h3>Read browser warnings.</h3><p>HTTPS helps protect a connection, but it does not prove that a website is honest. Check the exact domain and leave if your browser warns that a connection is unsafe.</p></article>
        <article class="safety-tip-card"><span class="safety-tip-index">06 · IF SOMETHING HAPPENS</span><h3>Act early and report it.</h3><p>Stop responding to suspicious messages. If an account may be exposed, change its password from a trusted device, contact the service through its official channel, and report the issue without including passwords or codes.</p></article>
    </div>
</section>

<section class="section-block free-course" id="free-course" aria-labelledby="free-course-title" data-free-course>
    <div class="section-heading"><div><p class="eyebrow">FREE · SELF-PACED · NO SIGN-IN</p><h2 id="free-course-title">Cyber Protection Basics</h2></div><p>A short, practical course to help you protect your accounts, phone, computer, and home network. It is educational guidance, not a certification or a substitute for professional incident response.</p></div>
    <div class="course-progress-panel">
        <div><strong>Your learning progress</strong><span data-course-progress-label role="status" aria-live="polite">0 of 4 lessons complete</span></div>
        <progress max="4" value="0" data-course-progress aria-label="Course completion progress">0 of 4</progress>
        <div class="course-progress-management"><button type="button" class="course-reset" data-course-manage aria-pressed="false">Manage progress</button><span data-course-manage-status role="status" aria-live="polite">Your completed lessons stay saved. Manage progress to reset one lesson at a time.</span></div>
    </div>
    <div class="course-lesson-grid">
        <article class="course-lesson" data-course-lesson="messages"><span class="course-lesson-index">LESSON 01 · PHISHING</span><h3>Spot a suspicious message</h3><p>Check the full sender and domain, pause when a message creates urgency, and reach a company through its known official website. Never open an unexpected attachment to “verify” it.</p><button type="button" data-lesson-toggle aria-pressed="false">Mark lesson complete</button></article>
        <article class="course-lesson" data-course-lesson="accounts"><span class="course-lesson-index">LESSON 02 · ACCOUNT ACCESS</span><h3>Protect account sign-ins</h3><p>Use unique passwords, enable multi-factor authentication, secure recovery details, and never share one-time codes. Review recent sign-ins in the service’s official security settings.</p><button type="button" data-lesson-toggle aria-pressed="false">Mark lesson complete</button></article>
        <article class="course-lesson" data-course-lesson="devices"><span class="course-lesson-index">LESSON 03 · PHONE &amp; COMPUTER</span><h3>Reduce device access risks</h3><p>Set a strong screen lock, install system and app updates, use official app stores, review app permissions, and enable the manufacturer’s built-in lost-device feature before you need it.</p><button type="button" data-lesson-toggle aria-pressed="false">Mark lesson complete</button></article>
        <article class="course-lesson" data-course-lesson="network"><span class="course-lesson-index">LESSON 04 · WI-FI &amp; RESPONSE</span><h3>Secure your connection and respond</h3><p>Change the router’s default admin password, use WPA2 or WPA3, and keep firmware updated. If access looks suspicious, use a trusted device to secure the account and contact the provider’s official support.</p><button type="button" data-lesson-toggle aria-pressed="false">Mark lesson complete</button></article>
    </div>
    <p class="course-privacy-note">Progress is saved only in this browser on this device. No account or personal details are needed.</p>
</section>

<section class="support-overview" aria-labelledby="support-overview-title"><article class="support-intro"><p class="eyebrow">NEED A PERSON TO REVIEW IT?</p><h2 id="support-overview-title">Report an issue and follow its progress.</h2><p>Choose the right service, submit your request after signing in, and follow administrator review from your dashboard.</p><p>Never include passwords, one-time codes, or other private credentials in an incident report.</p><a class="button button-primary" href="<?= SecurityUtils::escape(app_url('dashboard/service-request.php')) ?>">Report an incident</a></article><aside class="support-availability"><span class="large-number">REQUESTS OPEN</span><h3>Submit a request anytime</h3><p>Requests can be sent whenever you need. A team member reviews them when available.</p></aside></section>

<section class="section-block"><div class="section-heading"><div><p class="eyebrow">SUPPORT CENTER</p><h2>What can we help with?</h2></div></div><div class="support-service-grid"><article class="support-service-card"><span class="icon-box icon-teal">01</span><h3>Account or access issue</h3><p>Report sign-in trouble, unexpected account activity, or access problems.</p></article><article class="support-service-card"><span class="icon-box icon-violet">02</span><h3>Suspicious message</h3><p>Tell the support team about a suspicious email or message for review.</p></article><article class="support-service-card"><span class="icon-box icon-amber">03</span><h3>Website or network issue</h3><p>Describe a service issue and follow its review status from your dashboard.</p></article></div></section>

<section class="public-assistant" data-quick-assistant data-request-url="<?= SecurityUtils::escape(app_url('dashboard/service-request.php')) ?>" data-dashboard-url="<?= SecurityUtils::escape(app_url('auth/login.php')) ?>" data-course-url="<?= SecurityUtils::escape(app_url('public/digital-safety.php#free-course')) ?>" data-contact-url="<?= SecurityUtils::escape(app_url('public/contact.php')) ?>" aria-labelledby="public-assistant-title">
    <div class="public-assistant-copy"><p class="eyebrow">QUICK ANSWERS · NO SIGN-IN NEEDED</p><h2 id="public-assistant-title">Need a quick next step?</h2><p>Choose a common problem for a short safety guide. This assistant does not monitor emergencies or send reports by itself.</p></div>
    <div class="public-assistant-chat"><div class="assistant-prompts" role="group" aria-label="Common digital safety questions"><button type="button" data-intent="account" aria-pressed="false">Login or account problem</button><button type="button" data-intent="email" aria-pressed="false">Suspicious email</button><button type="button" data-intent="website" aria-pressed="false">Website or network issue</button><button type="button" data-intent="status" aria-pressed="false">Track a request</button></div><p class="assistant-answer" data-assistant-answer role="status" aria-live="polite">Choose a question to see what to do next.</p><a class="assistant-action" data-assistant-action href="<?= SecurityUtils::escape(app_url('dashboard/service-request.php')) ?>" hidden>Continue to support →</a><p class="assistant-note">Automated FAQ guide; request submission and status tracking require an account.</p></div>
</section>
<script defer src="<?= SecurityUtils::escape(app_url('assets/js/quick-assistant.js')) ?>"></script>
<script defer src="<?= SecurityUtils::escape(app_url('assets/js/free-course.js')) ?>"></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
