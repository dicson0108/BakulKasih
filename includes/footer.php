</main>
<footer class="site-footer">
    <div class="site-footer__inner container">
        <div class="site-footer__grid">
            <div class="site-footer__brand">
                <a class="brand brand--footer" href="<?= e(APP_BASE) ?>/index.php" aria-label="Bakul Kasih">
                    <span class="brand__mark"><img src="<?= e(APP_BASE) ?>/assets/logo.png" width="44" height="44" alt=""></span>
                    <span class="brand__wordmark" translate="no"><strong>Bakul Kasih</strong><span>Community Food Pantry</span></span>
                </a>
                <p class="site-footer__tagline">Supporting neighbours with dignified, reliable access to essential pantry staples.</p>
            </div>

            <div class="site-footer__col">
                <h2 class="site-footer__heading">Pantry</h2>
                <ul class="site-footer__list">
                    <li><a href="<?= e(APP_BASE) ?>/index.php">Food Items</a></li>
                    <li><a href="<?= e(APP_BASE) ?>/request.php">Request Food</a></li>
                    <li><button type="button" data-placeholder-action>How It Works</button></li>
                </ul>
            </div>

            <div class="site-footer__col">
                <h2 class="site-footer__heading">Get Involved</h2>
                <ul class="site-footer__list">
                    <li><button type="button" data-placeholder-action>Donate</button></li>
                    <li><button type="button" data-placeholder-action>Volunteer</button></li>
                    <li><button type="button" data-placeholder-action>Partner With Us</button></li>
                </ul>
            </div>

            <div class="site-footer__col">
                <h2 class="site-footer__heading">Support &amp; Legal</h2>
                <ul class="site-footer__list">
                    <li><button type="button" data-placeholder-action>About</button></li>
                    <li><button type="button" data-placeholder-action>Contact</button></li>
                    <li><button type="button" data-placeholder-action>Privacy Policy</button></li>
                    <li><button type="button" data-placeholder-action>Terms of Use</button></li>
                </ul>
            </div>
        </div>

        <div class="site-footer__bottom">
            <p>© <?= date('Y') ?> Bakul Kasih. All rights reserved.</p>
            <p>Community Food Pantry</p>
        </div>
    </div>
    <!-- Announce unavailable actions to screen readers without interrupting navigation. -->
    <div id="placeholder-status" class="sr-only" role="status" aria-live="polite" aria-atomic="true"></div>
</footer>
</body>
</html>
