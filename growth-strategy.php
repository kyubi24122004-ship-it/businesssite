<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Growth Strategy Consulting | NexaCore Advisory';
$pageDescription = 'Growth strategy consulting for service businesses that need clearer positioning, offers, sales priorities, and execution plans.';
$canonical = $site['url'] . '/growth-strategy.php';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main">
    <section class="page-hero">
        <div class="container narrow">
            <p class="eyebrow">Growth Strategy</p>
            <h1>Turn scattered growth ideas into a focused operating plan.</h1>
            <p>We help leadership teams decide where to play, what to offer, how to sell, and what to measure.</p>
        </div>
    </section>

    <section class="section split-section">
        <div class="container split-grid">
            <div>
                <h2>Designed for momentum.</h2>
            </div>
            <div>
                <ul class="check-list">
                    <li>Market and customer segment prioritization</li>
                    <li>Offer packaging and value proposition refinement</li>
                    <li>Sales funnel review and conversion improvement</li>
                    <li>90-day execution roadmap with ownership and metrics</li>
                </ul>
                <a class="button page-button" href="contact.php">Plan your growth session</a>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
