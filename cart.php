<?php

declare(strict_types=1);

$pageTitle = "Luxury Cart - Aurum Cafe";

include("includes/header.php");
include("navbar.php");

/*
=========================================================
RECOMMENDED ITEMS
=========================================================
*/

$recommendedItems = [

    [
        'image' => 'recommended-1.jpg',
        'title' => 'Signature Cappuccino',
        'category' => 'Premium Coffee',
        'price' => '420'
    ],

    [
        'image' => 'recommended-2.jpg',
        'title' => 'Luxury Chocolate Dessert',
        'category' => 'Dessert',
        'price' => '560'
    ],

    [
        'image' => 'recommended-3.jpg',
        'title' => 'Chef Special Pasta',
        'category' => 'Fine Dining',
        'price' => '780'
    ],

    [
        'image' => 'recommended-4.jpg',
        'title' => 'Premium Sushi Plate',
        'category' => 'Signature Dish',
        'price' => '920'
    ]

];

?>

<main class="aurum-cart-page">

    <!-- =====================================================
    HERO SECTION
    ====================================================== -->

    <section class="aurum-cart-hero">

        <div class="aurum-cart-glow"></div>

        <div class="container">

            <div class="aurum-cart-breadcrumb reveal-up">

                <a href="index.php">

                    Home

                </a>

                <span>/</span>

                <span>

                    Luxury Cart

                </span>

            </div>

            <div class="aurum-cart-hero-content reveal-up">

                <span class="aurum-cart-eyebrow">

                    PREMIUM HOSPITALITY EXPERIENCE

                </span>

                <h1 class="aurum-cart-title">

                    Your Luxury
                    Dining Cart

                </h1>

                <p class="aurum-cart-description">

                    Review your premium dining selections,
                    handcrafted beverages,
                    luxury desserts,
                    and cinematic hospitality experiences.

                </p>

            </div>

        </div>

    </section>

    <!-- =====================================================
    CART SECTION
    ====================================================== -->

    <section class="aurum-cart-section">

        <div class="container">

            <div class="aurum-cart-layout">

                <!-- =================================================
                LEFT SIDE
                ================================================== -->

                <div class="aurum-cart-left">

                    <div
                        id="aurumCartItems"
                        class="aurum-cart-items"
                    ></div>

                    <!-- =============================================
                    EMPTY CART
                    ============================================== -->

                    <div
                        id="aurumEmptyCart"
                        class="aurum-empty-cart hidden"
                    >

                        <div class="aurum-empty-icon">

                            🛒

                        </div>

                        <h2>

                            Your Luxury Cart Is Empty

                        </h2>

                        <p>

                            Explore our premium dining menu
                            and discover handcrafted luxury experiences.

                        </p>

                        <a
                            href="menu.php"
                            class="aurum-primary-button"
                        >

                            Explore Menu

                        </a>

                    </div>

                </div>

                <!-- =================================================
                RIGHT SIDE
                ================================================== -->

                <aside class="aurum-cart-right">

                    <div class="aurum-summary-card reveal-right">

                        <span class="aurum-summary-tag">

                            ORDER SUMMARY

                        </span>

                        <div class="aurum-summary-row">

                            <span>

                                Subtotal

                            </span>

                            <strong id="subtotalPrice">

                                ₹0

                            </strong>

                        </div>

                        <div class="aurum-summary-row">

                            <span>

                                Taxes

                            </span>

                            <strong id="taxPrice">

                                ₹0

                            </strong>

                        </div>

                        <div class="aurum-summary-row">

                            <span>

                                Delivery

                            </span>

                            <strong id="deliveryPrice">

                                ₹0

                            </strong>

                        </div>

                        <div class="aurum-summary-divider"></div>

                        <div class="aurum-summary-total">

                            <span>

                                Total

                            </span>

                            <h3 id="totalPrice">

                                ₹0

                            </h3>

                        </div>

                        <div class="aurum-coupon-box">

                            <input
                                type="text"
                                placeholder="Enter Coupon Code"
                                class="aurum-coupon-input"
                            >

                            <button
                                class="aurum-coupon-button"
                            >

                                Apply

                            </button>

                        </div>

                        <div class="aurum-summary-buttons">

                            <a
                                href="checkout.php"
                                class="aurum-primary-button full-width"
                            >

                                Proceed To Checkout

                            </a>

                            <a
                                href="menu.php"
                                class="aurum-secondary-button full-width"
                            >

                                Continue Shopping

                            </a>

                        </div>

                    </div>

                </aside>

            </div>

        </div>

    </section>

    <!-- =====================================================
    RECOMMENDED ITEMS
    ====================================================== -->

    <section class="aurum-recommended-section">

        <div class="container">

            <div class="aurum-section-heading reveal-up">

                <span>

                    RECOMMENDED FOR YOU

                </span>

                <h2>

                    Luxury Dining
                    Recommendations

                </h2>

            </div>

            <div class="aurum-recommended-grid">

                <?php foreach ($recommendedItems as $item) : ?>

                    <article
                        class="aurum-recommended-card reveal-up"
                    >

                        <div class="aurum-recommended-image-wrapper">

                            <img
                                src="assets/images/<?= htmlspecialchars($item['image']); ?>"
                                alt="<?= htmlspecialchars($item['title']); ?>"
                            >

                            <div class="aurum-recommended-overlay">

                                <button
                                    class="aurum-add-cart-button"
                                >

                                    Add To Cart

                                </button>

                            </div>

                        </div>

                        <div class="aurum-recommended-content">

                            <span>

                                <?= htmlspecialchars($item['category']); ?>

                            </span>

                            <h3>

                                <?= htmlspecialchars($item['title']); ?>

                            </h3>

                            <strong>

                                ₹<?= htmlspecialchars($item['price']); ?>

                            </strong>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <!-- =====================================================
    DELIVERY BENEFITS
    ====================================================== -->

    <section class="aurum-benefits-section">

        <div class="container">

            <div class="aurum-benefits-grid">

                <article class="aurum-benefit-card reveal-up">

                    <div class="aurum-benefit-icon">

                        🚚

                    </div>

                    <h3>

                        Free Delivery

                    </h3>

                    <p>

                        Complimentary luxury delivery
                        on premium dining orders.

                    </p>

                </article>

                <article class="aurum-benefit-card reveal-up">

                    <div class="aurum-benefit-icon">

                        🎁

                    </div>

                    <h3>

                        Premium Packaging

                    </h3>

                    <p>

                        Elegant packaging designed
                        for luxury hospitality experiences.

                    </p>

                </article>

                <article class="aurum-benefit-card reveal-up">

                    <div class="aurum-benefit-icon">

                        👑

                    </div>

                    <h3>

                        VIP Hospitality

                    </h3>

                    <p>

                        Personalized hospitality support
                        with premium service quality.

                    </p>

                </article>

                <article class="aurum-benefit-card reveal-up">

                    <div class="aurum-benefit-icon">

                        🔒

                    </div>

                    <h3>

                        Secure Payment

                    </h3>

                    <p>

                        Safe and encrypted checkout
                        experience for every order.

                    </p>

                </article>

            </div>

        </div>

    </section>

    <!-- =====================================================
    TRUST SECTION
    ====================================================== -->

    <section class="aurum-trust-section">

        <div class="container">

            <div class="aurum-trust-layout reveal-up">

                <div class="aurum-trust-item">

                    <h3>

                        Secure Checkout

                    </h3>

                    <p>

                        Safe premium payment systems.

                    </p>

                </div>

                <div class="aurum-trust-item">

                    <h3>

                        Premium Support

                    </h3>

                    <p>

                        Luxury guest assistance available.

                    </p>

                </div>

                <div class="aurum-trust-item">

                    <h3>

                        Dining Guarantee

                    </h3>

                    <p>

                        Curated luxury hospitality experiences.

                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- =====================================================
    FINAL CTA
    ====================================================== -->

    <section class="aurum-cart-cta">

        <div class="container">

            <div class="aurum-cart-cta-card reveal-up">

                <div class="aurum-cart-cta-glow"></div>

                <span>

                    EXPERIENCE AURUM CAFE

                </span>

                <h2>

                    Continue Your
                    Luxury Dining Journey

                </h2>

                <p>

                    Discover cinematic hospitality,
                    premium dining,
                    handcrafted beverages,
                    and unforgettable luxury experiences.

                </p>

                <div class="aurum-cart-cta-buttons">

                    <a
                        href="menu.php"
                        class="aurum-secondary-button"
                    >

                        Continue Shopping

                    </a>

                    <a
                        href="checkout.php"
                        class="aurum-primary-button"
                    >

                        Proceed To Checkout

                    </a>

                </div>

            </div>

        </div>

    </section>

</main>

<!-- =========================================================
JAVASCRIPT
========================================================= -->

<script>

document.addEventListener('DOMContentLoaded', () => {

    /*
    =====================================================
    CART STORAGE
    =====================================================
    */

    const cartContainer =
        document.getElementById(
            'aurumCartItems'
        );

    const emptyCart =
        document.getElementById(
            'aurumEmptyCart'
        );

    const subtotalPrice =
        document.getElementById(
            'subtotalPrice'
        );

    const taxPrice =
        document.getElementById(
            'taxPrice'
        );

    const deliveryPrice =
        document.getElementById(
            'deliveryPrice'
        );

    const totalPrice =
        document.getElementById(
            'totalPrice'
        );

    function getCart()
    {
        return JSON.parse(
            localStorage.getItem('cart')
        ) || [];
    }

    function saveCart(cart)
    {
        localStorage.setItem(
            'cart',
            JSON.stringify(cart)
        );
    }

    /*
    =====================================================
    RENDER CART
    =====================================================
    */

    function renderCart()
    {
        const cart = getCart();

        cartContainer.innerHTML = '';

        if (cart.length === 0) {

            emptyCart.classList.remove('hidden');

            subtotalPrice.innerText = '₹0';

            taxPrice.innerText = '₹0';

            deliveryPrice.innerText = '₹0';

            totalPrice.innerText = '₹0';

            return;
        }

        emptyCart.classList.add('hidden');

        let subtotal = 0;

        cart.forEach((item, index) => {

            const quantity =
                item.qty || 1;

            const itemTotal =
                item.price * quantity;

            subtotal += itemTotal;

            cartContainer.innerHTML += `

                <article class="aurum-cart-card reveal-up">

                    <div class="aurum-cart-image">

                        <img
                            src="${item.image || 'assets/images/default-food.jpg'}"
                            alt="${item.name}"
                        >

                    </div>

                    <div class="aurum-cart-content">

                        <span class="aurum-cart-category">

                            ${item.category || 'Luxury Dining'}

                        </span>

                        <h3>

                            ${item.name}

                        </h3>

                        <div class="aurum-cart-controls">

                            <button
                                class="qty-btn decrease"
                                data-index="${index}"
                            >

                                −

                            </button>

                            <span>

                                ${quantity}

                            </span>

                            <button
                                class="qty-btn increase"
                                data-index="${index}"
                            >

                                +

                            </button>

                        </div>

                    </div>

                    <div class="aurum-cart-price-box">

                        <strong>

                            ₹${itemTotal}

                        </strong>

                        <button
                            class="aurum-remove-button"
                            data-index="${index}"
                        >

                            Remove

                        </button>

                    </div>

                </article>

            `;
        });

        const taxes =
            Math.round(subtotal * 0.05);

        const delivery =
            subtotal > 2000 ? 0 : 120;

        const total =
            subtotal + taxes + delivery;

        subtotalPrice.innerText =
            `₹${subtotal}`;

        taxPrice.innerText =
            `₹${taxes}`;

        deliveryPrice.innerText =
            delivery === 0
                ? 'FREE'
                : `₹${delivery}`;

        totalPrice.innerText =
            `₹${total}`;
    }

    /*
    =====================================================
    CART ACTIONS
    =====================================================
    */

    cartContainer.addEventListener(
        'click',
        (event) => {

            const cart = getCart();

            const increase =
                event.target.closest('.increase');

            const decrease =
                event.target.closest('.decrease');

            const remove =
                event.target.closest(
                    '.aurum-remove-button'
                );

            if (increase) {

                const index =
                    Number(
                        increase.dataset.index
                    );

                cart[index].qty += 1;

                saveCart(cart);

                renderCart();
            }

            if (decrease) {

                const index =
                    Number(
                        decrease.dataset.index
                    );

                if (cart[index].qty > 1) {

                    cart[index].qty -= 1;

                }

                else {

                    cart.splice(index, 1);
                }

                saveCart(cart);

                renderCart();
            }

            if (remove) {

                const index =
                    Number(
                        remove.dataset.index
                    );

                cart.splice(index, 1);

                saveCart(cart);

                renderCart();
            }
        }
    );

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

    renderCart();

});

</script>

<?php include("includes/footer.php"); ?>