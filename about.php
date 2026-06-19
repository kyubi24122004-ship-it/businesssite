<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'About NexaCore Advisory | Business Operations Consulting';
$pageDescription = 'Learn about NexaCore Advisory, a business consulting firm helping service companies improve operations, customer experience, and growth systems.';
$canonical = $site['url'] . '/about.php';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main">
    <section class="page-hero">
        <div class="container narrow">
            <p class="eyebrow">About NexaCore</p>
            <h1>Senior business guidance for teams ready to operate with more clarity.</h1>
            <p>We partner with growing service businesses that need practical strategy, sharper systems, and better daily execution.</p>
        </div>
    </section>

    <section class="section split-section">
        <div class="container split-grid">
            <div>
                <h2>Built for operators, not spectators.</h2>
            </div>
            <div>
                <p>NexaCore Advisory was created for leadership teams who have moved beyond early growth and now need the business to feel more organized, measurable, and resilient.</p>
                <p>Our work combines management consulting, customer journey design, operating model improvement, and digital implementation. The result is a clearer business with fewer handoff issues and better decisions.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container feature-grid">
            <article>
                <span>01</span>
                <h3>Clarity first</h3>
                <p>We simplify goals, workflows, and decision points before recommending technology or new process layers.</p>
            </article>
            <article>
                <span>02</span>
                <h3>Implementation included</h3>
                <p>We stay close to the work so plans turn into operating habits, dashboards, and documented systems.</p>
            </article>
            <article>
                <span>03</span>
                <h3>Measured outcomes</h3>
                <p>Every engagement defines practical metrics for growth, service quality, team capacity, and client retention.</p>
            </article>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
