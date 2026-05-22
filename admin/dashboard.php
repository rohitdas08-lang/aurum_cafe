<?php
session_start();

/* =========================================================
AUTH CHECK
========================================================= */
if (!isset($_SESSION['admin'])) {

    header("Location: login.php");
    exit();

}

/* =========================================================
CONFIG
========================================================= */
require_once("../includes/config.php");

$conn = getDBConnection();

/* =========================================================
PAGE TITLE
========================================================= */
$pageTitle = "Aurum Admin Dashboard";

/* =========================================================
FETCH DASHBOARD STATS
========================================================= */
$totalOrders = fetchAll("
    SELECT COUNT(*) AS total 
    FROM orders
")[0]['total'] ?? 0;

$totalRevenue = fetchAll("
    SELECT SUM(total_price) AS total 
    FROM orders
")[0]['total'] ?? 0;

$totalItems = fetchAll("
    SELECT COUNT(*) AS total 
    FROM menu_item
")[0]['total'] ?? 0;

/* =========================================================
RECENT ORDERS
========================================================= */
$recentOrders = fetchAll("
    SELECT *
    FROM orders
    ORDER BY id DESC
    LIMIT 10
");

/* =========================================================
TOP MENU ITEMS
========================================================= */
$popularItems = fetchAll("
    SELECT name, price
    FROM menu_item
    ORDER BY id DESC
    LIMIT 5
");

/* =========================================================
ADMIN INFO
========================================================= */
$adminName = $_SESSION['admin'] ?? 'Admin';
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
    <?= $pageTitle; ?>
</title>

<!-- DASHBOARD CSS -->
<link 
    rel="stylesheet" 
    href="../assets/css/aurumstyle.css"
>

</head>

<body>

<!-- =========================================================
ADMIN DASHBOARD WRAPPER
========================================================= -->
<div class="aurum-admin-dashboard">

    <!-- =====================================================
    SIDEBAR
    ====================================================== -->
    <aside class="aurum-admin-sidebar" id="aurumAdminSidebar">

        <!-- LOGO -->
        <div class="aurum-admin-brand">

            <a href="../index.php" class="aurum-admin-brand-link">

                <div class="aurum-admin-logo">
                    A
                </div>

                <div class="aurum-admin-brand-content">

                    <h2>
                        AURUM
                    </h2>

                    <span>
                        Hospitality Admin
                    </span>

                </div>

            </a>

        </div>

        <!-- NAVIGATION -->
        <nav class="aurum-admin-nav">

            <ul class="aurum-admin-nav-list">

                <!-- DASHBOARD -->
                <li class="active">

                    <a href="dashboard.php">

                        <span class="aurum-nav-icon">
                            📊
                        </span>

                        <span>
                            Dashboard
                        </span>

                    </a>

                </li>

                <!-- ADD ITEM -->
                <li>

                    <a href="add-item.php">

                        <span class="aurum-nav-icon">
                            ➕
                        </span>

                        <span>
                            Add Menu Item
                        </span>

                    </a>

                </li>

                <!-- MANAGE ITEMS -->
                <li>

                    <a href="manage-items.php">

                        <span class="aurum-nav-icon">
                            🍽️
                        </span>

                        <span>
                            Menu Management
                        </span>

                    </a>

                </li>

                <!-- ORDERS -->
                <li>

                    <a href="#recentOrdersSection">

                        <span class="aurum-nav-icon">
                            🛒
                        </span>

                        <span>
                            Orders
                        </span>

                    </a>

                </li>

                <!-- ANALYTICS -->
                <li>

                    <a href="#analyticsSection">

                        <span class="aurum-nav-icon">
                            📈
                        </span>

                        <span>
                            Analytics
                        </span>

                    </a>

                </li>

                <!-- SETTINGS -->
                <li>

                    <a href="#">

                        <span class="aurum-nav-icon">
                            ⚙️
                        </span>

                        <span>
                            Settings
                        </span>

                    </a>

                </li>

            </ul>

        </nav>

        <!-- SIDEBAR FOOTER -->
        <div class="aurum-admin-sidebar-footer">

            <a href="logout.php" class="aurum-admin-logout">

                <span>
                    🚪
                </span>

                Logout

            </a>

        </div>

    </aside>

    <!-- =====================================================
    MAIN CONTENT
    ====================================================== -->
    <main class="aurum-admin-main">

        <!-- =================================================
        DASHBOARD TOPBAR
        ================================================== -->
        <header class="aurum-admin-topbar">

            <!-- LEFT -->
            <div class="aurum-admin-topbar-left">

                <button 
                    class="aurum-sidebar-toggle"
                    id="aurumSidebarToggle"
                >

                    ☰

                </button>

                <div>

                    <span class="aurum-dashboard-tag">
                        Premium Hospitality Management
                    </span>

                    <h1>
                        Welcome Back,
                        <?= htmlspecialchars($adminName); ?>
                    </h1>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="aurum-admin-topbar-right">

                <!-- SEARCH -->
                <div class="aurum-admin-search">

                    <input 
                        type="text"
                        id="orderSearch"
                        placeholder="Search orders, customers..."
                    >

                </div>

                <!-- PROFILE -->
                <div class="aurum-admin-profile">

                    <div class="aurum-admin-avatar">
                        A
                    </div>

                    <div class="aurum-admin-profile-content">

                        <h4>
                            <?= htmlspecialchars($adminName); ?>
                        </h4>

                        <span>
                            System Administrator
                        </span>

                    </div>

                </div>

            </div>

        </header>

        <!-- =================================================
        DASHBOARD OVERVIEW
        ================================================== -->
        <section class="aurum-dashboard-overview">

            <!-- CARD -->
            <article class="aurum-stat-card">

                <div class="aurum-stat-icon">
                    🛒
                </div>

                <div class="aurum-stat-content">

                    <span>
                        Total Orders
                    </span>

                    <h3>
                        <?= $totalOrders; ?>
                    </h3>

                    <p>
                        Active customer orders
                    </p>

                </div>

            </article>

            <!-- CARD -->
            <article class="aurum-stat-card">

                <div class="aurum-stat-icon">
                    💰
                </div>

                <div class="aurum-stat-content">

                    <span>
                        Revenue
                    </span>

                    <h3>
                        ₹<?= number_format($totalRevenue ?? 0); ?>
                    </h3>

                    <p>
                        Total business revenue
                    </p>

                </div>

            </article>

            <!-- CARD -->
            <article class="aurum-stat-card">

                <div class="aurum-stat-icon">
                    🍽️
                </div>

                <div class="aurum-stat-content">

                    <span>
                        Menu Items
                    </span>

                    <h3>
                        <?= $totalItems; ?>
                    </h3>

                    <p>
                        Active menu products
                    </p>

                </div>

            </article>

            <!-- CARD -->
            <article class="aurum-stat-card">

                <div class="aurum-stat-icon">
                    ⭐
                </div>

                <div class="aurum-stat-content">

                    <span>
                        Guest Satisfaction
                    </span>

                    <h3>
                        4.9★
                    </h3>

                    <p>
                        Premium hospitality rating
                    </p>

                </div>

            </article>

        </section>

        <!-- =================================================
        DASHBOARD GRID
        ================================================== -->
        <section class="aurum-dashboard-grid">

            <!-- =============================================
            RECENT ORDERS
            ============================================== -->
            <div 
                class="aurum-dashboard-card aurum-orders-card"
                id="recentOrdersSection"
            >

                <!-- HEADER -->
                <div class="aurum-card-header">

                    <div>

                        <span>
                            Restaurant Operations
                        </span>

                        <h2>
                            Recent Orders
                        </h2>

                    </div>

                    <a href="#" class="aurum-card-action">

                        View All

                    </a>

                </div>

                <!-- TABLE -->
                <div class="aurum-table-wrapper">

                    <table class="aurum-admin-table">

                        <thead>

                            <tr>

                                <th>
                                    Order ID
                                </th>

                                <th>
                                    Customer
                                </th>

                                <th>
                                    Phone
                                </th>

                                <th>
                                    Order Details
                                </th>

                                <th>
                                    Total
                                </th>

                                <th>
                                    Date
                                </th>

                                <th>
                                    Action
                                </th>

                            </tr>

                        </thead>

                        <tbody id="orderTable">

                        <?php if(!empty($recentOrders)): ?>

                            <?php foreach($recentOrders as $order): ?>

                            <tr>

                                <td>
                                    #<?= $order['id']; ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($order['customer_name']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($order['phone']); ?>
                                </td>

                                <td class="aurum-order-items">

                                    <?= htmlspecialchars($order['items']); ?>

                                </td>

                                <td>

                                    ₹<?= number_format($order['total_price']); ?>

                                </td>

                                <td>

                                    <?= date(
                                        "d M Y",
                                        strtotime($order['created_at'])
                                    ); ?>

                                </td>

                                <td>

                                    <a 
                                        href="delete-order.php?id=<?= $order['id']; ?>"
                                        class="aurum-delete-btn"
                                        onclick="return confirm('Delete this order?')"
                                    >

                                        Delete

                                    </a>

                                </td>

                            </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="7">

                                    No recent orders found.

                                </td>

                            </tr>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- =============================================
            RIGHT SIDEBAR CONTENT
            ============================================== -->
            <div class="aurum-dashboard-side-content">

                <!-- QUICK ACTIONS -->
                <div class="aurum-dashboard-card">

                    <div class="aurum-card-header">

                        <div>

                            <span>
                                Quick Access
                            </span>

                            <h2>
                                Quick Actions
                            </h2>

                        </div>

                    </div>

                    <div class="aurum-quick-actions">

                        <a href="add-item.php" class="aurum-quick-action-card">

                            <span>
                                ➕
                            </span>

                            <h4>
                                Add Menu Item
                            </h4>

                        </a>

                        <a href="manage-items.php" class="aurum-quick-action-card">

                            <span>
                                📋
                            </span>

                            <h4>
                                Manage Menu
                            </h4>

                        </a>

                        <a href="#" class="aurum-quick-action-card">

                            <span>
                                📅
                            </span>

                            <h4>
                                Reservations
                            </h4>

                        </a>

                        <a href="#" class="aurum-quick-action-card">

                            <span>
                                📈
                            </span>

                            <h4>
                                Analytics
                            </h4>

                        </a>

                    </div>

                </div>

                <!-- POPULAR ITEMS -->
                <div 
                    class="aurum-dashboard-card"
                    id="analyticsSection"
                >

                    <div class="aurum-card-header">

                        <div>

                            <span>
                                Menu Insights
                            </span>

                            <h2>
                                Latest Menu Items
                            </h2>

                        </div>

                    </div>

                    <div class="aurum-popular-items">

                        <?php if(!empty($popularItems)): ?>

                            <?php foreach($popularItems as $item): ?>

                            <div class="aurum-popular-item">

                                <div>

                                    <h4>

                                        <?= htmlspecialchars($item['name']); ?>

                                    </h4>

                                    <span>

                                        Premium Menu Item

                                    </span>

                                </div>

                                <strong>

                                    ₹<?= number_format($item['price']); ?>

                                </strong>

                            </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <p>
                                No menu items available.
                            </p>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>

<!-- =========================================================
MOBILE OVERLAY
========================================================= -->
<div 
    class="aurum-admin-overlay"
    id="aurumAdminOverlay"
></div>

<!-- =========================================================
DASHBOARD SCRIPT
========================================================= -->
<script>

/* =========================================================
SIDEBAR TOGGLE
========================================================= */
document.addEventListener("DOMContentLoaded", () => {

    const sidebar = document.getElementById("aurumAdminSidebar");

    const toggleBtn = document.getElementById("aurumSidebarToggle");

    const overlay = document.getElementById("aurumAdminOverlay");

    /* =====================================================
    OPEN SIDEBAR
    ===================================================== */
    if(toggleBtn){

        toggleBtn.addEventListener("click", () => {

            sidebar.classList.toggle("active");

            overlay.classList.toggle("active");

        });

    }

    /* =====================================================
    CLOSE SIDEBAR
    ===================================================== */
    if(overlay){

        overlay.addEventListener("click", () => {

            sidebar.classList.remove("active");

            overlay.classList.remove("active");

        });

    }

});


/* =========================================================
ORDER SEARCH FILTER
========================================================= */
const orderSearch = document.getElementById("orderSearch");

if(orderSearch){

    orderSearch.addEventListener("keyup", function(){

        let value = this.value.toLowerCase();

        document.querySelectorAll("#orderTable tr")
        .forEach(row => {

            row.style.display =
            row.innerText.toLowerCase().includes(value)
            ? ""
            : "none";

        });

    });

}
</script>

</body>
</html>