<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Contact NexaCore Advisory | Book a Business Consultation';
$pageDescription = 'Contact NexaCore Advisory to discuss business consulting, operations design, growth strategy, or digital enablement support.';
$canonical = $site['url'] . '/contact.php';

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$company = trim($_POST['company'] ?? '');
$message = trim($_POST['message'] ?? '');
$hasRequiredFields = $name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $message !== '';

if ($isPost && $hasRequiredFields) {
    $submission = [
        'submitted_at' => gmdate('c'),
        'name' => $name,
        'email' => $email,
        'company' => $company,
        'message' => $message,
    ];

    $storageDir = __DIR__ . '/storage';
    if (!is_dir($storageDir)) {
        mkdir($storageDir, 0755, true);
    }
    file_put_contents($storageDir . '/contact-submissions.jsonl', json_encode($submission) . PHP_EOL, FILE_APPEND | LOCK_EX);
}

require_once __DIR__ . '/includes/header.php';
?>

<main id="main">
    <?php if ($isPost): ?>
        <section class="section confirmation">
            <div class="container narrow">
                <?php if ($hasRequiredFields): ?>
                    <p class="eyebrow">Message received</p>
                    <h1>Thanks, <?= htmlspecialchars($name) ?>. We will be in touch shortly.</h1>
                    <p>Your message has been saved locally for this demo site. In production, connect this form to email, CRM, or a secure database.</p>
                    <a class="button" href="index.php">Back to homepage</a>
                <?php else: ?>
                    <p class="eyebrow">Almost there</p>
                    <h1>Please complete the required fields.</h1>
                    <p>Name, email, and message are required so we can reply properly.</p>
                    <a class="button" href="contact.php">Back to contact form</a>
                <?php endif; ?>
            </div>
        </section>
    <?php else: ?>
        <section class="page-hero">
            <div class="container narrow">
                <p class="eyebrow">Contact</p>
                <h1>Let’s talk about the business you want to build next.</h1>
                <p>Send a short note and we will reply within one business day with a suggested next step.</p>
            </div>
        </section>

        <section class="section contact-section">
            <div class="container contact-grid">
                <div>
                    <h2>Start with the problem that feels most expensive.</h2>
                    <p>That might be slow onboarding, unclear reporting, inconsistent sales follow-up, or a team that has outgrown the old way of working.</p>
                    <div class="contact-details">
                        <a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a>
                        <a href="tel:+15550147820"><?= htmlspecialchars($site['phone']) ?></a>
                        <span><?= htmlspecialchars($site['address']) ?></span>
                    </div>
                </div>
                <form class="contact-form" action="contact.php" method="post">
                    <label>
                        <span>Name</span>
                        <input type="text" name="name" autocomplete="name" required>
                    </label>
                    <label>
                        <span>Email</span>
                        <input type="email" name="email" autocomplete="email" required>
                    </label>
                    <label>
                        <span>Company</span>
                        <input type="text" name="company" autocomplete="organization">
                    </label>
                    <label>
                        <span>How can we help?</span>
                        <textarea name="message" rows="5" required></textarea>
                    </label>
                    <button class="button" type="submit">Send message</button>
                </form>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
