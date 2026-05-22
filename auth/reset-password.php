<?php

declare(strict_types=1);

/*
=========================================================
AURUM CAFE
FINAL RESET PASSWORD SYSTEM
FILE: /auth/reset-password.php
=========================================================
*/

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
LOAD CONFIG
=========================================================
*/

require_once __DIR__ . '/../includes/config.php';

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
VALIDATE SESSION
=========================================================
*/

if (

    !isset($_SESSION['recovery_user_id'])

) {

    header(
        'Location: forgot-password.php'
    );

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

$errorMessage   = '';
$successMessage = '';

$userId =
    (int) $_SESSION['recovery_user_id'];

/*
=========================================================
HELPER FUNCTION
=========================================================
*/

function sanitizeInput(string $value): string
{
    return trim(
        htmlspecialchars(
            $value,
            ENT_QUOTES,
            'UTF-8'
        )
    );
}

/*
=========================================================
HANDLE PASSWORD RESET
=========================================================
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /*
    =====================================================
    CSRF VALIDATION
    =====================================================
    */

    $postedToken =
        $_POST['csrf_token'] ?? '';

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
        INPUTS
        =================================================
        */

        $password = trim(
            $_POST['password'] ?? ''
        );

        $confirmPassword = trim(
            $_POST['confirm_password']
            ?? ''
        );

        /*
        =================================================
        VALIDATION
        =================================================
        */

        if (

            $password === '' ||
            $confirmPassword === ''

        ) {

            $errorMessage =
                'Please fill all password fields.';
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
                'Password must contain uppercase letter.';
        }

        elseif (

            !preg_match(
                '/[a-z]/',
                $password
            )

        ) {

            $errorMessage =
                'Password must contain lowercase letter.';
        }

        elseif (

            !preg_match(
                '/[0-9]/',
                $password
            )

        ) {

            $errorMessage =
                'Password must contain number.';
        }

        elseif (

            !preg_match(
                '/[\W]/',
                $password
            )

        ) {

            $errorMessage =
                'Password must contain special character.';
        }

        elseif (

            $password !==
            $confirmPassword

        ) {

            $errorMessage =
                'Passwords do not match.';
        }

        else {

            try {

                /*
                =============================================
                HASH PASSWORD
                =============================================
                */

                $hashedPassword =
                    password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                /*
                =============================================
                UPDATE PASSWORD
                =============================================
                */

                $updateQuery = "
                    UPDATE users
                    SET
                        password_hash = :password_hash,
                        updated_at = NOW()
                    WHERE id = :user_id
                    LIMIT 1
                ";

                $updateStatement =
                    $pdo->prepare(
                        $updateQuery
                    );

                $updateStatement->execute([

                    ':password_hash' =>
                        $hashedPassword,

                    ':user_id' =>
                        $userId

                ]);

                /*
                =============================================
                DELETE OTP RECORDS
                =============================================
                */

                $deleteOtpQuery = "
                    DELETE FROM otp_verifications
                    WHERE user_id = :user_id
                ";

                $deleteOtpStatement =
                    $pdo->prepare(
                        $deleteOtpQuery
                    );

                $deleteOtpStatement->execute([

                    ':user_id' =>
                        $userId

                ]);

                /*
                =============================================
                DELETE REMEMBER TOKENS
                =============================================
                */

                try {

                    $rememberQuery = "
                        DELETE FROM remember_tokens
                        WHERE user_id = :user_id
                    ";

                    $rememberStatement =
                        $pdo->prepare(
                            $rememberQuery
                        );

                    $rememberStatement->execute([

                        ':user_id' =>
                            $userId

                    ]);

                } catch (Throwable $exception) {

                    error_log(
                        $exception->getMessage()
                    );
                }

                /*
                =============================================
                DELETE PASSWORD RESET TOKENS
                =============================================
                */

                try {

                    $resetQuery = "
                        DELETE FROM password_resets
                        WHERE user_id = :user_id
                    ";

                    $resetStatement =
                        $pdo->prepare(
                            $resetQuery
                        );

                    $resetStatement->execute([

                        ':user_id' =>
                            $userId

                    ]);

                } catch (Throwable $exception) {

                    error_log(
                        $exception->getMessage()
                    );
                }

                /*
                =============================================
                CLEAR SESSION
                =============================================
                */

                unset(

                    $_SESSION['recovery_user_id'],
                    $_SESSION['recovery_email'],
                    $_SESSION['recovery_step'],
                    $_SESSION['recovery_expiry'],
                    $_SESSION['demo_reset_otp']

                );

                /*
                =============================================
                REGENERATE SESSION
                =============================================
                */

                session_regenerate_id(true);

                /*
                =============================================
                SUCCESS MESSAGE
                =============================================
                */

                $_SESSION['flash_success'] =
                    'Password reset successful. Please login again.';

                /*
                =============================================
                REDIRECT
                =============================================
                */

                header(
                    'Location: login.php'
                );

                exit;

            } catch (PDOException $exception) {

                error_log(
                    'Reset Password Error: ' .
                    $exception->getMessage()
                );

                $errorMessage =
                    'Unable to reset password.';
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

Reset Password | Aurum Cafe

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
    overflow:hidden;
    color:#ffffff;
}

.aurum-reset-glow{
    position:absolute;
    width:500px;
    height:500px;
    background:#c8a96b;
    filter:blur(180px);
    opacity:0.08;
    border-radius:50%;
    top:-120px;
    right:-120px;
}

.aurum-reset-container{
    width:100%;
    max-width:480px;
    position:relative;
    z-index:10;
}

.aurum-reset-card{
    background:rgba(18,18,18,0.94);
    border:1px solid rgba(255,255,255,0.08);
    border-radius:28px;
    padding:42px;
    backdrop-filter:blur(18px);
    box-shadow:
        0 20px 60px rgba(0,0,0,0.55);
}

.aurum-reset-title{
    font-size:34px;
    color:#c8a96b;
    margin-bottom:10px;
    letter-spacing:2px;
}

.aurum-reset-description{
    color:#9d9d9d;
    line-height:1.7;
    font-size:14px;
    margin-bottom:34px;
}

.aurum-form-group{
    margin-bottom:22px;
}

.aurum-form-label{
    display:block;
    margin-bottom:10px;
    font-size:14px;
    color:#d8d8d8;
}

.aurum-password-wrapper{
    position:relative;
}

.aurum-form-input{
    width:100%;
    height:58px;
    border:none;
    outline:none;
    border-radius:16px;
    background:#1c1c1c;
    border:1px solid transparent;
    color:#ffffff;
    padding:0 18px;
    font-size:15px;
    transition:0.3s;
}

.aurum-form-input:focus{
    border-color:#c8a96b;
    box-shadow:
        0 0 0 4px rgba(200,169,107,0.14);
}

.aurum-password-toggle{
    position:absolute;
    top:50%;
    right:18px;
    transform:translateY(-50%);
    cursor:pointer;
    font-size:13px;
    color:#bcbcbc;
}

.aurum-password-strength{
    margin-top:10px;
    font-size:13px;
    color:#999999;
}

.aurum-submit-button{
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
}

.aurum-submit-button:hover{
    transform:translateY(-2px);
    opacity:0.95;
}

.aurum-alert{
    margin-bottom:22px;
    padding:14px 16px;
    border-radius:14px;
    font-size:14px;
}

.aurum-alert-error{
    background:rgba(255,0,0,0.10);
    color:#ffbaba;
    border:1px solid rgba(255,0,0,0.18);
}

.aurum-alert-success{
    background:rgba(0,255,120,0.10);
    color:#baffd7;
    border:1px solid rgba(0,255,120,0.18);
}

.aurum-bottom-link{
    margin-top:24px;
    text-align:center;
}

.aurum-bottom-link a{
    color:#c8a96b;
    text-decoration:none;
    font-size:14px;
}

@media(max-width:600px){

    .aurum-reset-card{
        padding:28px;
        border-radius:22px;
    }

    .aurum-reset-title{
        font-size:28px;
    }
}

</style>

</head>

<body>

<div class="aurum-reset-glow"></div>

<div class="aurum-reset-container">

<div class="aurum-reset-card">

<h1 class="aurum-reset-title">

AURUM CAFE

</h1>

<p class="aurum-reset-description">

Create a new secure password
for your premium Aurum Cafe account.

</p>

<?php if ($errorMessage !== '') : ?>

<div class="aurum-alert aurum-alert-error">

<?= htmlspecialchars(
    $errorMessage,
    ENT_QUOTES,
    'UTF-8'
); ?>

</div>

<?php endif; ?>

<?php if ($successMessage !== '') : ?>

<div class="aurum-alert aurum-alert-success">

<?= htmlspecialchars(
    $successMessage,
    ENT_QUOTES,
    'UTF-8'
); ?>

</div>

<?php endif; ?>

<form
    method="POST"
    id="resetPasswordForm"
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

<div class="aurum-form-group">

<label class="aurum-form-label">

New Password

</label>

<div class="aurum-password-wrapper">

<input
    type="password"
    name="password"
    id="password"
    class="aurum-form-input"
    placeholder="Enter new password"
    required
>

<span
    class="aurum-password-toggle"
    data-target="password"
>

Show

</span>

</div>

<div
    class="aurum-password-strength"
    id="passwordStrength"
>

Password strength indicator

</div>

</div>

<div class="aurum-form-group">

<label class="aurum-form-label">

Confirm Password

</label>

<div class="aurum-password-wrapper">

<input
    type="password"
    name="confirm_password"
    id="confirmPassword"
    class="aurum-form-input"
    placeholder="Confirm password"
    required
>

<span
    class="aurum-password-toggle"
    data-target="confirmPassword"
>

Show

</span>

</div>

</div>

<button
    type="submit"
    class="aurum-submit-button"
>

Reset Password

</button>

</form>

<div class="aurum-bottom-link">

<a href="login.php">

← Back To Login

</a>

</div>

</div>

</div>

<script>

document.addEventListener('DOMContentLoaded', () => {

    /*
    =====================================================
    PASSWORD TOGGLE
    =====================================================
    */

    const toggles =
        document.querySelectorAll(
            '.aurum-password-toggle'
        );

    toggles.forEach((toggle) => {

        toggle.addEventListener(
            'click',
            () => {

                const targetId =
                    toggle.dataset.target;

                const target =
                    document.getElementById(
                        targetId
                    );

                if (!target) {

                    return;
                }

                if (
                    target.type === 'password'
                ) {

                    target.type = 'text';

                    toggle.innerHTML = 'Hide';
                }

                else {

                    target.type = 'password';

                    toggle.innerHTML = 'Show';
                }
            }
        );
    });

    /*
    =====================================================
    PASSWORD STRENGTH
    =====================================================
    */

    const passwordInput =
        document.getElementById(
            'password'
        );

    const passwordStrength =
        document.getElementById(
            'passwordStrength'
        );

    if (

        passwordInput &&
        passwordStrength

    ) {

        passwordInput.addEventListener(
            'input',
            () => {

                const value =
                    passwordInput.value;

                let strength =
                    'Weak';

                if (

                    value.length >= 8 &&
                    /[A-Z]/.test(value) &&
                    /[a-z]/.test(value) &&
                    /[0-9]/.test(value) &&
                    /[\W]/.test(value)

                ) {

                    strength =
                        'Strong';
                }

                else if (

                    value.length >= 6

                ) {

                    strength =
                        'Medium';
                }

                passwordStrength.innerHTML =
                    'Password Strength: ' +
                    strength;
            }
        );
    }

    /*
    =====================================================
    BUTTON LOADING
    =====================================================
    */

    const form =
        document.getElementById(
            'resetPasswordForm'
        );

    const button =
        document.querySelector(
            '.aurum-submit-button'
        );

    if (

        form &&
        button

    ) {

        form.addEventListener(
            'submit',
            () => {

                button.innerHTML =
                    'Updating Password...';

                button.disabled = true;
            }
        );
    }

});

</script>

</body>

</html>