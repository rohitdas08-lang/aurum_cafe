<?php 
$pageTitle = "Payment - Aurum Cafe";
include("includes/header.php"); 
include("navbar.php");
?>

<section class="payment-section">

<div class="container">

    <h2 class="section-title">Secure Payment 💳</h2>

    <div class="payment-box" id="paymentBox">

        <h3>Total Amount: ₹<span id="totalAmount">0</span></h3>

        <p class="payment-subtext">
            Choose your preferred payment method
        </p>

        <div class="payment-options">

            <button class="pay-btn" data-method="UPI">UPI</button>
            <button class="pay-btn" data-method="Card">Credit / Debit Card</button>
            <button class="pay-btn" data-method="Cash">Cash on Delivery</button>

        </div>

        <p id="selectedMethod" class="selected-method">
            No method selected
        </p>

        <form action="place-order.php" method="POST" id="paymentForm">

            <input type="hidden" name="name" id="nameInput">
            <input type="hidden" name="phone" id="phoneInput">
            <input type="hidden" name="items" id="itemsInput">
            <input type="hidden" name="total" id="totalInput">
            <input type="hidden" name="payment_method" id="paymentMethod">

            <button type="submit" id="confirmBtn" class="primary-btn">
                Confirm & Place Order →
            </button>

        </form>

    </div>

</div>
</section>

<!-- 🔥 JS -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    let total = 0;

    const totalEl = document.getElementById("totalAmount");
    const methodText = document.getElementById("selectedMethod");
    const methodInput = document.getElementById("paymentMethod");
    const form = document.getElementById("paymentForm");
    const confirmBtn = document.getElementById("confirmBtn");
    const paymentBox = document.getElementById("paymentBox");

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
        paymentBox.innerHTML = `
            <div class="empty-cart">
                <h3>Your cart is empty 😢</h3>
                <a href="menu.php" class="primary-btn">Go to Menu</a>
            </div>
        `;
        return;
    }

    // 🧮 TOTAL
    cart.forEach(item => {
        total += item.price * (item.qty || 1);
    });

    totalEl.innerText = total;

    // 📦 DATA SET
    document.getElementById("itemsInput").value = JSON.stringify(cart);
    document.getElementById("totalInput").value = total;

    // 👤 USER DATA
    const name = localStorage.getItem("userName");
    const phone = localStorage.getItem("userPhone");

    if (!name || !phone) {
        showToast("Redirecting to checkout...");
        setTimeout(() => {
            window.location.href = "checkout.php";
        }, 1000);
        return;
    }

    document.getElementById("nameInput").value = name;
    document.getElementById("phoneInput").value = phone;

    // 💳 PAYMENT SELECT
    document.querySelectorAll(".pay-btn").forEach(btn => {

        btn.addEventListener("click", function () {

            document.querySelectorAll(".pay-btn").forEach(b => b.classList.remove("active"));
            this.classList.add("active");

            const method = this.dataset.method;

            methodText.innerText = "Selected: " + method;
            methodInput.value = method;

            showToast(method + " selected ✅");
        });

    });

    // 🚀 SUBMIT
    form.addEventListener("submit", function (e) {

        if (!methodInput.value) {
            showToast("Please select payment method ❌");
            e.preventDefault();
            return;
        }

        confirmBtn.disabled = true;
        confirmBtn.innerText = "Processing... ⏳";

        // 🔥 FAKE LOADER FEEL
        setTimeout(() => {
            confirmBtn.innerText = "Placing Order...";
        }, 800);

    });

});
</script>

<?php include("includes/footer.php"); ?>