<?php
/* =========================================================
COMPACT FOOTER NAVIGATION
========================================================= */
$aurumFooterLinks = [

    [
        "name" => "About",
        "link" => "/aurum-cafe/about.php"
    ],

    [
        "name" => "Chef",
        "link" => "/aurum-cafe/chef.php"
    ],

    [
        "name" => "Services",
        "link" => "/aurum-cafe/services.php"
    ],

    [
        "name" => "Offers",
        "link" => "/aurum-cafe/offers.php"
    ]

];
?>

<!-- =========================================================
AURUM COMPACT PREMIUM FOOTER
========================================================= -->
<footer class="aurum-footer">

    <!-- =====================================================
    MAIN FOOTER
    ====================================================== -->
    <div class="aurum-footer-main">

        <div class="container">

            <div class="aurum-footer-wrapper">

                <!-- =============================================
                BRAND
                ============================================== -->
                <div class="aurum-footer-brand">

                    <a 
                        href="/aurum-cafe/index.php"
                        class="aurum-footer-brand-link"
                    >

                        <span class="aurum-footer-logo">
                            A
                        </span>

                        <div class="aurum-footer-brand-content">

                            <h2>
                                AURUM
                            </h2>

                            <span>
                                Luxury Café Experience
                            </span>

                        </div>

                    </a>

                    <p class="aurum-footer-description">

                        Premium dining,
                        elegant ambience,
                        and refined hospitality experiences.

                    </p>

                </div>

                <!-- =============================================
                FOOTER NAVIGATION
                ============================================== -->
                <nav class="aurum-footer-nav">

                    <ul>

                        <?php foreach($aurumFooterLinks as $item): ?>

                            <li>

                                <a href="<?= $item['link']; ?>">

                                    <?= $item['name']; ?>

                                </a>

                            </li>

                        <?php endforeach; ?>

                    </ul>

                </nav>

                <!-- =============================================
                CONTACT
                ============================================== -->
                <div class="aurum-footer-contact">

                    <a href="tel:+917681937072">

                        +91 7681937072

                    </a>

                    <a href="mailto:aurumcafe@gmail.com">

                        aurumcafe@gmail.com

                    </a>

                    <span>
                        10:00 AM — 11:30 PM
                    </span>

                </div>

                <!-- =============================================
                SOCIALS
                ============================================== -->
                <div class="aurum-footer-socials">

                    <a href="#" aria-label="Instagram">
                        IG
                    </a>

                    <a href="#" aria-label="Facebook">
                        FB
                    </a>

                    <a href="#" aria-label="YouTube">
                        YT
                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- =====================================================
    FOOTER BOTTOM
    ====================================================== -->
    <div class="aurum-footer-bottom">

        <div class="container">

            <div class="aurum-footer-bottom-wrapper">

                <p>

                    © <?= date("Y"); ?> Aurum Cafe

                </p>

                <div class="aurum-footer-bottom-links">

                    <a href="#">
                        Privacy
                    </a>

                    <a href="#">
                        Terms
                    </a>

                </div>

            </div>

        </div>

    </div>

</footer>

</body>
</html>