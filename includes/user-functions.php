<?php

declare(strict_types=1);

/* =========================================================
AURUM CAFE
ENTERPRISE USER HELPER FRAMEWORK
FILE: /includes/user-functions.php
========================================================= */

/* =========================================================
SANITIZE INPUT
========================================================= */
function aurumShellSanitizeInput(
    string $input
): string {

    $input = trim($input);

    $input = str_replace(
        "\0",
        '',
        $input
    );

    return htmlspecialchars(

        $input,

        ENT_QUOTES | ENT_SUBSTITUTE,

        'UTF-8'

    );

}

/* =========================================================
ESCAPE OUTPUT
========================================================= */
function aurumShellEscape(
    ?string $value
): string {

    return htmlspecialchars(

        $value ?? '',

        ENT_QUOTES | ENT_SUBSTITUTE,

        'UTF-8'

    );

}

/* =========================================================
VALIDATE EMAIL
========================================================= */
function aurumShellValidateEmail(
    string $email
): bool {

    $email = trim($email);

    if (empty($email)) {

        return false;
    }

    return filter_var(

        $email,

        FILTER_VALIDATE_EMAIL

    ) !== false;

}

/* =========================================================
VALIDATE PHONE NUMBER
========================================================= */
function aurumShellValidatePhoneNumber(
    string $phone
): bool {

    $phone = preg_replace(

        '/[^0-9+]/',

        '',

        $phone

    );

    if (

        preg_match(

            '/^(?:\+91|91)?[6-9][0-9]{9}$/',

            $phone

        )

    ) {

        return true;
    }

    if (

        preg_match(

            '/^\+?[1-9][0-9]{7,14}$/',

            $phone

        )

    ) {

        return true;
    }

    return false;

}

/* =========================================================
FORMAT PHONE NUMBER
========================================================= */
function aurumShellFormatPhoneNumber(
    string $phone
): string {

    return preg_replace(

        '/[^0-9+]/',

        '',

        $phone

    );

}

/* =========================================================
GENERATE OTP
========================================================= */
function aurumShellGenerateOTP(
    int $length = 6
): string {

    if ($length < 4) {

        $length = 4;
    }

    if ($length > 8) {

        $length = 8;
    }

    $min = 10 ** ($length - 1);

    $max = (10 ** $length) - 1;

    return (string) random_int(
        $min,
        $max
    );

}

/* =========================================================
GENERATE SECURE TOKEN
========================================================= */
function aurumShellGenerateSecureToken(
    int $length = 64
): string {

    if ($length % 2 !== 0) {

        $length++;
    }

    return bin2hex(

        random_bytes(
            (int) ($length / 2)
        )

    );

}

/* =========================================================
SAFE REDIRECT
========================================================= */
function aurumShellRedirect(
    string $path
): void {

    if (

        preg_match(
            '/^https?:\/\//i',
            $path
        )

    ) {

        $path = '/';
    }

    $path = filter_var(

        $path,

        FILTER_SANITIZE_URL

    );

    header(
        'Location: ' . $path
    );

    exit;

}

/* =========================================================
FLASH MESSAGE
========================================================= */
function aurumShellSetFlashMessage(

    string $type,

    string $message

): void {

    $allowedTypes = [

        'success',
        'error',
        'warning',
        'info'

    ];

    if (

        !in_array(
            $type,
            $allowedTypes,
            true
        )

    ) {

        $type = 'info';
    }

    $_SESSION['aurum_shell_flash_message'] = [

        'type' => $type,

        'message' => aurumShellSanitizeInput(
            $message
        )

    ];

}

/* =========================================================
GET FLASH MESSAGE
========================================================= */
function aurumShellGetFlashMessage(): ?array
{

    if (

        empty(
            $_SESSION['aurum_shell_flash_message']
        )

    ) {

        return null;
    }

    $flashMessage =

        $_SESSION['aurum_shell_flash_message'];

    unset(
        $_SESSION['aurum_shell_flash_message']
    );

    return $flashMessage;

}

/* =========================================================
JSON RESPONSE
========================================================= */
function aurumShellJsonResponse(

    bool $success,

    string $message,

    array $data = [],

    int $statusCode = 200

): void {

    http_response_code($statusCode);

    header(
        'Content-Type: application/json'
    );

    echo json_encode([

        'success' => $success,

        'message' => $message,

        'data' => $data,

        'timestamp' => time()

    ], JSON_UNESCAPED_UNICODE);

    exit;

}

/* =========================================================
AJAX REQUEST CHECK
========================================================= */
function aurumShellIsAjaxRequest(): bool
{

    return

        !empty(
            $_SERVER['HTTP_X_REQUESTED_WITH']
        )

        &&

        strtolower(
            $_SERVER['HTTP_X_REQUESTED_WITH']
        ) === 'xmlhttprequest';

}

/* =========================================================
FORMAT USER NAME
========================================================= */
function aurumShellFormatUserName(
    string $name
): string {

    $name = preg_replace(

        '/\s+/',

        ' ',

        trim($name)

    );

    return mb_convert_case(

        $name,

        MB_CASE_TITLE,

        'UTF-8'

    );

}

/* =========================================================
MASK EMAIL
========================================================= */
function aurumShellMaskEmail(
    string $email
): string {

    if (

        !aurumShellValidateEmail($email)

    ) {

        return '';
    }

    [$username, $domain] =

    explode('@', $email);

    $visiblePart =

        substr($username, 0, 2);

    $maskedPart =

        str_repeat(

            '*',

            max(
                strlen($username) - 2,
                2
            )

        );

    return

        $visiblePart .

        $maskedPart .

        '@' .

        $domain;

}

/* =========================================================
MASK PHONE
========================================================= */
function aurumShellMaskPhone(
    string $phone
): string {

    $phone = preg_replace(

        '/[^0-9]/',

        '',

        $phone

    );

    if (strlen($phone) < 6) {

        return $phone;
    }

    return

        substr($phone, 0, 2)

        .

        str_repeat(
            '*',
            strlen($phone) - 4
        )

        .

        substr($phone, -2);

}

/* =========================================================
PASSWORD HASH
========================================================= */
function aurumShellHashPassword(
    string $password
): string {

    return password_hash(

        $password,

        PASSWORD_BCRYPT

    );

}

/* =========================================================
VERIFY PASSWORD
========================================================= */
function aurumShellVerifyPassword(

    string $password,

    string $hash

): bool {

    return password_verify(
        $password,
        $hash
    );

}

/* =========================================================
PASSWORD STRENGTH
========================================================= */
function aurumShellValidatePasswordStrength(
    string $password
): bool {

    if (strlen($password) < 8) {

        return false;
    }

    if (

        !preg_match(
            '/[A-Z]/',
            $password
        )

    ) {

        return false;
    }

    if (

        !preg_match(
            '/[a-z]/',
            $password
        )

    ) {

        return false;
    }

    if (

        !preg_match(
            '/[0-9]/',
            $password
        )

    ) {

        return false;
    }

    return true;

}

/* =========================================================
CSRF TOKEN
========================================================= */
function aurumShellGenerateCSRFToken(): string
{

    if (

        empty(
            $_SESSION['aurum_shell_csrf_token']
        )

    ) {

        $_SESSION['aurum_shell_csrf_token'] =

            aurumShellGenerateSecureToken(64);

    }

    return $_SESSION['aurum_shell_csrf_token'];

}

/* =========================================================
VERIFY CSRF TOKEN
========================================================= */
function aurumShellVerifyCSRFToken(
    string $token
): bool {

    return

        !empty(
            $_SESSION['aurum_shell_csrf_token']
        )

        &&

        hash_equals(

            $_SESSION['aurum_shell_csrf_token'],

            $token

        );

}

/* =========================================================
CLIENT IP
========================================================= */
function aurumShellGetClientIP(): string
{

    $headers = [

        'HTTP_CLIENT_IP',

        'HTTP_X_FORWARDED_FOR',

        'REMOTE_ADDR'

    ];

    foreach ($headers as $header) {

        if (!empty($_SERVER[$header])) {

            return explode(
                ',',
                $_SERVER[$header]
            )[0];
        }

    }

    return '0.0.0.0';

}

/* =========================================================
USER AGENT
========================================================= */
function aurumShellGetUserAgent(): string
{

    return substr(

        $_SERVER['HTTP_USER_AGENT']
        ?? 'unknown',

        0,

        500

    );

}

/* =========================================================
POST REQUEST CHECK
========================================================= */
function aurumShellIsPostRequest(): bool
{

    return

        ($_SERVER['REQUEST_METHOD'] ?? '')

        ===

        'POST';

}

/* =========================================================
CHECK FILLED VALUE
========================================================= */
function aurumShellIsFilled(
    ?string $value
): bool {

    return

        isset($value)

        &&

        trim($value) !== '';

}

/* =========================================================
API SUCCESS
========================================================= */
function aurumShellApiSuccess(

    string $message,

    array $data = []

): void {

    aurumShellJsonResponse(

        true,

        $message,

        $data,

        200

    );

}

/* =========================================================
API ERROR
========================================================= */
function aurumShellApiError(

    string $message,

    int $statusCode = 400

): void {

    aurumShellJsonResponse(

        false,

        $message,

        [],

        $statusCode

    );

}