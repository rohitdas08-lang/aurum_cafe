<?php

declare(strict_types=1);

/**
 * =========================================================
 * AURUM CAFE
 * ENTERPRISE USER MAILER SYSTEM
 * =========================================================
 * FILE:
 * /includes/user-mailer.php
 * =========================================================
 */

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

/* =========================================================
LOAD DEPENDENCIES
========================================================= */
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/config.php';

/* =========================================================
FALLBACK HELPERS
========================================================= */

if (!function_exists('sanitizeInput')) {

    function sanitizeInput(string $input): string
    {
        return trim(strip_tags($input));
    }
}

if (!function_exists('validateEmail')) {

    function validateEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}

if (!function_exists('formatUserName')) {

    function formatUserName(string $name): string
    {
        $name = trim($name);

        return ucwords(strtolower($name));
    }
}

/* =========================================================
SITE URL FALLBACK
========================================================= */

if (!defined('SITE_URL')) {
    define('SITE_URL', 'http://localhost/aurum-cafe');
}

if (!defined('MAIL_FROM_NAME')) {
    define('MAIL_FROM_NAME', 'Aurum Cafe');
}

if (!defined('MAIL_FROM_ADDRESS')) {
    define('MAIL_FROM_ADDRESS', SMTP_USERNAME);
}

/* =========================================================
CREATE MAILER INSTANCE
========================================================= */

function aurumCreateMailer(): PHPMailer
{
    $mail = new PHPMailer(true);

    try {

        $mail->isSMTP();

        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->Port       = SMTP_PORT;

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        $mail->Timeout = 30;

        $mail->isHTML(true);

        $mail->setFrom(
            MAIL_FROM_ADDRESS,
            MAIL_FROM_NAME
        );

        return $mail;

    } catch (Exception $exception) {

        error_log(
            'Mailer Initialization Error: ' .
            $exception->getMessage()
        );

        throw new Exception(
            'Unable to initialize mail service.'
        );
    }
}

/* =========================================================
EMAIL TEMPLATE
========================================================= */

function aurumEmailTemplate(
    string $title,
    string $heading,
    string $content
): string {

    $safeTitle   = htmlspecialchars($title);
    $safeHeading = htmlspecialchars($heading);

    $year = date('Y');

    return <<<HTML
<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>{$safeTitle}</title>

</head>

<body style="
    margin:0;
    padding:0;
    background:#0d0d0d;
    font-family:Arial,sans-serif;
">

<table
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
    style="
        background:#0d0d0d;
        padding:40px 20px;
    "
>

<tr>

<td align="center">

<table
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
    style="
        max-width:600px;
        background:#141414;
        border-radius:24px;
        overflow:hidden;
    "
>

<tr>

<td style="
    background:#c8a96b;
    padding:40px;
    text-align:center;
">

<h1 style="
    margin:0;
    color:#111111;
    font-size:34px;
">

AURUM CAFE

</h1>

<p style="
    margin-top:10px;
    color:#222222;
    font-size:14px;
">

Luxury Culinary Experience

</p>

</td>

</tr>

<tr>

<td style="padding:50px 40px;">

<h2 style="
    color:#ffffff;
    margin-top:0;
    font-size:28px;
">

{$safeHeading}

</h2>

<div style="
    color:#d2d2d2;
    line-height:1.8;
    font-size:16px;
">

{$content}

</div>

</td>

</tr>

<tr>

<td style="
    border-top:1px solid rgba(255,255,255,0.08);
    padding:30px;
    text-align:center;
">

<p style="
    margin:0;
    color:#8a8a8a;
    font-size:13px;
">

© {$year} Aurum Cafe.
All Rights Reserved.

</p>

</td>

</tr>

</table>

</td>

</tr>

</table>

</body>

</html>
HTML;
}

/* =========================================================
SEND EMAIL
========================================================= */

function aurumSendEmail(
    string $recipientEmail,
    string $recipientName,
    string $subject,
    string $htmlBody
): bool {

    try {

        $recipientEmail = trim($recipientEmail);

        $recipientName = sanitizeInput(
            $recipientName
        );

        if (!validateEmail($recipientEmail)) {

            return false;
        }

        $mail = aurumCreateMailer();

        $mail->addAddress(
            $recipientEmail,
            $recipientName
        );

        $mail->Subject = $subject;

        $mail->Body = $htmlBody;

        $mail->AltBody = strip_tags($htmlBody);

        return $mail->send();

    } catch (Exception $exception) {

        error_log(
            'Email Send Error: ' .
            $exception->getMessage()
        );

        return false;
    }
}

/* =========================================================
OTP EMAIL
========================================================= */

function sendOTPEmail(
    string $userEmail,
    string $userName,
    string $otpCode
): bool {

    $userName = formatUserName($userName);

    $content = '
    <p>
        Hello <strong>' .
        htmlspecialchars($userName) .
        '</strong>,
    </p>

    <p>
        Use the secure verification code below
        to access your Aurum Cafe account.
    </p>

    <div style="
        margin:40px 0;
        text-align:center;
    ">

        <span style="
            display:inline-block;
            background:#c8a96b;
            color:#111111;
            font-size:38px;
            letter-spacing:10px;
            padding:20px 40px;
            border-radius:16px;
            font-weight:bold;
        ">

            ' . htmlspecialchars($otpCode) . '

        </span>

    </div>

    <p>
        This OTP expires in
        <strong>5 minutes</strong>.
    </p>

    <p>
        If you did not request this,
        please ignore this email.
    </p>
    ';

    $template = aurumEmailTemplate(
        'OTP Verification',
        'Your Secure Verification Code',
        $content
    );

    return aurumSendEmail(
        $userEmail,
        $userName,
        'Aurum Cafe OTP Verification',
        $template
    );
}

/* =========================================================
WELCOME EMAIL
========================================================= */

function sendWelcomeEmail(
    string $userEmail,
    string $userName
): bool {

    $userName = formatUserName($userName);

    $content = '
    <p>
        Welcome <strong>' .
        htmlspecialchars($userName) .
        '</strong>,
    </p>

    <p>
        Thank you for joining Aurum Cafe.
    </p>

    <p>
        Your luxury culinary experience
        begins now.
    </p>

    <div style="margin-top:40px;">

        <a
            href="' . SITE_URL . '/menu.php"
            style="
                display:inline-block;
                padding:16px 28px;
                background:#c8a96b;
                color:#111111;
                text-decoration:none;
                border-radius:12px;
                font-weight:bold;
            "
        >

            Explore Menu

        </a>

    </div>
    ';

    $template = aurumEmailTemplate(
        'Welcome To Aurum Cafe',
        'Luxury Hospitality Awaits',
        $content
    );

    return aurumSendEmail(
        $userEmail,
        $userName,
        'Welcome To Aurum Cafe',
        $template
    );
}

/* =========================================================
PASSWORD RESET EMAIL
========================================================= */

function sendPasswordResetEmail(
    string $userEmail,
    string $userName,
    string $resetToken
): bool {

    $userName = formatUserName($userName);

    $resetLink =
        SITE_URL .
        '/auth/reset-password.php?token=' .
        urlencode($resetToken);

    $content = '
    <p>
        Hello <strong>' .
        htmlspecialchars($userName) .
        '</strong>,
    </p>

    <p>
        We received a password reset request
        for your Aurum Cafe account.
    </p>

    <div style="margin:40px 0;">

        <a
            href="' . $resetLink . '"
            style="
                display:inline-block;
                background:#c8a96b;
                color:#111111;
                padding:18px 30px;
                text-decoration:none;
                border-radius:14px;
                font-weight:bold;
            "
        >

            Reset Password

        </a>

    </div>

    <p>
        This link expires in
        <strong>30 minutes</strong>.
    </p>
    ';

    $template = aurumEmailTemplate(
        'Reset Password',
        'Secure Password Recovery',
        $content
    );

    return aurumSendEmail(
        $userEmail,
        $userName,
        'Reset Your Password',
        $template
    );
}

/* =========================================================
RESERVATION CONFIRMATION
========================================================= */

function sendReservationConfirmation(
    string $userEmail,
    string $userName,
    array $reservationData
): bool {

    $userName = formatUserName($userName);

    $date = htmlspecialchars(
        $reservationData['date'] ?? ''
    );

    $time = htmlspecialchars(
        $reservationData['time'] ?? ''
    );

    $guests = htmlspecialchars(
        (string) ($reservationData['guests'] ?? '')
    );

    $content = '
    <p>
        Hello <strong>' .
        htmlspecialchars($userName) .
        '</strong>,
    </p>

    <p>
        Your reservation has been confirmed.
    </p>

    <ul style="
        color:#d2d2d2;
        line-height:2;
    ">

        <li>
            Date:
            <strong>' . $date . '</strong>
        </li>

        <li>
            Time:
            <strong>' . $time . '</strong>
        </li>

        <li>
            Guests:
            <strong>' . $guests . '</strong>
        </li>

    </ul>

    <p>
        We look forward to serving you.
    </p>
    ';

    $template = aurumEmailTemplate(
        'Reservation Confirmed',
        'Dining Experience Confirmed',
        $content
    );

    return aurumSendEmail(
        $userEmail,
        $userName,
        'Reservation Confirmation',
        $template
    );
}

/* =========================================================
ORDER CONFIRMATION
========================================================= */

function sendOrderConfirmation(
    string $userEmail,
    string $userName,
    array $orderData
): bool {

    $userName = formatUserName($userName);

    $orderId = htmlspecialchars(
        (string) ($orderData['order_id'] ?? '')
    );

    $amount = htmlspecialchars(
        (string) ($orderData['amount'] ?? '')
    );

    $content = '
    <p>
        Hello <strong>' .
        htmlspecialchars($userName) .
        '</strong>,
    </p>

    <p>
        Your Aurum Cafe order
        has been placed successfully.
    </p>

    <ul style="
        color:#d2d2d2;
        line-height:2;
    ">

        <li>
            Order ID:
            <strong>#' . $orderId . '</strong>
        </li>

        <li>
            Amount:
            <strong>₹' . $amount . '</strong>
        </li>

    </ul>

    <p>
        Thank you for choosing Aurum Cafe.
    </p>
    ';

    $template = aurumEmailTemplate(
        'Order Confirmation',
        'Your Order Is Confirmed',
        $content
    );

    return aurumSendEmail(
        $userEmail,
        $userName,
        'Aurum Order Confirmation',
        $template
    );
}

/* =========================================================
GENERIC NOTIFICATION
========================================================= */

function sendGenericNotification(
    string $userEmail,
    string $userName,
    string $subject,
    string $message
): bool {

    $userName = formatUserName($userName);

    $safeMessage = nl2br(
        htmlspecialchars($message)
    );

    $content = '
    <p>
        Hello <strong>' .
        htmlspecialchars($userName) .
        '</strong>,
    </p>

    <p>
        ' . $safeMessage . '
    </p>
    ';

    $template = aurumEmailTemplate(
        $subject,
        $subject,
        $content
    );

    return aurumSendEmail(
        $userEmail,
        $userName,
        $subject,
        $template
    );
}