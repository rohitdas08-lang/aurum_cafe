<?php

declare(strict_types=1);

/**
 * =========================================================
 * AURUM CAFE
 * PRODUCTION REVIEW SUBMISSION SYSTEM
 * =========================================================
 *
 * FILE:
 * submit-review.php
 * =========================================================
 */

session_start();

require_once __DIR__ . '/includes/config.php';

/* =========================================================
ONLY ALLOW POST REQUEST
========================================================= */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: index.php');
    exit;
}

/* =========================================================
SAFE INPUT FUNCTION
========================================================= */

if (!function_exists('safe')) {

    function safe(string $value): string
    {
        return htmlspecialchars(
            trim($value),
            ENT_QUOTES,
            'UTF-8'
        );
    }
}

/* =========================================================
DATABASE CONNECTION
========================================================= */

$conn = getDBConnection();

if (!$conn instanceof mysqli) {

    header(
        'Location: order-success.php?review=db_connection_failed'
    );

    exit;
}

/* =========================================================
COLLECT INPUTS
========================================================= */

$itemName = safe(
    $_POST['item'] ?? ''
);

$userName = safe(
    $_POST['name'] ?? ''
);

$rating = (int) (
    $_POST['rating'] ?? 0
);

$comment = safe(
    $_POST['comment'] ?? ''
);

/* =========================================================
VALIDATION
========================================================= */

if (

    empty($itemName) ||
    empty($userName) ||
    empty($comment) ||
    $rating === 0

) {

    header(
        'Location: order-success.php?review=missing_fields'
    );

    exit;
}

/* =========================================================
RATING VALIDATION
========================================================= */

if (

    $rating < 1 ||
    $rating > 5

) {

    header(
        'Location: order-success.php?review=invalid_rating'
    );

    exit;
}

/* =========================================================
COMMENT LENGTH VALIDATION
========================================================= */

if (strlen($comment) < 5) {

    header(
        'Location: order-success.php?review=comment_short'
    );

    exit;
}

if (strlen($comment) > 1000) {

    header(
        'Location: order-success.php?review=comment_long'
    );

    exit;
}

/* =========================================================
DUPLICATE REVIEW CHECK
========================================================= */

$duplicateQuery = "
    SELECT id
    FROM reviews
    WHERE item_name = ?
    AND user_name = ?
    LIMIT 1
";

$duplicateStatement = mysqli_prepare(
    $conn,
    $duplicateQuery
);

if (!$duplicateStatement) {

    header(
        'Location: order-success.php?review=prepare_failed'
    );

    exit;
}

mysqli_stmt_bind_param(

    $duplicateStatement,
    'ss',
    $itemName,
    $userName
);

mysqli_stmt_execute(
    $duplicateStatement
);

mysqli_stmt_store_result(
    $duplicateStatement
);

/* =========================================================
CHECK EXISTING REVIEW
========================================================= */

if (

    mysqli_stmt_num_rows(
        $duplicateStatement
    ) > 0

) {

    mysqli_stmt_close(
        $duplicateStatement
    );

    header(
        'Location: order-success.php?review=already_exists'
    );

    exit;
}

mysqli_stmt_close(
    $duplicateStatement
);

/* =========================================================
INSERT REVIEW
========================================================= */

$insertQuery = "
    INSERT INTO reviews (

        item_name,
        user_name,
        rating,
        comment,
        created_at

    )

    VALUES (

        ?,
        ?,
        ?,
        ?,
        NOW()
    )
";

$insertStatement = mysqli_prepare(
    $conn,
    $insertQuery
);

/* =========================================================
PREPARE VALIDATION
========================================================= */

if (!$insertStatement) {

    header(
        'Location: order-success.php?review=insert_prepare_failed'
    );

    exit;
}

/* =========================================================
BIND PARAMETERS
========================================================= */

mysqli_stmt_bind_param(

    $insertStatement,
    'ssis',
    $itemName,
    $userName,
    $rating,
    $comment
);

/* =========================================================
EXECUTE INSERT
========================================================= */

$insertSuccess = mysqli_stmt_execute(
    $insertStatement
);

/* =========================================================
EXECUTION FAILED
========================================================= */

if (!$insertSuccess) {

    mysqli_stmt_close(
        $insertStatement
    );

    header(
        'Location: order-success.php?review=insert_failed'
    );

    exit;
}

/* =========================================================
CLOSE STATEMENT
========================================================= */

mysqli_stmt_close(
    $insertStatement
);

/* =========================================================
OPTIONAL:
STORE FLASH MESSAGE
========================================================= */

$_SESSION['review_success'] =
    'Thank you for your premium review experience.';

/* =========================================================
SUCCESS REDIRECT
========================================================= */

header(
    'Location: order-success.php?review=success'
);

exit;
?>