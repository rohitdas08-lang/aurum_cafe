<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require_once("../includes/config.php");
$conn = getDBConnection();

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? '');
    $price = (int)($_POST['price'] ?? 0);
    $category = trim($_POST['category'] ?? '');
    $type = trim($_POST['type'] ?? 'veg');

    // ✅ VALIDATION
    if (empty($name) || empty($price) || empty($category)) {
        $error = "All fields are required ❗";
    } else {

        $imageName = "";

        // 📸 IMAGE UPLOAD
        if (!empty($_FILES['image']['name'])) {

            $targetDir = "../assets/images/";
            $fileName = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "", $_FILES["image"]["name"]);
            $targetFile = $targetDir . $fileName;

            $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            $allowed = ["jpg","jpeg","png","webp"];

            if (!in_array($ext, $allowed)) {
                $error = "Only JPG, PNG, WEBP allowed ❌";
            } else {

                if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                    $imageName = $fileName;
                } else {
                    $error = "Image upload failed ❌";
                }
            }
        }

        // 💾 INSERT (only if no error)
        if (!$error) {

            $stmt = $conn->prepare(
                "INSERT INTO menu_item (name, price, category, type, image)
                 VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param("sisss", $name, $price, $category, $type, $imageName);

            if ($stmt->execute()) {
                $message = "Item Added Successfully ✅";
            } else {
                $error = "Database error ❌";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Item - Aurum</title>

<style>
body {
    background: #0b0b0b;
    color: white;
    font-family: 'Poppins', sans-serif;
}

/* CONTAINER */
.admin-container {
    max-width: 450px;
    margin: auto;
    padding: 30px;
}

/* TITLE */
.admin-title {
    text-align: center;
    margin-bottom: 20px;
    font-size: 24px;
    color: #FFD700;
}

/* FORM */
.admin-form {
    background: #111;
    padding: 25px;
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

/* INPUT */
.admin-form input,
.admin-form select {
    padding: 12px;
    border-radius: 8px;
    border: none;
    outline: none;
    background: #1a1a1a;
    color: white;
}

/* BUTTON */
.admin-btn {
    background: linear-gradient(135deg,#FFD700,#ffcc00);
    color: black;
    padding: 12px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-weight: bold;
}

.admin-btn:hover {
    opacity: 0.9;
}

/* BACK */
.back-btn {
    display: inline-block;
    margin-bottom: 15px;
    color: #FFD700;
    text-decoration: none;
}

/* IMAGE PREVIEW */
.preview {
    text-align: center;
}

.preview img {
    width: 120px;
    border-radius: 10px;
    margin-top: 10px;
}

/* MESSAGES */
.success-msg {
    background: #00c853;
    padding: 10px;
    border-radius: 8px;
    text-align: center;
    margin-bottom: 10px;
}

.error-msg {
    background: #ff3d3d;
    padding: 10px;
    border-radius: 8px;
    text-align: center;
    margin-bottom: 10px;
}
</style>

</head>

<body>

<div class="admin-container">

    <a href="manage-items.php" class="back-btn">⬅ Back to Manage</a>

    <h1 class="admin-title">➕ Add Menu Item</h1>

    <?php if($message): ?>
        <div class="success-msg"><?= $message ?></div>
    <?php endif; ?>

    <?php if($error): ?>
        <div class="error-msg"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="admin-form">

        <input type="text" name="name" placeholder="Item Name" required>

        <input type="number" name="price" placeholder="Price ₹" required>

        <select name="category" required>
            <option value="">Select Category</option>
            <option value="breakfast">Breakfast</option>
            <option value="lunch">Lunch</option>
            <option value="dinner">Dinner</option>
        </select>

        <select name="type">
            <option value="veg">Veg</option>
            <option value="nonveg">Non-Veg</option>
        </select>

        <input type="file" name="image" id="imageInput">

        <!-- PREVIEW -->
        <div class="preview">
            <img id="previewImg" src="" style="display:none;">
        </div>

        <button type="submit" class="admin-btn">Add Item</button>

    </form>

</div>

<script>
const input = document.getElementById("imageInput");
const preview = document.getElementById("previewImg");

input.addEventListener("change", function () {
    const file = this.files[0];

    if (file) {
        preview.style.display = "block";
        preview.src = URL.createObjectURL(file);
    }
});
</script>

</body>
</html>