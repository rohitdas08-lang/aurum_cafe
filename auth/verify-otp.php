<?php

session_start();

/*
=========================================================
CHECK SESSION
=========================================================
*/

if (

    !isset($_SESSION['pending_auth']) ||

    !isset($_SESSION['login_otp'])

) {

    header('Location: login.php');
    exit;
}

$errorMessage = '';

/*
=========================================================
VERIFY OTP
=========================================================
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $enteredOtp =
        trim($_POST['otp'] ?? '');

    if (

        $enteredOtp ===
        $_SESSION['login_otp']

    ) {

        /*
        =============================================
        LOGIN USER
        =============================================
        */

        $_SESSION['user_id'] =
            $_SESSION['pending_auth']['user_id'];

        $_SESSION['user_name'] =
            $_SESSION['pending_auth']['user_name'];

        $_SESSION['user_email'] =
            $_SESSION['pending_auth']['user_email'];

        /*
        =============================================
        REMOVE TEMP SESSION
        =============================================
        */

        unset($_SESSION['login_otp']);

        unset($_SESSION['pending_auth']);

        /*
        =============================================
        REDIRECT
        =============================================
        */

        header('Location: ../index.php');

        exit;

    } else {

        $errorMessage =
            'Invalid OTP.';
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<title>

Verify OTP

</title>

<style>

body{
    background:#050505;
    color:#ffffff;
    font-family:Arial;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.card{
    background:#111111;
    padding:40px;
    border-radius:20px;
    width:400px;
}

input{
    width:100%;
    height:55px;
    margin-top:20px;
    padding:15px;
    border:none;
    border-radius:12px;
}

button{
    width:100%;
    height:55px;
    margin-top:20px;
    border:none;
    border-radius:12px;
    background:#c8a96b;
    font-weight:bold;
}

.error{
    margin-top:15px;
    color:red;
}

</style>

</head>

<body>

<div class="card">

<h1>

Verify OTP

</h1>

<p>

Check your email inbox.

</p>

<form method="POST">

<input
    type="text"
    name="otp"
    placeholder="Enter OTP"
    required
>

<button type="submit">

Verify OTP

</button>

</form>

<?php if ($errorMessage !== '') : ?>

<div class="error">

<?= htmlspecialchars($errorMessage); ?>

</div>

<?php endif; ?>

</div>

</body>

</html>