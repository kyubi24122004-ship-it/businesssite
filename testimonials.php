<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Client Testimonials | NexaCore Advisory';
$pageDescription = 'Read client testimonials for NexaCore Advisory business consulting, operations design, and digital enablement services.';
$canonical = $site['url'] . '/testimonials.php';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main">
    <section class="page-hero">
        <div class="container narrow">
            <p class="eyebrow">Testimonials</p>
            <h1>Clients trust us when the business needs to become easier to run.</h1>
            <p>Feedback from leadership teams that wanted practical progress without overcomplicated consulting theater.</p>
        </div>
    </section>

    <section class="section">
        <div class="container quote-grid">
            <blockquote>
                <p>“NexaCore gave our team the structure we needed. The strategy was clear, but the implementation support is what changed the business.”</p>
                <cite>Managing Partner, Professional Services Firm</cite>
            </blockquote>
            <blockquote>
                <p>“We finally have one view of sales, onboarding, and account health. Leadership meetings are faster and more useful.”</p>
                <cite>Chief Operating Officer, Healthcare Group</cite>
            </blockquote>
            <blockquote>
                <p>“The engagement felt senior, calm, and focused. No filler. Just better decisions and cleaner systems.”</p>
                <cite>Founder, Regional Service Company</cite>
            </blockquote>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
