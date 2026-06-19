<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Business Consulting Services | NexaCore Advisory';
$pageDescription = 'Explore NexaCore Advisory services including growth strategy, operations design, and digital enablement for service businesses.';
$canonical = $site['url'] . '/services.php';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main">
    <section class="page-hero">
        <div class="container narrow">
            <p class="eyebrow">Services</p>
            <h1>Focused consulting services for the systems that power growth.</h1>
            <p>Start with one priority or combine all three into a complete business improvement program.</p>
        </div>
    </section>

    <section class="section">
        <div class="container service-grid">
            <article class="service-card">
                <span class="card-number">01</span>
                <h3>Growth Strategy</h3>
                <p>Clarify positioning, offers, sales motion, and the growth roadmap your team can execute.</p>
                <a class="text-link" href="growth-strategy.php">Learn more</a>
            </article>
            <article class="service-card">
                <span class="card-number">02</span>
                <h3>Operations Design</h3>
                <p>Redesign workflows, handoffs, meeting rhythms, and documentation for smoother delivery.</p>
                <a class="text-link" href="operations-design.php">Learn more</a>
            </article>
            <article class="service-card">
                <span class="card-number">03</span>
                <h3>Digital Enablement</h3>
                <p>Improve CRM, automation, reporting, website content, and customer-facing systems.</p>
                <a class="text-link" href="digital-enablement.php">Learn more</a>
            </article>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
