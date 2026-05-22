<?php

declare(strict_types=1);

/**
 * =========================================================
 * AURUM CAFE
 * SECURE OTP RESEND SYSTEM
 * =========================================================
 *
 * FILE:
 * /auth/resend-otp.php
 * =========================================================
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/user-functions.php';
require_once __DIR__ . '/../includes/user-security.php';
require_once __DIR__ . '/../includes/user-session.php';
require_once __DIR__ . '/../includes/user-auth.php';
require_once __DIR__ . '/../includes/user-mailer.php';

/* =========================================================
START SESSION
========================================================= */

if (session_status() === PHP_SESSION_NONE) {

    session_start();
}

/* =========================================================
JSON RESPONSE FUNCTION
========================================================= */

function otpJsonResponse(
    bool $success,
    string $message,
    array $extra = []
): void {

    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data'    => $extra
    ]);

    exit;
}

/* =========================================================
ALLOW ONLY POST REQUEST
========================================================= */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    otpJsonResponse(
        false,
        'Invalid request method.'
    );
}

/* =========================================================
CSRF VALIDATION
========================================================= */

$csrfToken =
    $_POST['csrf_token'] ?? '';

if (

    empty($csrfToken) ||

    !isset($_SESSION['csrf_token']) ||

    !hash_equals(
        $_SESSION['csrf_token'],
        $csrfToken
    )

) {

    otpJsonResponse(
        false,
        'Invalid security token.'
    );
}

/* =========================================================
VALIDATE OTP SESSION
========================================================= */

if (

    !isset($_SESSION['otp_user_id'])

) {

    otpJsonResponse(
        false,
        'Verification session expired. Please login again.'
    );
}

/* =========================================================
RATE LIMITING
========================================================= */

$userIp =
    $_SERVER['REMOTE_ADDR'] ?? 'unknown';

$rateLimitKey =
    'otp_resend_' . md5($userIp);

if (

    function_exists('rateLimitRequest') &&

    !rateLimitRequest(
        $rateLimitKey,
        5,
        3600
    )

) {

    otpJsonResponse(
        false,
        'Too many OTP requests. Please try later.'
    );
}

/* =========================================================
OTP COOLDOWN SYSTEM
========================================================= */

$currentTime =
    time();

$cooldownSeconds = 30;

if (

    isset($_SESSION['otp_last_resend'])

) {

    $lastResend =
        (int) $_SESSION['otp_last_resend'];

    $remainingTime =
        $cooldownSeconds -
        ($currentTime - $lastResend);

    if ($remainingTime > 0) {

        otpJsonResponse(
            false,
            'Please wait before requesting another OTP.',
            [
                'cooldown' => $remainingTime
            ]
        );
    }
}

/* =========================================================
DATABASE CONNECTION
========================================================= */

$conn =
    getDBConnection();

$userId =
    (int) $_SESSION['otp_user_id'];

/* =========================================================
FETCH USER
========================================================= */

$userQuery = "
    SELECT
        id,
        full_name,
        email,
        phone
    FROM users
    WHERE id = ?
    LIMIT 1
";

$userStatement =
    mysqli_prepare(
        $conn,
        $userQuery
    );

if (!$userStatement) {

    otpJsonResponse(
        false,
        'Database error.'
    );
}

mysqli_stmt_bind_param(
    $userStatement,
    'i',
    $userId
);

mysqli_stmt_execute(
    $userStatement
);

$userResult =
    mysqli_stmt_get_result(
        $userStatement
    );

$user =
    mysqli_fetch_assoc(
        $userResult
    );

mysqli_stmt_close(
    $userStatement
);

/* =========================================================
USER VALIDATION
========================================================= */

if (!$user) {

    otpJsonResponse(
        false,
        'User account not found.'
    );
}

/* =========================================================
GENERATE NEW OTP
========================================================= */

try {

    if (function_exists('generateOTP')) {

        $otpCode =
            generateOTP(6);

    } else {

        $otpCode =
            (string) random_int(
                100000,
                999999
            );
    }

} catch (Exception $exception) {

    otpJsonResponse(
        false,
        'Unable to generate OTP.'
    );
}

/* =========================================================
OTP EXPIRY
========================================================= */

$otpExpiry =
    date(
        'Y-m-d H:i:s',
        strtotime('+5 minutes')
    );

/* =========================================================
DELETE OLD OTP
========================================================= */

$deleteQuery = "
    DELETE FROM otp_verifications
    WHERE user_id = ?
";

$deleteStatement =
    mysqli_prepare(
        $conn,
        $deleteQuery
    );

if ($deleteStatement) {

    mysqli_stmt_bind_param(
        $deleteStatement,
        'i',
        $userId
    );

    mysqli_stmt_execute(
        $deleteStatement
    );

    mysqli_stmt_close(
        $deleteStatement
    );
}

/* =========================================================
STORE NEW OTP
========================================================= */

$insertQuery = "
    INSERT INTO otp_verifications
    (
        user_id,
        otp_code,
        otp_type,
        expires_at,
        created_at
    )
    VALUES
    (
        ?,
        ?,
        'login',
        ?,
        NOW()
    )
";

$insertStatement =
    mysqli_prepare(
        $conn,
        $insertQuery
    );

if (!$insertStatement) {

    otpJsonResponse(
        false,
        'Unable to create OTP.'
    );
}

$hashedOtp =
    password_hash(
        $otpCode,
        PASSWORD_DEFAULT
    );

mysqli_stmt_bind_param(

    $insertStatement,
    'iss',

    $userId,
    $hashedOtp,
    $otpExpiry
);

$otpInserted =
    mysqli_stmt_execute(
        $insertStatement
    );

mysqli_stmt_close(
    $insertStatement
);

/* =========================================================
OTP INSERT CHECK
========================================================= */

if (!$otpInserted) {

    otpJsonResponse(
        false,
        'Unable to save OTP.'
    );
}

/* =========================================================
SEND OTP EMAIL
========================================================= */

$otpSent = false;

if (

    !empty($user['email'])

) {

    $otpSent =
        sendOTPEmail(

            $user['email'],
            $user['full_name'],
            $otpCode
        );
}

/* =========================================================
SMS READY STRUCTURE
========================================================= */
/*

Future SMS Integration:

sendOTPMessage(
    $user['phone'],
    $otpCode
);

*/

/* =========================================================
EMAIL FAILURE
========================================================= */

if (!$otpSent) {

    otpJsonResponse(
        false,
        'Unable to send OTP email.'
    );
}

/* =========================================================
UPDATE SESSION
========================================================= */

$_SESSION['otp_expiry'] =
    $otpExpiry;

$_SESSION['otp_last_resend'] =
    $currentTime;

/* =========================================================
SUCCESS RESPONSE
========================================================= */

otpJsonResponse(

    true,

    'A new OTP has been sent successfully.',

    [
        'expires_in' => 300,
        'cooldown'   => 30
    ]
);

?>