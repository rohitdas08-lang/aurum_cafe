<?php
require_once("../config.php");

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$conn = getDBConnection();

if (!isset($_GET['id']) || !isset($_GET['status'])) {
    handleError("Invalid request");
}

$id = (int) $_GET['id'];
$status = cleanInput($_GET['status']);

// ✅ ALLOWED STATUS
$allowed = ["Pending", "Preparing", "Delivered"];

if (!in_array($status, $allowed)) {
    handleError("Invalid status");
}

// 🔄 UPDATE
$stmt = mysqli_prepare($conn, "UPDATE orders SET status=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "si", $status, $id);

if (!mysqli_stmt_execute($stmt)) {
    handleError("Update failed");
}

mysqli_stmt_close($stmt);

header("Location: dashboard.php");
exit();
?>