<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Operations Design Consulting | NexaCore Advisory';
$pageDescription = 'Operations design consulting for growing businesses that need cleaner workflows, handoffs, team rhythms, and documentation.';
$canonical = $site['url'] . '/operations-design.php';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main">
    <section class="page-hero">
        <div class="container narrow">
            <p class="eyebrow">Operations Design</p>
            <h1>Create the operating system your team can rely on every day.</h1>
            <p>We map the work, remove unnecessary friction, and design repeatable delivery systems.</p>
        </div>
    </section>

    <section class="section">
        <div class="container feature-grid">
            <article>
                <span>Map</span>
                <h3>Workflow diagnosis</h3>
                <p>Understand where time, quality, or accountability breaks down across the client journey.</p>
            </article>
            <article>
                <span>Build</span>
                <h3>Process redesign</h3>
                <p>Create cleaner workflows, team roles, templates, and handoff standards.</p>
            </article>
            <article>
                <span>Run</span>
                <h3>Operating rhythm</h3>
                <p>Install the meeting cadence, dashboards, and documentation that keep improvements alive.</p>
            </article>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
