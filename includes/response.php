<?php

declare(strict_types=1);

/**
 * =========================================================
 * AURUM CAFE
 * ENTERPRISE RESPONSE MANAGEMENT SYSTEM
 * =========================================================
 *
 * FILE:
 * /includes/response.php
 *
 * PURPOSE:
 * Production-grade API response architecture
 * for Aurum Cafe backend systems.
 *
 * FEATURES:
 * - Standardized JSON responses
 * - HTTP status handling
 * - Validation responses
 * - Authentication responses
 * - AJAX-ready architecture
 * - Secure output formatting
 * =========================================================
 */

final class Response
{
    /**
     * =====================================================
     * SEND JSON RESPONSE
     * =====================================================
     */
    public static function json(
        bool $success,
        string $message = '',
        mixed $data = null,
        array $errors = [],
        int $statusCode = 200
    ): never {

        self::setHeaders($statusCode);

        $response = [

            'success'  => $success,
            'status'   => $statusCode,
            'message'  => $message,
            'data'     => $data,
            'errors'   => $errors,
            'timestamp'=> gmdate('c')
        ];

        echo json_encode(
            $response,
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES
        );

        exit;
    }

    /**
     * =====================================================
     * SUCCESS RESPONSE
     * =====================================================
     */
    public static function success(
        string $message = 'Request successful.',
        mixed $data = null,
        int $statusCode = 200
    ): never {

        self::json(
            true,
            $message,
            $data,
            [],
            $statusCode
        );
    }

    /**
     * =====================================================
     * CREATED RESPONSE
     * =====================================================
     */
    public static function created(
        string $message = 'Resource created successfully.',
        mixed $data = null
    ): never {

        self::json(
            true,
            $message,
            $data,
            [],
            201
        );
    }

    /**
     * =====================================================
     * ERROR RESPONSE
     * =====================================================
     */
    public static function error(
        string $message = 'Something went wrong.',
        array $errors = [],
        int $statusCode = 500
    ): never {

        self::json(
            false,
            $message,
            null,
            $errors,
            $statusCode
        );
    }

    /**
     * =====================================================
     * BAD REQUEST RESPONSE
     * =====================================================
     */
    public static function badRequest(
        string $message = 'Bad request.',
        array $errors = []
    ): never {

        self::error(
            $message,
            $errors,
            400
        );
    }

    /**
     * =====================================================
     * UNAUTHORIZED RESPONSE
     * =====================================================
     */
    public static function unauthorized(
        string $message = 'Unauthorized access.'
    ): never {

        self::error(
            $message,
            [],
            401
        );
    }

    /**
     * =====================================================
     * FORBIDDEN RESPONSE
     * =====================================================
     */
    public static function forbidden(
        string $message = 'Access forbidden.'
    ): never {

        self::error(
            $message,
            [],
            403
        );
    }

    /**
     * =====================================================
     * NOT FOUND RESPONSE
     * =====================================================
     */
    public static function notFound(
        string $message = 'Resource not found.'
    ): never {

        self::error(
            $message,
            [],
            404
        );
    }

    /**
     * =====================================================
     * VALIDATION ERROR RESPONSE
     * =====================================================
     */
    public static function validationError(
        string $message = 'Validation failed.',
        array $errors = []
    ): never {

        self::error(
            $message,
            $errors,
            422
        );
    }

    /**
     * =====================================================
     * TOO MANY REQUESTS RESPONSE
     * =====================================================
     */
    public static function tooManyRequests(
        string $message = 'Too many requests. Please try again later.'
    ): never {

        self::error(
            $message,
            [],
            429
        );
    }

    /**
     * =====================================================
     * SERVER ERROR RESPONSE
     * =====================================================
     */
    public static function serverError(
        string $message = 'Internal server error.'
    ): never {

        self::error(
            $message,
            [],
            500
        );
    }

    /**
     * =====================================================
     * AJAX RESPONSE DETECTION
     * =====================================================
     */
    public static function isAjaxRequest(): bool
    {

        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower(
                $_SERVER['HTTP_X_REQUESTED_WITH']
            ) === 'xmlhttprequest';
    }

    /**
     * =====================================================
     * SET SECURITY HEADERS
     * =====================================================
     */
    private static function setHeaders(
        int $statusCode
    ): void {

        if (!headers_sent()) {

            http_response_code($statusCode);

            header(
                'Content-Type: application/json; charset=UTF-8'
            );

            header(
                'X-Content-Type-Options: nosniff'
            );

            header(
                'X-Frame-Options: SAMEORIGIN'
            );

            header(
                'Referrer-Policy: no-referrer-when-downgrade'
            );

            header(
                'Cache-Control: no-store, no-cache, must-revalidate, max-age=0'
            );

            header(
                'Pragma: no-cache'
            );
        }
    }

    /**
     * =====================================================
     * SAFE EXCEPTION RESPONSE
     * =====================================================
     */
    public static function exception(
        Throwable $exception,
        bool $debug = false
    ): never {

        error_log(
            '[AURUM RESPONSE ERROR] ' .
            $exception->getMessage()
        );

        if ($debug) {

            self::error(
                $exception->getMessage(),
                [
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine()
                ],
                500
            );
        }

        self::serverError(
            'An unexpected error occurred.'
        );
    }

    /**
     * =====================================================
     * EMPTY RESPONSE
     * =====================================================
     */
    public static function noContent(): never
    {

        http_response_code(204);

        exit;
    }
}