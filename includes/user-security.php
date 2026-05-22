<?php

declare(strict_types=1);

/* =========================================================
AURUM CAFE
ENTERPRISE USER SECURITY LAYER
FILE: /includes/user-security.php
========================================================= */

/* =========================================================
DEPENDENCIES
========================================================= */

require_once(__DIR__ . '/user-session.php');

require_once(__DIR__ . '/user-functions.php');

/* =========================================================
SECURITY CONFIGURATION
========================================================= */

if (!defined('AURUM_SHELL_MAX_LOGIN_ATTEMPTS')) {

    define(
        'AURUM_SHELL_MAX_LOGIN_ATTEMPTS',
        5
    );
}

if (!defined('AURUM_SHELL_ACCOUNT_LOCK_TIME')) {

    define(
        'AURUM_SHELL_ACCOUNT_LOCK_TIME',
        900
    );
}

if (!defined('AURUM_SHELL_OTP_EXPIRATION')) {

    define(
        'AURUM_SHELL_OTP_EXPIRATION',
        300
    );
}

if (!defined('AURUM_SHELL_RATE_LIMIT_WINDOW')) {

    define(
        'AURUM_SHELL_RATE_LIMIT_WINDOW',
        60
    );
}

if (!defined('AURUM_SHELL_MAX_REQUESTS')) {

    define(
        'AURUM_SHELL_MAX_REQUESTS',
        20
    );
}

/* =========================================================
VALIDATE CSRF TOKEN
========================================================= */

function aurumShellValidateCSRFToken(
    ?string $token
): bool {

    if (

        empty($token)

        ||

        empty($_SESSION['aurum_shell_csrf_token'])

    ) {

        return false;
    }

    return hash_equals(

        $_SESSION['aurum_shell_csrf_token'],

        $token

    );
}

/* =========================================================
REGENERATE CSRF TOKEN
========================================================= */

function aurumShellRegenerateCSRFToken(): void
{

    $_SESSION['aurum_shell_csrf_token'] =

    bin2hex(random_bytes(32));

}

/* =========================================================
RATE LIMIT REQUEST
========================================================= */

function aurumShellRateLimitRequest(

    string $action,

    int $maxRequests = AURUM_SHELL_MAX_REQUESTS,

    int $timeWindow = AURUM_SHELL_RATE_LIMIT_WINDOW

): bool {

    $clientIP = aurumShellGetClientIP();

    $sessionId = session_id();

    $rateLimitKey =

        'aurum_shell_rate_limit_' .

        md5(

            $action .

            '_' .

            $clientIP .

            '_' .

            $sessionId

        );

    if (!isset($_SESSION[$rateLimitKey])) {

        $_SESSION[$rateLimitKey] = [];
    }

    $currentTime = time();

    $_SESSION[$rateLimitKey] = array_filter(

        $_SESSION[$rateLimitKey],

        function ($timestamp) use (

            $currentTime,

            $timeWindow

        ) {

            return

                ($currentTime - $timestamp)

                <=

                $timeWindow;
        }

    );

    if (

        count($_SESSION[$rateLimitKey])

        >=

        $maxRequests

    ) {

        return false;
    }

    $_SESSION[$rateLimitKey][] =

    $currentTime;

    return true;

}

/* =========================================================
TRACK LOGIN ATTEMPTS
========================================================= */

function aurumShellTrackLoginAttempts(
    string $identifier
): void {

    $key =

        'aurum_shell_login_attempts_' .

        md5($identifier);

    if (!isset($_SESSION[$key])) {

        $_SESSION[$key] = [

            'count' => 0,

            'last_attempt' => time(),

            'locked_until' => null

        ];
    }

    $_SESSION[$key]['count']++;

    $_SESSION[$key]['last_attempt'] = time();

    if (

        $_SESSION[$key]['count']

        >=

        AURUM_SHELL_MAX_LOGIN_ATTEMPTS

    ) {

        $_SESSION[$key]['locked_until'] =

            time()

            +

            AURUM_SHELL_ACCOUNT_LOCK_TIME;
    }

}

/* =========================================================
RESET LOGIN ATTEMPTS
========================================================= */

function aurumShellResetLoginAttempts(
    string $identifier
): void {

    $key =

        'aurum_shell_login_attempts_' .

        md5($identifier);

    unset($_SESSION[$key]);

}

/* =========================================================
CHECK ACCOUNT LOCK
========================================================= */

function aurumShellIsAccountLocked(
    string $identifier
): bool {

    $key =

        'aurum_shell_login_attempts_' .

        md5($identifier);

    if (empty($_SESSION[$key])) {

        return false;
    }

    $lockedUntil =

        $_SESSION[$key]['locked_until'];

    if (empty($lockedUntil)) {

        return false;
    }

    if (time() < $lockedUntil) {

        return true;
    }

    aurumShellResetLoginAttempts(
        $identifier
    );

    return false;

}

/* =========================================================
GET LOCK REMAINING TIME
========================================================= */

function aurumShellGetLockRemainingTime(
    string $identifier
): int {

    $key =

        'aurum_shell_login_attempts_' .

        md5($identifier);

    if (

        empty($_SESSION[$key]['locked_until'])

    ) {

        return 0;
    }

    return max(

        0,

        $_SESSION[$key]['locked_until']

        -

        time()

    );

}

/* =========================================================
VALIDATE OTP EXPIRATION
========================================================= */

function aurumShellValidateOTPExpiration(
    int $createdTimestamp
): bool {

    return

        (time() - $createdTimestamp)

        <=

        AURUM_SHELL_OTP_EXPIRATION;

}

/* =========================================================
SECURITY HEADERS
========================================================= */

function aurumShellGenerateSecureHeaders(): void
{

    header(
        'X-Frame-Options: SAMEORIGIN'
    );

    header(
        'X-Content-Type-Options: nosniff'
    );

    header(
        'Referrer-Policy: strict-origin-when-cross-origin'
    );

    header(
        'Permissions-Policy: geolocation=(), microphone=(), camera=()'
    );

}

/* =========================================================
LOG SECURITY EVENT
========================================================= */

function aurumShellLogSecurityEvent(

    string $eventType,

    string $description

): void {

    $_SESSION['aurum_shell_security_logs'][] = [

        'event_type' => $eventType,

        'description' => $description,

        'ip_address' => aurumShellGetClientIP(),

        'user_agent' => aurumShellGetUserAgent(),

        'timestamp' => time()

    ];

}

/* =========================================================
REQUIRE POST REQUEST
========================================================= */

function aurumShellRequirePOSTRequest(): void
{

    if (

        ($_SERVER['REQUEST_METHOD'] ?? '')

        !==

        'POST'

    ) {

        http_response_code(405);

        exit('Method Not Allowed');

    }

}

/* =========================================================
REQUIRE AJAX REQUEST
========================================================= */

function aurumShellRequireAjaxRequest(): void
{

    if (!aurumShellIsAjaxRequest()) {

        http_response_code(403);

        exit('Forbidden');

    }

}

/* =========================================================
VALIDATE INPUT LENGTH
========================================================= */

function aurumShellValidateInputLength(

    string $input,

    int $min,

    int $max

): bool {

    $length =

        mb_strlen(trim($input));

    return

        $length >= $min

        &&

        $length <= $max;

}

/* =========================================================
RUN SECURITY CHECKS
========================================================= */

function aurumShellRunSecurityChecks(): void
{

    aurumShellGenerateSecureHeaders();

}

/* =========================================================
INITIALIZE SECURITY
========================================================= */

aurumShellRunSecurityChecks();