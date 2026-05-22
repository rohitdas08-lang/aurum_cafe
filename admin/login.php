<?php
session_start();

/* =========================================================
PAGE CONFIG
========================================================= */
$pageTitle = "Aurum Admin Login";

/* =========================================================
REDIRECT IF ALREADY LOGGED IN
========================================================= */
if (isset($_SESSION['admin'])) {

    header("Location: dashboard.php");
    exit();

}

/* =========================================================
LOGIN CONFIG
========================================================= */
$error = "";
$success = "";

/*
|--------------------------------------------------------------------------
| TEMP STATIC LOGIN
|--------------------------------------------------------------------------
*/
$ADMIN_USER = "admin";
$ADMIN_PASS = "1234";

/* =========================================================
FORM SUBMIT
========================================================= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {

        $error = "Please fill in all required fields.";

    }

    elseif (
        $username === $ADMIN_USER &&
        $password === $ADMIN_PASS
    ) {

        session_regenerate_id(true);

        $_SESSION['admin'] = $username;
        $_SESSION['login_time'] = time();

        $success = "Login successful. Redirecting...";

        header("refresh:1;url=dashboard.php");

    }

    else {

        $error = "Invalid username or password.";

    }

}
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

<!-- GOOGLE FONT -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link
href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
rel="stylesheet"
>

<style>

/* =========================================================
RESET
========================================================= */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
}

body{
    font-family:'Inter', sans-serif;
    background:#050505;
    color:#ffffff;
    overflow-x:hidden;
}

/* =========================================================
ROOT VARIABLES
========================================================= */
:root{

    --aurum-gold:#d4af37;
    --aurum-gold-light:#f3d37a;

    --aurum-bg:#050505;
    --aurum-card:#111111;

    --aurum-border:rgba(255,255,255,0.08);

    --aurum-text:#ffffff;
    --aurum-muted:#9b9b9b;

    --aurum-shadow:
    0 20px 60px rgba(0,0,0,0.45);

}

/* =========================================================
LOGIN PAGE
========================================================= */
.aurum-login-page{
    min-height:100vh;
    display:grid;
    grid-template-columns:1.1fr 0.9fr;
    background:#050505;
}

/* =========================================================
LEFT BRANDING
========================================================= */
.aurum-login-branding{
    position:relative;
    overflow:hidden;
    padding:70px;
    display:flex;
    align-items:center;
    justify-content:center;

    background:
    radial-gradient(circle at top left,
    rgba(212,175,55,0.18),
    transparent 35%),

    radial-gradient(circle at bottom right,
    rgba(255,255,255,0.04),
    transparent 25%),

    linear-gradient(
        135deg,
        #0a0a0a,
        #111111,
        #050505
    );
}

.aurum-login-branding::before{
    content:"";
    position:absolute;
    inset:0;

    background:
    linear-gradient(
        135deg,
        rgba(255,255,255,0.02),
        transparent
    );
}

.aurum-login-branding-overlay{
    position:absolute;
    inset:0;

    background:
    radial-gradient(
        circle at center,
        transparent,
        rgba(0,0,0,0.6)
    );
}

.aurum-login-branding-content{
    position:relative;
    z-index:2;
    width:100%;
    max-width:620px;
}

/* =========================================================
BRAND
========================================================= */
.aurum-login-brand{
    display:flex;
    align-items:center;
    gap:18px;
    margin-bottom:90px;
}

.aurum-login-logo{
    width:74px;
    height:74px;
    border-radius:22px;

    background:
    linear-gradient(
        135deg,
        var(--aurum-gold),
        #9a7420
    );

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:2rem;
    font-weight:800;
    color:#050505;

    box-shadow:
    0 15px 40px rgba(212,175,55,0.35);
}

.aurum-login-brand-text h1{
    font-size:2rem;
    font-weight:800;
    letter-spacing:4px;
}

.aurum-login-brand-text span{
    color:var(--aurum-muted);
    font-size:0.95rem;
    letter-spacing:1px;
}

/* =========================================================
HERO CONTENT
========================================================= */
.aurum-login-tag{
    display:inline-flex;
    align-items:center;

    padding:12px 20px;

    border:1px solid rgba(212,175,55,0.25);

    border-radius:100px;

    background:
    rgba(212,175,55,0.08);

    color:var(--aurum-gold-light);

    font-size:0.88rem;
    font-weight:600;

    margin-bottom:30px;
}

.aurum-login-hero h2{
    font-size:4rem;
    line-height:1.08;
    font-weight:800;
    margin-bottom:30px;
}

.aurum-login-hero p{
    font-size:1.08rem;
    line-height:1.9;
    color:var(--aurum-muted);
}

/* =========================================================
FEATURES
========================================================= */
.aurum-login-features{
    margin-top:70px;
    display:grid;
    gap:22px;
}

.aurum-login-feature{
    display:flex;
    align-items:center;
    gap:18px;

    padding:20px 24px;

    border-radius:20px;

    background:
    rgba(255,255,255,0.03);

    border:1px solid rgba(255,255,255,0.05);

    backdrop-filter:blur(14px);
}

.aurum-login-feature span{
    width:54px;
    height:54px;
    border-radius:16px;

    background:
    rgba(212,175,55,0.12);

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:1.3rem;
}

.aurum-login-feature p{
    color:#e7e7e7;
    font-weight:500;
}

/* =========================================================
AUTH SECTION
========================================================= */
.aurum-login-auth{
    display:flex;
    align-items:center;
    justify-content:center;

    padding:60px 40px;

    background:
    linear-gradient(
        180deg,
        #0a0a0a,
        #050505
    );
}

.aurum-login-auth-wrapper{
    width:100%;
    max-width:520px;

    background:
    rgba(17,17,17,0.92);

    border:1px solid rgba(255,255,255,0.06);

    border-radius:32px;

    padding:50px;

    backdrop-filter:blur(20px);

    box-shadow:var(--aurum-shadow);
}

/* =========================================================
AUTH HEADER
========================================================= */
.aurum-auth-header{
    margin-bottom:35px;
}

.aurum-auth-tag{
    display:inline-block;

    color:var(--aurum-gold-light);

    font-size:0.88rem;
    font-weight:600;

    margin-bottom:18px;
}

.aurum-auth-header h2{
    font-size:2.7rem;
    font-weight:800;
    margin-bottom:16px;
}

.aurum-auth-header p{
    color:var(--aurum-muted);
    line-height:1.7;
}

/* =========================================================
ALERTS
========================================================= */
.aurum-auth-alert{
    padding:16px 18px;
    border-radius:16px;
    margin-bottom:24px;
    font-size:0.95rem;
    font-weight:500;
}

.aurum-auth-alert.error{
    background:
    rgba(255,77,77,0.08);

    border:1px solid rgba(255,77,77,0.18);

    color:#ff9d9d;
}

.aurum-auth-alert.success{
    background:
    rgba(76,175,80,0.08);

    border:1px solid rgba(76,175,80,0.18);

    color:#9df0a1;
}

/* =========================================================
FORM
========================================================= */
.aurum-login-form{
    display:flex;
    flex-direction:column;
    gap:26px;
}

.aurum-form-group{
    display:flex;
    flex-direction:column;
    gap:12px;
}

.aurum-form-group label{
    font-size:0.95rem;
    font-weight:600;
    color:#e9e9e9;
}

.aurum-input-wrapper{
    position:relative;
}

.aurum-input-icon{
    position:absolute;
    top:50%;
    left:18px;
    transform:translateY(-50%);
}

.aurum-input-wrapper input{
    width:100%;
    height:64px;

    padding:
    0 58px 0 54px;

    border-radius:18px;

    border:1px solid rgba(255,255,255,0.08);

    background:
    rgba(255,255,255,0.03);

    color:#fff;

    font-size:1rem;

    outline:none;

    transition:0.35s ease;
}

.aurum-input-wrapper input::placeholder{
    color:#888;
}

.aurum-input-wrapper input:focus{
    border-color:
    rgba(212,175,55,0.55);

    background:
    rgba(255,255,255,0.05);

    box-shadow:
    0 0 0 4px rgba(212,175,55,0.08);
}

/* =========================================================
PASSWORD TOGGLE
========================================================= */
.aurum-password-toggle{
    position:absolute;
    top:50%;
    right:16px;
    transform:translateY(-50%);

    border:none;
    background:none;

    cursor:pointer;

    color:#bdbdbd;
}

/* =========================================================
OPTIONS
========================================================= */
.aurum-form-options{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
}

.aurum-remember{
    display:flex;
    align-items:center;
    gap:10px;

    font-size:0.92rem;
    color:#d1d1d1;
}

.aurum-remember input{
    accent-color:var(--aurum-gold);
}

.aurum-forgot-link{
    color:var(--aurum-gold-light);
    text-decoration:none;
    font-size:0.92rem;
}

/* =========================================================
BUTTON
========================================================= */
.aurum-login-btn{
    width:100%;
    height:64px;

    border:none;
    border-radius:18px;

    cursor:pointer;

    font-size:1rem;
    font-weight:700;

    color:#050505;

    background:
    linear-gradient(
        135deg,
        var(--aurum-gold),
        var(--aurum-gold-light)
    );

    transition:0.35s ease;
}

.aurum-login-btn:hover{
    transform:translateY(-2px);

    box-shadow:
    0 18px 40px rgba(212,175,55,0.3);
}

/* =========================================================
FOOTER
========================================================= */
.aurum-auth-footer{
    margin-top:30px;
    text-align:center;
}

.aurum-auth-footer p{
    color:#7d7d7d;
    font-size:0.88rem;
    line-height:1.7;
}

/* =========================================================
RESPONSIVE
========================================================= */
@media(max-width:1200px){

    .aurum-login-page{
        grid-template-columns:1fr;
    }

    .aurum-login-branding{
        display:none;
    }

}

@media(max-width:768px){

    .aurum-login-auth{
        padding:30px 18px;
    }

    .aurum-login-auth-wrapper{
        padding:34px 24px;
        border-radius:26px;
    }

    .aurum-auth-header h2{
        font-size:2rem;
    }

    .aurum-form-options{
        flex-direction:column;
        align-items:flex-start;
    }

}

@media(max-width:480px){

    .aurum-auth-header h2{
        font-size:1.8rem;
    }

    .aurum-input-wrapper input{
        height:58px;
    }

    .aurum-login-btn{
        height:58px;
    }

}

</style>

</head>

<body>

<div class="aurum-login-page">

    <!-- LEFT -->
    <section class="aurum-login-branding">

        <div class="aurum-login-branding-overlay"></div>

        <div class="aurum-login-branding-content">

            <div class="aurum-login-brand">

                <div class="aurum-login-logo">
                    A
                </div>

                <div class="aurum-login-brand-text">

                    <h1>AURUM</h1>

                    <span>
                        Luxury Hospitality Platform
                    </span>

                </div>

            </div>

            <div class="aurum-login-hero">

                <span class="aurum-login-tag">
                    Premium Restaurant Management System
                </span>

                <h2>
                    Welcome To Aurum Hospitality Admin
                </h2>

                <p>
                    Manage reservations, orders, premium dining experiences,
                    and hospitality operations through a modern luxury dashboard.
                </p>

            </div>

            <div class="aurum-login-features">

                <div class="aurum-login-feature">

                    <span>✨</span>

                    <p>
                        Luxury Hospitality Management
                    </p>

                </div>

                <div class="aurum-login-feature">

                    <span>🔒</span>

                    <p>
                        Secure Authentication Experience
                    </p>

                </div>

                <div class="aurum-login-feature">

                    <span>📊</span>

                    <p>
                        Enterprise Restaurant Dashboard
                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- RIGHT -->
    <section class="aurum-login-auth">

        <div class="aurum-login-auth-wrapper">

            <div class="aurum-auth-header">

                <span class="aurum-auth-tag">
                    Secure Access Portal
                </span>

                <h2>
                    Admin Login
                </h2>

                <p>
                    Access the Aurum hospitality management dashboard securely.
                </p>

            </div>

            <?php if(!empty($error)): ?>

                <div class="aurum-auth-alert error">

                    <?= htmlspecialchars($error); ?>

                </div>

            <?php endif; ?>

            <?php if(!empty($success)): ?>

                <div class="aurum-auth-alert success">

                    <?= htmlspecialchars($success); ?>

                </div>

            <?php endif; ?>

            <form
                method="POST"
                class="aurum-login-form"
                autocomplete="off"
            >

                <div class="aurum-form-group">

                    <label for="username">
                        Username
                    </label>

                    <div class="aurum-input-wrapper">

                        <span class="aurum-input-icon">
                            👤
                        </span>

                        <input
                            type="text"
                            name="username"
                            id="username"
                            placeholder="Enter your username"
                            required
                        >

                    </div>

                </div>

                <div class="aurum-form-group">

                    <label for="password">
                        Password
                    </label>

                    <div class="aurum-input-wrapper">

                        <span class="aurum-input-icon">
                            🔐
                        </span>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Enter your password"
                            required
                        >

                        <button
                            type="button"
                            class="aurum-password-toggle"
                            id="passwordToggle"
                        >
                            👁️
                        </button>

                    </div>

                </div>

                <div class="aurum-form-options">

                    <label class="aurum-remember">

                        <input type="checkbox">

                        <span>
                            Remember me
                        </span>

                    </label>

                    <a href="#" class="aurum-forgot-link">
                        Forgot Password?
                    </a>

                </div>

                <button
                    type="submit"
                    class="aurum-login-btn"
                >

                    Access Dashboard

                </button>

            </form>

            <div class="aurum-auth-footer">

                <p>
                    Protected hospitality management access.
                    Authorized administrators only.
                </p>

            </div>

        </div>

    </section>

</div>

<script>

document.addEventListener("DOMContentLoaded", () => {

    const passwordInput =
    document.getElementById("password");

    const toggleBtn =
    document.getElementById("passwordToggle");

    if(toggleBtn && passwordInput){

        toggleBtn.addEventListener("click", () => {

            const type =
            passwordInput.getAttribute("type") === "password"
            ? "text"
            : "password";

            passwordInput.setAttribute("type", type);

        });

    }

});

</script>

</body>
</html>
```
