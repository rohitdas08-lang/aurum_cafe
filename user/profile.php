<?php

declare(strict_types=1);

/*
=========================================================
AURUM CAFE
LUXURY USER PROFILE DASHBOARD
FILE: /user/profile.php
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
MOCK USER DATA
DATABASE READY
=========================================================
*/

$user = [

    'full_name' =>
        $_SESSION['user_name']
        ?? 'Premium Guest',

    'email' =>
        $_SESSION['user_email']
        ?? 'guest@aurumcafe.com',

    'phone' =>
        '+91 9876543210',

    'gender' =>
        'Male',

    'dob' =>
        '2005-08-15',

    'city' =>
        'Chandigarh',

    'join_date' =>
        '12 January 2025',

    'account_status' =>
        'Active',

    'profile_image' =>
        '../assets/images/default-avatar.png'
];

/*
=========================================================
PROFILE STATS
=========================================================
*/

$totalOrders      = 24;
$totalReservations = 12;
$rewardPoints     = 5840;
$wishlistItems    = 18;

/*
=========================================================
LOGIN ACTIVITY
=========================================================
*/

$loginActivities = [

    [
        'device' => 'Chrome on Windows',
        'ip' => '192.168.1.10',
        'location' => 'Chandigarh, India',
        'time' => '22 May 2026 • 10:45 PM'
    ],

    [
        'device' => 'Android App',
        'ip' => '192.168.1.14',
        'location' => 'Mohali, India',
        'time' => '21 May 2026 • 08:12 PM'
    ]

];

/*
=========================================================
ADDRESSES
=========================================================
*/

$addresses = [

    [
        'title' => 'Home',
        'address' =>
            'Sector 70, Mohali, Punjab',
        'default' => true
    ],

    [
        'title' => 'Work',
        'address' =>
            'IT Park, Chandigarh',
        'default' => false
    ]

];

/*
=========================================================
PAYMENTS
=========================================================
*/

$paymentMethods = [

    [
        'type' => 'Visa Card',
        'number' => '**** **** **** 4421'
    ],

    [
        'type' => 'UPI',
        'number' => 'rohit@upi'
    ]

];

/*
=========================================================
PAGE TITLE
=========================================================
*/

$pageTitle =
    'Luxury Profile - Aurum Cafe';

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

<body class="aurum-profile-body">

<!-- =====================================================
PROFILE HERO
===================================================== -->

<section class="aurum-profile-hero">

    <div class="aurum-profile-glow"></div>

    <div class="container">

        <div class="aurum-profile-breadcrumb reveal-up">

            <a href="../index.php">

                Home

            </a>

            <span>/</span>

            <span>

                Profile

            </span>

        </div>

        <div class="aurum-profile-hero-content reveal-up">

            <span class="aurum-profile-tag">

                LUXURY ACCOUNT EXPERIENCE

            </span>

            <h1>

                Welcome Back,
                <?= htmlspecialchars($user['full_name']); ?>

            </h1>

            <p>

                Manage your luxury hospitality profile,
                security settings,
                preferences,
                and premium experiences.

            </p>

        </div>

    </div>

</section>

<!-- =====================================================
PROFILE OVERVIEW
===================================================== -->

<section class="aurum-profile-overview">

    <div class="container">

        <div class="aurum-profile-card reveal-up">

            <div class="aurum-profile-avatar-area">

                <img
                    src="<?= htmlspecialchars($user['profile_image']); ?>"
                    alt="Profile Avatar"
                    class="aurum-profile-avatar"
                >

                <button
                    class="aurum-profile-button secondary"
                >

                    Upload Avatar

                </button>

            </div>

            <div class="aurum-profile-details">

                <span class="aurum-member-badge">

                    PREMIUM MEMBER

                </span>

                <h2>

                    <?= htmlspecialchars($user['full_name']); ?>

                </h2>

                <p>

                    <?= htmlspecialchars($user['email']); ?>

                </p>

                <p>

                    <?= htmlspecialchars($user['phone']); ?>

                </p>

                <div class="aurum-profile-meta">

                    <span>

                        Joined:
                        <?= htmlspecialchars($user['join_date']); ?>

                    </span>

                    <span>

                        Status:
                        <?= htmlspecialchars($user['account_status']); ?>

                    </span>

                </div>

                <button
                    class="aurum-profile-button primary"
                >

                    Edit Profile

                </button>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
PERSONAL INFORMATION
===================================================== -->

<section class="aurum-profile-info">

    <div class="container">

        <div class="aurum-profile-section-heading reveal-up">

            <span>

                PERSONAL INFORMATION

            </span>

            <h2>

                Update Your Profile

            </h2>

        </div>

        <form
            class="aurum-profile-form reveal-up"
            method="POST"
            autocomplete="off"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken); ?>"
            >

            <div class="aurum-profile-grid">

                <div class="aurum-profile-field">

                    <label>

                        Full Name

                    </label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars($user['full_name']); ?>"
                    >

                </div>

                <div class="aurum-profile-field">

                    <label>

                        Email Address

                    </label>

                    <input
                        type="email"
                        value="<?= htmlspecialchars($user['email']); ?>"
                    >

                </div>

                <div class="aurum-profile-field">

                    <label>

                        Phone Number

                    </label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars($user['phone']); ?>"
                    >

                </div>

                <div class="aurum-profile-field">

                    <label>

                        Gender

                    </label>

                    <select>

                        <option selected>

                            <?= htmlspecialchars($user['gender']); ?>

                        </option>

                        <option>

                            Male

                        </option>

                        <option>

                            Female

                        </option>

                        <option>

                            Other

                        </option>

                    </select>

                </div>

                <div class="aurum-profile-field">

                    <label>

                        Date Of Birth

                    </label>

                    <input
                        type="date"
                        value="<?= htmlspecialchars($user['dob']); ?>"
                    >

                </div>

                <div class="aurum-profile-field">

                    <label>

                        City / Location

                    </label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars($user['city']); ?>"
                    >

                </div>

            </div>

            <button
                type="submit"
                class="aurum-profile-button primary"
            >

                Save Changes

            </button>

        </form>

    </div>

</section>

<!-- =====================================================
ACCOUNT SECURITY
===================================================== -->

<section class="aurum-account-security">

    <div class="container">

        <div class="aurum-profile-section-heading reveal-up">

            <span>

                ACCOUNT SECURITY

            </span>

            <h2>

                Secure Your Account

            </h2>

        </div>

        <div class="aurum-security-card reveal-up">

            <div class="aurum-security-badge">

                🔒 Secure Account

            </div>

            <form
                class="aurum-security-form"
                method="POST"
            >

                <div class="aurum-profile-grid">

                    <div class="aurum-profile-field">

                        <label>

                            Current Password

                        </label>

                        <input
                            type="password"
                            placeholder="Current password"
                        >

                    </div>

                    <div class="aurum-profile-field">

                        <label>

                            New Password

                        </label>

                        <input
                            type="password"
                            id="newPassword"
                            placeholder="New password"
                        >

                        <small
                            class="aurum-password-strength"
                            id="passwordStrength"
                        >

                            Password Strength:
                            Weak

                        </small>

                    </div>

                    <div class="aurum-profile-field">

                        <label>

                            Confirm Password

                        </label>

                        <input
                            type="password"
                            placeholder="Confirm password"
                        >

                    </div>

                </div>

                <button
                    type="submit"
                    class="aurum-profile-button primary"
                >

                    Change Password

                </button>

            </form>

        </div>

    </div>

</section>

<!-- =====================================================
LOGIN ACTIVITY
===================================================== -->

<section class="aurum-login-activity">

    <div class="container">

        <div class="aurum-profile-section-heading reveal-up">

            <span>

                LOGIN ACTIVITY

            </span>

            <h2>

                Recent Device Sessions

            </h2>

        </div>

        <div class="aurum-activity-grid">

            <?php foreach ($loginActivities as $activity) : ?>

                <div class="aurum-activity-card reveal-up">

                    <h3>

                        <?= htmlspecialchars($activity['device']); ?>

                    </h3>

                    <p>

                        IP:
                        <?= htmlspecialchars($activity['ip']); ?>

                    </p>

                    <p>

                        <?= htmlspecialchars($activity['location']); ?>

                    </p>

                    <span>

                        <?= htmlspecialchars($activity['time']); ?>

                    </span>

                </div>

            <?php endforeach; ?>

        </div>

        <div class="aurum-logout-all reveal-up">

            <button
                class="aurum-profile-button secondary"
            >

                Logout All Devices

            </button>

        </div>

    </div>

</section>

<!-- =====================================================
PREFERENCES
===================================================== -->

<section class="aurum-profile-preferences">

    <div class="container">

        <div class="aurum-profile-section-heading reveal-up">

            <span>

                PROFILE PREFERENCES

            </span>

            <h2>

                Customize Your Experience

            </h2>

        </div>

        <div class="aurum-preferences-grid">

            <?php

            $preferences = [

                'Email Notifications',
                'Order Updates',
                'Reservation Alerts',
                'Promotional Offers',
                'Dark Mode'
            ];

            ?>

            <?php foreach ($preferences as $preference) : ?>

                <div class="aurum-preference-card reveal-up">

                    <span>

                        <?= htmlspecialchars($preference); ?>

                    </span>

                    <label class="aurum-switch">

                        <input
                            type="checkbox"
                            checked
                        >

                        <span class="aurum-slider"></span>

                    </label>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<!-- =====================================================
ADDRESSES
===================================================== -->

<section class="aurum-addresses">

    <div class="container">

        <div class="aurum-profile-section-heading reveal-up">

            <span>

                SAVED ADDRESSES

            </span>

            <h2>

                Manage Delivery Addresses

            </h2>

        </div>

        <div class="aurum-address-grid">

            <?php foreach ($addresses as $address) : ?>

                <div class="aurum-address-card reveal-up">

                    <?php if ($address['default']) : ?>

                        <span class="aurum-default-badge">

                            DEFAULT

                        </span>

                    <?php endif; ?>

                    <h3>

                        <?= htmlspecialchars($address['title']); ?>

                    </h3>

                    <p>

                        <?= htmlspecialchars($address['address']); ?>

                    </p>

                    <div class="aurum-address-actions">

                        <button
                            class="aurum-profile-button secondary"
                        >

                            Edit

                        </button>

                        <button
                            class="aurum-profile-button danger"
                        >

                            Remove

                        </button>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<!-- =====================================================
PAYMENTS
===================================================== -->

<section class="aurum-payment-methods">

    <div class="container">

        <div class="aurum-profile-section-heading reveal-up">

            <span>

                PAYMENT METHODS

            </span>

            <h2>

                Secure Payment Options

            </h2>

        </div>

        <div class="aurum-payment-grid">

            <?php foreach ($paymentMethods as $method) : ?>

                <div class="aurum-payment-card reveal-up">

                    <h3>

                        <?= htmlspecialchars($method['type']); ?>

                    </h3>

                    <p>

                        <?= htmlspecialchars($method['number']); ?>

                    </p>

                    <span>

                        SECURE PAYMENT

                    </span>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<!-- =====================================================
ACCOUNT MANAGEMENT
===================================================== -->

<section class="aurum-account-management">

    <div class="container">

        <div class="aurum-profile-section-heading reveal-up">

            <span>

                ACCOUNT MANAGEMENT

            </span>

            <h2>

                Manage Your Account

            </h2>

        </div>

        <div class="aurum-account-management-grid">

            <button
                class="aurum-profile-button secondary reveal-up"
            >

                Export Account Data

            </button>

            <button
                class="aurum-profile-button secondary reveal-up"
            >

                Privacy Settings

            </button>

            <button
                class="aurum-profile-button warning reveal-up"
            >

                Deactivate Account

            </button>

            <button
                class="aurum-profile-button danger reveal-up"
            >

                Delete Account

            </button>

        </div>

    </div>

</section>

<!-- =====================================================
PROFILE STATS
===================================================== -->

<section class="aurum-profile-stats">

    <div class="container">

        <div class="aurum-profile-stats-grid">

            <div class="aurum-profile-stat-card reveal-up">

                <h2
                    class="counter"
                    data-target="<?= $totalOrders; ?>"
                >

                    0

                </h2>

                <p>

                    Total Orders

                </p>

            </div>

            <div class="aurum-profile-stat-card reveal-up">

                <h2
                    class="counter"
                    data-target="<?= $totalReservations; ?>"
                >

                    0

                </h2>

                <p>

                    Reservations

                </p>

            </div>

            <div class="aurum-profile-stat-card reveal-up">

                <h2
                    class="counter"
                    data-target="<?= $rewardPoints; ?>"
                >

                    0

                </h2>

                <p>

                    Reward Points

                </p>

            </div>

            <div class="aurum-profile-stat-card reveal-up">

                <h2
                    class="counter"
                    data-target="<?= $wishlistItems; ?>"
                >

                    0

                </h2>

                <p>

                    Wishlist Items

                </p>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
SUPPORT
===================================================== -->

<section class="aurum-profile-support">

    <div class="container">

        <div class="aurum-support-card reveal-up">

            <span>

                PREMIUM SUPPORT

            </span>

            <h2>

                Need Hospitality Assistance?

            </h2>

            <p>

                Contact our luxury support team
                for account assistance,
                security help,
                or hospitality support.

            </p>

            <div class="aurum-support-buttons">

                <a
                    href="../contact.php"
                    class="aurum-profile-button primary"
                >

                    Contact Support

                </a>

                <a
                    href="#"
                    class="aurum-profile-button secondary"
                >

                    Report Issue

                </a>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
FINAL CTA
===================================================== -->

<section class="aurum-profile-cta">

    <div class="container">

        <div class="aurum-profile-cta-card reveal-up">

            <h2>

                Continue Your
                Luxury Experience

            </h2>

            <p>

                Explore premium cuisine,
                reserve luxury tables,
                and enjoy cinematic hospitality.

            </p>

            <div class="aurum-profile-cta-buttons">

                <a
                    href="dashboard.php"
                    class="aurum-profile-button primary"
                >

                    Back To Dashboard

                </a>

                <a
                    href="../menu.php"
                    class="aurum-profile-button secondary"
                >

                    Explore Menu

                </a>

                <a
                    href="../reservation.php"
                    class="aurum-profile-button secondary"
                >

                    Reserve Table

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
    PASSWORD STRENGTH
    =====================================================
    */

    const passwordInput =
        document.getElementById(
            'newPassword'
        );

    const passwordStrength =
        document.getElementById(
            'passwordStrength'
        );

    if (passwordInput) {

        passwordInput.addEventListener(

            'input',

            () => {

                const value =
                    passwordInput.value;

                let strength =
                    'Weak';

                if (

                    value.length >= 8 &&
                    /[A-Z]/.test(value) &&
                    /[0-9]/.test(value)

                ) {

                    strength =
                        'Strong';
                }

                else if (
                    value.length >= 6
                ) {

                    strength =
                        'Medium';
                }

                passwordStrength.innerHTML =
                    'Password Strength: ' +
                    strength;
            }
        );
    }

    /*
    =====================================================
    REVEAL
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