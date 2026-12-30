<?php
require_once __DIR__ . '/includes/functions.php';

$categories = get_categories();
$featuredServices = [];
$stmt = $mysqli->prepare("
    SELECT services.*, categories.name AS category_name, users.name AS provider_name
    FROM services
    INNER JOIN categories ON services.category_id = categories.id
    INNER JOIN users ON services.provider_id = users.id
    WHERE services.status = 'active'
    ORDER BY services.created_at DESC
    LIMIT 6
");
$stmt->execute();
$featuredServices = fetch_all_assoc($stmt);
$stmt->close();

$customerCount = (int) ($mysqli->query("SELECT COUNT(*) AS total FROM users WHERE role = 'customer'")->fetch_assoc()['total'] ?? 0);
$providerCount = (int) ($mysqli->query("SELECT COUNT(*) AS total FROM users WHERE role = 'provider'")->fetch_assoc()['total'] ?? 0);
$serviceCount = (int) ($mysqli->query("SELECT COUNT(*) AS total FROM services WHERE status = 'active'")->fetch_assoc()['total'] ?? 0);
$categoryCount = count($categories);

$pageTitle = 'Home - ArbaFix';
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="hero-inner">
        <span class="hero-badge">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="#F59E0B" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"/></svg>
            Trusted Local Home Service Platform
        </span>
        <h1>Your Home, <span class="hero-gradient-text">Expertly Cared</span></h1>
        <p class="hero-subtitle">Book verified local professionals on ArbaFix — fast, reliable, and fairly priced.</p>

        <form class="hero-search-form" action="/local-services-booking-platform/customer/services.php" method="get">
            <div class="hero-search-input-wrap">
                <svg class="hero-search-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/></svg>
                <input type="search" name="q" placeholder="What service do you need?" aria-label="Search services">
            </div>
            <button type="submit">
                Find Now
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </button>
        </form>
    </div>

    <div class="hero-stats">
        <div class="glass-stat">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#60A5FA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.74"/></svg>
            <p class="glass-stat-value"><?php echo $customerCount; ?></p>
            <p class="glass-stat-label">Customers</p>
        </div>
        <div class="glass-stat">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#34D399" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/></svg>
            <p class="glass-stat-value"><?php echo $providerCount; ?></p>
            <p class="glass-stat-label">Professionals</p>
        </div>
        <div class="glass-stat">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FBBF24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 7h6v6"/><path d="m22 7-8.5 8.5-5-5L2 17"/></svg>
            <p class="glass-stat-value"><?php echo $serviceCount; ?></p>
            <p class="glass-stat-label">Active Services</p>
        </div>
        <div class="glass-stat">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#C084FC" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M3 15h18"/><path d="M9 3v18"/><path d="M15 3v18"/></svg>
            <p class="glass-stat-value"><?php echo $categoryCount; ?></p>
            <p class="glass-stat-label">Categories</p>
        </div>
    </div>
</section>

<div class="section-header-row">
    <section class="section-heading">
        <h2>Categories</h2>
        <p>Explore service types available on ArbaFix.</p>
    </section>
    <a class="card-link" href="/local-services-booking-platform/customer/services.php">View all &rarr;</a>
</div>
<section class="card-grid">
    <?php foreach ($categories as $category): ?>
        <article class="card">
            <h3><?php echo h($category['name']); ?></h3>
            <p class="muted"><?php echo h($category['description']); ?></p>
            <a class="card-link" href="/local-services-booking-platform/customer/services.php?category=<?php echo (int) $category['id']; ?>">View services &rarr;</a>
        </article>
    <?php endforeach; ?>
</section>

<div class="section-header-row">
    <section class="section-heading">
        <h2>Featured Services</h2>
        <p>Start with some of the most recent active service listings.</p>
    </section>
    <a class="card-link" href="/local-services-booking-platform/customer/services.php">Browse all &rarr;</a>
</div>
<section class="card-grid">
    <?php foreach ($featuredServices as $service): ?>
        <article class="card">
            <span class="badge badge-info"><?php echo h($service['category_name']); ?></span>
            <h3><?php echo h($service['title']); ?></h3>
            <p class="muted"><?php echo h(substr($service['description'], 0, 120)); ?>...</p>
            <p class="price">Rs. <?php echo number_format((float) $service['price'], 2); ?></p>
            <p class="muted">Provider: <?php echo h($service['provider_name']); ?></p>
            <a class="card-link" href="/local-services-booking-platform/customer/service-details.php?id=<?php echo (int) $service['id']; ?>">View details &rarr;</a>
        </article>
    <?php endforeach; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
