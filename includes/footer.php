    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <a class="brand footer-brand" href="index.php">
                    <span class="brand-mark" aria-hidden="true">N</span>
                    <span><?= htmlspecialchars($site['name']) ?></span>
                </a>
                <p><?= htmlspecialchars($site['tagline']) ?></p>
            </div>
            <div>
                <h2>Contact</h2>
                <a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a>
                <a href="tel:+15550147820"><?= htmlspecialchars($site['phone']) ?></a>
            </div>
            <div>
                <h2>Office</h2>
                <p><?= htmlspecialchars($site['address']) ?></p>
            </div>
            <div>
                <h2>Links</h2>
                <a href="services.php">Services</a>
                <a href="case-studies.php">Case studies</a>
                <a href="testimonials.php">Testimonials</a>
                <a href="contact.php">Start a project</a>
                <a href="<?= htmlspecialchars($site['linkedin']) ?>">LinkedIn</a>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($site['name']) ?>. All rights reserved.</p>
            <p>Built for speed, accessibility, and search visibility.</p>
        </div>
    </footer>
    <script src="assets/js/main.js" defer></script>
</body>
</html>
