<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require_once("../includes/config.php");
$conn = getDBConnection();

// ✅ SAFE QUERY
$stmt = $conn->prepare("SELECT * FROM menu_item ORDER BY id DESC");
$stmt->execute();
$result = $stmt->get_result();

$items = [];
while ($row = $result->fetch_assoc()) {
    $items[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Items - Aurum</title>

    <link rel="stylesheet" href="../assets/css/aurumstyle.css">

    <style>
        body {
            background: #0b0b0b;
            color: white;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        /* ================= CONTAINER ================= */
        .admin-container {
            padding: 30px;
        }

        /* ================= HEADER ================= */
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .admin-title {
            font-size: 26px;
            font-weight: 600;
        }

        /* ================= BUTTON ================= */
        .admin-btn {
            background: linear-gradient(135deg, #FFD700, #ffcc00);
            color: black;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .admin-btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
            /* smooth, no shake */
        }

        /* ================= FILTER ================= */
        .top-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .top-bar input,
        .top-bar select {
            padding: 10px;
            border-radius: 8px;
            border: none;
            outline: none;
            background: #1a1a1a;
            color: white;
        }

        /* ================= TABLE ================= */
        .admin-table {
            width: 100%;
            border-collapse: separate;
            /* 🔥 FIX */
            border-spacing: 0;
            /* 🔥 FIX */
            background: #111;
            border-radius: 12px;
            overflow: hidden;
        }

        .admin-table th,
        .admin-table td {
            padding: 12px;
            text-align: center;
        }

        /* HEADER */
        .admin-table th {
            background: #1a1a1a;
            color: #FFD700;
        }

        /* ROW */
        .admin-table tr {
            border-bottom: 1px solid #222;
            transition: background 0.2s ease;
            /* only background animate */
        }

        /* 🔥 SAFE HOVER (NO SHAKE) */
        .admin-table tbody tr:hover {
            background: rgba(255, 215, 0, 0.06);
        }

        /* ================= IMAGE ================= */
        .admin-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #333;
        }

        /* ================= ACTION BUTTON ================= */
        .action-btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            margin: 2px;
            display: inline-block;
            transition: 0.2s ease;
        }

        .edit-btn {
            background: #00c853;
            color: white;
        }

        .delete-btn {
            background: #ff3d3d;
            color: white;
        }

        .action-btn:hover {
            transform: translateY(-1px);
            /* smooth */
        }

        /* ================= EMPTY ================= */
        .no-data {
            padding: 20px;
            color: #888;
        }

        /* ================= GLOBAL FIX ================= */
        * {
            backface-visibility: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* =========================
🔥 HARD FIX (OVERRIDE ALL)
========================= */

        .admin-table tr,
        .admin-table tbody tr {
            transform: none !important;
            animation: none !important;
            transition: background 0.2s ease !important;
        }

        .admin-table tr:hover,
        .admin-table tbody tr:hover {
            transform: none !important;
            background: rgba(255, 215, 0, 0.06) !important;
        }

        /* ❌ REMOVE ANY GLOBAL SCALE */
        * {
            transform: none;
        }

        /* prevent flicker */
        .admin-table {
            will-change: auto;
        }
    </style>

</head>

<body>

    <div class="admin-container">

        <!-- HEADER -->
        <div class="admin-header">
            <h1 class="admin-title">📋 Menu Management</h1>

            <div>
                <a href="dashboard.php" class="admin-btn">⬅ Dashboard</a>
                <a href="add-item.php" class="admin-btn">➕ Add Item</a>
            </div>
        </div>

        <!-- SEARCH + FILTER -->
        <div class="top-bar">
            <input type="text" id="itemSearch" placeholder="🔍 Search items...">

            <select id="categoryFilter">
                <option value="">All</option>
                <option value="breakfast">Breakfast</option>
                <option value="lunch">Lunch</option>
                <option value="dinner">Dinner</option>
            </select>
        </div>

        <!-- TABLE -->
        <table class="admin-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody id="itemTable">

                <?php if (!empty($items)): ?>
                    <?php foreach ($items as $item): ?>

                        <tr data-category="<?= strtolower($item['category']) ?>">

                            <td><?= $item['id'] ?></td>

                            <td>
                                <img src="../assets/images/<?= htmlspecialchars($item['image']) ?>"
                                    class="admin-img"
                                    onerror="this.onerror=null; this.src='../assets/images/default.jpg';">
                            </td>

                            <td><?= htmlspecialchars($item['name']) ?></td>

                            <td>₹<?= $item['price'] ?></td>

                            <td><?= ucfirst($item['category']) ?></td>

                            <td><?= ucfirst($item['type']) ?></td>

                            <td>
                                <a href="edit-item.php?id=<?= $item['id'] ?>"
                                    class="action-btn edit-btn">Edit</a>

                                <a href="delete-item.php?id=<?= $item['id'] ?>"
                                    class="action-btn delete-btn"
                                    onclick="return confirm('Are you sure?')">
                                    Delete
                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="no-data">No Items Found</td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <script>
        const searchInput = document.getElementById("itemSearch");
        const filter = document.getElementById("categoryFilter");

        function filterTable() {
            const search = searchInput.value.toLowerCase();
            const category = filter.value;

            document.querySelectorAll("#itemTable tr").forEach(row => {
                const text = row.innerText.toLowerCase();
                const rowCat = row.getAttribute("data-category");

                const matchSearch = text.includes(search);
                const matchCat = category === "" || rowCat === category;

                row.style.display = (matchSearch && matchCat) ? "" : "none";
            });
        }

        searchInput.addEventListener("keyup", filterTable);
        filter.addEventListener("change", filterTable);
    </script>

</body>

</html>