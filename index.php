<?php
$pageTitle = 'NexaCore Advisory | Business Consulting & Operations Strategy';
$pageDescription = 'Modern consulting website for a business advisory firm offering strategy, operations design, and digital enablement services.';
$canonical = 'https://example.com/';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main">
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy">
                <p class="eyebrow">Business consulting for growing teams</p>
                <h1>Build smoother operations, stronger customer journeys, and clearer growth.</h1>
                <p class="hero-text">We help service businesses replace scattered processes with focused strategy, efficient systems, and practical execution support.</p>
                <div class="hero-actions">
                    <a class="button" href="#contact">Schedule a consultation</a>
                    <a class="button button-secondary" href="#services">Explore services</a>
                </div>
                <dl class="hero-stats" aria-label="Company highlights">
                    <div>
                        <dt>32%</dt>
                        <dd>average workflow time saved</dd>
                    </div>
                    <div>
                        <dt>90 days</dt>
                        <dd>typical implementation plan</dd>
                    </div>
                    <div>
                        <dt>4.9/5</dt>
                        <dd>client satisfaction rating</dd>
                    </div>
                </dl>
            </div>
            <div class="hero-media" aria-label="Strategy workshop visual">
                <img src="assets/images/office-strategy.png" width="780" height="640" alt="Modern business team reviewing strategy dashboards in a bright office">
            </div>
        </div>
    </section>

    <section class="logo-strip" aria-label="Trusted sectors">
        <div class="container logo-grid">
            <span>Professional Services</span>
            <span>Healthcare Groups</span>
            <span>Real Estate Teams</span>
            <span>Technology Firms</span>
        </div>
    </section>

    <section class="section" id="services">
        <div class="container section-heading">
            <p class="eyebrow">What we do</p>
            <h2>Practical advisory for the moments when growth gets complicated.</h2>
            <p>Choose a focused engagement or combine services into a complete transformation program.</p>
        </div>
        <div class="container service-grid">
            <?php foreach ($services as $index => $service): ?>
                <article class="service-card">
                    <span class="card-number">0<?= $index + 1 ?></span>
                    <h3><?= htmlspecialchars($service['title']) ?></h3>
                    <p><?= htmlspecialchars($service['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section result-band" id="results">
        <div class="container result-grid">
            <div>
                <p class="eyebrow">Proof in practice</p>
                <h2>From messy handoffs to a repeatable client delivery model.</h2>
                <p>A regional services company needed better visibility across sales, onboarding, delivery, and renewals. We mapped the full journey, redesigned operating rhythms, and launched a CRM reporting layer that leadership could trust.</p>
            </div>
            <div class="metric-panel" aria-label="Case study metrics">
                <div>
                    <strong>41%</strong>
                    <span>faster onboarding</span>
                </div>
                <div>
                    <strong>18%</strong>
                    <span>increase in retained revenue</span>
                </div>
                <div>
                    <strong>7 hrs</strong>
                    <span>saved per manager each week</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section process" id="process">
        <div class="container section-heading">
            <p class="eyebrow">How it works</p>
            <h2>A calm, senior-led process from diagnosis to delivery.</h2>
        </div>
        <div class="container timeline">
            <article>
                <span>01</span>
                <h3>Diagnose</h3>
                <p>Interview key stakeholders, review current workflows, and identify the highest-value constraints.</p>
            </article>
            <article>
                <span>02</span>
                <h3>Design</h3>
                <p>Create a prioritized roadmap with owners, systems, metrics, and change-management needs.</p>
            </article>
            <article>
                <span>03</span>
                <h3>Implement</h3>
                <p>Support execution through weekly working sessions, dashboards, and practical documentation.</p>
            </article>
        </div>
    </section>

    <section class="section insight-section">
        <div class="container insight-grid">
            <img src="assets/images/team-meeting.png" width="680" height="520" alt="Consulting team planning a customer experience roadmap">
            <div>
                <p class="eyebrow">Why clients choose us</p>
                <h2>Clear thinking, real implementation, and no bloated playbooks.</h2>
                <p>Our engagements are designed for leadership teams who need traction, not theory. We combine strategic judgment with hands-on systems work so improvements make it into day-to-day operations.</p>
                <ul class="check-list">
                    <li>Senior consultant involvement from start to finish</li>
                    <li>Search-friendly website and content recommendations</li>
                    <li>Dashboards that track the metrics your team actually uses</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section contact-section" id="contact">
        <div class="container contact-grid">
            <div>
                <p class="eyebrow">Start the conversation</p>
                <h2>Tell us where the business feels stuck.</h2>
                <p>Send a short note and we will reply within one business day with a suggested next step.</p>
                <div class="contact-details">
                    <a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a>
                    <a href="tel:+15550147820"><?= htmlspecialchars($site['phone']) ?></a>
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
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
