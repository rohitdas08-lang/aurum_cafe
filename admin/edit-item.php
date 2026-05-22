<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require_once("../includes/config.php");
$conn = getDBConnection();

$id = $_GET['id'] ?? 0;

// 🔍 GET ITEM
$stmt = $conn->prepare("SELECT * FROM menu_item WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();

if (!$item) {
    die("Item not found");
}

$message = "";
$error = "";

// 🔄 UPDATE
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name']);
    $price = (int)$_POST['price'];
    $category = $_POST['category'];
    $type = $_POST['type'];

    $imageName = $item['image'];

    // 📸 IMAGE UPDATE
    if (!empty($_FILES['image']['name'])) {

        $targetDir = "../assets/images/";
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;

        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);

        $imageName = $fileName;
    }

    // 💾 UPDATE QUERY
    $stmt = $conn->prepare(
        "UPDATE menu_item SET name=?, price=?, category=?, type=?, image=? WHERE id=?"
    );

    $stmt->bind_param("sisssi", $name, $price, $category, $type, $imageName, $id);

    if ($stmt->execute()) {
        $message = "Updated Successfully ✅";
    } else {
        $error = "Update failed ❌";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Item</title>

<style>
body {
    background: #0b0b0b;
    color: white;
    font-family: 'Poppins', sans-serif;
}

.container {
    max-width: 450px;
    margin: auto;
    padding: 30px;
}

form {
    background: #111;
    padding: 25px;
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

input, select {
    padding: 10px;
    border-radius: 6px;
    border: none;
    background: #1a1a1a;
    color: white;
}

button {
    background: #FFD700;
    padding: 10px;
    border: none;
    border-radius: 6px;
    font-weight: bold;
}

img {
    width: 120px;
    border-radius: 10px;
    margin-top: 10px;
}

.success { color: #00c853; }
.error { color: red; }
</style>

</head>

<body>

<div class="container">

<h2>Edit Item</h2>

<?php if($message): ?>
<p class="success"><?= $message ?></p>
<?php endif; ?>

<?php if($error): ?>
<p class="error"><?= $error ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="name" value="<?= htmlspecialchars($item['name']) ?>">

<input type="number" name="price" value="<?= $item['price'] ?>">

<select name="category">
<option value="breakfast" <?= $item['category']=='breakfast'?'selected':'' ?>>Breakfast</option>
<option value="lunch" <?= $item['category']=='lunch'?'selected':'' ?>>Lunch</option>
<option value="dinner" <?= $item['category']=='dinner'?'selected':'' ?>>Dinner</option>
</select>

<select name="type">
<option value="veg" <?= $item['type']=='veg'?'selected':'' ?>>Veg</option>
<option value="nonveg" <?= $item['type']=='nonveg'?'selected':'' ?>>Non-Veg</option>
</select>

<input type="file" name="image">

<img src="../assets/images/<?= $item['image'] ?>">

<button type="submit">Update</button>

</form>

</div>

</body>
</html>