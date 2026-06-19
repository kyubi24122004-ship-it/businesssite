<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Digital Enablement Consulting | NexaCore Advisory';
$pageDescription = 'Digital enablement services for businesses that need better CRM, automation, analytics, website content, and customer systems.';
$canonical = $site['url'] . '/digital-enablement.php';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main">
    <section class="page-hero">
        <div class="container narrow">
            <p class="eyebrow">Digital Enablement</p>
            <h1>Connect your tools, data, and customer experience.</h1>
            <p>We help teams make practical technology choices and improve the systems that support growth.</p>
        </div>
    </section>

    <section class="section split-section">
        <div class="container split-grid">
            <div>
                <h2>Better systems, lighter work.</h2>
            </div>
            <div>
                <p>Digital enablement should make the business easier to run. We improve the customer-facing and internal systems your team already depends on, then document the workflows so adoption is realistic.</p>
                <ul class="check-list">
                    <li>CRM setup and pipeline visibility</li>
                    <li>Automation for intake, onboarding, and follow-up</li>
                    <li>Analytics dashboards for leadership teams</li>
                    <li>Website messaging and SEO content recommendations</li>
                </ul>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
