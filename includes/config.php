<?php

declare(strict_types=1);

/**
 * =========================================================
 * AURUM CAFE
 * PRODUCTION CONFIGURATION SYSTEM
 * FILE: /includes/config.php
 * =========================================================
 */

/* =========================================================
OUTPUT BUFFER
========================================================= */

if (!ob_get_level()) {

    ob_start();
}

/* =========================================================
ERROR REPORTING
========================================================= */

define('ENVIRONMENT', 'development');

if (ENVIRONMENT === 'development') {

    ini_set('display_errors', '1');

    ini_set('display_startup_errors', '1');

    error_reporting(E_ALL);

} else {

    ini_set('display_errors', '0');

    ini_set('log_errors', '1');

    error_reporting(0);
}

/* =========================================================
SECURITY HEADERS
========================================================= */

if (!headers_sent()) {

    header('X-Content-Type-Options: nosniff');

    header('X-Frame-Options: SAMEORIGIN');

    header('Referrer-Policy: strict-origin-when-cross-origin');

    header('X-XSS-Protection: 1; mode=block');
}

/* =========================================================
SITE CONFIGURATION
========================================================= */

if (!defined('SITE_NAME')) {

    define(
        'SITE_NAME',
        'Aurum Cafe'
    );
}

if (!defined('SITE_URL')) {

    define(
        'SITE_URL',
        'http://localhost/AURUM-CAFE'
    );
}

/* =========================================================
DATABASE CONFIGURATION
========================================================= */

if (!defined('DB_HOST')) {

    define('DB_HOST', '127.0.0.1');
}

if (!defined('DB_NAME')) {

    define('DB_NAME', 'aurum_cafe');
}

if (!defined('DB_USER')) {

    define('DB_USER', 'root');
}

if (!defined('DB_PASS')) {

    define('DB_PASS', '');
}

/* =========================================================
PDO CONNECTION
========================================================= */

$pdo = null;

try {

    $pdo = new PDO(

        'mysql:host=' .
        DB_HOST .
        ';dbname=' .
        DB_NAME .
        ';charset=utf8mb4',

        DB_USER,

        DB_PASS,

        [

            PDO::ATTR_ERRMODE =>
                PDO::ERRMODE_EXCEPTION,

            PDO::ATTR_DEFAULT_FETCH_MODE =>
                PDO::FETCH_ASSOC,

            PDO::ATTR_EMULATE_PREPARES =>
                false

        ]

    );

} catch (PDOException $exception) {

    die(

        'Database Connection Failed: ' .

        htmlspecialchars(
            $exception->getMessage(),
            ENT_QUOTES,
            'UTF-8'
        )

    );
}

/* =========================================================
MYSQLI CONNECTION
LEGACY SUPPORT
========================================================= */

function getDBConnection(): mysqli
{
    static $connection = null;

    if ($connection instanceof mysqli) {

        return $connection;
    }

    $connection = mysqli_connect(

        DB_HOST,

        DB_USER,

        DB_PASS,

        DB_NAME

    );

    if (!$connection) {

        die(

            'MySQLi Connection Failed: ' .

            htmlspecialchars(
                mysqli_connect_error(),
                ENT_QUOTES,
                'UTF-8'
            )

        );
    }

    mysqli_set_charset(
        $connection,
        'utf8mb4'
    );

    return $connection;
}

/* =========================================================
SAFE FETCH ALL
========================================================= */

function fetchAll(
    string $query
): array {

    $connection =
        getDBConnection();

    $result =
        mysqli_query(
            $connection,
            $query
        );

    if (!$result) {

        return [];
    }

    return mysqli_fetch_all(
        $result,
        MYSQLI_ASSOC
    );
}

/* =========================================================
SAFE QUERY EXECUTION
========================================================= */

function executeQuery(
    string $query
): mysqli_result|bool {

    $connection =
        getDBConnection();

    return mysqli_query(
        $connection,
        $query
    );
}

/* =========================================================
INPUT SANITIZER
========================================================= */

if (!function_exists('cleanInput')) {

    function cleanInput(
        string $data
    ): string {

        $connection =
            getDBConnection();

        return htmlspecialchars(

            mysqli_real_escape_string(

                $connection,

                trim($data)

            ),

            ENT_QUOTES,

            'UTF-8'

        );
    }
}

/* =========================================================
SMTP CONFIGURATION
IMPORTANT:
USE YOUR REAL GMAIL + APP PASSWORD
========================================================= */

if (!defined('SMTP_HOST')) {

    define(
        'SMTP_HOST',
        'smtp.gmail.com'
    );
}

if (!defined('SMTP_PORT')) {

    define(
        'SMTP_PORT',
        587
    );
}

if (!defined('SMTP_USERNAME')) {

    /*
    IMPORTANT:
    REPLACE WITH YOUR REAL EMAIL
    */

    define(
        'SMTP_USERNAME',
        'roshniroshnidas84@gmail.com'
    );
}

if (!defined('SMTP_PASSWORD')) {

    /*
    IMPORTANT:
    USE GOOGLE APP PASSWORD
    NOT NORMAL GMAIL PASSWORD
    */

    define(
        'SMTP_PASSWORD',
        'ksnajhmgspdlztnr'
    );
}

if (!defined('SMTP_ENCRYPTION')) {

    define(
        'SMTP_ENCRYPTION',
        'tls'
    );
}

if (!defined('MAIL_FROM_ADDRESS')) {

    define(
        'roshniroshnidas84@gmail.com',
        SMTP_USERNAME
    );
}

if (!defined('MAIL_FROM_NAME')) {

    define(
        'MAIL_FROM_NAME',
        'AurumCafeLogin'
    );
}

/* =========================================================
TIMEZONE
========================================================= */

date_default_timezone_set(
    'Asia/Kolkata'
);

/* =========================================================
SESSION CONFIGURATION
========================================================= */

if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([

        'lifetime' => 0,

        'path' => '/',

        'secure' => false,

        'httponly' => true,

        'samesite' => 'Lax'

    ]);

    session_start();
}

/* =========================================================
CSRF TOKEN
========================================================= */

if (empty($_SESSION['csrf_token'])) {

    $_SESSION['csrf_token'] =

        bin2hex(
            random_bytes(32)
        );
}

/* =========================================================
APP HELPERS
========================================================= */

if (!function_exists('redirect')) {

    function redirect(
        string $path
    ): void {

        header(
            'Location: ' . $path
        );

        exit;
    }
}

if (!function_exists('isPostRequest')) {

    function isPostRequest(): bool
    {
        return
            $_SERVER['REQUEST_METHOD']
            === 'POST';
    }
}

if (!function_exists('jsonResponse')) {

    function jsonResponse(
        array $data,
        int $status = 200
    ): never {

        http_response_code($status);

        header(
            'Content-Type: application/json'
        );

        echo json_encode(
            $data,
            JSON_UNESCAPED_UNICODE
        );

        exit;
    }
}