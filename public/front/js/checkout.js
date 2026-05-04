// ===== Checkout page =====
const itemsEl = document.getElementById("checkoutItems");
const summaryEl = document.getElementById("checkoutSummary");
const form = document.getElementById("checkoutForm");
const successModal = document.getElementById("successModal");
const successMsg = document.getElementById("successMsg");
const toast = document.getElementById("toast");

function showToast(msg, icon = "fa-circle-check") {
    toast.innerHTML = `<i class="fa-solid ${icon}"></i> ${msg}`;
    toast.classList.add("show");
    clearTimeout(showToast._t);
    showToast._t = setTimeout(() => toast.classList.remove("show"), 2200);
}

// Load cart from localStorage
let checkout_cart = new Map();
try {
    const c = JSON.parse(localStorage.getItem("cart") || "[]");
    c.forEach(([k, v]) => checkout_cart.set(k, v));
} catch { }

function saveCart() {
    localStorage.setItem("cart", JSON.stringify(Array.from(checkout_cart.entries())));
}

function render() {
    const entries = Array.from(checkout_cart.entries());
    if (!entries.length) {
        itemsEl.innerHTML = `
      <div class="drawer-empty" style="padding:40px 20px">
        <i class="fa-solid fa-bag-shopping"></i>
        <h3>Your cart is empty</h3>
        <p><a href="shop" style="color:var(--accent)">Continue shopping →</a></p>
      </div>`;
        summaryEl.innerHTML = "";
        form.style.display = "none";
        return;
    }

    itemsEl.innerHTML = entries.map(([key, item]) => {
        const p = PRODUCTS.find(x => x.id === item.id);
        if (!p) return "";
        const lineTotal = p.price * item.qty;
        return `
    <div class="checkout-item">
      <img src="${p.images[0]}" alt="${p.title}" />
      <div class="checkout-item-info">
        <h4>${p.title}</h4>
        <div class="checkout-item-meta">
          <span class="variant-color" style="background:${item.color}"></span>
          <span>${item.color}</span> · <span>Size: ${item.size}</span>
        </div>
        <div class="checkout-item-price">₹${p.price.toFixed(2)}</div>
        <div class="qty-controls">
          <button type="button" class="qty-btn" data-dec="${key}"><i class="fa-solid fa-minus"></i></button>
          <span class="qty-value">${item.qty}</span>
          <button type="button" class="qty-btn" data-inc="${key}"><i class="fa-solid fa-plus"></i></button>
          <span class="qty-line-total">₹${lineTotal.toFixed(2)}</span>
        </div>
      </div>
      <button type="button" class="drawer-item-remove" data-remove="${key}" title="Remove">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>`;
    }).join("");

    const subtotal = entries.reduce((s, [, item]) => {
        const p = PRODUCTS.find(x => x.id === item.id);
        return p ? s + p.price * item.qty : s;
    }, 0);
    const shipping = subtotal >= 999 ? 0 : 49;
    const total = subtotal + shipping;

    summaryEl.innerHTML = `
    <div class="summary-row"><span>Subtotal</span><span>₹${subtotal.toFixed(2)}</span></div>
    <div class="summary-row"><span>Shipping</span><span>${shipping === 0 ? "FREE" : "₹" + shipping.toFixed(2)}</span></div>
    <div class="summary-row total"><span>Total</span><strong>₹${total.toFixed(2)}</strong></div>`;

    // bind controls
    itemsEl.querySelectorAll("[data-inc]").forEach(b => b.addEventListener("click", () => {
        const it = checkout_cart.get(b.dataset.inc);
        if (it) { it.qty += 1; checkout_cart.set(b.dataset.inc, it); saveCart(); render(); }
    }));
    itemsEl.querySelectorAll("[data-dec]").forEach(b => b.addEventListener("click", () => {
        const k = b.dataset.dec; const it = checkout_cart.get(k);
        if (!it) return;
        if (it.qty <= 1) checkout_cart.delete(k); else { it.qty -= 1; checkout_cart.set(k, it); }
        saveCart(); render();
    }));
    itemsEl.querySelectorAll("[data-remove]").forEach(b => b.addEventListener("click", () => {
        checkout_cart.delete(b.dataset.remove); saveCart(); render();
        showToast("Item removed");
    }));
}

render();

// Toggle prepaid sub-options
const prepaidOptions = document.getElementById("prepaidOptions");
form.querySelectorAll('input[name="payment"]').forEach(r => {
    r.addEventListener("change", () => {
        const isPrepaid = form.querySelector('input[name="payment"]:checked').value === "prepaid";
        prepaidOptions.hidden = !isPrepaid;
        if (!isPrepaid) {
            form.querySelectorAll('input[name="prepaidType"]').forEach(p => (p.checked = false));
        }
    });
});

form.addEventListener("submit", (e) => {
    e.preventDefault();

    if (!checkout_cart.size) { showToast("Your cart is empty", "fa-triangle-exclamation"); return; }

    const data = Object.fromEntries(new FormData(form).entries());

    if (!/^[0-9]{10}$/.test(data.phone)) { showToast("Enter a valid 10-digit phone", "fa-triangle-exclamation"); return; }
    if (data.altPhone && !/^[0-9]{10}$/.test(data.altPhone)) { showToast("Alternate number must be 10 digits", "fa-triangle-exclamation"); return; }
    if (!/^[0-9]{6}$/.test(data.pincode)) { showToast("Enter a valid 6-digit pincode", "fa-triangle-exclamation"); return; }

    let payLabel = "Cash on Delivery";
    if (data.payment === "prepaid") {
        if (!data.prepaidType) { showToast("Select a prepaid method (UPI or Card)", "fa-triangle-exclamation"); return; }
        payLabel = data.prepaidType === "upi" ? "Prepaid – UPI" : "Prepaid – Credit/Debit Card";
    }

    const orderId = "SH" + Date.now().toString().slice(-8);
    successMsg.textContent = `Order #${orderId} confirmed for ${data.name}. Payment: ${payLabel}.`;
    successModal.classList.add("open");

    checkout_cart.clear();
    saveCart();
    form.reset();
    prepaidOptions.hidden = true;
});