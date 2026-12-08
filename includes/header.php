<?php
$page_title = $page_title ?? 'CampusPulse';
$flashMessage = get_flash();
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="CampusPulse brings campus events, registrations, and student life together.">
    <title><?= e($page_title) ?> · CampusPulse</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>

<body>
    <div class="site-shell">
        <header class="site-header">
            <a class="brand" href="<?= e(url('index.php')) ?>" aria-label="CampusPulse home">
                <span class="brand-mark"><span></span><span></span><span></span></span>
                <span>campus<span class="brand-light">pulse</span><small>ULAB EVENTS, IN SYNC</small></span>
            </a>
            <button class="nav-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false"><span></span><span></span></button>
            <nav class="main-nav" aria-label="Main navigation">
                <a class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" href="<?= e(url('index.php')) ?>">Explore events</a>
                <?php if (is_logged_in()): ?>
                    <a class="<?= $currentPage === 'my-events.php' ? 'active' : '' ?>" href="<?= e(url('my-events.php')) ?>">My events</a>
                    <?php if (is_admin()): ?>
                        <a class="<?= str_contains($_SERVER['PHP_SELF'] ?? '', '/admin/') ? 'active' : '' ?>" href="<?= e(url('admin/index.php')) ?>">Admin studio</a>
                    <?php endif; ?>
                    <div class="nav-user"><span class="avatar-mini"><?= e(strtoupper(substr(current_user()['name'], 0, 1))) ?></span><span><?= e(explode(' ', current_user()['name'])[0]) ?></span></div>
                    <a class="nav-logout" href="<?= e(url('logout.php')) ?>">Log out</a>
                <?php else: ?>
                    <a href="<?= e(url('login.php')) ?>">Sign in</a>
                    <a class="nav-cta" href="<?= e(url('signup.php')) ?>">Join campus <span>↗</span></a>
                <?php endif; ?>
            </nav>
        </header>
        <main>
            <?php if ($flashMessage): ?>
                <div class="flash flash-<?= e($flashMessage['type']) ?>" role="status"><span><?= e($flashMessage['message']) ?></span><button type="button" class="flash-close" aria-label="Dismiss message">×</button></div>
            <?php endif; ?>