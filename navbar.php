<?php

declare(strict_types=1);

/**
 * =========================================================
 * AURUM CAFE
 * LUXURY ENTERPRISE NAVBAR
 * =========================================================
 *
 * FILE:
 * /navbar.php
 *
 * PURPOSE:
 * Production-grade premium hospitality navbar
 * for Aurum Cafe platform.
 * =========================================================
 */

/*
=========================================================
SESSION START
=========================================================
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
=========================================================
CURRENT PAGE
=========================================================
*/

$currentPage = basename(
    $_SERVER['PHP_SELF'] ?? ''
);

/*
=========================================================
USER AUTH STATE
=========================================================
*/

$isLoggedIn = isset($_SESSION['user_id']);

$userName = htmlspecialchars(
    (string) (
        $_SESSION['user_name'] ??
        'Guest'
    ),
    ENT_QUOTES,
    'UTF-8'
);

$userInitial = strtoupper(
    substr($userName, 0, 1)
);

/*
=========================================================
NAVIGATION ITEMS
=========================================================
*/

$navigationItems = [

    [
        'name' => 'Home',
        'link' => '/AURUM-CAFE/index.php',
        'page' => 'index.php'
    ],

    [
        'name' => 'Menu',
        'link' => '/AURUM-CAFE/menu.php',
        'page' => 'menu.php'
    ],

    [
        'name' => 'Offers',
        'link' => '/AURUM-CAFE/offers.php',
        'page' => 'offers.php'
    ],

    [
        'name' => 'Experience',
        'link' => '/AURUM-CAFE/experience.php',
        'page' => 'experience.php'
    ],

    [
        'name' => 'About',
        'link' => '/AURUM-CAFE/about.php',
        'page' => 'about.php'
    ],

    [
        'name' => 'Contact',
        'link' => '/AURUM-CAFE/contact.php',
        'page' => 'contact.php'
    ]

];

?>

<!-- =====================================================
AURUM NAVBAR
===================================================== -->

<header
    class="aurum-navbar"
    id="aurumNavbar"
>

<div class="aurum-navbar-container">

<!-- =====================================================
LEFT SIDE
===================================================== -->

<div class="aurum-navbar-left">

<a
    href="/AURUM-CAFE/index.php"
    class="aurum-brand"
>

<div class="aurum-brand-logo">

A

</div>

<div class="aurum-brand-content">

<h2>

AURUM CAFE

</h2>

<p>

Luxury Hospitality Experience

</p>

</div>

</a>

</div>

<!-- =====================================================
CENTER NAVIGATION
===================================================== -->

<nav class="aurum-navbar-center">

<ul class="aurum-nav-list">

<?php foreach ($navigationItems as $item): ?>

<li>

<a
    href="<?= htmlspecialchars($item['link']) ?>"
    class="
        aurum-nav-link
        <?= $currentPage === $item['page']
            ? 'active'
            : ''
        ?>
    "
>

<?= htmlspecialchars($item['name']) ?>

</a>

</li>

<?php endforeach; ?>

</ul>

</nav>

<!-- =====================================================
RIGHT SIDE
===================================================== -->

<div class="aurum-navbar-right">

<!-- SEARCH -->

<button
    class="aurum-icon-button"
    id="aurumSearchButton"
    type="button"
    aria-label="Search"
>

🔍

</button>

<!-- CART -->

<button
    class="aurum-icon-button aurum-cart-button"
    id="aurumCartButton"
    type="button"
    aria-label="Cart"
>

🛒

<span
    class="aurum-cart-count"
    id="aurumCartCount"
>

0

</span>

</button>

<!-- RESERVE BUTTON -->

<a
    href="/AURUM-CAFE/reservation.php"
    class="aurum-reserve-button"
>

Reserve

</a>

<!-- =====================================================
AUTH AREA
===================================================== -->

<?php if (!$isLoggedIn): ?>

<div class="aurum-auth-buttons">

<a
    href="/AURUM-CAFE/auth/login.php"
    class="aurum-login-button"
>

Login

</a>

<a
    href="/AURUM-CAFE/auth/register.php"
    class="aurum-register-button"
>

Register

</a>

</div>

<?php else: ?>

<div
    class="aurum-profile-wrapper"
    id="aurumProfileWrapper"
>

<button
    class="aurum-profile-button"
    id="aurumProfileButton"
    type="button"
>

<div class="aurum-profile-avatar">

<?= htmlspecialchars($userInitial) ?>

</div>

<div class="aurum-profile-info">

<span>

<?= htmlspecialchars($userName) ?>

</span>

<small>

Premium Member

</small>

</div>

</button>

<!-- PROFILE DROPDOWN -->

<div
    class="aurum-profile-dropdown"
    id="aurumProfileDropdown"
>

<a href="/AURUM-CAFE/user/dashboard.php">

Dashboard

</a>

<a href="/AURUM-CAFE/user/orders.php">

My Orders

</a>

<a href="/AURUM-CAFE/user/wishlist.php">

Wishlist

</a>

<a href="/AURUM-CAFE/user/profile.php">

Profile Settings

</a>

<a
    href="/AURUM-CAFE/auth/logout.php"
    class="logout"
>

Logout

</a>

</div>

</div>

<?php endif; ?>

<!-- MOBILE TOGGLE -->

<button
    class="aurum-mobile-toggle"
    id="aurumMobileToggle"
    type="button"
    aria-label="Menu"
>

<span></span>
<span></span>
<span></span>

</button>

</div>

</div>

</header>

<!-- =====================================================
MOBILE MENU
===================================================== -->

<div
    class="aurum-mobile-overlay"
    id="aurumMobileOverlay"
></div>

<div
    class="aurum-mobile-menu"
    id="aurumMobileMenu"
>

<div class="aurum-mobile-header">

<h2>

Menu

</h2>

<button
    id="aurumCloseMobileMenu"
    type="button"
>

✕

</button>

</div>

<nav class="aurum-mobile-navigation">

<?php foreach ($navigationItems as $item): ?>

<a
    href="<?= htmlspecialchars($item['link']) ?>"
>

<?= htmlspecialchars($item['name']) ?>

</a>

<?php endforeach; ?>

</nav>

<div class="aurum-mobile-auth">

<?php if (!$isLoggedIn): ?>

<a
    href="/AURUM-CAFE/auth/login.php"
    class="mobile-login"
>

Login

</a>

<a
    href="/AURUM-CAFE/auth/register.php"
    class="mobile-register"
>

Create Account

</a>

<?php else: ?>

<div class="mobile-user-box">

<div class="mobile-user-avatar">

<?= htmlspecialchars($userInitial) ?>

</div>

<div>

<h4>

<?= htmlspecialchars($userName) ?>

</h4>

<p>

Premium Member

</p>

</div>

</div>

<a href="/AURUM-CAFE/user/dashboard.php">

Dashboard

</a>

<a href="/AURUM-CAFE/user/orders.php">

My Orders

</a>

<a href="/AURUM-CAFE/user/profile.php">

Profile Settings

</a>

<a
    href="/AURUM-CAFE/auth/logout.php"
    class="mobile-logout"
>

Logout

</a>

<?php endif; ?>

<a
    href="/AURUM-CAFE/reservation.php"
    class="mobile-reserve-button"
>

Reserve A Table

</a>

</div>

</div>

<!-- =====================================================
CART SIDEBAR
===================================================== -->

<div
    class="aurum-cart-overlay"
    id="aurumCartOverlay"
></div>

<aside
    class="aurum-cart-sidebar"
    id="aurumCartSidebar"
>

<div class="aurum-cart-header">

<h2>

Your Cart

</h2>

<button
    id="aurumCloseCart"
    type="button"
>

✕

</button>

</div>

<div
    class="aurum-cart-items"
    id="aurumCartItems"
>

<div class="aurum-empty-cart">

<p>

Your luxury cart is currently empty.

</p>

</div>

</div>

<div class="aurum-cart-footer">

<div class="aurum-cart-total">

<span>

Total

</span>

<strong id="aurumCartTotal">

₹0

</strong>

</div>

<a
    href="/AURUM-CAFE/checkout.php"
    class="aurum-checkout-button"
>

Proceed To Checkout

</a>

</div>

</aside>

<!-- =====================================================
JAVASCRIPT
===================================================== -->

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        /*
        =================================================
        ELEMENTS
        =================================================
        */

        const navbar =
            document.getElementById(
                'aurumNavbar'
            );

        const mobileToggle =
            document.getElementById(
                'aurumMobileToggle'
            );

        const mobileMenu =
            document.getElementById(
                'aurumMobileMenu'
            );

        const mobileOverlay =
            document.getElementById(
                'aurumMobileOverlay'
            );

        const closeMobileMenu =
            document.getElementById(
                'aurumCloseMobileMenu'
            );

        const cartButton =
            document.getElementById(
                'aurumCartButton'
            );

        const cartSidebar =
            document.getElementById(
                'aurumCartSidebar'
            );

        const cartOverlay =
            document.getElementById(
                'aurumCartOverlay'
            );

        const closeCart =
            document.getElementById(
                'aurumCloseCart'
            );

        const profileButton =
            document.getElementById(
                'aurumProfileButton'
            );

        const profileDropdown =
            document.getElementById(
                'aurumProfileDropdown'
            );

        /*
        =================================================
        STICKY NAVBAR
        =================================================
        */

        window.addEventListener(
            'scroll',
            function () {

                if (window.scrollY > 20) {

                    navbar.classList.add(
                        'scrolled'
                    );

                } else {

                    navbar.classList.remove(
                        'scrolled'
                    );
                }
            }
        );

        /*
        =================================================
        MOBILE MENU
        =================================================
        */

        function openMobileMenu() {

            mobileMenu.classList.add(
                'active'
            );

            mobileOverlay.classList.add(
                'active'
            );

            document.body.style.overflow =
                'hidden';
        }

        function closeMobileMenuFunction() {

            mobileMenu.classList.remove(
                'active'
            );

            mobileOverlay.classList.remove(
                'active'
            );

            document.body.style.overflow =
                '';
        }

        if (mobileToggle) {

            mobileToggle.addEventListener(
                'click',
                openMobileMenu
            );
        }

        if (closeMobileMenu) {

            closeMobileMenu.addEventListener(
                'click',
                closeMobileMenuFunction
            );
        }

        if (mobileOverlay) {

            mobileOverlay.addEventListener(
                'click',
                closeMobileMenuFunction
            );
        }

        /*
        =================================================
        CART SIDEBAR
        =================================================
        */

        function openCart() {

            cartSidebar.classList.add(
                'active'
            );

            cartOverlay.classList.add(
                'active'
            );

            document.body.style.overflow =
                'hidden';
        }

        function closeCartFunction() {

            cartSidebar.classList.remove(
                'active'
            );

            cartOverlay.classList.remove(
                'active'
            );

            document.body.style.overflow =
                '';
        }

        if (cartButton) {

            cartButton.addEventListener(
                'click',
                openCart
            );
        }

        if (closeCart) {

            closeCart.addEventListener(
                'click',
                closeCartFunction
            );
        }

        if (cartOverlay) {

            cartOverlay.addEventListener(
                'click',
                closeCartFunction
            );
        }

        /*
        =================================================
        PROFILE DROPDOWN
        =================================================
        */

        if (
            profileButton &&
            profileDropdown
        ) {

            profileButton.addEventListener(
                'click',
                function (event) {

                    event.stopPropagation();

                    profileDropdown.classList.toggle(
                        'active'
                    );
                }
            );

            document.addEventListener(
                'click',
                function (event) {

                    if (
                        !event.target.closest(
                            '#aurumProfileWrapper'
                        )
                    ) {

                        profileDropdown.classList.remove(
                            'active'
                        );
                    }
                }
            );
        }

        /*
        =================================================
        ESC KEY SUPPORT
        =================================================
        */

        document.addEventListener(
            'keydown',
            function (event) {

                if (event.key === 'Escape') {

                    closeMobileMenuFunction();

                    closeCartFunction();

                    if (profileDropdown) {

                        profileDropdown.classList.remove(
                            'active'
                        );
                    }
                }
            }
        );

        /*
        =================================================
        CART SYSTEM
        =================================================
        */

        function updateCartCount() {

            const cart =
                JSON.parse(
                    localStorage.getItem(
                        'aurum_cart'
                    ) || '[]'
                );

            const cartCount =
                document.getElementById(
                    'aurumCartCount'
                );

            if (cartCount) {

                cartCount.textContent =
                    cart.length;
            }
        }

        updateCartCount();

    }
);

</script>