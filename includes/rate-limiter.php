<?php

declare(strict_types=1);

/**
 * =========================================================
 * AURUM CAFE
 * ENTERPRISE RATE LIMITER SYSTEM
 * =========================================================
 *
 * FILE:
 * /includes/rate-limiter.php
 *
 * PURPOSE:
 * Production-grade rate limiting and
 * abuse protection architecture.
 *
 * FEATURES:
 * - Brute-force protection
 * - OTP cooldown system
 * - Login throttling
 * - API rate limiting
 * - Request tracking
 * - Retry-after support
 * - Temporary lockouts
 * =========================================================
 */

final class RateLimiter
{
    /**
     * =====================================================
     * STORAGE DIRECTORY
     * =====================================================
     */
    private const STORAGE_PATH =
        __DIR__ . '/../storage/rate-limits/';

    /**
     * =====================================================
     * DEFAULT LIMITS
     * =====================================================
     */
    private const DEFAULT_LIMIT = 5;

    private const DEFAULT_WINDOW = 900;

    private const DEFAULT_LOCKOUT = 900;

    /**
     * =====================================================
     * CHECK RATE LIMIT
     * =====================================================
     */
    public static function attempt(
        string $key,
        int $maxAttempts = self::DEFAULT_LIMIT,
        int $windowSeconds = self::DEFAULT_WINDOW,
        int $lockoutSeconds = self::DEFAULT_LOCKOUT
    ): bool {

        self::ensureStorageExists();

        $identifier =
            self::buildIdentifier($key);

        $file =
            self::getStorageFile($identifier);

        $currentTime = time();

        $data = self::readData($file);

        /*
        ======================================================
        REMOVE EXPIRED ATTEMPTS
        ======================================================
        */

        $attempts = array_filter(

            $data['attempts'] ?? [],

            static function ($timestamp) use (
                $currentTime,
                $windowSeconds
            ) {

                return (
                    $timestamp >
                    ($currentTime - $windowSeconds)
                );
            }
        );

        /*
        ======================================================
        CHECK LOCKOUT
        ======================================================
        */

        if (
            isset($data['locked_until']) &&
            $data['locked_until'] > $currentTime
        ) {

            return false;
        }

        /*
        ======================================================
        ADD CURRENT ATTEMPT
        ======================================================
        */

        $attempts[] = $currentTime;

        /*
        ======================================================
        APPLY LOCKOUT
        ======================================================
        */

        if (
            count($attempts) > $maxAttempts
        ) {

            $data['locked_until'] =
                $currentTime + $lockoutSeconds;

            $data['attempts'] =
                $attempts;

            self::writeData(
                $file,
                $data
            );

            return false;
        }

        /*
        ======================================================
        SAVE ATTEMPTS
        ======================================================
        */

        $data['attempts'] =
            $attempts;

        self::writeData(
            $file,
            $data
        );

        return true;
    }

    /**
     * =====================================================
     * RESET ATTEMPTS
     * =====================================================
     */
    public static function reset(
        string $key
    ): void {

        $identifier =
            self::buildIdentifier($key);

        $file =
            self::getStorageFile($identifier);

        if (file_exists($file)) {

            unlink($file);
        }
    }

    /**
     * =====================================================
     * GET REMAINING ATTEMPTS
     * =====================================================
     */
    public static function remainingAttempts(
        string $key,
        int $maxAttempts = self::DEFAULT_LIMIT,
        int $windowSeconds = self::DEFAULT_WINDOW
    ): int {

        $identifier =
            self::buildIdentifier($key);

        $file =
            self::getStorageFile($identifier);

        $data =
            self::readData($file);

        $currentTime = time();

        $attempts = array_filter(

            $data['attempts'] ?? [],

            static function ($timestamp) use (
                $currentTime,
                $windowSeconds
            ) {

                return (
                    $timestamp >
                    ($currentTime - $windowSeconds)
                );
            }
        );

        return max(
            0,
            $maxAttempts - count($attempts)
        );
    }

    /**
     * =====================================================
     * GET RETRY AFTER TIME
     * =====================================================
     */
    public static function retryAfter(
        string $key
    ): int {

        $identifier =
            self::buildIdentifier($key);

        $file =
            self::getStorageFile($identifier);

        $data =
            self::readData($file);

        $lockedUntil =
            $data['locked_until'] ?? 0;

        return max(
            0,
            $lockedUntil - time()
        );
    }

    /**
     * =====================================================
     * CHECK IF LOCKED
     * =====================================================
     */
    public static function isLocked(
        string $key
    ): bool {

        return self::retryAfter($key) > 0;
    }

    /**
     * =====================================================
     * OTP COOLDOWN CHECK
     * =====================================================
     */
    public static function otpCooldown(
        string $key,
        int $cooldownSeconds = 30
    ): bool {

        self::ensureStorageExists();

        $identifier =
            self::buildIdentifier(
                'otp_' . $key
            );

        $file =
            self::getStorageFile($identifier);

        $data =
            self::readData($file);

        $currentTime = time();

        $lastRequest =
            $data['last_request'] ?? 0;

        if (
            ($currentTime - $lastRequest)
            < $cooldownSeconds
        ) {

            return false;
        }

        $data['last_request'] =
            $currentTime;

        self::writeData(
            $file,
            $data
        );

        return true;
    }

    /**
     * =====================================================
     * OTP COOLDOWN REMAINING
     * =====================================================
     */
    public static function otpCooldownRemaining(
        string $key,
        int $cooldownSeconds = 30
    ): int {

        $identifier =
            self::buildIdentifier(
                'otp_' . $key
            );

        $file =
            self::getStorageFile($identifier);

        $data =
            self::readData($file);

        $lastRequest =
            $data['last_request'] ?? 0;

        $remaining =
            $cooldownSeconds -
            (time() - $lastRequest);

        return max(0, $remaining);
    }

    /**
     * =====================================================
     * API REQUEST LIMITER
     * =====================================================
     */
    public static function apiLimit(
        string $endpoint,
        int $maxRequests = 60,
        int $windowSeconds = 60
    ): bool {

        return self::attempt(

            'api_' . $endpoint,

            $maxRequests,

            $windowSeconds,

            $windowSeconds
        );
    }

    /**
     * =====================================================
     * LOGIN ATTEMPT LIMITER
     * =====================================================
     */
    public static function loginLimit(
        string $identifier
    ): bool {

        return self::attempt(

            'login_' . $identifier,

            5,

            900,

            900
        );
    }

    /**
     * =====================================================
     * PASSWORD RESET LIMITER
     * =====================================================
     */
    public static function passwordResetLimit(
        string $identifier
    ): bool {

        return self::attempt(

            'password_reset_' . $identifier,

            3,

            3600,

            3600
        );
    }

    /**
     * =====================================================
     * BUILD UNIQUE IDENTIFIER
     * =====================================================
     */
    private static function buildIdentifier(
        string $key
    ): string {

        $ip =
            self::getClientIP();

        $session =
            session_id();

        return hash(

            'sha256',

            $key .
            '|' .
            $ip .
            '|' .
            $session
        );
    }

    /**
     * =====================================================
     * GET STORAGE FILE
     * =====================================================
     */
    private static function getStorageFile(
        string $identifier
    ): string {

        return self::STORAGE_PATH .
            $identifier .
            '.json';
    }

    /**
     * =====================================================
     * READ STORAGE DATA
     * =====================================================
     */
    private static function readData(
        string $file
    ): array {

        if (!file_exists($file)) {

            return [];
        }

        $contents =
            file_get_contents($file);

        if ($contents === false) {

            return [];
        }

        $decoded =
            json_decode(
                $contents,
                true
            );

        return is_array($decoded)
            ? $decoded
            : [];
    }

    /**
     * =====================================================
     * WRITE STORAGE DATA
     * =====================================================
     */
    private static function writeData(
        string $file,
        array $data
    ): void {

        file_put_contents(

            $file,

            json_encode(
                $data,
                JSON_PRETTY_PRINT
            ),

            LOCK_EX
        );
    }

    /**
     * =====================================================
     * ENSURE STORAGE DIRECTORY EXISTS
     * =====================================================
     */
    private static function ensureStorageExists(): void
    {

        if (
            !is_dir(self::STORAGE_PATH)
        ) {

            mkdir(

                self::STORAGE_PATH,

                0755,

                true
            );
        }
    }

    /**
     * =====================================================
     * GET CLIENT IP ADDRESS
     * =====================================================
     */
    private static function getClientIP(): string
    {

        $keys = [

            'HTTP_CF_CONNECTING_IP',
            'HTTP_X_FORWARDED_FOR',
            'REMOTE_ADDR'
        ];

        foreach ($keys as $key) {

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
}