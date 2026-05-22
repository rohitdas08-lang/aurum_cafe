<?php

declare(strict_types=1);

$pageTitle = "Luxury Services - Aurum Cafe";

include("includes/header.php");
include("navbar.php");

/*
=========================================================
SERVICES DATA
=========================================================
*/

$services = [

    [
        'icon' => '🍽️',
        'title' => 'Fine Dining Experience',
        'description' =>
            'Luxury culinary experiences crafted with cinematic ambience and premium hospitality.'
    ],

    [
        'icon' => '☕',
        'title' => 'Premium Coffee Experience',
        'description' =>
            'International coffee culture blended with handcrafted beverages and luxury presentation.'
    ],

    [
        'icon' => '❤️',
        'title' => 'Couple Dining',
        'description' =>
            'Romantic luxury seating, elegant lighting, and unforgettable premium dining moments.'
    ],

    [
        'icon' => '🎉',
        'title' => 'Private Events',
        'description' =>
            'Luxury event hosting with immersive atmosphere and premium hospitality arrangements.'
    ],

    [
        'icon' => '🎂',
        'title' => 'Birthday Celebrations',
        'description' =>
            'Cinematic birthday experiences designed with elegant ambience and memorable setups.'
    ],

    [
        'icon' => '💼',
        'title' => 'Business Meetings',
        'description' =>
            'Modern luxury café environment designed for meetings, networking, and discussions.'
    ],

    [
        'icon' => '👨‍🍳',
        'title' => 'Chef Special Dining',
        'description' =>
            'Exclusive chef-curated dining experiences featuring signature luxury dishes.'
    ],

    [
        'icon' => '🍰',
        'title' => 'Luxury Desserts',
        'description' =>
            'Premium handcrafted desserts inspired by international luxury café aesthetics.'
    ],

    [
        'icon' => '⚡',
        'title' => 'Fast Table Reservation',
        'description' =>
            'Seamless luxury reservation system built for smooth and premium guest experiences.'
    ],

    [
        'icon' => '👑',
        'title' => 'VIP Hospitality',
        'description' =>
            'Personalized premium hospitality experience with luxury guest treatment.'
    ],

    [
        'icon' => '🌙',
        'title' => 'Outdoor Dining',
        'description' =>
            'Elegant outdoor luxury seating with cinematic lighting and premium atmosphere.'
    ],

    [
        'icon' => '🎵',
        'title' => 'Live Music Nights',
        'description' =>
            'Immersive live music evenings designed to elevate luxury dining experiences.'
    ]

];

?>

<main class="aurum-services-page">

    <!-- =====================================================
    HERO SECTION
    ====================================================== -->

    <section class="aurum-services-hero">

        <div class="aurum-services-glow"></div>

        <div class="container">

            <div class="aurum-services-breadcrumb reveal-up">

                <a href="index.php">

                    Home

                </a>

                <span>/</span>

                <span>

                    Luxury Services

                </span>

            </div>

            <div class="aurum-services-hero-content reveal-up">

                <span class="aurum-services-eyebrow">

                    INTERNATIONAL HOSPITALITY EXPERIENCE

                </span>

                <h1 class="aurum-services-title">

                    Luxury Hospitality
                    Crafted Around
                    Human Experience

                </h1>

                <p class="aurum-services-description">

                    Aurum Cafe combines cinematic hospitality,
                    luxury ambience,
                    handcrafted culinary artistry,
                    and premium guest experiences
                    inspired by the world’s finest hospitality brands.

                </p>

                <div class="aurum-services-hero-buttons">

                    <a
                        href="reservation.php"
                        class="aurum-primary-button"
                    >

                        Reserve Table

                    </a>

                    <a
                        href="menu.php"
                        class="aurum-secondary-button"
                    >

                        Explore Menu

                    </a>

                </div>

            </div>

        </div>

    </section>

    <!-- =====================================================
    INTRO SECTION
    ====================================================== -->

    <section class="aurum-services-intro">

        <div class="container">

            <div class="aurum-services-intro-layout">

                <div class="aurum-services-intro-content reveal-left">

                    <span class="aurum-section-tag">

                        LUXURY HOSPITALITY PHILOSOPHY

                    </span>

                    <h2>

                        Designed To Feel
                        Cinematic,
                        Elegant,
                        And Memorable

                    </h2>

                    <p>

                        Every Aurum Cafe experience is carefully crafted
                        around emotional atmosphere,
                        premium hospitality,
                        modern luxury aesthetics,
                        and unforgettable guest experiences.

                    </p>

                    <p>

                        From elegant couple dining
                        to premium private celebrations,
                        every detail reflects sophistication,
                        comfort,
                        and cinematic luxury.

                    </p>

                </div>

                <div class="aurum-services-intro-image reveal-right">

                    <img
                        src="assets/images/services-intro.jpg"
                        alt="Luxury Hospitality"
                    >

                </div>

            </div>

        </div>

    </section>

    <!-- =====================================================
    SERVICES GRID
    ====================================================== -->

    <section class="aurum-services-grid-section">

        <div class="container">

            <div class="aurum-section-heading reveal-up">

                <span>

                    PREMIUM EXPERIENCES

                </span>

                <h2>

                    Explore Our
                    Luxury Hospitality
                    Services

                </h2>

            </div>

            <div class="aurum-services-grid">

                <?php foreach ($services as $service) : ?>

                    <article
                        class="aurum-service-card reveal-up"
                    >

                        <div class="aurum-service-border"></div>

                        <div class="aurum-service-icon">

                            <?= htmlspecialchars($service['icon']); ?>

                        </div>

                        <h3>

                            <?= htmlspecialchars($service['title']); ?>

                        </h3>

                        <p>

                            <?= htmlspecialchars($service['description']); ?>

                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <!-- =====================================================
    PREMIUM EXPERIENCE SECTION
    ====================================================== -->

    <section class="aurum-premium-experience">

        <div class="container">

            <div class="aurum-premium-layout">

                <div class="aurum-premium-image reveal-left">

                    <img
                        src="assets/images/premium-experience.jpg"
                        alt="Premium Experience"
                    >

                </div>

                <div class="aurum-premium-content reveal-right">

                    <div class="aurum-floating-glass-card">

                        <span>

                            PREMIUM ATMOSPHERE

                        </span>

                        <h2>

                            International
                            Luxury Café
                            Experience

                        </h2>

                        <p>

                            Inspired by luxury hospitality brands,
                            Aurum Cafe delivers cinematic ambience,
                            premium seating,
                            immersive dining,
                            and unforgettable hospitality experiences.

                        </p>

                        <a
                            href="reservation.php"
                            class="aurum-primary-button"
                        >

                            Experience Luxury

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- =====================================================
    PRIVATE EVENTS
    ====================================================== -->

    <section class="aurum-private-events">

        <div class="container">

            <div class="aurum-section-heading reveal-up">

                <span>

                    PRIVATE EXPERIENCES

                </span>

                <h2>

                    Luxury Events
                    Designed Around
                    Your Moments

                </h2>

            </div>

            <div class="aurum-private-grid">

                <article class="aurum-private-card reveal-up">

                    <h3>

                        Romantic Dinner Setup

                    </h3>

                    <p>

                        Elegant lighting,
                        premium seating,
                        and cinematic ambience
                        crafted for unforgettable evenings.

                    </p>

                </article>

                <article class="aurum-private-card reveal-up">

                    <h3>

                        Birthday Celebrations

                    </h3>

                    <p>

                        Premium birthday experiences
                        designed with luxury décor,
                        immersive atmosphere,
                        and hospitality excellence.

                    </p>

                </article>

                <article class="aurum-private-card reveal-up">

                    <h3>

                        Corporate Meetings

                    </h3>

                    <p>

                        Sophisticated luxury café spaces
                        designed for professional meetings
                        and executive hospitality experiences.

                    </p>

                </article>

            </div>

        </div>

    </section>

    <!-- =====================================================
    WHY CHOOSE AURUM
    ====================================================== -->

    <section class="aurum-why-choose">

        <div class="container">

            <div class="aurum-section-heading reveal-up">

                <span>

                    WHY CHOOSE AURUM

                </span>

                <h2>

                    Built Around
                    Premium Hospitality
                    Standards

                </h2>

            </div>

            <div class="aurum-why-grid">

                <div class="aurum-why-card reveal-up">

                    <h3>

                        Luxury Atmosphere

                    </h3>

                    <p>

                        Cinematic ambience,
                        elegant interiors,
                        and immersive luxury hospitality.

                    </p>

                </div>

                <div class="aurum-why-card reveal-up">

                    <h3>

                        International Experience

                    </h3>

                    <p>

                        Hospitality inspired by premium
                        international café and restaurant experiences.

                    </p>

                </div>

                <div class="aurum-why-card reveal-up">

                    <h3>

                        Premium Service Quality

                    </h3>

                    <p>

                        Personalized guest experiences
                        with refined luxury hospitality systems.

                    </p>

                </div>

                <div class="aurum-why-card reveal-up">

                    <h3>

                        Modern Luxury Dining

                    </h3>

                    <p>

                        Signature cuisine,
                        premium beverages,
                        and luxury guest experiences.

                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- =====================================================
    STATS SECTION
    ====================================================== -->

    <section class="aurum-stats-section">

        <div class="container">

            <div class="aurum-stats-grid">

                <div class="aurum-stat-card reveal-up">

                    <h2
                        class="counter"
                        data-target="15000"
                    >

                        0

                    </h2>

                    <p>

                        Happy Guests

                    </p>

                </div>

                <div class="aurum-stat-card reveal-up">

                    <h2
                        class="counter"
                        data-target="120"
                    >

                        0

                    </h2>

                    <p>

                        Signature Dishes

                    </p>

                </div>

                <div class="aurum-stat-card reveal-up">

                    <h2
                        class="counter"
                        data-target="500"
                    >

                        0

                    </h2>

                    <p>

                        Luxury Events

                    </p>

                </div>

                <div class="aurum-stat-card reveal-up">

                    <h2
                        class="counter"
                        data-target="4900"
                    >

                        0

                    </h2>

                    <p>

                        Premium Reviews

                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- =====================================================
    TESTIMONIALS
    ====================================================== -->

    <section class="aurum-testimonials">

        <div class="container">

            <div class="aurum-section-heading reveal-up">

                <span>

                    GUEST EXPERIENCES

                </span>

                <h2>

                    What Our
                    Luxury Guests Say

                </h2>

            </div>

            <div class="aurum-testimonial-grid">

                <article class="aurum-testimonial-card reveal-up">

                    <p>

                        “The atmosphere feels cinematic,
                        luxurious,
                        and emotionally immersive.
                        One of the best hospitality experiences.”

                    </p>

                    <h4>

                        — Premium Guest

                    </h4>

                </article>

                <article class="aurum-testimonial-card reveal-up">

                    <p>

                        “From the ambience
                        to the hospitality,
                        everything feels world-class
                        and beautifully curated.”

                    </p>

                    <h4>

                        — Luxury Dining Visitor

                    </h4>

                </article>

                <article class="aurum-testimonial-card reveal-up">

                    <p>

                        “Perfect destination for couple dining,
                        celebrations,
                        and unforgettable premium experiences.”

                    </p>

                    <h4>

                        — Aurum Experience Member

                    </h4>

                </article>

            </div>

        </div>

    </section>

    <!-- =====================================================
    FINAL CTA
    ====================================================== -->

    <section class="aurum-services-cta">

        <div class="container">

            <div class="aurum-services-cta-box reveal-up">

                <div class="aurum-cta-glow"></div>

                <span>

                    EXPERIENCE AURUM CAFE

                </span>

                <h2>

                    Reserve Your
                    Premium Hospitality
                    Experience

                </h2>

                <p>

                    Discover cinematic luxury dining,
                    premium ambience,
                    immersive hospitality,
                    and unforgettable moments.

                </p>

                <div class="aurum-services-cta-buttons">

                    <a
                        href="reservation.php"
                        class="aurum-primary-button"
                    >

                        Reserve Table

                    </a>

                    <a
                        href="contact.php"
                        class="aurum-secondary-button"
                    >

                        Contact Us

                    </a>

                    <a
                        href="menu.php"
                        class="aurum-secondary-button"
                    >

                        Explore Menu

                    </a>

                </div>

            </div>

        </div>

    </section>

</main>

<!-- =========================================================
COUNTER SCRIPT
========================================================= -->

<script>

document.addEventListener('DOMContentLoaded', () => {

    /*
    =====================================================
    COUNTER
    =====================================================
    */

    const counters =
        document.querySelectorAll('.counter');

    counters.forEach((counter) => {

        const updateCounter = () => {

            const target =
                Number(counter.dataset.target);

            const current =
                Number(counter.innerText);

            const increment =
                target / 120;

            if (current < target) {

                counter.innerText =
                    `${Math.ceil(current + increment)}`;

                setTimeout(updateCounter, 15);

            }

            else {

                counter.innerText =
                    target.toLocaleString();
            }
        };

        updateCounter();
    });

    /*
    =====================================================
    REVEAL ANIMATION
    =====================================================
    */

    const revealElements =
        document.querySelectorAll(
            '.reveal-up, .reveal-left, .reveal-right'
        );

    const observer =
        new IntersectionObserver(

            (entries) => {

                entries.forEach((entry) => {

                    if (entry.isIntersecting) {

                        entry.target.classList.add(
                            'active'
                        );
                    }
                });
            },

            {
                threshold: 0.15
            }
        );

    revealElements.forEach((element) => {

        observer.observe(element);
    });

});

</script>

<?php include("includes/footer.php"); ?>