<?php

declare(strict_types=1);

/**
 * =========================================================
 * AURUM CAFE
 * PREMIUM PASSWORD RESET EMAIL TEMPLATE
 * =========================================================
 *
 * FILE:
 * /templates/emails/reset-template.php
 *
 * PURPOSE:
 * Luxury password reset email template
 * for Aurum Cafe authentication system.
 * =========================================================
 */

/*
=========================================================
EXPECTED VARIABLES
=========================================================

$userName
$resetLink
$expiryMinutes
$supportEmail
$appName

=========================================================
*/

/*
=========================================================
SAFE DEFAULT VALUES
=========================================================
*/

$appName = htmlspecialchars(
    (string) ($appName ?? 'Aurum Cafe'),
    ENT_QUOTES,
    'UTF-8'
);

$userName = htmlspecialchars(
    (string) ($userName ?? 'Guest'),
    ENT_QUOTES,
    'UTF-8'
);

$resetLink = htmlspecialchars(
    (string) ($resetLink ?? '#'),
    ENT_QUOTES,
    'UTF-8'
);

$expiryMinutes = htmlspecialchars(
    (string) ($expiryMinutes ?? '30'),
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
Reset Your Password - {$appName}
</title>

</head>

<body style="
    margin:0;
    padding:0;
    background-color:#090909;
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
        background:#090909;
        padding:40px 18px;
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
        max-width:660px;
        background:#121212;
        border-radius:28px;
        overflow:hidden;
        border:1px solid rgba(255,255,255,0.08);
    "
>

<!-- =====================================================
HEADER
===================================================== -->

<tr>

<td style="
    background:
        linear-gradient(
            135deg,
            #c8a96b 0%,
            #f5deb3 100%
        );
    padding:55px 40px;
    text-align:center;
">

<p style="
    margin:0;
    color:#2f2f2f;
    font-size:13px;
    letter-spacing:3px;
    font-weight:700;
">

SECURE ACCOUNT RECOVERY

</p>

<h1 style="
    margin:18px 0 0 0;
    color:#111111;
    font-size:38px;
    font-weight:800;
    letter-spacing:4px;
">

AURUM CAFE

</h1>

<p style="
    margin:20px auto 0 auto;
    max-width:500px;
    color:#2c2c2c;
    font-size:15px;
    line-height:1.9;
">

Luxury hospitality with enterprise-grade
account security and premium user protection.

</p>

</td>

</tr>

<!-- =====================================================
BODY CONTENT
===================================================== -->

<tr>

<td style="
    padding:50px 40px;
">

<p style="
    margin:0 0 18px 0;
    color:#ffffff;
    font-size:28px;
    font-weight:700;
">

Password Reset Request

</p>

<p style="
    margin:0 0 24px 0;
    color:#d6d6d6;
    font-size:16px;
    line-height:1.9;
">

Hello
<strong style="color:#ffffff;">
{$userName}
</strong>,

</p>

<p style="
    margin:0 0 26px 0;
    color:#bdbdbd;
    font-size:15px;
    line-height:1.9;
">

We received a request to reset the password
for your {$appName} account.

To continue securely,
please use the button below to create
a new password.

</p>

<!-- =====================================================
RESET BUTTON
===================================================== -->

<table
    role="presentation"
    width="100%"
    cellspacing="0"
    cellpadding="0"
    border="0"
    style="
        margin:34px 0;
    "
>

<tr>

<td align="center">

<a
    href="{$resetLink}"
    style="
        display:inline-block;
        background:
            linear-gradient(
                135deg,
                #c8a96b 0%,
                #f5deb3 100%
            );
        color:#111111;
        text-decoration:none;
        padding:18px 34px;
        border-radius:16px;
        font-size:16px;
        font-weight:700;
        box-shadow:
            0 12px 30px rgba(200,169,107,0.25);
    "
>

Reset Password

</a>

</td>

</tr>

</table>

<!-- =====================================================
EXPIRY NOTICE
===================================================== -->

<div style="
    background:#1a1a1a;
    border:1px solid rgba(255,255,255,0.06);
    border-radius:20px;
    padding:24px;
    margin-bottom:28px;
">

<p style="
    margin:0 0 10px 0;
    color:#ffffff;
    font-size:16px;
    font-weight:700;
">

Reset Link Expiration

</p>

<p style="
    margin:0;
    color:#b5b5b5;
    font-size:14px;
    line-height:1.9;
">

This secure password reset link
will expire in
<strong style="color:#f5deb3;">
{$expiryMinutes} minutes
</strong>.

</p>

</div>

<!-- =====================================================
FALLBACK LINK
===================================================== -->

<div style="
    margin-bottom:30px;
">

<p style="
    margin:0 0 14px 0;
    color:#ffffff;
    font-size:15px;
    font-weight:700;
">

Having Trouble With The Button?

</p>

<p style="
    margin:0 0 12px 0;
    color:#9f9f9f;
    font-size:14px;
    line-height:1.8;
">

Copy and paste the secure link below
into your browser:

</p>

<div style="
    background:#171717;
    border-radius:14px;
    padding:16px;
    word-break:break-word;
    border:1px solid rgba(255,255,255,0.05);
">

<a
    href="{$resetLink}"
    style="
        color:#f5deb3;
        text-decoration:none;
        font-size:13px;
        line-height:1.8;
    "
>

{$resetLink}

</a>

</div>

</div>

<!-- =====================================================
SECURITY NOTICE
===================================================== -->

<div style="
    background:#171717;
    border:1px solid rgba(255,255,255,0.06);
    border-radius:20px;
    padding:24px;
    margin-bottom:30px;
">

<p style="
    margin:0 0 14px 0;
    color:#ffffff;
    font-size:16px;
    font-weight:700;
">

Security Notice

</p>

<p style="
    margin:0 0 12px 0;
    color:#b0b0b0;
    font-size:14px;
    line-height:1.9;
">

If you did not request a password reset,
please ignore this email immediately.

</p>

<p style="
    margin:0;
    color:#8f8f8f;
    font-size:14px;
    line-height:1.9;
">

Never share your password,
OTP codes,
or reset links with anyone.

</p>

</div>

<!-- =====================================================
SUPPORT SECTION
===================================================== -->

<div style="
    padding-top:28px;
    border-top:1px solid rgba(255,255,255,0.08);
">

<p style="
    margin:0 0 12px 0;
    color:#ffffff;
    font-size:16px;
    font-weight:700;
">

Need Assistance?

</p>

<p style="
    margin:0;
    color:#9c9c9c;
    font-size:14px;
    line-height:1.9;
">

For account recovery support
or security assistance,
contact us at

<a
    href="mailto:{$supportEmail}"
    style="
        color:#f5deb3;
        text-decoration:none;
    "
>
{$supportEmail}
</a>

</p>

</div>

</td>

</tr>

<!-- =====================================================
FOOTER
===================================================== -->

<tr>

<td style="
    background:#0f0f0f;
    padding:34px 40px;
    text-align:center;
    border-top:1px solid rgba(255,255,255,0.06);
">

<p style="
    margin:0 0 12px 0;
    color:#ffffff;
    font-size:15px;
    font-weight:700;
    letter-spacing:1px;
">

{$appName}

</p>

<p style="
    margin:0 0 10px 0;
    color:#8c8c8c;
    font-size:13px;
    line-height:1.8;
">

Premium Hospitality • Secure Experience • Modern Luxury

</p>

<p style="
    margin:0;
    color:#6f6f6f;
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