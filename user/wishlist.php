<?php

declare(strict_types=1);

/*
=========================================================
AURUM CAFE
LUXURY WISHLIST DASHBOARD
FILE: /user/wishlist.php
=========================================================
*/

/*
=========================================================
SESSION
=========================================================
*/

if (session_status() === PHP_SESSION_NONE) {

    session_start();
}

/*
=========================================================
REQUIRE FILES
=========================================================
*/

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/user-auth.php';
require_once __DIR__ . '/../includes/user-session.php';

/*
=========================================================
LOGIN VALIDATION
=========================================================
*/

if (

    !isset($_SESSION['user_id'])

) {

    header(
        'Location: ../auth/login.php'
    );

    exit;
}

/*
=========================================================
CSRF TOKEN
=========================================================
*/

if (empty($_SESSION['csrf_token'])) {

    $_SESSION['csrf_token'] =
        bin2hex(random_bytes(32));
}

$csrfToken =
    $_SESSION['csrf_token'];

/*
=========================================================
USER
=========================================================
*/

$userName =
    $_SESSION['user_name']
    ?? 'Premium Guest';

/*
=========================================================
WISHLIST ITEMS
DATABASE READY STRUCTURE
=========================================================
*/

$wishlistItems = [

    [
        'name' => 'Luxury Truffle Pasta',
        'category' => 'Dinner',
        'description' =>
            'Premium handcrafted pasta with cinematic plating.',
        'price' => 1450,
        'rating' => 5,
        'badge' => 'Chef Special',
        'image' => 'pasta.jpg'
    ],

    [
        'name' => 'Signature Espresso',
        'category' => 'Coffee',
        'description' =>
            'Luxury roasted espresso inspired by global coffee culture.',
        'price' => 580,
        'rating' => 5,
        'badge' => 'Premium Pick',
        'image' => 'coffee.jpg'
    ],

    [
        'name' => 'Golden Chocolate Dessert',
        'category' => 'Desserts',
        'description' =>
            'Luxury dessert experience crafted with premium ingredients.',
        'price' => 720,
        'rating' => 4,
        'badge' => 'Trending',
        'image' => 'dessert.jpg'
    ]

];

/*
=========================================================
STATS
=========================================================
*/

$totalWishlistItems = 18;
$favoriteCategory   = 'Coffee';
$savedCollections   = 4;
$premiumRecommendations = 12;

/*
=========================================================
PAGE TITLE
=========================================================
*/

$pageTitle =
    'Luxury Wishlist - Aurum Cafe';

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>

<?= htmlspecialchars($pageTitle); ?>

</title>

<link
    rel="preconnect"
    href="https://fonts.googleapis.com"
>

<link
    rel="preconnect"
    href="https://fonts.gstatic.com"
    crossorigin
>

<link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet"
>

<link
    rel="stylesheet"
    href="../assets/css/aurumstyle.css"
>

</head>

<body class="aurum-wishlist-body">

<!-- =====================================================
HERO
===================================================== -->

<section class="aurum-wishlist-hero">

    <div class="aurum-wishlist-glow"></div>

    <div class="container">

        <div class="aurum-wishlist-breadcrumb reveal-up">

            <a href="../index.php">

                Home

            </a>

            <span>/</span>

            <span>

                Wishlist

            </span>

        </div>

        <div class="aurum-wishlist-hero-content reveal-up">

            <span class="aurum-wishlist-tag">

                LUXURY FAVORITES COLLECTION

            </span>

            <h1>

                Welcome Back,
                <?= htmlspecialchars($userName); ?>

            </h1>

            <p>

                Save your premium favorite dishes,
                cinematic dining experiences,
                luxury beverages,
                and exclusive hospitality collections.

            </p>

        </div>

    </div>

</section>

<!-- =====================================================
OVERVIEW STATS
===================================================== -->

<section class="aurum-wishlist-overview">

    <div class="container">

        <div class="aurum-wishlist-stats-grid">

            <div class="aurum-wishlist-stat-card reveal-up">

                <span>❤️</span>

                <h2
                    class="counter"
                    data-target="<?= $totalWishlistItems; ?>"
                >

                    0

                </h2>

                <p>

                    Wishlist Items

                </p>

            </div>

            <div class="aurum-wishlist-stat-card reveal-up">

                <span>☕</span>

                <h2>

                    <?= htmlspecialchars($favoriteCategory); ?>

                </h2>

                <p>

                    Favorite Category

                </p>

            </div>

            <div class="aurum-wishlist-stat-card reveal-up">

                <span>📂</span>

                <h2
                    class="counter"
                    data-target="<?= $savedCollections; ?>"
                >

                    0

                </h2>

                <p>

                    Saved Collections

                </p>

            </div>

            <div class="aurum-wishlist-stat-card reveal-up">

                <span>✨</span>

                <h2
                    class="counter"
                    data-target="<?= $premiumRecommendations; ?>"
                >

                    0

                </h2>

                <p>

                    Recommendations

                </p>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
CATEGORY FILTERS
===================================================== -->

<section class="aurum-wishlist-filters">

    <div class="container">

        <div class="aurum-wishlist-filter-bar reveal-up">

            <button
                class="aurum-filter-button active"
                data-filter="all"
            >

                All

            </button>

            <button
                class="aurum-filter-button"
                data-filter="Coffee"
            >

                Coffee

            </button>

            <button
                class="aurum-filter-button"
                data-filter="Desserts"
            >

                Desserts

            </button>

            <button
                class="aurum-filter-button"
                data-filter="Breakfast"
            >

                Breakfast

            </button>

            <button
                class="aurum-filter-button"
                data-filter="Lunch"
            >

                Lunch

            </button>

            <button
                class="aurum-filter-button"
                data-filter="Dinner"
            >

                Dinner

            </button>

            <button
                class="aurum-filter-button"
                data-filter="Signature"
            >

                Signature Dishes

            </button>

        </div>

    </div>

</section>

<!-- =====================================================
SEARCH & SORT
===================================================== -->

<section class="aurum-wishlist-search-section">

    <div class="container">

        <div class="aurum-wishlist-search-wrapper reveal-up">

            <input
                type="text"
                placeholder="Search favorite dishes..."
                class="aurum-wishlist-search"
            >

            <select
                class="aurum-wishlist-sort"
            >

                <option>

                    Sort By Price

                </option>

                <option>

                    Newest Added

                </option>

                <option>

                    Most Popular

                </option>

                <option>

                    Premium Picks

                </option>

            </select>

        </div>

    </div>

</section>

<!-- =====================================================
QUICK ACTIONS
===================================================== -->

<section class="aurum-wishlist-actions">

    <div class="container">

        <div class="aurum-wishlist-actions-wrapper reveal-up">

            <button
                class="aurum-wishlist-button primary"
            >

                Add All To Cart

            </button>

            <button
                class="aurum-wishlist-button secondary"
            >

                Clear Wishlist

            </button>

            <a
                href="../menu.php"
                class="aurum-wishlist-button secondary"
            >

                Continue Shopping

            </a>

        </div>

    </div>

</section>

<!-- =====================================================
WISHLIST GRID
===================================================== -->

<section class="aurum-wishlist-grid-section">

    <div class="container">

        <?php if (!empty($wishlistItems)) : ?>

            <div class="aurum-wishlist-grid">

                <?php foreach ($wishlistItems as $item) : ?>

                    <article
                        class="aurum-wishlist-card reveal-up"
                        data-category="<?= htmlspecialchars($item['category']); ?>"
                    >

                        <div class="aurum-wishlist-image-wrapper">

                            <img
                                src="../assets/images/<?= htmlspecialchars($item['image']); ?>"
                                alt="<?= htmlspecialchars($item['name']); ?>"
                            >

                            <span class="aurum-wishlist-badge">

                                <?= htmlspecialchars($item['badge']); ?>

                            </span>

                        </div>

                        <div class="aurum-wishlist-card-content">

                            <span class="aurum-wishlist-category">

                                <?= htmlspecialchars($item['category']); ?>

                            </span>

                            <h3>

                                <?= htmlspecialchars($item['name']); ?>

                            </h3>

                            <p>

                                <?= htmlspecialchars($item['description']); ?>

                            </p>

                            <div class="aurum-wishlist-rating">

                                <?php for ($i = 1; $i <= 5; $i++) : ?>

                                    <span>

                                        <?= $i <= $item['rating']
                                            ? '★'
                                            : '☆'; ?>

                                    </span>

                                <?php endfor; ?>

                            </div>

                            <div class="aurum-wishlist-price">

                                ₹<?= number_format($item['price']); ?>

                            </div>

                            <div class="aurum-wishlist-card-actions">

                                <button
                                    class="aurum-wishlist-button primary"
                                >

                                    Add To Cart

                                </button>

                                <button
                                    class="aurum-wishlist-button secondary"
                                >

                                    Quick View

                                </button>

                                <button
                                    class="aurum-wishlist-button secondary"
                                >

                                    Reserve Dish

                                </button>

                                <button
                                    class="aurum-wishlist-button danger"
                                >

                                    Remove

                                </button>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else : ?>

            <!-- =============================================
            EMPTY STATE
            ============================================== -->

            <div class="aurum-empty-wishlist reveal-up">

                <div class="aurum-empty-icon">

                    🍽️

                </div>

                <h2>

                    Your Wishlist Is Empty

                </h2>

                <p>

                    Explore luxury dining experiences
                    and save your favorite premium dishes.

                </p>

                <a
                    href="../menu.php"
                    class="aurum-wishlist-button primary"
                >

                    Explore Menu

                </a>

            </div>

        <?php endif; ?>

    </div>

</section>

<!-- =====================================================
RECOMMENDATIONS
===================================================== -->

<section class="aurum-wishlist-recommendations">

    <div class="container">

        <div class="aurum-section-heading reveal-up">

            <span>

                PREMIUM RECOMMENDATIONS

            </span>

            <h2>

                Curated Luxury Picks

            </h2>

        </div>

        <div class="aurum-recommendation-grid">

            <div class="aurum-recommendation-card reveal-up">

                <img
                    src="../assets/images/recommendation-1.jpg"
                    alt="Luxury Dish"
                >

                <h3>

                    Chef Signature Steak

                </h3>

                <button
                    class="aurum-wishlist-button primary"
                >

                    Add To Wishlist

                </button>

            </div>

            <div class="aurum-recommendation-card reveal-up">

                <img
                    src="../assets/images/recommendation-2.jpg"
                    alt="Luxury Coffee"
                >

                <h3>

                    Golden Espresso Collection

                </h3>

                <button
                    class="aurum-wishlist-button primary"
                >

                    Add To Wishlist

                </button>

            </div>

            <div class="aurum-recommendation-card reveal-up">

                <img
                    src="../assets/images/recommendation-3.jpg"
                    alt="Dessert"
                >

                <h3>

                    Luxury Dessert Platter

                </h3>

                <button
                    class="aurum-wishlist-button primary"
                >

                    Add To Wishlist

                </button>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
RECENTLY VIEWED
===================================================== -->

<section class="aurum-recently-viewed">

    <div class="container">

        <div class="aurum-section-heading reveal-up">

            <span>

                RECENTLY VIEWED

            </span>

            <h2>

                Inspired By Your Taste

            </h2>

        </div>

        <div class="aurum-recent-grid">

            <div class="aurum-recent-card reveal-up">

                <img
                    src="../assets/images/recent-1.jpg"
                    alt="Recently Viewed"
                >

                <h3>

                    Premium Breakfast Plate

                </h3>

                <button
                    class="aurum-wishlist-button secondary"
                >

                    Quick Add

                </button>

            </div>

            <div class="aurum-recent-card reveal-up">

                <img
                    src="../assets/images/recent-2.jpg"
                    alt="Recently Viewed"
                >

                <h3>

                    Luxury Cappuccino

                </h3>

                <button
                    class="aurum-wishlist-button secondary"
                >

                    Quick Add

                </button>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
FINAL CTA
===================================================== -->

<section class="aurum-wishlist-cta">

    <div class="container">

        <div class="aurum-wishlist-cta-card reveal-up">

            <h2>

                Continue Your
                Luxury Experience

            </h2>

            <p>

                Explore cinematic dining,
                reserve premium hospitality,
                and discover handcrafted luxury cuisine.

            </p>

            <div class="aurum-wishlist-cta-buttons">

                <a
                    href="../menu.php"
                    class="aurum-wishlist-button primary"
                >

                    Explore Full Menu

                </a>

                <a
                    href="../reservation.php"
                    class="aurum-wishlist-button secondary"
                >

                    Reserve Table

                </a>

                <a
                    href="dashboard.php"
                    class="aurum-wishlist-button secondary"
                >

                    Visit Dashboard

                </a>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
JAVASCRIPT
===================================================== -->

<script>

document.addEventListener('DOMContentLoaded', () => {

    /*
    =====================================================
    COUNTERS
    =====================================================
    */

    const counters =
        document.querySelectorAll(
            '.counter'
        );

    counters.forEach((counter) => {

        const target =
            Number(
                counter.dataset.target
            );

        let current = 0;

        const increment =
            Math.ceil(target / 60);

        const updateCounter = () => {

            current += increment;

            if (current >= target) {

                counter.innerHTML =
                    target.toLocaleString();

                return;
            }

            counter.innerHTML =
                current.toLocaleString();

            requestAnimationFrame(
                updateCounter
            );
        };

        updateCounter();
    });

    /*
    =====================================================
    FILTERS
    =====================================================
    */

    const filterButtons =
        document.querySelectorAll(
            '.aurum-filter-button'
        );

    const wishlistCards =
        document.querySelectorAll(
            '.aurum-wishlist-card'
        );

    filterButtons.forEach((button) => {

        button.addEventListener(

            'click',

            () => {

                document
                    .querySelector(
                        '.aurum-filter-button.active'
                    )
                    .classList
                    .remove('active');

                button.classList.add(
                    'active'
                );

                const filter =
                    button.dataset.filter;

                wishlistCards.forEach((card) => {

                    const category =
                        card.dataset.category;

                    if (

                        filter === 'all' ||
                        category === filter

                    ) {

                        card.style.display =
                            'flex';
                    }

                    else {

                        card.style.display =
                            'none';
                    }
                });
            }
        );
    });

    /*
    =====================================================
    REVEAL ANIMATION
    =====================================================
    */

    const revealElements =
        document.querySelectorAll(
            '.reveal-up'
        );

    const observer =
        new IntersectionObserver(

            (entries) => {

                entries.forEach((entry) => {

                    if (
                        entry.isIntersecting
                    ) {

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

</body>

</html>