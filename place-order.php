<?php
session_start();

require_once(__DIR__ . "/includes/config.php");

// 🔒 ONLY POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request");
}

// 🔐 INPUT
$name  = cleanInput($_POST['name'] ?? '');
$phone = cleanInput($_POST['phone'] ?? '');
$items = $_POST['items'] ?? '';
$total = $_POST['total'] ?? '';
$payment_method = cleanInput($_POST['payment_method'] ?? 'COD');

// ❗ VALIDATION
if (!$name || !$phone || !$items || !$total) {
    die("All fields required!");
}

if (!preg_match("/^[0-9]{10}$/", $phone)) {
    die("Invalid phone number!");
}

// 🧠 CART
$cart = json_decode($items, true);

if (!$cart || !is_array($cart)) {
    die("Invalid cart!");
}

// 🧾 PROCESS ITEMS
$itemList = [];
$calculatedTotal = 0;

foreach ($cart as $item) {

    $itemName = trim($item['name'] ?? '');
    $price = (int)($item['price'] ?? 0);
    $qty = (int)($item['qty'] ?? 1);

    if (!$itemName || $price <= 0 || $qty <= 0) continue;

    $itemList[] = "$itemName x$qty (₹$price)";
    $calculatedTotal += ($price * $qty);
}

// ❌ EMPTY
if (empty($itemList)) {
    die("Cart empty!");
}

// 🔐 TOTAL CHECK
if ((int)$total !== $calculatedTotal) {
    die("Total mismatch!");
}

// 📦 STRING
$itemText = implode(", ", $itemList);

// 🔗 DB
$conn = getDBConnection();

// 🔥 SAFE QUERY (with payment_method support)
$stmt = $conn->prepare("
    INSERT INTO orders (customer_name, phone, items, total_price, payment_method) 
    VALUES (?, ?, ?, ?, ?)
");

if (!$stmt) {
    die("DB Error: " . $conn->error);
}

$stmt->bind_param(
    "sssis",
    $name,
    $phone,
    $itemText,
    $calculatedTotal,
    $payment_method
);

if (!$stmt->execute()) {
    die("Order failed!");
}

$stmt->close();

// 📲 WHATSAPP
$message = "🛒 New Order\n\n";
$message .= "Name: $name\n";
$message .= "Phone: $phone\n";
$message .= "Payment: $payment_method\n\n";
$message .= "Items:\n";

foreach ($itemList as $line) {
    $message .= "- $line\n";
}

$message .= "\nTotal: ₹$calculatedTotal";

$whatsappNumber = "91XXXXXXXXXX"; // change kar
$whatsappURL = "https://wa.me/$whatsappNumber?text=" . urlencode($message);

// 💾 SESSION
$_SESSION['order_success'] = [
    'name' => $name,
    'items' => $itemText,
    'total' => $calculatedTotal,
    'whatsapp' => $whatsappURL
];

// 🧹 CLEAR CART (JS redirect safe)
echo "<script>
localStorage.removeItem('cart');
window.location.href='order-success.php';
</script>";
exit();
?>