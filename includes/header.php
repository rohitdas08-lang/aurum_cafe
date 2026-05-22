<?php

// ==========================================
// 🔒 SESSION START
// ==========================================
if (session_status() === PHP_SESSION_NONE) {

    session_start();

}

// ==========================================
// 🧠 DEFAULT TITLE
// ==========================================
$pageTitle = $pageTitle ?? "Aurum Cafe";

// ==========================================
// 📄 CURRENT PAGE
// ==========================================
$currentPage = basename(
    $_SERVER['PHP_SELF']
);

// ==========================================
// 🏷 PAGE DISPLAY NAME
// ==========================================
$pageDisplayNames = [

    'index.php'         => 'Aurum Cafe',
    'menu.php'          => 'Our Menu',
    'about.php'         => 'About Aurum',
    'contact.php'       => 'Contact Us',
    'offers.php'        => 'Exclusive Offers',
    'reservation.php'   => 'Reservations',
    'gallery.php'       => 'Luxury Gallery',
    'services.php'      => 'Premium Services',
    'experience.php'    => 'Luxury Experience',
    'breakfast.php'     => 'Breakfast Collection',
    'lunch.php'         => 'Luxury Lunch',
    'dinner.php'        => 'Fine Dining',
    'desserts.php'      => 'Dessert Collection',
    'chef.php'          => 'Master Chef',
    'ambience.php'      => 'Luxury Ambience',
    'cart.php'          => 'Your Cart',
    'checkout.php'      => 'Secure Checkout',
    'payment.php'       => 'Payment Gateway',
    'login.php'         => 'Secure Login',
    'register.php'      => 'Create Account',
    'dashboard.php'     => 'User Dashboard'

];

// ==========================================
// ✨ CURRENT PAGE LABEL
// ==========================================
$currentPageLabel =

    $pageDisplayNames[$currentPage]

    ??

    'Aurum Cafe';

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <!-- ========================================== -->
    <!-- 🔥 BASIC META -->
    <!-- ========================================== -->

    <meta charset="UTF-8">

    <meta
        http-equiv="X-UA-Compatible"
        content="IE=edge"
    >

    <meta
        name="viewport"
        content="
            width=device-width,
            initial-scale=1.0
        "
    >

    <!-- ========================================== -->
    <!-- 🔍 SEO META -->
    <!-- ========================================== -->

    <meta
        name="description"
        content="
            Aurum Cafe -
            Luxury Dining &
            Premium Coffee Experience
        "
    >

    <meta
        name="keywords"
        content="
            Aurum Cafe,
            Luxury Cafe,
            Premium Dining,
            Coffee,
            Restaurant
        "
    >

    <meta
        name="author"
        content="Aurum Cafe"
    >

    <!-- ========================================== -->
    <!-- 🌈 THEME COLOR -->
    <!-- ========================================== -->

    <meta
        name="theme-color"
        content="#0f0f0f"
    >

    <!-- ========================================== -->
    <!-- 🔥 TITLE -->
    <!-- ========================================== -->

    <title>

        <?= htmlspecialchars($pageTitle) ?>

    </title>

    <!-- ========================================== -->
    <!-- 🔥 FAVICON -->
    <!-- ========================================== -->

    <link
        rel="icon"
        href="/AURUM-CAFE/assets/images/logo.png"
        type="image/png"
    >

    <!-- ========================================== -->
    <!-- 🔥 GOOGLE FONTS -->
    <!-- ========================================== -->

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
        href="
https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap
        "
        rel="stylesheet"
    >

    <!-- ========================================== -->
    <!-- 🔥 FONT AWESOME -->
    <!-- ========================================== -->

    <link
        rel="stylesheet"
        href="
https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css
        "
    >

    <!-- ========================================== -->
    <!-- 🎨 MAIN CSS -->
    <!-- ========================================== -->

    <link
        rel="stylesheet"
        href="/AURUM-CAFE/assets/css/aurumstyle.css"
    >

    <!-- ========================================== -->
    <!-- ⚡ PRELOADER JS -->
    <!-- ========================================== -->

    <script
        src="/AURUM-CAFE/assets/js/preloaders.js"
        defer
    ></script>

    <!-- ========================================== -->
    <!-- 🚀 APP JS -->
    <!-- ========================================== -->

    <script
        src="/AURUM-CAFE/assets/js/app.js"
        defer
    ></script>

</head>

<body class="aurum-body">

<!-- =========================================================
🏠 HOMEPAGE SPECIAL PRELOADER
ONLY FOR INDEX PAGE
========================================================= -->

<?php if ($currentPage === 'index.php'): ?>

<div
    id="aurum-preloader"
    class="aurum-preloader"
>

    <!-- BACKGROUND -->

    <div class="aurum-preloader-background"></div>

    <div class="aurum-preloader-particles"></div>

    <!-- CENTER -->

    <div class="aurum-preloader-center">

        <!-- LOGO -->

        <div class="aurum-preloader-logo">

            AURUM CAFE

        </div>

        <!-- COFFEE LOADER -->

        <div class="aurum-coffee-loader">

            <div class="aurum-coffee-cup">

                <div class="aurum-coffee-fill"></div>

                <span class="aurum-steam steam-1"></span>

                <span class="aurum-steam steam-2"></span>

                <span class="aurum-steam steam-3"></span>

            </div>

            <div class="aurum-coffee-plate"></div>

        </div>

        <!-- TEXT -->

        <div class="aurum-loading-text">

            Brewing Luxury Experience...

        </div>

        <!-- BAR -->

        <div class="aurum-loader-progress">

            <span class="aurum-loader-progress-fill"></span>

        </div>

    </div>

</div>

<!-- =========================================================
✨ HOMEPAGE WELCOME SCREEN
========================================================= -->

<div
    id="aurum-welcome-screen"
    class="aurum-welcome-screen"
>

    <div class="aurum-welcome-overlay"></div>

    <div class="aurum-welcome-content">

        <span class="aurum-welcome-tag">

            Luxury Hospitality Experience

        </span>

        <h1 class="aurum-welcome-title">

            Welcome To
            Aurum Cafe

        </h1>

        <p class="aurum-welcome-description">

            International Dining •
            Premium Coffee •
            Cinematic Ambience

        </p>

    </div>

</div>

<?php endif; ?>

<!-- =========================================================
🌍 GLOBAL PAGE TRANSITION
ALL PAGES
========================================================= -->

<div
    id="aurum-page-transition"
    class="aurum-page-transition"
>

    <!-- OVERLAY -->

    <div class="aurum-transition-overlay"></div>

    <!-- CONTENT -->

    <div class="aurum-transition-content">

        <span class="aurum-transition-tag">

            Aurum Cafe

        </span>

        <h2 class="aurum-transition-title">

            <?= htmlspecialchars($currentPageLabel) ?>

        </h2>

        <p class="aurum-transition-description">

            Luxury Hospitality Experience

        </p>

    </div>

</div>

<!-- =========================================================
🚫 IMPORTANT NOTE
========================================================= -->
<!-- Navbar yaha include mat karna -->
<!-- Har page pe manually include kar -->
<!-- warna double cart bug aayega -->
<!-- ========================================================= -->