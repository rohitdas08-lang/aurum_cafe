<?php 
$pageTitle = "Aurum Cafe — Cinematic Luxury Culinary Experience";

include("includes/header.php");
include("navbar.php");

/* =========================================================
AURUM MENU COLLECTION
========================================================= */
$aurumShellMenuCollection = [

    [
        "theme"       => "aurum-shell-breakfast",
        "eyebrow"     => "Morning Experience",
        "title"       => "Luxury Breakfast Collection",
        "description" => "Freshly curated breakfast experiences crafted with premium ingredients, elegant presentation, and refined morning hospitality.",
        "features"    => [
            "Artisan Morning Specials",
            "Luxury Coffee Pairings",
            "Fresh Premium Ingredients"
        ],
        "count"       => "60+ Curated Dishes",
        "link"        => "breakfast.php",
        "badge"       => "Chef Recommended"
    ],

    [
        "theme"       => "aurum-shell-lunch",
        "eyebrow"     => "Midday Dining",
        "title"       => "Global Lunch Experience",
        "description" => "International lunch creations designed around modern culinary artistry, immersive hospitality, and balanced gourmet flavors.",
        "features"    => [
            "International Main Courses",
            "Luxury Culinary Pairings",
            "Refined Dining Presentation"
        ],
        "count"       => "60+ Curated Dishes",
        "link"        => "lunch.php",
        "badge"       => "Guest Favorite"
    ],

    [
        "theme"       => "aurum-shell-dinner",
        "eyebrow"     => "Evening Luxury",
        "title"       => "Cinematic Dinner Collection",
        "description" => "Experience immersive evening dining inspired by luxury hospitality, elegant ambience, and Michelin-level culinary presentation.",
        "features"    => [
            "Luxury Fine Dining",
            "Signature Chef Specials",
            "Immersive Evening Experience"
        ],
        "count"       => "60+ Curated Dishes",
        "link"        => "dinner.php",
        "badge"       => "Luxury Signature"
    ],

    [
        "theme"       => "aurum-shell-dessert",
        "eyebrow"     => "Sweet Collection",
        "title"       => "Artisan Dessert Experience",
        "description" => "Handcrafted desserts designed to deliver refined sweetness, elegant presentation, and unforgettable premium café moments.",
        "features"    => [
            "Luxury Dessert Artistry",
            "Premium Sweet Pairings",
            "Modern Café Experience"
        ],
        "count"       => "40+ Signature Desserts",
        "link"        => "desserts.php",
        "badge"       => "Signature Collection"
    ]

];

/* =========================================================
AURUM FEATURES
========================================================= */
$aurumShellFeatureCollection = [

    [
        "icon"  => "🍽️",
        "title" => "Premium Ingredients",
        "text"  => "Carefully selected ingredients sourced to deliver refined flavors and luxury culinary consistency."
    ],

    [
        "icon"  => "👨‍🍳",
        "title" => "International Culinary Vision",
        "text"  => "Inspired by Michelin-level hospitality and modern global culinary artistry."
    ],

    [
        "icon"  => "☕",
        "title" => "Luxury Coffee Culture",
        "text"  => "Curated coffee experiences inspired by premium international café standards."
    ],

    [
        "icon"  => "✨",
        "title" => "Immersive Dining Atmosphere",
        "text"  => "Elegant ambience, cinematic presentation, and unforgettable hospitality moments."
    ]

];

/* =========================================================
GLOBAL CUISINE
========================================================= */
$aurumShellCuisineCollection = [

    [
        "name"  => "Italian",
        "text"  => "Luxury pasta, artisan sauces, and refined European dining experiences."
    ],

    [
        "name"  => "Japanese",
        "text"  => "Minimal culinary elegance inspired by modern Japanese hospitality."
    ],

    [
        "name"  => "Indian Fusion",
        "text"  => "Modern flavors blending authentic Indian spices with premium presentation."
    ],

    [
        "name"  => "French",
        "text"  => "Classic culinary sophistication inspired by luxury European dining."
    ]

];
?>

<!-- =========================================================
AURUM SHELL HERO
========================================================= -->
<section class="aurum-shell-menu-hero">

    <!-- BACKGROUND -->
    <div class="aurum-shell-menu-gradient"></div>
    <div class="aurum-shell-menu-grid"></div>
    <div class="aurum-shell-menu-glow"></div>

    <div class="aurum-shell-container">

        <div class="aurum-shell-menu-hero-layout">

            <!-- =========================================
            LEFT CONTENT
            ========================================== -->
            <div class="aurum-shell-menu-copy reveal-fade-up">

                <div class="aurum-shell-menu-copy-stack">

                    <span class="aurum-shell-menu-eyebrow">

                        Michelin Inspired • Luxury Culinary Art • Premium Hospitality

                    </span>

                    <h1 class="aurum-shell-menu-title">

                        Explore A
                        Luxury Culinary
                        Universe

                    </h1>

                    <p class="aurum-shell-menu-description">

                        Discover immersive dining experiences,
                        handcrafted culinary artistry,
                        luxury café culture,
                        and cinematic hospitality designed
                        around unforgettable moments.

                    </p>

                    <!-- ACTIONS -->
                    <div class="aurum-shell-menu-actions">

                        <a href="#aurum-shell-curated-menu"
                           class="aurum-shell-btn-primary">

                            Explore Collection

                        </a>

                        <a href="reservation.php"
                           class="aurum-shell-btn-secondary">

                            Reserve Experience

                        </a>

                    </div>

                    <!-- STATS -->
                    <div class="aurum-shell-menu-stats">

                        <article class="aurum-shell-menu-stat-card">

                            <h3>
                                230+
                            </h3>

                            <span>
                                Curated Dishes
                            </span>

                        </article>

                        <article class="aurum-shell-menu-stat-card">

                            <h3>
                                50+
                            </h3>

                            <span>
                                Signature Recipes
                            </span>

                        </article>

                        <article class="aurum-shell-menu-stat-card">

                            <h3>
                                4.9★
                            </h3>

                            <span>
                                Guest Experience
                            </span>

                        </article>

                    </div>

                </div>

            </div>

            <!-- =========================================
            RIGHT VISUAL
            ========================================== -->
            <div class="aurum-shell-menu-visual reveal-fade-left">

                <div class="aurum-shell-menu-visual-panel">

                    <div class="aurum-shell-menu-floating-card floating-slow">

                        <span>

                            ✨ Signature Culinary Experience

                        </span>

                        <h3>

                            Culinary Art
                            Crafted Around Emotion

                        </h3>

                        <p>

                            International inspiration,
                            immersive hospitality,
                            cinematic ambience,
                            and refined presentation.

                        </p>

                    </div>

                    <div class="aurum-shell-menu-mini-badge floating-medium">

                        Premium Fine Dining Experience

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
CURATED MENU
========================================================= -->
<section 
    class="aurum-shell-curated-menu section-reveal"
    id="aurum-shell-curated-menu"
>

    <div class="aurum-shell-container">

        <div class="aurum-shell-split-layout">

            <!-- LEFT INTRO -->
            <div class="aurum-shell-section-intro reveal-fade-right">

                <span class="aurum-shell-section-tag">

                    Curated Culinary Collection

                </span>

                <h2>

                    Discover Experiences
                    Crafted Around
                    Luxury Dining

                </h2>

                <p>

                    Every menu category at Aurum
                    is designed to deliver immersive hospitality,
                    elegant culinary storytelling,
                    and premium international dining experiences.

                </p>

            </div>

            <!-- RIGHT GRID -->
            <div class="aurum-shell-section-content">

                <div class="aurum-shell-menu-card-grid">

                    <?php foreach($aurumShellMenuCollection as $index => $menu): ?>

                        <article 
                            class="aurum-shell-menu-card <?= $menu['theme']; ?> reveal-fade-up delay-<?= $index; ?>"
                        >

                            <div class="aurum-shell-menu-card-content">

                                <!-- TOP -->
                                <div class="aurum-shell-menu-card-top">

                                    <span class="aurum-shell-menu-label">

                                        <?= $menu['eyebrow']; ?>

                                    </span>

                                    <span class="aurum-shell-menu-badge">

                                        <?= $menu['badge']; ?>

                                    </span>

                                </div>

                                <!-- TITLE -->
                                <h3>

                                    <?= $menu['title']; ?>

                                </h3>

                                <!-- DESCRIPTION -->
                                <p>

                                    <?= $menu['description']; ?>

                                </p>

                                <!-- FEATURES -->
                                <ul class="aurum-shell-menu-feature-list">

                                    <?php foreach($menu['features'] as $feature): ?>

                                        <li>

                                            <?= $feature; ?>

                                        </li>

                                    <?php endforeach; ?>

                                </ul>

                                <!-- FOOTER -->
                                <div class="aurum-shell-menu-footer">

                                    <span class="aurum-shell-menu-count">

                                        <?= $menu['count']; ?>

                                    </span>

                                    <a href="<?= $menu['link']; ?>"
                                       class="aurum-shell-menu-link">

                                        Explore Menu

                                    </a>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
CHEF EXPERIENCE
========================================================= -->
<section class="aurum-shell-chef-philosophy">

    <div class="aurum-shell-container">

        <div class="aurum-shell-cinematic-layout">

            <!-- VISUAL -->
            <div class="aurum-shell-visual-column reveal-fade-right">

                <div class="aurum-shell-chef-panel">

                    <div class="aurum-shell-chef-overlay">

                        <span>

                            Michelin-Level Inspiration

                        </span>

                        <h3>

                            Culinary Philosophy
                            Crafted Around Luxury

                        </h3>

                    </div>

                </div>

            </div>

            <!-- CONTENT -->
            <div class="aurum-shell-content-column reveal-fade-left">

                <span class="aurum-shell-section-tag">

                    Culinary Philosophy

                </span>

                <h2>

                    Designed For
                    Refined Dining
                    Experiences

                </h2>

                <p>

                    Every dish at Aurum Cafe is carefully curated
                    to balance presentation,
                    flavor,
                    texture,
                    and cinematic hospitality experiences.

                </p>

                <p>

                    Inspired by modern international restaurants,
                    luxury café culture,
                    and immersive culinary artistry.

                </p>

                <div class="aurum-shell-content-actions">

                    <a href="reservation.php"
                       class="aurum-shell-btn-primary">

                        Reserve Experience

                    </a>

                    <a href="chef.php"
                       class="aurum-shell-btn-secondary">

                        Meet Our Chef

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
GLOBAL CUISINE
========================================================= -->
<section class="aurum-shell-global-cuisine section-reveal">

    <div class="aurum-shell-container">

        <div class="aurum-shell-split-layout">

            <!-- LEFT -->
            <div class="aurum-shell-section-intro reveal-fade-right">

                <span class="aurum-shell-section-tag">

                    Global Culinary Influence

                </span>

                <h2>

                    Inspired By
                    International
                    Fine Dining
                    Culture

                </h2>

                <p>

                    Aurum blends luxury culinary artistry
                    with international hospitality inspiration
                    to create immersive premium dining experiences.

                </p>

            </div>

            <!-- RIGHT -->
            <div class="aurum-shell-section-content">

                <div class="aurum-shell-global-grid">

                    <?php foreach($aurumShellCuisineCollection as $index => $cuisine): ?>

                        <article 
                            class="aurum-shell-global-card reveal-fade-up delay-<?= $index; ?>"
                        >

                            <h3>

                                <?= $cuisine['name']; ?>

                            </h3>

                            <p>

                                <?= $cuisine['text']; ?>

                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
FEATURE EXPERIENCE
========================================================= -->
<section class="aurum-shell-luxury-features section-reveal">

    <div class="aurum-shell-container">

        <div class="aurum-shell-split-layout">

            <!-- LEFT -->
            <div class="aurum-shell-section-intro reveal-fade-right">

                <span class="aurum-shell-section-tag">

                    The Aurum Standard

                </span>

                <h2>

                    Built Around
                    Premium Hospitality
                    Experiences

                </h2>

                <p>

                    Every detail at Aurum is curated
                    to deliver cinematic hospitality,
                    refined presentation,
                    and luxury culinary consistency.

                </p>

            </div>

            <!-- RIGHT -->
            <div class="aurum-shell-section-content">

                <div class="aurum-shell-feature-grid">

                    <?php foreach($aurumShellFeatureCollection as $index => $feature): ?>

                        <article 
                            class="aurum-shell-feature-card reveal-fade-up delay-<?= $index; ?>"
                        >

                            <div class="aurum-shell-feature-icon">

                                <?= $feature['icon']; ?>

                            </div>

                            <h3>

                                <?= $feature['title']; ?>

                            </h3>

                            <p>

                                <?= $feature['text']; ?>

                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
FINAL CTA
========================================================= -->
<section class="aurum-shell-menu-final-cta">

    <div class="aurum-shell-container">

        <div class="aurum-shell-final-layout reveal-fade-up">

            <!-- LEFT -->
            <div class="aurum-shell-final-copy">

                <span class="aurum-shell-section-tag">

                    Luxury Culinary Experience

                </span>

                <h2>

                    Reserve Your
                    Cinematic Dining
                    Experience

                </h2>

                <p>

                    Discover handcrafted cuisine,
                    premium hospitality,
                    immersive ambience,
                    and unforgettable luxury dining moments.

                </p>

            </div>

            <!-- RIGHT -->
            <div class="aurum-shell-final-actions">

                <a href="reservation.php"
                   class="aurum-shell-btn-primary">

                    Reserve Now

                </a>

                <a href="contact.php"
                   class="aurum-shell-btn-secondary">

                    Contact Us

                </a>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
SCROLL REVEAL SCRIPT
========================================================= -->
<script>

document.addEventListener("DOMContentLoaded", () => {

    const revealElements = document.querySelectorAll(
        ".section-reveal, .reveal-fade-up, .reveal-fade-left, .reveal-fade-right"
    );

    const revealOnScroll = () => {

        revealElements.forEach((element) => {

            const windowHeight = window.innerHeight;

            const revealTop =
            element.getBoundingClientRect().top;

            if(revealTop < windowHeight - 100){

                element.classList.add("active");

            }

        });

    };

    revealOnScroll();

    window.addEventListener("scroll", revealOnScroll);

});

</script>

<?php include("includes/footer.php"); ?>