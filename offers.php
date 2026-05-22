<?php

$pageTitle = "Luxury Dining Offers - Aurum Cafe";

include("includes/header.php");
include("navbar.php");

/* =========================================================
CURATED OFFER COLLECTION
========================================================= */
$offers = [

    [
        "class"       => "couple-offer",
        "badge"       => "Most Loved Experience",
        "title"       => "Couple Signature Evening",
        "description" => "Luxury couple dining experience curated with handcrafted main courses, artisan desserts, candlelight atmosphere, and premium hospitality.",
        "price"       => "₹1299",
        "tag"         => "Romantic Dining",
        "includes"    => [
            "2 Signature Coffee",
            "2 Main Course Selection",
            "Luxury Dessert Pairing",
            "Reserved Couple Seating"
        ],
        "label"       => "Limited Evening Experience"
    ],

    [
        "class"       => "family-offer",
        "badge"       => "Weekend Favorite",
        "title"       => "Luxury Family Experience",
        "description" => "Curated family hospitality package inspired by premium dining culture, immersive atmosphere, and handcrafted global cuisine.",
        "price"       => "₹1999",
        "tag"         => "Family Dining",
        "includes"    => [
            "4 Premium Meals",
            "4 Signature Drinks",
            "3 Dessert Collection",
            "Luxury Family Seating"
        ],
        "label"       => "Weekend Exclusive"
    ],

    [
        "class"       => "executive-offer",
        "badge"       => "Executive Café",
        "title"       => "Work Café Experience",
        "description" => "Designed for modern professionals seeking premium coffee culture, calm hospitality, and immersive executive café atmosphere.",
        "price"       => "₹599",
        "tag"         => "Executive Lounge",
        "includes"    => [
            "Unlimited Artisan Coffee",
            "Premium Snack Pairing",
            "2-Hour Café Access",
            "Luxury Workspace Seating"
        ],
        "label"       => "Midday Luxury"
    ],

    [
        "class"       => "birthday-offer",
        "badge"       => "Celebration Experience",
        "title"       => "Birthday Dining Celebration",
        "description" => "Celebrate unforgettable birthday moments with cinematic hospitality, curated ambience, and premium luxury dining experiences.",
        "price"       => "Custom Experience",
        "tag"         => "Celebration Dining",
        "includes"    => [
            "Complimentary Celebration Cake",
            "Reserved Group Seating",
            "Luxury Hospitality Service",
            "Curated Celebration Setup"
        ],
        "label"       => "Exclusive Celebration"
    ],

    [
        "class"       => "coffee-offer",
        "badge"       => "Coffee Culture",
        "title"       => "Coffee Lovers Collection",
        "description" => "Discover artisan coffee culture inspired by international cafés with curated handcrafted beverages and premium café ambience.",
        "price"       => "Buy 1 Get 1",
        "tag"         => "Luxury Café",
        "includes"    => [
            "Selected Signature Coffee",
            "Premium Café Experience",
            "Artisan Roast Collection",
            "Limited-Time Experience"
        ],
        "label"       => "Only Today"
    ],

    [
        "class"       => "dessert-offer",
        "badge"       => "Sweet Experience",
        "title"       => "Luxury Dessert Collection",
        "description" => "Indulge in handcrafted dessert artistry designed around elegant sweetness, cinematic presentation, and premium café hospitality.",
        "price"       => "₹299",
        "tag"         => "Dessert Experience",
        "includes"    => [
            "Any 2 Artisan Desserts",
            "Premium Sweet Pairing",
            "Luxury Dessert Presentation",
            "Curated Café Atmosphere"
        ],
        "label"       => "Chef Recommended"
    ]

];

/* =========================================================
PROMOTIONAL EXPERIENCE
========================================================= */
$hospitalityFeatures = [

    [
        "icon"  => "✨",
        "title" => "Luxury Hospitality",
        "text"  => "Premium dining experiences inspired by international hospitality standards."
    ],

    [
        "icon"  => "🍷",
        "title" => "Curated Dining Moments",
        "text"  => "Every offer is crafted around immersive culinary storytelling and atmosphere."
    ],

    [
        "icon"  => "🌙",
        "title" => "Cinematic Atmosphere",
        "text"  => "Elegant ambience, luxury lighting, and unforgettable hospitality rhythm."
    ],

    [
        "icon"  => "👨‍🍳",
        "title" => "Chef-Crafted Experiences",
        "text"  => "Globally inspired culinary artistry curated by premium hospitality standards."
    ]

];

?>

<!-- =========================================================
CINEMATIC OFFERS HERO
========================================================= -->
<section class="aurum-offers-hero">

    <!-- BACKGROUND -->
    <div class="aurum-offers-gradient"></div>
    <div class="aurum-offers-light"></div>
    <div class="aurum-offers-noise"></div>
    <div class="aurum-offers-glow"></div>

    <div class="container">

        <div class="aurum-offers-hero-layout">

            <!-- =================================================
            LEFT CONTENT
            ================================================== -->
            <div class="aurum-offers-content reveal-fade-up">

                <span class="aurum-offers-tag">

                    Exclusive Dining Campaigns • Luxury Hospitality • Premium Culinary Experiences

                </span>

                <h1>

                    Curated Luxury
                    Dining Experiences

                </h1>

                <p>

                    Discover premium hospitality campaigns,
                    immersive fine-dining experiences,
                    curated seasonal offers,
                    and cinematic culinary moments crafted for unforgettable luxury dining.

                </p>

                <!-- ACTIONS -->
                <div class="aurum-offers-actions">

                    <a 
                        href="#aurum-offers-collection"
                        class="aurum-offers-btn primary"
                    >

                        Explore Offers

                    </a>

                    <a 
                        href="reservation.php"
                        class="aurum-offers-btn secondary"
                    >

                        Reserve Experience

                    </a>

                </div>

                <!-- STATS -->
                <div class="aurum-offers-stats">

                    <div class="aurum-offers-stat">

                        <h3>
                            20+
                        </h3>

                        <span>
                            Curated Experiences
                        </span>

                    </div>

                    <div class="aurum-offers-stat">

                        <h3>
                            Luxury
                        </h3>

                        <span>
                            Hospitality Standard
                        </span>

                    </div>

                    <div class="aurum-offers-stat">

                        <h3>
                            VIP
                        </h3>

                        <span>
                            Exclusive Campaigns
                        </span>

                    </div>

                </div>

            </div>

            <!-- =================================================
            RIGHT EXPERIENCE
            ================================================== -->
            <div class="aurum-offers-visual reveal-fade-left">

                <!-- FLOATING CARD -->
                <div class="aurum-offers-floating-card floating-slow">

                    <span>

                        ✨ Limited Luxury Experience

                    </span>

                    <h3>

                        Hospitality
                        Crafted Around Emotion

                    </h3>

                    <p>

                        Signature dining campaigns,
                        immersive hospitality,
                        luxury culinary storytelling,
                        and unforgettable experiences.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
PROMOTIONAL EXPERIENCE
========================================================= -->
<section class="aurum-offers-experience section-reveal">

    <div class="container">

        <div class="aurum-offers-experience-layout">

            <!-- LEFT -->
            <div class="aurum-offers-experience-content reveal-fade-right">

                <span class="aurum-section-tag">

                    Hospitality Campaign Philosophy

                </span>

                <h2>

                    Every Offer
                    Is Designed Around Experience

                </h2>

                <p>

                    Aurum's luxury offers are inspired by
                    premium hospitality platforms,
                    immersive fine-dining culture,
                    and cinematic culinary storytelling.

                </p>

                <!-- FEATURES -->
                <div class="aurum-offers-features">

                    <?php foreach($hospitalityFeatures as $feature): ?>

                        <div class="aurum-offers-feature">

                            <span>

                                <?= $feature['icon']; ?>

                            </span>

                            <div>

                                <h4>

                                    <?= $feature['title']; ?>

                                </h4>

                                <p>

                                    <?= $feature['text']; ?>

                                </p>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="aurum-offers-highlight reveal-fade-left">

                <span>

                    VIP Hospitality Experience

                </span>

                <h3>

                    Designed For
                    Modern Luxury Dining

                </h3>

                <p>

                    Exclusive campaigns,
                    immersive atmosphere,
                    elegant presentation,
                    and premium hospitality experiences curated around unforgettable dining moments.

                </p>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
OFFERS COLLECTION
========================================================= -->
<section 
    class="aurum-offers-collection section-reveal"
    id="aurum-offers-collection"
>

    <div class="container">

        <!-- HEADING -->
        <div class="aurum-section-heading center">

            <span class="aurum-section-tag">

                Curated Hospitality Campaigns

            </span>

            <h2>

                Discover Premium
                Dining Experiences

            </h2>

            <p>

                Every offer at Aurum Cafe is crafted
                to combine luxury hospitality,
                cinematic atmosphere,
                and premium culinary artistry.

            </p>

        </div>

        <!-- GRID -->
        <div class="aurum-offers-grid">

            <?php foreach($offers as $index => $offer): ?>

                <article 
                    class="aurum-offer-card <?= $offer['class']; ?> reveal-fade-up delay-<?= $index % 4; ?>"
                >

                    <!-- TOP -->
                    <div class="aurum-offer-top">

                        <span class="aurum-offer-badge">

                            <?= $offer['badge']; ?>

                        </span>

                        <span class="aurum-offer-tag">

                            <?= $offer['tag']; ?>

                        </span>

                    </div>

                    <!-- TITLE -->
                    <h3>

                        <?= $offer['title']; ?>

                    </h3>

                    <!-- DESCRIPTION -->
                    <p class="aurum-offer-description">

                        <?= $offer['description']; ?>

                    </p>

                    <!-- FEATURES -->
                    <ul class="aurum-offer-features">

                        <?php foreach($offer['includes'] as $feature): ?>

                            <li>

                                <?= $feature; ?>

                            </li>

                        <?php endforeach; ?>

                    </ul>

                    <!-- FOOTER -->
                    <div class="aurum-offer-footer">

                        <div class="aurum-offer-price-wrap">

                            <span>

                                Exclusive Offer

                            </span>

                            <h4>

                                <?= $offer['price']; ?>

                            </h4>

                        </div>

                        <div class="aurum-offer-label">

                            <?= $offer['label']; ?>

                        </div>

                    </div>

                    <!-- ACTION -->
                    <div class="aurum-offer-actions">

                        <a 
                            href="reservation.php"
                            class="aurum-offer-btn"
                        >

                            Claim Experience

                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<!-- =========================================================
LUXURY CTA
========================================================= -->
<section class="aurum-offers-cta section-reveal">

    <div class="container">

        <div class="aurum-offers-cta-box reveal-fade-up">

            <span>

                Exclusive Fine Dining Campaigns

            </span>

            <h2>

                Unlock Premium
                Hospitality Experiences

            </h2>

            <p>

                Reserve your curated luxury dining experience
                and discover immersive hospitality,
                cinematic ambience,
                and handcrafted culinary artistry.

            </p>

            <div class="aurum-offers-cta-actions">

                <a 
                    href="reservation.php"
                    class="aurum-offers-btn primary"
                >

                    Reserve Experience

                </a>

                <a 
                    href="menu.php"
                    class="aurum-offers-btn secondary"
                >

                    Explore Full Menu

                </a>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
SCROLL REVEAL SYSTEM
========================================================= -->
<script>

document.addEventListener("DOMContentLoaded", () => {

    /* =====================================================
    SCROLL REVEAL
    ===================================================== */
    const revealElements = document.querySelectorAll(

        ".section-reveal, .reveal-fade-up, .reveal-fade-left, .reveal-fade-right"

    );

    const revealOnScroll = () => {

        revealElements.forEach(element => {

            const windowHeight =
            window.innerHeight;

            const revealTop =
            element.getBoundingClientRect().top;

            if(revealTop < windowHeight - 100){

                element.classList.add("active");

            }

        });

    };

    revealOnScroll();

    window.addEventListener(
        "scroll",
        revealOnScroll
    );

});

</script>

<?php include("includes/footer.php"); ?>