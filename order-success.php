<?php
session_start();


if (!isset($_SESSION['order_success'])) {
    header("Location: index.php");
    exit();
}

$data = $_SESSION['order_success'];
unset($_SESSION['order_success']);

// 🔥 ITEMS SPLIT (assuming comma separated)
$items = explode(",", $data['items']);
?>

<?php include("includes/header.php"); ?>
<?php include("navbar.php"); ?>

<section class="order-success-section">

<div class="order-success-box">

<h1>🎉 Order Confirmed!</h1>

<p>Thank you, <strong><?= htmlspecialchars($data['name']) ?></strong></p>

<p>Your order is being prepared with love ❤️</p>

<div class="order-details">
<p><strong>Total:</strong> ₹<?= htmlspecialchars($data['total']) ?></p>
</div>

<!-- 🍽️ ORDERED ITEMS -->
<div class="ordered-items">

<h2>Your Items 🍽️</h2>

<?php foreach($items as $item): ?>
<?php $item = trim($item); ?>

<div class="ordered-item">

    <div class="item-info">
        <h3><?= htmlspecialchars($item) ?></h3>
    </div>

    <!-- ⭐ REVIEW BUTTON -->
    <button class="review-toggle-btn" onclick="toggleReview(this)">
        Give Review ⭐
    </button>

    <!-- ⭐ REVIEW FORM -->
    <div class="review-form-box">

        <form action="submit-review.php" method="POST">

            <input type="hidden" name="item" value="<?= htmlspecialchars($item) ?>">

            <input type="text" name="name" placeholder="Your Name" required>

            <!-- ⭐ STAR -->
            <div class="star-rating">
                <input type="hidden" name="rating" required>

                <span data-value="1">★</span>
                <span data-value="2">★</span>
                <span data-value="3">★</span>
                <span data-value="4">★</span>
                <span data-value="5">★</span>
            </div>

            <textarea name="comment" placeholder="Write your experience..." required></textarea>

            <button type="submit" class="review-submit-btn">
                Submit Review
            </button>

        </form>

    </div>

</div>

<?php endforeach; ?>

</div>

<!-- 🔥 ACTIONS -->
<div class="success-actions">

<a href="<?= htmlspecialchars($data['whatsapp']) ?>" target="_blank" class="success-btn">
Confirm on WhatsApp 📲
</a>

<a href="menu.php" class="success-btn-outline">
Order More 🍽️
</a>

</div>

</div>

</section>

<!-- 🔥 JS -->
<script>
document.addEventListener("DOMContentLoaded", () => {

    // ⭐ STAR SYSTEM
    document.querySelectorAll(".star-rating").forEach(box => {

        const stars = box.querySelectorAll("span");
        const input = box.querySelector("input");

        stars.forEach(star => {

            star.addEventListener("click", () => {

                let value = star.dataset.value;
                input.value = value;

                stars.forEach(s => {
                    s.classList.remove("active");
                    if (s.dataset.value <= value) {
                        s.classList.add("active");
                    }
                });

            });

        });

    });

});

// 🔥 TOGGLE REVIEW
function toggleReview(btn) {
    const form = btn.nextElementSibling;

    if (form.style.display === "block") {
        form.style.display = "none";
        btn.innerText = "Give Review ⭐";
    } else {
        form.style.display = "block";
        btn.innerText = "Hide Review ❌";
    }
}
</script>

<?php if(isset($_GET['review']) && $_GET['review']=="success"): ?>
<p style="color:#4CAF50; text-align:center;">Review submitted successfully ✅</p>
<?php endif; ?>

<?php if(isset($_GET['review']) && $_GET['review']=="exists"): ?>
<p style="color:red; text-align:center;">You already reviewed this item ❌</p>
<?php endif; ?>

<?php include("includes/footer.php"); ?>