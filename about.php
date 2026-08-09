<?php
require_once __DIR__ . '/includes/header.php';
?>

<!-- About Hero Section -->
<div class="hero" style="padding: 5rem 0 6rem;">
    <div class="container" style="text-align: center;">
        <span class="hero-tag">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            </svg>
            Tuscan Atelier Heritage
        </span>
        <h1 class="hero-title" style="font-size: 3.5rem;">
            The House of <span>Aura &amp; Cuir</span>
        </h1>
        <p class="hero-desc" style="margin: 0 auto 2rem; max-width: 600px;">
            Born from a passion for sculptural leatherwork, timeless brown patinas, and soft blush elegance. Handcrafted in Florence for discerning women worldwide.
        </p>
    </div>
</div>

<div class="container" style="padding-bottom: 6rem;">
    <!-- Stat Counter Bar -->
    <div style="background: var(--bg-card); border: 1px solid var(--border-bright); border-radius: var(--radius-lg); padding: 3rem; margin-top: -3rem; position: relative; z-index: 10; display: grid; grid-template-columns: repeat(4, 1fr); gap: 2rem; text-align: center;">
        <div>
            <div style="font-size: 2.8rem; font-family: var(--font-serif); font-weight: 700; color: var(--pink-primary);">100%</div>
            <div style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; margin-top: 0.3rem;">Italian Full-Grain</div>
        </div>
        <div>
            <div style="font-size: 2.8rem; font-family: var(--font-serif); font-weight: 700; color: var(--pink-primary);">50K+</div>
            <div style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; margin-top: 0.3rem;">Global Collectors</div>
        </div>
        <div>
            <div style="font-size: 2.8rem; font-family: var(--font-serif); font-weight: 700; color: var(--pink-primary);">40+</div>
            <div style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; margin-top: 0.3rem;">Hours Per Bag</div>
        </div>
        <div>
            <div style="font-size: 2.8rem; font-family: var(--font-serif); font-weight: 700; color: var(--pink-primary);">Zero</div>
            <div style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; margin-top: 0.3rem;">Synthetic Plastics</div>
        </div>
    </div>

    <!-- Atelier Story Content Grid -->
    <div class="grid grid-2" style="gap: 4rem; align-items: center; margin-top: 6rem;">
        <div>
            <span class="section-subtitle">Our Philosophy</span>
            <h2 class="section-title">Where Leather Becomes Poetry</h2>
            <p style="color: var(--text-muted); line-height: 1.8; margin-top: 1.25rem;">
                At Aura &amp; Cuir, we believe a woman's handbag is not merely an accessory; it is a repository of her ambitions, memories, and personal elegance.
            </p>
            <p style="color: var(--text-muted); line-height: 1.8; margin-top: 1rem;">
                We reject mass-market synthetic trends in favor of natural vegetable-tanned hides. Our signature color palette pairs deep, rich espresso chocolate browns with subtle blush pink lining and brushed rose gold hardware.
            </p>
            <div style="margin-top: 2rem;">
                <a href="shop.php" class="btn btn-primary">Discover The Collection</a>
            </div>
        </div>

        <div style="border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--border-bright); box-shadow: var(--shadow-subtle);">
            <img src="https://images.unsplash.com/photo-1591561954557-26941169b49e?auto=format&fit=crop&w=800&q=80" alt="Master Leather Artisan" style="width: 100%; height: 480px; object-fit: cover;">
        </div>
    </div>

    <!-- Pillars of Excellence -->
    <div style="margin-top: 6rem;">
        <div style="text-align: center; margin-bottom: 3.5rem;">
            <span class="section-subtitle">Core Pillars</span>
            <h2 class="section-title">The Aura Standard</h2>
        </div>

        <div class="grid grid-3">
            <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2.5rem;">
                <div style="width: 50px; height: 50px; border-radius: var(--radius-md); background: var(--pink-subtle); border: 1px solid var(--pink-primary); color: var(--pink-primary); display: flex; align-items: center; justify-content: center; margin-bottom: 1.25rem;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 8v4l3 3"></path>
                    </svg>
                </div>
                <h3 class="font-serif" style="font-size: 1.3rem; margin-bottom: 0.5rem; color: var(--text-main);">Sustainable Tanning</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
                    Our hides are tanned using organic plant tannins and chestnut bark extracts, ensuring an eco-friendly lifecycle and natural fragrance.
                </p>
            </div>

            <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2.5rem;">
                <div style="width: 50px; height: 50px; border-radius: var(--radius-md); background: var(--pink-subtle); border: 1px solid var(--pink-primary); color: var(--pink-primary); display: flex; align-items: center; justify-content: center; margin-bottom: 1.25rem;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                    </svg>
                </div>
                <h3 class="font-serif" style="font-size: 1.3rem; margin-bottom: 0.5rem; color: var(--text-main);">Rose-Gold Hardware</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
                    Custom zinc alloy zippers, turn-locks, and chain links electroplated in genuine 18k rose gold for everlasting radiance.
                </p>
            </div>

            <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 2.5rem;">
                <div style="width: 50px; height: 50px; border-radius: var(--radius-md); background: var(--pink-subtle); border: 1px solid var(--pink-primary); color: var(--pink-primary); display: flex; align-items: center; justify-content: center; margin-bottom: 1.25rem;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                </div>
                <h3 class="font-serif" style="font-size: 1.3rem; margin-bottom: 0.5rem; color: var(--text-main);">Lifetime Craftsmanship</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
                    Every bag includes our lifetime repair warranty for zippers, stitching, and hardware, guaranteeing heirloom longevity.
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
