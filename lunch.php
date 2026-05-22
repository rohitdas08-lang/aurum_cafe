<?php 
ob_start();

$pageTitle = "Executive Lunch Experience - Aurum Cafe";

require_once("includes/config.php");

include("includes/header.php");
include("navbar.php");

$conn = getDBConnection();

/* =========================================================
FETCH LUNCH ITEMS
========================================================= */
$query = "
    SELECT * 
    FROM menu_item 
    WHERE category='lunch'
    ORDER BY 
    CASE 
        WHEN type='veg' THEN 1
        ELSE 2
    END,
    id ASC
";

$result = mysqli_query($conn, $query);

$items = [];

if($result){

    $items = mysqli_fetch_all(
        $result,
        MYSQLI_ASSOC
    );

}

/* =========================================================
SEPARATE VEG / NONVEG
========================================================= */
$vegItems = [];
$nonVegItems = [];

foreach($items as $item){

    $type = strtolower(
        trim($item['type'] ?? '')
    );

    if($type === "veg"){

        $vegItems[] = $item;

    } else {

        $nonVegItems[] = $item;

    }

}

/* =========================================================
LOAD STRUCTURE
========================================================= */
$initialItems = array_slice(
    $vegItems,
    0,
    12
);

$secondBatch = array_slice(
    $nonVegItems,
    0,
    12
);

$remainingVeg = array_slice(
    $vegItems,
    12
);

$remainingNonVeg = array_slice(
    $nonVegItems,
    12
);

$finalBatch = array_merge(
    $remainingVeg,
    $remainingNonVeg
);

?>

<!-- =========================================================
LUNCH HERO EXPERIENCE
========================================================= -->
<section class="aurum-lunch-hero">

    <!-- BACKGROUND -->
    <div class="aurum-lunch-gradient"></div>
    <div class="aurum-lunch-grid"></div>
    <div class="aurum-lunch-light"></div>

    <div class="container">

        <div class="aurum-lunch-hero-layout">

            <!-- =================================================
            LEFT PANEL
            ================================================== -->
            <div class="aurum-lunch-content reveal-fade-up">

                <span class="aurum-lunch-tag">

                    Executive Dining • Global Cuisine • Premium Midday Hospitality

                </span>

                <h1>

                    Built For
                    Modern Luxury Dining

                </h1>

                <p>

                    Discover globally inspired lunch creations,
                    executive culinary experiences,
                    refined hospitality,
                    and immersive modern café dining
                    crafted around premium midday moments.

                </p>

                <!-- ACTIONS -->
                <div class="aurum-lunch-actions">

                    <a 
                        href="#aurum-lunch-collection"
                        class="aurum-lunch-btn primary"
                    >

                        Explore Collection

                    </a>

                    <a 
                        href="reservation.php"
                        class="aurum-lunch-btn secondary"
                    >

                        Reserve Experience

                    </a>

                </div>

                <!-- EXECUTIVE STATS -->
                <div class="aurum-lunch-stats">

                    <div class="aurum-lunch-stat">

                        <h3>
                            80+
                        </h3>

                        <span>
                            Executive Dishes
                        </span>

                    </div>

                    <div class="aurum-lunch-stat">

                        <h3>
                            Global
                        </h3>

                        <span>
                            Culinary Influence
                        </span>

                    </div>

                    <div class="aurum-lunch-stat">

                        <h3>
                            Fast
                        </h3>

                        <span>
                            Premium Service
                        </span>

                    </div>

                </div>

            </div>

            <!-- =================================================
            RIGHT EXPERIENCE
            ================================================== -->
            <div class="aurum-lunch-visual reveal-fade-left">

                <!-- EXECUTIVE PANEL -->
                <div class="aurum-lunch-panel floating-medium">

                    <div class="aurum-lunch-panel-top">

                        <span>
                            ✨ Executive Selection
                        </span>

                        <div class="aurum-panel-line"></div>

                    </div>

                    <h3>

                        Curated Around
                        Modern Urban Dining

                    </h3>

                    <p>

                        International lunch experiences,
                        refined culinary presentation,
                        dynamic hospitality,
                        and premium business café culture.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
EXECUTIVE DINING SECTION
========================================================= -->
<section class="aurum-executive-dining section-reveal">

    <div class="container">

        <div class="aurum-executive-layout">

            <!-- LEFT -->
            <div class="aurum-executive-content reveal-fade-right">

                <span class="aurum-section-tag">

                    Urban Dining Philosophy

                </span>

                <h2>

                    Fast Luxury.
                    Refined Culinary Rhythm.

                </h2>

                <p>

                    Aurum's lunch experience blends
                    executive hospitality,
                    international cuisine,
                    modern presentation,
                    and premium urban café culture.

                </p>

                <div class="aurum-executive-features">

                    <div class="aurum-executive-feature">

                        <span>
                            ⚡
                        </span>

                        <p>
                            Efficient Premium Hospitality
                        </p>

                    </div>

                    <div class="aurum-executive-feature">

                        <span>
                            🌍
                        </span>

                        <p>
                            International Culinary Inspiration
                        </p>

                    </div>

                    <div class="aurum-executive-feature">

                        <span>
                            🍽
                        </span>

                        <p>
                            Refined Midday Dining Experience
                        </p>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="aurum-executive-card reveal-fade-left">

                <span>

                    Executive Hospitality

                </span>

                <h3>

                    Designed For
                    Modern Luxury Dining

                </h3>

                <p>

                    Dynamic atmosphere,
                    elegant presentation,
                    and smooth hospitality experiences
                    inspired by premium global cafés.

                </p>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
LUNCH MENU COLLECTION
========================================================= -->
<section 
    class="aurum-lunch-menu section-reveal"
    id="aurum-lunch-collection"
>

    <div class="container">

        <!-- =================================================
        TOP BAR
        ================================================== -->
        <div class="aurum-lunch-topbar">

            <div class="aurum-section-heading">

                <span class="aurum-section-tag">

                    Curated Lunch Selection

                </span>

                <h2>

                    Discover
                    Refined Midday Experiences

                </h2>

            </div>

            <!-- FILTERS -->
            <div class="aurum-lunch-controls">

                <!-- SEARCH -->
                <div class="aurum-lunch-search">

                    <input 
                        type="text"
                        id="searchInput"
                        placeholder="Search curated dishes..."
                    >

                </div>

                <!-- FILTER -->
                <div class="aurum-lunch-filter">

                    <select id="typeFilter">

                        <option value="">
                            All Collection
                        </option>

                        <option value="veg">
                            Veg
                        </option>

                        <option value="nonveg">
                            Non-Veg
                        </option>

                    </select>

                </div>

            </div>

        </div>

        <!-- =================================================
        MENU GRID
        ================================================== -->
        <div 
            class="aurum-lunch-grid-layout"
            id="menuGrid"
        >

            <?php foreach($initialItems as $index => $item): ?>

                <?php
                $name  = $item['name'] ?? '';
                $price = $item['price'] ?? 0;
                $type  = strtolower($item['type'] ?? 'veg');
                $image = !empty($item['image'])
                    ? $item['image']
                    : 'food.jpg';
                ?>

                <article 
                    class="aurum-lunch-card reveal-fade-up delay-<?= $index % 4; ?>"
                    data-name="<?= strtolower(htmlspecialchars($name)); ?>"
                    data-type="<?= htmlspecialchars($type); ?>"
                    data-price="<?= htmlspecialchars($price); ?>"
                >

                    <!-- IMAGE -->
                    <div class="aurum-lunch-card-image">

                        <img 
                            src="assets/images/<?= htmlspecialchars($image); ?>"
                            alt="<?= htmlspecialchars($name); ?>"
                            loading="lazy"
                        >

                        <div class="aurum-lunch-card-overlay"></div>

                        <span class="aurum-lunch-type <?= $type; ?>">

                            <?= strtoupper($type); ?>

                        </span>

                    </div>

                    <!-- CONTENT -->
                    <div class="aurum-lunch-card-content">

                        <div class="aurum-lunch-card-top">

                            <span>

                                Executive Selection

                            </span>

                            <h3>

                                <?= htmlspecialchars($name); ?>

                            </h3>

                        </div>

                        <div class="aurum-lunch-card-bottom">

                            <p class="aurum-lunch-price">

                                ₹<?= htmlspecialchars($price); ?>

                            </p>

                            <!-- CART -->
                            <div 
                                class="cart-action"
                                data-name="<?= htmlspecialchars($name); ?>"
                                data-price="<?= htmlspecialchars($price); ?>"
                                data-img="assets/images/<?= htmlspecialchars($image); ?>"
                            ></div>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <!-- =================================================
        LOAD MORE
        ================================================== -->
        <?php if(count($items) > 12): ?>

            <div class="aurum-lunch-load-wrap">

                <button 
                    class="aurum-lunch-load-btn"
                    id="loadMoreBtn"
                >

                    Discover More Dishes

                </button>

            </div>

        <?php endif; ?>

    </div>

</section>

<!-- =========================================================
EXECUTIVE CHEF EXPERIENCE
========================================================= -->
<section class="aurum-lunch-chef-experience">

    <div class="container">

        <div class="aurum-lunch-chef-layout">

            <!-- VISUAL -->
            <div class="aurum-lunch-chef-visual reveal-fade-right">

                <div class="aurum-lunch-chef-image cinematic-float">

                    <div class="aurum-lunch-chef-badge">

                        Executive Chef Recommendation

                    </div>

                </div>

            </div>

            <!-- CONTENT -->
            <div class="aurum-lunch-chef-content reveal-fade-left">

                <span class="aurum-section-tag">

                    Signature Lunch Experience

                </span>

                <h2>

                    Crafted Around
                    Executive Culinary Standards

                </h2>

                <p>

                    Our lunch philosophy focuses on
                    modern international cuisine,
                    premium ingredient quality,
                    and efficient luxury hospitality.

                </p>

                <p>

                    Every dish is curated
                    to deliver refined flavors,
                    balanced presentation,
                    and premium midday dining satisfaction.

                </p>

                <div class="aurum-lunch-chef-actions">

                    <a 
                        href="reservation.php"
                        class="aurum-lunch-btn primary"
                    >

                        Reserve Lunch

                    </a>

                    <a 
                        href="menu.php"
                        class="aurum-lunch-btn secondary"
                    >

                        Explore Full Menu

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
FINAL LUNCH CTA
========================================================= -->
<section class="aurum-lunch-cta section-reveal">

    <div class="container">

        <div class="aurum-lunch-cta-box reveal-fade-up">

            <span>

                Premium Midday Hospitality

            </span>

            <h2>

                Elevate Your
                Lunch Experience Today

            </h2>

            <p>

                Discover globally inspired cuisine,
                modern luxury hospitality,
                refined culinary artistry,
                and immersive executive dining experiences.

            </p>

            <div class="aurum-lunch-cta-actions">

                <a 
                    href="reservation.php"
                    class="aurum-lunch-btn primary"
                >

                    Reserve Experience

                </a>

                <a 
                    href="contact.php"
                    class="aurum-lunch-btn secondary"
                >

                    Contact Aurum

                </a>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
LOAD MORE DATA
========================================================= -->
<script>

const secondBatch = <?= json_encode($secondBatch); ?>;

const finalBatch = <?= json_encode($finalBatch); ?>;

</script>

<!-- =========================================================
LUNCH EXPERIENCE SYSTEM
========================================================= -->
<script>

document.addEventListener("DOMContentLoaded", () => {

    /* =====================================================
    ELEMENTS
    ===================================================== */
    const menuGrid =
    document.getElementById("menuGrid");

    const loadBtn =
    document.getElementById("loadMoreBtn");

    const searchInput =
    document.getElementById("searchInput");

    const typeFilter =
    document.getElementById("typeFilter");

    let loadStep = 0;

    /* =====================================================
    CREATE CARD
    ===================================================== */
    function createCard(item){

        const name  = item.name || "";

        const price = item.price || 0;

        const type  =
        (item.type || "veg").toLowerCase();

        const image =
        item.image || "food.jpg";

        const card =
        document.createElement("article");

        card.className =
        "aurum-lunch-card reveal-fade-up active";

        card.dataset.name =
        name.toLowerCase();

        card.dataset.type =
        type;

        card.dataset.price =
        price;

        card.innerHTML = `

            <div class="aurum-lunch-card-image">

                <img 
                    src="assets/images/${image}"
                    alt="${name}"
                    loading="lazy"
                >

                <div class="aurum-lunch-card-overlay"></div>

                <span class="aurum-lunch-type ${type}">

                    ${type.toUpperCase()}

                </span>

            </div>

            <div class="aurum-lunch-card-content">

                <div class="aurum-lunch-card-top">

                    <span>
                        Executive Selection
                    </span>

                    <h3>${name}</h3>

                </div>

                <div class="aurum-lunch-card-bottom">

                    <p class="aurum-lunch-price">

                        ₹${price}

                    </p>

                    <div 
                        class="cart-action"
                        data-name="${name}"
                        data-price="${price}"
                        data-img="assets/images/${image}"
                    ></div>

                </div>

            </div>

        `;

        return card;

    }

    /* =====================================================
    APPEND ITEMS
    ===================================================== */
    function appendItems(items){

        items.forEach(item => {

            const card =
            createCard(item);

            menuGrid.appendChild(card);

        });

        if(typeof renderMenuButtons === "function"){

            renderMenuButtons();

        }

    }

    /* =====================================================
    LOAD MORE
    ===================================================== */
    if(loadBtn){

        loadBtn.addEventListener("click", () => {

            if(loadStep === 0){

                appendItems(secondBatch);

                loadBtn.innerText =
                "Load More Collection";

                loadStep++;

                return;

            }

            if(loadStep === 1){

                appendItems(finalBatch);

                loadBtn.style.display =
                "none";

                loadStep++;

            }

        });

    }

    /* =====================================================
    FILTER SYSTEM
    ===================================================== */
    function filterCards(){

        const search =
        searchInput.value.toLowerCase().trim();

        const type =
        typeFilter.value;

        const cards =
        document.querySelectorAll(".aurum-lunch-card");

        cards.forEach(card => {

            const cardName =
            card.dataset.name;

            const cardType =
            card.dataset.type;

            let visible = true;

            if(!cardName.includes(search)){

                visible = false;

            }

            if(type && type !== cardType){

                visible = false;

            }

            card.style.display =
            visible ? "block" : "none";

        });

    }

    if(searchInput){

        searchInput.addEventListener(
            "input",
            filterCards
        );

    }

    if(typeFilter){

        typeFilter.addEventListener(
            "change",
            filterCards
        );

    }

    /* =====================================================
    SCROLL REVEAL
    ===================================================== */
    const revealElements =
    document.querySelectorAll(

        ".section-reveal, .reveal-fade-up, .reveal-fade-left, .reveal-fade-right"

    );

    const revealOnScroll = () => {

        revealElements.forEach(element => {

            const windowHeight =
            window.innerHeight;

            const revealTop =
            element.getBoundingClientRect().top;

            if(revealTop < windowHeight - 100){

                element.classList.add("active");

            }

        });

    };

    revealOnScroll();

    window.addEventListener(
        "scroll",
        revealOnScroll
    );

    /* =====================================================
    INIT CART BUTTONS
    ===================================================== */
    if(typeof renderMenuButtons === "function"){

        renderMenuButtons();

    }

});

</script>

<?php include("includes/footer.php"); ?>