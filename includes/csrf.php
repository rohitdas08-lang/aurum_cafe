<?php

declare(strict_types=1);

/*
=========================================================
AURUM CAFE
ENTERPRISE CSRF PROTECTION SYSTEM
FILE: /includes/csrf.php
=========================================================
*/

/*
=========================================================
START SECURE SESSION
=========================================================
*/

if (session_status() === PHP_SESSION_NONE) {

    session_start();
}

/*
=========================================================
CSRF CONFIGURATION
=========================================================
*/

const AURUM_CSRF_TOKEN_LENGTH = 64;

const AURUM_CSRF_EXPIRATION = 1800;

/*
=========================================================
INITIALIZE STORAGE
=========================================================
*/

if (!isset($_SESSION['aurum_csrf_tokens'])) {

    $_SESSION['aurum_csrf_tokens'] = [];
}

/*
=========================================================
GENERATE CSRF TOKEN
=========================================================
*/

function aurumShellGenerateCSRFToken(
    string $formName = 'default'
): string {

    aurumShellCleanupExpiredCSRFTokens();

    $token =
        bin2hex(
            random_bytes(
                AURUM_CSRF_TOKEN_LENGTH
            )
        );

    $_SESSION['aurum_csrf_tokens'][$formName] = [

        'token' =>
            $token,

        'created_at' =>
            time(),

        'expires_at' =>
            time() +
            AURUM_CSRF_EXPIRATION

    ];

    return $token;
}

/*
=========================================================
VERIFY CSRF TOKEN
=========================================================
*/

function aurumShellVerifyCSRFToken(
    string $token,
    string $formName = 'default'
): bool {

    aurumShellCleanupExpiredCSRFTokens();

    if (

        empty($token) ||

        !isset(
            $_SESSION['aurum_csrf_tokens'][$formName]
        )

    ) {

        aurumShellLogCSRFViolation(
            'Missing CSRF token.',
            $formName
        );

        return false;
    }

    $storedToken =
        $_SESSION['aurum_csrf_tokens'][$formName];

    if (

        !isset($storedToken['token']) ||

        !isset($storedToken['expires_at'])

    ) {

        aurumShellLogCSRFViolation(
            'Invalid CSRF structure.',
            $formName
        );

        return false;
    }

    if (

        time() >
        (int) $storedToken['expires_at']

    ) {

        aurumShellDestroyCSRFToken(
            $formName
        );

        aurumShellLogCSRFViolation(
            'Expired CSRF token.',
            $formName
        );

        return false;
    }

    $isValid =
        hash_equals(
            (string) $storedToken['token'],
            $token
        );

    if (!$isValid) {

        aurumShellLogCSRFViolation(
            'CSRF mismatch detected.',
            $formName
        );

        return false;
    }

    return true;
}

/*
=========================================================
REGENERATE CSRF TOKEN
=========================================================
*/

function aurumShellRegenerateCSRFToken(
    string $formName = 'default'
): string {

    aurumShellDestroyCSRFToken(
        $formName
    );

    return aurumShellGenerateCSRFToken(
        $formName
    );
}

/*
=========================================================
DESTROY CSRF TOKEN
=========================================================
*/

function aurumShellDestroyCSRFToken(
    string $formName = 'default'
): void {

    if (

        isset(
            $_SESSION['aurum_csrf_tokens'][$formName]
        )

    ) {

        unset(
            $_SESSION['aurum_csrf_tokens'][$formName]
        );
    }
}

/*
=========================================================
DESTROY ALL TOKENS
=========================================================
*/

function aurumShellDestroyAllCSRFTokens(): void
{
    $_SESSION['aurum_csrf_tokens'] = [];
}

/*
=========================================================
GET TOKEN
=========================================================
*/

function aurumShellGetCSRFToken(
    string $formName = 'default'
): string {

    if (

        !isset(
            $_SESSION['aurum_csrf_tokens'][$formName]
        )

    ) {

        return aurumShellGenerateCSRFToken(
            $formName
        );
    }

    $tokenData =
        $_SESSION['aurum_csrf_tokens'][$formName];

    if (

        !isset($tokenData['expires_at']) ||

        time() >
        (int) $tokenData['expires_at']

    ) {

        return aurumShellRegenerateCSRFToken(
            $formName
        );
    }

    return (string) $tokenData['token'];
}

/*
=========================================================
CSRF INPUT FIELD
=========================================================
*/

function aurumShellCSRFInputField(
    string $formName = 'default'
): string {

    $token =
        aurumShellGetCSRFToken(
            $formName
        );

    return '
        <input
            type="hidden"
            name="csrf_token"
            value="' .
                htmlspecialchars(
                    $token,
                    ENT_QUOTES,
                    'UTF-8'
                ) .
            '"
        >
    ';
}

/*
=========================================================
REQUIRE VALID CSRF
=========================================================
*/

function aurumShellRequireValidCSRF(
    string $formName = 'default'
): void {

    $token =
        $_POST['csrf_token']
        ??
        $_SERVER['HTTP_X_CSRF_TOKEN']
        ??
        '';

    if (

        !aurumShellVerifyCSRFToken(
            (string) $token,
            $formName
        )

    ) {

        aurumShellForbiddenResponse(
            'Invalid CSRF token.'
        );
    }
}

/*
=========================================================
AJAX JSON RESPONSE
=========================================================
*/

function aurumShellCSRFJSONResponse(
    bool $success,
    string $message,
    array $data = []
): never {

    header(
        'Content-Type: application/json'
    );

    http_response_code(
        $success ? 200 : 403
    );

    echo json_encode([

        'success' =>
            $success,

        'message' =>
            $message,

        'data' =>
            $data

    ]);

    exit;
}

/*
=========================================================
FORBIDDEN RESPONSE
=========================================================
*/

function aurumShellForbiddenResponse(
    string $message =
        'Forbidden request.'
): never {

    if (

        aurumShellIsAjaxRequest()

    ) {

        aurumShellCSRFJSONResponse(
            false,
            $message
        );
    }

    http_response_code(403);

    die(
        htmlspecialchars(
            $message,
            ENT_QUOTES,
            'UTF-8'
        )
    );
}

/*
=========================================================
CHECK AJAX REQUEST
=========================================================
*/

function aurumShellIsAjaxRequest(): bool
{
    return
        isset(
            $_SERVER['HTTP_X_REQUESTED_WITH']
        ) &&

        strtolower(
            (string)
            $_SERVER['HTTP_X_REQUESTED_WITH']
        ) === 'xmlhttprequest';
}

/*
=========================================================
CLEANUP EXPIRED TOKENS
=========================================================
*/

function aurumShellCleanupExpiredCSRFTokens(): void
{
    if (

        empty(
            $_SESSION['aurum_csrf_tokens']
        )

    ) {

        return;
    }

    foreach (

        $_SESSION['aurum_csrf_tokens']
        as
        $formName => $tokenData

    ) {

        if (

            !isset(
                $tokenData['expires_at']
            ) ||

            time() >
            (int) $tokenData['expires_at']

        ) {

            unset(
                $_SESSION['aurum_csrf_tokens'][$formName]
            );
        }
    }
}

/*
=========================================================
GET AJAX TOKEN HEADER
=========================================================
*/

function aurumShellGetCSRFHeader(
    string $formName = 'default'
): array {

    return [

        'X-CSRF-TOKEN' =>
            aurumShellGetCSRFToken(
                $formName
            )

    ];
}

/*
=========================================================
SECURITY LOGGING
=========================================================
*/

function aurumShellLogCSRFViolation(
    string $message,
    string $formName = 'default'
): void {

    $logMessage =

        '[AURUM CSRF SECURITY] ' .

        'Time: ' .
        date('Y-m-d H:i:s') .

        ' | Form: ' .
        $formName .

        ' | IP: ' .
        ($_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN') .

        ' | User-Agent: ' .
        ($_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN') .

        ' | Message: ' .
        $message;

    error_log($logMessage);
}

/*
=========================================================
GET TOKEN EXPIRATION
=========================================================
*/

function aurumShellGetCSRFExpiration(
    string $formName = 'default'
): ?int {

    if (

        !isset(
            $_SESSION['aurum_csrf_tokens'][$formName]
        )

    ) {

        return null;
    }

    return
        (int)
        $_SESSION['aurum_csrf_tokens'][$formName]['expires_at'];
}

/*
=========================================================
CHECK TOKEN EXISTS
=========================================================
*/

function aurumShellCSRFTokenExists(
    string $formName = 'default'
): bool {

    return isset(
        $_SESSION['aurum_csrf_tokens'][$formName]
    );
}

/*
=========================================================
REFRESH TOKEN IF EXPIRING SOON
=========================================================
*/

function aurumShellRefreshCSRFTokenIfNeeded(
    string $formName = 'default',
    int $threshold = 300
): string {

    $expiration =
        aurumShellGetCSRFExpiration(
            $formName
        );

    if (

        $expiration === null ||

        (
            $expiration - time()
        ) < $threshold

    ) {

        return aurumShellRegenerateCSRFToken(
            $formName
        );
    }

    return aurumShellGetCSRFToken(
        $formName
    );
}