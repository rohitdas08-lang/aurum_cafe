<?php

declare(strict_types=1);

/*
=========================================================
AURUM CAFE
LUXURY USER DASHBOARD
FILE: /user/dashboard.php
=========================================================
*/

/*
=========================================================
START SESSION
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
AUTH VALIDATION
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
DATABASE CONNECTION
=========================================================
*/

try {

    $pdo = new PDO(

        'mysql:host=' . DB_HOST .
        ';dbname=' . DB_NAME .
        ';charset=utf8mb4',

        DB_USER,
        DB_PASS
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $exception) {

    die('Database connection failed.');
}

/*
=========================================================
FETCH USER
=========================================================
*/

$userId =
    (int) $_SESSION['user_id'];

$userQuery = "
    SELECT
        *
    FROM users
    WHERE id = :id
    LIMIT 1
";

$userStatement =
    $pdo->prepare(
        $userQuery
    );

$userStatement->execute([

    ':id' => $userId

]);

$user =
    $userStatement->fetch();

/*
=========================================================
SAFE USER DATA
=========================================================
*/

$fullName =
    htmlspecialchars(
        $user['full_name'] ?? 'Guest User',
        ENT_QUOTES,
        'UTF-8'
    );

$email =
    htmlspecialchars(
        $user['email'] ?? '',
        ENT_QUOTES,
        'UTF-8'
    );

$phone =
    htmlspecialchars(
        $user['phone'] ?? '',
        ENT_QUOTES,
        'UTF-8'
    );

$profileImage =
    htmlspecialchars(
        $user['profile_image']
        ??
        'default-avatar.png',
        ENT_QUOTES,
        'UTF-8'
    );

$accountStatus =
    htmlspecialchars(
        $user['account_status']
        ?? 'active',
        ENT_QUOTES,
        'UTF-8'
    );

$joinDate =
    date(
        'd M Y',
        strtotime(
            $user['created_at']
            ?? 'now'
        )
    );

/*
=========================================================
MOCK DASHBOARD DATA
=========================================================
*/

$totalOrders      = 24;
$completedOrders  = 18;
$pendingOrders    = 4;
$cancelledOrders  = 2;

$rewardPoints     = 1850;
$membershipLevel  = 'Gold Member';

/*
=========================================================
PAGE TITLE
=========================================================
*/

$pageTitle =
    'Luxury Dashboard - Aurum Cafe';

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

<body class="aurum-dashboard-body">

<!-- =====================================================
DASHBOARD HERO
===================================================== -->

<section class="aurum-dashboard-hero">

    <div class="aurum-dashboard-glow"></div>

    <div class="container">

        <div class="aurum-dashboard-hero-layout">

            <div class="aurum-dashboard-hero-content reveal-up">

                <span class="aurum-dashboard-tag">

                    PREMIUM MEMBER DASHBOARD

                </span>

                <h1>

                    Welcome Back,
                    <?= $fullName; ?>

                </h1>

                <p>

                    Manage your luxury dining experiences,
                    reservations,
                    rewards,
                    orders,
                    and premium hospitality services.

                </p>

            </div>

            <div class="aurum-dashboard-time reveal-up">

                <span>

                    Current Date

                </span>

                <h3 id="dashboardDate"></h3>

                <p id="dashboardTime"></p>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
PROFILE SECTION
===================================================== -->

<section class="aurum-dashboard-profile">

    <div class="container">

        <div class="aurum-dashboard-profile-card reveal-up">

            <div class="aurum-dashboard-profile-left">

                <div class="aurum-dashboard-avatar-wrapper">

                    <img
                        src="../assets/images/<?= $profileImage; ?>"
                        alt="User Avatar"
                        class="aurum-dashboard-avatar"
                    >

                </div>

                <div>

                    <h2>

                        <?= $fullName; ?>

                    </h2>

                    <p>

                        <?= $email; ?>

                    </p>

                    <p>

                        <?= $phone; ?>

                    </p>

                </div>

            </div>

            <div class="aurum-dashboard-profile-right">

                <span class="aurum-member-badge">

                    Premium Member

                </span>

                <span class="aurum-status-badge">

                    <?= ucfirst($accountStatus); ?>

                </span>

                <p>

                    Joined:
                    <?= $joinDate; ?>

                </p>

                <div class="aurum-dashboard-profile-buttons">

                    <a
                        href="profile.php"
                        class="aurum-dashboard-button primary"
                    >

                        Edit Profile

                    </a>

                    <a
                        href="upload-avatar.php"
                        class="aurum-dashboard-button secondary"
                    >

                        Upload Avatar

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
QUICK ACTIONS
===================================================== -->

<section class="aurum-dashboard-actions">

    <div class="container">

        <div class="aurum-dashboard-grid">

            <a href="orders.php" class="aurum-dashboard-action-card reveal-up">
                <span>📦</span>
                <h3>My Orders</h3>
            </a>

            <a href="wishlist.php" class="aurum-dashboard-action-card reveal-up">
                <span>❤️</span>
                <h3>Wishlist</h3>
            </a>

            <a href="../reservation.php" class="aurum-dashboard-action-card reveal-up">
                <span>🍽️</span>
                <h3>Reservations</h3>
            </a>

            <a href="addresses.php" class="aurum-dashboard-action-card reveal-up">
                <span>📍</span>
                <h3>Saved Addresses</h3>
            </a>

            <a href="settings.php" class="aurum-dashboard-action-card reveal-up">
                <span>⚙️</span>
                <h3>Account Settings</h3>
            </a>

            <a href="../auth/logout.php" class="aurum-dashboard-action-card reveal-up">
                <span>🚪</span>
                <h3>Logout</h3>
            </a>

        </div>

    </div>

</section>

<!-- =====================================================
ORDER OVERVIEW
===================================================== -->

<section class="aurum-dashboard-overview">

    <div class="container">

        <div class="aurum-dashboard-section-heading reveal-up">

            <span>

                ORDER OVERVIEW

            </span>

            <h2>

                Your Hospitality Activity

            </h2>

        </div>

        <div class="aurum-dashboard-stats-grid">

            <div class="aurum-dashboard-stat-card reveal-up">

                <h2 class="counter" data-target="<?= $totalOrders; ?>">

                    0

                </h2>

                <p>

                    Total Orders

                </p>

            </div>

            <div class="aurum-dashboard-stat-card reveal-up">

                <h2 class="counter" data-target="<?= $completedOrders; ?>">

                    0

                </h2>

                <p>

                    Completed

                </p>

            </div>

            <div class="aurum-dashboard-stat-card reveal-up">

                <h2 class="counter" data-target="<?= $pendingOrders; ?>">

                    0

                </h2>

                <p>

                    Pending

                </p>

            </div>

            <div class="aurum-dashboard-stat-card reveal-up">

                <h2 class="counter" data-target="<?= $cancelledOrders; ?>">

                    0

                </h2>

                <p>

                    Cancelled

                </p>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
RECENT ORDERS
===================================================== -->

<section class="aurum-dashboard-orders">

    <div class="container">

        <div class="aurum-dashboard-section-heading reveal-up">

            <span>

                RECENT ORDERS

            </span>

            <h2>

                Latest Luxury Orders

            </h2>

        </div>

        <div class="aurum-dashboard-order-table reveal-up">

            <div class="aurum-dashboard-order-row header">

                <div>Order</div>
                <div>Items</div>
                <div>Date</div>
                <div>Status</div>
                <div>Total</div>
                <div>Action</div>

            </div>

            <div class="aurum-dashboard-order-row">

                <div>#AC1024</div>
                <div>Luxury Pasta + Coffee</div>
                <div>22 May 2026</div>
                <div class="success">Completed</div>
                <div>₹1,850</div>

                <div>

                    <a href="#">

                        View

                    </a>

                </div>

            </div>

            <div class="aurum-dashboard-order-row">

                <div>#AC1025</div>
                <div>Chef Special Dining</div>
                <div>21 May 2026</div>
                <div class="pending">Pending</div>
                <div>₹2,950</div>

                <div>

                    <a href="#">

                        View

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
FAVORITES
===================================================== -->

<section class="aurum-dashboard-favorites">

    <div class="container">

        <div class="aurum-dashboard-section-heading reveal-up">

            <span>

                FAVORITE ITEMS

            </span>

            <h2>

                Luxury Favorites

            </h2>

        </div>

        <div class="aurum-dashboard-favorite-grid">

            <div class="aurum-favorite-card reveal-up">

                <img
                    src="../assets/images/pasta.jpg"
                    alt="Luxury Pasta"
                >

                <h3>

                    Luxury Truffle Pasta

                </h3>

                <button>

                    Add To Cart

                </button>

            </div>

            <div class="aurum-favorite-card reveal-up">

                <img
                    src="../assets/images/coffee.jpg"
                    alt="Signature Coffee"
                >

                <h3>

                    Signature Espresso

                </h3>

                <button>

                    Add To Cart

                </button>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
RESERVATIONS
===================================================== -->

<section class="aurum-dashboard-reservations">

    <div class="container">

        <div class="aurum-dashboard-section-heading reveal-up">

            <span>

                RESERVATION HISTORY

            </span>

            <h2>

                Your Table Bookings

            </h2>

        </div>

        <div class="aurum-dashboard-reservation-grid">

            <div class="aurum-dashboard-reservation-card reveal-up">

                <h3>

                    Couple Dining

                </h3>

                <p>

                    Date: 28 May 2026

                </p>

                <p>

                    Guests: 2

                </p>

                <span>

                    Confirmed

                </span>

            </div>

            <div class="aurum-dashboard-reservation-card reveal-up">

                <h3>

                    Birthday Celebration

                </h3>

                <p>

                    Date: 05 Jun 2026

                </p>

                <p>

                    Guests: 8

                </p>

                <span>

                    Pending

                </span>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
SECURITY
===================================================== -->

<section class="aurum-dashboard-security">

    <div class="container">

        <div class="aurum-dashboard-security-card reveal-up">

            <h2>

                Account Security

            </h2>

            <ul>

                <li>

                    ✔ Change Password

                </li>

                <li>

                    ✔ Login Activity Tracking

                </li>

                <li>

                    ✔ Device Session Management

                </li>

                <li>

                    ✔ Secure Protected Account

                </li>

            </ul>

        </div>

    </div>

</section>

<!-- =====================================================
REWARDS
===================================================== -->

<section class="aurum-dashboard-rewards">

    <div class="container">

        <div class="aurum-dashboard-reward-card reveal-up">

            <span>

                LOYALTY PROGRAM

            </span>

            <h2>

                <?= $membershipLevel; ?>

            </h2>

            <p>

                Reward Points:
                <?= number_format($rewardPoints); ?>

            </p>

            <div class="aurum-dashboard-progress">

                <div class="aurum-dashboard-progress-bar"></div>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
NOTIFICATIONS
===================================================== -->

<section class="aurum-dashboard-notifications">

    <div class="container">

        <div class="aurum-dashboard-section-heading reveal-up">

            <span>

                NOTIFICATIONS

            </span>

            <h2>

                Latest Updates

            </h2>

        </div>

        <div class="aurum-dashboard-notification-list">

            <div class="aurum-dashboard-notification reveal-up">

                Your order #AC1024 has been delivered successfully.

            </div>

            <div class="aurum-dashboard-notification reveal-up">

                Your reservation for Couple Dining is confirmed.

            </div>

            <div class="aurum-dashboard-notification reveal-up">

                New luxury desserts available this weekend.

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
FINAL CTA
===================================================== -->

<section class="aurum-dashboard-cta">

    <div class="container">

        <div class="aurum-dashboard-cta-card reveal-up">

            <h2>

                Continue Your
                Luxury Experience

            </h2>

            <p>

                Explore cinematic hospitality,
                premium dining,
                and unforgettable luxury moments.

            </p>

            <div class="aurum-dashboard-cta-buttons">

                <a
                    href="../menu.php"
                    class="aurum-dashboard-button primary"
                >

                    Explore Menu

                </a>

                <a
                    href="../reservation.php"
                    class="aurum-dashboard-button secondary"
                >

                    Reserve Table

                </a>

                <a
                    href="../contact.php"
                    class="aurum-dashboard-button secondary"
                >

                    Contact Support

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
    DATE TIME
    =====================================================
    */

    function updateDateTime()
    {
        const now =
            new Date();

        const dateElement =
            document.getElementById(
                'dashboardDate'
            );

        const timeElement =
            document.getElementById(
                'dashboardTime'
            );

        if (dateElement) {

            dateElement.innerHTML =
                now.toDateString();
        }

        if (timeElement) {

            timeElement.innerHTML =
                now.toLocaleTimeString();
        }
    }

    updateDateTime();

    setInterval(
        updateDateTime,
        1000
    );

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
                    target.toString();

                return;
            }

            counter.innerHTML =
                current.toString();

            requestAnimationFrame(
                updateCounter
            );
        };

        updateCounter();
    });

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