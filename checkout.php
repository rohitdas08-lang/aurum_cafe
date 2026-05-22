<?php 
$pageTitle = "Checkout - Aurum Cafe";
include("includes/header.php"); 
include("navbar.php");
?>

<section class="checkout-section">

<div class="container">

    <h2 class="section-title">Checkout 🧾</h2>

    <!-- 🛒 ITEMS -->
    <div id="checkoutItems" class="checkout-items"></div>

    <!-- 💰 TOTAL -->
    <h3 id="checkoutTotal">Total: ₹0</h3>

    <!-- 👤 FORM -->
    <form id="checkoutForm" class="checkout-form">

        <input type="text" id="userName" placeholder="Your Name" required>

        <input type="tel" id="userPhone" placeholder="Phone Number" required>

        <button type="submit" class="primary-btn">
            Proceed to Payment →
        </button>

    </form>

</div>
</section>

<!-- 🔥 JS -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    const container = document.getElementById("checkoutItems");
    const totalEl = document.getElementById("checkoutTotal");
    const form = document.getElementById("checkoutForm");

    let total = 0;

    // 🔔 TOAST
    function showToast(msg) {
        let toast = document.createElement("div");
        toast.className = "toast";
        toast.innerText = msg;

        document.body.appendChild(toast);

        setTimeout(() => toast.classList.add("show"), 100);

        setTimeout(() => {
            toast.classList.remove("show");
            setTimeout(() => toast.remove(), 300);
        }, 2000);
    }

    // ❌ EMPTY CART
    if (cart.length === 0) {
        container.innerHTML = `
            <div class="empty-cart">
                <h3>Your cart is empty 😢</h3>
                <a href="menu.php" class="primary-btn">Go to Menu</a>
            </div>
        `;
        totalEl.innerText = "Total: ₹0";
        form.style.display = "none";
        return;
    }

    // 🛒 RENDER ITEMS
    cart.forEach(item => {

        let qty = item.qty || 1;
        let itemTotal = item.price * qty;
        total += itemTotal;

        container.innerHTML += `
            <div class="checkout-card">
                <h3>${item.name}</h3>
                <p>${qty} × ₹${item.price}</p>
                <p>Total: ₹${itemTotal}</p>
            </div>
        `;
    });

    totalEl.innerText = "Total: ₹" + total;

    // 🚀 FORM SUBMIT
    form.addEventListener("submit", function (e) {

        e.preventDefault();

        const name = document.getElementById("userName").value.trim();
        const phone = document.getElementById("userPhone").value.trim();

        // ❗ VALIDATION
        if (name.length < 2) {
            showToast("Enter valid name ❌");
            return;
        }

        if (!/^[0-9]{10}$/.test(phone)) {
            showToast("Enter valid 10-digit phone ❌");
            return;
        }

        // 💾 SAVE USER
        localStorage.setItem("userName", name);
        localStorage.setItem("userPhone", phone);

        // 💾 SAVE ORDER DATA
        localStorage.setItem("orderTotal", total);
        localStorage.setItem("orderItems", JSON.stringify(cart));

        showToast("Redirecting to payment...");

        setTimeout(() => {
            window.location.href = "payment.php";
        }, 1000);

    });

});
</script>

<?php include("includes/footer.php"); ?>