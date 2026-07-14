/**
 * Jinsei Clothing - Main JavaScript
 */

document.addEventListener("DOMContentLoaded", function () {
  // Initialize AOS
  if (typeof AOS !== "undefined") {
    AOS.init({
      duration: 800,
      once: true,
      easing: "ease-out",
    });
  }

  // Back to Top Button
  const backToTop = document.getElementById("backToTop");
  if (backToTop) {
    window.addEventListener("scroll", function () {
      if (window.scrollY > 300) {
        backToTop.classList.add("show");
      } else {
        backToTop.classList.remove("show");
      }
    });

    backToTop.addEventListener("click", function () {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }

  // Add to Cart
  document.querySelectorAll(".add-to-cart").forEach((button) => {
    button.addEventListener("click", function (e) {
      e.preventDefault();

      const productId = this.dataset.product;
      const quantity = document.getElementById("quantity")
        ? document.getElementById("quantity").value
        : 1;
      const variantId = document.querySelector(".variant-btn.active")
        ? document.querySelector(".variant-btn.active").dataset.id
        : null;

      addToCart(productId, quantity, variantId);
    });
  });

  // Variant buttons
  document.querySelectorAll(".variant-btn").forEach((btn) => {
    btn.addEventListener("click", function () {
      document
        .querySelectorAll(".variant-btn")
        .forEach((b) => b.classList.remove("active"));
      this.classList.add("active");
    });
  });

  // Toast container
  if (!document.querySelector(".toast-container")) {
    const container = document.createElement("div");
    container.className = "toast-container";
    document.body.appendChild(container);
  }
});

/**
 * Add to Cart Function
 */
function addToCart(productId, quantity, variantId = null) {
  if (!productId) return;

  showLoading();

  fetch("/cart/add", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({
      product_id: productId,
      quantity: quantity || 1,
      variant_id: variantId,
    }),
  })
    .then((response) => response.json())
    .then((data) => {
      hideLoading();
      if (data.success) {
        showToast("success", "Added to cart!", data.message);
        updateCartCount();
      } else {
        showToast("error", "Failed", data.message);
      }
    })
    .catch((error) => {
      hideLoading();
      showToast("error", "Error", "Something went wrong");
      console.error("Error:", error);
    });
}

/**
 * Update Cart Count
 */
function updateCartCount() {
  fetch("/cart/count")
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        const badge = document.querySelector(".cart-badge");
        if (badge) {
          if (data.count > 0) {
            badge.textContent = data.count;
            badge.style.display = "inline";
          } else {
            badge.style.display = "none";
          }
        }
      }
    });
}

/**
 * Toggle Wishlist
 */
function toggleWishlist(productId) {
  if (!productId) return;

  const btn = event ? event.target.closest(".btn-wishlist") : null;
  const icon = btn ? btn.querySelector("i") : null;

  // Check if already in wishlist
  const isActive = icon ? icon.classList.contains("bi-heart-fill") : false;

  if (isActive) {
    // Remove from wishlist
    fetch("/wishlist/remove", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ product_id: productId }),
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          if (icon) {
            icon.classList.remove("bi-heart-fill", "text-danger");
            icon.classList.add("bi-heart");
          }
          showToast("success", "Removed", "Removed from wishlist");
        }
      });
  } else {
    // Add to wishlist
    fetch("/wishlist/add", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ product_id: productId }),
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          if (icon) {
            icon.classList.remove("bi-heart");
            icon.classList.add("bi-heart-fill", "text-danger");
          }
          showToast("success", "Added", "Added to wishlist");
        } else {
          showToast("error", "Failed", data.message);
        }
      });
  }
}

/**
 * Toast Notification
 */
function showToast(type, title, message) {
  const container = document.querySelector(".toast-container");
  if (!container) return;

  const colors = {
    success: "#22C55E",
    error: "#EF4444",
    warning: "#F59E0B",
    info: "#38BDF8",
  };

  const icons = {
    success: "bi-check-circle-fill",
    error: "bi-exclamation-circle-fill",
    warning: "bi-exclamation-triangle-fill",
    info: "bi-info-circle-fill",
  };

  const toast = document.createElement("div");
  toast.className = "toast align-items-center border-0 show";
  toast.style.background = colors[type] || "#1a1a2e";
  toast.style.color = "#fff";
  toast.style.borderRadius = "12px";
  toast.style.boxShadow = "0 8px 30px rgba(0,0,0,0.2)";

  toast.innerHTML = `
        <div class="d-flex align-items-center p-3">
            <i class="bi ${icons[type]} fs-4 me-2"></i>
            <div class="flex-grow-1">
                <strong>${title}</strong>
                <div class="small">${message}</div>
            </div>
            <button type="button" class="btn-close btn-close-white" onclick="this.closest('.toast').remove()"></button>
        </div>
    `;

  container.appendChild(toast);

  setTimeout(() => {
    toast.classList.remove("show");
    setTimeout(() => toast.remove(), 300);
  }, 4000);
}

/**
 * Loading
 */
function showLoading() {
  let loader = document.getElementById("globalLoader");
  if (!loader) {
    loader = document.createElement("div");
    loader.id = "globalLoader";
    loader.className = "global-loader";
    loader.innerHTML = `
            <div class="loader-spinner">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        `;
    document.body.appendChild(loader);
  }
  loader.style.display = "flex";
}

function hideLoading() {
  const loader = document.getElementById("globalLoader");
  if (loader) {
    loader.style.display = "none";
  }
}

// Add styles for loader
const loaderStyle = document.createElement("style");
loaderStyle.textContent = `
    .global-loader {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255,255,255,0.8);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }
    .loader-spinner {
        background: white;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }
    .toast-container {
        position: fixed;
        top: 80px;
        right: 20px;
        z-index: 9999;
        max-width: 380px;
        width: 100%;
    }
    .toast-container .toast {
        margin-bottom: 10px;
    }
`;
document.head.appendChild(loaderStyle);
