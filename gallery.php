<?php

declare(strict_types=1);

$pageTitle = "Luxury Gallery - Aurum Cafe";

include("includes/header.php");
include("navbar.php");

/*
=========================================================
GALLERY DATA
=========================================================
*/

$galleryItems = [

    [
        'image' => 'gallery-dining-1.jpg',
        'title' => 'Luxury Fine Dining',
        'category' => 'Dining'
    ],

    [
        'image' => 'gallery-coffee-1.jpg',
        'title' => 'Signature Coffee Experience',
        'category' => 'Coffee'
    ],

    [
        'image' => 'gallery-dessert-1.jpg',
        'title' => 'Premium Dessert Collection',
        'category' => 'Desserts'
    ],

    [
        'image' => 'gallery-interior-1.jpg',
        'title' => 'Luxury Interior Lounge',
        'category' => 'Luxury Interior'
    ],

    [
        'image' => 'gallery-events-1.jpg',
        'title' => 'Private Luxury Events',
        'category' => 'Events'
    ],

    [
        'image' => 'gallery-signature-1.jpg',
        'title' => 'Chef Signature Dishes',
        'category' => 'Signature Dishes'
    ],

    [
        'image' => 'gallery-dining-2.jpg',
        'title' => 'Premium Candle Dining',
        'category' => 'Dining'
    ],

    [
        'image' => 'gallery-coffee-2.jpg',
        'title' => 'Luxury Espresso Bar',
        'category' => 'Coffee'
    ]

];

?>

<main class="lux-gallery-page">

    <!-- =====================================================
    HERO SECTION
    ====================================================== -->

    <section class="lux-gallery-hero">

        <div class="lux-gallery-hero-glow"></div>

        <div class="container">

            <div class="lux-gallery-breadcrumb">

                <a href="index.php">

                    Home

                </a>

                <span>/</span>

                <span>

                    Luxury Gallery

                </span>

            </div>

            <div class="lux-gallery-hero-content reveal-up">

                <span class="lux-gallery-eyebrow">

                    CINEMATIC HOSPITALITY EXPERIENCE

                </span>

                <h1 class="lux-gallery-title">

                    Discover The
                    Art Of Luxury
                    Dining

                </h1>

                <p class="lux-gallery-description">

                    Step inside Aurum Cafe’s immersive luxury atmosphere
                    featuring cinematic interiors, handcrafted cuisine,
                    signature beverages, premium hospitality,
                    and unforgettable experiences.

                </p>

            </div>

        </div>

    </section>

    <!-- =====================================================
    FILTER BAR
    ====================================================== -->

    <section class="lux-gallery-filter-section">

        <div class="container">

            <div class="lux-gallery-filter reveal-up">

                <button
                    class="lux-filter-button active"
                    data-filter="all"
                >

                    All

                </button>

                <button
                    class="lux-filter-button"
                    data-filter="Dining"
                >

                    Dining

                </button>

                <button
                    class="lux-filter-button"
                    data-filter="Coffee"
                >

                    Coffee

                </button>

                <button
                    class="lux-filter-button"
                    data-filter="Desserts"
                >

                    Desserts

                </button>

                <button
                    class="lux-filter-button"
                    data-filter="Luxury Interior"
                >

                    Luxury Interior

                </button>

                <button
                    class="lux-filter-button"
                    data-filter="Events"
                >

                    Events

                </button>

                <button
                    class="lux-filter-button"
                    data-filter="Signature Dishes"
                >

                    Signature Dishes

                </button>

            </div>

        </div>

    </section>

    <!-- =====================================================
    MASONRY GRID
    ====================================================== -->

    <section class="lux-gallery-grid-section">

        <div class="container">

            <div class="lux-gallery-grid">

                <?php foreach ($galleryItems as $item) : ?>

                    <div
                        class="lux-gallery-card reveal-up"
                        data-category="<?= htmlspecialchars($item['category']); ?>"
                    >

                        <div class="lux-gallery-image-wrapper">

                            <img
                                src="assets/images/<?= htmlspecialchars($item['image']); ?>"
                                alt="<?= htmlspecialchars($item['title']); ?>"
                                class="lux-gallery-image"
                            >

                            <div class="lux-gallery-overlay">

                                <span class="lux-gallery-tag">

                                    <?= htmlspecialchars($item['category']); ?>

                                </span>

                                <h3 class="lux-gallery-card-title">

                                    <?= htmlspecialchars($item['title']); ?>

                                </h3>

                                <button
                                    class="lux-gallery-view-button"
                                >

                                    View Experience

                                </button>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <!-- =====================================================
    FEATURED EXPERIENCE
    ====================================================== -->

    <section class="lux-featured-experience">

        <div class="container">

            <div class="lux-featured-wrapper">

                <div class="lux-featured-image reveal-left">

                    <img
                        src="assets/images/gallery-featured.jpg"
                        alt="Luxury Experience"
                    >

                </div>

                <div class="lux-featured-content reveal-right">

                    <div class="lux-floating-glass-card">

                        <span class="lux-featured-label">

                            FEATURED EXPERIENCE

                        </span>

                        <h2>

                            A Cinematic
                            Luxury Hospitality
                            Journey

                        </h2>

                        <p>

                            Experience curated interiors,
                            handcrafted global cuisine,
                            signature beverages,
                            artistic ambience,
                            and immersive hospitality
                            inspired by the world’s
                            finest luxury cafes.

                        </p>

                        <a
                            href="reservation.php"
                            class="lux-primary-button"
                        >

                            Reserve Luxury Experience

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- =====================================================
    SOCIAL EXPERIENCE
    ====================================================== -->

    <section class="lux-social-section">

        <div class="container">

            <div class="lux-section-heading reveal-up">

                <span>

                    SOCIAL EXPERIENCE

                </span>

                <h2>

                    Inspired By
                    Modern Luxury
                    Lifestyle

                </h2>

            </div>

            <div class="lux-social-grid">

                <div class="lux-social-card reveal-up">
                    <img src="assets/images/social-1.jpg" alt="Luxury Feed">
                </div>

                <div class="lux-social-card reveal-up">
                    <img src="assets/images/social-2.jpg" alt="Luxury Feed">
                </div>

                <div class="lux-social-card reveal-up">
                    <img src="assets/images/social-3.jpg" alt="Luxury Feed">
                </div>

                <div class="lux-social-card reveal-up">
                    <img src="assets/images/social-4.jpg" alt="Luxury Feed">
                </div>

            </div>

        </div>

    </section>

    <!-- =====================================================
    CTA SECTION
    ====================================================== -->

    <section class="lux-gallery-cta">

        <div class="container">

            <div class="lux-gallery-cta-card reveal-up">

                <div class="lux-gallery-cta-glow"></div>

                <h2>

                    Experience Aurum Cafe
                    Like Never Before

                </h2>

                <p>

                    Reserve your table today and enjoy
                    cinematic luxury dining,
                    premium hospitality,
                    and unforgettable experiences.

                </p>

                <div class="lux-gallery-cta-buttons">

                    <a
                        href="reservation.php"
                        class="lux-primary-button"
                    >

                        Reserve Table

                    </a>

                    <a
                        href="menu.php"
                        class="lux-secondary-button"
                    >

                        Explore Menu

                    </a>

                </div>

            </div>

        </div>

    </section>

</main>

<!-- =========================================================
FULLSCREEN MODAL
========================================================= -->

<div
    class="lux-gallery-modal"
    id="luxGalleryModal"
>

    <button
        class="lux-gallery-close"
        id="luxGalleryClose"
    >

        ×

    </button>

    <button
        class="lux-gallery-nav prev"
        id="luxGalleryPrev"
    >

        ‹

    </button>

    <div class="lux-gallery-modal-content">

        <img
            src=""
            alt="Gallery Preview"
            id="luxGalleryModalImage"
        >

    </div>

    <button
        class="lux-gallery-nav next"
        id="luxGalleryNext"
    >

        ›

    </button>

</div>

<!-- =========================================================
JAVASCRIPT
========================================================= -->

<script>

document.addEventListener('DOMContentLoaded', () => {

    /*
    =====================================================
    FILTER
    =====================================================
    */

    const filterButtons =
        document.querySelectorAll(
            '.lux-filter-button'
        );

    const galleryCards =
        document.querySelectorAll(
            '.lux-gallery-card'
        );

    filterButtons.forEach((button) => {

        button.addEventListener('click', () => {

            document
                .querySelector(
                    '.lux-filter-button.active'
                )
                .classList
                .remove('active');

            button.classList.add('active');

            const filter =
                button.dataset.filter;

            galleryCards.forEach((card) => {

                const category =
                    card.dataset.category;

                if (
                    filter === 'all' ||
                    category === filter
                ) {

                    card.style.display = 'block';

                }

                else {

                    card.style.display = 'none';
                }
            });
        });
    });

    /*
    =====================================================
    MODAL
    =====================================================
    */

    const modal =
        document.getElementById(
            'luxGalleryModal'
        );

    const modalImage =
        document.getElementById(
            'luxGalleryModalImage'
        );

    const closeButton =
        document.getElementById(
            'luxGalleryClose'
        );

    const nextButton =
        document.getElementById(
            'luxGalleryNext'
        );

    const prevButton =
        document.getElementById(
            'luxGalleryPrev'
        );

    const galleryImages =
        document.querySelectorAll(
            '.lux-gallery-image'
        );

    let currentIndex = 0;

    function openModal(index)
    {
        currentIndex = index;

        modal.classList.add('active');

        modalImage.src =
            galleryImages[currentIndex].src;
    }

    function closeModal()
    {
        modal.classList.remove('active');
    }

    function nextImage()
    {
        currentIndex++;

        if (
            currentIndex >=
            galleryImages.length
        ) {

            currentIndex = 0;
        }

        modalImage.src =
            galleryImages[currentIndex].src;
    }

    function previousImage()
    {
        currentIndex--;

        if (currentIndex < 0) {

            currentIndex =
                galleryImages.length - 1;
        }

        modalImage.src =
            galleryImages[currentIndex].src;
    }

    galleryImages.forEach((image, index) => {

        image.addEventListener(
            'click',
            () => {

                openModal(index);
            }
        );
    });

    closeButton.addEventListener(
        'click',
        closeModal
    );

    nextButton.addEventListener(
        'click',
        nextImage
    );

    prevButton.addEventListener(
        'click',
        previousImage
    );

    modal.addEventListener(
        'click',
        (event) => {

            if (event.target === modal) {

                closeModal();
            }
        }
    );

    /*
    =====================================================
    SCROLL REVEAL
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