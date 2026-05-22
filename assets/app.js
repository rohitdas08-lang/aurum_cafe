(() => {

    "use strict";


    const STORAGE_KEY = "cart";


    function triggerCartUpdate() {

        window.dispatchEvent(
            new CustomEvent("cartUpdated")
        );
    }


    const Cart = {

        
        get() {

            try {

                return JSON.parse(
                    localStorage.getItem(STORAGE_KEY)
                ) || [];

            } catch (error) {

                console.error("Cart Parse Error:", error);

                return [];
            }
        },

        

        save(cart) {

            localStorage.setItem(
                STORAGE_KEY,
                JSON.stringify(cart)
            );

            triggerCartUpdate();
        },


        add(item) {

            if (!item?.name || !item?.price) return;

            const cart = this.get();

            const existing = cart.find(
                i => i.name === item.name
            );

            if (existing) {

                existing.qty += 1;

            } else {

                cart.push({
                    name: item.name,
                    price: Number(item.price),
                    qty: 1,
                    img: item.img || ""
                });
            }

            this.save(cart);
        },


        updateQty(index, change) {

            const cart = this.get();

            if (!cart[index]) return;

            cart[index].qty += change;

            // REMOVE IF 0
            if (cart[index].qty <= 0) {

                cart.splice(index, 1);
            }

            this.save(cart);
        },


        remove(index) {

            const cart = this.get();

            if (!cart[index]) return;

            cart.splice(index, 1);

            this.save(cart);
        },


        count() {

            return this.get().reduce(
                (sum, item) => sum + item.qty,
                0
            );
        },


        total() {

            return this.get().reduce(
                (sum, item) => sum + (item.price * item.qty),
                0
            );
        }
    };


    function showToast(message, type = "success") {

        const existingToast = document.querySelector(".aurum-toast");

        if (existingToast) {
            existingToast.remove();
        }

        const toast = document.createElement("div");

        toast.className = `aurum-toast aurum-toast-${type}`;

        toast.innerText = message;

        document.body.appendChild(toast);

        requestAnimationFrame(() => {
            toast.classList.add("show");
        });

        setTimeout(() => {

            toast.classList.remove("show");

            setTimeout(() => {
                toast.remove();
            }, 300);

        }, 2200);
    }


    function updateCartCount() {

        const cartCount = document.getElementById("cartCount");

        if (!cartCount) return;

        cartCount.innerText = Cart.count();
    }


    function renderSidebarCart() {

        const container = document.getElementById("cartItemsSidebar");

        const totalEl = document.getElementById("cartTotalSidebar");

        if (!container || !totalEl) return;

        const cart = Cart.get();

        container.innerHTML = "";


        if (cart.length === 0) {

            container.innerHTML = `
                <div class="aurum-cart-empty">
                    <p>Your cart is empty 😢</p>
                </div>
            `;

            totalEl.innerText = "₹0";

            updateCartCount();

            return;
        }


        let total = 0;

        cart.forEach((item, index) => {

            total += item.price * item.qty;

            const itemEl = document.createElement("div");

            itemEl.className = "cart-item";

            itemEl.innerHTML = `

                <div class="cart-item-top">

                    <span class="cart-item-title">
                        ${item.name}
                    </span>

                    <button 
                        class="remove-btn"
                        data-index="${index}"
                        aria-label="Remove item"
                    >
                        ✕
                    </button>

                </div>

                <div class="cart-item-bottom">

                    <span class="price">
                        ₹${item.price}
                    </span>

                    <div class="qty-box">

                        <button 
                            class="sidebar-dec-btn"
                            data-index="${index}"
                        >
                            −
                        </button>

                        <span>
                            ${item.qty}
                        </span>

                        <button 
                            class="sidebar-inc-btn"
                            data-index="${index}"
                        >
                            +
                        </button>

                    </div>

                </div>
            `;

            container.appendChild(itemEl);
        });

        totalEl.innerText = `₹${total}`;

        updateCartCount();
    }


    function renderMenuButtons() {

        const cart = Cart.get();

        document.querySelectorAll(".cart-action").forEach(box => {

            const name = box.dataset.name;
            const price = parseFloat(box.dataset.price);
            const img = box.dataset.img || "";

            const item = cart.find(
                i => i.name === name
            );


            if (item) {

                box.innerHTML = `

                    <div class="qty-box-main">

                        <button 
                            class="dec-btn"
                            aria-label="Decrease quantity"
                        >
                            −
                        </button>

                        <span>
                            ${item.qty}
                        </span>

                        <button 
                            class="inc-btn"
                            aria-label="Increase quantity"
                        >
                            +
                        </button>

                    </div>
                `;

            } else {


                box.innerHTML = `

                    <button class="cart-add-btn">

                        Add to Cart

                    </button>
                `;
            }

            // SAVE FOR FAST ACCESS
            box.dataset.cachedPrice = price;
            box.dataset.cachedImg = img;
        });
    }


    document.addEventListener("click", (event) => {

        const actionBox = event.target.closest(".cart-action");

        if (!actionBox) return;

        const name = actionBox.dataset.name;

        const price = parseFloat(
            actionBox.dataset.cachedPrice
        );

        const img = actionBox.dataset.cachedImg || "";

        const cart = Cart.get();

        const index = cart.findIndex(
            item => item.name === name
        );


        if (event.target.classList.contains("cart-add-btn")) {

            Cart.add({
                name,
                price,
                img
            });

            showToast(`${name} added to cart 🛒`);

            return;
        }


        if (event.target.classList.contains("inc-btn")) {

            Cart.add({
                name,
                price,
                img
            });

            return;
        }


        if (event.target.classList.contains("dec-btn")) {

            if (index !== -1) {

                Cart.updateQty(index, -1);
            }
        }
    });


    document.addEventListener("click", (event) => {

        if (
            event.target.classList.contains("sidebar-inc-btn")
        ) {

            const index = parseInt(
                event.target.dataset.index
            );

            Cart.updateQty(index, 1);

            return;
        }


        if (
            event.target.classList.contains("sidebar-dec-btn")
        ) {

            const index = parseInt(
                event.target.dataset.index
            );

            Cart.updateQty(index, -1);

            return;
        }


        if (
            event.target.classList.contains("remove-btn")
        ) {

            const index = parseInt(
                event.target.dataset.index
            );

            Cart.remove(index);
        }
    });


    function openCart() {

        document
            .getElementById("cartSidebar")
            ?.classList.add("active");

        document
            .getElementById("cartOverlay")
            ?.classList.add("active");
    }

    function closeCart() {

        document
            .getElementById("cartSidebar")
            ?.classList.remove("active");

        document
            .getElementById("cartOverlay")
            ?.classList.remove("active");
    }


    function prepareCheckout() {

        const cart = Cart.get();

        if (!cart.length) {

            showToast(
                "Cart is empty ❌",
                "error"
            );

            return null;
        }

        const orderData = {

            items: cart,

            total: Cart.total(),

            totalItems: Cart.count(),

            time: new Date().toISOString()
        };

        localStorage.setItem(
            "checkoutData",
            JSON.stringify(orderData)
        );

        return orderData;
    }


    window.prepareCheckout = prepareCheckout;

    window.renderMenuButtons = renderMenuButtons;


    document.addEventListener("DOMContentLoaded", () => {


        updateCartCount();

        renderSidebarCart();

        renderMenuButtons();


        document
            .getElementById("cartToggle")
            ?.addEventListener("click", openCart);

        document
            .getElementById("closeCart")
            ?.addEventListener("click", closeCart);

        document
            .getElementById("cartOverlay")
            ?.addEventListener("click", closeCart);


        window.addEventListener(
            "cartUpdated",
            () => {

                renderSidebarCart();

                renderMenuButtons();
            }
        );
    });

})();