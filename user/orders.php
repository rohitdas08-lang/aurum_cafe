<?php

declare(strict_types=1);

/*
=========================================================
AURUM CAFE
LUXURY ORDERS DASHBOARD
FILE: /user/orders.php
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
DATABASE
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
USER
=========================================================
*/

$userId =
    (int) $_SESSION['user_id'];

/*
=========================================================
MOCK ORDER DATA
DATABASE READY STRUCTURE
=========================================================
*/

$orders = [

    [
        'id' => 'AC1024',
        'items' => 'Luxury Pasta, Signature Coffee',
        'quantity' => 2,
        'date' => '22 May 2026',
        'amount' => 1850,
        'payment_method' => 'UPI',
        'status' => 'Completed',
        'delivery_status' => 'Delivered',
        'image' => 'pasta.jpg',
        'eta' => 'Delivered'
    ],

    [
        'id' => 'AC1025',
        'items' => 'Chef Special Dining',
        'quantity' => 1,
        'date' => '23 May 2026',
        'amount' => 2950,
        'payment_method' => 'Card',
        'status' => 'Pending',
        'delivery_status' => 'Preparing',
        'image' => 'chef-special.jpg',
        'eta' => '25 mins'
    ]

];

/*
=========================================================
ORDER STATS
=========================================================
*/

$totalOrders      = 24;
$completedOrders  = 18;
$pendingOrders    = 4;
$cancelledOrders  = 2;
$totalSpending    = 58240;

/*
=========================================================
PAGE TITLE
=========================================================
*/

$pageTitle =
    'Luxury Orders - Aurum Cafe';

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

<body class="aurum-orders-body">

<!-- =====================================================
HERO
===================================================== -->

<section class="aurum-orders-hero">

    <div class="aurum-orders-glow"></div>

    <div class="container">

        <div class="aurum-orders-breadcrumb reveal-up">

            <a href="../index.php">

                Home

            </a>

            <span>/</span>

            <span>

                My Orders

            </span>

        </div>

        <div class="aurum-orders-hero-content reveal-up">

            <span class="aurum-orders-tag">

                LUXURY ORDER EXPERIENCE

            </span>

            <h1>

                Manage Your
                Premium Orders

            </h1>

            <p>

                Track luxury food experiences,
                premium hospitality orders,
                invoices,
                delivery progress,
                and reorder your favorite dishes.

            </p>

        </div>

    </div>

</section>

<!-- =====================================================
ORDER STATS
===================================================== -->

<section class="aurum-orders-stats">

    <div class="container">

        <div class="aurum-orders-stats-grid">

            <div class="aurum-orders-stat-card reveal-up">

                <span>📦</span>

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

            <div class="aurum-orders-stat-card reveal-up">

                <span>✅</span>

                <h2
                    class="counter"
                    data-target="<?= $completedOrders; ?>"
                >

                    0

                </h2>

                <p>

                    Completed

                </p>

            </div>

            <div class="aurum-orders-stat-card reveal-up">

                <span>⏳</span>

                <h2
                    class="counter"
                    data-target="<?= $pendingOrders; ?>"
                >

                    0

                </h2>

                <p>

                    Pending

                </p>

            </div>

            <div class="aurum-orders-stat-card reveal-up">

                <span>❌</span>

                <h2
                    class="counter"
                    data-target="<?= $cancelledOrders; ?>"
                >

                    0

                </h2>

                <p>

                    Cancelled

                </p>

            </div>

            <div class="aurum-orders-stat-card reveal-up">

                <span>💰</span>

                <h2
                    class="counter"
                    data-target="<?= $totalSpending; ?>"
                >

                    0

                </h2>

                <p>

                    Total Spending

                </p>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
FILTERS
===================================================== -->

<section class="aurum-orders-filters">

    <div class="container">

        <div class="aurum-orders-filter-bar reveal-up">

            <input
                type="text"
                placeholder="Search Order Number..."
                class="aurum-orders-search"
            >

            <select class="aurum-orders-select">

                <option>

                    All Status

                </option>

                <option>

                    Completed

                </option>

                <option>

                    Pending

                </option>

                <option>

                    Cancelled

                </option>

            </select>

            <input
                type="date"
                class="aurum-orders-date"
            >

            <select class="aurum-orders-select">

                <option>

                    Latest Orders

                </option>

                <option>

                    Highest Amount

                </option>

                <option>

                    Lowest Amount

                </option>

            </select>

        </div>

    </div>

</section>

<!-- =====================================================
ACTIVE ORDERS
===================================================== -->

<section class="aurum-active-orders">

    <div class="container">

        <div class="aurum-orders-heading reveal-up">

            <span>

                ACTIVE ORDERS

            </span>

            <h2>

                Live Delivery Tracking

            </h2>

        </div>

        <div class="aurum-active-orders-grid">

            <?php foreach ($orders as $order) : ?>

                <?php if ($order['status'] !== 'Completed') : ?>

                    <div class="aurum-active-order-card reveal-up">

                        <div class="aurum-active-order-image">

                            <img
                                src="../assets/images/<?= htmlspecialchars($order['image']); ?>"
                                alt="Order"
                            >

                        </div>

                        <div class="aurum-active-order-content">

                            <h3>

                                #<?= htmlspecialchars($order['id']); ?>

                            </h3>

                            <p>

                                <?= htmlspecialchars($order['items']); ?>

                            </p>

                            <div class="aurum-order-progress">

                                <div class="aurum-order-progress-bar"></div>

                            </div>

                            <div class="aurum-active-order-meta">

                                <span>

                                    <?= htmlspecialchars($order['delivery_status']); ?>

                                </span>

                                <span>

                                    ETA:
                                    <?= htmlspecialchars($order['eta']); ?>

                                </span>

                            </div>

                            <button
                                class="aurum-orders-button primary"
                            >

                                Track Order

                            </button>

                        </div>

                    </div>

                <?php endif; ?>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<!-- =====================================================
ORDER HISTORY
===================================================== -->

<section class="aurum-order-history">

    <div class="container">

        <div class="aurum-orders-heading reveal-up">

            <span>

                ORDER HISTORY

            </span>

            <h2>

                Your Luxury Dining Orders

            </h2>

        </div>

        <?php if (!empty($orders)) : ?>

            <div class="aurum-order-history-table reveal-up">

                <div class="aurum-order-history-row header">

                    <div>Order</div>
                    <div>Items</div>
                    <div>Date</div>
                    <div>Total</div>
                    <div>Payment</div>
                    <div>Status</div>
                    <div>Actions</div>

                </div>

                <?php foreach ($orders as $order) : ?>

                    <div class="aurum-order-history-row">

                        <div>

                            #<?= htmlspecialchars($order['id']); ?>

                        </div>

                        <div>

                            <?= htmlspecialchars($order['items']); ?>

                        </div>

                        <div>

                            <?= htmlspecialchars($order['date']); ?>

                        </div>

                        <div>

                            ₹<?= number_format($order['amount']); ?>

                        </div>

                        <div>

                            <?= htmlspecialchars($order['payment_method']); ?>

                        </div>

                        <div>

                            <span
                                class="aurum-order-status <?= strtolower($order['status']); ?>"
                            >

                                <?= htmlspecialchars($order['status']); ?>

                            </span>

                        </div>

                        <div class="aurum-order-actions">

                            <button
                                class="aurum-orders-button secondary aurum-open-modal"
                            >

                                Invoice

                            </button>

                            <button
                                class="aurum-orders-button primary"
                            >

                                Reorder

                            </button>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else : ?>

            <!-- =================================================
            EMPTY STATE
            ================================================== -->

            <div class="aurum-empty-orders reveal-up">

                <div class="aurum-empty-orders-icon">

                    🍽️

                </div>

                <h3>

                    No Orders Yet

                </h3>

                <p>

                    Start exploring luxury dishes
                    and cinematic hospitality experiences.

                </p>

                <a
                    href="../menu.php"
                    class="aurum-orders-button primary"
                >

                    Explore Menu

                </a>

            </div>

        <?php endif; ?>

    </div>

</section>

<!-- =====================================================
TRACK ORDER
===================================================== -->

<section class="aurum-track-order">

    <div class="container">

        <div class="aurum-orders-heading reveal-up">

            <span>

                ORDER TRACKING

            </span>

            <h2>

                Delivery Progress

            </h2>

        </div>

        <div class="aurum-track-timeline reveal-up">

            <div class="aurum-track-step active">

                <div class="aurum-track-dot"></div>

                <h4>

                    Order Placed

                </h4>

            </div>

            <div class="aurum-track-step active">

                <div class="aurum-track-dot"></div>

                <h4>

                    Preparing

                </h4>

            </div>

            <div class="aurum-track-step">

                <div class="aurum-track-dot"></div>

                <h4>

                    Dispatched

                </h4>

            </div>

            <div class="aurum-track-step">

                <div class="aurum-track-dot"></div>

                <h4>

                    Delivered

                </h4>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
REORDER SECTION
===================================================== -->

<section class="aurum-reorder-section">

    <div class="container">

        <div class="aurum-orders-heading reveal-up">

            <span>

                FAVORITE REORDERS

            </span>

            <h2>

                Frequently Ordered Dishes

            </h2>

        </div>

        <div class="aurum-reorder-grid">

            <div class="aurum-reorder-card reveal-up">

                <img
                    src="../assets/images/pasta.jpg"
                    alt="Luxury Pasta"
                >

                <h3>

                    Luxury Truffle Pasta

                </h3>

                <button
                    class="aurum-orders-button primary"
                >

                    Add To Cart

                </button>

            </div>

            <div class="aurum-reorder-card reveal-up">

                <img
                    src="../assets/images/coffee.jpg"
                    alt="Coffee"
                >

                <h3>

                    Signature Espresso

                </h3>

                <button
                    class="aurum-orders-button primary"
                >

                    Add To Cart

                </button>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
SUPPORT
===================================================== -->

<section class="aurum-orders-support">

    <div class="container">

        <div class="aurum-orders-support-card reveal-up">

            <span>

                PREMIUM SUPPORT

            </span>

            <h2>

                Need Help With Your Order?

            </h2>

            <p>

                Contact our luxury hospitality support
                team for refunds,
                order assistance,
                invoice support,
                or delivery issues.

            </p>

            <div class="aurum-orders-support-buttons">

                <a
                    href="../contact.php"
                    class="aurum-orders-button primary"
                >

                    Contact Support

                </a>

                <a
                    href="#"
                    class="aurum-orders-button secondary"
                >

                    Refund Help

                </a>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
CTA
===================================================== -->

<section class="aurum-orders-cta">

    <div class="container">

        <div class="aurum-orders-cta-card reveal-up">

            <h2>

                Continue Your
                Luxury Experience

            </h2>

            <p>

                Explore premium cuisine,
                cinematic hospitality,
                and unforgettable dining moments.

            </p>

            <div class="aurum-orders-cta-buttons">

                <a
                    href="../menu.php"
                    class="aurum-orders-button primary"
                >

                    Explore Menu

                </a>

                <a
                    href="../reservation.php"
                    class="aurum-orders-button secondary"
                >

                    Reserve Table

                </a>

                <a
                    href="../shop.php"
                    class="aurum-orders-button secondary"
                >

                    Continue Shopping

                </a>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
ORDER DETAILS MODAL
===================================================== -->

<div
    class="aurum-order-modal"
    id="aurumOrderModal"
>

    <div class="aurum-order-modal-content">

        <button
            class="aurum-order-modal-close"
            id="aurumOrderModalClose"
        >

            ×

        </button>

        <h2>

            Order Details

        </h2>

        <div class="aurum-order-modal-details">

            <p>

                <strong>Customer:</strong>
                Premium Guest

            </p>

            <p>

                <strong>Order ID:</strong>
                #AC1024

            </p>

            <p>

                <strong>Items:</strong>
                Luxury Pasta, Signature Coffee

            </p>

            <p>

                <strong>Taxes:</strong>
                ₹150

            </p>

            <p>

                <strong>Delivery:</strong>
                ₹80

            </p>

            <p>

                <strong>Total:</strong>
                ₹1,850

            </p>

        </div>

    </div>

</div>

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
    MODAL
    =====================================================
    */

    const modal =
        document.getElementById(
            'aurumOrderModal'
        );

    const openButtons =
        document.querySelectorAll(
            '.aurum-open-modal'
        );

    const closeButton =
        document.getElementById(
            'aurumOrderModalClose'
        );

    openButtons.forEach((button) => {

        button.addEventListener(
            'click',

            () => {

                modal.classList.add(
                    'active'
                );
            }
        );
    });

    if (closeButton) {

        closeButton.addEventListener(
            'click',

            () => {

                modal.classList.remove(
                    'active'
                );
            }
        );
    }

    window.addEventListener(
        'click',

        (event) => {

            if (event.target === modal) {

                modal.classList.remove(
                    'active'
                );
            }
        }
    );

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