<?php

declare(strict_types=1);

/* =========================================================
AURUM CAFE
ENTERPRISE USER SESSION MANAGEMENT SYSTEM
FILE: /includes/user-session.php
========================================================= */

/* =========================================================
SESSION CONSTANTS
========================================================= */

if (!defined('AURUM_SHELL_SESSION_NAME')) {

    define(
        'AURUM_SHELL_SESSION_NAME',
        'AURUM_SHELL_USER_SESSION'
    );
}

if (!defined('AURUM_SHELL_SESSION_TIMEOUT')) {

    define(
        'AURUM_SHELL_SESSION_TIMEOUT',
        1800
    );
}

if (!defined('AURUM_SHELL_REGENERATE_INTERVAL')) {

    define(
        'AURUM_SHELL_REGENERATE_INTERVAL',
        300
    );
}

if (!defined('AURUM_SHELL_FINGERPRINT_KEY')) {

    define(
        'AURUM_SHELL_FINGERPRINT_KEY',
        'aurum_shell_fingerprint'
    );
}

if (!defined('AURUM_SHELL_LAST_ACTIVITY_KEY')) {

    define(
        'AURUM_SHELL_LAST_ACTIVITY_KEY',
        'aurum_shell_last_activity'
    );
}

if (!defined('AURUM_SHELL_LOGIN_TIME_KEY')) {

    define(
        'AURUM_SHELL_LOGIN_TIME_KEY',
        'aurum_shell_login_time'
    );
}

if (!defined('AURUM_SHELL_REGENERATED_KEY')) {

    define(
        'AURUM_SHELL_REGENERATED_KEY',
        'aurum_shell_last_regenerated'
    );
}

/* =========================================================
START SECURE SESSION
========================================================= */

function aurumShellStartSecureSession(): void
{

    if (session_status() === PHP_SESSION_ACTIVE) {

        return;
    }

    $isSecureConnection = (

        (
            !empty($_SERVER['HTTPS'])

            &&

            $_SERVER['HTTPS'] !== 'off'
        )

        ||

        (($_SERVER['SERVER_PORT'] ?? 80) == 443)

    );

    ini_set(
        'session.use_only_cookies',
        '1'
    );

    ini_set(
        'session.use_strict_mode',
        '1'
    );

    ini_set(
        'session.cookie_httponly',
        '1'
    );

    ini_set(
        'session.cookie_secure',
        $isSecureConnection ? '1' : '0'
    );

    ini_set(
        'session.cookie_samesite',
        'Lax'
    );

    /*
    IMPORTANT FIX
    */
    ini_set(
        'session.sid_length',
        '64'
    );

    ini_set(
        'session.sid_bits_per_character',
        '6'
    );

    session_name(
        AURUM_SHELL_SESSION_NAME
    );

    session_set_cookie_params([

        'lifetime' => 0,

        'path' => '/',

        'domain' => '',

        'secure' => $isSecureConnection,

        'httponly' => true,

        'samesite' => 'Lax'

    ]);

    session_start();

    aurumShellInitializeSessionSecurity();

}

/* =========================================================
INITIALIZE SESSION SECURITY
========================================================= */

function aurumShellInitializeSessionSecurity(): void
{

    if (

        empty(
            $_SESSION[AURUM_SHELL_REGENERATED_KEY]
        )

    ) {

        session_regenerate_id(true);

        $_SESSION[AURUM_SHELL_REGENERATED_KEY] =
        time();

    }

    if (

        empty(
            $_SESSION[AURUM_SHELL_LOGIN_TIME_KEY]
        )

    ) {

        $_SESSION[AURUM_SHELL_LOGIN_TIME_KEY] =
        time();

    }

    $_SESSION[AURUM_SHELL_LAST_ACTIVITY_KEY] =

        $_SESSION[AURUM_SHELL_LAST_ACTIVITY_KEY]

        ??

        time();

    if (

        empty(
            $_SESSION[AURUM_SHELL_FINGERPRINT_KEY]
        )

    ) {

        $_SESSION[AURUM_SHELL_FINGERPRINT_KEY] =

            aurumShellGenerateFingerprint();

    }

}

/* =========================================================
GENERATE FINGERPRINT
========================================================= */

function aurumShellGenerateFingerprint(): string
{

    $userAgent =

        $_SERVER['HTTP_USER_AGENT']
        ?? 'unknown';

    $ipAddress =

        $_SERVER['REMOTE_ADDR']
        ?? '0.0.0.0';

    /*
    SUPPORT IPV4 + IPV6
    */
    $partialIp = substr(
        $ipAddress,
        0,
        20
    );

    return hash(

        'sha256',

        $userAgent .
        '|' .
        $partialIp

    );

}

/* =========================================================
VALIDATE FINGERPRINT
========================================================= */

function aurumShellValidateSessionFingerprint(): bool
{

    if (

        empty(
            $_SESSION[AURUM_SHELL_FINGERPRINT_KEY]
        )

    ) {

        return false;
    }

    $currentFingerprint =

        aurumShellGenerateFingerprint();

    return hash_equals(

        $_SESSION[AURUM_SHELL_FINGERPRINT_KEY],

        $currentFingerprint

    );

}

/* =========================================================
SESSION TIMEOUT
========================================================= */

function aurumShellEnforceSessionTimeout(): void
{

    if (

        empty(
            $_SESSION[AURUM_SHELL_LAST_ACTIVITY_KEY]
        )

    ) {

        return;
    }

    $inactiveDuration =

        time()

        -

        $_SESSION[AURUM_SHELL_LAST_ACTIVITY_KEY];

    if (

        $inactiveDuration >

        AURUM_SHELL_SESSION_TIMEOUT

    ) {

        aurumShellDestroySecureSession();

        header(
            'Location: /AURUM-CAFE/auth/login.php?session=expired'
        );

        exit;
    }

    $_SESSION[AURUM_SHELL_LAST_ACTIVITY_KEY] =
    time();

}

/* =========================================================
REGENERATE SESSION
========================================================= */

function aurumShellRegenerateSecureSession(): void
{

    $lastRegenerated =

        $_SESSION[AURUM_SHELL_REGENERATED_KEY]
        ?? 0;

    if (

        (time() - $lastRegenerated)

        <

        AURUM_SHELL_REGENERATE_INTERVAL

    ) {

        return;
    }

    session_regenerate_id(true);

    $_SESSION[AURUM_SHELL_REGENERATED_KEY] =
    time();

}

/* =========================================================
VALIDATE ACTIVE SESSION
========================================================= */

function aurumShellValidateActiveSession(): bool
{

    if (

        !aurumShellValidateSessionFingerprint()

    ) {

        aurumShellDestroySecureSession();

        return false;
    }

    aurumShellEnforceSessionTimeout();

    aurumShellRegenerateSecureSession();

    return true;

}

/* =========================================================
DESTROY SESSION
========================================================= */

function aurumShellDestroySecureSession(): void
{

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {

        $cookieParams =
        session_get_cookie_params();

        setcookie(

            session_name(),

            '',

            time() - 42000,

            $cookieParams['path'],

            $cookieParams['domain'],

            $cookieParams['secure'],

            $cookieParams['httponly']

        );

    }

    session_destroy();

    session_write_close();

}

/* =========================================================
SET AUTH USER
========================================================= */

function aurumShellSetAuthenticatedUser(
    int $userId
): void
{

    session_regenerate_id(true);

    $_SESSION['aurum_shell_user_id'] =
    $userId;

    $_SESSION[AURUM_SHELL_LOGIN_TIME_KEY] =
    time();

    $_SESSION[AURUM_SHELL_LAST_ACTIVITY_KEY] =
    time();

    $_SESSION[AURUM_SHELL_FINGERPRINT_KEY] =
    aurumShellGenerateFingerprint();

}

/* =========================================================
HAS AUTH USER
========================================================= */

function aurumShellHasAuthenticatedUser(): bool
{

    return

        isset(
            $_SESSION['aurum_shell_user_id']
        )

        &&

        !empty(
            $_SESSION['aurum_shell_user_id']
        );

}

/* =========================================================
GET AUTH USER ID
========================================================= */

function aurumShellGetAuthenticatedUserId(): ?int
{

    if (

        !aurumShellHasAuthenticatedUser()

    ) {

        return null;
    }

    return (int)

        $_SESSION['aurum_shell_user_id'];

}

/* =========================================================
SESSION HEALTH CHECK
========================================================= */

function aurumShellSessionHealthCheck(): bool
{

    if (

        session_status()

        !==

        PHP_SESSION_ACTIVE

    ) {

        return false;
    }

    return aurumShellValidateActiveSession();

}

/* =========================================================
AUTO START SESSION
========================================================= */

aurumShellStartSecureSession();