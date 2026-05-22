<?php 
ob_start();

$pageTitle = "Luxury Breakfast Experience - Aurum Cafe";

require_once("includes/config.php");

include("includes/header.php");
include("navbar.php");

$conn = getDBConnection();

/* =========================================================
FETCH BREAKFAST ITEMS
========================================================= */
$query = "
    SELECT * 
    FROM menu_item 
    WHERE category='breakfast'
    ORDER BY 
    CASE 
        WHEN type='veg' THEN 1
        ELSE 2
    END,
    id ASC
";

$result = mysqli_query($conn, $query);

$items = [];

if ($result) {

    $items = mysqli_fetch_all($result, MYSQLI_ASSOC);

}

/* =========================================================
SEPARATE VEG/NONVEG
========================================================= */
$vegItems = [];
$nonVegItems = [];

foreach ($items as $item) {

    $type = strtolower(trim($item['type'] ?? ''));

    if ($type === "veg") {

        $vegItems[] = $item;

    } else {

        $nonVegItems[] = $item;

    }

}

/* =========================================================
LOAD MORE STRUCTURE
========================================================= */
$initialItems = array_slice($vegItems, 0, 12);

$secondBatch = array_slice($nonVegItems, 0, 12);

$remainingVeg = array_slice($vegItems, 12);

$remainingNonVeg = array_slice($nonVegItems, 12);

$finalBatch = array_merge(
    $remainingVeg,
    $remainingNonVeg
);

?>

<!-- =========================================================
BREAKFAST HERO EXPERIENCE
========================================================= -->
<section class="aurum-breakfast-hero">

    <!-- BACKGROUND -->
    <div class="aurum-breakfast-gradient"></div>
    <div class="aurum-breakfast-light"></div>
    <div class="aurum-breakfast-noise"></div>

    <div class="container">

        <div class="aurum-breakfast-hero-layout">

            <!-- =================================================
            LEFT CONTENT
            ================================================== -->
            <div class="aurum-breakfast-content reveal-fade-up">

                <span class="aurum-breakfast-tag">

                    Luxury Morning Experience • Artisan Breakfast • Premium Café Culture

                </span>

                <h1>

                    Crafted For
                    Slow Luxury Mornings

                </h1>

                <p>

                    Discover artisan breakfast creations,
                    handcrafted coffee culture,
                    premium ingredients,
                    and elegant hospitality experiences
                    inspired by luxury European cafés.

                </p>

                <!-- ACTIONS -->
                <div class="aurum-breakfast-actions">

                    <a 
                        href="#aurum-breakfast-menu"
                        class="aurum-breakfast-btn primary"
                    >

                        Explore Breakfast

                    </a>

                    <a 
                        href="reservation.php"
                        class="aurum-breakfast-btn secondary"
                    >

                        Reserve Table

                    </a>

                </div>

                <!-- STATS -->
                <div class="aurum-breakfast-stats">

                    <div class="aurum-breakfast-stat">

                        <h3>
                            60+
                        </h3>

                        <span>
                            Morning Dishes
                        </span>

                    </div>

                    <div class="aurum-breakfast-stat">

                        <h3>
                            Fresh
                        </h3>

                        <span>
                            Daily Ingredients
                        </span>

                    </div>

                    <div class="aurum-breakfast-stat">

                        <h3>
                            4.9★
                        </h3>

                        <span>
                            Guest Experience
                        </span>

                    </div>

                </div>

            </div>

            <!-- =================================================
            RIGHT VISUAL
            ================================================== -->
            <div class="aurum-breakfast-visual reveal-fade-left">

                <!-- FLOATING CARD -->
                <div class="aurum-breakfast-floating-card floating-slow">

                    <span>

                        ✨ Signature Morning Experience

                    </span>

                    <h3>

                        Elegant Breakfast
                        Crafted Around Comfort

                    </h3>

                    <p>

                        Fresh bakery creations,
                        artisan coffee,
                        warm hospitality,
                        and cinematic breakfast moments.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
BREAKFAST PHILOSOPHY
========================================================= -->
<section class="aurum-breakfast-philosophy section-reveal">

    <div class="container">

        <div class="aurum-breakfast-philosophy-layout">

            <!-- LEFT -->
            <div class="aurum-breakfast-philosophy-content reveal-fade-up">

                <span class="aurum-section-tag">

                    Morning Hospitality

                </span>

                <h2>

                    Breakfast Designed
                    Around Atmosphere & Emotion

                </h2>

                <p>

                    At Aurum,
                    breakfast is more than a meal.
                    It is a carefully curated luxury morning experience
                    inspired by artisan café culture,
                    cinematic ambience,
                    and premium culinary craftsmanship.

                </p>

                <ul class="aurum-breakfast-feature-list">

                    <li>
                        Fresh Artisan Ingredients
                    </li>

                    <li>
                        Handcrafted Morning Pairings
                    </li>

                    <li>
                        Premium Coffee Experiences
                    </li>

                    <li>
                        Elegant Café Atmosphere
                    </li>

                </ul>

            </div>

            <!-- RIGHT -->
            <div class="aurum-breakfast-philosophy-card reveal-fade-left">

                <div class="aurum-morning-note">

                    <span>
                        ☀️ Morning Philosophy
                    </span>

                    <h3>

                        Every Morning
                        Should Feel Cinematic

                    </h3>

                    <p>

                        Soft lighting,
                        refined hospitality,
                        artisan flavors,
                        and immersive breakfast moments.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
BREAKFAST DISCOVERY
========================================================= -->
<section 
    class="aurum-breakfast-menu section-reveal"
    id="aurum-breakfast-menu"
>

    <div class="container">

        <!-- =================================================
        TOP
        ================================================== -->
        <div class="aurum-breakfast-top">

            <div class="aurum-section-heading">

                <span class="aurum-section-tag">

                    Curated Breakfast Collection

                </span>

                <h2>

                    Explore The
                    Morning Dining Experience

                </h2>

            </div>

            <!-- FILTERS -->
            <div class="aurum-breakfast-controls">

                <!-- SEARCH -->
                <div class="aurum-search-box">

                    <input 
                        type="text"
                        id="searchInput"
                        placeholder="Search breakfast dishes..."
                    >

                </div>

                <!-- FILTER -->
                <div class="aurum-filter-box">

                    <select id="typeFilter">

                        <option value="">
                            All Selection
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
            class="aurum-breakfast-grid"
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
                    class="aurum-breakfast-card reveal-fade-up delay-<?= $index % 4; ?>"
                    data-name="<?= strtolower(htmlspecialchars($name)); ?>"
                    data-type="<?= htmlspecialchars($type); ?>"
                    data-price="<?= htmlspecialchars($price); ?>"
                >

                    <!-- IMAGE -->
                    <div class="aurum-breakfast-card-image">

                        <img 
                            src="assets/images/<?= htmlspecialchars($image); ?>"
                            alt="<?= htmlspecialchars($name); ?>"
                            loading="lazy"
                        >

                        <div class="aurum-breakfast-overlay"></div>

                        <span class="aurum-breakfast-type <?= $type; ?>">

                            <?= strtoupper($type); ?>

                        </span>

                    </div>

                    <!-- CONTENT -->
                    <div class="aurum-breakfast-card-content">

                        <div class="aurum-breakfast-card-top">

                            <span>
                                Chef Crafted
                            </span>

                            <h3>

                                <?= htmlspecialchars($name); ?>

                            </h3>

                        </div>

                        <div class="aurum-breakfast-card-bottom">

                            <p class="aurum-breakfast-price">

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

            <div class="aurum-breakfast-load-wrap">

                <button 
                    class="aurum-breakfast-load-btn"
                    id="loadMoreBtn"
                >

                    Explore More Dishes

                </button>

            </div>

        <?php endif; ?>

    </div>

</section>

<!-- =========================================================
CHEF MORNING PICK
========================================================= -->
<section class="aurum-chef-breakfast-pick">

    <div class="container">

        <div class="aurum-chef-breakfast-layout">

            <!-- VISUAL -->
            <div class="aurum-chef-breakfast-visual reveal-fade-right">

                <div class="aurum-chef-breakfast-image cinematic-float">

                    <div class="aurum-chef-breakfast-badge">

                        Chef's Morning Recommendation

                    </div>

                </div>

            </div>

            <!-- CONTENT -->
            <div class="aurum-chef-breakfast-content reveal-fade-left">

                <span class="aurum-section-tag">

                    Morning Signature

                </span>

                <h2>

                    Curated For
                    Refined Breakfast Moments

                </h2>

                <p>

                    Our breakfast philosophy combines
                    artisan preparation,
                    luxury presentation,
                    premium ingredients,
                    and immersive hospitality experiences.

                </p>

                <p>

                    Every morning dish is designed
                    to create warmth,
                    comfort,
                    and elegant culinary satisfaction.

                </p>

                <a 
                    href="reservation.php"
                    class="aurum-breakfast-btn primary"
                >

                    Reserve Morning Experience

                </a>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
MORNING EXPERIENCE CTA
========================================================= -->
<section class="aurum-breakfast-cta section-reveal">

    <div class="container">

        <div class="aurum-breakfast-cta-box reveal-fade-up">

            <span>

                Luxury Breakfast Hospitality

            </span>

            <h2>

                Begin Your Day
                With A Premium Experience

            </h2>

            <p>

                Discover artisan breakfast creations,
                cinematic café ambience,
                handcrafted coffee culture,
                and unforgettable luxury hospitality.

            </p>

            <div class="aurum-breakfast-cta-actions">

                <a 
                    href="reservation.php"
                    class="aurum-breakfast-btn primary"
                >

                    Reserve Breakfast

                </a>

                <a 
                    href="menu.php"
                    class="aurum-breakfast-btn secondary"
                >

                    Explore Full Menu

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
BREAKFAST INTERACTION SYSTEM
========================================================= -->
<script>

document.addEventListener("DOMContentLoaded", () => {

    /* =====================================================
    ELEMENTS
    ===================================================== */
    const menuGrid = document.getElementById("menuGrid");

    const loadBtn = document.getElementById("loadMoreBtn");

    const searchInput = document.getElementById("searchInput");

    const typeFilter = document.getElementById("typeFilter");

    let loadStep = 0;

    /* =====================================================
    CREATE CARD
    ===================================================== */
    function createCard(item){

        const name  = item.name || "";

        const price = item.price || 0;

        const type  = (item.type || "veg").toLowerCase();

        const image = item.image || "food.jpg";

        const card = document.createElement("article");

        card.className =
        "aurum-breakfast-card reveal-fade-up active";

        card.dataset.name = name.toLowerCase();

        card.dataset.type = type;

        card.dataset.price = price;

        card.innerHTML = `

            <div class="aurum-breakfast-card-image">

                <img 
                    src="assets/images/${image}"
                    alt="${name}"
                    loading="lazy"
                >

                <div class="aurum-breakfast-overlay"></div>

                <span class="aurum-breakfast-type ${type}">

                    ${type.toUpperCase()}

                </span>

            </div>

            <div class="aurum-breakfast-card-content">

                <div class="aurum-breakfast-card-top">

                    <span>
                        Chef Crafted
                    </span>

                    <h3>${name}</h3>

                </div>

                <div class="aurum-breakfast-card-bottom">

                    <p class="aurum-breakfast-price">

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

            const card = createCard(item);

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
                "Discover More";

                loadStep++;

                return;

            }

            if(loadStep === 1){

                appendItems(finalBatch);

                loadBtn.style.display = "none";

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
        document.querySelectorAll(".aurum-breakfast-card");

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
    const revealElements = document.querySelectorAll(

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