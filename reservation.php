<?php

$pageTitle = "Aurum Cafe — Cinematic Luxury Reservation Experience";

include("includes/header.php");
include("navbar.php");

require_once("includes/config.php");

/* =========================================================
INITIALIZE
========================================================= */
$aurumShellSuccess = "";
$aurumShellError   = "";

/* =========================================================
FORM SUBMIT
========================================================= */
if($_SERVER["REQUEST_METHOD"] === "POST"){

    $aurumShellName       = cleanInput($_POST['aurum_shell_name'] ?? '');
    $aurumShellPhone      = cleanInput($_POST['aurum_shell_phone'] ?? '');
    $aurumShellEmail      = cleanInput($_POST['aurum_shell_email'] ?? '');
    $aurumShellGuests     = (int)($_POST['aurum_shell_guests'] ?? 0);
    $aurumShellDate       = cleanInput($_POST['aurum_shell_date'] ?? '');
    $aurumShellTime       = cleanInput($_POST['aurum_shell_time'] ?? '');
    $aurumShellOccasion   = cleanInput($_POST['aurum_shell_occasion'] ?? '');
    $aurumShellSeating    = cleanInput($_POST['aurum_shell_seating'] ?? '');
    $aurumShellRequest    = cleanInput($_POST['aurum_shell_request'] ?? '');

    /* =====================================================
    VALIDATION
    ===================================================== */
    if(
        !$aurumShellName ||
        !$aurumShellPhone ||
        !$aurumShellEmail ||
        !$aurumShellGuests ||
        !$aurumShellDate ||
        !$aurumShellTime
    ){

        $aurumShellError =
        "Please complete all required reservation details.";

    }

    elseif(!preg_match("/^[0-9]{10}$/", $aurumShellPhone)){

        $aurumShellError =
        "Please enter a valid 10-digit phone number.";

    }

    elseif(!filter_var($aurumShellEmail, FILTER_VALIDATE_EMAIL)){

        $aurumShellError =
        "Please enter a valid email address.";

    }

    else{

        $aurumShellConnection = getDBConnection();

        /* =================================================
        DATABASE INSERT
        ================================================= */
        $aurumShellStatement = mysqli_prepare(

            $aurumShellConnection,

            "INSERT INTO reservations
            (name, phone, guests, date, time)
            VALUES (?, ?, ?, ?, ?)"

        );

        if($aurumShellStatement){

            mysqli_stmt_bind_param(

                $aurumShellStatement,
                "ssiss",

                $aurumShellName,
                $aurumShellPhone,
                $aurumShellGuests,
                $aurumShellDate,
                $aurumShellTime

            );

            if(mysqli_stmt_execute($aurumShellStatement)){

                $aurumShellSuccess =
                "Your luxury dining reservation has been confirmed successfully.";

            } else {

                $aurumShellError =
                "Something went wrong while processing your reservation.";

            }

            mysqli_stmt_close($aurumShellStatement);

        } else {

            $aurumShellError =
            "Database connection error.";

        }

    }

}

?>

<!-- =========================================================
AURUM RESERVATION HERO
========================================================= -->
<section class="aurum-shell-reservation-hero">

    <!-- BACKGROUND -->
    <div class="aurum-shell-reservation-gradient"></div>
    <div class="aurum-shell-reservation-grid"></div>
    <div class="aurum-shell-reservation-glow"></div>

    <div class="aurum-shell-container">

        <div class="aurum-shell-reservation-layout">

            <!-- =========================================
            LEFT CONTENT
            ========================================== -->
            <div class="aurum-shell-reservation-copy reveal-fade-up">

                <div class="aurum-shell-reservation-copy-stack">

                    <span class="aurum-shell-reservation-eyebrow">

                        Michelin Inspired • Luxury Hospitality • Fine Dining Experience

                    </span>

                    <h1 class="aurum-shell-reservation-title">

                        Reserve An
                        Unforgettable
                        Dining Experience

                    </h1>

                    <p class="aurum-shell-reservation-description">

                        Experience cinematic hospitality,
                        handcrafted culinary artistry,
                        luxury ambience,
                        and elegant dining moments curated around sophistication and comfort.

                    </p>

                    <!-- STATS -->
                    <div class="aurum-shell-reservation-stats">

                        <article class="aurum-shell-reservation-stat-card">

                            <h3>
                                10K+
                            </h3>

                            <span>
                                Luxury Guests
                            </span>

                        </article>

                        <article class="aurum-shell-reservation-stat-card">

                            <h3>
                                5★
                            </h3>

                            <span>
                                Hospitality Experience
                            </span>

                        </article>

                        <article class="aurum-shell-reservation-stat-card">

                            <h3>
                                Private
                            </h3>

                            <span>
                                Premium Seating
                            </span>

                        </article>

                    </div>

                </div>

            </div>

            <!-- =========================================
            RIGHT VISUAL
            ========================================== -->
            <div class="aurum-shell-reservation-visual reveal-fade-left">

                <div class="aurum-shell-reservation-panel">

                    <div class="aurum-shell-reservation-floating-card floating-slow">

                        <span>

                            ✨ Signature Reservation Experience

                        </span>

                        <h3>

                            Crafted Around
                            Elegant Hospitality

                        </h3>

                        <p>

                            Premium seating,
                            luxury atmosphere,
                            personalized hospitality,
                            and immersive fine-dining experiences.

                        </p>

                    </div>

                    <div class="aurum-shell-reservation-mini-badge floating-medium">

                        Premium Fine Dining Reservation

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
RESERVATION EXPERIENCE
========================================================= -->
<section class="aurum-shell-reservation-experience section-reveal">

    <div class="aurum-shell-container">

        <div class="aurum-shell-split-layout">

            <!-- LEFT SIDE -->
            <div class="aurum-shell-section-intro reveal-fade-right">

                <span class="aurum-shell-section-tag">

                    Hospitality Experience

                </span>

                <h2>

                    Every Reservation
                    Is Carefully
                    Curated

                </h2>

                <p>

                    From romantic evenings
                    to private celebrations,
                    Aurum delivers premium hospitality experiences
                    inspired by international luxury dining standards.

                </p>

                <!-- FEATURES -->
                <div class="aurum-shell-reservation-feature-list">

                    <article class="aurum-shell-reservation-feature-card">

                        <span>
                            ✨
                        </span>

                        <p>
                            Luxury Fine Dining Atmosphere
                        </p>

                    </article>

                    <article class="aurum-shell-reservation-feature-card">

                        <span>
                            🍷
                        </span>

                        <p>
                            Personalized Dining Experience
                        </p>

                    </article>

                    <article class="aurum-shell-reservation-feature-card">

                        <span>
                            🎉
                        </span>

                        <p>
                            Birthday & Celebration Reservations
                        </p>

                    </article>

                    <article class="aurum-shell-reservation-feature-card">

                        <span>
                            🌙
                        </span>

                        <p>
                            Cinematic Evening Hospitality
                        </p>

                    </article>

                </div>

            </div>

            <!-- RIGHT FORM -->
            <div class="aurum-shell-section-content">

                <div class="aurum-shell-reservation-form-wrap reveal-fade-left">

                    <form
                        method="POST"
                        class="aurum-shell-reservation-form"
                    >

                        <!-- FORM HEADER -->
                        <div class="aurum-shell-form-heading">

                            <span>

                                Reserve Your Experience

                            </span>

                            <h3>

                                Luxury Reservation Form

                            </h3>

                        </div>

                        <!-- SUCCESS -->
                        <?php if($aurumShellSuccess): ?>

                            <div class="aurum-shell-success-box">

                                <?= htmlspecialchars($aurumShellSuccess); ?>

                            </div>

                        <?php endif; ?>

                        <!-- ERROR -->
                        <?php if($aurumShellError): ?>

                            <div class="aurum-shell-error-box">

                                <?= htmlspecialchars($aurumShellError); ?>

                            </div>

                        <?php endif; ?>

                        <!-- GRID -->
                        <div class="aurum-shell-form-grid">

                            <!-- NAME -->
                            <div class="aurum-shell-form-group">

                                <label>

                                    Full Name

                                </label>

                                <input
                                    type="text"
                                    name="aurum_shell_name"
                                    placeholder="Enter your full name"
                                    required
                                >

                            </div>

                            <!-- PHONE -->
                            <div class="aurum-shell-form-group">

                                <label>

                                    Phone Number

                                </label>

                                <input
                                    type="tel"
                                    name="aurum_shell_phone"
                                    placeholder="Enter phone number"
                                    required
                                >

                            </div>

                            <!-- EMAIL -->
                            <div class="aurum-shell-form-group">

                                <label>

                                    Email Address

                                </label>

                                <input
                                    type="email"
                                    name="aurum_shell_email"
                                    placeholder="Enter email address"
                                    required
                                >

                            </div>

                            <!-- GUESTS -->
                            <div class="aurum-shell-form-group">

                                <label>

                                    Guest Count

                                </label>

                                <input
                                    type="number"
                                    name="aurum_shell_guests"
                                    placeholder="Number of guests"
                                    min="1"
                                    required
                                >

                            </div>

                            <!-- DATE -->
                            <div class="aurum-shell-form-group">

                                <label>

                                    Reservation Date

                                </label>

                                <input
                                    type="date"
                                    name="aurum_shell_date"
                                    required
                                >

                            </div>

                            <!-- TIME -->
                            <div class="aurum-shell-form-group">

                                <label>

                                    Reservation Time

                                </label>

                                <input
                                    type="time"
                                    name="aurum_shell_time"
                                    required
                                >

                            </div>

                            <!-- OCCASION -->
                            <div class="aurum-shell-form-group">

                                <label>

                                    Occasion Type

                                </label>

                                <select name="aurum_shell_occasion">

                                    <option value="">
                                        Select Occasion
                                    </option>

                                    <option value="Birthday">
                                        Birthday
                                    </option>

                                    <option value="Anniversary">
                                        Anniversary
                                    </option>

                                    <option value="Date Night">
                                        Date Night
                                    </option>

                                    <option value="Business Meeting">
                                        Business Meeting
                                    </option>

                                    <option value="Family Dinner">
                                        Family Dinner
                                    </option>

                                </select>

                            </div>

                            <!-- SEATING -->
                            <div class="aurum-shell-form-group">

                                <label>

                                    Seating Preference

                                </label>

                                <select name="aurum_shell_seating">

                                    <option value="">
                                        Select Seating
                                    </option>

                                    <option value="Indoor Luxury">
                                        Indoor Luxury
                                    </option>

                                    <option value="Couple Seating">
                                        Couple Seating
                                    </option>

                                    <option value="Window Table">
                                        Window Table
                                    </option>

                                    <option value="Private Space">
                                        Private Space
                                    </option>

                                </select>

                            </div>

                        </div>

                        <!-- TEXTAREA -->
                        <div class="aurum-shell-form-group aurum-shell-full-width">

                            <label>

                                Special Request

                            </label>

                            <textarea
                                name="aurum_shell_request"
                                placeholder="Share your dining preferences or special requests..."
                            ></textarea>

                        </div>

                        <!-- BUTTON -->
                        <button
                            type="submit"
                            class="aurum-shell-reservation-submit"
                        >

                            Confirm Reservation

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
FINAL CTA
========================================================= -->
<section class="aurum-shell-reservation-cta section-reveal">

    <div class="aurum-shell-container">

        <div class="aurum-shell-final-layout reveal-fade-up">

            <!-- LEFT -->
            <div class="aurum-shell-final-copy">

                <span class="aurum-shell-section-tag">

                    Luxury Fine Dining Hospitality

                </span>

                <h2>

                    Curated Around
                    Elegant Dining
                    Experiences

                </h2>

                <p>

                    Discover cinematic ambience,
                    premium culinary artistry,
                    immersive hospitality,
                    and unforgettable fine-dining moments.

                </p>

            </div>

            <!-- RIGHT -->
            <div class="aurum-shell-final-actions">

                <a href="menu.php"
                   class="aurum-shell-btn-secondary">

                    Explore Menu

                </a>

                <a href="contact.php"
                   class="aurum-shell-btn-primary">

                    Contact Aurum

                </a>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
SCROLL REVEAL SYSTEM
========================================================= -->
<script>

document.addEventListener("DOMContentLoaded", () => {

    const revealElements = document.querySelectorAll(
        ".section-reveal, .reveal-fade-up, .reveal-fade-left, .reveal-fade-right"
    );

    const revealOnScroll = () => {

        revealElements.forEach((element) => {

            const windowHeight = window.innerHeight;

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
    MIN DATE
    ===================================================== */
    const aurumShellDateInput =
    document.querySelector('input[name="aurum_shell_date"]');

    if(aurumShellDateInput){

        const aurumShellToday =
        new Date().toISOString().split("T")[0];

        aurumShellDateInput.setAttribute(
            "min",
            aurumShellToday
        );

    }

});

</script>

<?php include("includes/footer.php"); ?>