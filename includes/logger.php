<?php

declare(strict_types=1);

/**
 * =========================================================
 * AURUM CAFE
 * ENTERPRISE LOGGER SYSTEM
 * =========================================================
 *
 * FILE:
 * /includes/logger.php
 *
 * PURPOSE:
 * Production-grade logging & monitoring engine
 * for Aurum Cafe backend systems.
 *
 * FEATURES:
 * - Authentication logging
 * - Security logging
 * - API logging
 * - Error logging
 * - Activity tracking
 * - Daily log files
 * - Database logging support
 * =========================================================
 */

final class Logger
{
    /**
     * =====================================================
     * LOG DIRECTORY
     * =====================================================
     */
    private const LOG_DIRECTORY = __DIR__ . '/../storage/logs/';

    /**
     * =====================================================
     * LOG LEVELS
     * =====================================================
     */
    public const INFO = 'INFO';

    public const WARNING = 'WARNING';

    public const ERROR = 'ERROR';

    public const SECURITY = 'SECURITY';

    public const AUTH = 'AUTH';

    public const API = 'API';

    /**
     * =====================================================
     * WRITE GENERIC LOG
     * =====================================================
     */
    public static function write(
        string $level,
        string $message,
        array $context = [],
        string $channel = 'application'
    ): void {

        try {

            self::ensureLogDirectoryExists();

            $sanitizedContext =
                self::sanitizeContext($context);

            $logData = [

                'timestamp'   => gmdate('Y-m-d H:i:s'),

                'level'       => strtoupper($level),

                'channel'     => $channel,

                'message'     => $message,

                'ip_address'  => self::getIPAddress(),

                'request_uri' => $_SERVER['REQUEST_URI']
                    ?? 'CLI',

                'method'      => $_SERVER['REQUEST_METHOD']
                    ?? 'CLI',

                'user_agent'  => $_SERVER['HTTP_USER_AGENT']
                    ?? 'Unknown',

                'user_id'     => $_SESSION['user_id']
                    ?? null,

                'session_id'  => session_id(),

                'context'     => $sanitizedContext
            ];

            $logFile =
                self::LOG_DIRECTORY .
                date('Y-m-d') .
                '.log';

            $formattedLog =
                self::formatLog($logData);

            file_put_contents(

                $logFile,

                $formattedLog,

                FILE_APPEND | LOCK_EX
            );

        } catch (Throwable $exception) {

            error_log(
                '[LOGGER FAILURE] ' .
                $exception->getMessage()
            );
        }
    }

    /**
     * =====================================================
     * INFO LOG
     * =====================================================
     */
    public static function info(
        string $message,
        array $context = [],
        string $channel = 'application'
    ): void {

        self::write(
            self::INFO,
            $message,
            $context,
            $channel
        );
    }

    /**
     * =====================================================
     * WARNING LOG
     * =====================================================
     */
    public static function warning(
        string $message,
        array $context = [],
        string $channel = 'application'
    ): void {

        self::write(
            self::WARNING,
            $message,
            $context,
            $channel
        );
    }

    /**
     * =====================================================
     * ERROR LOG
     * =====================================================
     */
    public static function error(
        string $message,
        array $context = [],
        string $channel = 'application'
    ): void {

        self::write(
            self::ERROR,
            $message,
            $context,
            $channel
        );
    }

    /**
     * =====================================================
     * SECURITY LOG
     * =====================================================
     */
    public static function security(
        string $message,
        array $context = []
    ): void {

        self::write(
            self::SECURITY,
            $message,
            $context,
            'security'
        );
    }

    /**
     * =====================================================
     * AUTH LOG
     * =====================================================
     */
    public static function auth(
        string $message,
        array $context = []
    ): void {

        self::write(
            self::AUTH,
            $message,
            $context,
            'authentication'
        );
    }

    /**
     * =====================================================
     * API LOG
     * =====================================================
     */
    public static function api(
        string $message,
        array $context = []
    ): void {

        self::write(
            self::API,
            $message,
            $context,
            'api'
        );
    }

    /**
     * =====================================================
     * EXCEPTION LOGGER
     * =====================================================
     */
    public static function exception(
        Throwable $exception,
        array $context = [],
        string $channel = 'exceptions'
    ): void {

        $context['exception'] = [

            'message' => $exception->getMessage(),

            'file'    => $exception->getFile(),

            'line'    => $exception->getLine(),

            'code'    => $exception->getCode()
        ];

        self::write(

            self::ERROR,

            'Unhandled exception occurred.',

            $context,

            $channel
        );
    }

    /**
     * =====================================================
     * LOGIN FAILURE LOGGER
     * =====================================================
     */
    public static function failedLogin(
        string $identifier
    ): void {

        self::security(

            'Failed login attempt.',

            [
                'identifier' =>
                    self::maskSensitiveValue(
                        $identifier
                    )
            ]
        );
    }

    /**
     * =====================================================
     * OTP EVENT LOGGER
     * =====================================================
     */
    public static function otp(
        string $message,
        array $context = []
    ): void {

        unset($context['otp']);

        unset($context['otp_code']);

        self::write(

            self::SECURITY,

            $message,

            $context,

            'otp'
        );
    }

    /**
     * =====================================================
     * CREATE LOG DIRECTORY
     * =====================================================
     */
    private static function ensureLogDirectoryExists(): void
    {

        if (
            !is_dir(self::LOG_DIRECTORY)
        ) {

            mkdir(

                self::LOG_DIRECTORY,

                0755,

                true
            );
        }
    }

    /**
     * =====================================================
     * FORMAT LOG ENTRY
     * =====================================================
     */
    private static function formatLog(
        array $data
    ): string {

        return json_encode(

            $data,

            JSON_UNESCAPED_SLASHES |
            JSON_UNESCAPED_UNICODE

        ) . PHP_EOL;
    }

    /**
     * =====================================================
     * SANITIZE CONTEXT
     * =====================================================
     */
    private static function sanitizeContext(
        array $context
    ): array {

        $sensitiveKeys = [

            'password',
            'confirm_password',
            'token',
            'reset_token',
            'otp',
            'otp_code',
            'secret',
            'authorization',
            'cookie',
            'session'
        ];

        foreach (
            $context as $key => $value
        ) {

            if (
                in_array(
                    strtolower($key),
                    $sensitiveKeys,
                    true
                )
            ) {

                $context[$key] =
                    '[PROTECTED]';

                continue;
            }

            if (is_string($value)) {

                $context[$key] =
                    strip_tags($value);
            }
        }

        return $context;
    }

    /**
     * =====================================================
     * GET CLIENT IP ADDRESS
     * =====================================================
     */
    private static function getIPAddress(): string
    {

        $ipKeys = [

            'HTTP_CF_CONNECTING_IP',
            'HTTP_X_FORWARDED_FOR',
            'REMOTE_ADDR'
        ];

        foreach ($ipKeys as $key) {

            if (
                !empty($_SERVER[$key])
            ) {

                $ip = explode(
                    ',',
                    $_SERVER[$key]
                )[0];

                return trim($ip);
            }
        }

        return '0.0.0.0';
    }

    /**
     * =====================================================
     * MASK SENSITIVE VALUES
     * =====================================================
     */
    private static function maskSensitiveValue(
        string $value
    ): string {

        $length = strlen($value);

        if ($length <= 4) {

            return '****';
        }

        return substr($value, 0, 2) .
            str_repeat(
                '*',
                $length - 4
            ) .
            substr($value, -2);
    }
}