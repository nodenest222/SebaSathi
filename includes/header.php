<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? 'সেবাসাথী';
$user = current_user();
$flash = take_flash();
$activeNav = $activeNav ?? '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="সেবাসাথী customer support and IT helpdesk services.">
    <title><?= SecurityUtils::escape($pageTitle) ?> · সেবাসাথী</title>
    <link rel="stylesheet" href="<?= SecurityUtils::escape(app_url('assets/css/style.css?v=20261126-4')) ?>">
    <script defer src="<?= SecurityUtils::escape(app_url('assets/js/vendor/jquery.min.js')) ?>"></script>
    <script defer src="<?= SecurityUtils::escape(app_url('assets/js/app.js')) ?>"></script>
</head>
<body>
<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= SecurityUtils::escape(app_url('public/index.php')) ?>" aria-label="SebaSathi home"><span class="brand-mark">স</span><span>সেবাসাথী<small>CUSTOMER SUPPORT SERVICES</small></span></a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">Menu</button>
        <nav id="primary-nav" class="primary-nav" aria-label="Primary navigation">
            <a class="<?= $activeNav === 'home' ? 'active' : '' ?>" href="<?= SecurityUtils::escape(app_url('public/index.php')) ?>">Home</a>
            <a class="<?= $activeNav === 'about' ? 'active' : '' ?>" href="<?= SecurityUtils::escape(app_url('public/about.php')) ?>">About</a>
            <a class="<?= $activeNav === 'solutions' ? 'active' : '' ?>" href="<?= SecurityUtils::escape(app_url('public/solutions.php')) ?>">Company</a>
            <a class="<?= $activeNav === 'support' ? 'active' : '' ?>" href="<?= SecurityUtils::escape(app_url('public/digital-safety.php')) ?>">Digital Safety</a>
            <a class="<?= $activeNav === 'contact' ? 'active' : '' ?>" href="<?= SecurityUtils::escape(app_url('public/contact.php')) ?>">Contact</a>
            <?php if ($user): ?>
                <a class="nav-cta" href="<?= SecurityUtils::escape(app_url('dashboard/index.php')) ?>">Dashboard</a>
                <?php if (($user['role'] ?? '') === 'admin'): ?><a href="<?= SecurityUtils::escape(app_url('admin/index.php')) ?>">Admin</a><?php endif; ?>
                <form class="nav-logout" method="post" action="<?= SecurityUtils::escape(app_url('auth/logout.php')) ?>"><?= csrf_input() ?><button type="submit">Log out</button></form>
            <?php else: ?>
                <a class="nav-cta" href="<?= SecurityUtils::escape(app_url('auth/login.php')) ?>">Log in</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main id="main-content" class="container main-content">
    <?php if ($flash): ?>
        <div class="alert alert-<?= SecurityUtils::escape($flash['type']) ?>" role="status"><?= SecurityUtils::escape($flash['message']) ?></div>
    <?php endif; ?>
