<?php

declare(strict_types=1);

/**
 * =========================================================
 * AURUM CAFE
 * PREMIUM WELCOME EMAIL TEMPLATE
 * =========================================================
 *
 * FILE:
 * /templates/emails/welcome-template.php
 *
 * PURPOSE:
 * Luxury onboarding email template
 * for newly registered Aurum Cafe users.
 * =========================================================
 */

/*
=========================================================
EXPECTED VARIABLES
=========================================================

$userName
$userEmail
$appName
$supportEmail
$dashboardLink
$menuLink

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

$userEmail = htmlspecialchars(
    (string) ($userEmail ?? ''),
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

$dashboardLink = htmlspecialchars(
    (string) (
        $dashboardLink ??
        '#'
    ),
    ENT_QUOTES,
    'UTF-8'
);

$menuLink = htmlspecialchars(
    (string) (
        $menuLink ??
        '#'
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
Welcome To {$appName}
</title>

</head>

<body style="
    margin:0;
    padding:0;
    background-color:#080808;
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
        background:#080808;
        padding:40px 16px;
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
        max-width:680px;
        background:#121212;
        border-radius:30px;
        overflow:hidden;
        border:1px solid rgba(255,255,255,0.08);
    "
>

<!-- =====================================================
HERO SECTION
===================================================== -->

<tr>

<td style="
    background:
        linear-gradient(
            135deg,
            #c8a96b 0%,
            #f5deb3 100%
        );
    padding:60px 40px;
    text-align:center;
">

<p style="
    margin:0;
    color:#2a2a2a;
    font-size:13px;
    letter-spacing:3px;
    font-weight:700;
">

PREMIUM HOSPITALITY EXPERIENCE

</p>

<h1 style="
    margin:18px 0 0 0;
    color:#111111;
    font-size:40px;
    font-weight:800;
    letter-spacing:4px;
">

AURUM CAFE

</h1>

<p style="
    margin:20px auto 0 auto;
    max-width:480px;
    color:#2e2e2e;
    font-size:15px;
    line-height:1.9;
">

Luxury dining, cinematic ambience,
signature coffee culture,
and unforgettable culinary experiences.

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

Welcome To Aurum Cafe

</p>

<p style="
    margin:0 0 24px 0;
    color:#d3d3d3;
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

Your account has been successfully created
and verified.

We are delighted to welcome you into
the world of {$appName},
where premium hospitality meets
modern culinary artistry.

</p>

<!-- =====================================================
ACCOUNT CARD
===================================================== -->

<table
    role="presentation"
    width="100%"
    cellspacing="0"
    cellpadding="0"
    border="0"
    style="
        margin-bottom:32px;
        background:#1a1a1a;
        border-radius:20px;
        border:1px solid rgba(255,255,255,0.06);
    "
>

<tr>

<td style="
    padding:28px;
">

<p style="
    margin:0 0 12px 0;
    color:#ffffff;
    font-size:17px;
    font-weight:700;
">

Account Successfully Activated

</p>

<p style="
    margin:0;
    color:#b5b5b5;
    font-size:14px;
    line-height:1.9;
">

Registered Email:
<strong style="color:#f5deb3;">
{$userEmail}
</strong>

</p>

</td>

</tr>

</table>

<!-- =====================================================
FEATURES SECTION
===================================================== -->

<p style="
    margin:0 0 22px 0;
    color:#ffffff;
    font-size:22px;
    font-weight:700;
">

Discover Premium Experiences

</p>

<table
    role="presentation"
    width="100%"
    cellspacing="0"
    cellpadding="0"
    border="0"
>

<tr>

<td style="
    padding-bottom:16px;
">

<div style="
    background:#171717;
    border:1px solid rgba(255,255,255,0.06);
    border-radius:18px;
    padding:22px;
">

<p style="
    margin:0 0 10px 0;
    color:#f5deb3;
    font-size:16px;
    font-weight:700;
">

Luxury Dining Experience

</p>

<p style="
    margin:0;
    color:#b8b8b8;
    font-size:14px;
    line-height:1.8;
">

Enjoy globally inspired cuisine,
signature hospitality,
and cinematic ambience.

</p>

</div>

</td>

</tr>

<tr>

<td style="
    padding-bottom:16px;
">

<div style="
    background:#171717;
    border:1px solid rgba(255,255,255,0.06);
    border-radius:18px;
    padding:22px;
">

<p style="
    margin:0 0 10px 0;
    color:#f5deb3;
    font-size:16px;
    font-weight:700;
">

Curated Menu & Signature Coffee

</p>

<p style="
    margin:0;
    color:#b8b8b8;
    font-size:14px;
    line-height:1.8;
">

Explore handcrafted beverages,
premium desserts,
and chef-curated dishes.

</p>

</div>

</td>

</tr>

<tr>

<td style="
    padding-bottom:16px;
">

<div style="
    background:#171717;
    border:1px solid rgba(255,255,255,0.06);
    border-radius:18px;
    padding:22px;
">

<p style="
    margin:0 0 10px 0;
    color:#f5deb3;
    font-size:16px;
    font-weight:700;
">

Reservations & Rewards

</p>

<p style="
    margin:0;
    color:#b8b8b8;
    font-size:14px;
    line-height:1.8;
">

Reserve premium tables,
save favourites,
and unlock exclusive experiences.

</p>

</div>

</td>

</tr>

</table>

<!-- =====================================================
CTA BUTTONS
===================================================== -->

<table
    role="presentation"
    width="100%"
    cellspacing="0"
    cellpadding="0"
    border="0"
    style="
        margin-top:38px;
    "
>

<tr>

<td align="center">

<table
    role="presentation"
    cellspacing="0"
    cellpadding="0"
    border="0"
>

<tr>

<td style="
    padding:0 8px 12px 8px;
">

<a
    href="{$menuLink}"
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
        padding:16px 28px;
        border-radius:14px;
        font-size:15px;
        font-weight:700;
    "
>

Explore Menu

</a>

</td>

<td style="
    padding:0 8px 12px 8px;
">

<a
    href="{$dashboardLink}"
    style="
        display:inline-block;
        background:#1d1d1d;
        color:#ffffff;
        text-decoration:none;
        padding:16px 28px;
        border-radius:14px;
        font-size:15px;
        font-weight:700;
        border:1px solid rgba(255,255,255,0.08);
    "
>

Visit Dashboard

</a>

</td>

</tr>

</table>

</td>

</tr>

</table>

<!-- =====================================================
SUPPORT SECTION
===================================================== -->

<div style="
    margin-top:40px;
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
    color:#9f9f9f;
    font-size:14px;
    line-height:1.9;
">

For reservations, account help,
or premium support,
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

<!-- =====================================================
SECURITY MESSAGE
===================================================== -->

<div style="
    margin-top:30px;
    background:#171717;
    border:1px solid rgba(255,255,255,0.05);
    border-radius:18px;
    padding:22px;
">

<p style="
    margin:0 0 10px 0;
    color:#ffffff;
    font-size:15px;
    font-weight:700;
">

Account Safety

</p>

<p style="
    margin:0;
    color:#9f9f9f;
    font-size:14px;
    line-height:1.9;
">

Your account has been secured successfully.
Never share OTPs, passwords,
or recovery links with anyone.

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

Luxury Hospitality • Signature Dining • Premium Experiences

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