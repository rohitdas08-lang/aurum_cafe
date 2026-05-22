document.addEventListener(
    "DOMContentLoaded",
    () => {

        /*
        =====================================================
        ELEMENTS
        =====================================================
        */

        const preloader =
            document.getElementById(
                "aurum-preloader"
            );

        const welcomeScreen =
            document.getElementById(
                "aurum-welcome-screen"
            );

        const pageTransition =
            document.getElementById(
                "aurum-page-transition"
            );

        /*
        =====================================================
        PRELOADER START
        =====================================================
        */

        window.addEventListener(
            "load",
            () => {

                /*
                =============================================
                FIRST PRELOADER
                COFFEE LOADING
                =============================================
                */

                setTimeout(() => {

                    if (preloader) {

                        preloader.classList.add(
                            "preloader-hide"
                        );

                    }

                    /*
                    =========================================
                    SHOW WELCOME SCREEN
                    =========================================
                    */

                    setTimeout(() => {

                        if (welcomeScreen) {

                            welcomeScreen.classList.add(
                                "welcome-active"
                            );

                        }

                    }, 400);

                    /*
                    =========================================
                    HIDE WELCOME SCREEN
                    =========================================
                    */

                    setTimeout(() => {

                        if (welcomeScreen) {

                            welcomeScreen.classList.add(
                                "welcome-hide"
                            );

                        }

                    }, 2600);

                    /*
                    =========================================
                    REMOVE PRELOADER COMPLETELY
                    =========================================
                    */

                    setTimeout(() => {

                        if (preloader) {

                            preloader.style.display =
                                "none";

                        }

                        if (welcomeScreen) {

                            welcomeScreen.style.display =
                                "none";

                        }

                    }, 3600);

                }, 3000);

            }
        );

        /*
        =====================================================
        PAGE TRANSITION
        =====================================================
        */

        const allLinks =
            document.querySelectorAll(
                "a"
            );

        allLinks.forEach((link) => {

            const href =
                link.getAttribute("href");

            /*
            =============================================
            INTERNAL LINKS ONLY
            =============================================
            */

            if (

                href &&

                !href.startsWith("#") &&

                !href.startsWith("javascript") &&

                !link.hasAttribute("target")

            ) {

                link.addEventListener(
                    "click",
                    function (event) {

                        /*
                        =====================================
                        IGNORE DOWNLOAD LINKS
                        =====================================
                        */

                        if (
                            this.hasAttribute(
                                "download"
                            )
                        ) {

                            return;

                        }

                        event.preventDefault();

                        /*
                        =====================================
                        SHOW PAGE TRANSITION
                        =====================================
                        */

                        if (pageTransition) {

                            pageTransition.classList.add(
                                "transition-active"
                            );

                        }

                        /*
                        =====================================
                        REDIRECT
                        =====================================
                        */

                        setTimeout(() => {

                            window.location.href =
                                href;

                        }, 1200);

                    }
                );

            }

        });

        /*
        =====================================================
        BUTTON RIPPLE EFFECT
        =====================================================
        */

        const buttons =
            document.querySelectorAll(

                ".aurum-btn-primary, " +
                ".aurum-btn-secondary, " +
                ".auth-button, " +
                ".aurum-reserve-button"

            );

        buttons.forEach((button) => {

            button.addEventListener(
                "mousemove",
                (event) => {

                    const rect =
                        button.getBoundingClientRect();

                    const x =
                        event.clientX - rect.left;

                    const y =
                        event.clientY - rect.top;

                    button.style.setProperty(
                        "--x",
                        `${x}px`
                    );

                    button.style.setProperty(
                        "--y",
                        `${y}px`
                    );

                }
            );

        });

        /*
        =====================================================
        SMOOTH REVEAL ANIMATION
        =====================================================
        */

        const revealElements =
            document.querySelectorAll(

                ".reveal-fade-up, " +
                ".reveal-fade-left, " +
                ".reveal-fade-right, " +
                ".section-reveal"

            );

        const revealOnScroll = () => {

            revealElements.forEach(
                (element) => {

                    const windowHeight =
                        window.innerHeight;

                    const revealTop =
                        element.getBoundingClientRect().top;

                    if (
                        revealTop <
                        windowHeight - 100
                    ) {

                        element.classList.add(
                            "active"
                        );

                    }

                }
            );

        };

        revealOnScroll();

        window.addEventListener(
            "scroll",
            revealOnScroll
        );

        /*
        =====================================================
        PARALLAX HERO EFFECT
        =====================================================
        */

        const heroGlow =
            document.querySelector(
                ".aurum-shell-hero-glow"
            );

        window.addEventListener(
            "mousemove",
            (event) => {

                if (!heroGlow) {

                    return;

                }

                const x =
                    event.clientX / window.innerWidth;

                const y =
                    event.clientY / window.innerHeight;

                heroGlow.style.transform =

                    `translate(
                        ${x * 40}px,
                        ${y * 40}px
                    )`;

            }
        );

    }
);