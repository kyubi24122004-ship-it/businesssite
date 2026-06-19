<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Case Studies | NexaCore Advisory';
$pageDescription = 'Read business consulting case studies showing improvements in onboarding speed, retained revenue, team capacity, and operational clarity.';
$canonical = $site['url'] . '/case-studies.php';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main">
    <section class="page-hero dark-hero">
        <div class="container narrow">
            <p class="eyebrow">Case Studies</p>
            <h1>Results from clearer strategy and cleaner operations.</h1>
            <p>Selected examples of how service businesses improved delivery, visibility, and growth execution.</p>
        </div>
    </section>

    <section class="section">
        <div class="container case-grid">
            <article>
                <span>Professional Services</span>
                <h3>41% faster client onboarding</h3>
                <p>We redesigned onboarding steps, clarified handoffs, and introduced a dashboard for delivery managers.</p>
            </article>
            <article>
                <span>Healthcare Group</span>
                <h3>18% retained revenue lift</h3>
                <p>Renewal touchpoints and client health scoring gave account leaders earlier visibility into risk.</p>
            </article>
            <article>
                <span>Real Estate Team</span>
                <h3>7 hours saved weekly</h3>
                <p>Automation and process templates reduced repeated admin work for managers and coordinators.</p>
            </article>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
