<?php

declare(strict_types=1);

/*
=========================================================
AURUM CAFE
FINAL WORKING LOGIN SYSTEM
FILE: /auth/login.php
=========================================================
*/

require_once __DIR__ . '/../includes/config.php';

/*
=========================================================
START SESSION
=========================================================
*/

if (session_status() === PHP_SESSION_NONE) {

    session_start();
}

/*
=========================================================
DATABASE CONNECTION
=========================================================
*/

try {

    $pdo = new PDO(

        'mysql:host=' . DB_HOST .
        ';dbname=' . DB_NAME .
        ';charset=utf8mb4',

        DB_USER,
        DB_PASS

    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $exception) {

    die('Database connection failed.');
}

/*
=========================================================
REDIRECT IF ALREADY LOGGED IN
=========================================================
*/

if (isset($_SESSION['user_id'])) {

    header('Location: ../index.php');
    exit;
}

/*
=========================================================
CSRF TOKEN
=========================================================
*/

if (empty($_SESSION['csrf_token'])) {

    $_SESSION['csrf_token'] =
        bin2hex(random_bytes(32));
}

$csrfToken =
    $_SESSION['csrf_token'];

/*
=========================================================
VARIABLES
=========================================================
*/

$errorMessage = '';

/*
=========================================================
HANDLE LOGIN
=========================================================
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $postedToken =
        $_POST['csrf_token'] ?? '';

    /*
    =====================================================
    VALIDATE CSRF
    =====================================================
    */

    if (

        empty($postedToken) ||

        !hash_equals(
            $_SESSION['csrf_token'],
            $postedToken
        )

    ) {

        $errorMessage =
            'Invalid security token.';
    }

    else {

        /*
        =================================================
        GET INPUTS
        =================================================
        */

        $login =
            trim($_POST['login'] ?? '');

        $password =
            trim($_POST['password'] ?? '');

        /*
        =================================================
        VALIDATION
        =================================================
        */

        if (

            $login === '' ||

            $password === ''

        ) {

            $errorMessage =
                'Please fill all fields.';
        }

        else {

            try {

                /*
                =============================================
                FIND USER
                =============================================
                */

                $query = "

                    SELECT
                        id,
                        full_name,
                        email,
                        phone,
                        password,
                        account_status,
                        role

                    FROM users

                    WHERE
                        email = :login
                        OR phone = :login

                    LIMIT 1

                ";

                $statement =
                    $pdo->prepare($query);

                if ($statement === false) {

                    throw new Exception(
                        'Prepare failed.'
                    );
                }

                $statement->execute([

                    ':login' => $login

                ]);

                $user =
                    $statement->fetch();

                /*
                =============================================
                USER NOT FOUND
                =============================================
                */

                if ($user === false) {

                    $errorMessage =
                        'Account not found.';
                }

                /*
                =============================================
                ACCOUNT STATUS
                =============================================
                */

                elseif (

                    $user['account_status']
                    !== 'active'

                ) {

                    $errorMessage =
                        'Account inactive.';
                }

                /*
                =============================================
                PASSWORD VERIFY
                =============================================
                */

                elseif (

                    !password_verify(
                        $password,
                        $user['password']
                    )

                ) {

                    $errorMessage =
                        'Incorrect password.';
                }

                /*
               /*
=========================================================
LOGIN SUCCESS
=========================================================
*/

else {

    /*
    =============================================
    GENERATE OTP
    =============================================
    */

    $otp =
        (string) random_int(
            100000,
            999999
        );

    /*
    =============================================
    STORE OTP IN SESSION
    =============================================
    */

    $_SESSION['login_otp'] =
        $otp;

    $_SESSION['pending_auth'] = [

        'user_id' =>
            $user['id'],

        'user_name' =>
            $user['full_name'],

        'user_email' =>
            $user['email']

    ];

    /*
    =============================================
    SEND OTP EMAIL
    =============================================
    */

    require_once
        __DIR__ .
        '/../includes/user-mailer.php';

    sendOTPEmail(

        $user['email'],

        $user['full_name'],

        $otp

    );

    /*
    =============================================
    REDIRECT TO OTP PAGE
    =============================================
    */

    header(
        'Location: verify-otp.php'
    );

    exit;
}

            } catch (Throwable $exception) {

                $errorMessage =
                    'Login failed. Please try again.';
            }
        }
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

Login | Aurum Cafe

</title>

<link
    rel="preconnect"
    href="https://fonts.googleapis.com"
>

<link
    rel="preconnect"
    href="https://fonts.gstatic.com"
    crossorigin
>

<link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
    rel="stylesheet"
>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Inter',sans-serif;
    background:#050505;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
    color:#ffffff;
}

.login-container{
    width:100%;
    max-width:500px;
}

.login-card{
    background:#111111;
    border:1px solid rgba(255,255,255,0.08);
    border-radius:28px;
    padding:40px;
    box-shadow:
        0 20px 60px rgba(0,0,0,0.5);
}

.brand-title{
    font-size:36px;
    color:#c8a96b;
    margin-bottom:10px;
    letter-spacing:2px;
}

.brand-text{
    color:#a5a5a5;
    margin-bottom:30px;
    line-height:1.7;
}

.form-group{
    margin-bottom:20px;
}

.form-input{
    width:100%;
    height:58px;
    border:none;
    outline:none;
    border-radius:16px;
    background:#1b1b1b;
    color:#ffffff;
    padding:0 18px;
    font-size:15px;
    border:1px solid transparent;
    transition:0.3s;
}

.form-input:focus{
    border-color:#c8a96b;
    box-shadow:
        0 0 0 4px rgba(200,169,107,0.12);
}

.login-button{
    width:100%;
    height:58px;
    border:none;
    border-radius:16px;
    background:#c8a96b;
    color:#111111;
    font-size:16px;
    font-weight:700;
    cursor:pointer;
    margin-top:10px;
}

.alert{
    margin-bottom:20px;
    padding:14px 16px;
    border-radius:14px;
    font-size:14px;
}

.alert-error{
    background:rgba(255,0,0,0.12);
    border:1px solid rgba(255,0,0,0.25);
    color:#ffb3b3;
}

.bottom-links{
    margin-top:24px;
    text-align:center;
}

.bottom-links a{
    color:#c8a96b;
    text-decoration:none;
}

</style>

</head>

<body>

<div class="login-container">

<div class="login-card">

<h1 class="brand-title">

AURUM CAFE

</h1>

<p class="brand-text">

Secure login to your Aurum Cafe account.

</p>

<?php if ($errorMessage !== '') : ?>

<div class="alert alert-error">

<?= htmlspecialchars(
    $errorMessage,
    ENT_QUOTES,
    'UTF-8'
); ?>

</div>

<?php endif; ?>

<form method="POST">

<input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars(
        $csrfToken,
        ENT_QUOTES,
        'UTF-8'
    ); ?>"
>

<div class="form-group">

<input
    type="text"
    name="login"
    class="form-input"
    placeholder="Email or Phone"
    required
>

</div>

<div class="form-group">

<input
    type="password"
    name="password"
    class="form-input"
    placeholder="Password"
    required
>

</div>

<button
    type="submit"
    class="login-button"
>

Login Now

</button>

</form>

<div class="bottom-links">

<a href="register.php">

Create New Account

</a>

</div>

</div>

</div>

</body>

</html>