<?php require_once __DIR__ . '/config.php'; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? $site['name']) ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription ?? $site['description']) ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= htmlspecialchars($canonical ?? $site['url']) ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle ?? $site['name']) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription ?? $site['description']) ?>">
    <meta property="og:image" content="assets/images/office-strategy.png">
    <meta property="og:url" content="<?= htmlspecialchars($canonical ?? $site['url']) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="preload" href="assets/images/office-strategy.png" as="image">
    <link rel="stylesheet" href="assets/css/styles.css">
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ProfessionalService",
        "name": "<?= addslashes($site['name']) ?>",
        "description": "<?= addslashes($site['description']) ?>",
        "url": "<?= addslashes($site['url']) ?>",
        "telephone": "<?= addslashes($site['phone']) ?>",
        "email": "<?= addslashes($site['email']) ?>",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "120 Market Street, Suite 400",
            "addressLocality": "San Francisco",
            "addressRegion": "CA",
            "postalCode": "94105",
            "addressCountry": "US"
        }
    }
    </script>
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header" data-header>
        <nav class="nav container" aria-label="Primary navigation">
            <a class="brand" href="index.php" aria-label="<?= htmlspecialchars($site['name']) ?> home">
                <span class="brand-mark" aria-hidden="true">N</span>
                <span><?= htmlspecialchars($site['name']) ?></span>
            </a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-menu">
                <span class="sr-only">Open menu</span>
                <span></span>
                <span></span>
                <span></span>
            </button>
            <div class="nav-links" id="primary-menu">
                <?php foreach ($navItems as $item): ?>
                    <a href="<?= htmlspecialchars($item['href']) ?>"><?= htmlspecialchars($item['label']) ?></a>
                <?php endforeach; ?>
                <a class="button button-small" href="contact.php">Book a call</a>
            </div>
        </nav>
    </header>
