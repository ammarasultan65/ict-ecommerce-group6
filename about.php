<?php
/**
 * About Us Page (about.php)
 * Presents Parfumanto's boutique story, mission & vision in the signature split-section style,
 * plus the 7-member Group 12 project team section.
 */

$page_title = 'About Us';
$active_nav = 'about';
require_once __DIR__ . '/includes/header.php';

// Static team array for all 7 Group 12 members (easy to update with real photos/names)
$team_members = [
    ['initials' => 'EV', 'name' => 'Elena Vance',      'role' => 'Creative Director & Founder'],
    ['initials' => 'LM', 'name' => 'Lucas Moreau',     'role' => 'Head of Olfactory Curation'],
    ['initials' => 'SR', 'name' => 'Sofia Rossi',      'role' => 'Lead UI / Brand Designer'],
    ['initials' => 'AK', 'name' => 'Amir Khan',        'role' => 'Full-Stack PHP Lead'],
    ['initials' => 'CH', 'name' => 'Chloe Laurent',    'role' => 'Database Architect'],
    ['initials' => 'ND', 'name' => 'Noah Sterling',    'role' => 'Client Concierge & QA'],
    ['initials' => 'MZ', 'name' => 'Maya Lin',         'role' => 'Editorial & Journal Lead'],
];
?>

<!-- Page Title Banner -->
<section class="page-banner">
    <img src="<?php echo BASE_URL; ?>/assets/images/hero-1.jpg" alt="" class="page-banner-bg" aria-hidden="true">
    <div class="container">
        <span class="eyebrow-label">OUR MAISON</span>
        <h1>The Spirit of Parfumanto</h1>
        <p>Founded on the belief that scent is memory made tangible&mdash;quiet, enduring, and deeply personal.</p>
    </div>
</section>

<!-- Split Section Story (matches Home page split layout) -->
<section class="split-feature" style="margin-top:0;">
    <div class="split-grid">
        <div class="split-content" data-reveal>
            <span class="eyebrow-label">OUR STORY</span>
            <h2>Crafted for quiet distinction.</h2>
            <p>
                Parfumanto began as an intimate salon dedicated to independent houses and iconic classic flacons alike.
                We select only authentic, small-batch and heritage creations that unfold with grace across hours rather than minutes.
            </p>
            <a href="<?php echo BASE_URL; ?>/shop.php" class="btn btn-ivory">DISCOVER THE ARCHIVE &rarr;</a>
        </div>
        <div class="split-media" data-reveal="image">
            <img src="<?php echo BASE_URL; ?>/assets/images/split-flower.jpg" alt="Ivory peony bloom on burgundy silk">
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="section-pad">
    <div class="container">
        <div class="section-heading-wrap" data-reveal>
            <span class="section-heading-line"></span>
            <h2 class="section-heading">MISSION &amp; VISION</h2>
            <span class="section-heading-line"></span>
        </div>

        <div class="product-detail-grid" style="gap:32px;">
            <div class="luxury-card" data-reveal data-delay="0">
                <span class="eyebrow-label">OUR MISSION</span>
                <h3 style="font-size:1.7rem;margin:10px 0 12px;">Authenticity in Every Drop</h3>
                <p style="color:var(--text-muted);">
                    To bring discerning collectors 100% genuine luxury fragrances sourced directly from authorized ateliers,
                    paired with thoughtful editorial guidance and effortless concierge service.
                </p>
            </div>
            <div class="luxury-card" data-reveal data-delay="120">
                <span class="eyebrow-label">OUR VISION</span>
                <h3 style="font-size:1.7rem;margin:10px 0 12px;">A Slower Way to Wear Scent</h3>
                <p style="color:var(--text-muted);">
                    We envision a sanctuary free from clutter&mdash;where selecting a perfume feels like visiting a private library
                    of botanicals, resins, and timeless craftsmanship.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section (All 7 Group 12 Members) -->
<section class="section-pad" style="background-color:var(--cream);border-top:1px solid var(--border-light);">
    <div class="container">
        <div class="section-heading-wrap" data-reveal>
            <span class="section-heading-line"></span>
            <h2 class="section-heading">THE CURATORS (GROUP 12)</h2>
            <span class="section-heading-line"></span>
        </div>

        <div class="team-grid">
            <?php foreach ($team_members as $idx => $member): ?>
                <article class="team-card" data-reveal data-delay="<?php echo $idx * 80; ?>">
                    <div class="team-avatar" aria-hidden="true">
                        <?php echo e($member['initials']); ?>
                    </div>
                    <h3 style="font-size:1.3rem;margin-bottom:4px;"><?php echo e($member['name']); ?></h3>
                    <p style="font-size:0.75rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--text-muted);">
                        <?php echo e($member['role']); ?>
                    </p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
