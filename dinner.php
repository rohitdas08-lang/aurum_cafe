<?php 
ob_start();

$pageTitle = "Cinematic Dinner Experience - Aurum Cafe";

require_once("includes/config.php");

include("includes/header.php");
include("navbar.php");

$conn = getDBConnection();

/* =========================================================
FETCH DINNER ITEMS
========================================================= */
$query = "
    SELECT * 
    FROM menu_item 
    WHERE category='dinner'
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
SMART GROUPING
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
DINNER HERO EXPERIENCE
========================================================= -->
<section class="aurum-dinner-hero">

    <!-- BACKGROUND -->
    <div class="aurum-dinner-gradient"></div>
    <div class="aurum-dinner-light"></div>
    <div class="aurum-dinner-noise"></div>
    <div class="aurum-dinner-glow"></div>

    <div class="container">

        <div class="aurum-dinner-hero-layout">

            <!-- =================================================
            CONTENT
            ================================================== -->
            <div class="aurum-dinner-content reveal-fade-up">

                <span class="aurum-dinner-tag">

                    Michelin Inspired • Cinematic Fine Dining • Luxury Evening Hospitality

                </span>

                <h1>

                    An Evening
                    Crafted Around Luxury

                </h1>

                <p>

                    Experience cinematic fine dining,
                    immersive evening hospitality,
                    handcrafted culinary artistry,
                    and sophisticated luxury dining moments
                    inspired by Michelin-level restaurants.

                </p>

                <!-- ACTIONS -->
                <div class="aurum-dinner-actions">

                    <a 
                        href="#aurum-dinner-collection"
                        class="aurum-dinner-btn primary"
                    >

                        Explore Dinner

                    </a>

                    <a 
                        href="reservation.php"
                        class="aurum-dinner-btn secondary"
                    >

                        Reserve Table

                    </a>

                </div>

                <!-- STATS -->
                <div class="aurum-dinner-stats">

                    <div class="aurum-dinner-stat">

                        <h3>
                            90+
                        </h3>

                        <span>
                            Fine Dining Dishes
                        </span>

                    </div>

                    <div class="aurum-dinner-stat">

                        <h3>
                            Luxury
                        </h3>

                        <span>
                            Evening Experience
                        </span>

                    </div>

                    <div class="aurum-dinner-stat">

                        <h3>
                            5★
                        </h3>

                        <span>
                            Hospitality Rhythm
                        </span>

                    </div>

                </div>

            </div>

            <!-- =================================================
            VISUAL EXPERIENCE
            ================================================== -->
            <div class="aurum-dinner-visual reveal-fade-left">

                <!-- FLOATING CARD -->
                <div class="aurum-dinner-floating-card floating-slow">

                    <span>

                        ✨ Signature Evening Experience

                    </span>

                    <h3>

                        Designed Around
                        Cinematic Hospitality

                    </h3>

                    <p>

                        Ambient lighting,
                        elegant plating,
                        immersive atmosphere,
                        and unforgettable fine dining moments.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
EVENING PHILOSOPHY
========================================================= -->
<section class="aurum-evening-philosophy section-reveal">

    <div class="container">

        <div class="aurum-evening-layout">

            <!-- LEFT -->
            <div class="aurum-evening-card reveal-fade-right">

                <span>

                    Evening Atmosphere

                </span>

                <h3>

                    Every Dinner
                    Should Feel Cinematic

                </h3>

                <p>

                    Luxury lighting,
                    immersive hospitality,
                    refined culinary artistry,
                    and sophisticated fine dining rhythm.

                </p>

            </div>

            <!-- RIGHT -->
            <div class="aurum-evening-content reveal-fade-left">

                <span class="aurum-section-tag">

                    Fine Dining Philosophy

                </span>

                <h2>

                    Built Around
                    Sophisticated Evening Experiences

                </h2>

                <p>

                    Aurum's dinner experience combines
                    cinematic ambience,
                    Michelin-inspired culinary standards,
                    elegant presentation,
                    and immersive luxury hospitality.

                </p>

                <ul class="aurum-evening-features">

                    <li>
                        Ambient Luxury Atmosphere
                    </li>

                    <li>
                        Signature Chef Experiences
                    </li>

                    <li>
                        Refined Evening Hospitality
                    </li>

                    <li>
                        Cinematic Fine Dining Rhythm
                    </li>

                </ul>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
DINNER COLLECTION
========================================================= -->
<section 
    class="aurum-dinner-menu section-reveal"
    id="aurum-dinner-collection"
>

    <div class="container">

        <!-- =================================================
        TOP BAR
        ================================================== -->
        <div class="aurum-dinner-topbar">

            <div class="aurum-section-heading">

                <span class="aurum-section-tag">

                    Curated Dinner Collection

                </span>

                <h2>

                    Explore
                    Fine Dining Experiences

                </h2>

            </div>

            <!-- FILTERS -->
            <div class="aurum-dinner-controls">

                <!-- SEARCH -->
                <div class="aurum-dinner-search">

                    <input 
                        type="text"
                        id="searchInput"
                        placeholder="Search signature dishes..."
                    >

                </div>

                <!-- FILTER -->
                <div class="aurum-dinner-filter">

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
            class="aurum-dinner-grid"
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
                    class="aurum-dinner-card reveal-fade-up delay-<?= $index % 4; ?>"
                    data-name="<?= strtolower(htmlspecialchars($name)); ?>"
                    data-type="<?= htmlspecialchars($type); ?>"
                    data-price="<?= htmlspecialchars($price); ?>"
                >

                    <!-- IMAGE -->
                    <div class="aurum-dinner-card-image">

                        <img 
                            src="assets/images/<?= htmlspecialchars($image); ?>"
                            alt="<?= htmlspecialchars($name); ?>"
                            loading="lazy"
                        >

                        <div class="aurum-dinner-overlay"></div>

                        <span class="aurum-dinner-type <?= $type; ?>">

                            <?= strtoupper($type); ?>

                        </span>

                    </div>

                    <!-- CONTENT -->
                    <div class="aurum-dinner-card-content">

                        <div class="aurum-dinner-card-top">

                            <span>

                                Fine Dining Selection

                            </span>

                            <h3>

                                <?= htmlspecialchars($name); ?>

                            </h3>

                        </div>

                        <div class="aurum-dinner-card-bottom">

                            <p class="aurum-dinner-price">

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

            <div class="aurum-dinner-load-wrap">

                <button 
                    class="aurum-dinner-load-btn"
                    id="loadMoreBtn"
                >

                    Discover More Experiences

                </button>

            </div>

        <?php endif; ?>

    </div>

</section>

<!-- =========================================================
CHEF SIGNATURE EXPERIENCE
========================================================= -->
<section class="aurum-dinner-chef-section">

    <div class="container">

        <div class="aurum-dinner-chef-layout">

            <!-- VISUAL -->
            <div class="aurum-dinner-chef-visual reveal-fade-right">

                <div class="aurum-dinner-chef-image cinematic-float">

                    <div class="aurum-dinner-chef-badge">

                        Chef's Signature Evening Selection

                    </div>

                </div>

            </div>

            <!-- CONTENT -->
            <div class="aurum-dinner-chef-content reveal-fade-left">

                <span class="aurum-section-tag">

                    Culinary Artistry

                </span>

                <h2>

                    Crafted Around
                    Refined Evening Luxury

                </h2>

                <p>

                    Every dinner experience at Aurum
                    is carefully designed to balance
                    cinematic presentation,
                    premium ingredients,
                    and sophisticated hospitality.

                </p>

                <p>

                    Inspired by Michelin-level fine dining,
                    luxury rooftop experiences,
                    and elegant culinary storytelling.

                </p>

                <div class="aurum-dinner-chef-actions">

                    <a 
                        href="reservation.php"
                        class="aurum-dinner-btn primary"
                    >

                        Reserve Experience

                    </a>

                    <a 
                        href="chef.php"
                        class="aurum-dinner-btn secondary"
                    >

                        Meet Our Chef

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
FINAL CTA
========================================================= -->
<section class="aurum-dinner-cta section-reveal">

    <div class="container">

        <div class="aurum-dinner-cta-box reveal-fade-up">

            <span>

                Luxury Fine Dining Experience

            </span>

            <h2>

                Reserve Your
                Cinematic Evening Experience

            </h2>

            <p>

                Discover immersive hospitality,
                luxury ambience,
                premium culinary artistry,
                and unforgettable fine dining moments.

            </p>

            <div class="aurum-dinner-cta-actions">

                <a 
                    href="reservation.php"
                    class="aurum-dinner-btn primary"
                >

                    Reserve Dinner

                </a>

                <a 
                    href="contact.php"
                    class="aurum-dinner-btn secondary"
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
DINNER EXPERIENCE SYSTEM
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

        const type =
        (item.type || "veg").toLowerCase();

        const image =
        item.image || "food.jpg";

        const card =
        document.createElement("article");

        card.className =
        "aurum-dinner-card reveal-fade-up active";

        card.dataset.name =
        name.toLowerCase();

        card.dataset.type =
        type;

        card.dataset.price =
        price;

        card.innerHTML = `

            <div class="aurum-dinner-card-image">

                <img 
                    src="assets/images/${image}"
                    alt="${name}"
                    loading="lazy"
                >

                <div class="aurum-dinner-overlay"></div>

                <span class="aurum-dinner-type ${type}">

                    ${type.toUpperCase()}

                </span>

            </div>

            <div class="aurum-dinner-card-content">

                <div class="aurum-dinner-card-top">

                    <span>
                        Fine Dining Selection
                    </span>

                    <h3>${name}</h3>

                </div>

                <div class="aurum-dinner-card-bottom">

                    <p class="aurum-dinner-price">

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
                "Explore More Dishes";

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
        document.querySelectorAll(".aurum-dinner-card");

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