<?php

declare(strict_types=1);

/**
 * =========================================================
 * AURUM CAFE
 * PREMIUM OTP EMAIL TEMPLATE
 * =========================================================
 *
 * FILE:
 * /templates/emails/otp-template.php
 *
 * PURPOSE:
 * Luxury OTP verification email template
 * for Aurum Cafe authentication system.
 * =========================================================
 */

/*
=========================================================
REQUIRED VARIABLES
=========================================================

Expected Variables:

$userName
$otpCode
$expiryMinutes
$supportEmail
$appName

=========================================================
*/

/*
=========================================================
SAFE DEFAULTS
=========================================================
*/

$appName = $appName ?? 'Aurum Cafe';

$userName = htmlspecialchars(
    (string) ($userName ?? 'Guest'),
    ENT_QUOTES,
    'UTF-8'
);

$otpCode = htmlspecialchars(
    (string) ($otpCode ?? '000000'),
    ENT_QUOTES,
    'UTF-8'
);

$expiryMinutes = htmlspecialchars(
    (string) ($expiryMinutes ?? '5'),
    ENT_QUOTES,
    'UTF-8'
);

$supportEmail = htmlspecialchars(
    (string) (
        $supportEmail ??
        'support@aurumcafe.com'
    ),
    ENT_QUOTES,
    'UTF-8'
);

/*
=========================================================
RETURN TEMPLATE
=========================================================
*/

return <<<HTML

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<meta
    http-equiv="X-UA-Compatible"
    content="IE=edge"
>

<title>
OTP Verification - {$appName}
</title>

</head>

<body style="
    margin:0;
    padding:0;
    background-color:#0b0b0b;
    font-family:
        -apple-system,
        BlinkMacSystemFont,
        'Segoe UI',
        Roboto,
        Arial,
        sans-serif;
">

<table
    role="presentation"
    width="100%"
    cellspacing="0"
    cellpadding="0"
    border="0"
    style="
        background-color:#0b0b0b;
        padding:40px 20px;
    "
>

<tr>

<td align="center">

<table
    role="presentation"
    width="100%"
    cellspacing="0"
    cellpadding="0"
    border="0"
    style="
        max-width:640px;
        background:#141414;
        border-radius:28px;
        overflow:hidden;
        border:1px solid rgba(255,255,255,0.08);
    "
>

<!-- ===================================================
HEADER
=================================================== -->

<tr>

<td style="
    background:
        linear-gradient(
            135deg,
            #c8a96b 0%,
            #f0d7a1 100%
        );
    padding:50px 40px;
    text-align:center;
">

<h1 style="
    margin:0;
    color:#111111;
    font-size:34px;
    font-weight:800;
    letter-spacing:4px;
">

AURUM CAFE

</h1>

<p style="
    margin:14px 0 0 0;
    color:#2d2d2d;
    font-size:14px;
    line-height:1.7;
">

Luxury Hospitality Experience

</p>

</td>

</tr>

<!-- ===================================================
BODY
=================================================== -->

<tr>

<td style="
    padding:50px 40px;
">

<p style="
    margin:0 0 20px 0;
    color:#ffffff;
    font-size:24px;
    font-weight:700;
">

Secure Verification Code

</p>

<p style="
    margin:0 0 24px 0;
    color:#d4d4d4;
    font-size:16px;
    line-height:1.9;
">

Hello
<strong style="color:#ffffff;">
{$userName}
</strong>,

</p>

<p style="
    margin:0 0 28px 0;
    color:#bdbdbd;
    font-size:15px;
    line-height:1.9;
">

Use the verification code below to
securely continue your authentication
process with {$appName}.

</p>

<!-- OTP BOX -->

<table
    role="presentation"
    width="100%"
    cellspacing="0"
    cellpadding="0"
    border="0"
    style="
        margin:30px 0;
    "
>

<tr>

<td align="center">

<div style="
    display:inline-block;
    background:
        linear-gradient(
            135deg,
            #c8a96b 0%,
            #f0d7a1 100%
        );
    padding:22px 38px;
    border-radius:20px;
    box-shadow:
        0 10px 35px rgba(200,169,107,0.25);
">

<span style="
    color:#111111;
    font-size:42px;
    font-weight:800;
    letter-spacing:14px;
    display:block;
">

{$otpCode}

</span>

</div>

</td>

</tr>

</table>

<!-- EXPIRY -->

<div style="
    background:#1b1b1b;
    border:1px solid rgba(255,255,255,0.06);
    border-radius:18px;
    padding:20px 24px;
    margin-bottom:28px;
">

<p style="
    margin:0;
    color:#ffffff;
    font-size:15px;
    font-weight:600;
">

OTP Expiration Notice

</p>

<p style="
    margin:10px 0 0 0;
    color:#b5b5b5;
    font-size:14px;
    line-height:1.8;
">

This OTP will expire in
<strong style="color:#f0d7a1;">
{$expiryMinutes} minutes
</strong>.

</p>

</div>

<!-- SECURITY MESSAGE -->

<div style="
    margin-bottom:28px;
">

<p style="
    margin:0 0 12px 0;
    color:#ffffff;
    font-size:15px;
    font-weight:600;
">

Security Notice

</p>

<p style="
    margin:0;
    color:#9f9f9f;
    font-size:14px;
    line-height:1.9;
">

If you did not request this OTP,
please ignore this email immediately.
Never share your verification code
with anyone for security reasons.

</p>

</div>

<!-- SUPPORT -->

<div style="
    padding-top:26px;
    border-top:1px solid rgba(255,255,255,0.08);
">

<p style="
    margin:0 0 10px 0;
    color:#ffffff;
    font-size:15px;
    font-weight:600;
">

Need Help?

</p>

<p style="
    margin:0;
    color:#9d9d9d;
    font-size:14px;
    line-height:1.8;
">

Contact our support team at

<a
    href="mailto:{$supportEmail}"
    style="
        color:#f0d7a1;
        text-decoration:none;
    "
>
{$supportEmail}
</a>

</p>

</div>

</td>

</tr>

<!-- ===================================================
FOOTER
=================================================== -->

<tr>

<td style="
    background:#101010;
    padding:30px 40px;
    text-align:center;
    border-top:1px solid rgba(255,255,255,0.06);
">

<p style="
    margin:0 0 10px 0;
    color:#ffffff;
    font-size:14px;
    font-weight:600;
">

{$appName}

</p>

<p style="
    margin:0;
    color:#7f7f7f;
    font-size:12px;
    line-height:1.8;
">

© 2026 {$appName}.
All rights reserved.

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