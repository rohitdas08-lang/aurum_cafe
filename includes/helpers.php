<?php

declare(strict_types=1);

/**
 * =========================================================
 * AURUM CAFE
 * ENTERPRISE HELPER & UTILITY SYSTEM
 * =========================================================
 *
 * FILE:
 * /includes/helpers.php
 *
 * PURPOSE:
 * Production-grade reusable helper framework
 * for Aurum Cafe backend systems.
 *
 * FEATURES:
 * - Secure output escaping
 * - Redirect helpers
 * - URL generators
 * - Asset helpers
 * - Currency formatting
 * - Date formatting
 * - Flash messaging
 * - Token generators
 * - Slug generators
 * - Order ID generators
 * - Reservation code generators
 * =========================================================
 */

final class Helper
{
    /**
     * =====================================================
     * ESCAPE OUTPUT
     * =====================================================
     */
    public static function e(
        ?string $value
    ): string {

        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    }

    /**
     * =====================================================
     * GENERATE FULL URL
     * =====================================================
     */
    public static function url(
        string $path = ''
    ): string {

        $baseUrl = defined('SITE_URL')
            ? SITE_URL
            : self::detectBaseUrl();

        return rtrim($baseUrl, '/') .
            '/' .
            ltrim($path, '/');
    }

    /**
     * =====================================================
     * GENERATE ASSET URL
     * =====================================================
     */
    public static function asset(
        string $path
    ): string {

        return self::url(
            'assets/' . ltrim($path, '/')
        );
    }

    /**
     * =====================================================
     * SECURE REDIRECT
     * =====================================================
     */
    public static function redirect(
        string $path,
        int $statusCode = 302
    ): never {

        $url = filter_var(
            $path,
            FILTER_VALIDATE_URL
        )
            ? $path
            : self::url($path);

        if (!headers_sent()) {

            header(
                'Location: ' . $url,
                true,
                $statusCode
            );
        }

        exit;
    }

    /**
     * =====================================================
     * FORMAT INR CURRENCY
     * =====================================================
     */
    public static function formatCurrency(
        float|int $amount,
        string $currencySymbol = '₹'
    ): string {

        return $currencySymbol .
            number_format(
                (float) $amount,
                2
            );
    }

    /**
     * =====================================================
     * FORMAT DATE
     * =====================================================
     */
    public static function formatDate(
        string $date,
        string $format = 'd M Y'
    ): string {

        try {

            return (new DateTime($date))
                ->format($format);

        } catch (Exception) {

            return $date;
        }
    }

    /**
     * =====================================================
     * FORMAT TIME
     * =====================================================
     */
    public static function formatTime(
        string $time,
        string $format = 'h:i A'
    ): string {

        try {

            return (new DateTime($time))
                ->format($format);

        } catch (Exception) {

            return $time;
        }
    }

    /**
     * =====================================================
     * FORMAT DATETIME
     * =====================================================
     */
    public static function formatDateTime(
        string $datetime,
        string $format = 'd M Y, h:i A'
    ): string {

        try {

            return (new DateTime($datetime))
                ->format($format);

        } catch (Exception) {

            return $datetime;
        }
    }

    /**
     * =====================================================
     * TRUNCATE TEXT
     * =====================================================
     */
    public static function truncate(
        string $text,
        int $length = 100,
        string $suffix = '...'
    ): string {

        $text = trim($text);

        if (
            mb_strlen($text)
            <= $length
        ) {

            return $text;
        }

        return mb_substr(
            $text,
            0,
            $length
        ) . $suffix;
    }

    /**
     * =====================================================
     * GENERATE SLUG
     * =====================================================
     */
    public static function slug(
        string $text
    ): string {

        $text = strtolower(trim($text));

        $text = preg_replace(
            '/[^a-z0-9]+/i',
            '-',
            $text
        );

        return trim(
            (string) $text,
            '-'
        );
    }

    /**
     * =====================================================
     * ACTIVE NAVIGATION HELPER
     * =====================================================
     */
    public static function activeClass(
        string $page,
        string $class = 'active'
    ): string {

        $currentPage = basename(
            $_SERVER['PHP_SELF'] ?? ''
        );

        return $currentPage === $page
            ? $class
            : '';
    }

    /**
     * =====================================================
     * FLASH MESSAGE SETTER
     * =====================================================
     */
    public static function setFlash(
        string $key,
        string $message
    ): void {

        if (session_status() !== PHP_SESSION_ACTIVE) {

            session_start();
        }

        $_SESSION['flash'][$key] = $message;
    }

    /**
     * =====================================================
     * FLASH MESSAGE GETTER
     * =====================================================
     */
    public static function getFlash(
        string $key
    ): ?string {

        if (session_status() !== PHP_SESSION_ACTIVE) {

            session_start();
        }

        if (
            !isset($_SESSION['flash'][$key])
        ) {

            return null;
        }

        $message =
            $_SESSION['flash'][$key];

        unset(
            $_SESSION['flash'][$key]
        );

        return $message;
    }

    /**
     * =====================================================
     * GENERATE RANDOM TOKEN
     * =====================================================
     */
    public static function generateToken(
        int $length = 64
    ): string {

        return bin2hex(
            random_bytes(
                (int) ceil($length / 2)
            )
        );
    }

    /**
     * =====================================================
     * GENERATE SECURE STRING
     * =====================================================
     */
    public static function generateSecureString(
        int $length = 16
    ): string {

        $characters =
            'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

        $maxIndex =
            strlen($characters) - 1;

        $randomString = '';

        for (
            $i = 0;
            $i < $length;
            $i++
        ) {

            $randomString .=
                $characters[
                    random_int(
                        0,
                        $maxIndex
                    )
                ];
        }

        return $randomString;
    }

    /**
     * =====================================================
     * GENERATE ORDER ID
     * =====================================================
     */
    public static function generateOrderId(): string
    {

        return 'ORD-' .
            strtoupper(
                date('Ymd')
            ) .
            '-' .
            strtoupper(
                self::generateSecureString(6)
            );
    }

    /**
     * =====================================================
     * GENERATE RESERVATION CODE
     * =====================================================
     */
    public static function generateReservationCode(): string
    {

        return 'RSV-' .
            strtoupper(
                self::generateSecureString(8)
            );
    }

    /**
     * =====================================================
     * MASK EMAIL
     * =====================================================
     */
    public static function maskEmail(
        string $email
    ): string {

        if (
            !filter_var(
                $email,
                FILTER_VALIDATE_EMAIL
            )
        ) {

            return $email;
        }

        [$name, $domain] =
            explode('@', $email);

        $visible =
            substr($name, 0, 2);

        return $visible .
            str_repeat(
                '*',
                max(
                    strlen($name) - 2,
                    2
                )
            ) .
            '@' .
            $domain;
    }

    /**
     * =====================================================
     * MASK PHONE NUMBER
     * =====================================================
     */
    public static function maskPhone(
        string $phone
    ): string {

        $phone = preg_replace(
            '/\D/',
            '',
            $phone
        );

        if (
            strlen($phone) < 4
        ) {

            return $phone;
        }

        return substr($phone, 0, 2) .
            str_repeat(
                '*',
                max(
                    strlen($phone) - 4,
                    4
                )
            ) .
            substr($phone, -2);
    }

    /**
     * =====================================================
     * DETECT BASE URL
     * =====================================================
     */
    private static function detectBaseUrl(): string
    {

        $protocol =
            (!empty($_SERVER['HTTPS']) &&
            $_SERVER['HTTPS'] !== 'off')
                ? 'https://'
                : 'http://';

        $host =
            $_SERVER['HTTP_HOST']
            ?? 'localhost';

        return $protocol . $host;
    }
}