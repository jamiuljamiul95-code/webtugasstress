/**
 * POS System JavaScript
 */

let cart = [];
let selectedProduct = null;
let customerId = 0;

document.addEventListener("DOMContentLoaded", function () {
  // Load products
  loadProducts();

  // Search products
  const searchInput = document.getElementById("posSearch");
  if (searchInput) {
    searchInput.addEventListener(
      "keyup",
      debounce(function () {
        loadProducts(this.value);
      }, 300),
    );
  }

  // Category filter
  const categoryFilter = document.getElementById("posCategory");
  if (categoryFilter) {
    categoryFilter.addEventListener("change", function () {
      loadProducts(document.getElementById("posSearch").value, this.value);
    });
  }

  // Barcode input
  const barcodeInput = document.getElementById("barcodeInput");
  if (barcodeInput) {
    barcodeInput.addEventListener("keydown", function (e) {
      if (e.key === "Enter") {
        e.preventDefault();
        searchByBarcode(this.value);
        this.value = "";
      }
    });
  }
});

/**
 * Load Products
 */
function loadProducts(search = "", categoryId = "") {
  const grid = document.getElementById("posProducts");
  if (!grid) return;

  grid.innerHTML =
    '<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>';

  let url = "/pos/search-product?";
  if (search) url += "q=" + encodeURIComponent(search) + "&";
  if (categoryId) url += "category=" + categoryId + "&";

  fetch(url)
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        renderProducts(data.data);
      } else {
        grid.innerHTML =
          '<div class="text-center py-4 text-muted">No products found</div>';
      }
    })
    .catch((error) => {
      grid.innerHTML =
        '<div class="text-center py-4 text-danger">Error loading products</div>';
    });
}

/**
 * Render Products
 */
function renderProducts(products) {
  const grid = document.getElementById("posProducts");
  if (!grid) return;

  if (!products || products.length === 0) {
    grid.innerHTML =
      '<div class="text-center py-4 text-muted">No products found</div>';
    return;
  }

  grid.innerHTML = products
    .map(
      (product) => `
        <div class="pos-product-card" onclick="addToCartPOS(${product.id})">
            <img src="${product.thumbnail ? "/uploads/products/" + product.thumbnail : "/assets/images/placeholder.jpg"}" 
                 alt="${product.name}">
            <div class="product-name">${product.name}</div>
            <div class="product-price">${formatPricePOS(product.price)}</div>
            <div class="product-stock">Stock: ${product.stock}</div>
        </div>
    `,
    )
    .join("");
}

/**
 * Add to Cart (POS)
 */
function addToCartPOS(productId) {
  fetch("/pos/search-product?q=" + productId)
    .then((response) => response.json())
    .then((data) => {
      if (data.success && data.data.length > 0) {
        const product = data.data[0];
        const existing = cart.find((item) => item.product_id === product.id);

        if (existing) {
          existing.quantity++;
        } else {
          cart.push({
            product_id: product.id,
            name: product.name,
            price: product.price,
            quantity: 1,
            stock: product.stock,
            thumbnail: product.thumbnail,
          });
        }

        renderCart();
        updateSummary();
      }
    });
}

/**
 * Render Cart
 */
function renderCart() {
  const container = document.getElementById("posCart");
  if (!container) return;

  if (cart.length === 0) {
    container.innerHTML =
      '<div class="text-center py-4 text-muted">Cart is empty</div>';
    return;
  }

  container.innerHTML = cart
    .map(
      (item, index) => `
        <div class="pos-cart-item">
            <img src="${item.thumbnail ? "/uploads/products/" + item.thumbnail : "/assets/images/placeholder.jpg"}" 
                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
            <div class="item-info">
                <div class="item-name">${item.name}</div>
                <div class="item-price">${formatPricePOS(item.price)}</div>
            </div>
            <div class="item-qty">
                <button onclick="updateCartQty(${index}, -1)">-</button>
                <span>${item.quantity}</span>
                <button onclick="updateCartQty(${index}, 1)">+</button>
            </div>
            <button class="btn btn-sm btn-danger" onclick="removeFromCartPOS(${index})">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    `,
    )
    .join("");
}

/**
 * Update Cart Quantity
 */
function updateCartQty(index, change) {
  if (cart[index].quantity + change < 1) return;
  cart[index].quantity += change;
  renderCart();
  updateSummary();
}

/**
 * Remove from Cart
 */
function removeFromCartPOS(index) {
  cart.splice(index, 1);
  renderCart();
  updateSummary();
}

/**
 * Update Summary
 */
function updateSummary() {
  const subtotal = cart.reduce(
    (sum, item) => sum + item.price * item.quantity,
    0,
  );
  const discount = parseFloat(
    document.getElementById("posDiscount")?.value || 0,
  );
  const total = subtotal - discount;

  document.getElementById("posSubtotal").textContent = formatPricePOS(subtotal);
  document.getElementById("posTotal").textContent = formatPricePOS(total);
}

/**
 * Search by Barcode
 */
function searchByBarcode(barcode) {
  fetch("/pos/search-product?q=" + encodeURIComponent(barcode))
    .then((response) => response.json())
    .then((data) => {
      if (data.success && data.data.length > 0) {
        addToCartPOS(data.data[0].id);
      } else {
        showToast("error", "Not Found", "Product not found");
      }
    });
}

/**
 * Format Price
 */
function formatPricePOS(price) {
  return "Rp " + new Intl.NumberFormat("id-ID").format(price);
}

/**
 * Debounce
 */
function debounce(func, wait) {
  let timeout;
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout);
      func(...args);
    };
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
  };
}
