<?php

$pageTitle = "Aurum Cafe — Cinematic Luxury Hospitality Contact Experience";

include("includes/header.php");
include("navbar.php");

require_once("includes/config.php");

/* =========================================================
INITIALIZE
========================================================= */
$aurumShellContactSuccess = "";
$aurumShellContactError   = "";

/* =========================================================
FORM SUBMIT
========================================================= */
if($_SERVER["REQUEST_METHOD"] === "POST"){

    $aurumShellGuestName =
    cleanInput($_POST['aurum_shell_guest_name'] ?? '');

    $aurumShellGuestEmail =
    cleanInput($_POST['aurum_shell_guest_email'] ?? '');

    $aurumShellGuestPhone =
    cleanInput($_POST['aurum_shell_guest_phone'] ?? '');

    $aurumShellInquiryType =
    cleanInput($_POST['aurum_shell_inquiry_type'] ?? '');

    $aurumShellVisitDate =
    cleanInput($_POST['aurum_shell_visit_date'] ?? '');

    $aurumShellGuestMessage =
    cleanInput($_POST['aurum_shell_guest_message'] ?? '');

    /* =====================================================
    VALIDATION
    ===================================================== */
    if(
        !$aurumShellGuestName ||
        !$aurumShellGuestEmail ||
        !$aurumShellGuestPhone ||
        !$aurumShellGuestMessage
    ){

        $aurumShellContactError =
        "Please complete all required contact details.";

    }

    elseif(!filter_var(
        $aurumShellGuestEmail,
        FILTER_VALIDATE_EMAIL
    )){

        $aurumShellContactError =
        "Please enter a valid email address.";

    }

    elseif(!preg_match(
        "/^[0-9]{10}$/",
        $aurumShellGuestPhone
    )){

        $aurumShellContactError =
        "Please enter a valid 10-digit phone number.";

    }

    else{

        $aurumShellConnection =
        getDBConnection();

        /* =================================================
        INSERT CONTACT MESSAGE
        ================================================= */
        $aurumShellStatement = mysqli_prepare(

            $aurumShellConnection,

            "INSERT INTO contacts
            (name, email, message)
            VALUES (?, ?, ?)"

        );

        if($aurumShellStatement){

            mysqli_stmt_bind_param(

                $aurumShellStatement,
                "sss",

                $aurumShellGuestName,
                $aurumShellGuestEmail,
                $aurumShellGuestMessage

            );

            if(mysqli_stmt_execute($aurumShellStatement)){

                $aurumShellContactSuccess =
                "Your hospitality inquiry has been sent successfully.";

            } else {

                $aurumShellContactError =
                "Something went wrong while sending your message.";

            }

            mysqli_stmt_close($aurumShellStatement);

        } else {

            $aurumShellContactError =
            "Database connection error.";

        }

    }

}

?>

<!-- =========================================================
AURUM CONTACT HERO
========================================================= -->
<section class="aurum-shell-contact-hero">

    <!-- BACKGROUND -->
    <div class="aurum-shell-contact-gradient"></div>
    <div class="aurum-shell-contact-grid"></div>
    <div class="aurum-shell-contact-glow"></div>

    <div class="aurum-shell-container">

        <div class="aurum-shell-contact-layout">

            <!-- =========================================
            LEFT CONTENT
            ========================================== -->
            <div class="aurum-shell-contact-copy reveal-fade-up">

                <div class="aurum-shell-contact-copy-stack">

                    <span class="aurum-shell-contact-eyebrow">

                        Luxury Guest Support • Premium Hospitality • Curated Dining Communication

                    </span>

                    <h1 class="aurum-shell-contact-title">

                        Connect With
                        Our Hospitality
                        Team

                    </h1>

                    <p class="aurum-shell-contact-description">

                        From luxury reservations
                        to private dining experiences,
                        our hospitality team is here
                        to craft elegant culinary moments
                        and deliver world-class guest experiences.

                    </p>

                    <!-- STATS -->
                    <div class="aurum-shell-contact-stats">

                        <article class="aurum-shell-contact-stat-card">

                            <h3>
                                24/7
                            </h3>

                            <span>
                                Guest Assistance
                            </span>

                        </article>

                        <article class="aurum-shell-contact-stat-card">

                            <h3>
                                Luxury
                            </h3>

                            <span>
                                Hospitality Standard
                            </span>

                        </article>

                        <article class="aurum-shell-contact-stat-card">

                            <h3>
                                Fast
                            </h3>

                            <span>
                                Premium Response
                            </span>

                        </article>

                    </div>

                </div>

            </div>

            <!-- =========================================
            RIGHT VISUAL
            ========================================== -->
            <div class="aurum-shell-contact-visual reveal-fade-left">

                <div class="aurum-shell-contact-panel">

                    <div class="aurum-shell-contact-floating-card floating-slow">

                        <span>

                            ✨ Signature Hospitality Support

                        </span>

                        <h3>

                            Crafted Around
                            Guest Experience

                        </h3>

                        <p>

                            Elegant communication,
                            personalized support,
                            luxury hospitality,
                            and seamless guest assistance.

                        </p>

                    </div>

                    <div class="aurum-shell-contact-mini-badge floating-medium">

                        Premium Hospitality Communication

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
CONTACT EXPERIENCE
========================================================= -->
<section class="aurum-shell-contact-experience section-reveal">

    <div class="aurum-shell-container">

        <div class="aurum-shell-split-layout">

            <!-- LEFT SIDE -->
            <div class="aurum-shell-section-intro reveal-fade-right">

                <span class="aurum-shell-section-tag">

                    Guest Experience Desk

                </span>

                <h2>

                    Designed Around
                    Luxury Hospitality
                    Support

                </h2>

                <p>

                    Every guest interaction at Aurum
                    is curated with premium hospitality standards,
                    refined communication,
                    and immersive guest experience philosophy.

                </p>

                <!-- CONTACT INFO -->
                <div class="aurum-shell-contact-info-grid">

                    <!-- CARD -->
                    <article class="aurum-shell-contact-info-card">

                        <span>
                            📞
                        </span>

                        <div>

                            <h4>
                                Reservation Support
                            </h4>

                            <p>
                                +91 7681937072
                            </p>

                        </div>

                    </article>

                    <!-- CARD -->
                    <article class="aurum-shell-contact-info-card">

                        <span>
                            ✉️
                        </span>

                        <div>

                            <h4>
                                Guest Assistance
                            </h4>

                            <p>
                                rohitcafe@gmail.com
                            </p>

                        </div>

                    </article>

                    <!-- CARD -->
                    <article class="aurum-shell-contact-info-card">

                        <span>
                            📍
                        </span>

                        <div>

                            <h4>
                                Luxury Dining Location
                            </h4>

                            <p>
                                India
                            </p>

                        </div>

                    </article>

                    <!-- CARD -->
                    <article class="aurum-shell-contact-info-card">

                        <span>
                            🕒
                        </span>

                        <div>

                            <h4>
                                Hospitality Hours
                            </h4>

                            <p>
                                10:00 AM — 12:00 AM
                            </p>

                        </div>

                    </article>

                </div>

            </div>

            <!-- RIGHT FORM -->
            <div class="aurum-shell-section-content">

                <div class="aurum-shell-contact-form-wrap reveal-fade-left">

                    <form
                        method="POST"
                        class="aurum-shell-contact-form"
                    >

                        <!-- FORM HEADER -->
                        <div class="aurum-shell-contact-form-heading">

                            <span>

                                Curated Guest Communication

                            </span>

                            <h3>

                                Luxury Contact Experience

                            </h3>

                        </div>

                        <!-- SUCCESS -->
                        <?php if($aurumShellContactSuccess): ?>

                            <div class="aurum-shell-contact-success-box">

                                <?= htmlspecialchars($aurumShellContactSuccess); ?>

                            </div>

                        <?php endif; ?>

                        <!-- ERROR -->
                        <?php if($aurumShellContactError): ?>

                            <div class="aurum-shell-contact-error-box">

                                <?= htmlspecialchars($aurumShellContactError); ?>

                            </div>

                        <?php endif; ?>

                        <!-- GRID -->
                        <div class="aurum-shell-contact-form-grid">

                            <!-- NAME -->
                            <div class="aurum-shell-contact-form-group">

                                <label>

                                    Guest Name

                                </label>

                                <input
                                    type="text"
                                    name="aurum_shell_guest_name"
                                    placeholder="Enter your full name"
                                    required
                                >

                            </div>

                            <!-- EMAIL -->
                            <div class="aurum-shell-contact-form-group">

                                <label>

                                    Email Address

                                </label>

                                <input
                                    type="email"
                                    name="aurum_shell_guest_email"
                                    placeholder="Enter your email"
                                    required
                                >

                            </div>

                            <!-- PHONE -->
                            <div class="aurum-shell-contact-form-group">

                                <label>

                                    Phone Number

                                </label>

                                <input
                                    type="tel"
                                    name="aurum_shell_guest_phone"
                                    placeholder="Enter your phone number"
                                    required
                                >

                            </div>

                            <!-- INQUIRY -->
                            <div class="aurum-shell-contact-form-group">

                                <label>

                                    Inquiry Type

                                </label>

                                <select
                                    name="aurum_shell_inquiry_type"
                                >

                                    <option value="">
                                        Select Inquiry
                                    </option>

                                    <option value="Reservation">
                                        Reservation Support
                                    </option>

                                    <option value="Private Event">
                                        Private Event
                                    </option>

                                    <option value="Birthday">
                                        Birthday Celebration
                                    </option>

                                    <option value="Business">
                                        Business Inquiry
                                    </option>

                                    <option value="General">
                                        General Hospitality
                                    </option>

                                </select>

                            </div>

                            <!-- DATE -->
                            <div class="aurum-shell-contact-form-group aurum-shell-contact-full-width">

                                <label>

                                    Preferred Dining Date

                                </label>

                                <input
                                    type="date"
                                    name="aurum_shell_visit_date"
                                >

                            </div>

                        </div>

                        <!-- MESSAGE -->
                        <div class="aurum-shell-contact-form-group aurum-shell-contact-full-width">

                            <label>

                                Guest Message

                            </label>

                            <textarea
                                name="aurum_shell_guest_message"
                                placeholder="Share your hospitality requirements, reservation requests, or guest inquiry..."
                                required
                            ></textarea>

                        </div>

                        <!-- BUTTON -->
                        <button
                            type="submit"
                            class="aurum-shell-contact-submit"
                        >

                            Send Hospitality Inquiry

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
<section class="aurum-shell-contact-cta section-reveal">

    <div class="aurum-shell-container">

        <div class="aurum-shell-final-layout reveal-fade-up">

            <!-- LEFT -->
            <div class="aurum-shell-final-copy">

                <span class="aurum-shell-section-tag">

                    Premium Hospitality Experience

                </span>

                <h2>

                    Let’s Create
                    An Unforgettable
                    Dining Moment

                </h2>

                <p>

                    Discover immersive hospitality,
                    refined culinary experiences,
                    elegant dining atmosphere,
                    and premium guest support curated around luxury.

                </p>

            </div>

            <!-- RIGHT -->
            <div class="aurum-shell-final-actions">

                <a href="reservation.php"
                   class="aurum-shell-btn-primary">

                    Reserve Experience

                </a>

                <a href="menu.php"
                   class="aurum-shell-btn-secondary">

                    Explore Full Menu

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
    document.querySelector(
        'input[name="aurum_shell_visit_date"]'
    );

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