<?php

declare(strict_types=1);

/*
=========================================================
AURUM CAFE
PRODUCTION FORGOT PASSWORD SYSTEM
FILE: /auth/forgot-password.php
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
HELPER FUNCTIONS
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

function sendRecoveryOTP(
    string $email,
    string $name,
    string $otp
): bool {

    /*
    =====================================================
    DEMO MODE
    =====================================================

    Replace with PHPMailer later.

    =====================================================
    */

    return true;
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

$recoveryStep =
    (int) (
        $_SESSION['recovery_step']
        ?? 1
    );

/*
=========================================================
STEP 1
SEND OTP
=========================================================
*/

if (

    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['request_reset'])

) {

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

        $loginInput = sanitizeInput(
            $_POST['login_input'] ?? ''
        );

        if ($loginInput === '') {

            $errorMessage =
                'Please enter email or phone number.';
        }

        else {

            try {

                $query = "
                    SELECT
                        id,
                        full_name,
                        email,
                        phone
                    FROM users
                    WHERE
                        email = :login
                        OR phone = :login
                    LIMIT 1
                ";

                $statement =
                    $pdo->prepare($query);

                $statement->execute([

                    ':login' =>
                        $loginInput

                ]);

                $user =
                    $statement->fetch();

                if (!$user) {

                    $successMessage =
                        'If account exists, OTP has been sent.';
                }

                else {

                    /*
                    =========================================
                    GENERATE OTP
                    =========================================
                    */

                    $otpCode = (string) random_int(
                        100000,
                        999999
                    );

                    $hashedOTP =
                        password_hash(
                            $otpCode,
                            PASSWORD_DEFAULT
                        );

                    $expiryTime = date(
                        'Y-m-d H:i:s',
                        strtotime('+10 minutes')
                    );

                    /*
                    =========================================
                    DELETE OLD OTP
                    =========================================
                    */

                    $deleteQuery = "
                        DELETE FROM otp_verifications
                        WHERE user_id = :user_id
                    ";

                    $deleteStatement =
                        $pdo->prepare(
                            $deleteQuery
                        );

                    $deleteStatement->execute([

                        ':user_id' =>
                            (int) $user['id']

                    ]);

                    /*
                    =========================================
                    INSERT OTP
                    =========================================
                    */

                    $insertQuery = "
                        INSERT INTO otp_verifications
                        (
                            user_id,
                            otp_code,
                            otp_type,
                            delivery_method,
                            attempt_count,
                            resend_count,
                            is_verified,
                            expires_at,
                            created_at
                        )
                        VALUES
                        (
                            :user_id,
                            :otp_code,
                            'password_reset',
                            'email',
                            0,
                            0,
                            0,
                            :expires_at,
                            NOW()
                        )
                    ";

                    $insertStatement =
                        $pdo->prepare(
                            $insertQuery
                        );

                    $insertStatement->execute([

                        ':user_id' =>
                            (int) $user['id'],

                        ':otp_code' =>
                            $hashedOTP,

                        ':expires_at' =>
                            $expiryTime

                    ]);

                    /*
                    =========================================
                    STORE SESSION
                    =========================================
                    */

                    $_SESSION['recovery_user_id'] =
                        (int) $user['id'];

                    $_SESSION['recovery_email'] =
                        (string) $user['email'];

                    $_SESSION['recovery_step'] = 2;

                    /*
                    =========================================
                    SEND OTP
                    =========================================
                    */

                    sendRecoveryOTP(

                        (string) $user['email'],

                        (string) $user['full_name'],

                        $otpCode
                    );

                    /*
                    =========================================
                    DEMO OTP
                    =========================================
                    */

                    $_SESSION['demo_reset_otp'] =
                        $otpCode;

                    header(
                        'Location: forgot-password.php'
                    );

                    exit;
                }

            } catch (PDOException $exception) {

                error_log(
                    $exception->getMessage()
                );

                $errorMessage =
                    'Something went wrong.';
            }
        }
    }
}

/*
=========================================================
STEP 2
VERIFY OTP
=========================================================
*/

if (

    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['verify_otp'])

) {

    $otpInput = sanitizeInput(
        $_POST['otp_code'] ?? ''
    );

    if ($otpInput === '') {

        $errorMessage =
            'Please enter OTP.';
    }

    else {

        try {

            if (

                !isset(
                    $_SESSION['recovery_user_id']
                )

            ) {

                throw new Exception(
                    'Recovery session missing.'
                );
            }

            $query = "
                SELECT *
                FROM otp_verifications
                WHERE
                    user_id = :user_id
                    AND otp_type = 'password_reset'
                ORDER BY id DESC
                LIMIT 1
            ";

            $statement =
                $pdo->prepare($query);

            $statement->execute([

                ':user_id' =>

                    (int) $_SESSION[
                        'recovery_user_id'
                    ]

            ]);

            $otpData =
                $statement->fetch();

            if (!$otpData) {

                $errorMessage =
                    'OTP not found.';
            }

            elseif (

                strtotime(
                    (string) $otpData['expires_at']
                ) < time()

            ) {

                $errorMessage =
                    'OTP expired.';
            }

            elseif (

                !password_verify(
                    $otpInput,
                    (string) $otpData['otp_code']
                )

            ) {

                $errorMessage =
                    'Invalid OTP.';
            }

            else {

                $_SESSION['recovery_step'] = 3;

                header(
                    'Location: forgot-password.php'
                );

                exit;
            }

        } catch (Throwable $exception) {

            error_log(
                $exception->getMessage()
            );

            $errorMessage =
                'OTP verification failed.';
        }
    }
}

/*
=========================================================
STEP 3
RESET PASSWORD
=========================================================
*/

if (

    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['reset_password'])

) {

    $password = trim(
        $_POST['password'] ?? ''
    );

    $confirmPassword = trim(
        $_POST['confirm_password']
        ?? ''
    );

    if (

        $password === '' ||
        $confirmPassword === ''

    ) {

        $errorMessage =
            'Please fill all fields.';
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
            '/[0-9]/',
            $password
        )

    ) {

        $errorMessage =
            'Password must contain number.';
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

            if (

                !isset(
                    $_SESSION['recovery_user_id']
                )

            ) {

                throw new Exception(
                    'Recovery session expired.'
                );
            }

            $hashedPassword =
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

            $updateQuery = "
                UPDATE users
                SET password_hash = :password
                WHERE id = :user_id
            ";

            $updateStatement =
                $pdo->prepare(
                    $updateQuery
                );

            $updateStatement->execute([

                ':password' =>
                    $hashedPassword,

                ':user_id' =>
                    (int) $_SESSION[
                        'recovery_user_id'
                    ]

            ]);

            /*
            =============================================
            DELETE OTP
            =============================================
            */

            $deleteQuery = "
                DELETE FROM otp_verifications
                WHERE user_id = :user_id
            ";

            $deleteStatement =
                $pdo->prepare(
                    $deleteQuery
                );

            $deleteStatement->execute([

                ':user_id' =>
                    (int) $_SESSION[
                        'recovery_user_id'
                    ]

            ]);

            /*
            =============================================
            CLEAR SESSION
            =============================================
            */

            unset(

                $_SESSION['recovery_user_id'],
                $_SESSION['recovery_email'],
                $_SESSION['recovery_step'],
                $_SESSION['demo_reset_otp']

            );

            $_SESSION['flash_success'] =
                'Password reset successful.';

            header(
                'Location: login.php'
            );

            exit;

        } catch (Throwable $exception) {

            error_log(
                $exception->getMessage()
            );

            $errorMessage =
                'Unable to reset password.';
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

Forgot Password | Aurum Cafe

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
    color:#ffffff;
    padding:20px;
    overflow:hidden;
}

.aurum-forgot-glow{
    position:absolute;
    width:450px;
    height:450px;
    background:#c8a96b;
    filter:blur(180px);
    opacity:0.08;
    border-radius:50%;
    top:-100px;
    right:-100px;
}

.aurum-forgot-card{
    width:100%;
    max-width:480px;
    background:rgba(18,18,18,0.94);
    border:1px solid rgba(255,255,255,0.08);
    border-radius:28px;
    padding:42px;
    position:relative;
    z-index:10;
    backdrop-filter:blur(18px);
}

.aurum-forgot-title{
    font-size:32px;
    color:#c8a96b;
    margin-bottom:12px;
}

.aurum-forgot-text{
    color:#9f9f9f;
    line-height:1.7;
    margin-bottom:30px;
    font-size:14px;
}

.aurum-alert{
    margin-bottom:20px;
    padding:14px 16px;
    border-radius:14px;
    font-size:14px;
}

.aurum-alert-error{
    background:rgba(255,0,0,0.10);
    border:1px solid rgba(255,0,0,0.18);
    color:#ffbdbd;
}

.aurum-alert-success{
    background:rgba(0,255,120,0.10);
    border:1px solid rgba(0,255,120,0.18);
    color:#baffd7;
}

.aurum-form-group{
    margin-bottom:22px;
}

.aurum-form-label{
    display:block;
    margin-bottom:10px;
    font-size:14px;
    color:#d6d6d6;
}

.aurum-form-input{
    width:100%;
    height:58px;
    border:none;
    border-radius:16px;
    background:#1b1b1b;
    border:1px solid transparent;
    padding:0 18px;
    color:#ffffff;
    outline:none;
    font-size:15px;
    transition:0.3s;
}

.aurum-form-input:focus{
    border-color:#c8a96b;
    box-shadow:
        0 0 0 4px rgba(200,169,107,0.12);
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

.aurum-demo-otp{
    margin-top:18px;
    padding:14px;
    border-radius:14px;
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    color:#e0e0e0;
    font-size:14px;
}

.aurum-password-wrapper{
    position:relative;
}

.aurum-password-toggle{
    position:absolute;
    right:18px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    color:#b7b7b7;
    font-size:13px;
}

@media(max-width:600px){

    .aurum-forgot-card{
        padding:28px;
    }

    .aurum-forgot-title{
        font-size:28px;
    }
}

</style>

</head>

<body>

<div class="aurum-forgot-glow"></div>

<div class="aurum-forgot-card">

<h1 class="aurum-forgot-title">

AURUM CAFE

</h1>

<p class="aurum-forgot-text">

Recover your luxury Aurum Cafe account securely.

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

<?php if ($recoveryStep === 1) : ?>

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

<div class="aurum-form-group">

<label class="aurum-form-label">

Email or Phone Number

</label>

<input
    type="text"
    name="login_input"
    class="aurum-form-input"
    placeholder="Enter email or phone"
    required
>

</div>

<button
    type="submit"
    name="request_reset"
    class="aurum-submit-button"
>

Send Recovery OTP

</button>

</form>

<?php elseif ($recoveryStep === 2) : ?>

<form method="POST">

<div class="aurum-form-group">

<label class="aurum-form-label">

Enter Recovery OTP

</label>

<input
    type="text"
    name="otp_code"
    class="aurum-form-input"
    maxlength="6"
    placeholder="6-digit OTP"
    required
>

</div>

<button
    type="submit"
    name="verify_otp"
    class="aurum-submit-button"
>

Verify OTP

</button>

</form>

<?php if (isset($_SESSION['demo_reset_otp'])) : ?>

<div class="aurum-demo-otp">

Demo OTP:
<strong>

<?= htmlspecialchars(
    (string) $_SESSION['demo_reset_otp'],
    ENT_QUOTES,
    'UTF-8'
); ?>

</strong>

</div>

<?php endif; ?>

<?php elseif ($recoveryStep === 3) : ?>

<form method="POST">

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
    placeholder="Create new password"
    required
>

<span
    class="aurum-password-toggle"
    data-target="password"
>

Show

</span>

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
    name="reset_password"
    class="aurum-submit-button"
>

Reset Password

</button>

</form>

<?php endif; ?>

<div class="aurum-bottom-link">

<a href="login.php">

← Back To Login

</a>

</div>

</div>

<script>

document.addEventListener('DOMContentLoaded', () => {

    const toggles =
        document.querySelectorAll(
            '.aurum-password-toggle'
        );

    toggles.forEach((toggle) => {

        toggle.addEventListener(
            'click',
            () => {

                const target =
                    document.getElementById(
                        toggle.dataset.target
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

});

</script>

</body>

</html>