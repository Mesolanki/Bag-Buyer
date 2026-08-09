<?php
require_once __DIR__ . '/includes/header.php';

$msg_sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_inquiry'])) {
    $msg_sent = true;
}
?>

<!-- Contact Hero -->
<div class="hero" style="padding: 4rem 0 5rem;">
    <div class="container" style="text-align: center;">
        <span class="hero-tag">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
            </svg>
            Client Concierge
        </span>
        <h1 class="hero-title" style="font-size: 3rem;">
            Contact <span>Our Concierge</span>
        </h1>
        <p class="hero-desc" style="margin: 0 auto 2rem; max-width: 550px;">
            Have questions regarding custom monograms, bespoke leather orders, or global shipping? Our client advisors are at your service.
        </p>
    </div>
</div>

<div class="container" style="padding-bottom: 6rem;">
    <div class="grid grid-2" style="gap: 3.5rem; align-items: flex-start;">
        <!-- Contact Form Left -->
        <div style="background: var(--bg-card); border: 1px solid var(--border-bright); border-radius: var(--radius-lg); padding: 3rem;">
            <h2 class="font-serif" style="font-size: 1.8rem; margin-bottom: 0.5rem; color: var(--pink-primary);">Send an Inquiry</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 2rem;">Expect a response from our concierge within 4 hours.</p>

            <?php if ($msg_sent): ?>
                <div style="background: var(--pink-subtle); border: 1px solid var(--pink-primary); color: var(--pink-primary); padding: 1.25rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                    Thank you! Your message has been received. Our concierge team will reach out shortly.
                </div>
            <?php endif; ?>

            <form method="POST" action="contact.php">
                <input type="hidden" name="send_inquiry" value="1">
                
                <div class="grid grid-2" style="gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Your Name</label>
                        <input type="text" name="name" required placeholder="Elena Rostova" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" required placeholder="elena@domain.com" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Inquiry Topic</label>
                    <select name="topic" class="form-control">
                        <option value="Product Details">Product Specification &amp; Sizing</option>
                        <option value="Bespoke Monogramming">Custom Monogramming</option>
                        <option value="Order Tracking">Order &amp; Shipment Tracking</option>
                        <option value="Warranty Repair">Lifetime Care &amp; Warranty</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Your Message</label>
                    <textarea name="message" rows="5" required placeholder="How may our concierge assist you today?" class="form-control"></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">
                    Send Message to Concierge
                </button>
            </form>
        </div>

        <!-- Boutique Locations Right -->
        <div>
            <h2 class="font-serif" style="font-size: 1.8rem; margin-bottom: 1.5rem; color: var(--text-main);">Global Flagship Boutiques</h2>

            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1.75rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--pink-primary);">Paris Atelier &amp; Flagship</h3>
                        <span style="font-size: 0.75rem; color: var(--text-muted); background: var(--bg-card); padding: 0.2rem 0.6rem; border-radius: var(--radius-full);">Open 10 AM - 7 PM</span>
                    </div>
                    <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
                        18 Rue du Faubourg Saint-Honoré, 75008 Paris, France<br>
                        Phone: +33 1 42 68 55 00 &nbsp;•&nbsp; Email: paris@auracuir.com
                    </p>
                </div>

                <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1.75rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--pink-primary);">Milan Quadrilatero Showroom</h3>
                        <span style="font-size: 0.75rem; color: var(--text-muted); background: var(--bg-card); padding: 0.2rem 0.6rem; border-radius: var(--radius-full);">Open 10 AM - 7 PM</span>
                    </div>
                    <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
                        Via Montenapoleone 14, 20121 Milano, Italy<br>
                        Phone: +39 02 7600 4812 &nbsp;•&nbsp; Email: milano@auracuir.com
                    </p>
                </div>

                <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1.75rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--pink-primary);">New York Madison Avenue</h3>
                        <span style="font-size: 0.75rem; color: var(--text-muted); background: var(--bg-card); padding: 0.2rem 0.6rem; border-radius: var(--radius-full);">Open 10 AM - 6 PM</span>
                    </div>
                    <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
                        785 Madison Ave, New York, NY 10021, USA<br>
                        Phone: +1 212 535 9100 &nbsp;•&nbsp; Email: ny@auracuir.com
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Accordion Section -->
    <div id="faq" style="margin-top: 6rem;">
        <div style="text-align: center; margin-bottom: 3.5rem;">
            <span class="section-subtitle">Client Support</span>
            <h2 class="section-title">Frequently Asked Questions</h2>
        </div>

        <div style="max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; gap: 1.25rem;">
            <details style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1.5rem; cursor: pointer;">
                <summary style="font-weight: 700; font-size: 1.05rem; color: var(--pink-primary);">How do I care for full-grain calfskin leather?</summary>
                <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.7; margin-top: 1rem;">
                    We recommend conditioning your leather bag every 6 months with a natural organic beeswax or lanolin-based cream. Keep away from direct heat and water. Store in the complimentary silk dust bag provided.
                </p>
            </details>

            <details style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1.5rem; cursor: pointer;">
                <summary style="font-weight: 700; font-size: 1.05rem; color: var(--pink-primary);">What are the shipping times and costs?</summary>
                <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.7; margin-top: 1rem;">
                    We offer complimentary DHL Express Air shipping on all orders over $200. Orders under $200 carry a flat $25 express fee. Delivery typically takes 2-4 business days worldwide.
                </p>
            </details>

            <details style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1.5rem; cursor: pointer;">
                <summary style="font-weight: 700; font-size: 1.05rem; color: var(--pink-primary);">What is your return &amp; exchange policy?</summary>
                <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.7; margin-top: 1rem;">
                    You may return or exchange any unused item in its original condition within 30 days of receipt. We provide complimentary return shipping labels upon request to our concierge.
                </p>
            </details>

            <details style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1.5rem; cursor: pointer;">
                <summary style="font-weight: 700; font-size: 1.05rem; color: var(--pink-primary);">Do you offer bespoke gold monogramming?</summary>
                <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.7; margin-top: 1rem;">
                    Yes, we offer complimentary hot-foil rose gold monogramming (up to 3 initials) on the interior leather tab of all Marquise Totes and Satchels.
                </p>
            </details>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
