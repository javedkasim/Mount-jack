// ===== State =====
let currentCategory = "all";
let maxPrice = 2000;
let sortBy = "default";
// cart: key = `${id}|${color}|${size}` -> { id, color, size, qty }
const cart = new Map();
const wishlist = new Set();

function cartKey(id, color, size) { return `${id}|${color}|${size}`; }
function cartTotalQty() {
  let n = 0; for (const it of cart.values()) n += it.qty; return n;
}
function saveCart() {
  try {
    localStorage.setItem("cart", JSON.stringify(Array.from(cart.entries())));
    localStorage.setItem("wishlist", JSON.stringify(Array.from(wishlist)));
  } catch { }
}
function loadCart() {
  try {
    const c = JSON.parse(localStorage.getItem("cart") || "[]");
    c.forEach(([k, v]) => cart.set(k, v));
    const w = JSON.parse(localStorage.getItem("wishlist") || "[]");
    w.forEach(id => wishlist.add(id));
  } catch { }
}
loadCart();

// Modal state
let modalProduct = null;
let modalImageIndex = 0;
let modalColor = null;
let modalSize = null;

// ===== DOM =====
const grid = document.getElementById("productsGrid");
const priceRange = document.getElementById("priceRange");
const priceValue = document.getElementById("priceValue");
const sortSelect = document.getElementById("sortSelect");
const categoryFilters = document.getElementById("categoryFilters");
const cartCountEl = document.getElementById("cartCount");
const wishlistCountEl = document.getElementById("wishlistCount");
const modal = document.getElementById("quickViewModal");
const modalContent = document.getElementById("modalContent");
const modalClose = document.getElementById("modalClose");
const toast = document.getElementById("toast");

// ===== Helpers =====
function starsHTML(rating) {
  const full = Math.floor(rating);
  const half = rating % 1 >= 0.5;
  let html = "";
  for (let i = 0; i < full; i++) html += '<i class="fa-solid fa-star"></i>';
  if (half) html += '<i class="fa-solid fa-star-half-stroke"></i>';
  for (let i = 0; i < 5 - full - (half ? 1 : 0); i++) html += '<i class="fa-regular fa-star"></i>';
  return html;
}

function tagClass(tag) {
  if (!tag) return "";
  const t = tag.toLowerCase();
  if (t.includes("sale")) return "sale";
  if (t.includes("new")) return "new";
  return "";
}

function showToast(msg, icon = "fa-circle-check") {
  toast.innerHTML = `<i class="fa-solid ${icon}"></i> ${msg}`;
  toast.classList.add("show");
  clearTimeout(showToast._t);
  showToast._t = setTimeout(() => toast.classList.remove("show"), 2200);
}

function updateBadges() {
  cartCountEl.textContent = cartTotalQty();
  wishlistCountEl.textContent = wishlist.size;
  saveCart();
}

// ===== Filtering & Rendering =====
function getFiltered() {
  let list = PRODUCTS.filter(p => {
    if (currentCategory !== "all" && p.category !== currentCategory) return false;
    if (p.price > maxPrice) return false;
    return true;
  });
  if (sortBy === "low") list.sort((a, b) => a.price - b.price);
  else if (sortBy === "high") list.sort((a, b) => b.price - a.price);
  else if (sortBy === "rating") list.sort((a, b) => b.rating - a.rating);
  return list;
}

function renderProducts() {
  let list = getFiltered();

  console.log("FILTERED:", getFiltered());

  console.log("PAGE:", window.PAGE);

  if (window.PAGE === "home") {
    list = list.slice(0, 8);
  }

  if (!list.length) {
    grid.innerHTML = `
      <div class="empty">
        <i class="fa-solid fa-face-frown"></i>
        <h3>No products found</h3>
        <p>Try adjusting your filters.</p>
      </div>`;
    return;
  }

  grid.innerHTML = list.map(p => `
    <article class="card" data-id="${p.id}">
      <div class="card-img-wrap">
        ${p.tag ? `<span class="card-tag ${tagClass(p.tag)}">${p.tag}</span>` : ""}
        <img src="${p.images[0]}" alt="${p.title}" loading="lazy" />
        <div class="card-actions">
          <button class="action-btn wish-btn ${wishlist.has(p.id) ? "active" : ""}" data-id="${p.id}" title="Wishlist">
            <i class="fa-${wishlist.has(p.id) ? "solid" : "regular"} fa-heart"></i>
          </button>
          <button class="action-btn quick-btn" data-id="${p.id}" title="Quick View">
            <i class="fa-regular fa-eye"></i>
          </button>
        </div>
      </div>
      <div class="card-body">
        <div class="card-cat">${p.category}</div>
        <h3 class="card-title">${p.title}</h3>
        <p class="card-desc">${p.description}</p>
        <div class="card-rating">
          <span class="stars">${starsHTML(p.rating)}</span>
          <span>${p.rating} (${p.reviews})</span>
        </div>
        <div class="card-footer">
          <span class="card-price">₹${p.price.toFixed(2)}</span>
          <button class="add-cart-btn quick-btn" data-id="${p.id}">
            <i class="fa-regular fa-eye"></i> Quick View
          </button>
        </div>
      </div>
    </article>
  `).join("");
}

// ===== Event delegation on grid =====
grid.addEventListener("click", (e) => {
  const wish = e.target.closest(".wish-btn");
  const quick = e.target.closest(".quick-btn");

  if (wish) {
    const id = +wish.dataset.id;
    if (wishlist.has(id)) { wishlist.delete(id); showToast("Removed from wishlist", "fa-heart-crack"); }
    else { wishlist.add(id); showToast("Added to wishlist", "fa-heart"); }
    updateBadges();
    renderProducts();
    if (drawer.classList.contains("open")) renderDrawer();
  }
  if (quick) {
    openQuickView(+quick.dataset.id);
  }
});

// ===== Filters =====
categoryFilters.addEventListener("click", (e) => {
  const chip = e.target.closest(".chip");
  if (!chip) return;
  document.querySelectorAll(".chip").forEach(c => c.classList.remove("active"));
  chip.classList.add("active");
  currentCategory = chip.dataset.cat;
  renderProducts();
});

priceRange.addEventListener("input", () => {
  maxPrice = +priceRange.value;
  priceValue.textContent = `₹${maxPrice}`;
  renderProducts();
});

sortSelect.addEventListener("change", () => {
  sortBy = sortSelect.value;
  renderProducts();
});

// ===== Quick View Modal =====
function openQuickView(id) {
  modalProduct = PRODUCTS.find(p => p.id === id);
  if (!modalProduct) return;
  modalImageIndex = 0;
  modalColor = modalProduct.colors[0];
  modalSize = modalProduct.sizes[Math.floor(modalProduct.sizes.length / 2)];
  renderModal();
  modal.classList.add("open");
  document.body.style.overflow = "hidden";
}

function closeQuickView() {
  modal.classList.remove("open");
  document.body.style.overflow = "";
}

function renderModal() {
  const p = modalProduct;
  modalContent.innerHTML = `
    <div class="carousel">
      <div class="carousel-main">
        <img src="${p.images[modalImageIndex]}" alt="${p.title}" id="mainImg" />
        ${p.images.length > 1 ? `
          <button class="carousel-nav prev" id="prevImg"><i class="fa-solid fa-chevron-left"></i></button>
          <button class="carousel-nav next" id="nextImg"><i class="fa-solid fa-chevron-right"></i></button>
        ` : ""}
      </div>
      <div class="thumbnails">
        ${p.images.map((img, i) => `
          <div class="thumb ${i === modalImageIndex ? "active" : ""}" data-i="${i}">
            <img src="${img}" alt="thumb ${i + 1}" />
          </div>
        `).join("")}
      </div>
    </div>

    <div class="modal-info">
      <span class="cat">${p.category}${p.tag ? ` • ${p.tag}` : ""}</span>
      <h2>${p.title}</h2>
      <div class="rating">${starsHTML(p.rating)} <span>${p.rating} (${p.reviews} reviews)</span></div>
      <div class="price">₹${p.price.toFixed(2)}</div>
      <p class="desc">${p.description}</p>

      <div class="option-group">
        <span class="option-label">Color: <span style="color:var(--muted);font-weight:500;text-transform:none;letter-spacing:0">${modalColor}</span></span>
        <div class="colors">
          ${p.colors.map(c => `
            <button class="color-swatch ${c === modalColor ? "active" : ""}"
              style="background:${c}" data-color="${c}" aria-label="Color ${c}">
              ${c === modalColor ? '<i class="fa-solid fa-check"></i>' : ''}
            </button>
          `).join("")}
        </div>
      </div>

      <div class="option-group">
        <span class="option-label">Size: <span style="color:var(--muted);font-weight:500;text-transform:none;letter-spacing:0">${modalSize}</span></span>
        <div class="sizes">
          ${p.sizes.map(s => `
            <button class="size-btn ${s === modalSize ? "active" : ""}" data-size="${s}">${s}</button>
          `).join("")}
        </div>
      </div>

      <div class="modal-actions">
        <button class="btn-primary" id="modalAddCart">
          <i class="fa-solid fa-bag-shopping"></i> ${cart.has(cartKey(p.id, modalColor, modalSize)) ? "In Cart" : "<span>Add to Cart</span>"}
        </button>
        <button class="btn-icon ${wishlist.has(p.id) ? "active" : ""}" id="modalWish" title="Wishlist">
          <i class="fa-${wishlist.has(p.id) ? "solid" : "regular"} fa-heart"></i>
        </button>
      </div>
    </div>
  `;
  bindModalEvents();
}

function bindModalEvents() {
  const p = modalProduct;
  const mainImg = document.getElementById("mainImg");

  // open lightbox on main image click
  if (mainImg) {
    mainImg.style.cursor = "zoom-in";
    mainImg.addEventListener("click", () => openLightbox(modalImageIndex));
  }

  // thumbnails — click to switch, double-click / second click on active opens lightbox
  modalContent.querySelectorAll(".thumb").forEach(t => {
    t.addEventListener("click", () => {
      const i = +t.dataset.i;
      if (i === modalImageIndex) {
        openLightbox(i);
        return;
      }
      modalImageIndex = i;
      modalContent.querySelectorAll(".thumb").forEach(x => x.classList.remove("active"));
      t.classList.add("active");
      mainImg.src = p.images[modalImageIndex];
    });
  });

  // prev/next
  const prev = document.getElementById("prevImg");
  const next = document.getElementById("nextImg");
  if (prev) prev.addEventListener("click", () => {
    modalImageIndex = (modalImageIndex - 1 + p.images.length) % p.images.length;
    renderModal();
  });
  if (next) next.addEventListener("click", () => {
    modalImageIndex = (modalImageIndex + 1) % p.images.length;
    renderModal();
  });

  // colors
  modalContent.querySelectorAll(".color-swatch").forEach(c => {
    c.addEventListener("click", () => {
      modalColor = c.dataset.color;
      renderModal();
    });
  });

  // sizes
  modalContent.querySelectorAll(".size-btn").forEach(s => {
    s.addEventListener("click", () => {
      modalSize = s.dataset.size;
      renderModal();
    });
  });

  // add to cart
  document.getElementById("modalAddCart").addEventListener("click", () => {
    const k = cartKey(p.id, modalColor, modalSize);
    if (cart.has(k)) {
      cart.delete(k);
      showToast("Removed from cart", "fa-cart-arrow-down");
    } else {
      cart.set(k, { id: p.id, color: modalColor, size: modalSize, qty: 1 });
      showToast(`Added ${p.title} (${modalSize}, ${modalColor}) to cart!`, "fa-cart-shopping");
    }
    updateBadges();
    renderProducts();
    renderModal();
    if (drawer.classList.contains("open")) renderDrawer();
  });

  // wishlist
  document.getElementById("modalWish").addEventListener("click", () => {
    if (wishlist.has(p.id)) { wishlist.delete(p.id); showToast("Removed from wishlist", "fa-heart-crack"); }
    else { wishlist.add(p.id); showToast("Added to wishlist", "fa-heart"); }
    updateBadges();
    renderProducts();
    renderModal();
  });
}

modalClose.addEventListener("click", closeQuickView);
modal.addEventListener("click", (e) => { if (e.target === modal) closeQuickView(); });
document.addEventListener("keydown", (e) => {
  if (!modal.classList.contains("open")) return;
  if (e.key === "Escape") closeQuickView();
  if (modalProduct && modalProduct.images.length > 1) {
    if (e.key === "ArrowLeft") {
      modalImageIndex = (modalImageIndex - 1 + modalProduct.images.length) % modalProduct.images.length;
      renderModal();
    }
    if (e.key === "ArrowRight") {
      modalImageIndex = (modalImageIndex + 1) % modalProduct.images.length;
      renderModal();
    }
  }
});

// ===== Drawer (Cart / Wishlist) =====
const drawer = document.getElementById("drawer");
const drawerOverlay = document.getElementById("drawerOverlay");
const drawerTitle = document.getElementById("drawerTitle");
const drawerBody = document.getElementById("drawerBody");
const drawerFooter = document.getElementById("drawerFooter");
const drawerClose = document.getElementById("drawerClose");
let drawerMode = "cart"; // "cart" | "wishlist"

function openDrawer(mode) {
  drawerMode = mode;
  renderDrawer();
  drawer.classList.add("open");
  drawerOverlay.classList.add("open");
  document.body.style.overflow = "hidden";
}
function closeDrawer() {
  drawer.classList.remove("open");
  drawerOverlay.classList.remove("open");
  document.body.style.overflow = "";
}

function renderDrawer() {
  const isCart = drawerMode === "cart";

  drawerTitle.innerHTML = isCart
    ? `<i class="fa-solid fa-bag-shopping"></i> Your Cart (${cartTotalQty()})`
    : `<i class="fa-solid fa-heart"></i> Wishlist (${wishlist.size})`;

  if (isCart) {
    const entries = Array.from(cart.entries()); // [key, {id,color,size,qty}]
    if (!entries.length) {
      drawerBody.innerHTML = `
        <div class="drawer-empty">
          <i class="fa-solid fa-bag-shopping"></i>
          <h3>Your cart is empty</h3>
          <p>Add items to get started.</p>
        </div>`;
      drawerFooter.innerHTML = "";
      return;
    }

    drawerBody.innerHTML = entries.map(([key, item]) => {
      const p = PRODUCTS.find(x => x.id === item.id);
      if (!p) return "";
      const lineTotal = p.price * item.qty;
      return `
      <div class="drawer-item">
        <img src="${p.images[0]}" alt="${p.title}" />
        <div class="drawer-item-info">
          <div class="drawer-item-cat">${p.category}</div>
          <h4>${p.title}</h4>
          <div class="drawer-item-variant">
            <span class="variant-color" style="background:${item.color}"></span>
            <span>${item.color}</span> · <span>Size: ${item.size}</span>
          </div>
          <div class="drawer-item-price">₹${p.price.toFixed(2)}</div>
          <div class="qty-controls">
            <button class="qty-btn" data-dec="${key}" aria-label="Decrease"><i class="fa-solid fa-minus"></i></button>
            <span class="qty-value">${item.qty}</span>
            <button class="qty-btn" data-inc="${key}" aria-label="Increase"><i class="fa-solid fa-plus"></i></button>
            <span class="qty-line-total">₹${lineTotal.toFixed(2)}</span>
          </div>
        </div>
        <button class="drawer-item-remove" data-remove="${key}" title="Remove">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>`;
    }).join("");

    const total = entries.reduce((s, [, item]) => {
      const p = PRODUCTS.find(x => x.id === item.id);
      return p ? s + p.price * item.qty : s;
    }, 0);
    drawerFooter.innerHTML = `
      <div class="drawer-total"><span>Total</span><strong>₹${total.toFixed(2)}</strong></div>
      <button class="drawer-checkout"><i class="fa-solid fa-lock"></i> Checkout</button>`;
    drawerFooter.querySelector(".drawer-checkout").addEventListener("click", () => {
      window.location.href = "./checkout";
    });

    drawerBody.querySelectorAll("[data-remove]").forEach(btn => {
      btn.addEventListener("click", () => {
        cart.delete(btn.dataset.remove);
        updateBadges(); renderDrawer(); renderProducts();
        showToast("Removed", "fa-circle-check");
      });
    });
    drawerBody.querySelectorAll("[data-inc]").forEach(btn => {
      btn.addEventListener("click", () => {
        const k = btn.dataset.inc;
        const it = cart.get(k);
        if (it) { it.qty += 1; cart.set(k, it); }
        updateBadges(); renderDrawer();
      });
    });
    drawerBody.querySelectorAll("[data-dec]").forEach(btn => {
      btn.addEventListener("click", () => {
        const k = btn.dataset.dec;
        const it = cart.get(k);
        if (!it) return;
        if (it.qty <= 1) { cart.delete(k); showToast("Removed from cart", "fa-cart-arrow-down"); }
        else { it.qty -= 1; cart.set(k, it); }
        updateBadges(); renderDrawer(); renderProducts();
      });
    });
  } else {
    // Wishlist
    const items = PRODUCTS.filter(p => wishlist.has(p.id));
    if (!items.length) {
      drawerBody.innerHTML = `
        <div class="drawer-empty">
          <i class="fa-regular fa-heart"></i>
          <h3>No favourites yet</h3>
          <p>Tap the heart on any product.</p>
        </div>`;
      drawerFooter.innerHTML = "";
      return;
    }
    drawerBody.innerHTML = items.map(p => `
      <div class="drawer-item">
        <img src="${p.images[0]}" alt="${p.title}" />
        <div class="drawer-item-info">
          <div class="drawer-item-cat">${p.category}</div>
          <h4>${p.title}</h4>
          <div class="drawer-item-price">₹${p.price.toFixed(2)}</div>
          <button class="drawer-move" data-view="${p.id}"><i class="fa-regular fa-eye"></i> Quick View</button>
        </div>
        <button class="drawer-item-remove" data-wremove="${p.id}" title="Remove">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>`).join("");
    drawerFooter.innerHTML = "";

    drawerBody.querySelectorAll("[data-wremove]").forEach(btn => {
      btn.addEventListener("click", () => {
        wishlist.delete(+btn.dataset.wremove);
        updateBadges(); renderDrawer(); renderProducts();
        showToast("Removed from wishlist", "fa-heart-crack");
      });
    });
    drawerBody.querySelectorAll("[data-view]").forEach(btn => {
      btn.addEventListener("click", () => {
        closeDrawer();
        openQuickView(+btn.dataset.view);
      });
    });
  }
}

document.getElementById("cartBtn").addEventListener("click", () => openDrawer("cart"));
document.getElementById("wishlistBtn").addEventListener("click", () => openDrawer("wishlist"));
drawerClose.addEventListener("click", closeDrawer);
drawerOverlay.addEventListener("click", closeDrawer);
document.addEventListener("keydown", e => {
  if (e.key === "Escape" && drawer.classList.contains("open")) closeDrawer();
});

// ===== Lightbox (fullscreen image viewer) =====
const lightbox = document.getElementById("lightbox");
const lightboxImg = document.getElementById("lightboxImg");
const lightboxPrev = document.getElementById("lightboxPrev");
const lightboxNext = document.getElementById("lightboxNext");
const lightboxClose = document.getElementById("lightboxClose");
const lightboxCounter = document.getElementById("lightboxCounter");
let lightboxIndex = 0;

function renderLightbox() {
  if (!modalProduct) return;
  const imgs = modalProduct.images;
  lightboxImg.src = imgs[lightboxIndex];
  lightboxImg.alt = modalProduct.title;
  lightboxCounter.textContent = `${lightboxIndex + 1} / ${imgs.length}`;
  const multi = imgs.length > 1;
  lightboxPrev.style.display = multi ? "" : "none";
  lightboxNext.style.display = multi ? "" : "none";
}
function openLightbox(i) {
  if (!modalProduct) return;
  lightboxIndex = i;
  renderLightbox();
  lightbox.classList.add("open");
  lightbox.setAttribute("aria-hidden", "false");
}
function closeLightbox() {
  lightbox.classList.remove("open");
  lightbox.setAttribute("aria-hidden", "true");
}
function lightboxStep(delta) {
  if (!modalProduct) return;
  const n = modalProduct.images.length;
  lightboxIndex = (lightboxIndex + delta + n) % n;
  renderLightbox();
  // sync modal main image too
  modalImageIndex = lightboxIndex;
  const mainImg = document.getElementById("mainImg");
  if (mainImg) mainImg.src = modalProduct.images[modalImageIndex];
  modalContent.querySelectorAll(".thumb").forEach((t, i) => {
    t.classList.toggle("active", i === modalImageIndex);
  });
}
lightboxPrev.addEventListener("click", (e) => { e.stopPropagation(); lightboxStep(-1); });
lightboxNext.addEventListener("click", (e) => { e.stopPropagation(); lightboxStep(1); });
lightboxClose.addEventListener("click", closeLightbox);
lightbox.addEventListener("click", (e) => { if (e.target === lightbox) closeLightbox(); });
document.addEventListener("keydown", (e) => {
  if (!lightbox.classList.contains("open")) return;
  if (e.key === "Escape") closeLightbox();
  if (e.key === "ArrowLeft") lightboxStep(-1);
  if (e.key === "ArrowRight") lightboxStep(1);
});

// Init
renderProducts();
updateBadges();
