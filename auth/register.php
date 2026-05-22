<?php

declare(strict_types=1);

/*
=========================================================
AURUM CAFE
FINAL REGISTER SYSTEM
FILE: /auth/register.php
=========================================================
*/

/*
=========================================================
LOAD CONFIG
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

    die(
        'Database connection failed.'
    );
}

/*
=========================================================
GENERATE CSRF TOKEN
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

$successMessage = '';

/*
=========================================================
HELPER FUNCTIONS
=========================================================
*/

function sanitizeInput(string $value): string
{
    return trim($value);
}

function validateEmail(string $email): bool
{
    return filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    ) !== false;
}

/*
=========================================================
HANDLE FORM SUBMISSION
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

        $fullName = sanitizeInput(
            $_POST['full_name'] ?? ''
        );

        $email = sanitizeInput(
            $_POST['email'] ?? ''
        );

        $phone = sanitizeInput(
            $_POST['phone'] ?? ''
        );

        $password = trim(
            $_POST['password'] ?? ''
        );

        $confirmPassword = trim(
            $_POST['confirm_password'] ?? ''
        );

        $termsAccepted =
            isset($_POST['terms']);

        /*
        =================================================
        VALIDATIONS
        =================================================
        */

        if (

            $fullName === '' ||

            $email === '' ||

            $phone === '' ||

            $password === '' ||

            $confirmPassword === ''

        ) {

            $errorMessage =
                'Please fill all fields.';
        }

        elseif (

            !validateEmail($email)

        ) {

            $errorMessage =
                'Please enter valid email address.';
        }

        elseif (

            !preg_match(
                '/^[0-9]{10,15}$/',
                $phone
            )

        ) {

            $errorMessage =
                'Please enter valid phone number.';
        }

        elseif (

            strlen($password) < 8

        ) {

            $errorMessage =
                'Password must be at least 8 characters.';
        }

        elseif (

            !preg_match(
                '/[A-Z]/',
                $password
            )

        ) {

            $errorMessage =
                'Password must contain one uppercase letter.';
        }

        elseif (

            !preg_match(
                '/[0-9]/',
                $password
            )

        ) {

            $errorMessage =
                'Password must contain one number.';
        }

        elseif (

            $password !== $confirmPassword

        ) {

            $errorMessage =
                'Passwords do not match.';
        }

        elseif (!$termsAccepted) {

            $errorMessage =
                'Please accept terms and conditions.';
        }

        else {

            try {

                /*
                =============================================
                CHECK EXISTING USER
                =============================================
                */

                $checkQuery = "

                    SELECT id

                    FROM users

                    WHERE
                        email = :email
                        OR phone = :phone

                    LIMIT 1

                ";

                $checkStatement =
                    $pdo->prepare($checkQuery);

                if ($checkStatement === false) {

                    throw new Exception(
                        'Prepare failed.'
                    );
                }

                $checkStatement->execute([

                    ':email' => $email,

                    ':phone' => $phone

                ]);

                $existingUser =
                    $checkStatement->fetch();

                /*
                =============================================
                USER EXISTS
                =============================================
                */

                if ($existingUser !== false) {

                    $errorMessage =
                        'Account already exists.';
                }

                else {

                    /*
                    =========================================
                    HASH PASSWORD
                    =========================================
                    */

                    $hashedPassword =
                        password_hash(
                            $password,
                            PASSWORD_DEFAULT
                        );

                    /*
                    =========================================
                    INSERT USER
                    =========================================
                    */

                    $insertQuery = "

                        INSERT INTO users
                        (
                            full_name,
                            email,
                            phone,
                            password,
                            account_status,
                            role,
                            created_at,
                            updated_at
                        )

                        VALUES
                        (
                            :full_name,
                            :email,
                            :phone,
                            :password,
                            'active',
                            'user',
                            NOW(),
                            NOW()
                        )

                    ";

                    $insertStatement =
                        $pdo->prepare($insertQuery);

                    if ($insertStatement === false) {

                        throw new Exception(
                            'Insert prepare failed.'
                        );
                    }

                    $insertSuccess =
                        $insertStatement->execute([

                            ':full_name' =>
                                $fullName,

                            ':email' =>
                                $email,

                            ':phone' =>
                                $phone,

                            ':password' =>
                                $hashedPassword

                        ]);

                    /*
                    =========================================
                    SUCCESS
                    =========================================
                    */

                    if ($insertSuccess) {

                        $successMessage =
                            'Account created successfully. Redirecting to login page...';

                        header(
                            'Refresh: 2; url=login.php'
                        );

                    } else {

                        $errorMessage =
                            'Unable to create account.';
                    }
                }

            } catch (Throwable $exception) {

                $errorMessage =
                    'Database error occurred.';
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

Register | Aurum Cafe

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

.register-container{
    width:100%;
    max-width:520px;
}

.register-card{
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

.form-label{
    display:block;
    margin-bottom:10px;
    font-size:14px;
    color:#dddddd;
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

.password-wrapper{
    position:relative;
}

.password-toggle{
    position:absolute;
    right:18px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    color:#aaaaaa;
    font-size:13px;
}

.password-strength{
    margin-top:10px;
    font-size:13px;
    color:#999999;
}

.checkbox-group{
    display:flex;
    align-items:flex-start;
    gap:10px;
    margin-top:10px;
}

.checkbox-group label{
    font-size:13px;
    color:#b0b0b0;
    line-height:1.7;
}

.register-button{
    width:100%;
    height:58px;
    border:none;
    border-radius:16px;
    background:#c8a96b;
    color:#111111;
    font-size:16px;
    font-weight:700;
    cursor:pointer;
    transition:0.3s;
    margin-top:24px;
}

.register-button:hover{
    transform:translateY(-2px);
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

.alert-success{
    background:rgba(0,255,140,0.12);
    border:1px solid rgba(0,255,140,0.2);
    color:#b7ffd8;
}

.bottom-links{
    margin-top:24px;
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:10px;
}

.bottom-links a{
    color:#c8a96b;
    text-decoration:none;
    font-size:14px;
}

@media(max-width:600px){

    .register-card{
        padding:28px;
    }

    .brand-title{
        font-size:28px;
    }
}

</style>

</head>

<body>

<div class="register-container">

<div class="register-card">

<h1 class="brand-title">

AURUM CAFE

</h1>

<p class="brand-text">

Create your premium Aurum Cafe account.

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

<?php if ($successMessage !== '') : ?>

<div class="alert alert-success">

<?= htmlspecialchars(
    $successMessage,
    ENT_QUOTES,
    'UTF-8'
); ?>

</div>

<?php endif; ?>

<form
    method="POST"
    id="registerForm"
    autocomplete="off"
>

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

<label class="form-label">

Full Name

</label>

<input
    type="text"
    name="full_name"
    class="form-input"
    placeholder="Enter your full name"
    required
>

</div>

<div class="form-group">

<label class="form-label">

Email Address

</label>

<input
    type="email"
    name="email"
    class="form-input"
    placeholder="Enter email address"
    required
>

</div>

<div class="form-group">

<label class="form-label">

Phone Number

</label>

<input
    type="text"
    name="phone"
    class="form-input"
    placeholder="+91 9876543210"
    required
>

</div>

<div class="form-group">

<label class="form-label">

Password

</label>

<div class="password-wrapper">

<input
    type="password"
    name="password"
    id="password"
    class="form-input"
    placeholder="Create password"
    required
>

<span
    class="password-toggle"
    data-target="password"
>

Show

</span>

</div>

<div
    class="password-strength"
    id="passwordStrength"
>

Password strength indicator

</div>

</div>

<div class="form-group">

<label class="form-label">

Confirm Password

</label>

<div class="password-wrapper">

<input
    type="password"
    name="confirm_password"
    id="confirmPassword"
    class="form-input"
    placeholder="Confirm password"
    required
>

<span
    class="password-toggle"
    data-target="confirmPassword"
>

Show

</span>

</div>

</div>

<div class="checkbox-group">

<input
    type="checkbox"
    name="terms"
    id="terms"
    required
>

<label for="terms">

I agree to Aurum Cafe terms and privacy policy.

</label>

</div>

<button
    type="submit"
    class="register-button"
>

Create Account

</button>

</form>

<div class="bottom-links">

<a href="../index.php">

← Back To Home

</a>

<a href="login.php">

Already have an account?

</a>

</div>

</div>

</div>

<script>

const toggles =
    document.querySelectorAll(
        '.password-toggle'
    );

toggles.forEach((toggle) => {

    toggle.addEventListener('click', () => {

        const target =
            document.getElementById(
                toggle.dataset.target
            );

        if (target.type === 'password') {

            target.type = 'text';

            toggle.innerHTML = 'Hide';

        } else {

            target.type = 'password';

            toggle.innerHTML = 'Show';
        }
    });
});

const passwordInput =
    document.getElementById('password');

const passwordStrength =
    document.getElementById(
        'passwordStrength'
    );

passwordInput.addEventListener('input', () => {

    const value =
        passwordInput.value;

    let strength = 'Weak';

    if (

        value.length >= 8 &&

        /[A-Z]/.test(value) &&

        /[0-9]/.test(value)

    ) {

        strength = 'Strong';

    }

    else if (value.length >= 6) {

        strength = 'Medium';
    }

    passwordStrength.innerHTML =
        'Password Strength: ' + strength;
});

const registerForm =
    document.getElementById(
        'registerForm'
    );

const registerButton =
    document.querySelector(
        '.register-button'
    );

registerForm.addEventListener(
    'submit',
    () => {

        registerButton.innerHTML =
            'Creating Account...';

        registerButton.disabled = true;
    }
);

</script>

</body>

</html>