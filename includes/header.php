<?php
$pageTitle = $pageTitle ?? 'ArbaFix – Home Services, On Demand';
$flash = get_flash();
$user = current_user();
$currentPath = $_SERVER['PHP_SELF'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($pageTitle); ?></title>
    <link rel="icon" type="image/svg+xml" href="/local-services-booking-platform/assets/images/arbafix-logo.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script>
        (function () {
            try {
                var m = localStorage.getItem('arbafix_theme') || 'light';
                var d = m === 'dark' || (m === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                document.documentElement.classList.toggle('dark', d);
                document.documentElement.style.colorScheme = d ? 'dark' : 'light';
            } catch (e) {}
        })();
    </script>
    <link rel="stylesheet" href="/local-services-booking-platform/assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container nav-wrapper">
            <a class="brand" href="/local-services-booking-platform/index.php" aria-label="ArbaFix Home">
                <img src="/local-services-booking-platform/assets/images/arbafix-logo.svg" alt="ArbaFix Logo" class="brand-logo" width="40" height="40">
                <span class="brand-wordmark">Arba<span class="brand-accent">Fix</span></span>
            </a>

            <nav class="site-nav" id="siteNav">
                <a class="<?php echo basename($currentPath) === 'index.php' ? 'active' : ''; ?>" href="/local-services-booking-platform/index.php">Home</a>
                <a class="<?php echo basename($currentPath) === 'services.php' && strpos($currentPath, '/customer/') !== false ? 'active' : ''; ?>" href="/local-services-booking-platform/customer/services.php">Services</a>
                <a class="<?php echo basename($currentPath) === 'about.php' ? 'active' : ''; ?>" href="/local-services-booking-platform/about.php">About</a>
                <a class="<?php echo basename($currentPath) === 'contact.php' ? 'active' : ''; ?>" href="/local-services-booking-platform/contact.php">Contact</a>
                <?php if ($user): ?>
                    <a class="<?php echo basename($currentPath) === 'dashboard.php' ? 'active' : ''; ?>" href="<?php echo h(get_dashboard_path($user['role'])); ?>">Dashboard</a>
                    <a href="/local-services-booking-platform/auth/logout.php">Logout</a>
                <?php else: ?>
                    <a class="<?php echo basename($currentPath) === 'login.php' ? 'active' : ''; ?>" href="/local-services-booking-platform/auth/login.php">Login</a>
                    <a class="nav-cta" href="/local-services-booking-platform/auth/register.php">Get Started</a>
                <?php endif; ?>
            </nav>

            <div class="nav-controls">
                <button class="theme-toggle" id="themeToggle" type="button" aria-label="Toggle dark mode" title="Toggle theme">
                    <svg id="themeIconSun" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
                    <svg id="themeIconMoon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                </button>
                <button class="menu-toggle" id="menuToggle" type="button">Menu</button>
            </div>
        </div>
    </header>
    <main class="page-content">
        <div class="container">
            <?php if ($flash): ?>
                <div class="alert <?php echo $flash['type'] === 'success' ? 'alert-success' : 'alert-error'; ?>">
                    <?php echo h($flash['message']); ?>
                </div>
            <?php endif; ?>
