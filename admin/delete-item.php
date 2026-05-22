<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require_once("../includes/config.php");

$conn = getDBConnection();

// 🔒 CHECK ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid ID");
}

$id = (int) $_GET['id'];

// 🔍 GET ITEM
$stmt = mysqli_prepare($conn, "SELECT image FROM menu_item WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$item = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// ❌ IF NOT FOUND
if (!$item) {
    die("Item not found");
}

// 📸 DELETE IMAGE
if (!empty($item['image'])) {

    $imagePath = "../assets/images/" . $item['image'];

    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
}

// 🗑️ DELETE ITEM
$stmt = mysqli_prepare($conn, "DELETE FROM menu_item WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);

// 🔁 REDIRECT
header("Location: manage-items.php?msg=deleted");
exit();
?>