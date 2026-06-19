<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Reviews | NexaCore Advisory';
$pageDescription = 'See client review highlights and ratings for NexaCore Advisory business consulting services.';
$canonical = $site['url'] . '/reviews.php';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main">
    <section class="page-hero">
        <div class="container narrow">
            <p class="eyebrow">Reviews</p>
            <h1>Highly rated for clarity, execution, and measurable outcomes.</h1>
            <p>Review highlights from teams that used NexaCore to improve growth, operations, and digital systems.</p>
        </div>
    </section>

    <section class="section">
        <div class="container reviews-grid">
            <article>
                <strong>4.9/5</strong>
                <h3>Client satisfaction</h3>
                <p>Clients consistently rate engagements highly for responsiveness, judgment, and practical delivery.</p>
            </article>
            <article>
                <strong>96%</strong>
                <h3>Would recommend</h3>
                <p>Most clients say they would recommend NexaCore to another growing service business.</p>
            </article>
            <article>
                <strong>90 days</strong>
                <h3>Typical roadmap</h3>
                <p>Projects are structured around short, focused improvement cycles with visible progress.</p>
            </article>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
