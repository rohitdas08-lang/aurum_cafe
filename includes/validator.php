<?php

declare(strict_types=1);

/**
 * =========================================================
 * AURUM CAFE
 * ENTERPRISE VALIDATION & SANITIZATION SYSTEM
 * =========================================================
 *
 * FILE:
 * /includes/validator.php
 *
 * PURPOSE:
 * Production-grade reusable validation and
 * sanitization architecture for Aurum Cafe.
 *
 * FEATURES:
 * - Input sanitization
 * - XSS prevention
 * - Validation helpers
 * - Password strength validation
 * - OTP validation
 * - URL validation
 * - Date validation
 * - Numeric validation
 * - Length validation
 * =========================================================
 */

final class Validator
{
    /**
     * =====================================================
     * SANITIZE STRING INPUT
     * =====================================================
     */
    public static function sanitize(
        ?string $input
    ): string {

        $input = trim((string) $input);

        $input = strip_tags($input);

        $input = htmlspecialchars(
            $input,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        return $input;
    }

    /**
     * =====================================================
     * SANITIZE ARRAY INPUT
     * =====================================================
     */
    public static function sanitizeArray(
        array $data
    ): array {

        foreach ($data as $key => $value) {

            if (is_array($value)) {

                $data[$key] = self::sanitizeArray(
                    $value
                );

            } else {

                $data[$key] = self::sanitize(
                    (string) $value
                );
            }
        }

        return $data;
    }

    /**
     * =====================================================
     * VALIDATE EMPTY FIELD
     * =====================================================
     */
    public static function required(
        ?string $value
    ): bool {

        return trim((string) $value) !== '';
    }

    /**
     * =====================================================
     * VALIDATE FULL NAME
     * =====================================================
     */
    public static function validateFullName(
        ?string $name
    ): bool {

        $name = trim((string) $name);

        return (bool) preg_match(
            '/^[a-zA-Z\s]{2,120}$/',
            $name
        );
    }

    /**
     * =====================================================
     * VALIDATE USERNAME
     * =====================================================
     */
    public static function validateUsername(
        ?string $username
    ): bool {

        $username = trim((string) $username);

        return (bool) preg_match(
            '/^[a-zA-Z0-9_]{3,30}$/',
            $username
        );
    }

    /**
     * =====================================================
     * VALIDATE EMAIL
     * =====================================================
     */
    public static function validateEmail(
        ?string $email
    ): bool {

        return filter_var(
            trim((string) $email),
            FILTER_VALIDATE_EMAIL
        ) !== false;
    }

    /**
     * =====================================================
     * VALIDATE PHONE NUMBER
     * =====================================================
     */
    public static function validatePhone(
        ?string $phone
    ): bool {

        $phone = preg_replace(
            '/\s+/',
            '',
            (string) $phone
        );

        return (bool) preg_match(
            '/^\+?[0-9]{10,15}$/',
            $phone
        );
    }

    /**
     * =====================================================
     * VALIDATE PASSWORD STRENGTH
     * =====================================================
     */
    public static function validatePassword(
        ?string $password
    ): bool {

        $password = (string) $password;

        return
            strlen($password) >= 8 &&
            preg_match('/[A-Z]/', $password) &&
            preg_match('/[a-z]/', $password) &&
            preg_match('/[0-9]/', $password) &&
            preg_match('/[\W]/', $password);
    }

    /**
     * =====================================================
     * GET PASSWORD VALIDATION MESSAGE
     * =====================================================
     */
    public static function passwordMessage(): string
    {
        return
            'Password must contain at least 8 characters, one uppercase letter, one lowercase letter, one number, and one special character.';
    }

    /**
     * =====================================================
     * VALIDATE OTP
     * =====================================================
     */
    public static function validateOTP(
        ?string $otp,
        int $length = 6
    ): bool {

        return (bool) preg_match(
            '/^[0-9]{' . $length . '}$/',
            (string) $otp
        );
    }

    /**
     * =====================================================
     * VALIDATE INTEGER
     * =====================================================
     */
    public static function validateInteger(
        mixed $value
    ): bool {

        return filter_var(
            $value,
            FILTER_VALIDATE_INT
        ) !== false;
    }

    /**
     * =====================================================
     * VALIDATE FLOAT
     * =====================================================
     */
    public static function validateFloat(
        mixed $value
    ): bool {

        return filter_var(
            $value,
            FILTER_VALIDATE_FLOAT
        ) !== false;
    }

    /**
     * =====================================================
     * VALIDATE POSITIVE NUMBER
     * =====================================================
     */
    public static function validatePositiveNumber(
        mixed $value
    ): bool {

        return is_numeric($value)
            && (float) $value > 0;
    }

    /**
     * =====================================================
     * VALIDATE MIN/MAX LENGTH
     * =====================================================
     */
    public static function validateLength(
        ?string $value,
        int $min = 1,
        int $max = 255
    ): bool {

        $length = mb_strlen(
            trim((string) $value)
        );

        return $length >= $min
            && $length <= $max;
    }

    /**
     * =====================================================
     * VALIDATE URL
     * =====================================================
     */
    public static function validateURL(
        ?string $url
    ): bool {

        return filter_var(
            trim((string) $url),
            FILTER_VALIDATE_URL
        ) !== false;
    }

    /**
     * =====================================================
     * VALIDATE DATE
     * =====================================================
     */
    public static function validateDate(
        ?string $date,
        string $format = 'Y-m-d'
    ): bool {

        $dateObject = DateTime::createFromFormat(
            $format,
            (string) $date
        );

        return
            $dateObject !== false &&
            $dateObject->format($format) === $date;
    }

    /**
     * =====================================================
     * VALIDATE DATETIME
     * =====================================================
     */
    public static function validateDateTime(
        ?string $datetime,
        string $format = 'Y-m-d H:i:s'
    ): bool {

        $dateObject = DateTime::createFromFormat(
            $format,
            (string) $datetime
        );

        return
            $dateObject !== false &&
            $dateObject->format($format)
            === $datetime;
    }

    /**
     * =====================================================
     * VALIDATE ENUM VALUE
     * =====================================================
     */
    public static function validateEnum(
        mixed $value,
        array $allowedValues
    ): bool {

        return in_array(
            $value,
            $allowedValues,
            true
        );
    }

    /**
     * =====================================================
     * ESCAPE OUTPUT
     * =====================================================
     */
    public static function escape(
        ?string $output
    ): string {

        return htmlspecialchars(
            (string) $output,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    }

    /**
     * =====================================================
     * VALIDATE JSON
     * =====================================================
     */
    public static function validateJson(
        ?string $json
    ): bool {

        json_decode((string) $json);

        return json_last_error()
            === JSON_ERROR_NONE;
    }

    /**
     * =====================================================
     * VALIDATE ALPHANUMERIC
     * =====================================================
     */
    public static function validateAlphaNumeric(
        ?string $value
    ): bool {

        return ctype_alnum(
            str_replace(
                ['_', '-'],
                '',
                (string) $value
            )
        );
    }

    /**
     * =====================================================
     * REMOVE SPECIAL CHARACTERS
     * =====================================================
     */
    public static function removeSpecialCharacters(
        ?string $value
    ): string {

        return preg_replace(
            '/[^a-zA-Z0-9\s]/',
            '',
            (string) $value
        ) ?? '';
    }

    /**
     * =====================================================
     * VALIDATE HEX COLOR
     * =====================================================
     */
    public static function validateHexColor(
        ?string $color
    ): bool {

        return (bool) preg_match(
            '/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/',
            (string) $color
        );
    }

    /**
     * =====================================================
     * VALIDATE FILE EXTENSION
     * =====================================================
     */
    public static function validateFileExtension(
        string $filename,
        array $allowedExtensions
    ): bool {

        $extension = strtolower(
            pathinfo(
                $filename,
                PATHINFO_EXTENSION
            )
        );

        return in_array(
            $extension,
            $allowedExtensions,
            true
        );
    }

    /**
     * =====================================================
     * VALIDATE IMAGE MIME TYPE
     * =====================================================
     */
    public static function validateImageMime(
        string $mimeType
    ): bool {

        $allowedMimeTypes = [

            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif'
        ];

        return in_array(
            $mimeType,
            $allowedMimeTypes,
            true
        );
    }
}