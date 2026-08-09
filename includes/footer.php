<?php
/**
 * Shared Footer Partial
 */
?>
    <!-- Footer Section -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <!-- Brand Info -->
                <div class="footer-col">
                    <a href="index.php" class="brand-logo" style="margin-bottom: 1.25rem;">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#E895A2" stroke-width="1.8">
                            <path d="M6 20h12a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2z"></path>
                            <path d="M16 6V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path>
                        </svg>
                        <span class="logo-text" style="font-size: 1.4rem;">Aura <span>&amp; Cuir</span></span>
                    </a>
                    <p style="color: var(--text-muted); font-size: 0.9rem; max-width: 320px; line-height: 1.6;">
                        Masterpieces in handcrafted Italian full-grain leather. Elevating everyday luxury for women of timeless elegance worldwide.
                    </p>
                    <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                        <a href="#" class="action-btn" aria-label="Instagram">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                        </a>
                        <a href="#" class="action-btn" aria-label="Pinterest">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2C6.48 2 2 6.48 2 12c0 4.15 2.53 7.71 6.13 9.24-.08-.79-.16-2.01.03-2.87.18-.77 1.18-5.01 1.18-5.01s-.3-.6-.3-1.49c0-1.4.81-2.45 1.82-2.45.86 0 1.27.64 1.27 1.42 0 .86-.55 2.15-.83 3.34-.24 1 .5 1.81 1.48 1.81 1.78 0 3.15-1.87 3.15-4.57 0-2.39-1.72-4.06-4.17-4.06-2.84 0-4.51 2.13-4.51 4.33 0 .86.33 1.78.74 2.28.08.1.09.19.07.29-.07.3-.24.97-.27 1.1-.04.18-.15.22-.34.13-1.28-.6-2.08-2.47-2.08-3.98 0-3.24 2.36-6.22 6.8-6.22 3.57 0 6.34 2.54 6.34 5.94 0 3.55-2.24 6.4-5.35 6.4-1.04 0-2.02-.54-2.36-1.18l-.64 2.44c-.23.89-.86 2.01-1.28 2.69C9.72 21.84 10.84 22 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2z"></path>
                            </svg>
                        </a>
                        <a href="#" class="action-btn" aria-label="Facebook">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Collection Quick Links -->
                <div class="footer-col">
                    <h4>The Collections</h4>
                    <div class="footer-links">
                        <a href="shop.php?category=Totes">Leather Totes</a>
                        <a href="shop.php?category=Crossbody">Crossbody Bags</a>
                        <a href="shop.php?category=Clutches">Evening Clutches</a>
                        <a href="shop.php?category=Satchels">Structured Satchels</a>
                        <a href="offers.php">Flash Deals &amp; Bundles</a>
                    </div>
                </div>

                <!-- Customer Service -->
                <div class="footer-col">
                    <h4>Client Services</h4>
                    <div class="footer-links">
                        <a href="about.php">Artisanal Craftsmanship</a>
                        <a href="contact.php">Contact Concierge</a>
                        <a href="contact.php#faq">Shipping &amp; Returns</a>
                        <a href="contact.php#faq">Care &amp; Maintenance</a>
                        <a href="contact.php#faq">Authenticity Guarantee</a>
                    </div>
                </div>

                <!-- Newsletter -->
                <div class="footer-col">
                    <h4>The Aura Journal</h4>
                    <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 1.25rem;">
                        Subscribe to receive private previews of new seasonal collections and exclusive subscriber privileges.
                    </p>
                    <form onsubmit="event.preventDefault(); showToast('Thank you for subscribing to Aura Journal!');" style="display: flex; gap: 0.5rem;">
                        <input type="email" placeholder="Your email address" required class="form-control" style="border-radius: var(--radius-full); font-size: 0.85rem;">
                        <button type="submit" class="btn btn-primary" style="padding: 0.8rem 1.2rem; flex-shrink: 0;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div>&copy; <?= date('Y') ?> AURA &amp; CUIR Luxury Atelier. All rights reserved.</div>
                <div style="display: flex; gap: 1.5rem; font-size: 0.8rem;">
                    <span>Privacy Policy</span>
                    <span>Terms of Service</span>
                    <span>Cookie Preferences</span>
                </div>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
