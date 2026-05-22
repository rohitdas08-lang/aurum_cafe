<?php

declare(strict_types=1);

/**
 * =========================================================
 * AURUM CAFE
 * ENTERPRISE USER LOGOUT SYSTEM
 * =========================================================
 *
 * FILE:
 * /auth/logout.php
 *
 * PURPOSE:
 * Securely logout authenticated users
 * and destroy all active authentication
 * sessions and cookies.
 * =========================================================
 */

/* =========================================================
LOAD CORE FILES
========================================================= */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/user-functions.php';
require_once __DIR__ . '/../includes/user-session.php';
require_once __DIR__ . '/../includes/user-auth.php';
require_once __DIR__ . '/../includes/user-security.php';

/* =========================================================
START SECURE SESSION
========================================================= */

if (function_exists('startSecureSession')) {

    startSecureSession();
}

try {

    /* =====================================================
    STORE USER DATA BEFORE LOGOUT
    ===================================================== */

    $loggedInUserId = $_SESSION['user_id'] ?? null;

    /* =====================================================
    INVALIDATE REMEMBER TOKENS
    ===================================================== */

    if (
        $loggedInUserId &&
        isset($pdo)
    ) {

        try {

            $deleteRememberQuery = "
                DELETE FROM remember_tokens
                WHERE user_id = :user_id
            ";

            $deleteRememberStatement =
                $pdo->prepare(
                    $deleteRememberQuery
                );

            $deleteRememberStatement->execute([

                ':user_id' => $loggedInUserId
            ]);

        } catch (PDOException $exception) {

            error_log(
                'Remember Token Cleanup Error: ' .
                $exception->getMessage()
            );
        }
    }

    /* =====================================================
    CLEAR AUTHENTICATION COOKIES
    ===================================================== */

    $cookieOptions = [

        'expires'  => time() - 3600,
        'path'     => '/',
        'domain'   => '',
        'secure'   => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax'
    ];

    /* =====================================================
    SESSION COOKIE
    ===================================================== */

    if (ini_get('session.use_cookies')) {

        $sessionParams =
            session_get_cookie_params();

        setcookie(

            session_name(),

            '',

            [

                'expires'  => time() - 42000,
                'path'     => $sessionParams['path'],
                'domain'   => $sessionParams['domain'],
                'secure'   => $sessionParams['secure'],
                'httponly' => $sessionParams['httponly'],
                'samesite' => 'Lax'
            ]
        );
    }

    /* =====================================================
    REMEMBER LOGIN COOKIE
    ===================================================== */

    if (isset($_COOKIE['aurum_remember_token'])) {

        setcookie(
            'aurum_remember_token',
            '',
            $cookieOptions
        );
    }

    /* =====================================================
    TEMP AUTH COOKIES
    ===================================================== */

    if (isset($_COOKIE['aurum_auth'])) {

        setcookie(
            'aurum_auth',
            '',
            $cookieOptions
        );
    }

    /* =====================================================
    CLEAR SESSION VARIABLES
    ===================================================== */

    $_SESSION = [];

    /* =====================================================
    DESTROY SESSION
    ===================================================== */

    if (session_status() === PHP_SESSION_ACTIVE) {

        session_unset();

        session_destroy();
    }

    /* =====================================================
    RESTART CLEAN SESSION
    ===================================================== */

    session_start();

    session_regenerate_id(true);

    /* =====================================================
    SUCCESS FLASH MESSAGE
    ===================================================== */

    $_SESSION['flash_message'] = [

        'type'    => 'success',

        'message' =>
            'You have been logged out successfully.'
    ];

    /* =====================================================
    OPTIONAL:
    CART CLEANUP SUPPORT
    ===================================================== */

    /*
    Future support for:
    - cart synchronization
    - guest cart restore
    - multi-device logout
    - login history
    - activity logs
    */

    /* =====================================================
    SAFE REDIRECT
    ===================================================== */

    header(
        'Location: ../index.php'
    );

    exit;

} catch (Exception $exception) {

    error_log(
        'Logout System Error: ' .
        $exception->getMessage()
    );

    /* =====================================================
    FAILSAFE REDIRECT
    ===================================================== */

    header(
        'Location: ../index.php'
    );

    exit;
}

?>